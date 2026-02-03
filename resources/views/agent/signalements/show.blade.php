@extends('layouts.appp')

@section('content')
<div class="container-fluid py-4">
    
    <!-- EN-TÊTE AMÉLIORÉE -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg bg-gradient-primary overflow-hidden">
                <!-- Élément décoratif -->
                <div class="position-absolute top-0 end-0 opacity-10">
                    <i class="fas fa-exclamation-circle fa-10x"></i>
                </div>
                
                <div class="card-body p-4 text-white position-relative">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-3 shadow-lg">
                                        <i class="fas fa-clipboard-list fa-2x"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h1 class="h2 fw-bold mb-0 me-3">Détails du Signalement</h1>
                                        <span class="badge bg-white bg-opacity-25 fs-6 py-2 px-3">
                                            #{{ str_pad($signalement->id, 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="d-inline-flex align-items-center">
                                            <i class="fas fa-user-circle me-2"></i>
                                            Agent: <strong class="ms-1">{{ Auth::user()->name }}</strong>
                                        </span>
                                        <span class="d-inline-flex align-items-center">
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            {{ $signalement->created_at->format('d/m/Y') }}
                                        </span>
                                        <span class="badge bg-{{ $signalement->statut == 'en_attente' ? 'warning' : ($signalement->statut == 'en_cours' ? 'primary' : ($signalement->statut == 'resolu' ? 'success' : 'danger')) }} 
                                            text-white py-1 px-3">
                                            {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-4 mt-md-0">
                            <a href="{{ route('agent.dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="fas fa-arrow-left me-2"></i> Retour au tableau de bord
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- BARRE DE PROGRESSION AMÉLIORÉE -->
                <div class="card-footer bg-white bg-opacity-10 border-0 py-3">
                    <div class="progress-steps-wrapper">
                        <div class="progress-steps d-flex justify-content-between position-relative">
                            <div class="progress-line position-absolute top-50 start-0 end-0"></div>
                            
                            <div class="step {{ $signalement->statut == 'en_attente' ? 'active' : ($signalement->statut != 'en_attente' ? 'completed' : '') }}">
                                <div class="step-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <span class="step-label">En attente</span>
                            </div>
                            
                            <div class="step {{ $signalement->statut == 'en_cours' ? 'active' : ($signalement->statut == 'resolu' ? 'completed' : '') }}">
                                <div class="step-icon">
                                    <i class="fas fa-spinner"></i>
                                </div>
                                <span class="step-label">En cours</span>
                            </div>
                            
                            <div class="step {{ $signalement->statut == 'resolu' ? 'active' : '' }}">
                                <div class="step-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <span class="step-label">Résolu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- COLONNE GAUCHE -->
        <div class="col-lg-8">
            <!-- CARTE PRINCIPALE AMÉLIORÉE -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-info-circle fa-lg"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Informations du Signalement</h3>
                        <p class="text-muted mb-0">Détails complets et historique</p>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- TYPE ET PRIORITÉ -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-4 h-100">
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Type de problème</label>
                                <div class="d-flex align-items-center">
                                    @switch($signalement->type)
                                        @case('dechets')
                                            <div class="icon-large bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-4">
                                                <i class="fas fa-trash fa-2x"></i>
                                            </div>
                                            @break
                                        @case('nids')
                                            <div class="icon-large bg-warning bg-opacity-10 text-warning rounded-circle p-3 me-4">
                                                <i class="fas fa-road fa-2x"></i>
                                            </div>
                                            @break
                                        @case('eclairage')
                                            <div class="icon-large bg-info bg-opacity-10 text-info rounded-circle p-3 me-4">
                                                <i class="fas fa-lightbulb fa-2x"></i>
                                            </div>
                                            @break
                                        @default
                                            <div class="icon-large bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-4">
                                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                                            </div>
                                    @endswitch
                                    <div>
                                        <h4 class="fw-bold mb-2 text-dark">{{ ucfirst($signalement->type) }}</h4>
                                        @php
                                            $priority = match($signalement->type) {
                                                'dechets' => 'Haute',
                                                'nids' => 'Moyenne',
                                                'eclairage' => 'Haute',
                                                default => 'Basse'
                                            };
                                            $priorityColor = match($priority) {
                                                'Haute' => 'danger',
                                                'Moyenne' => 'warning',
                                                default => 'success'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $priorityColor }} bg-opacity-10 text-{{ $priorityColor }} border border-{{ $priorityColor }} border-2 py-2 px-3 fw-medium">
                                            <i class="fas fa-flag me-2"></i> Priorité: {{ $priority }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 bg-light p-4 h-100">
                                <label class="form-label text-muted small text-uppercase fw-bold mb-3">Dates clés</label>
                                <div class="d-flex flex-column gap-3">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                            <i class="fas fa-calendar-plus"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Créé le</small>
                                            <div class="fw-bold text-dark">{{ $signalement->created_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-sm bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Dernière mise à jour</small>
                                            <div class="fw-bold text-dark">{{ $signalement->updated_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- DESCRIPTION -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-sm bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Description du problème</h5>
                        </div>
                        <div class="card border-0 bg-light p-4">
                            <div class="lead text-dark">{{ $signalement->description }}</div>
                        </div>
                    </div>
                    
                    <!-- LOCALISATION -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-sm bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Localisation</h5>
                        </div>
                        <div class="card border-0 bg-light p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-city text-primary me-3 fa-lg"></i>
                                        <div>
                                            <small class="text-muted">Ville</small>
                                            <div class="h5 fw-bold">{{ $signalement->ville ?? 'Non spécifié' }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-road text-primary me-3 fa-lg"></i>
                                        <div>
                                            <small class="text-muted">Adresse</small>
                                            <div class="h5 fw-bold">{{ $signalement->adresse ?? 'Non spécifié' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($signalement->latitude && $signalement->longitude)
                            <div class="mt-4 text-center">
                                <a href="https://maps.google.com/?q={{ $signalement->latitude }},{{ $signalement->longitude }}" 
                                   target="_blank" 
                                   class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-external-link-alt me-2"></i> Voir sur Google Maps
                                    <i class="fas fa-map ms-1"></i>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- TIMELINE AMÉLIORÉE -->
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-sm bg-purple bg-opacity-10 text-purple rounded-circle p-2 me-3">
                                <i class="fas fa-stream"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Historique d'activité</h5>
                        </div>
                        <div class="timeline-wrapper">
                            <div class="timeline">
                                <!-- Étape 1 -->
                                <div class="timeline-item {{ $signalement->statut != 'en_attente' ? 'completed' : 'current' }}">
                                    <div class="timeline-marker bg-success">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1">Signalement créé</h6>
                                        <p class="text-muted mb-0">{{ $signalement->created_at->format('d/m/Y à H:i') }}</p>
                                    </div>
                                </div>
                                
                                <!-- Étape 2 -->
                                @if($signalement->statut != 'en_attente')
                                <div class="timeline-item {{ $signalement->statut == 'en_cours' ? 'current' : 'completed' }}">
                                    <div class="timeline-marker bg-primary">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1">Assigné à l'agent</h6>
                                        <p class="text-muted mb-0">{{ $signalement->updated_at->format('d/m/Y à H:i') }}</p>
                                        <small class="text-primary">Responsable: {{ Auth::user()->name }}</small>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Étape 3 -->
                                @if($signalement->statut == 'resolu')
                                <div class="timeline-item current">
                                    <div class="timeline-marker bg-success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1">Signalement résolu</h6>
                                        <p class="text-muted mb-0">{{ $signalement->date_resolution->format('d/m/Y à H:i') }}</p>
                                        <small class="text-success">Temps total: {{ $signalement->temps_passe }}h</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- IMAGE AMÉLIORÉE -->
            @if($signalement->image)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-circle p-3 me-3">
                            <i class="fas fa-camera fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1">Photo du signalement</h3>
                            <p class="text-muted mb-0">Image fournie par le citoyen</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="image-container text-center mb-4">
                        <img src="{{ asset('storage/' . $signalement->image) }}" 
                             alt="Photo du signalement" 
                             class="img-fluid rounded-3 shadow-sm cursor-zoom"
                             onclick="openLightbox(this.src)"
                             style="max-height: 400px;">
                    </div>
                    <div class="text-center">
                        <a href="{{ asset('storage/' . $signalement->image) }}" 
                           download="signalement-{{ $signalement->id }}.jpg" 
                           class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-download me-2"></i> Télécharger l'image
                        </a>
                        <button onclick="openLightbox('{{ asset('storage/' . $signalement->image) }}')" 
                                class="btn btn-outline-secondary btn-lg px-4 ms-2">
                            <i class="fas fa-expand me-2"></i> Voir en plein écran
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- COLONNE DROITE AMÉLIORÉE -->
        <div class="col-lg-4">
            <!-- CARTE ACTIONS -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper bg-danger bg-opacity-10 text-danger rounded-circle p-3 me-3">
                            <i class="fas fa-bolt fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1">Actions rapides</h3>
                            <p class="text-muted mb-0">Gérer ce signalement</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="d-grid gap-3">
                        @if($signalement->statut == 'en_attente')
                            <form method="POST" action="{{ route('agent.signalements.changer-statut', $signalement->id) }}">
    @csrf
    @method('PATCH')
    <input type="hidden" name="statut" value="en_cours">
    <button type="submit" class="btn btn-primary btn-lg py-3"
            onclick="return confirm('Commencer le traitement de ce signalement ?')">
        <i class="fas fa-play-circle me-3 fa-lg"></i>
        <div class="text-start">
            <div class="fw-bold fs-5">Démarrer le traitement</div>
            <small class="opacity-75">Prendre en charge ce signalement</small>
        </div>
    </button>
</form>

                        @endif
                        
                        @if($signalement->statut == 'en_cours')
                            <button type="button" class="btn btn-success btn-lg py-3" 
                                    data-bs-toggle="modal" data-bs-target="#resolutionModal">
                                <i class="fas fa-check-circle me-3 fa-lg"></i>
                                <div class="text-start">
                                    <div class="fw-bold fs-5">Marquer comme résolu</div>
                                    <small class="opacity-75">Finaliser avec rapport d'intervention</small>
                                </div>
                            </button>
                            
                            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="annule">
                                <button type="submit" class="btn btn-outline-danger btn-lg py-3"
                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler ce signalement ? Cette action est irréversible.')">
                                    <i class="fas fa-times-circle me-3 fa-lg"></i>
                                    <div class="text-start">
                                        <div class="fw-bold">Annuler le signalement</div>
                                        <small class="opacity-75">Signaler comme non valide</small>
                                    </div>
                                </button>
                            </form>
                        @endif
                        
                        @if($signalement->statut == 'resolu')
                            <div class="alert alert-success border-0 shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                                    <div>
                                        <h5 class="fw-bold mb-1">Signalement résolu</h5>
                                        <p class="mb-0">Le rapport a été enregistré avec succès</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- STATISTIQUES AMÉLIORÉES - Temps intelligent -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-4">
        <div class="d-flex align-items-center">
            <div class="icon-wrapper bg-info bg-opacity-10 text-info rounded-circle p-3 me-3">
                <i class="fas fa-chart-line fa-lg"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1">Métriques temporelles</h3>
                <p class="text-muted mb-0">
                    @if($signalement->statut == 'resolu')
                        Durée totale de l'intervention
                    @else
                        Suivi de l'intervention
                    @endif
                </p>
            </div>
        </div>
    </div>
    <div class="card-body p-4 text-center">
        <div class="time-metric">
            @php
                // Calcul du temps selon le statut
                if ($signalement->statut == 'resolu' && $signalement->date_resolution) {
                    // Si résolu, calculer le temps entre création et résolution
                    $totalHours = $signalement->created_at->diffInHours($signalement->date_resolution);
                    $isResolved = true;
                } else {
                    // Sinon, calculer le temps depuis la création jusqu'à maintenant
                    $totalHours = $signalement->created_at->diffInHours(now());
                    $isResolved = false;
                }
                
                $days = floor($totalHours / 24);
                $hours = $totalHours % 24;
                $minutes = $signalement->created_at->diffInMinutes($isResolved ? $signalement->date_resolution : now()) % 60;
                
                // Calcul de la progression (max 100%)
                $progress = min($totalHours * 5, 100);
            @endphp
            
            <!-- Affichage compact du temps -->
            <div class="mb-4">
                <div class="time-compact display-2 fw-bold mb-2 
                    @if($isResolved) text-success @else text-primary @endif">
                    @if($days > 0)
                        <span class="time-part">{{ $days }}<small class="time-unit">j</small></span>
                    @endif
                    <span class="time-part">{{ sprintf('%02d', $hours) }}<small class="time-unit">h</small></span>
                    <span class="time-part">{{ sprintf('%02d', $minutes) }}<small class="time-unit">m</small></span>
                </div>
                <div class="h5 text-muted mb-3">
                    @if($isResolved)
                        <span class="badge bg-success bg-opacity-10 text-success border border-success py-2 px-3">
                            <i class="fas fa-check-circle me-1"></i> Durée finale
                        </span>
                    @else
                        Temps écoulé
                    @endif
                </div>
            </div>
            
            <!-- Barre de progression avec contexte -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">
                        <i class="fas fa-play-circle me-1"></i> 
                        Début: {{ $signalement->created_at->format('H:i') }}
                    </small>
                    <small class="text-muted">
                        @if($isResolved)
                            <i class="fas fa-flag-checkered me-1 text-success"></i>
                            Fin: {{ $signalement->date_resolution->format('H:i') }}
                        @else
                            <i class="fas fa-clock me-1"></i>
                            Maintenant: {{ now()->format('H:i') }}
                        @endif
                    </small>
                </div>
                
                <div class="progress" style="height: 12px; border-radius: 6px;">
                    <div class="progress-bar 
                        @if($isResolved) 
                            bg-success progress-bar-striped 
                        @else 
                            bg-primary progress-bar-striped 
                        @endif" 
                         role="progressbar" 
                         style="width: {{ $progress }}%"
                         aria-valuenow="{{ $progress }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        <span class="visually-hidden">{{ $progress }}%</span>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-2">
                    <small class="text-muted">0h</small>
                    <small class="
                        @if($isResolved) 
                            text-success fw-bold 
                        @else 
                            text-primary fw-bold 
                        @endif">
                        {{ $totalHours }}h 
                        @if($isResolved)
                            total
                        @else
                            écoulées
                        @endif
                    </small>
                    <small class="text-muted">20h</small>
                </div>
            </div>
            
            <!-- Détails contextuels -->
            <div class="mt-4">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-2 bg-light rounded">
                            <div class="h6 fw-bold text-dark mb-1">{{ $days }}</div>
                            <small class="text-muted">Jours</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded">
                            <div class="h6 fw-bold text-dark mb-1">{{ $hours }}</div>
                            <small class="text-muted">Heures</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 bg-light rounded">
                            <div class="h6 fw-bold text-dark mb-1">{{ $minutes }}</div>
                            <small class="text-muted">Minutes</small>
                        </div>
                    </div>
                </div>
                
                <!-- Informations spécifiques selon le statut -->
                @if($isResolved)
                    <div class="alert alert-success border-success border-2 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-stopwatch me-2"></i>
                            <div class="text-start">
                                <div class="fw-bold">Intervention terminée</div>
                                <small>Résolue le {{ $signalement->date_resolution->format('d/m/Y à H:i') }}</small>
                            </div>
                        </div>
                    </div>
                    
                    <small class="text-muted d-block">
                        <i class="fas fa-clock me-1"></i>
                        Durée totale : {{ $totalHours }} heure{{ $totalHours > 1 ? 's' : '' }}
                    </small>
                @else
                    <div class="alert 
                        @if($totalHours > 48) 
                            alert-danger border-danger 
                        @elseif($totalHours > 24) 
                            alert-warning border-warning 
                        @else 
                            alert-info border-info 
                        @endif mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas 
                                @if($totalHours > 48) 
                                    fa-exclamation-triangle 
                                @elseif($totalHours > 24) 
                                    fa-clock 
                                @else 
                                    fa-info-circle 
                                @endif me-2"></i>
                            <div class="text-start">
                                @if($totalHours > 48)
                                    <div class="fw-bold">Intervention urgente</div>
                                    <small>Dépassement du délai recommandé</small>
                                @elseif($totalHours > 24)
                                    <div class="fw-bold">Intervention en cours</div>
                                    <small>Délai modéré</small>
                                @else
                                    <div class="fw-bold">Intervention en cours</div>
                                    <small>Délai normal</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <small class="text-muted d-block">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Signalement créé le {{ $signalement->created_at->format('d/m/Y') }}
                    </small>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.time-compact {
    font-family: 'SF Mono', 'Monaco', 'Consolas', monospace;
    letter-spacing: 1px;
}

.time-part {
    position: relative;
    margin: 0 2px;
    display: inline-block;
}

.time-part:not(:last-child)::after {
    content: ':';
    color: #adb5bd;
    font-weight: 300;
    margin: 0 4px;
}

.time-unit {
    font-size: 0.5em;
    margin-left: 2px;
    color: #6c757d;
    vertical-align: super;
}

/* Animation seulement si non résolu */
@if($signalement->statut != 'resolu')
.progress-bar-striped {
    background-image: linear-gradient(
        45deg,
        rgba(255, 255, 255, 0.15) 25%,
        transparent 25%,
        transparent 50%,
        rgba(255, 255, 255, 0.15) 50%,
        rgba(255, 255, 255, 0.15) 75%,
        transparent 75%,
        transparent
    );
    background-size: 1rem 1rem;
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% {
        background-position: 1rem 0;
    }
    100% {
        background-position: 0 0;
    }
}
@endif

/* Styles spécifiques pour statut résolu */
.resolved-time {
    color: #198754 !important;
}

/* Indicateur visuel du statut */
.status-indicator {
    position: relative;
    padding-left: 25px;
}

.status-indicator::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: currentColor;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(25, 135, 84, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
    }
}

/* Pour le statut non résolu */
.status-indicator.in-progress::before {
    background-color: #0d6efd;
    animation: pulse-blue 2s infinite;
}

@keyframes pulse-blue {
    0% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(13, 110, 253, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
    }
}
</style>
            
            <!-- RAPPORT D'INTERVENTION -->
@if($signalement->statut == 'resolu' && $signalement->temps_passe)
<div class="card border-success border-3 shadow-sm">
    <div class="card-header bg-success bg-opacity-10 border-0 py-4">
        <div class="d-flex align-items-center">
            <div class="icon-wrapper bg-success bg-opacity-25 text-success rounded-circle p-3 me-3">
                <i class="fas fa-file-alt fa-lg"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-1 text-success">Rapport d'Intervention</h3>
                <p class="text-success mb-0">Documentation complète</p>
            </div>
        </div>
    </div>
    
    <div class="card-body p-4">
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="metric-card bg-light p-3 rounded-3">
                    <div class="text-muted small mb-1">Temps passé</div>
                    <div class="h2 fw-bold text-success">{{ $signalement->temps_passe }}<small class="h5">h</small></div>
                </div>
            </div>
            <div class="col-6">
                <div class="metric-card bg-light p-3 rounded-3">
                    <div class="text-muted small mb-1">Date résolution</div>
                    <div class="h4 fw-bold">
                        {{ optional($signalement->date_resolution)->format('d/m') ?? 'N/A' }}
                    </div>
                    <div class="text-muted small">
                        {{ optional($signalement->date_resolution)->format('H:i') ?? '' }}
                    </div>
                </div>
            </div>
        </div>
        
        @if($signalement->rapport_observations)
        <div class="mb-4">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-clipboard-check text-success me-2"></i>
                Observations
            </h5>
            <div class="card bg-light border-0 p-3">
                <p class="mb-0">{{ $signalement->rapport_observations }}</p>
            </div>
        </div>
        @endif
        
        @if($signalement->rapport_fichier)
        <div class="mb-4">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-paperclip text-success me-2"></i>
                Pièces jointes
            </h5>
            <div class="card bg-light border-0 p-3">
                <div class="d-flex align-items-center">
                    @php
                        // Vérifier si le fichier existe avant d'accéder à ses métadonnées
                        $fileExists = false;
                        $fileSize = 'Taille inconnue';
                        $fileName = 'Fichier joint';
                        
                        try {
                            // Vérifier si le fichier existe
                            if (Storage::disk('public')->exists($signalement->rapport_fichier)) {
                                $fileExists = true;
                                $fileSize = round(Storage::disk('public')->size($signalement->rapport_fichier) / 1024, 2) . ' Ko';
                                $fileName = basename($signalement->rapport_fichier);
                            }
                        } catch (\Exception $e) {
                            // En cas d'erreur, on utilise les valeurs par défaut
                            $fileExists = false;
                        }
                        
                        // Déterminer l'icône en fonction de l'extension
                        $extension = pathinfo($signalement->rapport_fichier, PATHINFO_EXTENSION);
                        $iconClass = 'file';
                        $iconColor = 'text-secondary';
                        
                        switch(strtolower($extension)) {
                            case 'pdf':
                                $iconClass = 'file-pdf';
                                $iconColor = 'text-danger';
                                break;
                            case 'doc':
                            case 'docx':
                                $iconClass = 'file-word';
                                $iconColor = 'text-primary';
                                break;
                            case 'jpg':
                            case 'jpeg':
                            case 'png':
                            case 'gif':
                                $iconClass = 'file-image';
                                $iconColor = 'text-success';
                                break;
                        }
                    @endphp
                    
                    <i class="fas fa-{{ $iconClass }} {{ $iconColor }} fa-2x me-3"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $fileName }}</div>
                        <small class="text-muted">{{ $fileSize }}</small>
                    </div>
                    @if($fileExists)
                    <a href="{{ Storage::disk('public')->url($signalement->rapport_fichier) }}" 
                       target="_blank" class="btn btn-success btn-sm">
                        <i class="fas fa-eye me-1"></i> Voir
                    </a>
                    @else
                    <button class="btn btn-warning btn-sm" disabled title="Fichier non disponible">
                        <i class="fas fa-exclamation-triangle me-1"></i> Indisponible
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endif
        
        <div class="alert alert-success border-success border-2">
            <div class="d-flex">
                <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                <div>
                    <h6 class="fw-bold mb-1">✅ Rapport finalisé</h6>
                    <p class="mb-0 small">Ce rapport est maintenant disponible pour l'administrateur.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- MODAL DE RÉSOLUTION AMÉLIORÉ -->
<div class="modal fade" id="resolutionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle p-2 me-3 bg-white bg-opacity-25">
                        <i class="fas fa-check-circle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0">Finaliser l'intervention</h5>
                        <small class="opacity-75">Remplissez le rapport d'intervention</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}" 
                  enctype="multipart/form-data" id="rapportForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="resolu">
                
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-warning border-2 mb-4">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                            <div>
                                <strong class="d-block">Attention : Action définitive</strong>
                                <p class="mb-0">Cette action marquera le signalement comme résolu et générera un rapport permanent.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="fas fa-clock text-primary me-2"></i>
                                Temps passé (heures)*
                            </label>
                            <div class="input-group input-group-lg">
                                <input type="number" name="temps_passe" class="form-control border-2" 
                                       step="0.5" min="0.5" required placeholder="Ex: 2.5">
                                <span class="input-group-text bg-light border-2 fw-bold">heures</span>
                            </div>
                            <small class="text-muted mt-1">Durée totale de votre intervention</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                <i class="fas fa-paperclip text-primary me-2"></i>
                                Pièce jointe
                            </label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="rapport_fichier" class="form-control form-control-lg border-2" 
                                       id="fileUpload" accept="image/*,.pdf,.doc,.docx">
                                <label for="fileUpload" class="form-label text-muted mt-2">
                                    <small>Formats acceptés : JPG, PNG, PDF, DOC (Max 5MB)</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            Rapport détaillé*
                        </label>
                        <textarea name="rapport_observations" class="form-control border-2" 
                                  rows="6" placeholder="Décrivez en détail votre intervention..." required></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Incluez : actions réalisées, solutions apportées, difficultés rencontrées
                        </div>
                    </div>
                    
                    <div class="card border-info border-2">
                        <div class="card-body">
                            <h6 class="fw-bold text-info mb-3">
                                <i class="fas fa-shield-alt me-2"></i>
                                Ce qui va se passer
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <div>
                                            <div class="fw-bold">Statut mis à jour</div>
                                            <small class="text-muted">Passera à "Résolu"</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-lock text-warning me-3"></i>
                                        <div>
                                            <div class="fw-bold">Verrouillage</div>
                                            <small class="text-muted">Aucune modification ultérieure</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-eye text-primary me-3"></i>
                                        <div>
                                            <div class="fw-bold">Visibilité</div>
                                            <small class="text-muted">Rapport visible par l'admin</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-history text-info me-3"></i>
                                        <div>
                                            <div class="fw-bold">Historique</div>
                                            <small class="text-muted">Tracé complet conservé</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4" 
                            data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-success btn-lg px-5" id="submitBtn">
                        <i class="fas fa-check-circle me-2"></i> Confirmer la résolution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- LIGHTBOX AMÉLIORÉ -->
<div class="lightbox-overlay" onclick="closeLightbox()">
    <div class="lightbox-container">
        <button class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </button>
        <button class="lightbox-download" onclick="downloadImage()" title="Télécharger">
            <i class="fas fa-download"></i>
        </button>
        <img class="lightbox-image" id="lightbox-img">
        <div class="lightbox-caption">Signalement #{{ $signalement->id }}</div>
    </div>
</div>

<style>
/* COULEURS PERSONNALISÉES */
:root {
    --primary-color: #4361ee;
    --success-color: #06d6a0;
    --warning-color: #ffd166;
    --danger-color: #ef476f;
    --info-color: #118ab2;
    --purple-color: #7209b7;
}

/* EN-TÊTE ET PROGRESSION */
.card.bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, #3a56d4 100%);
}

.progress-steps-wrapper {
    position: relative;
    padding: 0 20px;
}

.progress-line {
    height: 3px;
    background: rgba(255, 255, 255, 0.2);
    z-index: 1;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
}

.step-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin-bottom: 8px;
    transition: all 0.3s ease;
    border: 3px solid transparent;
}

.step.active .step-icon {
    background: var(--warning-color);
    color: #000;
    border-color: white;
    transform: scale(1.1);
    box-shadow: 0 0 0 4px rgba(255, 209, 102, 0.3);
}

.step.completed .step-icon {
    background: var(--success-color);
    color: white;
}

.step-label {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.step.active .step-label {
    color: white;
    font-weight: 600;
}

/* ICÔNES */
.icon-wrapper {
    transition: transform 0.3s ease;
}

.icon-wrapper:hover {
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

/* CARTES */
.card {
    border-radius: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

/* TIMELINE */
.timeline-wrapper {
    position: relative;
    padding-left: 40px;
}

.timeline {
    position: relative;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, var(--success-color), var(--primary-color));
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 30px;
}

.timeline-item.completed .timeline-marker {
    background: var(--success-color);
    border-color: white;
}

.timeline-item.current .timeline-marker {
    background: var(--primary-color);
    border-color: white;
    box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
    transform: scale(1.1);
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
    border: 3px solid white;
    z-index: 2;
    transition: all 0.3s ease;
}

.timeline-content {
    background: white;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

/* LIGHTBOX */
.lightbox-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 9999;
    animation: fadeIn 0.3s ease;
}

.lightbox-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    max-width: 90%;
    max-height: 90%;
}

.lightbox-image {
    max-width: 100%;
    max-height: 70vh;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    background: none;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    transition: color 0.3s ease;
}

.lightbox-close:hover {
    color: var(--danger-color);
}

.lightbox-download {
    position: absolute;
    top: -40px;
    right: 50px;
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    transition: color 0.3s ease;
}

.lightbox-download:hover {
    color: var(--success-color);
}

.lightbox-caption {
    color: white;
    text-align: center;
    margin-top: 15px;
    font-size: 1.2rem;
}

/* MÉTRIQUES */
.time-metric {
    padding: 20px;
}

.metric-card {
    transition: transform 0.3s ease;
}

.metric-card:hover {
    transform: translateY(-3px);
}

/* ANIMATIONS */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.cursor-zoom {
    cursor: zoom-in;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .progress-steps-wrapper {
        padding: 0 10px;
    }
    
    .step-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .step-label {
        font-size: 0.8rem;
    }
    
    .timeline-wrapper {
        padding-left: 30px;
    }
    
    .timeline-marker {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
    }
}
</style>

<script>
// Lightbox
function openLightbox(src) {
    const lightbox = document.querySelector('.lightbox-overlay');
    const lightboxImg = document.getElementById('lightbox-img');
    lightboxImg.src = src;
    lightbox.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.querySelector('.lightbox-overlay');
    lightbox.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function downloadImage() {
    const img = document.getElementById('lightbox-img');
    const link = document.createElement('a');
    link.href = img.src;
    link.download = 'signalement-{{ $signalement->id }}.jpg';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Fermer lightbox avec Échap
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
});

// Validation du formulaire
document.addEventListener('DOMContentLoaded', function() {
    const rapportForm = document.getElementById('rapportForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (rapportForm) {
        rapportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const tempsPasse = document.querySelector('input[name="temps_passe"]');
            const observations = document.querySelector('textarea[name="rapport_observations"]');
            
            // Validation
            let isValid = true;
            
            if (!tempsPasse.value || parseFloat(tempsPasse.value) < 0.5) {
                tempsPasse.classList.add('is-invalid');
                isValid = false;
            } else {
                tempsPasse.classList.remove('is-invalid');
            }
            
            if (!observations.value.trim() || observations.value.trim().length < 20) {
                observations.classList.add('is-invalid');
                isValid = false;
            } else {
                observations.classList.remove('is-invalid');
            }
            
            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Champs manquants',
                    text: 'Veuillez remplir tous les champs obligatoires correctement.',
                    confirmButtonColor: '#4361ee'
                });
                return;
            }
            
            // Confirmation
            Swal.fire({
                title: 'Confirmer la résolution',
                html: `
                    <div class="text-start">
                        <p>Êtes-vous sûr de vouloir finaliser cette intervention ?</p>
                        <div class="alert alert-light border-start border-3 border-success">
                            <strong>Cette action est définitive :</strong>
                            <ul class="mb-0 mt-2">
                                <li>✅ Signalement marqué comme <strong>RÉSOLU</strong></li>
                                <li>📋 Rapport enregistré définitivement</li>
                                <li>🔒 Aucune modification ultérieure possible</li>
                                <li>👁️ Rapport visible par l'administrateur</li>
                            </ul>
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Oui, confirmer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#06d6a0',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Afficher le loader
                    const originalHtml = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                        Enregistrement en cours...
                    `;
                    submitBtn.disabled = true;
                    
                    // Soumettre le formulaire
                    rapportForm.submit();
                }
            });
        });
    }
    
    // Validation en temps réel
    const inputs = document.querySelectorAll('#rapportForm input, #rapportForm textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
            }
        });
    });
});
</script>
@endsection