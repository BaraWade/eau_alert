<footer class="text-white mt-auto pt-4 pb-3" style="
    background: linear-gradient(135deg, #043c8fff 0%, #0a83ff 100%);
    box-shadow: 0 -4px 20px rgba(0,0,0,0.15);
">
    <div class="container">

        <!-- Ligne principale -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

            <!-- Logo + Texte -->
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <div class="me-2 d-flex justify-content-center align-items-center" 
                     style="width:40px;height:40px;border-radius:8px;background:white;">
                    <i class="fas fa-water text-primary"></i>
                </div>
                <div class="fw-semibold">
                    &copy; {{ date('Y') }} <span class="fw-bold">Alertes Eau</span>.  
                    <span class="opacity-75">Tous droits réservés.</span>
                </div>
            </div>

            <!-- Liens -->
            <div class="footer-links d-flex gap-3">
                <a href="#" class="text-white text-decoration-none premium-link">Accueil</a>
                <a href="#" class="text-white text-decoration-none premium-link">Contact</a>
                <a href="#" class="text-white text-decoration-none premium-link">À propos</a>
            </div>
        </div>

    </div>
</footer>

<style>
    .premium-link {
        color: #f1f1f1;
        position: relative;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .premium-link::after {
        content: "";
        position: absolute;
        left: 0; bottom: -2px;
        width: 0%;
        height: 2px;
        background: white;
        transition: width 0.3s ease;
        border-radius: 10px;
    }

    .premium-link:hover {
        color: #f1f1f1;
    }

    .premium-link:hover::after {
        width: 100%;
    }
</style>
