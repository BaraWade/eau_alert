<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin | Dashboard | SEN'EAU</title>
    
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @stack('styles')

    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0a58ca;
            --primary-light: rgba(13, 110, 253, 0.12);
            --secondary: #6c757d;
            --success: #198754;
            --info: #0dcaf0;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar-width: 280px;
            --topbar-height: 70px;
            --border-radius: 16px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f7fb;
            color: #1f2937;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd 0%, #0b5ed7 50%, #084298 100%);
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            padding: 1.5rem;
            transition: var(--transition);
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            margin-bottom: 2rem;
        }

        .sidebar-brand h4 {
            color: white;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 0;
            font-size: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: white;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-link i {
            width: 24px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 1.5rem 0;
            border: none;
        }

        .sidebar-logout {
            margin-top: auto;
            padding-top: 1.5rem;
        }

        .sidebar-logout .btn {
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            border: none;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
        }

        .sidebar-logout .btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* ================= MAIN WRAPPER ================= */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
        }

        /* ================= TOPBAR ================= */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 900;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        }

        .topbar-title h5 {
            font-weight: 700;
            margin: 0;
            color: #1f2937;
            font-size: 1.25rem;
        }

        .topbar-title span {
            color: #6b7280;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background: var(--primary-light);
            border-radius: 12px;
            color: var(--primary);
            font-weight: 600;
        }

        .topbar-user i {
            font-size: 1.1rem;
        }

        /* ================= CONTENT WRAPPER ================= */
        .content-wrapper {
            padding: 2rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ================= CARD STYLES ================= */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            color: #1f2937;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ================= TABLE STYLES ================= */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }

        /* ================= BADGE STYLES ================= */
        .badge {
            padding: 0.35em 0.65em;
            font-weight: 600;
            letter-spacing: 0.3px;
            border-radius: 8px;
        }

        .badge-pill {
            border-radius: 50rem;
        }

        /* ================= BUTTON STYLES ================= */
        .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: var(--transition);
            border: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #4dabff);
            border: none;
        }

        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }

        /* ================= RESPONSIVE DESIGN ================= */
        @media (max-width: 1199.98px) {
            .sidebar {
                width: 250px;
            }
            .main-wrapper {
                margin-left: 250px;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .mobile-menu-toggle {
                display: block;
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1100;
                background: var(--primary);
                color: white;
                border: none;
                width: 50px;
                height: 50px;
                border-radius: 12px;
                font-size: 1.5rem;
                box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            }
        }

        @media (max-width: 767.98px) {
            .content-wrapper {
                padding: 1rem;
            }
            .topbar {
                padding: 0 1rem;
            }
            .topbar-title h5 {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 575.98px) {
            .card {
                border-radius: 12px;
            }
        }

        /* ================= UTILITY CLASSES ================= */
        .shadow-soft {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary), #4dabff) !important;
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, var(--success), #20c997) !important;
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, var(--warning), #ffda6b) !important;
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, var(--info), #5cd6ff) !important;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary), #4dabff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        /* ================= SCROLLBAR STYLING ================= */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>

<body>

{{-- SIDEBAR --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h4><i class="fas fa-water me-2"></i>SEN'EAU</h4>
    </div>

    <nav class="sidebar-nav">
        <a href="#" data-section-btn="global" class="sidebar-link active">
            <i class="fas fa-map-location-dot"></i>
            <span>Vue globale</span>
        </a>

        <a href="#" data-section-btn="operation" class="sidebar-link">
            <i class="fas fa-user-gear"></i>
            <span>Agents & Assignations</span>
        </a>

        <hr class="sidebar-divider">

        <div class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">
                    <i class="fas fa-power-off me-2"></i> Déconnexion
                </button>
            </form>
        </div>
    </nav>
</div>

{{-- MOBILE MENU TOGGLE (Hidden on desktop) --}}
<button class="mobile-menu-toggle d-none" id="mobileMenuToggle">
    <i class="fas fa-bars"></i>
</button>

{{-- MAIN WRAPPER --}}
<div class="main-wrapper" id="mainWrapper">

    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="topbar-title">
            <h5>Dashboard Super Admin</h5>
            <span>Tableau de bord de gestion</span>
        </div>
        
        <div class="topbar-user">
            <i class="fas fa-user-shield"></i>
            <span>{{ auth()->user()->name ?? 'Administrateur' }}</span>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="content-wrapper">
        @yield('content')
    </div>

</div>

{{-- Bootstrap JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

@stack('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Navigation entre sections
        const sidebarLinks = document.querySelectorAll('[data-section-btn]');
        const sections = document.querySelectorAll('.dashboard-section');

        function showSection(section) {
            // Masquer toutes les sections
            sections.forEach(s => s.classList.add('d-none'));
            
            // Afficher la section cible
            const target = document.getElementById('section-' + section);
            if (target) {
                target.classList.remove('d-none');
                target.classList.add('fade-in');
            }

            // Mettre à jour les liens actifs
            sidebarLinks.forEach(link => {
                link.classList.remove('active');
                if (link.dataset.sectionBtn === section) {
                    link.classList.add('active');
                }
            });

            // Redimensionner la carte si nécessaire
            if (section === 'global' && window.map) {
                setTimeout(() => {
                    map.invalidateSize();
                }, 300);
            }
        }

        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const section = this.dataset.sectionBtn;
                showSection(section);
            });
        });

        // Menu mobile toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('mainWrapper');

        if (mobileMenuToggle && sidebar) {
            // Afficher le bouton sur mobile
            if (window.innerWidth <= 991) {
                mobileMenuToggle.classList.remove('d-none');
            }

            mobileMenuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                this.classList.toggle('active');
                this.innerHTML = sidebar.classList.contains('active') 
                    ? '<i class="fas fa-times"></i>' 
                    : '<i class="fas fa-bars"></i>';
            });

            // Fermer le menu en cliquant en dehors
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 991 && 
                    !sidebar.contains(e.target) && 
                    !mobileMenuToggle.contains(e.target) && 
                    sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        }

        // Gestion du redimensionnement de la fenêtre
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991) {
                mobileMenuToggle.classList.add('d-none');
                sidebar.classList.remove('active');
                if (mobileMenuToggle) {
                    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            } else {
                mobileMenuToggle.classList.remove('d-none');
            }
        });

        // Initialisation
        showSection('global');
    });
</script>

</body>
</html>