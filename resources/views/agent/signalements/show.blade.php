@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    
    <!-- EN-TÊTE SIMPLIFIÉE -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg bg-gradient-primary">
                <div class="card-body p-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-3 shadow">
                                        <i class="fas fa-exclamation-circle fa-2x"></i>
                                    </div>
                                </div>
                                <div>
                                    <h1 class="h2 fw-bold mb-1">Détails du signalement</h1>
                                    <p class="mb-0 opacity-90">
                                        <span class="badge bg-white bg-opacity-25 me-2">#{{ $signalement->id }}</span>
                                        <i class="fas fa-user me-1"></i> Agent: {{ Auth::user()->name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('agent.dashboard') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Retour
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- BARRE DE PROGRESSION DU STATUT -->
                <div class="progress-container">
                    <div class="progress-steps d-flex justify-content-between px-2">
                        <span class="step {{ $signalement->statut == 'en_attente' ? 'active' : '' }}">
                            <i class="fas fa-clock"></i> Attente
                        </span>
                        <span class="step {{ $signalement->statut == 'en_cours' ? 'active' : '' }}">
                            <i class="fas fa-spinner"></i> En cours
                        </span>
                        <span class="step {{ $signalement->statut == 'resolu' ? 'active' : '' }}">
                            <i class="fas fa-check"></i> Résolu
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- COLONNE GAUCHE - INFORMATIONS -->
        <div class="col-lg-8">
            <!-- CARTE PRINCIPALE -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            Détails du signalement
                        </h5>
                        <span class="badge bg-{{ $signalement->statut == 'en_attente' ? 'warning' : ($signalement->statut == 'en_cours' ? 'primary' : ($signalement->statut == 'resolu' ? 'success' : 'danger')) }} 
                              py-2 px-3">
                            {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- TYPE ET PRIORITÉ -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Type</label>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @switch($signalement->type)
                                        @case('dechets')
                                            <div class="bg-danger text-white rounded-circle p-2">
                                                <i class="fas fa-trash"></i>
                                            </div>
                                            @break
                                        @case('nids')
                                            <div class="bg-warning text-dark rounded-circle p-2">
                                                <i class="fas fa-road"></i>
                                            </div>
                                            @break
                                        @case('eclairage')
                                            <div class="bg-info text-white rounded-circle p-2">
                                                <i class="fas fa-lightbulb"></i>
                                            </div>
                                            @break
                                        @default
                                            <div class="bg-primary text-white rounded-circle p-2">
                                                <i class="fas fa-exclamation"></i>
                                            </div>
                                    @endswitch
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">{{ ucfirst($signalement->type) }}</h5>
                                    <small class="text-muted">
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
                                                default => 'info'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $priorityColor }}">Priorité: {{ $priority }}</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small">Dates</label>
                            <div class="d-flex flex-column">
                                <div class="mb-2">
                                    <small class="text-muted">Créé le:</small>
                                    <div class="fw-medium">
                                        <i class="far fa-calendar me-2"></i>
                                        {{ $signalement->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Dernière mise à jour:</small>
                                    <div class="fw-medium">
                                        <i class="far fa-clock me-2"></i>
                                        {{ $signalement->updated_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- DESCRIPTION -->
                    <div class="mb-4">
                        <label class="form-label text-muted small">Description</label>
                        <div class="card bg-light border-0 p-3">
                            <p class="mb-0">{{ $signalement->description }}</p>
                        </div>
                    </div>
                    
                    <!-- LOCALISATION -->
                    <div class="mb-4">
                        <label class="form-label text-muted small">Localisation</label>
                        <div class="card bg-light border-0 p-3">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-city text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted">Ville</small>
                                            <div class="fw-medium">{{ $signalement->ville ?? 'Non spécifié' }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-road text-primary me-3"></i>
                                        <div>
                                            <small class="text-muted">Adresse</small>
                                            <div class="fw-medium">{{ $signalement->adresse ?? 'Non spécifié' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($signalement->latitude && $signalement->longitude)
                            <div class="mt-3">
                                <a href="https://maps.google.com/?q={{ $signalement->latitude }},{{ $signalement->longitude }}" 
                                   target="_blank" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-external-link-alt me-1"></i> Ouvrir sur Google Maps
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- TIMELINE -->
                    <div class="mb-4">
                        <label class="form-label text-muted small">Historique</label>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Signalement créé</h6>
                                    <p class="text-muted small mb-0">{{ $signalement->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Assigné à l'agent</h6>
                                    <p class="text-muted small mb-0">{{ $signalement->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            @if($signalement->statut != 'en_attente')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold mb-1">Traitement en cours</h6>
                                    <p class="text-muted small mb-0">Statut: {{ ucfirst($signalement->statut) }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- IMAGE -->
            @if($signalement->image)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-camera text-primary me-2"></i>
                        Photo jointe
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $signalement->image) }}" 
                             alt="Photo du signalement" 
                             class="img-fluid rounded-3"
                             style="max-height: 300px;">
                    </div>
                    <div class="text-center">
                        <a href="{{ route('agent.signalements.download-image', $signalement->id) }}" 
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-download me-1"></i> Télécharger l'image
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- COLONNE DROITE - ACTIONS ET RAPPORT -->
        <div class="col-lg-4">
            <!-- CARTE ACTIONS -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-tasks text-primary me-2"></i>
                        Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($signalement->statut == 'en_attente')
                            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="en_cours">
                                <button type="submit" class="btn btn-primary btn-lg"
                                        onclick="return confirm('Commencer le traitement de ce signalement ?')">
                                    <i class="fas fa-play me-2"></i> Démarrer le traitement
                                </button>
                            </form>
                        @endif
                        
                        @if($signalement->statut == 'en_cours')
                            <!-- BOUTON POUR OUVRIRE LE MODAL DE RÉSOLUTION -->
                            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#resolutionModal">
                                <i class="fas fa-check-circle me-2"></i> Marquer comme résolu
                            </button>
                            
                            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="annule">
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Annuler ce signalement ?')">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </button>
                            </form>
                        @endif
                        
                        @if($signalement->statut == 'resolu')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                Signalement résolu. Le rapport a été enregistré.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- STATISTIQUES SIMPLES -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Temps écoulé
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="h1 fw-bold text-primary mb-2">
                        {{ $signalement->created_at->diffInHours(now()) }}h
                    </div>
                    <small class="text-muted">Depuis la création du signalement</small>
                </div>
            </div>
            
            <!-- AFFICHAGE DU RAPPORT SI EXISTANT -->
            @if($signalement->statut == 'resolu' && $signalement->temps_passe)
            <div class="card border-success shadow-sm">
                <div class="card-header bg-success bg-opacity-10 border-success border-0 py-3">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="fas fa-file-alt me-2"></i>
                        Rapport d'intervention
                    </h5>
                </div>
                
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="card bg-light p-2">
                                <small class="text-muted">Temps passé</small>
                                <div class="h5 fw-bold">{{ $signalement->temps_passe }}h</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-light p-2">
                                <small class="text-muted">Date résolution</small>
                                <div class="h6 fw-bold">{{ $signalement->date_resolution->format('d/m H:i') }}</div>
                            </div>
                        </div>
                    </div>
                    
                    @if($signalement->rapport_observations)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observations</label>
                        <div class="card bg-light p-3">
                            <p class="mb-0">{{ $signalement->rapport_observations }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($signalement->rapport_fichier)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fichier joint</label>
                        <div class="d-flex align-items-center p-2 border rounded">
                            <i class="fas fa-paperclip text-primary me-2"></i>
                            <div class="flex-grow-1">
                                <div class="fw-medium">Document joint</div>
                            </div>
                            <a href="{{ Storage::url($signalement->rapport_fichier) }}" 
                               target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Ce rapport est maintenant visible par l'administrateur.
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL POUR LA RÉSOLUTION AVEC RAPPORT -->
<div class="modal fade" id="resolutionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('agent.signalements.update-statut', $signalement->id) }}" 
                  enctype="multipart/form-data" id="rapportForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="resolu">
                
                <div class="modal-header">
                    <h5 class="modal-title">Marquer comme résolu avec rapport</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-warning mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Attention :</strong> Une fois marqué comme résolu, vous ne pourrez plus modifier ce signalement.
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Temps passé (heures)*</label>
                            <input type="number" name="temps_passe" class="form-control" 
                                   step="0.5" min="0.5" required
                                   placeholder="Ex: 2.5 pour 2h30">
                            <small class="text-muted">Durée totale de l'intervention</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Fichier de preuve</label>
                            <input type="file" name="rapport_fichier" class="form-control"
                                   accept="image/*,.pdf,.doc,.docx">
                            <small class="text-muted">Optionnel - Photo ou document</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rapport détaillé*</label>
                        <textarea name="rapport_observations" class="form-control" rows="6" 
                                  placeholder="Décrivez en détail :
• Les actions réalisées
• Les solutions apportées
• L'état final
• Les difficultés rencontrées
• Toute information utile pour l'administrateur"
                                  required></textarea>
                        <small class="text-muted">Ce rapport sera visible uniquement par l'administrateur</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <div class="d-flex">
                            <i class="fas fa-shield-alt fa-2x me-3 text-info"></i>
                            <div>
                                <strong class="d-block">Important</strong>
                                <ul class="mb-0">
                                    <li>✅ Le signalement sera marqué comme <strong>RÉSOLU</strong></li>
                                    <li>📋 Le rapport sera enregistré définitivement</li>
                                    <li>🔒 Vous ne pourrez plus modifier ni le statut ni le rapport</li>
                                    <li>👁️ Le rapport sera visible par l'administrateur</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Confirmer la résolution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- LIGHTBOX IMAGE -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close-lightbox">&times;</span>
    <img class="lightbox-content" id="lightbox-img">
</div>

<style>
/* STYLES SIMPLIFIÉS */
.progress-container {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 0 0 8px 8px;
}

.progress-steps {
    font-size: 0.9rem;
}

.step {
    color: #6c757d;
    padding: 5px 15px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.1);
}

.step.active {
    color: #ffc107;
    font-weight: bold;
    background: rgba(255, 193, 7, 0.2);
}

/* TIMELINE */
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
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content {
    padding-bottom: 10px;
}

/* LIGHTBOX */
.lightbox {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.9);
}

.lightbox-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
}

.close-lightbox {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.close-lightbox:hover {
    color: #bbb;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .progress-steps {
        font-size: 0.8rem;
    }
    
    .step {
        padding: 3px 10px;
    }
}
</style>

<script>
// Fonctions de base
function openLightbox(src) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    lightboxImg.src = src;
    lightbox.style.display = 'block';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}

// Validation du formulaire de rapport
document.addEventListener('DOMContentLoaded', function() {
    const rapportForm = document.getElementById('rapportForm');
    if (rapportForm) {
        rapportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const tempsPasse = document.querySelector('input[name="temps_passe"]').value;
            const observations = document.querySelector('textarea[name="rapport_observations"]').value;
            
            // Validation simple
            if (!tempsPasse || tempsPasse <= 0) {
                alert('⚠️ Veuillez saisir le temps passé en heures (ex: 2.5)');
                document.querySelector('input[name="temps_passe"]').focus();
                return;
            }
            
            if (!observations.trim() || observations.trim().length < 20) {
                alert('⚠️ Veuillez saisir un rapport détaillé d\'au moins 20 caractères');
                document.querySelector('textarea[name="rapport_observations"]').focus();
                return;
            }
            
            if (confirm('Êtes-vous sûr de vouloir finaliser cette intervention ?\n\n' +
                       '✅ Le signalement sera marqué comme RÉSOLU\n' +
                       '📋 Le rapport sera enregistré définitivement\n' +
                       '🔒 Vous ne pourrez plus modifier ni le statut ni le rapport')) {
                
                // Afficher un loader
                const submitBtn = rapportForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Enregistrement...';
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
});
</script>
@endsection