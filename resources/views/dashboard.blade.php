@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">👋 Bienvenue sur votre Dashboard</h2>
            <p class="text-muted mb-0">Connecté en tant que <strong>{{ auth()->user()->name }}</strong></p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger px-4 rounded-pill shadow-sm fw-semibold">
                <i class="fas fa-power-off me-2"></i> Se déconnecter
            </button>
        </form>
    </div>

    <!-- PREMIUM STATS -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="premium-stat-card bg-gradient-primary text-white shadow">
                <div>
                    <h6 class="text-uppercase fw-semibold small opacity-75">Total Signalements</h6>
                    <h2 class="fw-bold">{{ $signalements->count() }}</h2>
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
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="premium-stat-card bg-gradient-warning text-dark shadow">
                <div>
                    <h6 class="text-uppercase fw-semibold small opacity-75">Statuts</h6>
                    <h2 class="fw-bold">{{ $signalements->groupBy('statut')->count() }}</h2>
                </div>
                <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAPHIQUES -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="premium-card shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-secondary mb-3">📊 Répartition par type</h5>
                <canvas id="chartType"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="premium-card shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-secondary mb-3">📈 Répartition par statut</h5>
                <canvas id="chartStatut"></canvas>
            </div>
        </div>
    </div>

    <!-- FILTRES -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <select id="filterType" class="form-select premium-select rounded-3 shadow-sm">
                <option value="all">Tous les types</option>
                @foreach($signalements->pluck('type')->unique() as $type)
                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <select id="filterStatut" class="form-select premium-select rounded-3 shadow-sm">
                <option value="all">Tous les statuts</option>
                @foreach(['en_attente','en_cours','resolu','annule'] as $statut)
                    <option value="{{ $statut }}">{{ ucfirst(str_replace('_',' ',$statut)) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- MAP -->
    <div class="card shadow-sm mb-5 rounded-4 premium-card p-3">
        <h5 class="fw-bold text-secondary mb-3">🗺️ Carte des signalements</h5>
        <div id="map" style="height: 650px; width: 100%; border-radius:14px;"></div>
    </div>

</div>
@endsection

@push('scripts')
<!-- LEAFLET -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* ======== PREMIUM DESIGN ======== */
    .premium-stat-card {
        border-radius: 22px;
        padding: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: .3s;
    }
    .premium-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 28px;
    }

    .bg-gradient-primary { background: linear-gradient(135deg,#0d6efd,#4dabff); }
    .bg-gradient-info { background: linear-gradient(135deg,#17a2b8,#5cd6ff); }
    .bg-gradient-warning { background: linear-gradient(135deg,#ffc107,#ffda6b); }

    .premium-select {
        padding: 12px;
        font-weight: 500;
        border-radius: 10px;
        border: 1px solid #dee2e6;
        transition: .3s;
    }
    .premium-select:hover {
        border-color: #0d6efd;
        box-shadow: 0 0 0 5px rgba(13,110,253,0.12);
    }

    .premium-card {
        background: #fff;
        border-radius: 18px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

    var allSignalements = @json($signalements);

    /* ======================== MAP ======================== */
    var map = L.map('map').setView([14.6928, -17.4467], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var markers = L.markerClusterGroup({
        iconCreateFunction: cluster => L.divIcon({
            html: `<div style="background:linear-gradient(135deg,#0d6efd,#4dabff);
                         color:#fff; border-radius:50%; width:48px; height:48px;
                         display:flex; align-items:center; justify-content:center;
                         font-weight:bold; font-size:16px;">
                     ${cluster.getChildCount()}
                   </div>`,
            className: 'shadow',
            iconSize: [48,48]
        })
    });

    function popupContent(s) {
        const colors = {
            en_attente:'warning',
            en_cours:'primary',
            resolu:'success',
            annule:'danger'
        };

        return `
            <div style="max-width:260px;">
                <h6 class="fw-bold">${s.type} 
                    <span class="badge bg-${colors[s.statut]}">${s.statut.replace('_',' ')}</span>
                </h6>
                <p class="small">${s.description.substring(0,120)}...</p>

                ${s.image ? `
                <img src="/storage/${s.image}" 
                     style="width:100%;height:140px;object-fit:cover;border-radius:8px;">` : ''}

                <p class="small mt-2 text-muted">
                    <b>Nom:</b> ${s.nom || 'Non fourni'} <br>
                    <b>Email:</b> ${s.email || 'Non fourni'}
                </p>

                <a href="/signalements/${s.id}" class="btn btn-primary btn-sm w-100">Voir détails</a>
            </div>
        `;
    }

    function refreshMarkers(list) {
        markers.clearLayers();
        list.forEach(s => {
            if (s.latitude && s.longitude) {
                markers.addLayer(L.marker([s.latitude, s.longitude]).bindPopup(popupContent(s)));
            }
        });
        map.addLayer(markers);
    }

    refreshMarkers(allSignalements);

    /* ======================== FILTRES ======================== */
    document.getElementById('filterType').addEventListener('change', filterData);
    document.getElementById('filterStatut').addEventListener('change', filterData);

    function filterData() {
        var t = filterType.value, s = filterStatut.value;
        var filtered = allSignalements.filter(x =>
            (t === 'all' || x.type === t) &&
            (s === 'all' || x.statut === s)
        );
        refreshMarkers(filtered);
    }

    /* ======================== GRAPHIQUES ======================== */
    var types = {}, statuts = {};

    allSignalements.forEach(s => {
        types[s.type] = (types[s.type] || 0) + 1;
        statuts[s.statut] = (statuts[s.statut] || 0) + 1;
    });

    new Chart(document.getElementById('chartType'), {
        type: 'pie',
        data: {
            labels: Object.keys(types),
            datasets: [{
                data: Object.values(types),
                backgroundColor: ["#0d6efd","#4dabff","#0dcaf0","#6f42c1","#20c997"]
            }]
        },
        options: { plugins: { legend:{ position:'bottom' } } }
    });

    new Chart(document.getElementById('chartStatut'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statuts),
            datasets: [{
                data: Object.values(statuts),
                backgroundColor: ["#ffc107","#0d6efd","#198754","#dc3545"]
            }]
        },
        options: { cutout: '70%', plugins:{ legend:{ position:'bottom' }}}
    });

});
</script>

@endpush
