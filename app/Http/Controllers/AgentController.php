<?php

namespace App\Http\Controllers;

use App\Models\Signalement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AgentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('agent');
    }
    
    /**
     * Dashboard principal de l'agent
     */
    public function dashboard()
    {
        $agentId = Auth::id();
        
        // Récupérer les signalements assignés à cet agent
        $signalements = Signalement::where('agent_id', $agentId)
            ->orderByRaw("
                CASE 
                    WHEN statut = 'en_attente' THEN 1
                    WHEN statut = 'en_cours' THEN 2
                    WHEN statut = 'resolu' THEN 3
                    WHEN statut = 'annule' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calcul des statistiques
        $stats = [
            'total' => $signalements->count(),
            'en_attente' => $signalements->where('statut', 'en_attente')->count(),
            'en_cours' => $signalements->where('statut', 'en_cours')->count(),
            'resolus' => $signalements->where('statut', 'resolu')->count(),
            'annules' => $signalements->where('statut', 'annule')->count(),
        ];
        
        // Taux de résolution
        $stats['taux_resolution'] = $stats['total'] > 0 
            ? round(($stats['resolus'] / $stats['total']) * 100) 
            : 0;
        
        // Types uniques pour le filtre
        $types = $signalements->pluck('type')->unique()->sort()->values()->toArray();
        
        // Signalements en attente
        $enAttente = $signalements->where('statut', 'en_attente')->take(5);
        
        // Signalements récents (7 derniers jours)
        $recentCount = $signalements->where('created_at', '>=', now()->subDays(7))->count();
        
        return view('agent.dashboard', compact(
            'signalements', 
            'stats', 
            'types', 
            'enAttente',
            'recentCount'
        ));
    }
    
    /**
     * Voir les détails d'un signalement
     */
    public function show($id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            abort(403, 'Accès non autorisé à ce signalement.');
        }
        
        return view('agent.signalements.show', compact('signalement'));
    }
    
    /**
     * Mettre à jour le statut d'un signalement AVEC RAPPORT OBLIGATOIRE POUR RÉSOLU
     */
    public function updateStatut(Request $request, $id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            return back()->with('error', 'Accès non autorisé.');
        }
        
        // Validation différente selon le statut
        if ($request->statut == 'resolu') {
            $request->validate([
                'statut' => 'required|in:resolu',
                'temps_passe' => 'required|numeric|min:0.5|max:100',
                'rapport_observations' => 'required|string|min:20|max:2000',
                'rapport_fichier' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120'
            ]);
        } else {
            $request->validate([
                'statut' => 'required|in:en_cours,annule'
            ]);
        }
        
        // Sauvegarder l'ancien statut
        $ancienStatut = $signalement->statut;
        
        // Préparer les données de mise à jour
        $updateData = [
            'statut' => $request->statut,
            'updated_at' => now()
        ];
        
        // Si le signalement est marqué comme résolu, ajouter le rapport
        if ($request->statut == 'resolu') {
            $updateData['temps_passe'] = $request->temps_passe;
            $updateData['rapport_observations'] = $request->rapport_observations;
            $updateData['date_resolution'] = now();
            $updateData['rapport_visible_admin'] = true;
            
            // Gérer le fichier de rapport s'il existe
            if ($request->hasFile('rapport_fichier')) {
                $fileName = 'rapport_' . $signalement->id . '_' . time() . '.' . 
                           $request->file('rapport_fichier')->getClientOriginalExtension();
                $path = $request->file('rapport_fichier')->storeAs('rapports', $fileName, 'public');
                $updateData['rapport_fichier'] = $path;
            }
            
            // Créer un commentaire spécial pour le rapport
            $commentaire = "📋 **RAPPORT D'INTERVENTION CRÉÉ**\n\n";
            $commentaire .= "✅ Signalement marqué comme RÉSOLU\n";
            $commentaire .= "⏱️ Temps passé: " . $request->temps_passe . " heures\n";
            $commentaire .= "📅 Date de résolution: " . now()->format('d/m/Y H:i') . "\n";
            $commentaire .= "👤 Agent: " . Auth::user()->name . "\n";
            $commentaire .= "🔒 Rapport visible par l'administrateur\n";
            $commentaire .= "---\n";
            
            $message = 'Signalement marqué comme résolu. Rapport enregistré.';
            
        } else {
            // Pour les autres statuts
            $commentaire = now()->format('d/m/Y H:i') . " - Statut changé de '{$ancienStatut}' à '{$request->statut}'\n";
            if ($request->filled('commentaire')) {
                $commentaire .= "Commentaire: " . $request->commentaire . "\n";
            }
            $commentaire .= "---\n";
            
            $message = $request->statut == 'en_cours' ? 'Signalement pris en charge.' : 'Signalement annulé.';
        }
        
        // Mettre à jour le signalement
        $signalement->update($updateData);
        
        // Ajouter le commentaire
        if ($signalement->getConnection()->getSchemaBuilder()->hasColumn($signalement->getTable(), 'commentaire_agent')) {
            if ($signalement->commentaire_agent) {
                $signalement->commentaire_agent = $commentaire . $signalement->commentaire_agent;
            } else {
                $signalement->commentaire_agent = $commentaire;
            }
            $signalement->save();
        }
        
        return back()->with('success', $message);
    }
    
    /**
     * Ajouter un commentaire à un signalement
     */
    public function addComment(Request $request, $id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            return back()->with('error', 'Accès non autorisé.');
        }
        
        // Empêcher d'ajouter des commentaires si le signalement est résolu
        if ($signalement->statut == 'resolu') {
            return back()->with('error', 'Impossible d\'ajouter un commentaire sur un signalement résolu.');
        }
        
        $request->validate([
            'commentaire' => 'required|string|min:5|max:1000'
        ]);
        
        // Vérifier si la colonne existe
        if ($signalement->getConnection()->getSchemaBuilder()->hasColumn($signalement->getTable(), 'commentaire_agent')) {
            $commentaire = now()->format('d/m/Y H:i') . " - Commentaire ajouté:\n";
            $commentaire .= $request->commentaire . "\n---\n";
            
            if ($signalement->commentaire_agent) {
                $signalement->commentaire_agent = $commentaire . $signalement->commentaire_agent;
            } else {
                $signalement->commentaire_agent = $commentaire;
            }
            
            $signalement->save();
            
            return back()->with('success', 'Commentaire ajouté avec succès.');
        }
        
        return back()->with('error', 'Fonctionnalité non disponible.');
    }
    
    /**
     * Télécharger l'image d'un signalement
     */
    public function downloadImage($id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        if (!$signalement->image) {
            abort(404, 'Aucune image disponible.');
        }
        
        $path = storage_path('app/public/' . $signalement->image);
        
        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé.');
        }
        
        return response()->download($path, 'signalement-' . $signalement->id . '.jpg');
    }
    
    /**
     * Télécharger le fichier du rapport
     */
    public function downloadRapportFile($id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        if (!$signalement->rapport_fichier) {
            abort(404, 'Aucun fichier de rapport disponible.');
        }
        
        $path = storage_path('app/public/' . $signalement->rapport_fichier);
        
        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé.');
        }
        
        $fileName = 'rapport-signalement-' . $signalement->id . '.' . pathinfo($path, PATHINFO_EXTENSION);
        
        return response()->download($path, $fileName);
    }
    
    /**
     * Vue pour les signalements en attente
     */
    public function enAttente()
    {
        $agentId = Auth::id();
        
        $enAttente = Signalement::where('agent_id', $agentId)
            ->where('statut', 'en_attente')
            ->orderBy('created_at', 'asc')
            ->get();
        
        return view('agent.en-attente', compact('enAttente'));
    }
    
    /**
     * Vue pour les signalements résolus
     */
    public function resolus()
    {
        $agentId = Auth::id();
        
        $resolus = Signalement::where('agent_id', $agentId)
            ->where('statut', 'resolu')
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('agent.resolus', compact('resolus'));
    }
}