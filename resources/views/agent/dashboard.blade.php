@extends('layouts.appp')

@section('content')
<div class="container-fluid py-4">
    
    <!-- EN-TÊTE ÉLÉGANT -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-primary">
                <div class="card-body p-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                        <i class="fas fa-user-shield fa-2x"></i>
                                    </div>
                                </div>
                                <div>
                                    <h1 class="h2 fw-bold mb-1">Tableau de bord Agent</h1>
                                    <p class="mb-0 opacity-90">
                                        <i class="fas fa-user me-1"></i> {{ Auth::user()->name }}
                                        @if($recentCount > 0)
                                            • <i class="fas fa-history me-1 ms-2"></i> {{ $recentCount }} nouveaux cette semaine
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="d-inline-block bg-white bg-opacity-25 px-4 py-3 rounded-3">
                                <div class="text-center">
                                    <div class="h1 fw-bold mb-0">{{ $stats['taux_resolution'] }}%</div>
                                    <small class="opacity-90">Taux de résolution</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS CARDS MODERNES -->
    <div class="row g-3 mb-4">
        @php
            $statCards = [
                [
                    'count' => $stats['total'],
                    'label' => 'Total assignés',
                    'icon' => 'tasks',
                    'color' => 'primary',
                    'bg' => 'bg-primary bg-opacity-10',
                    'icon_bg' => 'bg-primary'
                ],
                [
                    'count' => $stats['en_attente'],
                    'label' => 'En attente',
                    'icon' => 'clock',
                    'color' => 'warning',
                    'bg' => 'bg-warning bg-opacity-10',
                    'icon_bg' => 'bg-warning',
                    'action' => true
                ],
                [
                    'count' => $stats['en_cours'],
                    'label' => 'En cours',
                    'icon' => 'spinner',
                    'color' => 'info',
                    'bg' => 'bg-info bg-opacity-10',
                    'icon_bg' => 'bg-info'
                ],
                [
                    'count' => $stats['resolus'],
                    'label' => 'Résolus',
                    'icon' => 'check-circle',
                    'color' => 'success',
                    'bg' => 'bg-success bg-opacity-10',
                    'icon_bg' => 'bg-success',
                    'trend' => $stats['taux_resolution'] . '% succès'
                ]
            ];
        @endphp
        
        @foreach($statCards as $card)
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 {{ $card['bg'] }}">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="text-muted mb-1">{{ $card['label'] }}</h6>
                            <h2 class="fw-bold mb-0">{{ $card['count'] }}</h2>
                        </div>
                        <div class="{{ $card['icon_bg'] }} text-white rounded-circle p-3">
                            <i class="fas fa-{{ $card['icon'] }} fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if(isset($card['action']) && $card['action'])
                            <a href="#en-attente-section" class="btn btn-sm btn-{{ $card['color'] }} w-100">
                                <i class="fas fa-play me-1"></i> Traiter maintenant
                            </a>
                        @elseif(isset($card['trend']))
                            <small class="text-{{ $card['color'] }}">
                                <i class="fas fa-arrow-up me-1"></i> {{ $card['trend'] }}
                            </small>
                        @else
                            <small class="text-muted">
                                <i class="fas fa-chart-line me-1"></i> Suivi en temps réel
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- SIGNALEMENTS EN ATTENTE - MISE EN AVANT -->
    @if($enAttente->count() > 0)
    <div class="card border-warning border-2 shadow-lg mb-4" id="en-attente-section">
        <div class="card-header bg-warning bg-opacity-10 border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-dark rounded-circle p-2 me-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Signalements en attente</h6>
                        <small class="text-muted">{{ $enAttente->count() }} nécessitent votre attention</small>
                    </div>
                </div>
                <button class="btn btn-warning btn-sm" onclick="startAllPending()">
                    <i class="fas fa-play me-1"></i> Tout démarrer
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="row g-0">
                @foreach($enAttente as $signalement)
                <div class="col-md-6 col-lg-4 border-end border-bottom border-warning border-opacity-25">
                    <div class="p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-secondary">#{{ $signalement->id }}</span>
                                <span class="badge bg-warning">En attente</span>
                            </div>
                            <small class="text-muted">
                                {{ $signalement->created_at->format('d/m H:i') }}
                            </small>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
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
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ ucfirst($signalement->type) }}</h6>
                                <p class="small text-muted mb-2">{{ Str::limit($signalement->description, 60) }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if($signalement->ville)
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $signalement->ville }}
                                    </small>
                                @endif
                            </div>
                            <div>
                                <button class="btn btn-sm btn-primary start-btn" 
                                        data-id="{{ $signalement->id }}"
                                        data-description="{{ Str::limit($signalement->description, 50) }}">
                                    <i class="fas fa-play me-1"></i> Démarrer
                                </button>
                                <a href="{{ route('agent.signalements.show', $signalement->id) }}" 
                                   class="btn btn-sm btn-outline-secondary ms-1">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- BARRE D'OUTILS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-filter text-muted"></i>
                        </span>
                        <select id="filterStatut" class="form-select border-0 bg-light">
                            <option value="all">Tous les statuts</option>
                            <option value="en_attente">⏳ En attente</option>
                            <option value="en_cours">🚧 En cours</option>
                            <option value="resolu">✅ Résolu</option>
                            <option value="annule">❌ Annulé</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-tag text-muted"></i>
                        </span>
                        <select id="filterType" class="form-select border-0 bg-light">
                            <option value="all">Tous les types</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-end">
                        <button id="resetFilters" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-redo me-1"></i> Réinitialiser
                        </button>
                        <button id="showAll" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i> Tout voir
                        </button>
                        <div class="dropdown">
                            <button class="btn btn-success btn-sm dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown">
                                <i class="fas fa-bolt me-1"></i> Actions rapides
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#" onclick="startAllPending()">
                                    <i class="fas fa-play text-primary me-2"></i> Tout démarrer
                                </a></li>
                                <li><a class="dropdown-item" href="#" onclick="resolveSelected()">
                                    <i class="fas fa-check-double text-success me-2"></i> Tout résoudre
                                </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLEAU MODERNE DES SIGNALEMENTS -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="signalementsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;" class="ps-4">
                                <input type="checkbox" id="selectAllCheckbox" class="form-check-input">
                            </th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Localisation</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th class="text-end pe-4" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($signalements as $signalement)
                        <tr class="signalement-row" 
                            data-statut="{{ $signalement->statut }}" 
                            data-type="{{ $signalement->type }}"
                            data-id="{{ $signalement->id }}">
                            
                            <td class="ps-4">
                                <input type="checkbox" class="form-check-input signalement-checkbox" 
                                       value="{{ $signalement->id }}">
                            </td>
                            
                            <!-- TYPE AVEC ICÔNE -->
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        @switch($signalement->type)
                                            @case('dechets')
                                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2">
                                                    <i class="fas fa-trash"></i>
                                                </div>
                                                @break
                                            @case('nids')
                                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2">
                                                    <i class="fas fa-road"></i>
                                                </div>
                                                @break
                                            @case('eclairage')
                                                <div class="bg-info bg-opacity-10 text-info rounded-circle p-2">
                                                    <i class="fas fa-lightbulb"></i>
                                                </div>
                                                @break
                                            @default
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2">
                                                    <i class="fas fa-exclamation"></i>
                                                </div>
                                        @endswitch
                                    </div>
                                    <div>
                                        <strong class="d-block">{{ ucfirst($signalement->type) }}</strong>
                                        @if($signalement->nom)
                                            <small class="text-muted">{{ $signalement->nom }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            
                            <!-- DESCRIPTION -->
                            <td>
                                <div class="description-container">
                                    <div class="fw-medium mb-1">{{ Str::limit($signalement->description, 70) }}</div>
                                    @if(strlen($signalement->description) > 70)
                                        <a href="#" class="small text-primary see-more" 
                                           data-full="{{ $signalement->description }}">
                                            <i class="fas fa-chevron-right me-1"></i>voir plus
                                        </a>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- LOCALISATION -->
                            <td>
                                <div>
                                    <div class="fw-medium">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                        {{ $signalement->ville ?? 'Non spécifié' }}
                                    </div>
                                    @if($signalement->adresse)
                                        <small class="text-muted d-block">{{ Str::limit($signalement->adresse, 30) }}</small>
                                    @endif
                                    @if($signalement->latitude && $signalement->longitude)
                                        <a href="https://maps.google.com/?q={{ $signalement->latitude }},{{ $signalement->longitude }}" 
                                           target="_blank"
                                           class="small text-primary d-block mt-1">
                                            <i class="fas fa-external-link-alt me-1"></i>Ouvrir carte
                                        </a>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- STATUT -->
                            <td>
                                <span class="badge bg-{{ $signalement->statut == 'en_attente' ? 'warning' : ($signalement->statut == 'en_cours' ? 'primary' : ($signalement->statut == 'resolu' ? 'success' : 'danger')) }} 
                                      py-2 px-3 statut-badge d-inline-flex align-items-center"
                                      id="statut-badge-{{ $signalement->id }}">
                                    @if($signalement->statut == 'en_attente')
                                        <i class="fas fa-clock me-1"></i>
                                    @elseif($signalement->statut == 'en_cours')
                                        <i class="fas fa-spinner me-1"></i>
                                    @elseif($signalement->statut == 'resolu')
                                        <i class="fas fa-check me-1"></i>
                                    @else
                                        <i class="fas fa-times me-1"></i>
                                    @endif
                                    {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}
                                </span>
                            </td>
                            
                            <!-- DATE -->
                            <td>
                                <div>
                                    <div class="fw-medium">{{ $signalement->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $signalement->created_at->format('H:i') }}</small>
                                </div>
                            </td>
                            
                            <!-- ACTIONS -->
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm" role="group">
                                  <!-- Bouton Voir détails - GRAND ET VISIBLE -->
    <a href="{{ route('agent.signalements.show', $signalement->id) }}" 
       class="btn btn-primary btn-sm d-flex align-items-center"
       title="Voir les détails complets du signalement">
        <i class="fas fa-eye me-1"></i> 
        <span>résoudre</span>  
             </a>                       
                                    <!-- Actions avec bouton détails bien visible -->

                            </td>
                        </tr>
                        @endforeach
                        
                        @if($signalements->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <div class="mb-3">
                                        <i class="fas fa-inbox fa-4x opacity-25"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">Aucun signalement assigné</h5>
                                    <p class="mb-0">Vous n'avez aucune mission en cours pour le moment.</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div id="selectedCount" class="d-none me-3">
                        <span class="badge bg-info">
                            <span id="selectedCountNumber">0</span> sélectionné(s)
                        </span>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ $signalements->count() }} signalement(s) au total
                    </small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown" id="groupActionsBtn" disabled>
                        <i class="fas fa-cog me-1"></i> Actions sur sélection
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="setSelectedStatus('en_cours')">
                            <i class="fas fa-play text-primary me-2"></i> Mettre en cours
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="setSelectedStatus('resolu')">
                            <i class="fas fa-check text-success me-2"></i> Marquer résolu
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="setSelectedStatus('annule')">
                            <i class="fas fa-times text-danger me-2"></i> Annuler
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MODAL SIMPLE POUR CHANGER STATUT -->
<div class="modal fade" id="statutModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="statutForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Changer le statut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nouveau statut</label>
                        <select name="statut" class="form-select" required>
                            <option value="en_cours">En cours</option>
                            <option value="resolu">Résolu</option>
                            <option value="annule">Annulé</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note (optionnelle)</label>
                        <textarea name="commentaire" class="form-control" rows="2" 
                                  placeholder="Ajoutez une note..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #0d6efd, #4dabff) !important;
}

