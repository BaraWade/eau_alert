<?php

namespace App\Http\Controllers;

use App\Models\Signalement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
     * Mettre à jour le statut d'un signalement (SIMPLE SANS JSON)
     */
    public function updateStatut(Request $request, $id)
    {
    dd('UPDATE STATUT APPELÉ', $request->all());    
    $signalement = Signalement::findOrFail($id);
        
        // Vérifier que l'agent a accès à ce signalement
        if ($signalement->agent_id !== Auth::id()) {
            return back()->with('error', 'Accès non autorisé.');
        }
        
        $request->validate([
            'statut' => 'required|in:en_cours,resolu,annule'
        ]);
        
        // Sauvegarder l'ancien statut
        $ancienStatut = $signalement->statut;
        
        // Mettre à jour le statut
        $signalement->update([
            'statut' => $request->statut,
            'updated_at' => now()
        ]);
        
        // Ajouter un commentaire si fourni
        if ($request->filled('commentaire')) {
            $commentaire = now()->format('d/m/Y H:i') . " - Statut changé de '{$ancienStatut}' à '{$request->statut}'\n";
            $commentaire .= "Commentaire: " . $request->commentaire . "\n---\n";
            
            // Vérifier si la colonne existe
            if ($signalement->getConnection()->getSchemaBuilder()->hasColumn($signalement->getTable(), 'commentaire_agent')) {
                if ($signalement->commentaire_agent) {
                    $signalement->commentaire_agent = $commentaire . $signalement->commentaire_agent;
                } else {
                    $signalement->commentaire_agent = $commentaire;
                }
                $signalement->save();
            }
        }
        
        // Message selon l'action
        $messages = [
            'en_cours' => 'Signalement pris en charge.',
            'resolu' => 'Signalement marqué comme résolu.',
            'annule' => 'Signalement annulé.'
        ];
        
        return back()->with('success', $messages[$request->statut] ?? 'Statut mis à jour.');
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