@extends('layouts.appp')

@section('content')
<div class="container-fluid py-4">
    
    <!-- EN-TÊTE PRINCIPALE -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg bg-gradient-dark overflow-hidden">
                <div class="position-absolute top-0 end-0 opacity-10">
                    <i class="fas fa-shield-alt fa-10x"></i>
                </div>
                
                <div class="card-body p-4 text-white position-relative">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-3 shadow-lg">
                                        <i class="fas fa-eye fa-2x"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h1 class="h2 fw-bold mb-0 me-3">Vue Super Admin</h1>
                                        <span class="badge bg-white bg-opacity-25 fs-6 py-2 px-3">
                                            #{{ str_pad($signalement->id, 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3">
                                        <span class="d-inline-flex align-items-center bg-white bg-opacity-10 py-1 px-3 rounded-pill">
                                            <i class="fas fa-user-tie me-2"></i>
                                            Admin: <strong class="ms-1">{{ Auth::user()->name }}</strong>
                                        </span>
                                        <span class="d-inline-flex align-items-center bg-white bg-opacity-10 py-1 px-3 rounded-pill">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            {{ $signalement->created_at->format('d/m/Y') }}
                                        </span>
                                        <span class="badge bg-{{ $signalement->statut == 'en_attente' ? 'warning' : ($signalement->statut == 'en_cours' ? 'primary' : ($signalement->statut == 'resolu' ? 'success' : 'dark')) }} 
                                            text-white py-2 px-3 rounded-pill">
                                            {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-4 mt-md-0">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-lg px-4 me-2">
                                <i class="fas fa-arrow-left me-2"></i> Dashboard
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- INFORMATIONS PRINCIPALES -->
        <div class="col-lg-8">
            <!-- CARTE IDENTITÉ -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-id-card fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Identité du Signaleur</h3>
                        <p class="text-muted mb-0">Informations du citoyen</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-4 h-100">
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Identité</label>
                                <div class="d-flex align-items-center">
                                    <div class="icon-large bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-4">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold mb-2 text-dark">{{ $signalement->nom }}</h4>
                                        <div class="text-muted">
                                            <i class="fas fa-envelope me-2"></i> {{ $signalement->email }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-4 h-100">
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Coordonnées</label>
                                <div class="d-flex flex-column gap-3">
                                    @if($signalement->telephone)
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Téléphone</small>
                                            <div class="fw-bold text-dark">{{ $signalement->telephone }}</div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Localisation</small>
                                            <div class="fw-bold text-dark">{{ $signalement->adresse }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DETAILS DU SIGNALEMENT -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-info bg-opacity-10 text-info rounded-circle p-3 me-3">
                        <i class="fas fa-clipboard-list fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Détails du Signalement</h3>
                        <p class="text-muted mb-0">Informations techniques</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- TYPE ET PRIORITÉ -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 bg-light p-4 h-100">
                                @php
                                    $iconClass = match($signalement->type) {
                                        'dechets' => 'trash text-danger',
                                        'nids' => 'road text-warning',
                                        'eclairage' => 'lightbulb text-info',
                                        default => 'exclamation-triangle text-primary'
                                    };
                                    $typeLabels = [
                                        'dechets' => 'Déchets',
                                        'nids' => 'Nids-de-poule',
                                        'eclairage' => 'Éclairage public',
                                        'autres' => 'Autres'
                                    ];
                                @endphp
                                
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Type de problème</label>
                                <div class="d-flex align-items-center">
                                    <div class="icon-large bg-info bg-opacity-10 rounded-circle p-3 me-4">
                                        <i class="fas fa-{{ $iconClass }} fa-2x"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold mb-2 text-dark">{{ $typeLabels[$signalement->type] ?? ucfirst($signalement->type) }}</h4>
                                        <div class="text-muted">
                                            <i class="fas fa-tag me-1"></i> Catégorie: {{ $signalement->type }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-4 h-100">
                                @php
                                    $priorityColor = match($signalement->priorite ?? 'medium') {
                                        'high' => 'danger',
                                        'medium' => 'warning',
                                        'low' => 'success',
                                        default => 'secondary'
                                    };
                                    $priorityLabels = [
                                        'high' => 'Haute',
                                        'medium' => 'Moyenne',
                                        'low' => 'Basse'
                                    ];
                                @endphp
                                
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Priorité</label>
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <div class="text-center">
                                        <div class="priority-badge bg-{{ $priorityColor }} bg-opacity-10 
                                                    text-{{ $priorityColor }} border border-{{ $priorityColor }} 
                                                    border-2 rounded-circle d-inline-flex align-items-center 
                                                    justify-content-center mb-3" 
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-flag fa-2x"></i>
                                        </div>
                                        <h4 class="fw-bold text-{{ $priorityColor }}">
                                            {{ $priorityLabels[$signalement->priorite ?? 'medium'] }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- DESCRIPTION COMPLÈTE -->
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase fw-bold mb-3">Description détaillée</label>
                        <div class="card border-0 bg-light p-4">
                            <div class="d-flex">
                                <div class="icon-sm bg-info bg-opacity-10 text-info rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-align-left"></i>
                                </div>
                                <div>
                                    <p class="lead mb-0">{{ $signalement->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- COORDONNÉES GPS -->
                    @if($signalement->latitude && $signalement->longitude)
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase fw-bold mb-3">Coordonnées GPS</label>
                        <div class="card border-0 bg-light p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                            <i class="fas fa-map-pin"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Latitude</small>
                                            <div class="fw-bold text-dark">{{ $signalement->latitude }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                            <i class="fas fa-map-pin"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Longitude</small>
                                            <div class="fw-bold text-dark">{{ $signalement->longitude }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- IMAGE DU SIGNALEMENT -->
            @if($signalement->image)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                        <i class="fas fa-camera fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Preuve visuelle</h3>
                        <p class="text-muted mb-0">Photo du problème</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $signalement->image) }}" 
                             alt="Photo du signalement" 
                             class="img-fluid rounded-3 shadow"
                             style="max-height: 400px; width: auto;">
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- COLONNE LATÉRALE - MÉTRIQUES ET STATUT -->
        <div class="col-lg-4">
            <!-- TIMELINE -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-dark bg-opacity-10 text-dark rounded-circle p-3 me-3">
                        <i class="fas fa-history fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Chronologie</h3>
                        <p class="text-muted mb-0">Historique des événements</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="timeline">
                        <!-- Date de création -->
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold text-primary mb-1">Signalement créé</h6>
                                <small class="text-muted">{{ $signalement->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                        </div>
                        
                        <!-- Date de dernière mise à jour -->
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold text-info mb-1">Dernière mise à jour</h6>
                                <small class="text-muted">{{ $signalement->updated_at->format('d/m/Y à H:i') }}</small>
                            </div>
                        </div>
                        
                        <!-- Date de résolution (si applicable) -->
                        @if($signalement->date_resolution)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold text-success mb-1">Résolution</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($signalement->date_resolution)->format('d/m/Y à H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- MÉTRIQUES DE TEMPS -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-3">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Métriques temporelles</h3>
                        <p class="text-muted mb-0">Durées et délais</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Temps passé -->
                    @if($signalement->temps_passe)
                    <div class="metric-card mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Temps passé</span>
                            <span class="badge bg-info">Intervention</span>
                        </div>
                        <div class="display-4 fw-bold text-center text-info mb-2">
                            {{ $signalement->temps_passe }}h
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: {{ min($signalement->temps_passe * 10, 100) }}%"></div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Durée totale -->
                    @php
                        $endDate = $signalement->date_resolution ?? now();
                        $duration = $signalement->created_at->diff($endDate);
                    @endphp
                    
                    <div class="metric-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Durée totale</span>
                            <span class="badge bg-{{ $signalement->statut == 'resolu' ? 'success' : 'warning' }}">
                                {{ $signalement->statut == 'resolu' ? 'Terminé' : 'En cours' }}
                            </span>
                        </div>
                        <div class="text-center">
                            @if($duration->days > 0)
                            <div class="display-4 fw-bold text-{{ $signalement->statut == 'resolu' ? 'success' : 'warning' }} mb-2">
                                {{ $duration->days }}j
                            </div>
                            <div class="text-muted">
                                {{ $duration->h }}h {{ $duration->i }}min
                            </div>
                            @else
                            <div class="display-4 fw-bold text-{{ $signalement->statut == 'resolu' ? 'success' : 'warning' }}">
                                {{ $duration->h }}h {{ $duration->i }}min
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMATION AGENT -->
            @if($signalement->agent_id)
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-info">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-info bg-opacity-10 text-info rounded-circle p-3 me-3">
                        <i class="fas fa-user-tie fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Agent assigné</h3>
                        <p class="text-muted mb-0">Responsable du traitement</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <div class="avatar-circle bg-info text-white mx-auto mb-3" 
                             style="width: 60px; height: 60px; font-size: 24px;">
                            {{ substr($signalement->agent->name ?? 'A', 0, 1) }}
                        </div>
                        <h4 class="fw-bold mb-1">{{ $signalement->agent->name ?? 'Non spécifié' }}</h4>
                        <p class="text-muted mb-0">{{ $signalement->agent->email ?? '' }}</p>
                    </div>
                    
                    @if($signalement->commentaire_agent)
                    <div class="alert alert-light border mt-3">
                        <div class="d-flex align-items-start">
                            <div class="icon-sm bg-info bg-opacity-10 text-info rounded-circle p-2 me-3 flex-shrink-0">
                                <i class="fas fa-comment-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-2">Commentaire de l'agent</h6>
                                <p class="mb-0">{{ $signalement->commentaire_agent }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            

            <!-- STATUT DU SIGNALEMENT -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-dark bg-opacity-10 text-dark rounded-circle p-3 me-3">
                        <i class="fas fa-chart-bar fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Statut global</h3>
                        <p class="text-muted mb-0">État d'avancement</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="text-center">
                        @php
                            $statusConfig = [
                                'en_attente' => ['color' => 'warning', 'icon' => 'clock', 'label' => 'En attente'],
                                'en_cours' => ['color' => 'primary', 'icon' => 'play-circle', 'label' => 'En cours'],
                                'resolu' => ['color' => 'success', 'icon' => 'check-circle', 'label' => 'Résolu'],
                                'annule' => ['color' => 'dark', 'icon' => 'times-circle', 'label' => 'Annulé']
                            ];
                            $config = $statusConfig[$signalement->statut] ?? $statusConfig['en_attente'];
                        @endphp
                        
                        <div class="status-circle bg-{{ $config['color'] }} bg-opacity-10 
                                    text-{{ $config['color'] }} rounded-circle d-inline-flex 
                                    align-items-center justify-content-center mb-4" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-{{ $config['icon'] }} fa-3x"></i>
                        </div>
                        
                        <h2 class="fw-bold text-{{ $config['color'] }} mb-2">
                            {{ $config['label'] }}
                        </h2>
                        
                        @if($signalement->statut == 'resolu')
                        <div class="alert alert-success">
                            <i class="fas fa-calendar-check me-2"></i>
                            Résolu le {{ \Carbon\Carbon::parse($signalement->date_resolution)->format('d/m/Y') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card.bg-gradient-dark {
    background: linear-gradient(135deg, #2c3e50 0%, #1a1a2e 100%);
}

.icon-wrapper, .icon-large, .icon-sm {
    transition: transform 0.3s ease;
    flex-shrink: 0;
}

.icon-wrapper:hover, .icon-large:hover, .icon-sm:hover {
    transform: translateY(-3px);
}

.icon-large {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-sm {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.priority-badge, .status-circle {
    transition: all 0.3s ease;
}

.priority-badge:hover, .status-circle:hover {
    transform: scale(1.05);
}

/* Timeline */
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 25px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px;
}

.timeline-content {
    padding-left: 10px;
}

/* Metric cards */
.metric-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.metric-card:last-child {
    margin-bottom: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .icon-large {
        width: 60px;
        height: 60px;
    }
    
    .icon-large i {
        font-size: 1.5rem !important;
    }
    
    .display-4 {
        font-size: 2.5rem;
    }
    
    .timeline {
        padding-left: 20px;
    }
    
    .timeline::before {
        left: 10px;
    }
    
    .timeline-marker {
        left: -20px;
        width: 12px;
        height: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animation pour les cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Message de confirmation
    @if(session('success'))
    toastr.success('{{ session('success') }}');
    @endif
    
    @if(session('error'))
    toastr.error('{{ session('error') }}');
    @endif
});
</script>

<!-- Toastr notifications -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@endsection