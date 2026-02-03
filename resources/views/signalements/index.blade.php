@extends('layouts.app')

@section('content')

<!-- ========================================================= -->
<!--                     HERO SECTION PREMIUM                 -->
<!-- ========================================================= -->
<section class="hero-premium position-relative text-white py-5"
    style="
        background: linear-gradient(135deg, #0d6efd 0%, #094db1 50%, #073b85 100%);
        overflow: hidden;
    ">

    <!-- Animated gradient circles -->
    <div class="circle circle-1"></div>
    <div class="circle circle-2"></div>

    <div class="container d-flex flex-column flex-lg-row align-items-center justify-content-between">

        <!-- TEXT -->
        <div class="hero-left mb-5 mb-lg-0" style="max-width: 550px;">
            <span class="badge bg-white text-primary shadow-sm px-3 py-2 mb-3 fw-semibold">
                <i class="fas fa-shield-alt me-2"></i> Initiative citoyenne
            </span>

            <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">
                Protéger l’eau, <span class="text-warning">c’est protéger la vie</span>
            </h1>

            <p class="lead opacity-75 animate__animated animate__fadeInUp">
                Une application moderne qui permet aux citoyens de signaler les problèmes d’eau,
                de suivre leur résolution et de contribuer à une gestion durable de cette ressource vitale.
            </p>
        </div>

        <!-- ILLUSTRATION -->
        <div class="hero-right d-none d-lg-block">
            <img src="https://cdn-icons-png.flaticon.com/512/4148/4148641.png"
                 class="floating-img"
                 width="300">
        </div>
    </div>
</section>

<!-- Floating circles animation -->
<style>
.circle {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    animation: pulse 8s infinite alternate;
}
.circle-1 {
    width: 280px; height: 280px; top: -60px; right: -60px;
}
.circle-2 {
    width: 160px; height: 160px; bottom: -40px; left: -40px;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: .3; }
    100% { transform: scale(1.3); opacity: .6; }
}

.floating-img {
    animation: floaty 4s ease-in-out infinite;
}
@keyframes floaty {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}
</style>

<!-- ========================================================= -->
<!--                     FEATURES SECTION PRO                 -->
<!-- ========================================================= -->
<!-- ========================================================= -->
<!--                HERO FEATURES (PREMIUM SECTION)            -->
<!-- ========================================================= -->
<section id="features" class="py-6" style="background: #f7f9fc;">
    <div class="container">
