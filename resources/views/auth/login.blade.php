@extends('layouts.appp')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #dee6f1ff 0%, #154cb1ff 100%);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    .login-wrapper {
        min-height: 85vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Glassmorphism Premium Card */
    .login-card {
        backdrop-filter: blur(18px);
        background: rgba(255, 255, 255, 0.15);
        padding: 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.7s ease;
        transition: transform .3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .login-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.25);
    }

    .login-subtitle {
        color: #eaf6ff;
        font-size: 1rem;
        opacity: 0.9;
    }

    .login-icon {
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

    .login-btn {
        padding: 12px;
        font-size: 18px;
        border-radius: 12px;
        font-weight: 600;
        background: white;
        color: #0d6efd;
        transition: .3s;
        border: none;
    }

    .login-btn:hover {
        background: #eaf3ff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,255,255,0.25);
    }

    .register-btn {
        padding: 12px;
        font-size: 16px;
        border-radius: 12px;
        font-weight: 600;
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.4);
        transition: .3s;
    }

    .register-btn:hover {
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
        margin-top: 20px;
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
    
    /* Messages d'alerte */
    .alert {
        border-radius: 12px;
        border: none;
    }
</style>

<div class="container login-wrapper">
    <div class="col-md-5">

        <div class="text-center mb-4">
            <i class="fas fa-shield-alt login-icon mb-3"></i>
            <h2 class="login-title">Connexion sécurisée</h2>
            <p class="login-subtitle">Accédez à votre espace personnel</p>
        </div>

        <div class="login-card">

            {{-- Messages de succès --}}
            @if(session('success'))
                <div class="alert alert-success text-center fw-semibold">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            {{-- Message d'erreur --}}
            @error('email')
                <div class="alert alert-danger text-center fw-semibold">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                </div>
            @enderror

            @error('password')
                <div class="alert alert-danger text-center fw-semibold">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Adresse Email</label>
                    <input 
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="exemple@gmail.com"
                        required
                        value="{{ old('email') }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Mot de passe</label>
                    <input 
                        type="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="********"
                        required>
                </div>

                <button type="submit" class="w-100 login-btn shadow-lg mb-3">
                    <i class="fas fa-unlock-alt me-2"></i> Se connecter
                </button>

                <div class="divider">
                    <span class="divider-text">Nouveau sur la plateforme ?</span>
                </div>

                <a href="{{ route('register') }}" class="w-100 register-btn d-block text-center text-decoration-none">
                    <i class="fas fa-user-plus me-2"></i> Devenir Agent
                </a>

            </form>

            <div class="mt-4 text-center">
                <small class="text-white opacity-75">
                    <i class="fas fa-lock me-1"></i> Vos données sont sécurisées et chiffrées
                </small>
            </div>

        </div>
    </div>
</div>

@endsection