@extends('layouts.appp')

@section('content')
<div class="container-fluid py-4">
    
    <!-- EN-TÊTE AMÉLIORÉE -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg overflow-hidden bg-gradient-primary">
                <div class="card-body p-4 p-md-5 text-white position-relative">
                    <!-- Éléments décoratifs -->
                    <div class="position-absolute top-0 end-0 w-50 h-100 opacity-10">
                        <div class="pattern-dots-sm text-white"></div>
                    </div>
                    
                    <div class="row align-items-center position-relative">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-3 shadow-lg">
                                        <i class="fas fa-exclamation-circle fa-2x"></i>
                                    </div>
                                </div>
                                <div>
                                    <h1 class="h2 fw-bold mb-1 text-white">Détails du signalement </h1>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                        <span class="badge bg-white bg-opacity-25 px-3 py-2 rounded-pill">
                                            <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                                        </span>
                                        @php
                                            $badgeClass = match($signalement->statut) {
                                                'en_attente' => 'warning',
                                                'en_cours' => 'primary',
                                                'resolu' => 'success',
                                                'annule' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }} px-3 py-2 rounded-pill">
                                            {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('agent.dashboard') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                                <i class="fas fa-arrow-left me-2"></i> Retour au tableau de bord
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- BARRE DE PROGRESSION STYLISÉE -->
                <div class="progress-container bg-white bg-opacity-10 py-3">
                    <div class="container">
                        <div class="progress-steps d-flex justify-content-between position-relative">
                            <div class="progress-line position-absolute top-50 start-0 end-0 bg-white bg-opacity-25" 
                                 style="height: 2px;"></div>
                            
                            <div class="step position-relative text-center {{ $signalement->statut == 'en_attente' ? 'active' : '' }}">
                                <div class="step-circle {{ $signalement->statut == 'en_attente' ? 'bg-warning' : 'bg-white bg-opacity-25' }}">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <span class="step-label mt-2 d-block">En attente</span>
                            </div>
                            
                            <div class="step position-relative text-center {{ $signalement->statut == 'en_cours' ? 'active' : '' }}">
                                <div class="step-circle {{ $signalement->statut == 'en_cours' ? 'bg-primary' : 'bg-white bg-opacity-25' }}">
                                    <i class="fas fa-spinner"></i>
                                </div>
                                <span class="step-label mt-2 d-block">En cours</span>
                            </div>
                            
                            <div class="step position-relative text-center {{ $signalement->statut == 'resolu' ? 'active' : '' }}">
                                <div class="step-circle {{ $signalement->statut == 'resolu' ? 'bg-success' : 'bg-white bg-opacity-25' }}">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="step-label mt-2 d-block">Résolu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENU PRINCIPAL -->
    <div class="row g-4">
        <!-- COLONNE GAUCHE - INFORMATIONS -->
        <div class="col-lg-8">
            <!-- DETAILS DU SIGNALEMENT -->
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
                <div class="card-header bg-white border-0 py-4 position-relative overflow-hidden">
                    <!-- Éléments décoratifs -->
                    <div class="position-absolute top-0 end-0 w-25 h-100 opacity-5">
                        
                    </div>
                    
                    <div class="d-flex align-items-center position-relative">
                        
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Détails du Signalement</h3>
                            <p class="text-muted mb-0">Informations techniques détaillées</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-lg-5">
                    <!-- TYPE - Version améliorée -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="type-card card border-0 bg-gradient-light p-4 shadow-sm hover-lift">
                                <div class="row align-items-center">
                                    <div class="col-lg-9">
                                        @php
                                            $typeConfig = [
                                                'dechets' => [
                                                    'icon' => 'trash-alt', 
                                                    'color' => 'danger', 
                                                    'label' => 'Déchets',
                                                    'gradient' => 'danger'
                                                ],
                                                'nids' => [
                                                    'icon' => 'road', 
                                                    'color' => 'warning', 
                                                    'label' => 'Nids-de-poule',
                                                    'gradient' => 'warning'
                                                ],
                                                'eclairage' => [
                                                    'icon' => 'lightbulb', 
                                                    'color' => 'info', 
                                                    'label' => 'Éclairage public',
                                                    'gradient' => 'info'
                                                ],
                                                'autres' => [
                                                    'icon' => 'exclamation-triangle', 
                                                    'color' => 'primary', 
                                                    'label' => 'Autres',
                                                    'gradient' => 'primary'
                                                ]
                                            ];
                                            $config = $typeConfig[$signalement->type] ?? $typeConfig['autres'];
                                        @endphp
                                        
                                        <div class="d-flex align-items-center">
                                            <div class="type-icon-wrapper bg-gradient-{{ $config['gradient'] }} text-white rounded-3 p-3 me-4 shadow">
                                                <i class="fas fa-{{ $config['icon'] }} fa-2x"></i>
                                            </div>
                                            <div>
                                                <span class="badge bg-{{ $config['color'] }}-subtle text-{{ $config['color'] }} px-3 py-2 mb-2 rounded-pill fw-medium">
                                                    TYPE DE PROBLÈME
                                                </span>
                                                <h2 class="fw-bold mb-1">{{ $config['label'] }}</h2>
                                                <div class="text-muted d-flex align-items-center">
                                                    <i class="fas fa-tag me-2 fa-sm"></i>
                                                    <span>Catégorie: {{ $signalement->type }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
                                        <div class="type-badge bg-{{ $config['color'] }}-subtle text-{{ $config['color'] }} border border-{{ $config['color'] }} border-2 rounded-pill px-4 py-2 d-inline-block">
                                            <i class="fas fa-{{ $config['icon'] }} me-2"></i>
                                            {{ $signalement->type }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- INFORMATIONS GÉNÉRALES - Design amélioré -->
                    <div class="row mb-5">
                        <div class="col-md-6 mb-4">
                            <div class="card border-0 bg-gradient-light shadow-sm h-100 hover-lift">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-date bg-gradient-primary text-white rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                        <h5 class="fw-bold mb-0 text-dark">Chronologie</h5>
                                    </div>
                                    
                                    <div class="timeline-dates">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="fw-bold mb-1">Création</h6>
                                                        <p class="text-muted small mb-0">Signalement créé</p>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="fw-bold">{{ $signalement->created_at->format('d/m/Y') }}</div>
                                                        <small class="text-muted">{{ $signalement->created_at->format('H:i') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-info"></div>
                                            <div class="timeline-content">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="fw-bold mb-1">Dernière mise à jour</h6>
                                                        <p class="text-muted small mb-0">Statut modifié</p>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="fw-bold">{{ $signalement->updated_at->format('d/m/Y') }}</div>
                                                        <small class="text-muted">{{ $signalement->updated_at->format('H:i') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-gradient-light shadow-sm h-100 hover-lift">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-gps bg-gradient-warning text-white rounded-circle p-2 me-3">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <h5 class="fw-bold mb-0 text-dark">Coordonnées GPS</h5>
                                    </div>
                                    
                                    @if($signalement->latitude && $signalement->longitude)
                                    <div class="text-center">
                                        <div class="gps-display bg-light rounded-3 p-4 mb-4">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <div class="coord-card bg-white rounded-3 p-3 shadow-sm">
                                                        <div class="text-muted small mb-2">Latitude</div>
                                                        <div class="h4 fw-bold text-primary">{{ $signalement->latitude }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="coord-card bg-white rounded-3 p-3 shadow-sm">
                                                        <div class="text-muted small mb-2">Longitude</div>
                                                        <div class="h4 fw-bold text-primary">{{ $signalement->longitude }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex flex-wrap justify-content-center gap-2">
                                            <a href="https://maps.google.com/?q={{ $signalement->latitude }},{{ $signalement->longitude }}" 
                                               target="_blank" 
                                               class="btn btn-gradient-primary rounded-pill px-3 py-2 shadow-sm">
                                                <i class="fas fa-external-link-alt me-1"></i> Google Maps
                                            </a>
                                            
                                        </div>
                                    </div>
                                    @else
                                    <div class="text-center py-4">
                                        <div class="icon-gps-missing text-muted mb-3">
                                            <i class="fas fa-map-marker-slash fa-3x"></i>
                                        </div>
                                        <h6 class="fw-bold text-muted mb-2">Coordonnées non disponibles</h6>
                                        <p class="text-muted small mb-0">Localisation non fournie</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- DESCRIPTION COMPLÈTE - Version simplifiée -->
                    <div class="mb-5">
                        <div class="card border-0 bg-gradient-light shadow-sm hover-lift">
                            <div class="card-header bg-transparent border-0 py-4 d-flex align-items-center">
                                <div class="icon-description bg-gradient-primary text-white rounded-circle p-3 me-3 shadow">
                                    <i class="fas fa-align-left"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1 text-dark">Description du problème</h4>
                                    <p class="text-muted mb-0">Explication fournie par le citoyen</p>
                                </div>
                            </div>
                            
                            <div class="card-body p-4 pt-0">
                                <div class="description-content bg-white rounded-3 p-4 shadow-sm">
                                    <div class="description-text">
                                        <p class="mb-0 lh-lg">
                                            {{ $signalement->description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- IMAGE DU SIGNALEMENT - Version améliorée -->
            @if($signalement->image)
            <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
                <div class="card-header bg-white border-0 py-4 position-relative overflow-hidden">
                    <!-- Éléments décoratifs -->
                    <div class="position-absolute top-0 end-0 w-25 h-100 opacity-5">
                        <div class="pattern-dots-md text-success"></div>
                    </div>
                    
                    <div class="d-flex align-items-center position-relative">
                        <div class="icon-wrapper bg-gradient-success text-white rounded-3 p-3 me-3 shadow">
                            <i class="fas fa-camera fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Preuve photographique</h3>
                            <p class="text-muted mb-0">Image jointe au signalement</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="image-container position-relative rounded-3 overflow-hidden shadow-lg mb-4">
                        <img src="{{ asset('storage/' . $signalement->image) }}" 
                             alt="Photo du signalement" 
                             class="img-fluid w-100 cursor-zoom hover-scale"
                             style="max-height: 500px; object-fit: cover;"
                             onclick="openLightbox('{{ asset('storage/' . $signalement->image) }}')">
                        
                        <!-- Overlay au survol -->
                        <div class="image-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 opacity-0 transition-all">
                            <div class="text-white text-center">
                                <i class="fas fa-expand-arrows-alt fa-3x mb-3"></i>
                                <h5 class="fw-bold">Cliquer pour agrandir</h5>
                            </div>
                        </div>
                        
                        <!-- Badge d'information -->
                        <div class="position-absolute top-3 end-3">
                            <span class="badge bg-dark bg-opacity-75 text-white px-3 py-2 rounded-pill">
                                <i class="fas fa-image me-1"></i> Photo originale
                            </span>
                        </div>
                    </div>
                    
                    <!-- Actions image -->
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ asset('storage/' . $signalement->image) }}" 
                           download 
                           class="btn btn-gradient-primary rounded-pill px-4 py-2 shadow-sm">
                            <i class="fas fa-download me-2"></i> Télécharger
                        </a>
                        
                        <button onclick="openLightbox('{{ asset('storage/' . $signalement->image) }}')" 
                                class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm">
                            <i class="fas fa-expand me-2"></i> Agrandir
                        </button>
                        
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- FIN COLONNE GAUCHE -->
        
        <!-- COLONNE DROITE - ACTIONS ET RAPPORT -->
        <div class="col-lg-4">
            <!-- CARTE ACTIONS -->
            <div class="card border-0 shadow-lg mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-gradient-primary text-white border-0 py-4">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        Actions disponibles
                    </h5>
                    <small class="text-white opacity-75">Gérer ce signalement</small>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        @if($signalement->statut == 'en_attente')
                            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="en_cours">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3"
                                        onclick="return confirm('Commencer le traitement de ce signalement ?')">
                                    <i class="fas fa-play-circle me-2"></i> Démarrer le traitement
                                </button>
                            </form>
                        @endif
                        
                        @if($signalement->statut == 'en_cours')
                            <button type="button" class="btn btn-success btn-lg rounded-pill py-3" 
                                    data-bs-toggle="modal" data-bs-target="#resolutionModal">
                                <i class="fas fa-check-circle me-2"></i> Marquer comme résolu
                            </button>
                            
                            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="annule">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-4"
                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler ce signalement ?')">
                                    <i class="fas fa-times me-1"></i> Annuler le signalement
                                </button>
                            </form>
                        @endif
                        
                        @if($signalement->statut == 'resolu')
                            <div class="alert alert-success border-0 rounded-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Signalement résolu</h6>
                                        <p class="mb-0 small">Le rapport a été enregistré avec succès.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- TEMPS ÉCOULÉ - Version améliorée -->
            <div class="card border-0 shadow-lg mb-4 animate__animated animate__fadeInRight">
                <div class="card-header bg-gradient-primary text-white border-0 py-4">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-history me-2"></i>
                        Durée du signalement
                    </h5>
                    <small class="text-white opacity-75">Temps depuis la création</small>
                </div>
                <div class="card-body p-4 text-center">
                    @php
                        $hours = $signalement->created_at->diffInHours(now());
                        $days = floor($hours / 24);
                        $remainingHours = $hours % 24;
                        
                        if ($days > 0) {
                            $displayTime = $days . ' jour' . ($days > 1 ? 's' : '');
                            if ($remainingHours > 0) {
                                $displayTime .= ' et ' . $remainingHours . ' heure' . ($remainingHours > 1 ? 's' : '');
                            }
                        } else {
                            $displayTime = $hours . ' heure' . ($hours > 1 ? 's' : '');
                        }
                    @endphp
                    
                    <div class="time-display mb-4">
                        <div class="time-icon bg-primary bg-opacity-10 rounded-circle p-4 mb-3 d-inline-block">
                            <i class="fas fa-clock fa-3x text-primary"></i>
                        </div>
                        <div class="time-value display-3 fw-bold text-primary mb-2">{{ $hours }}</div>
                        <div class="time-label h6 text-muted mb-0">heures écoulées</div>
                        <div class="time-detail text-muted small mt-2">
                            Soit {{ $displayTime }}
                        </div>
                    </div>
                    
                    <div class="progress-container">
                        <div class="progress" style="height: 8px;">
                            @php
                                $progress = min($hours * 2, 100);
                            @endphp
                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: {{ $progress }}%" 
                                 aria-valuenow="{{ $progress }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">Début</small>
                            <small class="text-muted">En cours</small>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div class="card bg-light-subtle border-0 p-3">
                            <small class="text-muted d-block mb-1">Créé le</small>
                            <div class="fw-bold">{{ $signalement->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $signalement->created_at->format('H:i') }}</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- RAPPORT D'INTERVENTION -->
            @if($signalement->statut == 'resolu' && $signalement->temps_passe)
            <div class="card border-0 shadow-lg border-start border-5 border-success animate__animated animate__fadeInRight">
                <div class="card-header bg-success bg-opacity-10 border-0 py-4">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="fas fa-file-alt me-2"></i>
                        Rapport d'intervention
                    </h5>
                    <small class="text-success opacity-75">Complété le {{ $signalement->date_resolution->format('d/m/Y') }}</small>
                </div>
                
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="card border-0 bg-light-subtle p-3 text-center">
                                <small class="text-muted d-block">Durée</small>
                                <div class="h3 fw-bold text-success">{{ $signalement->temps_passe }}h</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 bg-light-subtle p-3 text-center">
                                <small class="text-muted d-block">Résolu le</small>
                                <div class="h4 fw-bold">{{ $signalement->date_resolution->format('d/m') }}</div>
                                <small class="text-muted">{{ $signalement->date_resolution->format('H:i') }}</small>
                            </div>
                        </div>
                    </div>
                    
                    @if($signalement->rapport_observations)
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small mb-2">Observations</label>
                        <div class="card border-0 bg-light-subtle p-3">
                            <p class="mb-0">{{ $signalement->rapport_observations }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($signalement->rapport_fichier)
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small mb-2">Pièce jointe</label>
                        <div class="d-flex align-items-center p-3 border-0 bg-light-subtle rounded-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                <i class="fas fa-paperclip"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">Document de preuve</div>
                                <small class="text-muted">Ajouté le {{ $signalement->date_resolution->format('d/m/Y') }}</small>
                            </div>
                            <a href="{{ Storage::url($signalement->rapport_fichier) }}" 
                               target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="fas fa-eye me-1"></i> Voir
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-info border-0 rounded-3 mt-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt fa-lg me-3 text-info"></i>
                            <div class="small">
                                Ce rapport est maintenant visible par l'administrateur.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- FIN COLONNE DROITE -->
    </div>
    <!-- FIN ROW PRINCIPALE -->
</div>

<!-- MODAL DE RÉSOLUTION -->
<div class="modal fade" id="resolutionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}" 
                  enctype="multipart/form-data" id="rapportForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="resolu">
                
                <div class="modal-header bg-gradient-primary text-white border-0 py-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-check-circle me-2"></i>
                        Finaliser l'intervention
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 rounded-3 mb-4">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                            <div>
                                <strong class="d-block mb-2">Attention : Action définitive</strong>
                                <p class="mb-0">Une fois marqué comme résolu, vous ne pourrez plus modifier ce signalement.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">⏱️ Temps passé (heures)*</label>
                            <input type="number" name="temps_passe" class="form-control form-control-lg rounded-3" 
                                   step="0.5" min="0.5" required
                                   placeholder="Ex: 2.5 pour 2h30">
                            <small class="text-muted">Durée totale de l'intervention</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">📎 Fichier de preuve</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-paperclip"></i>
                                </span>
                                <input type="file" name="rapport_fichier" class="form-control form-control-lg rounded-end"
                                       accept="image/*,.pdf,.doc,.docx">
                            </div>
                            <small class="text-muted">Optionnel - Photo ou document</small>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">📋 Rapport détaillé*</label>
                        <textarea name="rapport_observations" class="form-control rounded-3" rows="6" 
                                  placeholder="Décrivez en détail :
• Les actions réalisées
• Les solutions apportées
• L'état final
• Les difficultés rencontrées
• Toute information utile pour l'administrateur"
                                  required></textarea>
                        <small class="text-muted">Ce rapport sera visible uniquement par l'administrateur</small>
                    </div>
                    
                    <div class="alert alert-info border-0 rounded-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3 text-info"></i>
                            <div>
                                <strong class="d-block mb-2">Ce qui va se passer :</strong>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i> Signalement marqué comme <strong>RÉSOLU</strong></li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i> Rapport enregistré définitivement</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Visible dans l'historique des interventions</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0 bg-light py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-check-circle me-2"></i> Confirmer la résolution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close-lightbox">&times;</span>
    <img class="lightbox-content" id="lightbox-img">
</div>

<style>
/* STYLES GÉNÉRAUX */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.bg-light-subtle {
    background-color: #f8f9fa !important;
}

/* BARRE DE PROGRESSION */
.progress-container {
    background: rgba(255, 255, 255, 0.1);
}

.progress-steps {
    position: relative;
}

.progress-line {
    height: 2px;
    z-index: 1;
}

.step {
    z-index: 2;
}

.step-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 1.2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.step.active .step-circle {
    transform: scale(1.1);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.step-label {
    font-size: 0.9rem;
    font-weight: 500;
    color: rgba(255,255,255,0.8);
}

.step.active .step-label {
    color: white;
    font-weight: 600;
}

/* IMAGE PREVIEW */
.image-preview {
    transition: transform 0.3s ease;
    cursor: pointer;
    overflow: hidden;
    border: 1px solid #dee2e6;
}

.image-preview:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.image-preview img {
    transition: transform 0.5s ease;
}

.image-preview:hover img {
    transform: scale(1.05);
}

.cursor-zoom {
    cursor: zoom-in;
}

/* ICONES */
.icon-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: center;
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

/* LIGHTBOX */
.lightbox {
    display: none;
    position: fixed;
    z-index: 9999;
    padding: 40px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.95);
    animation: fadeIn 0.3s ease;
}

.lightbox-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90vh;
    animation: zoomIn 0.3s ease;
}

.close-lightbox {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
    z-index: 10000;
}

.close-lightbox:hover {
    color: #ddd;
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes zoomIn {
    from { transform: scale(0.9); }
    to { transform: scale(1); }
}

/* PROGRESS BAR ANIMATED */
.progress-bar-animated {
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% { background-position: 1rem 0; }
    100% { background-position: 0 0; }
}

/* TEMPS ÉCOULÉ */
.time-display {
    position: relative;
}

.time-icon {
    transition: transform 0.3s ease;
}

.time-display:hover .time-icon {
    transform: rotate(15deg);
}

/* DESCRIPTION */
.description-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

.lh-lg {
    line-height: 1.8 !important;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .step-circle {
        width: 50px;
        height: 50px;
        font-size: 1rem;
    }
    
    .display-3 {
        font-size: 3rem;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .time-value {
        font-size: 2.5rem;
    }
}
</style>

<script>
// Fonctions Lightbox
function openLightbox(src) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    lightboxImg.src = src;
    lightbox.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Validation du formulaire
document.addEventListener('DOMContentLoaded', function() {
    const rapportForm = document.getElementById('rapportForm');
    if (rapportForm) {
        rapportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const tempsPasse = document.querySelector('input[name="temps_passe"]').value;
            const observations = document.querySelector('textarea[name="rapport_observations"]').value;
            
            // Validation
            if (!tempsPasse || tempsPasse <= 0) {
                showAlert('⚠️ Veuillez saisir le temps passé en heures (ex: 2.5)', 'warning');
                document.querySelector('input[name="temps_passe"]').focus();
                return;
            }
            
            if (!observations.trim() || observations.trim().length < 20) {
                showAlert('⚠️ Veuillez saisir un rapport détaillé d\'au moins 20 caractères', 'warning');
                document.querySelector('textarea[name="rapport_observations"]').focus();
                return;
            }
            
            if (confirm('Êtes-vous sûr de vouloir finaliser cette intervention ?\n\n' +
                       '✅ Le signalement sera marqué comme RÉSOLU\n' +
                       '📋 Le rapport sera enregistré définitivement\n' +
                       '🔒 Vous ne pourrez plus modifier ni le statut ni le rapport')) {
                
                const submitBtn = rapportForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Enregistrement...';
                submitBtn.disabled = true;
                
                // Soumettre le formulaire
                this.submit();
            }
        });
    }
    
    // Fermer la lightbox avec Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });
    
    // Fermer la lightbox en cliquant en dehors de l'image
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });
});

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>
@endsection