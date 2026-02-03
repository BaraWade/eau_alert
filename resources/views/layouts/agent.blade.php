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
            --primary: #0a6cff;
            --primary-dark: #0057d9;
            --primary-light: #e6f2ff;
            --secondary: #64748b;
            --success: #10b981;
            --info: #06b6d4;
            --warning: #f59e0b;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #1e293b;
            --sidebar-width: 280px;
            --topbar-height: 80px;
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #334155;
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
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow: var(--shadow-xl);
            z-index: 1000;
            padding: 2rem 1.5rem;
            transition: var(--transition);
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 0 0.75rem;
            margin-bottom: 3rem;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #3b82f6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .brand-icon i {
            color: white;
            font-size: 1.25rem;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-text h4 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .brand-text span {
            color: #94a3b8;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-header {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 0.75rem 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            overflow: hidden;
            border: 1px solid transparent;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-color: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(10, 108, 255, 0.15), rgba(59, 130, 246, 0.1));
            color: white;
            border-color: rgba(59, 130, 246, 0.2);
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 60%;
            width: 3px;
            background: linear-gradient(to bottom, var(--primary), #3b82f6);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-link i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
            text-align: center;
            opacity: 0.8;
        }

        .sidebar-link.active i {
            opacity: 1;
        }

        .sidebar-badge {
            margin-left: auto;
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-weight: 600;
        }

        .sidebar-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            margin: 1.5rem 0;
            border: none;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 2rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .user-profile:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .user-role {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .logout-btn {
            width: 100%;
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 0.75rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            transition: var(--transition);
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fecaca;
            transform: translateY(-2px);
        }

        /* ================= MAIN WRAPPER ================= */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: var(--transition);
            background: #f8fafc;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 900;
            box-shadow: var(--shadow-sm);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-item a {
            color: #64748b;
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
        }

        .breadcrumb-separator {
            color: #cbd5e1;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .notification-btn {
            position: relative;
            background: white;
            border: 1px solid #e2e8f0;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: var(--transition);
        }

        .notification-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger);
            color: white;
            font-size: 0.6rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-toggle {
            background: white;
            border: 1px solid #e2e8f0;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: var(--transition);
        }

        .theme-toggle:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* ================= CONTENT WRAPPER ================= */
        .content-wrapper {
            padding: 2rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title h1 {
            font-weight: 800;
            color: #1e293b;
            font-size: 2rem;
            margin: 0;
        }

        .page-title p {
            color: #64748b;
            margin: 0.5rem 0 0;
        }

        /* ================= CARD STYLES ================= */
        .card {
            border: none;
            border-radius: var(--border-radius);
            background: white;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ================= STATS CARDS ================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            padding: 1.5rem;
            border-radius: var(--border-radius);
            background: white;
            border: 1px solid #f1f5f9;
            transition: var(--transition);
        }

        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .stat-content h3 {
            font-size: 1.875rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
        }

        .stat-content p {
            color: #64748b;
            margin: 0;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .trend-up {
            color: var(--success);
        }

        .trend-down {
            color: var(--danger);
        }

        /* ================= TABLE STYLES ================= */
        .table-container {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            color: #475569;
            padding: 1rem 1.25rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            color: #334155;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* ================= BADGE STYLES ================= */
        .badge {
            padding: 0.4em 0.8em;
            font-weight: 600;
            letter-spacing: 0.3px;
            border-radius: 6px;
            font-size: 0.75rem;
        }

        .badge-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .badge-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .badge-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* ================= BUTTON STYLES ================= */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.625rem 1.25rem;
            transition: var(--transition);
            border: 1px solid transparent;
            font-size: 0.875rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #3b82f6);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #2563eb);
        }

        .btn-outline-primary {
            border: 1px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
        }

        /* ================= MODAL STYLES ================= */
        .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-xl);
        }

        .modal-header {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem;
        }

        .modal-title {
            font-weight: 700;
            color: #1e293b;
        }

        .modal-body {
            padding: 1.5rem;
        }

        /* ================= RESPONSIVE DESIGN ================= */
        @media (max-width: 1199.98px) {
            .sidebar {
                width: 260px;
            }
            .main-wrapper {
                margin-left: 260px;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: 300px;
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
                background: linear-gradient(135deg, var(--primary), #3b82f6);
                color: white;
                border: none;
                width: 48px;
                height: 48px;
                border-radius: 10px;
                font-size: 1.25rem;
                box-shadow: var(--shadow-lg);
                transition: var(--transition);
            }
            .mobile-menu-toggle:hover {
                transform: translateY(-2px);
            }
        }

        @media (max-width: 767.98px) {
            .content-wrapper {
                padding: 1rem;
            }
            .topbar {
                padding: 0 1rem;
            }
            .page-title h1 {
                font-size: 1.5rem;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }

        /* ================= ANIMATIONS ================= */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        .slide-in {
            animation: slideIn 0.3s ease-out;
        }

        /* ================= SCROLLBAR STYLING ================= */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* ================= UTILITY CLASSES ================= */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .hover-lift:hover {
            transform: translateY(-2px);
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary), #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body>

{{-- SIDEBAR --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="#" class="brand-logo">
            <div class="brand-icon">
                <i class="fas fa-water"></i>
            </div>
            <div class="brand-text">
                <h4>SEN'EAU</h4>
                <span>Super Admin Dashboard</span>
            </div>
        </a>
    </div>

    <div class="sidebar-nav">
        <div class="nav-header">PRINCIPAL</div>
        <a href="#" class="sidebar-link active" data-section-btn="global">
            <i class="fas fa-globe"></i>
            <span>Vue Globale</span>
        </a>
        <a href="#" class="sidebar-link" data-section-btn="dashboard">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
        <a href="#" class="sidebar-link" data-section-btn="analytics">
            <i class="fas fa-chart-pie"></i>
            <span>Analytics</span>
            <span class="sidebar-badge">3</span>
        </a>

        <div class="nav-header">GESTION</div>
        <a href="#" class="sidebar-link" data-section-btn="users">
            <i class="fas fa-users"></i>
            <span>Utilisateurs</span>
        </a>
        <a href="#" class="sidebar-link" data-section-btn="resources">
            <i class="fas fa-database"></i>
            <span>Ressources</span>
        </a>
        <a href="#" class="sidebar-link" data-section-btn="reports">
            <i class="fas fa-file-alt"></i>
            <span>Rapports</span>
        </a>
        <a href="#" class="sidebar-link" data-section-btn="settings">
            <i class="fas fa-cog"></i>
            <span>Paramètres</span>
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar">
                {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
            </div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name ?? 'Administrateur' }}</div>
                <div class="user-role">Super Admin</div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Déconnexion
            </button>
        </form>
    </div>
</div>

{{-- MOBILE MENU TOGGLE --}}
<button class="mobile-menu-toggle d-none" id="mobileMenuToggle">
    <i class="fas fa-bars"></i>
</button>

{{-- MAIN WRAPPER --}}
<div class="main-wrapper" id="mainWrapper">

    {{-- TOPBAR --}}
    <div class="topbar glass-effect">
        <div class="breadcrumb">
            <div class="breadcrumb-item">
                <i class="fas fa-home"></i>
                <a href="#">Dashboard</a>
            </div>
            <span class="breadcrumb-separator">/</span>
            <div class="breadcrumb-item">
                <a href="#" class="active">Vue Globale</a>
            </div>
        </div>
        
        <div class="topbar-actions">
            <button class="notification-btn">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">3</span>
            </button>
            <button class="theme-toggle">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="content-wrapper">
        <div class="page-header">
            <div class="page-title">
                <h1>Tableau de Bord</h1>
                <p>Bienvenue sur le dashboard de gestion SEN'EAU</p>
            </div>
            <div class="page-actions">
                <button class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Nouveau
                </button>
            </div>
        </div>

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
            sections.forEach(s => s.classList.add('d-none'));
            
            const target = document.getElementById('section-' + section);
            if (target) {
                target.classList.remove('d-none');
                target.classList.add('fade-in');
            }

            sidebarLinks.forEach(link => {
                link.classList.remove('active');
                if (link.dataset.sectionBtn === section) {
                    link.classList.add('active');
                }
            });

            // Mettre à jour le fil d'Ariane
            updateBreadcrumb(section);
        }

        function updateBreadcrumb(section) {
            const breadcrumbActive = document.querySelector('.breadcrumb-item.active a');
            if (breadcrumbActive) {
                const sectionNames = {
                    'global': 'Vue Globale',
                    'dashboard': 'Dashboard',
                    'analytics': 'Analytics',
                    'users': 'Utilisateurs',
                    'resources': 'Ressources',
                    'reports': 'Rapports',
                    'settings': 'Paramètres'
                };
                breadcrumbActive.textContent = sectionNames[section] || 'Dashboard';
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

        if (mobileMenuToggle && sidebar) {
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

        // Thème clair/sombre
        const themeToggle = document.querySelector('.theme-toggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('fa-moon')) {
                    icon.classList.replace('fa-moon', 'fa-sun');
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    icon.classList.replace('fa-sun', 'fa-moon');
                    document.documentElement.removeAttribute('data-theme');
                }
            });
        }

        // Notifications
        const notificationBtn = document.querySelector('.notification-btn');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function() {
                // Ici vous pouvez ajouter la logique pour afficher les notifications
                alert('Notifications : 3 nouvelles alertes');
            });
        }

        // Redimensionnement
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991) {
                mobileMenuToggle?.classList.add('d-none');
                sidebar?.classList.remove('active');
                if (mobileMenuToggle) {
                    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            } else {
                mobileMenuToggle?.classList.remove('d-none');
            }
        });

        // Initialisation
        showSection('global');
        
        // Ajouter une classe de chargement pour les animations
        document.body.classList.add('loaded');
    });
</script>

</body>
</html>