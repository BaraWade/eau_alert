<?php

namespace App\Http\Controllers;

use App\Models\Signalement;
use App\Models\User; // Ajoutez cette ligne
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SignalementController extends Controller
{
    // Affiche la liste des signalements
    public function index()
    {
        $signalements = Signalement::latest()->get();
        return view('signalements.index', compact('signalements'));
    }

    // Formulaire d'ajout
    public function create()
    {
        return view('signalements.create');
    }

    // Enregistrer un signalement
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'statut' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'nom' => 'required|string',
            'email' => 'required|email',
            'telephone' => 'nullable|string',
        ]);

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $adresse = null;

        // ========= RÉCUPÉRATION AUTOMATIQUE DE L'ADRESSE =========
        if ($latitude && $longitude) {
            try {
                $response = Http::get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'json'
                ]);

                if ($response->successful()) {
                    $adresse = $response['display_name'] ?? null;
                }
            } catch (\Exception $e) {
                \Log::error("Erreur reverse geocoding : " . $e->getMessage());
            }
        }

        // Préparation des données à enregistrer
        $data = $request->only([
            'type', 'description', 'statut',
            'latitude', 'longitude',
            'nom', 'email', 'telephone'
        ]);

        $data['adresse'] = $adresse;

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->image->store('signalements', 'public');
        }

        Signalement::create($data);

        return redirect()->route('signalements.index')
            ->with('success', 'Signalement ajouté avec adresse automatiquement détectée !');
    }

    // Détails d'un signalement - CORRIGÉ
    public function show($id)
    {
        $signalement = Signalement::findOrFail($id);
        
        // Initialiser $agents comme une collection vide
        $agents = collect();
        
        // Récupérer les agents seulement si l'utilisateur est authentifié et est admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            $agents = User::where('role', 'agent')
                        ->where('status', 'actif')
                        ->get();
        }
        
        return view('signalements.show', compact('signalement', 'agents'));
    }

    public function update(Request $request, Signalement $signalement)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,resolu,annule',
        ]);

        $signalement->update([
            'statut' => $request->statut,
        ]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès !');
    }

    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,resolu,annule'
        ]);

        $signalement = Signalement::findOrFail($id);
        $signalement->statut = $request->statut;
        $signalement->save();

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
}