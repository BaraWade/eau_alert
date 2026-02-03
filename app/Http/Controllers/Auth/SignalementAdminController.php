<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Signalement;
use App\Models\User;
use Illuminate\Http\Request;

class SignalementAdminController extends Controller
{
    // Affiche la liste des signalements (vue admin)
    public function index()
    {
        $signalements = Signalement::with('agent')->latest()->paginate(20);
        return view('admin.signalements.index', compact('signalements'));
    }

    // Détails d'un signalement (vue admin)
    public function show($id)
    {
        $signalement = Signalement::with(['agent', 'user'])->findOrFail($id);
        
        // Récupérer les agents
        $agents = User::where('role', 'agent')
                     ->where('status', 'actif')
                     ->get();
        
        return view('admin.signalements.show', compact('signalement', 'agents'));
    }

    // Assigner un agent (admin seulement)
    public function assign(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
            'reason' => 'nullable|string|max:500'
        ]);

        $signalement = Signalement::findOrFail($id);
        
        // Vérifier si l'utilisateur est bien un agent
        $agent = User::find($request->agent_id);
        if (!$agent || $agent->role !== 'agent') {
            return back()->with('error', 'L\'utilisateur sélectionné n\'est pas un agent.');
        }

        // Mise à jour
        $signalement->update([
            'agent_id' => $request->agent_id,
            'statut' => 'en_cours', // Le signalement passe automatiquement en cours
            'notes_assignation' => $request->notes ?? $request->reason,
            'date_assignation' => now()
        ]);

        return back()->with('success', 'Agent assigné avec succès !');
    }

    // Mettre à jour le statut (admin seulement - pas résolu)
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,annule' // supprimé 'resolu'
        ]);

        $signalement = Signalement::findOrFail($id);
        
        // Empêcher l'admin de marquer comme résolu
        if ($request->statut == 'resolu') {
            return back()->with('error', 'Seuls les agents peuvent marquer un signalement comme résolu.');
        }

        $signalement->update(['statut' => $request->statut]);

        $message = match($request->statut) {
            'en_cours' => 'Signalement mis en cours',
            'annule' => 'Signalement annulé',
            default => 'Statut mis à jour'
        };

        return back()->with('success', $message);
    }

    // Mettre à jour la priorité
    public function updatePriority(Request $request, $id)
    {
        $request->validate([
            'priorite' => 'required|in:low,medium,high,urgent',
            'priority_reason' => 'nullable|string|max:500'
        ]);

        $signalement = Signalement::findOrFail($id);
        $signalement->update([
            'priorite' => $request->priorite,
            'priority_reason' => $request->priority_reason
        ]);

        return back()->with('success', 'Priorité mise à jour avec succès.');
    }

    // Dashboard admin
    public function dashboard()
    {
        $total = Signalement::count();
        $enAttente = Signalement::where('statut', 'en_attente')->count();
        $enCours = Signalement::where('statut', 'en_cours')->count();
        $resolus = Signalement::where('statut', 'resolu')->count();
        $agents = User::where('role', 'agent')->where('status', 'actif')->get();
        
        return view('admin.dashboard', compact('total', 'enAttente', 'enCours', 'resolus', 'agents'));
    }
}