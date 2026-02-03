@extends('layouts.admin')

@section('content')

{{-- ================= SECTION VUE GLOBALE ================= --}}
<div class="dashboard-section" id="section-global">

    <!-- PREMIUM STATS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="premium-stat-card bg-gradient-primary text-white shadow">
                <div>
                    <h6 class="text-uppercase fw-semibold small opacity-75">Total Signalements</h6>
                    <h2 class="fw-bold">{{ $stats['total'] }}</h2>
                    <p class="small mb-0 opacity-90">{{ $signalements->where('created_at', '>=', now()->subDays(7))->count() }} cette semaine</p>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="premium-stat-card bg-gradient-info text-white shadow">
                <div>
                    <h6 class="text-uppercase fw-semibold small opacity-75">Types différents</h6>
                    <h2 class="fw-bold">{{ $signalements->pluck('type')->unique()->count() }}</h2>
                    <p class="small mb-0 opacity-90">Catégories actives</p>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="premium-stat-card bg-gradient-warning text-dark shadow">
                <div>
                    <h6 class="text-uppercase fw-semibold small opacity-75">En attente</h6>
                    <h2 class="fw-bold">{{ $stats['en_attente'] }}</h2>
                    <p class="small mb-0 opacity-90">{{ round(($stats['en_attente'] / max($stats['total'], 1)) * 100) }}% des cas</p>
                </div>
                <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTRES RAPIDES -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <select id="filterType" class="form-select premium-select rounded-3 shadow-sm">
                <option value="all">Tous les types</option>
                @foreach($signalements->pluck('type')->unique()->sort() as $type)
                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <select id="filterStatut" class="form-select premium-select rounded-3 shadow-sm">
                <option value="all">Tous les statuts</option>
                @foreach(['en_attente','en_cours','resolu','annule'] as $statut)
                    <option value="{{ $statut }}">{{ ucfirst(str_replace('_',' ',$statut)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <select id="filterDate" class="form-select premium-select rounded-3 shadow-sm">
                <option value="all">Toute période</option>
                <option value="today">Aujourd'hui</option>
                <option value="week">Cette semaine</option>
                <option value="month">Ce mois</option>
            </select>
        </div>
    </div>

    <!-- GRAPHIQUES PRINCIPAUX -->
    <div class="row g-4 mb-4">
        <!-- GRAPHIQUE TYPE (GRAND) -->
        <div class="col-lg-8 col-md-12">
            <div class="premium-card shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-secondary mb-0">📊 Répartition par type de signalement</h5>
                    <span class="badge bg-primary">{{ $signalements->count() }} total</span>
                </div>
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="chartType"></canvas>
                </div>
            </div>
        </div>
        
        <!-- GRAPHIQUE STATUT (GRAND) -->
        <div class="col-lg-4 col-md-12">
            <div class="premium-card shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-secondary mb-0">📈 État des signalements</h5>
                    <span class="badge bg-info">{{ $signalements->pluck('statut')->unique()->count() }} statuts</span>
                </div>
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="chartStatut"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAPHIQUES OPÉRATIONNELS -->
    <div class="row g-4 mb-5">
        <!-- ASSIGNATION -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="premium-card p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-secondary mb-0">🎯 Assignation</h6>
                    <div class="text-end">
                        <h4 class="fw-bold text-primary mb-0">{{ $signalements->whereNotNull('agent_id')->count() }}/{{ $signalements->count() }}</h4>
                        <small class="text-muted">Assignés/Total</small>
                    </div>
                </div>
                <div class="chart-container-small" style="position: relative; height: 180px;">
                    <canvas id="chartAssignation"></canvas>
                </div>
            </div>
        </div>

        <!-- CHARGE PAR AGENT -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="premium-card p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-secondary mb-0">👮 Charge par agent</h6>
                    <div class="text-end">
                        <h4 class="fw-bold text-info mb-0">{{ $agents->count() }}</h4>
                        <small class="text-muted">Agents actifs</small>
                    </div>
                </div>
                <div class="chart-container-small" style="position: relative; height: 180px;">
                    <canvas id="chartAgents"></canvas>
                </div>
            </div>
        </div>

        <!-- ÉVOLUTION TEMPORELLE -->
        <div class="col-xl-6 col-lg-12">
            <div class="premium-card p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-secondary mb-0">⏱️ Évolution sur 30 jours</h6>
                    <div class="text-end">
                        <h4 class="fw-bold text-warning mb-0">{{ $signalements->where('created_at', '>=', now()->subDays(30))->count() }}</h4>
                        <small class="text-muted">30 derniers jours</small>
                    </div>
                </div>
                <div class="chart-container-medium" style="position: relative; height: 180px;">
                    <canvas id="chartFollow"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- MAP -->
    <div class="card shadow-sm mb-5 rounded-4 premium-card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-secondary mb-0">🗺️ Carte des signalements</h5>
            <div class="d-flex gap-2">
                <button id="zoomIn" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button id="zoomOut" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button id="resetView" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        <div id="map" style="height: 500px; width: 100%; border-radius:14px;"></div>
        <div class="mt-3 text-center text-muted small">
            <i class="fas fa-info-circle me-1"></i>
            Cliquez sur un marqueur pour voir les détails. Les clusters indiquent plusieurs signalements au même endroit.
        </div>
    </div>

</div>

{{-- ================= SECTION OPÉRATIONNELLE ================= --}}
<div class="dashboard-section d-none" id="section-operation">

    <div class="row mb-4">
        <div class="col-12">
            <!-- STATISTIQUES DES AGENTS -->
            <div class="card shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <div class="d-flex align-items-center p-3 bg-primary bg-opacity-10 rounded-3">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-users fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $agents->count() }}</h4>
                                    <small class="text-muted">Agents actifs</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded-3">
                                <div class="bg-success text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-check-circle fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $signalements->whereNotNull('agent_id')->count() }}</h4>
                                    <small class="text-muted">Signalements assignés</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="d-flex align-items-center p-3 bg-warning bg-opacity-10 rounded-3">
                                <div class="bg-warning text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-clock fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $signalements->whereNull('agent_id')->count() }}</h4>
                                    <small class="text-muted">En attente d'assignation</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="d-flex align-items-center p-3 bg-info bg-opacity-10 rounded-3">
                                <div class="bg-info text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-chart-line fa-lg"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ round($signalements->whereNotNull('agent_id')->count() / max($signalements->count(), 1) * 100) }}%</h4>
                                    <small class="text-muted">Taux d'assignation</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLEAU DES AGENTS -->
<div class="card shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <h5 class="fw-bold text-secondary mb-3">👥 Liste des agents</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Agent</th>
                        <th>Email</th>
                        <th>Signalements</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($agents as $agent)
                    @php
                        $agentSignalements = $signalements->where('agent_id', $agent->id);
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-3">
                                    {{ substr($agent->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $agent->name }}</div>
                                    <small class="text-muted">ID: {{ $agent->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <small>{{ $agent->email }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-3">
                                <div class="text-center">
                                    <div class="fw-bold text-primary">{{ $agentSignalements->count() }}</div>
                                    <small class="text-muted">Total</small>
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold text-warning">{{ $agentSignalements->where('statut', 'en_cours')->count() }}</div>
                                    <small class="text-muted">En cours</small>
                                </div>
                                <div class="text-center">
                                    <div class="fw-bold text-success">{{ $agentSignalements->where('statut', 'resolu')->count() }}</div>
                                    <small class="text-muted">Résolus</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @switch($agent->status)
                                @case('actif')
                                    <span class="badge bg-success">Actif</span>
                                    @break
                                @case('en_attente')
                                    <span class="badge bg-warning">En attente</span>
                                    @break
                                @case('rejeté')
                                    <span class="badge bg-danger">Refusé</span>
                                    @break
                                @case('inactif')
                                    <span class="badge bg-secondary">Inactif</span>
                                    @break
                                @default
                                    <span class="badge bg-light text-dark">{{ $agent->status }}</span>
                            @endswitch
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                @if($agent->status == 'en_attente')
                                    <form method="POST" action="{{ route('admin.agents.valider', $agent->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" title="Valider cet agent">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.agents.refuser', $agent->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" title="Refuser cet agent">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($agent->status == 'actif')
                                    <form method="POST" action="{{ route('admin.agents.desactiver', $agent->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm" title="Désactiver cet agent">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($agent->status == 'rejeté' || $agent->status == 'inactif')
                                    <form method="POST" action="{{ route('admin.agents.valider', $agent->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" title="Réactiver cet agent">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="#" class="btn btn-info btn-sm" title="Voir détails" data-bs-toggle="modal" data-bs-target="#agentModal{{ $agent->id }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modales pour les détails des agents (optionnel) -->
@foreach($agents as $agent)
<div class="modal fade" id="agentModal{{ $agent->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails de l'agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="avatar-circle-lg bg-primary text-white mx-auto mb-2">
                        {{ substr($agent->name, 0, 1) }}
                    </div>
                    <h5>{{ $agent->name }}</h5>
                    <p class="text-muted">{{ $agent->email }}</p>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <p><strong>ID:</strong> {{ $agent->id }}</p>
                        <p><strong>Rôle:</strong> {{ $agent->role }}</p>
                    </div>
                    <div class="col-6">
                        <p><strong>Statut:</strong> 
                            @switch($agent->status)
                                @case('actif') 
                                    <span class="badge bg-success">Actif</span> 
                                    @break
                                @case('en_attente') 
                                    <span class="badge bg-warning">En attente</span> 
                                    @break
                                @case('refuse') {{-- CHANGÉ : 'rejeté' → 'refuse' --}}
                                    <span class="badge bg-danger">Refusé</span> 
                                    @break
                                @case('inact') {{-- CHANGÉ : 'inactif' → 'inact' --}}
                                    <span class="badge bg-secondary">Inactif</span> 
                                    @break
                                @default
                                    <span class="badge bg-light text-dark">{{ $agent->status }}</span>
                            @endswitch
                        </p>
                        <p><strong>Inscrit le:</strong> {{ $agent->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                <!-- Informations supplémentaires -->
                <div class="mt-3 pt-3 border-top">
                    <h6 class="fw-bold mb-2">📊 Performance</h6>
                    @php
                        $agentSignalements = $signalements->where('agent_id', $agent->id);
                        $total = $agentSignalements->count();
                        $enCours = $agentSignalements->where('statut', 'en_cours')->count();
                        $resolus = $agentSignalements->where('statut', 'resolu')->count();
                    @endphp
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold text-primary">{{ $total }}</div>
                            <small class="text-muted">Total</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-warning">{{ $enCours }}</div>
                            <small class="text-muted">En cours</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-success">{{ $resolus }}</div>
                            <small class="text-muted">Résolus</small>
                        </div>
                    </div>
                    
                    @if($total > 0)
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-success" 
                             style="width: {{ ($resolus / $total) * 100 }}%"
                             title="{{ round(($resolus / $total) * 100) }}% résolus">
                        </div>
                        <div class="progress-bar bg-warning" 
                             style="width: {{ ($enCours / $total) * 100 }}%"
                             title="{{ round(($enCours / $total) * 100) }}% en cours">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                
                <!-- Boutons d'action dans la modale -->
                @if($agent->status == 'en_attente')
                    <form method="POST" action="{{ route('admin.agents.valider', $agent->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('Valider cet agent ?')">
                            <i class="fas fa-check me-1"></i> Valider
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.agents.refuser', $agent->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Refuser cet agent ?')">
                            <i class="fas fa-times me-1"></i> Refuser
                        </button>
                    </form>
                @endif
                
                @if($agent->status == 'actif')
                    <form method="POST" action="{{ route('admin.agents.desactiver', $agent->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Désactiver cet agent ?')">
                            <i class="fas fa-user-slash me-1"></i> Désactiver
                        </button>
                    </form>
                @endif
                
                @if($agent->status == 'refuse' || $agent->status == 'inact')
                    <form method="POST" action="{{ route('admin.agents.valider', $agent->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Réactiver cet agent ?')">
                            <i class="fas fa-redo me-1"></i> Réactiver
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.avatar-circle-lg {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 2rem;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Style pour la barre de progression */
.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
}
</style>

            <!-- ASSIGNATION RAPIDE -->
            <div class="card shadow-sm rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-secondary mb-1">⚡ Assignation rapide</h5>
                            <p class="text-muted mb-0">Assignez les signalements aux agents disponibles</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm" id="showUnassigned">
                                <i class="fas fa-filter me-1"></i> Non assignés
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" id="showAll">
                                <i class="fas fa-list me-1"></i> Tous
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="assignationTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 20%">Signalement</th>
                                    <th style="width: 15%">Agent actuel</th>
                                    <th style="width: 35%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($signalements as $signalement)
                                <tr class="{{ $signalement->agent_id ? '' : 'table-warning' }}" data-assigned="{{ $signalement->agent_id ? 'true' : 'false' }}">
                                    
                                    <td>
                                        <div class="d-flex align-items-start">
                                            <div class="icon-circle bg-light me-2">
                                                @switch($signalement->type)
                                                    @case('dechets')
                                                        <i class="fas fa-trash text-danger"></i>
                                                        @break
                                                    @case('nids')
                                                        <i class="fas fa-road text-warning"></i>
                                                        @break
                                                    @case('eclairage')
                                                        <i class="fas fa-lightbulb text-info"></i>
                                                        @break
                                                    @default
                                                        <i class="fas fa-exclamation text-primary"></i>
                                                @endswitch
                                            </div>
                                            <div>
                                                <strong class="d-block">{{ ucfirst($signalement->type) }}</strong>
                                                <small class="text-muted d-block">{{ Str::limit($signalement->description, 30) }}</small>
                                                @if($signalement->nom)
                                                    <small><i class="fas fa-user me-1"></i>{{ $signalement->nom }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        @if($signalement->agent)
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary text-white me-2" style="width: 30px; height: 30px; font-size: 0.9rem;">
                                                    {{ substr($signalement->agent->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <small class="fw-semibold d-block">{{ $signalement->agent->name }}</small>
                                                    <small class="text-success">
                                                        <i class="fas fa-check-circle"></i> Assigné
                                                    </small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-circle me-1"></i> Non assigné
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" 
                                              action="{{ route('admin.signalements.assign', $signalement) }}"
                                              class="d-flex gap-2 align-items-center">
                                            @csrf
                                            
                                            <div class="flex-grow-1">
                                                <select name="agent_id" 
                                                        class="form-select form-select-sm"
                                                        required 
                                                        style="min-width: 180px;">
                                                    <option value="">Sélectionner un agent</option>
                                                    @foreach($agents as $agent)
                                                        @php
                                                            $agentSignalementsCount = $signalements->where('agent_id', $agent->id)->count();
                                                        @endphp
                                                        <option value="{{ $agent->id }}"
                                                            @selected($signalement->agent_id == $agent->id)>
                                                            {{ $agent->name }} 
                                                            ({{ $agentSignalementsCount }} cas)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <div class="d-flex gap-1">
                                                <button type="submit" 
                                                        class="btn btn-primary btn-sm"
                                                        title="Assigner cet agent">
                                                    <i class="fas fa-user-check"></i>
                                                </button>
                                                
                                                <a href="{{ route('signalements.show', $signalement) }}"
                                                   class="btn btn-outline-secondary btn-sm"
                                                   title="Voir les détails"
                                                   target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-outline-info btn-sm"
                                                        title="Informations rapides"
                                                        data-bs-toggle="popover"
                                                        data-bs-html="true"
                                                        data-bs-content="
                                                            <div class='text-start'>
                                                                <strong>Type:</strong> {{ ucfirst($signalement->type) }}<br>
                                                                <strong>Statut:</strong> {{ ucfirst(str_replace('_', ' ', $signalement->statut)) }}<br>
                                                                <strong>Date:</strong> {{ $signalement->created_at->format('d/m/Y H:i') }}<br>
                                                                @if($signalement->nom)
                                                                    <strong>Nom:</strong> {{ $signalement->nom }}<br>
                                                                @endif
                                                                @if($signalement->email)
                                                                    <strong>Email:</strong> {{ $signalement->email }}<br>
                                                                @endif
                                                                @if($signalement->ville)
                                                                    <strong>Localisation:</strong> {{ $signalement->ville }}
                                                                @endif
                                                            </div>
                                                        ">
                                                    <i class="fas fa-info"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3 text-center text-muted small">
                        <i class="fas fa-lightbulb me-1"></i>
                        Les lignes en jaune sont des signalements non assignés nécessitant une attention immédiate.
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<!-- LEAFLET -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css"/>

<style>
/* ======== PREMIUM DESIGN ======== */
.premium-stat-card {
    border-radius: 22px;
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: .3s;
    min-height: 140px;
}

.premium-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    flex-shrink: 0;
}

.bg-gradient-primary { 
    background: linear-gradient(135deg, #0d6efd, #4dabff); 
}
.bg-gradient-info { 
    background: linear-gradient(135deg, #17a2b8, #5cd6ff); 
}
.bg-gradient-warning { 
    background: linear-gradient(135deg, #ffc107, #ffda6b); 
}

.premium-select {
    padding: 12px 16px;
    font-weight: 500;
    border-radius: 12px;
    border: 2px solid #e9ecef;
    transition: .3s;
    background: white;
}

.premium-select:hover,
.premium-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 4px rgba(13,110,253,0.15);
    transform: translateY(-2px);
}

.premium-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid rgba(0,0,0,0.05);
}

.table-hover tbody tr:hover {
    background: linear-gradient(90deg, rgba(13,110,253,0.05), rgba(13,110,253,0.02));
    transform: scale(1.002);
    transition: .2s;
}

.table-warning {
    --bs-table-bg: rgba(255,193,7,0.1);
    --bs-table-border-color: rgba(255,193,7,0.2);
}

.avatar-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.leaflet-popup-content {
    max-width: 300px !important;
}

.cluster-icon {
    background: linear-gradient(135deg, #0d6efd, #4dabff);
    color: white;
    border-radius: 50%;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Styles spécifiques pour les graphiques */
.chart-container {
    position: relative;
    height: 300px;
}

.chart-container-medium {
    position: relative;
    height: 180px;
}

.chart-container-small {
    position: relative;
    height: 180px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .chart-container {
        height: 250px;
    }
    
    .chart-container-medium,
    .chart-container-small {
        height: 150px;
    }
}

/* Styles pour la section opérationnelle */
#section-operation .card {
    margin-bottom: 1.5rem !important;
}

#section-operation .table-responsive {
    max-height: auto;
    overflow-y: auto;
}

#section-operation .avatar-circle {
    width: 32px;
    height: 32px;
    font-size: 0.9rem;
}

#section-operation .icon-circle {
    width: 36px;
    height: 36px;
    font-size: 1rem;
}

/* Popover custom */
.popover {
    max-width: 300px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.popover-body {
    padding: 1rem;
    font-size: 0.9rem;
}
</style>
@endpush

@push('scripts')
<!-- LEAFLET -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Préparer les données côté PHP et les passer en JSON
@php
$signalementsData = $signalements->map(function($s) {
    return [
        'id' => $s->id,
        'type' => $s->type,
        'statut' => $s->statut,
        'description' => $s->description,
        'nom' => $s->nom,
        'email' => $s->email,
        'latitude' => $s->latitude,
        'longitude' => $s->longitude,
        'image' => $s->image,
        'agent' => $s->agent ? ['name' => $s->agent->name] : null,
        'agent_id' => $s->agent_id,
        'created_at' => $s->created_at->toISOString()
    ];
})->values();
@endphp

document.addEventListener('DOMContentLoaded', function() {
    // Données
    var allSignalements = @json($signalementsData);

    /* ======================== MAP ======================== */
    var map = L.map('map').setView([14.6928, -17.4467], 12);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Contrôles de zoom
    document.getElementById('zoomIn').addEventListener('click', () => map.zoomIn());
    document.getElementById('zoomOut').addEventListener('click', () => map.zoomOut());
    document.getElementById('resetView').addEventListener('click', () => {
        map.setView([14.6928, -17.4467], 12);
    });

    var markers = L.markerClusterGroup({
        iconCreateFunction: function(cluster) {
            var count = cluster.getChildCount();
            var size = count < 10 ? 40 : count < 50 ? 48 : 56;
            return L.divIcon({
                html: `<div class="cluster-icon" style="width:${size}px; height:${size}px; font-size:${size/2.5}px">
                         ${count}
                       </div>`,
                className: 'custom-cluster',
                iconSize: [size, size]
            });
        }
    });

    function popupContent(s) {
        const colors = {
            en_attente: 'warning',
            en_cours: 'primary',
            resolu: 'success',
            annule: 'danger'
        };
        
        const statusText = s.statut.replace('_', ' ');
        const date = new Date(s.created_at).toLocaleDateString('fr-FR');

        return `
            <div style="max-width:280px;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">${s.type}</h6>
                    <span class="badge bg-${colors[s.statut]}">${statusText}</span>
                </div>
                
                <p class="small mb-2">${s.description ? s.description.substring(0, 100) + '...' : 'Pas de description'}</p>
                
                ${s.image ? `
                <div class="mb-2">
                    <img src="/storage/${s.image}" 
                         style="width:100%; height:150px; object-fit:cover; border-radius:8px;">
                </div>` : ''}
                
                <div class="small text-muted mb-2">
                    <div><strong>👤 Nom:</strong> ${s.nom || 'Non fourni'}</div>
                    <div><strong>📧 Email:</strong> ${s.email || 'Non fourni'}</div>
                    <div><strong>📅 Date:</strong> ${date}</div>
                </div>
                
                <div class="text-center">
                    <a href="/signalements/${s.id}" 
                       class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-eye me-1"></i> Voir détails
                    </a>
                </div>
            </div>
        `;
    }

    function refreshMarkers(list) {
        markers.clearLayers();
        list.forEach(s => {
            if (s.latitude && s.longitude) {
                var marker = L.marker([s.latitude, s.longitude])
                    .bindPopup(popupContent(s));
                
                // Couleur du marqueur selon le statut
                var iconColor = s.statut === 'en_attente' ? 'orange' :
                               s.statut === 'en_cours' ? 'blue' :
                               s.statut === 'resolu' ? 'green' : 'red';
                
                marker.setIcon(L.divIcon({
                    html: `<div style="background-color:${iconColor}; width:20px; height:20px; border-radius:50%; border:3px solid white; box-shadow:0 2px 5px rgba(0,0,0,0.3);"></div>`,
                    className: 'custom-marker',
                    iconSize: [26, 26]
                }));
                
                markers.addLayer(marker);
            }
        });
        map.removeLayer(markers);
        map.addLayer(markers);
    }

    refreshMarkers(allSignalements);

    /* ======================== FILTRES ======================== */
    document.getElementById('filterType').addEventListener('change', filterData);
    document.getElementById('filterStatut').addEventListener('change', filterData);
    document.getElementById('filterDate').addEventListener('change', filterData);

    function filterData() {
        var type = document.getElementById('filterType').value;
        var statut = document.getElementById('filterStatut').value;
        var date = document.getElementById('filterDate').value;
        
        var filtered = allSignalements.filter(s => {
            // Filtre type
            if (type !== 'all' && s.type !== type) return false;
            
            // Filtre statut
            if (statut !== 'all' && s.statut !== statut) return false;
            
            // Filtre date
            if (date !== 'all') {
                var signalementDate = new Date(s.created_at);
                var now = new Date();
                
                if (date === 'today') {
                    return signalementDate.toDateString() === now.toDateString();
                } else if (date === 'week') {
                    var weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                    return signalementDate >= weekAgo;
                } else if (date === 'month') {
                    var monthAgo = new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000);
                    return signalementDate >= monthAgo;
                }
            }
            
            return true;
        });
        
        refreshMarkers(filtered);
        updateCharts(filtered);
    }

    /* ======================== GRAPHIQUES ======================== */
    function updateCharts(data) {
        // Données pour les graphiques
        var types = {}, statuts = {};
        var assigned = 0, unassigned = 0;
        var agentLoad = {};
        var dailyStats = {};
        
        // Calculer les données pour les 30 derniers jours
        var last30Days = [];
        for (var i = 29; i >= 0; i--) {
            var date = new Date();
            date.setDate(date.getDate() - i);
            var dateKey = date.toLocaleDateString('fr-FR');
            last30Days.push(dateKey);
            dailyStats[dateKey] = 0; // Initialiser à 0
        }
        
        data.forEach(s => {
            // Types
            types[s.type] = (types[s.type] || 0) + 1;
            
            // Statuts
            statuts[s.statut] = (statuts[s.statut] || 0) + 1;
            
            // Assignation
            s.agent_id ? assigned++ : unassigned++;
            
            // Charge agent
            if (s.agent && s.agent.name) {
                agentLoad[s.agent.name] = (agentLoad[s.agent.name] || 0) + 1;
            }
            
            // Stats journalières (pour les 30 derniers jours)
            var dateObj = new Date(s.created_at);
            var dateKey = dateObj.toLocaleDateString('fr-FR');
            if (dailyStats.hasOwnProperty(dateKey)) {
                dailyStats[dateKey] += 1;
            }
        });

        // Mise à jour du graphique des types
        if (typeChart) {
            typeChart.data.labels = Object.keys(types);
            typeChart.data.datasets[0].data = Object.values(types);
            typeChart.update();
        }

        // Mise à jour du graphique des statuts
        if (statutChart) {
            statutChart.data.labels = Object.keys(statuts).map(s => s.replace('_', ' '));
            statutChart.data.datasets[0].data = Object.values(statuts);
            statutChart.update();
        }

        // Mise à jour du graphique d'assignation
        if (assignationChart) {
            assignationChart.data.datasets[0].data = [assigned, unassigned];
            assignationChart.update();
        }

        // Mise à jour du graphique des agents
        if (agentsChart) {
            var agentsSorted = Object.entries(agentLoad)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 5); // Limiter à 5 agents pour une meilleure lisibilité
            
            agentsChart.data.labels = agentsSorted.map(a => a[0]);
            agentsChart.data.datasets[0].data = agentsSorted.map(a => a[1]);
            agentsChart.update();
        }

        // Mise à jour du graphique temporel
        if (followChart) {
            var datesData = last30Days.map(date => dailyStats[date] || 0);
            
            followChart.data.labels = last30Days.map(date => {
                var d = new Date(date.split('/').reverse().join('-'));
                return d.getDate() + '/' + (d.getMonth() + 1);
            });
            followChart.data.datasets[0].data = datesData;
            followChart.update();
        }
    }

    // Initialisation des graphiques
    var typeChart, statutChart, assignationChart, agentsChart, followChart;
    
    // Graphique des types (Pie - Grand)
    var typeCtx = document.getElementById('chartType');
    if (typeCtx) {
        typeChart = new Chart(typeCtx, {
            type: 'pie',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: [
                        "#0d6efd", "#4dabff", "#0dcaf0", "#6f42c1", 
                        "#20c997", "#fd7e14", "#e83e8c", "#6c757d",
                        "#198754", "#dc3545", "#ffc107", "#6610f2"
                    ],
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        position: 'right',
                        labels: { 
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Graphique des statuts (Doughnut)
    var statutCtx = document.getElementById('chartStatut');
    if (statutCtx) {
        statutChart = new Chart(statutCtx, {
            type: 'doughnut',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: ["#ffc107", "#0d6efd", "#198754", "#dc3545"],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%', 
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: { 
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Graphique d'assignation (Doughnut - Petit)
    var assignationCtx = document.getElementById('chartAssignation');
    if (assignationCtx) {
        assignationChart = new Chart(assignationCtx, {
            type: 'doughnut',
            data: {
                labels: ['Assignés', 'Non assignés'],
                datasets: [{
                    data: [0, 0],
                    backgroundColor: ['#198754', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = Math.round((value / total) * 100);
                                return label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Graphique des agents (Bar - Petit)
    var agentsCtx = document.getElementById('chartAgents');
    if (agentsCtx) {
        agentsChart = new Chart(agentsCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: '#0d6efd',
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Signalements: ' + context.raw;
                            }
                        }
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: { 
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            display: true,
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45
                        }
                    }
                }
            }
        });
    }

    // Graphique temporel (Line - Moyen)
    var followCtx = document.getElementById('chartFollow');
    if (followCtx) {
        followChart = new Chart(followCtx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    borderColor: '#0dcaf0',
                    backgroundColor: 'rgba(13, 202, 240, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#0dcaf0',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return 'Signalements: ' + context.raw;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { 
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            display: true,
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 0
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                }
            }
        });
    }

    // Initialisation avec toutes les données
    updateCharts(allSignalements);

    /* ======================== FONCTIONNALITÉS OPÉRATIONNELLES ======================== */
    
    // Initialiser les popovers Bootstrap
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl, {
            trigger: 'hover',
            placement: 'auto'
        });
    });

    // Filtres pour la table d'assignation
    document.getElementById('showUnassigned').addEventListener('click', function() {
        var rows = document.querySelectorAll('#assignationTable tbody tr');
        rows.forEach(function(row) {
            var isAssigned = row.getAttribute('data-assigned') === 'true';
            row.style.display = isAssigned ? 'none' : '';
        });
        this.classList.add('active');
        document.getElementById('showAll').classList.remove('active');
    });

    document.getElementById('showAll').addEventListener('click', function() {
        var rows = document.querySelectorAll('#assignationTable tbody tr');
        rows.forEach(function(row) {
            row.style.display = '';
        });
        this.classList.add('active');
        document.getElementById('showUnassigned').classList.remove('active');
    });

    /* ======================== NAVIGATION ENTRE SECTIONS ======================== */
    const buttons = document.querySelectorAll('[data-section]');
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
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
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

    buttons.forEach(btn => {
        btn.addEventListener('click', () => showSection(btn.dataset.section));
    });

    // Initialisation
    showSection('global');
});
</script>
@endpush