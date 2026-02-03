<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        // Validation
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email n\'est pas valide.',
            'password.required' => 'Le mot de passe est requis.',
        ]);

        // Tentative de connexion
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Vérification du statut
            if ($user->status === 'en_attente') {
                Auth::logout();
                return back()->withErrors([
                    'email' => '⏳ Votre compte est en attente de validation par l\'administrateur.',
                ])->withInput();
            }
            
            if ($user->status !== 'actif') {
                Auth::logout();
                return back()->withErrors([
                    'email' => '❌ Votre compte n\'est pas actif. Contactez l\'administrateur.',
                ])->withInput();
            }
            
            // Redirection selon le rôle
            if ($user->role === 'super_admin' || $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            if ($user->role === 'agent') {
                return redirect()->route('agent.dashboard');
            }
            
            // Par défaut
            return redirect('/');
        }

        // Si l'authentification échoue
        return back()->withErrors([
            'email' => '❌ Les identifiants sont incorrects.',
        ])->withInput();
    }

    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        // Validation des données (SEULEMENT les champs qui existent dans la table users)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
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
            // Création de l'utilisateur (SEULEMENT les champs qui existent dans la table users)
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'agent', // Rôle par défaut pour l'inscription
                'status' => 'en_attente', // Statut par défaut pour les nouveaux agents
                'email_verified_at' => null, // Pas encore vérifié
            ]);

            // Redirection avec message de succès
            return redirect()->route('login')
                ->with('success', '✅ Votre compte agent a été créé avec succès ! Il sera activé après validation par l\'administrateur.');

        } catch (\Exception $e) {
            // En cas d'erreur
            return back()->withInput()
                ->with('error', '❌ Une erreur est survenue lors de la création du compte : ' . $e->getMessage());
        }
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}