.signalement-row:hover {
    background-color: rgba(13, 110, 253, 0.04);
    transition: background-color 0.2s ease;
}

.statut-badge {
    font-weight: 500;
    min-width: 100px;
    text-align: center;
    border-radius: 20px;
}

.description-container {
    max-width: 250px;
}

.type-icon-container {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}

.table th {
    font-weight: 600;
    color: #495057;
    border-top: none;
    border-bottom: 2px solid #e9ecef;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

.dropdown-menu {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border: none;
    border-radius: 8px;
}

.badge {
    font-weight: 500;
}

@media (max-width: 768px) {
    .description-container {
        max-width: 150px;
    }
    
    .statut-badge {
        min-width: 80px;
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .btn-group {
        flex-wrap: nowrap;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ========== FILTRES SIMPLES ==========
    const filterStatut = document.getElementById('filterStatut');
    const filterType = document.getElementById('filterType');
    const resetBtn = document.getElementById('resetFilters');
    const showAllBtn = document.getElementById('showAll');
    
    function applyFilters() {
        const rows = document.querySelectorAll('.signalement-row');
        const statutValue = filterStatut.value;
        const typeValue = filterType.value;
        
        rows.forEach(row => {
            const show = 
                (statutValue === 'all' || row.dataset.statut === statutValue) &&
                (typeValue === 'all' || row.dataset.type === typeValue);
            
            row.style.display = show ? '' : 'none';
        });
    }
    
    if (filterStatut) filterStatut.addEventListener('change', applyFilters);
    if (filterType) filterType.addEventListener('change', applyFilters);
    
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            filterStatut.value = 'all';
            filterType.value = 'all';
            applyFilters();
        });
    }
    
    if (showAllBtn) {
        showAllBtn.addEventListener('click', function() {
            const rows = document.querySelectorAll('.signalement-row');
            rows.forEach(row => row.style.display = '');
        });
    }
    
    // ========== SELECTION MULTIPLE ==========
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const signalementCheckboxes = document.querySelectorAll('.signalement-checkbox');
    const selectedCountDiv = document.getElementById('selectedCount');
    const selectedCountNumber = document.getElementById('selectedCountNumber');
    const groupActionsBtn = document.getElementById('groupActionsBtn');
    
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.signalement-checkbox:checked');
        const count = selected.length;
        
        if (count > 0) {
            selectedCountDiv.classList.remove('d-none');
            selectedCountNumber.textContent = count;
            groupActionsBtn.disabled = false;
            groupActionsBtn.classList.remove('btn-outline-primary');
            groupActionsBtn.classList.add('btn-primary');
        } else {
            selectedCountDiv.classList.add('d-none');
            groupActionsBtn.disabled = true;
            groupActionsBtn.classList.remove('btn-primary');
            groupActionsBtn.classList.add('btn-outline-primary');
        }
        
        // Mettre à jour la checkbox "Tout sélectionner"
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = count === signalementCheckboxes.length;
        }
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            signalementCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateSelectedCount();
        });
    }
    
    signalementCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    // ========== CHANGEMENT DE STATUT SIMPLE ==========
    document.querySelectorAll('.change-statut').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const signalementId = this.dataset.id;
            const newStatut = this.dataset.statut;
            
            const messages = {
                'en_cours': 'Commencer le traitement de ce signalement ?',
                'resolu': 'Marquer ce signalement comme résolu ?',
                'annule': 'Annuler ce signalement ?'
            };
            
            if (confirm(messages[newStatut])) {
                // Formulaire simple sans AJAX
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/agent/signalements/${signalementId}/statut`;
                form.style.display = 'none';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                
                const statutInput = document.createElement('input');
                statutInput.type = 'hidden';
                statutInput.name = 'statut';
                statutInput.value = newStatut;
                
                form.appendChild(csrf);
                form.appendChild(method);
                form.appendChild(statutInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    
    // ========== ACTIONS RAPIDES ==========
    document.querySelectorAll('.quick-action').forEach(btn => {
        btn.addEventListener('click', function() {
            const signalementId = this.dataset.id;
            const action = this.dataset.action;
            
            let newStatut, message;
            
            if (action === 'start') {
                newStatut = 'en_cours';
                message = 'Commencer le traitement de ce signalement ?';
            } else if (action === 'resolve') {
                newStatut = 'resolu';
                message = 'Marquer ce signalement comme résolu ?';
            }
            
            if (confirm(message)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/agent/signalements/${signalementId}/statut`;
                form.style.display = 'none';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                
                const statutInput = document.createElement('input');
                statutInput.type = 'hidden';
                statutInput.name = 'statut';
                statutInput.value = newStatut;
                
                form.appendChild(csrf);
                form.appendChild(method);
                form.appendChild(statutInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    
    // ========== BOUTONS "DÉMARRER" ==========
    document.querySelectorAll('.start-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const signalementId = this.dataset.id;
            const description = this.dataset.description;
            
            if (confirm(`Démarrer le traitement de: "${description}" ?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/agent/signalements/${signalementId}/statut`;
                form.style.display = 'none';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                
                const statutInput = document.createElement('input');
                statutInput.type = 'hidden';
                statutInput.name = 'statut';
                statutInput.value = 'en_cours';
                
                form.appendChild(csrf);
                form.appendChild(method);
                form.appendChild(statutInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
    
    // ========== ACTIONS GROUPÉES ==========
    window.setSelectedStatus = function(newStatut) {
        const selected = document.querySelectorAll('.signalement-checkbox:checked');
        if (selected.length === 0) {
            alert('Veuillez sélectionner au moins un signalement');
            return;
        }
        
        const actionNames = {
            'en_cours': 'mettre en cours',
            'resolu': 'marquer comme résolu',
            'annule': 'annuler'
        };
        
        if (confirm(`Voulez-vous ${actionNames[newStatut]} ${selected.length} signalement(s) ?`)) {
            // Créer un formulaire pour chaque signalement sélectionné
            selected.forEach(checkbox => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/agent/signalements/${checkbox.value}/statut`;
                form.style.display = 'none';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PATCH';
                
                const statutInput = document.createElement('input');
                statutInput.type = 'hidden';
                statutInput.name = 'statut';
                statutInput.value = newStatut;
                
                form.appendChild(csrf);
                form.appendChild(method);
                form.appendChild(statutInput);
                document.body.appendChild(form);
            });
            
            // Soumettre tous les formulaires
            setTimeout(() => {
                document.querySelectorAll('form[action*="/statut"]').forEach(form => form.submit());
            }, 100);
        }
    };
    
    // ========== TOUT DÉMARRER ==========
    window.startAllPending = function() {
        const pendingRows = document.querySelectorAll('tr[data-statut="en_attente"]');
        if (pendingRows.length === 0) {
            alert('Aucun signalement en attente');
            return;
        }
        
        if (confirm(`Démarrer le traitement de ${pendingRows.length} signalement(s) en attente ?`)) {
            pendingRows.forEach(row => {
                const signalementId = row.dataset.id;
                if (signalementId) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/agent/signalements/${signalementId}/statut`;
                    form.style.display = 'none';
                    
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                    
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'PATCH';
                    
                    const statutInput = document.createElement('input');
                    statutInput.type = 'hidden';
                    statutInput.name = 'statut';
                    statutInput.value = 'en_cours';
                    
                    form.appendChild(csrf);
                    form.appendChild(method);
                    form.appendChild(statutInput);
                    document.body.appendChild(form);
                }
            });
            
            setTimeout(() => {
                document.querySelectorAll('form[action*="/statut"]').forEach(form => form.submit());
            }, 100);
        }
    };
    
    // ========== TOUT RÉSOUDRE ==========
    window.resolveSelected = function() {
        const selected = document.querySelectorAll('.signalement-checkbox:checked');
        if (selected.length === 0) {
            const allSignalements = document.querySelectorAll('.signalement-checkbox');
            if (allSignalements.length === 0) {
                alert('Aucun signalement disponible');
                return;
            }
            
            if (confirm(`Marquer TOUS les signalements (${allSignalements.length}) comme résolus ?`)) {
                allSignalements.forEach(checkbox => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/agent/signalements/${checkbox.value}/statut`;
                    form.style.display = 'none';
                    
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                    
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'PATCH';
                    
                    const statutInput = document.createElement('input');
                    statutInput.type = 'hidden';
                    statutInput.name = 'statut';
                    statutInput.value = 'resolu';
                    
                    form.appendChild(csrf);
                    form.appendChild(method);
                    form.appendChild(statutInput);
                    document.body.appendChild(form);
                });
                
                setTimeout(() => {
                    document.querySelectorAll('form[action*="/statut"]').forEach(form => form.submit());
                }, 100);
            }
        } else {
            if (confirm(`Marquer ${selected.length} signalement(s) comme résolu ?`)) {
                selected.forEach(checkbox => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/agent/signalements/${checkbox.value}/statut`;
                    form.style.display = 'none';
                    
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                    
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'PATCH';
                    
                    const statutInput = document.createElement('input');
                    statutInput.type = 'hidden';
                    statutInput.name = 'statut';
                    statutInput.value = 'resolu';
                    
                    form.appendChild(csrf);
                    form.appendChild(method);
                    form.appendChild(statutInput);
                    document.body.appendChild(form);
                });
                
                setTimeout(() => {
                    document.querySelectorAll('form[action*="/statut"]').forEach(form => form.submit());
                }, 100);
            }
        }
    };
    
    // ========== VOIR PLUS DE DESCRIPTION ==========
    document.querySelectorAll('.see-more').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const fullText = this.dataset.full;
            alert('Description complète :\n\n' + fullText);
        });
    });
    
    // ========== MODAL POUR COMMENTAIRE ==========
    document.querySelectorAll('.add-comment').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const signalementId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('statutModal'));
            
            // Mettre à jour l'action du formulaire
            const form = document.getElementById('statutForm');
            form.action = `/agent/signalements/${signalementId}/statut`;
            
            modal.show();
        });
    });
    
    // Initialiser les compteurs
    updateSelectedCount();
});
</script>
@endsection