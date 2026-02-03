<!-- NAVBAR PREMIUM -->
<nav class="navbar navbar-expand-lg navbar-premium fixed-top py-2">
    <div class="container d-flex align-items-center">

        <!-- Brand -->
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="/">
            <img src="https://cdn-icons-png.flaticon.com/512/4148/4148617.png"
                 alt="logo" width="42" class="me-2">
            <span class="fs-3">Gëstu Ndox Mi</span>
        </a>

        <!-- Toggler -->
       <button class="navbar-toggler border-0 position-relative" type="button" 
        data-bs-toggle="collapse" data-bs-target="#mainNav" 
        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="toggler-icon top-bar"></span>
    <span class="toggler-icon middle-bar"></span>
    <span class="toggler-icon bottom-bar"></span>
</button>

        <!-- Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item mx-lg-3">
                    <a class="nav-link premium-linking" href="{{ route('signalements.index') }}">
                        Accueil
                    </a>
                </li>

                <li class="nav-item mx-lg-3">
                    <a class="nav-link premium-linking" href="{{ route('signalements.create') }}">
                        Signaler un problème
                    </a>
                </li>

                <li class="nav-item mt-2 mt-lg-0">
                    <a class="btn btn-primary rounded-pill px-4 shadow premium-btn"
                       href="{{ route('login') }}">
                       <i class="fas fa-user-lock me-1"></i> Tableau de bord
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Pour éviter que le header recouvre le contenu -->
<div style="height: 85px;"></div>

<!-- STYLES PREMIUM -->
<style>
    /* NAVBAR PREMIUM */
    .navbar-premium {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.85);
        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }

    .premium-link {
        font-weight: 600;
        color: #ffffffff !important;
        position: relative;
        transition: 0.25s ease;
    }
    .premium-linking {
        font-weight: 600;
        color: #1365e0ff !important;
        position: relative;
        transition: 0.25s ease;
    }

    .premium-link::after {
        content: "";
        position: absolute;
        left: 0; bottom: -3px;
        width: 0%;
        height: 2px;
        background: #0e61ddff;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .premium-link:hover::after {
        width: 100%;
    }
    .premium-linking::after {
        content: "";
        position: absolute;
        left: 0; bottom: -3px;
        width: 0%;
        height: 2px;
        background: #0d6efd;
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .premium-linking:hover::after {
        width: 100%;
    }

    .premium-btn {
        font-weight: 600;
        transition: 0.3s ease;
    }
    .premium-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.2);
    }

    /* HERO PREMIUM */
    .hero-section {
        background: linear-gradient(135deg, #0d6efd, #0aa0ff);
        padding: 120px 0;
        position: relative;
        overflow: hidden;
    }

    .hero-title {
        animation: fadeInDown 0.8s ease;
    }
    .hero-btn:hover {
        transform: scale(1.05);
    }

    .filter-drop {
        filter: drop-shadow(0 10px 35px rgba(255,255,255,0.2));
    }

    /* Animation */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    /* Bars style */
.toggler-icon {
    display: block;
    width: 28px;
    height: 3px;
    margin: 6px auto;
    background: linear-gradient(45deg, #0d6efd, #4dabff);
    border-radius: 3px;
    transition: all 0.3s ease;
}

/* Animation when toggled */
.navbar-toggler.collapsed .top-bar {
    transform: rotate(0) translateY(0);
}
.navbar-toggler.collapsed .middle-bar {
    opacity: 1;
}
.navbar-toggler.collapsed .bottom-bar {
    transform: rotate(0) translateY(0);
}

.navbar-toggler:not(.collapsed) .top-bar {
    transform: rotate(45deg) translateY(8px);
}
.navbar-toggler:not(.collapsed) .middle-bar {
    opacity: 0;
}
.navbar-toggler:not(.collapsed) .bottom-bar {
    transform: rotate(-45deg) translateY(-8px);
}

/* Hover effect */
.navbar-toggler:hover .toggler-icon {
    filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
}
</style>
