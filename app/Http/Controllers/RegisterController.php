<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'ville' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'Le nom est requis.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email n\'est pas valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'terms.required' => 'Vous devez accepter les conditions.',
            'terms.accepted' => 'Vous devez accepter les conditions.',
        ]);

        try {
            // Création de l'utilisateur
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'telephone' => $validated['telephone'] ?? null,
                'ville' => $validated['ville'] ?? null,
                'role' => 'agent',
                'status' => 'en_attente',
            ]);

            // Redirection avec message de succès
            return redirect()->route('login')
                ->with('success', '✅ Votre compte a été créé avec succès ! Votre compte sera activé après validation par l\'administrateur.');

        } catch (\Exception $e) {
            // En cas d'erreur
            return back()->withInput()
                ->with('error', '❌ Une erreur est survenue lors de la création du compte. Veuillez réessayer.');
        }
    }
}