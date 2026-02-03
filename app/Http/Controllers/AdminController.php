<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Signalement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    /**
     * Dashboard Super Admin
     */
    public function dashboard()
    {
        // Signalements avec leurs agents
        $signalements = Signalement::with('agent')->latest()->get();

        // Agents avec le nombre de signalements assignés
        $agents = User::where('role', 'agent')
                     ->withCount(['signalementsAssignes as signalements_count'])
                     ->get();

        // Statistiques
        $stats = [
            'total'      => Signalement::count(),
            'en_attente' => Signalement::where('statut', 'en_attente')->count(),
            'en_cours'   => Signalement::where('statut', 'en_cours')->count(),
            'resolus'    => Signalement::where('statut', 'resolu')->count(),
            'annules'    => Signalement::where('statut', 'annule')->count(),
            'assignes'   => Signalement::whereNotNull('agent_id')->count(),
            'non_assignes' => Signalement::whereNull('agent_id')->count(),
        ];

        return view('admin.dashboard', compact(
            'signalements',
            'agents',
            'stats'
        ));
    }

    /**
     * Liste des agents pour gestion
     */
    public function listeAgents()
    {
        $agents = User::where('role', 'agent')
                     ->orderBy('status')
                     ->orderBy('created_at', 'desc')
                     ->get();

        // Regrouper par statut pour l'affichage
        $agentsParStatut = [
            'en_attente' => $agents->where('status', 'en_attente'),
            'actif' => $agents->where('status', 'actif'),
            'refuse' => $agents->where('status', 'refuse'),
            'inact' => $agents->where('status', 'inact'),
        ];

        return view('admin.agents.index', compact('agents', 'agentsParStatut'));
    }

    /**
     * Valider un agent (en_attente → actif)
     */
    public function validerAgent($id)
    {
        $agent = User::where('id', $id)
                    ->where('role', 'agent')
                    ->firstOrFail();

        $agent->update([
            'status' => 'actif',
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "✅ Agent <strong>{$agent->name}</strong> validé avec succès !");
    }

    /**
     * Refuser un agent (en_attente → refuse)
     */
    public function refuserAgent($id)
    {
        $agent = User::where('id', $id)
                    ->where('role', 'agent')
                    ->firstOrFail();

        $agent->update([
            'status' => 'refuse'
        ]);

        return back()->with('success', "❌ Agent <strong>{$agent->name}</strong> refusé.");
    }

    /**
     * Désactiver un agent (actif → inact)
     */
    public function desactiverAgent($id)
    {
        $agent = User::where('id', $id)
                    ->where('role', 'agent')
                    ->firstOrFail();

        DB::transaction(function () use ($agent) {
            $agent->update([
                'status' => 'inact'
            ]);

            // Désassigner tous les signalements de cet agent
            Signalement::where('agent_id', $agent->id)
                      ->update(['agent_id' => null]);
        });

        return back()->with('success', "⚠️ Agent <strong>{$agent->name}</strong> désactivé. Ses signalements ont été désassignés.");
    }

    /**
     * Réactiver un agent (inact/refuse → actif)
     */
    public function reactiverAgent($id)
    {
        $agent = User::where('id', $id)
                    ->where('role', 'agent')
                    ->firstOrFail();

        if (!in_array($agent->status, ['inact', 'refuse'])) {
            return back()->with('error', "Cet agent n'est pas inactif ou refusé.");
        }

        $agent->update([
            'status' => 'actif'
        ]);

        return back()->with('success', "🔄 Agent <strong>{$agent->name}</strong> réactivé.");
    }

    /**
     * ==============================
     * MÉTHODES POUR LES SIGNALEMENTS
     * ==============================
     */

    /**
     * Liste des signalements pour super admin
     */
    public function listeSignalements()
    {
        $signalements = Signalement::with(['agent'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.signalements.index', compact('signalements'));
    }

    /**
     * Afficher un signalement avec les fonctionnalités super admin
     */
    public function showSuper($id)
    {
        $signalement = Signalement::with(['agent'])->findOrFail($id);
        
        // Récupérer TOUS les agents actifs
        $agents = User::where('role', 'agent')
                     ->where('status', 'actif')
                     ->orderBy('name')
                     ->get();

        return view('admin.signalements.show', compact('signalement', 'agents'));
    }

    /**
     * Assigner un signalement à un agent
     */
    public function assign(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $signalement = Signalement::findOrFail($id);
        
        // Enregistrer l'ancien agent si existant
        $oldAgent = $signalement->agent;
        
        // Mettre à jour le signalement
        $signalement->update([
            'agent_id' => $request->agent_id,
            'statut' => 'en_cours',
            'assigned_at' => now()
        ]);

        $newAgent = User::find($request->agent_id);
        
        // Ajouter une note d'assignation
        if ($request->notes || $oldAgent) {
            $note = '[' . now()->format('d/m/Y H:i') . '] ';
            
            if ($oldAgent && $oldAgent->id != $request->agent_id) {
                $note .= "Réassignation : " . $oldAgent->name . " → " . $newAgent->name;
            } else {
                $note .= "Assigné à : " . $newAgent->name;
            }
            
            if ($request->notes) {
                $note .= "\n" . $request->notes;
            }
            
            $signalement->update([
                'commentaire_agent' => ($signalement->commentaire_agent ? $signalement->commentaire_agent . "\n\n" : '') . $note
            ]);
        }

        return redirect()->back()
            ->with('success', 'Signalement assigné à ' . $newAgent->name . ' avec succès !');
    }

    /**
     * Mettre à jour le statut d'un signalement (version super admin)
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,resolu,annule',
            'commentaire' => 'nullable|string',
        ]);

        $signalement = Signalement::findOrFail($id);
        
        // Si on passe à résolu et qu'il y a un agent assigné, noter qui a résolu
        if ($request->statut == 'resolu' && $signalement->agent_id) {
            $commentaire = 'Résolu par SUPER ADMIN ' . Auth::user()->name;
            if ($request->commentaire) {
                $commentaire .= ' - ' . $request->commentaire;
            }
        } else {
            $commentaire = $request->commentaire;
        }

        $signalement->update([
            'statut' => $request->statut,
            'commentaire_agent' => ($signalement->commentaire_agent ? $signalement->commentaire_agent . "\n\n" : '') 
                . 'Statut changé en ' . $request->statut 
                . ' par SUPER ADMIN le ' . now()->format('d/m/Y H:i')
                . ($commentaire ? "\n" . $commentaire : '')
        ]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Générer un rapport PDF
     */
    public function generateReport(Request $request, $id)
    {
        $signalement = Signalement::with(['agent'])->findOrFail($id);
        
        $data = [
            'signalement' => $signalement,
            'title' => $request->report_title ?? 'Rapport Signalement #' . $signalement->id,
            'include_details' => $request->boolean('include_details', true),
            'include_user' => $request->boolean('include_user', true),
            'include_location' => $request->boolean('include_location', true),
            'comments' => $request->comments,
        ];

        $pdf = PDF::loadView('admin.reports.signalement', $data);
        return $pdf->download('rapport-signalement-' . $signalement->id . '-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Ajouter une note interne
     */
    public function addNote(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string',
            'note_type' => 'required|in:interne,technique,suivi,rapport',
        ]);

        $signalement = Signalement::findOrFail($id);
        
        $nouvelleNote = '[' . $request->note_type . ' - ' . now()->format('d/m/Y H:i') . '] ' . $request->content;
        
        $signalement->update([
            'commentaire_agent' => ($signalement->commentaire_agent ? $signalement->commentaire_agent . "\n\n" : '') . $nouvelleNote
        ]);

        return redirect()->back()->with('success', 'Note ajoutée avec succès.');
    }

    /**
     * Contacter le citoyen
     */
    public function contactCitizen(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $signalement = Signalement::findOrFail($id);
        
        if (!$signalement->email) {
            return redirect()->back()->with('error', 'Aucun email fourni pour ce signalement.');
        }

        // Logique d'envoi d'email ici
        // Mail::to($signalement->email)->send(new ContactCitizenMail($request->all()));
        
        // Enregistrer l'action dans les commentaires
        $signalement->update([
            'commentaire_agent' => ($signalement->commentaire_agent ? $signalement->commentaire_agent . "\n\n" : '') 
                . 'Email envoyé au citoyen le ' . now()->format('d/m/Y H:i') 
                . ' - Sujet: ' . $request->subject
        ]);

        return redirect()->back()->with('success', 'Message envoyé au citoyen.');
    }

    /**
     * Mettre à jour les métadonnées
     */
    public function updateMetadata(Request $request, $id)
    {
        $request->validate([
            'priorite' => 'nullable|in:low,medium,high',
            'categorie' => 'nullable|string',
            'tags' => 'nullable|string',
            'urgence' => 'boolean',
            'date_limite' => 'nullable|date',
        ]);

        $signalement = Signalement::findOrFail($id);
        
        $signalement->update([
            'priorite' => $request->priorite,
            'categorie' => $request->categorie,
            'tags' => $request->tags,
            'urgence' => $request->boolean('urgence', false),
            'date_limite' => $request->date_limite,
        ]);

        return redirect()->back()->with('success', 'Métadonnées mises à jour.');
    }

    /**
     * Exporter les données du signalement
     */
    public function export($id)
    {
        $signalement = Signalement::with(['agent'])->findOrFail($id);
        
        $data = [
            'id' => $signalement->id,
            'type' => $signalement->type,
            'description' => $signalement->description,
            'statut' => $signalement->statut,
            'priorite' => $signalement->priorite,
            'urgence' => $signalement->urgence,
            'date_creation' => $signalement->created_at->format('Y-m-d H:i:s'),
            'date_maj' => $signalement->updated_at->format('Y-m-d H:i:s'),
            'localisation' => [
                'ville' => $signalement->ville,
                'adresse' => $signalement->adresse,
                'latitude' => $signalement->latitude,
                'longitude' => $signalement->longitude,
            ],
            'citoyen' => [
                'nom' => $signalement->nom,
                'email' => $signalement->email,
                'telephone' => $signalement->telephone,
            ],
            'agent_assigné' => $signalement->agent ? [
                'nom' => $signalement->agent->name,
                'email' => $signalement->agent->email,
            ] : null,
            'commentaires' => $signalement->commentaire_agent,
            'exporté_le' => now()->format('Y-m-d H:i:s'),
        ];

        return response()->json($data);
    }

    /**
     * Télécharger l'image du signalement
     */
    public function downloadImage($id)
    {
        $signalement = Signalement::findOrFail($id);
        
        if (!$signalement->image) {
            abort(404, 'Aucune image disponible pour ce signalement.');
        }

        $path = storage_path('app/public/' . $signalement->image);
        
        if (!file_exists($path)) {
            abort(404, 'Fichier image introuvable.');
        }

        return response()->download($path, 'signalement-' . $signalement->id . '-' . basename($signalement->image));
    }

    /**
     * Statistiques détaillées
     */
    public function statistiques()
    {
        $stats = [
            'total' => Signalement::count(),
            'en_attente' => Signalement::where('statut', 'en_attente')->count(),
            'en_cours' => Signalement::where('statut', 'en_cours')->count(),
            'resolu' => Signalement::where('statut', 'resolu')->count(),
            'annule' => Signalement::where('statut', 'annule')->count(),
            
            'par_type' => Signalement::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->orderBy('count', 'desc')
                ->get(),
            
            'par_ville' => Signalement::selectRaw('ville, COUNT(*) as count')
                ->whereNotNull('ville')
                ->groupBy('ville')
                ->orderBy('count', 'desc')
                ->take(10)
                ->get(),
            
            'par_jour' => Signalement::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            
            'performance_agents' => User::where('role', 'agent')
                ->withCount(['signalementsAssignes as total_assignes'])
                ->withCount(['signalementsAssignes as resolus_count' => function($query) {
                    $query->where('statut', 'resolu');
                }])
                ->having('total_assignes', '>', 0)
                ->get()
                ->map(function($agent) {
                    $agent->taux_resolution = $agent->total_assignes > 0 
                        ? round(($agent->resolus_count / $agent->total_assignes) * 100, 2)
                        : 0;
                    return $agent;
                })
                ->sortByDesc('taux_resolution'),
        ];

        return view('admin.statistiques', compact('stats'));
    }

    /**
     * Rapports globaux
     */
    public function rapports()
    {
        $rapports = [
            'derniers_7_jours' => Signalement::where('created_at', '>=', now()->subDays(7))->count(),
            'dernier_mois' => Signalement::where('created_at', '>=', now()->subDays(30))->count(),
            'taux_resolution' => Signalement::count() > 0 
                ? round((Signalement::where('statut', 'resolu')->count() / Signalement::count()) * 100, 2)
                : 0,
            'temps_moyen_resolution' => $this->calculerTempsMoyenResolution(),
        ];

        return view('admin.rapports', compact('rapports'));
    }

    /**
     * Méthode helper pour calculer le temps moyen de résolution
     */
    private function calculerTempsMoyenResolution()
    {
        $signalementsResolus = Signalement::where('statut', 'resolu')
            ->whereNotNull('updated_at')
            ->get();

        if ($signalementsResolus->isEmpty()) {
            return 'N/A';
        }

        $totalHeures = 0;
        $count = 0;

        foreach ($signalementsResolus as $signalement) {
            $diffHeures = $signalement->created_at->diffInHours($signalement->updated_at);
            $totalHeures += $diffHeures;
            $count++;
        }

        $moyenneHeures = $totalHeures / $count;

        if ($moyenneHeures < 24) {
            return round($moyenneHeures, 1) . ' heures';
        } else {
            return round($moyenneHeures / 24, 1) . ' jours';
        }
    }

    /**
     * Recherche avancée de signalements
     */
    public function recherche(Request $request)
    {
        $query = Signalement::with(['agent']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        if ($request->filled('ville')) {
            $query->where('ville', 'like', '%' . $request->ville . '%');
        }

        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        $signalements = $query->orderBy('created_at', 'desc')->paginate(20);
        $agents = User::where('role', 'agent')->where('status', 'actif')->get();

        return view('admin.signalements.recherche', compact('signalements', 'agents'));
    }

    /**
     * Générer un rapport mensuel
     */
    public function rapportMensuel(Request $request)
    {
        $request->validate([
            'mois' => 'required|date_format:Y-m',
        ]);

        $date = \Carbon\Carbon::createFromFormat('Y-m', $request->mois);
        $debutMois = $date->startOfMonth();
        $finMois = $date->endOfMonth();

        $stats = [
            'mois' => $debutMois->format('F Y'),
            'total' => Signalement::whereBetween('created_at', [$debutMois, $finMois])->count(),
            'par_type' => Signalement::selectRaw('type, COUNT(*) as count')
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->groupBy('type')
                ->get(),
            'par_statut' => Signalement::selectRaw('statut, COUNT(*) as count')
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->groupBy('statut')
                ->get(),
            'par_jour' => Signalement::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];

        $pdf = PDF::loadView('admin.reports.mensuel', $stats);
        return $pdf->download('rapport-mensuel-' . $request->mois . '.pdf');
    }

    /**
     * Assigner un agent rapidement (méthode AJAX optionnelle)
     */
    public function quickAssign(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|exists:users,id',
        ]);

        $signalement = Signalement::findOrFail($id);
        $agent = User::find($request->agent_id);

        $signalement->update([
            'agent_id' => $agent->id,
            'statut' => 'en_cours',
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Signalement assigné à ' . $agent->name,
                'agent' => [
                    'id' => $agent->id,
                    'name' => $agent->name,
                    'email' => $agent->email,
                ]
            ]);
        }

        return back()->with('success', 'Signalement assigné à ' . $agent->name);
    }
}