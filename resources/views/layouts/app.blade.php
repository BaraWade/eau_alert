<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gëstu Ndox Mi - Système d'Alerte Hydrique</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-sA+e2H6elAwlFzTf38FZQ5eC5pVQ9X+Igtprf4S+R0M=" crossorigin=""/>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0066ff;
            --primary-dark: #0052d4;
            --primary-light: #e6f0ff;
            --secondary: #667085;
            --success: #22c55e;
            --info: #0ea5e9;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #111827;
            --border-radius: 14px;
            --shadow-sm: 0 2px 8px rgba(0, 102, 255, 0.08);
            --shadow-md: 0 6px 20px rgba(0, 102, 255, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 102, 255, 0.18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #1f2937;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ================= NAVBAR PREMIUM ================= */
        .navbar-premium {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow-lg);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 102, 255, 0.1);
            padding: 0.75rem 0;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), #3b82f6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        .brand-icon i {
            color: white;
            font-size: 1.5rem;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            color: var(--dark);
            font-weight: 900;
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-subtitle {
            color: var(--secondary);
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Navbar Links */
        .navbar-nav-premium {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-item-premium {
            position: relative;
        }

        .nav-link-premium {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link-premium:hover {
            color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        .nav-link-premium.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-link-premium.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
            border-radius: 2px;
        }

        /* Navbar Button */
        .nav-btn-premium {
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .nav-btn-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* Mobile Menu Toggle */
        .navbar-toggler-premium {
            display: none;
            background: none;
            border: none;
            color: var(--primary);
            font-size: 1.5rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-toggler-premium:hover {
            background: var(--primary-light);
        }

        /* ================= MAIN CONTENT ================= */
        .main-container {
            flex: 1;
            padding-top: 85px; /* Pour compenser le header fixe */
            padding-bottom: 100px; /* Pour compenser le footer */
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            padding-left: 2rem;
            padding-right: 2rem;
        }

        /* ================= FOOTER STYLES ================= */
        .main-footer {
            background: linear-gradient(135deg, #111827 0%, #1e293b 100%);
            color: white;
            padding: 3rem 0 2rem;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .footer-brand h3 {
            color: white;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .footer-brand p {
            color: #94a3b8;
            margin-bottom: 1.5rem;
        }

        .footer-links h4 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .copyright {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* ================= CARD STYLES ================= */
        .card {
            border: none;
            border-radius: var(--border-radius);
            background: white;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.5rem 2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .card-body {
            padding: 2rem;
        }

        /* ================= BUTTON STYLES ================= */
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        /* ================= RESPONSIVE DESIGN ================= */
        @media (max-width: 991.98px) {
            .navbar-toggler-premium {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .navbar-nav-premium {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 1rem;
                box-shadow: var(--shadow-lg);
                border-radius: var(--border-radius);
                margin-top: 1rem;
                gap: 0.5rem;
            }

            .navbar-nav-premium.active {
                display: flex;
            }

            .nav-item-premium {
                width: 100%;
            }

            .nav-link-premium {
                width: 100%;
                justify-content: flex-start;
            }

            .navbar-container {
                padding: 0 1rem;
            }

            .main-container {
                padding-left: 1rem;
                padding-right: 1rem;
                padding-top: 95px;
            }

            .footer-container {
                padding: 0 1rem;
            }
        }

        @media (max-width: 767.98px) {
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }

            .brand-title {
                font-size: 1.25rem;
            }

            .brand-subtitle {
                font-size: 0.7rem;
            }
        }

        @media (max-width: 575.98px) {
            .main-container {
                padding-top: 105px;
            }
        }

        /* ================= ANIMATIONS ================= */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* ================= UTILITY CLASSES ================= */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar-premium">
        <div class="navbar-container">
            <!-- Brand -->
            <a href="/" class="brand-logo-container">
                <div class="brand-icon">
                    <i class="fas fa-water"></i>
                </div>
                <div class="brand-text">
                    <h1 class="brand-title">Gëstu Ndox Mi</h1>
                    <span class="brand-subtitle">Système d'Alerte Hydrique</span>
                </div>
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler-premium" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navigation Links -->
            <ul class="navbar-nav-premium" id="navbarMenu">
                <li class="nav-item-premium">
                    <a href="{{ route('signalements.index') }}" class="nav-link-premium {{ request()->routeIs('signalements.index') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Accueil</span>
                    </a>
                </li>
                <li class="nav-item-premium">
                    <a href="{{ route('signalements.create') }}" class="nav-link-premium {{ request()->routeIs('signalements.create') ? 'active' : '' }}">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Signaler un problème</span>
                    </a>
                </li>
                <li class="nav-item-premium">
                    <a href="{{ route('login') }}" class="nav-btn-premium">
                        <i class="fas fa-user-lock"></i>
                        <span>Tableau de bord</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-container">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>Gëstu Ndox Mi</h3>
                    <p>Système de surveillance et d'alerte hydrique en temps réel. Protégez votre environnement grâce à notre technologie de pointe.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="{{ route('signalements.index') }}"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                        <li><a href="{{ route('signalements.create') }}"><i class="fas fa-chevron-right"></i> Signaler un problème</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Carte Interactive</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Historique des Alertes</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Rapports</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Ressources</h4>
                    <ul>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Documentation</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Guide d'utilisation</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> API</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Support Technique</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="mailto:contact@gestundoxmi.com"><i class="fas fa-envelope me-2"></i> contact@gestundoxmi.com</a></li>
                        <li><a href="tel:+221338899001"><i class="fas fa-phone me-2"></i> +221 33 889 90 01</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt me-2"></i> Dakar, Sénégal</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    <p>&copy; 2024 Gëstu Ndox Mi. Tous droits réservés.</p>
                </div>
                <div>
                    <a href="#" class="text-muted me-3" style="text-decoration: none;">Politique de confidentialité</a>
                    <a href="#" class="text-muted" style="text-decoration: none;">Conditions d'utilisation</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-o9N1j6k3ggJ+2Vq4Y5svJWr5hJv1bZyXShvP2n0iC2k=" crossorigin=""></script>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const navbarMenu = document.getElementById('navbarMenu');

            if (mobileMenuToggle && navbarMenu) {
                mobileMenuToggle.addEventListener('click', function() {
                    navbarMenu.classList.toggle('active');
                    
                    // Change icon
                    const icon = this.querySelector('i');
                    if (navbarMenu.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });

                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (!navbarMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                        navbarMenu.classList.remove('active');
                        const icon = mobileMenuToggle.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }

            // Active link highlight
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link-premium');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
                
                // Handle click events
                link.addEventListener('click', function(e) {
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Close mobile menu after click
                    if (window.innerWidth <= 991) {
                        navbarMenu.classList.remove('active');
                        const icon = mobileMenuToggle.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId !== '#') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 85,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // Animation for cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe cards in content
            document.querySelectorAll('.card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });

            // Add loading animation
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html>