<!-- Espace pour éviter que le header recouvre le contenu -->
<div style="height: 50px;"></div>
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3 shadow-sm"
                  style="background:linear-gradient(90deg,#0d6efd,#4dabff);color:white;border-radius:30px;">
                <i class="fas fa-gem me-2"></i> Fonctionnalités Premium
            </span>

            <h2 class="fw-bold display-5 mb-3" style="color:#0a2a45;">
                Une plateforme moderne, pensée pour vous
            </h2>

            <p class="text-muted lead">
                Des outils intelligents pour améliorer la gestion des problèmes dans votre communauté.
            </p>
        </div>

        <div class="row g-4">

            <!-- Feature 1 -->
            <div class="col-md-4">
                <div class="card feature-pro h-100 text-center shadow border-0 p-4 premium-card">
                    <div class="icon-wrap mb-3 premium-icon" style="background:#e3f2fd;">
                        <i class="fas fa-edit fa-2x" style="color:#0d6efd;"></i>
                    </div>
                    <h5 class="fw-bold" style="color:#0a2a45;">Signalement guidé</h5>
                    <p class="text-muted">
                        Un parcours fluide et intuitif pour vous accompagner étape par étape.
                    </p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-4">
                <div class="card feature-pro h-100 text-center shadow border-0 p-4 premium-card">
                    <div class="icon-wrap mb-3 premium-icon" style="background:#e8fce8;">
                        <i class="fas fa-map-marked-alt fa-2x" style="color:#28a745;"></i>
                    </div>
                    <h5 class="fw-bold" style="color:#0a2a45;">Localisation intelligente</h5>
                    <p class="text-muted">
                        Détection automatique de votre position pour une prise en charge rapide et précise.
                    </p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-md-4">
                <div class="card feature-pro h-100 text-center shadow border-0 p-4 premium-card">
                    <div class="icon-wrap mb-3 premium-icon" style="background:#fff6da;">
                        <i class="fas fa-sync-alt fa-2x" style="color:#f1c40f;"></i>
                    </div>
                    <h5 class="fw-bold" style="color:#0a2a45;">Suivi en temps réel</h5>
                    <p class="text-muted">
                        Consultez l’état de vos signalements en un clic via un tableau de bord dynamique.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.premium-card {
    border-radius: 16px;
    transition: all .3s ease;
}
.premium-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.1);
}
.premium-icon {
    width: 80px;
    height: 80px;
    border-radius: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Hover soft glow */
.premium-card:hover .premium-icon {
    box-shadow: 0 0 15px rgba(0,0,0,0.12);
}
</style>


<!-- ========================================================= -->
<!--                     STATS ULTRA PREMIUM                   -->
<!-- ========================================================= -->
<!-- Espace pour éviter que le header recouvre le contenu -->
<div style="height: 60px;"></div>
<section class="stats-section text-white py-5"
         style="background:linear-gradient(135deg,#0d6efd,#003b99);">
    <div class="container text-center">

        <h2 class="fw-bold display-6 mb-4">Notre impact en chiffres</h2>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="stat-box premium-stat">
                    <h3 class="display-4 fw-bold">1 200+</h3>
                    <p class="opacity-75">Signalements reçus</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-box premium-stat">
                    <h3 class="display-4 fw-bold">85%</h3>
                    <p class="opacity-75">Problèmes résolus</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-box premium-stat">
                    <h3 class="display-4 fw-bold">47</h3>
                    <p class="opacity-75">Communes impliquées</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.premium-stat {
    padding: 20px;
    border-radius: 20px;
    transition: 0.3s;
}
.premium-stat:hover {
    background: rgba(255,255,255,0.08);
    transform: scale(1.05);
}
</style>


<!-- ========================================================= -->
<!--                      FAQ ULTRA PREMIUM                    -->
<!-- ========================================================= -->
<section class="py-5" style="background:#f7f9fc;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3 shadow-sm text-white"
                  style="background:linear-gradient(90deg,#0d6efd,#4dabff);border-radius:30px;">
                <i class="fas fa-question-circle me-2"></i> FAQ
            </span>

            <h2 class="fw-bold display-6" style="color:#0a2a45;">Questions fréquentes</h2>
            <p class="text-muted">Découvrez les réponses aux questions les plus posées.</p>
        </div>

        <div class="accordion shadow-sm border-0" id="faqAccordion"
             style="border-radius:16px; overflow:hidden;">

            @foreach([
                ['Comment signaler un problème ?', 'Cliquez sur le bouton “Signaler un problème” puis laissez-vous guider.'],
                ['Mes informations sont-elles protégées ?', 'Oui, seules les équipes autorisées peuvent consulter vos données.'],
                ['Est-ce gratuit ?', 'La plateforme est entièrement gratuite pour tous les citoyens.'],
                ['Comment suivre un signalement ?', 'Accédez à votre tableau de bord pour voir l’évolution en temps réel.'],
                ['Que faire en cas d’urgence ?', 'Appelez les services de secours avant de faire un signalement.'],
            ] as $i => $faq)

                <div class="accordion-item border-0 mb-2 premium-faq">
                    <h2 class="accordion-header">
                        <button class="accordion-button @if($i>0) collapsed @endif fw-bold"
                                style="background:white; border-radius:12px;"
                                data-bs-toggle="collapse"
                                data-bs-target="#f{{ $i }}">
                            {{ $faq[0] }}
                        </button>
                    </h2>
                    <div id="f{{ $i }}" class="accordion-collapse collapse @if($i==0) show @endif">
                        <div class="accordion-body text-muted">
                            {{ $faq[1] }}
                        </div>
                    </div>
                </div>

            @endforeach

        </div>
    </div>
</section>

<style>
.premium-faq .accordion-button:not(.collapsed) {
    background: #eef6ff;
    color: #0d6efd;
    box-shadow: none;
}
.premium-faq .accordion-button {
    transition: .3s;
}
.premium-faq .accordion-button:hover {
    background: #f4f4f4;
}
</style>


@endsection
