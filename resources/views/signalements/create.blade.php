@extends('layouts.appp')

@section('content')

<style>
/* ------------------------------
   🌟 PREMIUM ULTRA MODERN STYLE
   ------------------------------*/

/* Global */
body {
    background: linear-gradient(135deg, #eef3ff, #f8fbff);
}

/* Card */
.card.step-form-card {
    border-radius: 22px;
    padding: 40px;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.4);
    box-shadow: 0 20px 45px rgba(0,0,0,0.12);
    animation: fadeIn 0.6s ease-out;
}

/* Fade animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Step cards */
.step-card {
    display: none;
    animation: slideIn 0.4s ease forwards;
}
.step-card.active { display: block; }

@keyframes slideIn {
    from { opacity: 0; transform: translateX(20px); }
    to   { opacity: 1; transform: translateX(0);   }
}

/* Progress Bar */
.progress-premium {
    height: 14px;
    background: #e2e8f0;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 30px;
}
.progress-bar {
    background: linear-gradient(90deg, #2563eb, #4f9cff);
    transition: width 0.3s ease;
}

/* Step indicators */
.steps-indicator {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
}
.step-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #64748b;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
}
.step-circle.active {
    background: #2563eb;
    color: white;
    box-shadow: 0 6px 12px rgba(37,99,235,0.45);
}

/* Titles */
.step-title {
    font-size: 1.7rem;
    font-weight: 700;
    color: #1e293b;
}

/* Helpers */
.helper-text {
    color: #475569;
    margin-bottom: 20px;
}

/* Inputs */
.form-control,
.form-select {
    border-radius: 12px !important;
    padding: 12px 14px;
    box-shadow: none !important;
    border: 1px solid #cdd4e1;
}

/* Buttons */
.btn-premium {
    padding: 12px 26px;
    font-size: 1rem;
    border-radius: 14px;
    font-weight: 600;
    transition: 0.25s ease;
}

.btn-premium:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.12);
}

.btn-primary {
    background: linear-gradient(90deg, #2563eb, #4f9cff);
    border: none;
}

.btn-secondary {
    background: #cbd5e1;
    border: none;
    color: #1e293b;
}

.btn-success {
    background: linear-gradient(90deg, #16a34a, #4ade80);
    border: none;
}
</style>

<div class="container mt-5">
    <div class="card step-form-card mx-auto" style="max-width: 750px;">

        <h2 class="text-center mb-2">📝 Déclarer un problème</h2>
        <p class="text-muted text-center mb-4">
            Suivez les étapes pour un signalement clair et rapide.
        </p>

        <!-- Steps indicator -->
        <div class="steps-indicator">
            <div class="step-circle active" id="indicator1">1</div>
            <div class="step-circle" id="indicator2">2</div>
            <div class="step-circle" id="indicator3">3</div>
            <div class="step-circle" id="indicator4">4</div>
            <div class="step-circle" id="indicator5">5</div>
        </div>

        <!-- Progress -->
        <div class="progress-premium">
            <div class="progress-bar" id="progressBar" style="width: 20%;"></div>
        </div>

        <form action="{{ route('signalements.store') }}" method="POST" enctype="multipart/form-data" id="signalementForm">
            @csrf

            <!-- STEP 1 -->
            <div class="step-card active" id="step1">
                <div class="step-title">📌 Type de problème</div>
                <p class="helper-text">Choisissez le type de problème.</p>
                <select name="type" class="form-select mb-3" required>
                    <option value="">Sélectionner…</option>
                    <option value="inondation">🌧️ Inondation</option>
                    <option value="coupure">🚱 Coupure d'eau</option>
                    <option value="pollution">♻️ Pollution</option>
                </select>
                <button type="button" class="btn btn-primary btn-premium nextBtn w-100">Continuer ➜</button>
            </div>

            <!-- STEP 2 -->
            <div class="step-card" id="step2">
                <div class="step-title">👤 Vos informations</div>
                <p class="helper-text">Nous pourrions vous contacter au besoin.</p>
                <input type="text" name="nom" class="form-control mb-3" placeholder="Nom complet" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="text" name="telephone" class="form-control mb-3" placeholder="Téléphone (optionnel)">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">⬅ Retour</button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">Continuer ➜</button>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="step-card" id="step3">
                <div class="step-title">📝 Description</div>
                <p class="helper-text">Décrivez clairement le problème.</p>
                <textarea name="description" class="form-control mb-3" rows="4" required></textarea>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">⬅ Retour</button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">Continuer ➜</button>
                </div>
            </div>

            <!-- STEP 4 -->
            <div class="step-card" id="step4">
                <div class="step-title">📷 Ajouter une photo</div>
                <p class="helper-text">Optionnel, mais utile.</p>
                <input type="file" name="image" class="form-control mb-3">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">⬅ Retour</button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">Continuer ➜</button>
                </div>
            </div>

            <!-- STEP 5 -->
            <div class="step-card" id="step5">
                <div class="step-title">📍 Localisation</div>
                <p class="helper-text">La position sera détectée automatiquement.</p>
                <p class="text-center text-muted">Cliquez sur “Terminer le signalement”.</p>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">⬅ Retour</button>
                    <button type="submit" class="btn btn-success btn-premium" id="submitBtn">✔ Terminer</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 5;

function updateUI() {
    document.querySelectorAll('.step-card').forEach(c => c.classList.remove('active'));
    document.getElementById(`step${currentStep}`).classList.add('active');

    document.querySelectorAll('.step-circle').forEach((el,i)=>{
        el.classList.toggle('active', i < currentStep);
    });

    document.getElementById('progressBar').style.width = (currentStep/totalSteps*100) + "%";
}

document.querySelectorAll('.nextBtn').forEach(btn => btn.onclick = () => {
    currentStep = Math.min(totalSteps, currentStep+1);
    updateUI();
});
document.querySelectorAll('.prevBtn').forEach(btn => btn.onclick = () => {
    currentStep = Math.max(1, currentStep-1);
    updateUI();
});

document.getElementById('submitBtn').addEventListener('click', function(e){
    if(navigator.geolocation){
        e.preventDefault();
        navigator.geolocation.getCurrentPosition(pos=>{
            document.getElementById('latitude').value = pos.coords.latitude;
            document.getElementById('longitude').value = pos.coords.longitude;
            document.getElementById('signalementForm').submit();
        }, ()=>{
            document.getElementById('signalementForm').submit();
        });
    }
});
</script>

@endsection
