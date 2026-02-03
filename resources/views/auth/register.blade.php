@extends('layouts.appp')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #dee6f1ff 0%, #154cb1ff 100%);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    .register-wrapper {
        min-height: 90vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-card {
        backdrop-filter: blur(18px);
        background: rgba(255, 255, 255, 0.15);
        padding: 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.7s ease;
        transition: transform .3s ease;
        width: 100%;
        max-width: 500px;
    }

    .register-card:hover {
        transform: translateY(-5px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .register-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.25);
    }

    .register-subtitle {
        color: #eaf6ff;
        font-size: 1rem;
        opacity: 0.9;
    }

    .register-icon {
        font-size: 70px;
        color: white;
        filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3));
    }

    .form-label {
        color: #fff;
        font-weight: 500;
    }

    .form-control-lg {
        background: rgba(255,255,255,0.25);
        border: none;
        height: 50px;
        color: white;
        border-radius: 12px;
        backdrop-filter: blur(4px);
    }

    .form-control-lg::placeholder {
        color: #e2e2e2;
    }

    .form-control-lg:focus {
        outline: none;
        border: 2px solid #fff !important;
        background: rgba(255,255,255,0.35);
        box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .register-btn {
        padding: 12px;
        font-size: 18px;
        border-radius: 12px;
        font-weight: 600;
        background: #0d6efd;
        color: white;
        transition: .3s;
        border: none;
    }

    .register-btn:hover {
        background: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
    }

    .login-link-btn {
        padding: 12px;
        font-size: 16px;
        border-radius: 12px;
        font-weight: 600;
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.4);
        transition: .3s;
    }

    .login-link-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        transform: translateY(-2px);
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    .divider-text {
        padding: 0 15px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
    }

    .info-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
        border-left: 4px solid #0d6efd;
    }

    .info-box p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
    }

    .info-box i {
        color: #0d6efd;
        margin-right: 10px;
    }

    .agent-badge {
        background: rgba(13, 110, 253, 0.2);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 15px;
        border: 1px solid rgba(13, 110, 253, 0.4);
    }

    .password-hint {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.7);
        margin-top: 5px;
    }
</style>

<div class="container register-wrapper">
    <div class="col-md-6">

        <div class="text-center mb-4">
            <i class="fas fa-user-plus register-icon mb-3"></i>
            <h2 class="register-title">Devenir Agent SEN'EAU</h2>
            <p class="register-subtitle">Rejoignez notre équipe pour gérer les signalements</p>
            <span class="agent-badge">
                <i class="fas fa-id-badge me-1"></i> Compte Agent
            </span>
        </div>

        <div class="register-card">

            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> Votre compte sera en attente de validation par l'administrateur avant de pouvoir accéder à la plateforme.</p>
            </div>

            <!-- Messages d'erreur/succès -->
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nom complet -->
                <div class="mb-3">
                    <label class="form-label">Nom complet *</label>
                    <input 
                        type="text"
                        name="name"
                        class="form-control form-control-lg"
                        placeholder="Votre nom et prénom"
                        required
                        value="{{ old('name') }}">
                    @error('name')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input 
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="exemple@gmail.com"
                        required
                        value="{{ old('email') }}">
                    @error('email')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="mb-3">
                    <label class="form-label">Mot de passe *</label>
                    <input 
                        type="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="********"
                        required>
                    <div class="password-hint">
                        <i class="fas fa-shield-alt"></i> Minimum 8 caractères
                    </div>
                    @error('password')
                        <small class="text-warning">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Confirmation mot de passe -->
                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe *</label>
                    <input 
                        type="password"
                        name="password_confirmation"
                        class="form-control form-control-lg"
                        placeholder="********"
                        required>
                </div>

                <!-- Champ caché pour le rôle agent -->
                <input type="hidden" name="role" value="agent">

                <!-- Conditions d'utilisation -->
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                    <label class="form-check-label text-white" for="terms">
                        J'accepte les conditions d'utilisation
                    </label>
                    @error('terms')
                        <small class="text-warning d-block">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Bouton d'inscription -->
                <button type="submit" class="w-100 register-btn shadow-lg mb-3">
                    <i class="fas fa-user-check me-2"></i> Créer mon compte agent
                </button>

                <!-- Lien vers login -->
                <div class="divider">
                    <span class="divider-text">Déjà un compte ?</span>
                </div>

                <a href="{{ route('login') }}" class="w-100 login-link-btn d-block text-center text-decoration-none">
                    <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                </a>

            </form>

            <!-- Message info -->
            <div class="mt-4 text-center">
                <small class="text-white opacity-75">
                    <i class="fas fa-clock me-1"></i> Validation sous 24-48h après inscription
                </small>
            </div>

        </div>
    </div>
</div>

@endsection