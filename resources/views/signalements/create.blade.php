@extends('layouts.appp')

@section('content')

<style>
/* ===========================================
   🎨 DESIGN PREMIUM ULTRA MODERNE 
   =========================================== */

/* Reset et fond d'écran */
body {
    background: linear-gradient(135deg, #f0f4ff 0%, #f9fbff 100%);
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Carte principale - Effet verre flouté */
.card.step-form-card {
    border-radius: 28px;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 
        0 25px 50px -12px rgba(0, 0, 0, 0.08),
        0 0 0 1px rgba(255, 255, 255, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    padding: 3.5rem 2.5rem;
    max-width: 800px;
    margin: 2rem auto;
    position: relative;
    overflow: hidden;
    animation: cardFloat 0.8s ease-out;
}

/* Effet de flottement subtil */
@keyframes cardFloat {
    0% { opacity: 0; transform: translateY(30px) scale(0.95); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}

/* Dégradé de fond décoratif */
.card.step-form-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 30% 30%, rgba(56, 189, 248, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(168, 85, 247, 0.05) 0%, transparent 50%);
    z-index: -1;
}

/* Titre principal */
.card h2 {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 0.5rem;
    text-align: center;
    letter-spacing: -0.5px;
}

.card .text-muted {
    color: #64748b !important;
    font-size: 1.1rem;
    text-align: center;
    margin-bottom: 3rem;
    font-weight: 400;
}

/* Indicateur d'étapes - Timeline moderne */
.steps-indicator {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    position: relative;
}

.steps-indicator::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 10%;
    right: 10%;
    height: 3px;
    background: linear-gradient(90deg, 
        #3b82f6 0%, 
        #8b5cf6 25%, 
        #8b5cf6 50%, 
        #d1d5db 50%, 
        #d1d5db 100%);
    background-size: 400% 100%;
    transform: translateY(-50%);
    border-radius: 10px;
    z-index: 0;
    animation: progressLine 1s ease-out forwards;
}

@keyframes progressLine {
    to { background-position: -400% 0; }
}

.step-circle {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: white;
    color: #94a3b8;
    font-weight: 700;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    border: 3px solid #e2e8f0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.step-circle.active {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: white;
    border-color: transparent;
    transform: scale(1.1);
    box-shadow: 
        0 8px 24px rgba(37, 99, 235, 0.25),
        0 0 0 4px rgba(37, 99, 235, 0.1);
    animation: pulseGlow 2s infinite;
}

@keyframes pulseGlow {
    0%, 100% { box-shadow: 0 8px 24px rgba(37, 99, 235, 0.25), 0 0 0 4px rgba(37, 99, 235, 0.1); }
    50% { box-shadow: 0 8px 32px rgba(37, 99, 235, 0.4), 0 0 0 6px rgba(37, 99, 235, 0.15); }
}

.step-circle i {
    font-size: 1.2rem;
    opacity: 0;
    transform: scale(0.5);
    transition: all 0.3s ease;
}

.step-circle.active i {
    opacity: 1;
    transform: scale(1);
}

.step-circle span {
    transition: all 0.3s ease;
}

.step-circle.active span {
    opacity: 0;
    transform: scale(0.5);
}

/* Barre de progression */
.progress-premium {
    height: 6px;
    background: #f1f5f9;
    border-radius: 10px;
    margin-bottom: 2.5rem;
    overflow: hidden;
    position: relative;
}

.progress-premium::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(255, 255, 255, 0.6) 50%, 
        transparent 100%);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.progress-bar {
    background: linear-gradient(90deg, #2563eb 0%, #7c3aed 100%);
    border-radius: 10px;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* Cartes d'étape */
.step-card {
    display: none;
    animation: slideFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.step-card.active {
    display: block;
}

@keyframes slideFadeIn {
    from { 
        opacity: 0;
        transform: translateY(20px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}

/* Titres des étapes */
.step-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.step-title i {
    color: #2563eb;
    font-size: 1.6rem;
}

.helper-text {
    color: #64748b;
    font-size: 1.05rem;
    margin-bottom: 2.5rem;
    line-height: 1.6;
}

/* Champs de formulaire */
.form-select, .form-control {
    border-radius: 16px !important;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    color: #1e293b;
}

.form-select:focus, .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    transform: translateY(-2px);
}

.form-select option {
    padding: 1rem;
    font-size: 1rem;
}

textarea.form-control {
    min-height: 140px;
    resize: vertical;
}

/* Boutons */
.btn-premium {
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 16px;
    border: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    position: relative;
    overflow: hidden;
}

.btn-premium::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(255, 255, 255, 0.3) 50%, 
        transparent 100%);
    transition: left 0.6s;
}

.btn-premium:hover::before {
    left: 100%;
}

.btn-premium:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #6d28d9 100%);
}

.btn-secondary {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    color: #475569;
    border: 2px solid #cbd5e1;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
    color: #1e293b;
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
}

/* Zone d'upload de fichier */
.upload-area {
    padding: 2.5rem;
    border: 3px dashed #cbd5e1;
    border-radius: 20px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-align: center;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.upload-area:hover {
    border-color: #2563eb;
    background: #f0f9ff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.upload-area.dragover {
    border-color: #10b981;
    background: #f0fdf4;
    transform: scale(1.02);
}

.upload-area i {
    font-size: 3.5rem;
    color: #60a5fa;
    margin-bottom: 1rem;
    transition: transform 0.3s ease;
}

.upload-area:hover i {
    transform: scale(1.1);
}

.upload-area h5 {
    color: #1e293b;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.upload-area p {
    color: #64748b;
    margin-bottom: 0.5rem;
}

.upload-area small {
    color: #94a3b8;
    font-size: 0.875rem;
}

/* Image preview */
.image-preview-container {
    display: none;
    margin-top: 1.5rem;
    animation: fadeIn 0.5s ease;
}

.image-preview {
    max-width: 100%;
    max-height: 250px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    object-fit: contain;
    background: white;
    padding: 10px;
    border: 2px solid #e2e8f0;
}

.preview-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
    justify-content: center;
}

.remove-image-btn {
    background: #fef2f2;
    color: #dc2626;
    border: 2px solid #fecaca;
    padding: 0.5rem 1.25rem;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.remove-image-btn:hover {
    background: #fecaca;
    transform: translateY(-2px);
}

/* Boutons de navigation */
.d-flex.justify-content-between {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 2px solid #f1f5f9;
}

/* Responsive */
@media (max-width: 768px) {
    .card.step-form-card {
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 20px;
    }
    
    .card h2 {
        font-size: 2rem;
    }
    
    .step-circle {
        width: 48px;
        height: 48px;
        font-size: 0.9rem;
    }
    
    .step-title {
        font-size: 1.5rem;
    }
    
    .btn-premium {
        padding: 0.875rem 1.5rem;
        font-size: 1rem;
    }
    
    .steps-indicator::before {
        left: 5%;
        right: 5%;
    }
    
    .upload-area {
        padding: 1.5rem;
    }
}

/* Animation de chargement */
.loading-spinner {
    display: none;
    width: 24px;
    height: 24px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s linear infinite;
    margin-left: 8px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Effet de confirmation */
.confirmation-check {
    animation: checkBounce 0.5s ease-out;
}

@keyframes checkBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}
</style>

<div class="container mt-5">
    <div class="card step-form-card mx-auto">
        <h2>📝 Déclarer un problème</h2>
        <p class="text-muted text-center mb-4">
            Guidez-nous pas à pas pour un signalement efficace
        </p>

        <!-- Timeline d'étapes -->
        <div class="steps-indicator">
            <div class="step-circle active" id="indicator1">
                <span>1</span>
                <i class="fas fa-check" style="display: none;"></i>
            </div>
            <div class="step-circle" id="indicator2">
                <span>2</span>
                <i class="fas fa-check" style="display: none;"></i>
            </div>
            <div class="step-circle" id="indicator3">
                <span>3</span>
                <i class="fas fa-check" style="display: none;"></i>
            </div>
            <div class="step-circle" id="indicator4">
                <span>4</span>
                <i class="fas fa-check" style="display: none;"></i>
            </div>
            <div class="step-circle" id="indicator5">
                <span>5</span>
                <i class="fas fa-check" style="display: none;"></i>
            </div>
        </div>

        <!-- Barre de progression -->
        <div class="progress-premium">
            <div class="progress-bar" id="progressBar" style="width: 20%;"></div>
        </div>

        <form action="{{ route('signalements.store') }}" method="POST" enctype="multipart/form-data" id="signalementForm">
            @csrf

            <!-- ÉTAPE 1 : Type de problème -->
            <div class="step-card active" id="step1">
                <div class="step-title">
                    <i class="fas fa-tag"></i>
                    Type de problème
                </div>
                <p class="helper-text">Sélectionnez la catégorie correspondant à votre signalement</p>
                
                <select name="type" class="form-select mb-4" required>
                    <option value="inondation">🌧️ Inondation ou accumulation d'eau</option>
                    <option value="coupure">🚱 Coupure d'eau ou problème de pression</option>
                    <option value="pollution">♻️ Pollution ou qualité de l'eau douteuse</option>
                    <option value="infrastructure">🔧 Problème d'infrastructure (fuite, tuyau cassé)</option>
                    <option value="autre">❓ Autre problème lié à l'eau</option>
                </select>
                
                <button type="button" class="btn btn-primary btn-premium nextBtn w-100">
                    Continuer 
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>

            <!-- ÉTAPE 2 : Informations personnelles -->
            <div class="step-card" id="step2">
                <div class="step-title">
                    <i class="fas fa-user-circle"></i>
                    Vos informations
                </div>
                <p class="helper-text">Ces informations nous permettent de vous contacter si nécessaire</p>
                
                <div class="row g-3">
                    <div class="col-md-12">
                        <input type="text" name="nom" class="form-control" placeholder="Nom complet *" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Adresse email *" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="telephone" class="form-control" placeholder="Téléphone (optionnel)">
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">
                        Continuer
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ÉTAPE 3 : Description -->
            <div class="step-card" id="step3">
                <div class="step-title">
                    <i class="fas fa-align-left"></i>
                    Description détaillée
                </div>
                <p class="helper-text">Décrivez le problème avec le plus de détails possible</p>
                
                <div class="mb-3">
                    <textarea name="description" class="form-control" rows="5" 
                              placeholder="Exemple: 'Il y a un gros nid-de-poule dans ma rue depuis plusieurs semaines. Il fait environ 50cm de diamètre et 20cm de profondeur. C'est dangereux pour les voitures et les piétons, surtout la nuit...'" 
                              required></textarea>
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-info-circle"></i>
                        Plus votre description est précise, plus notre intervention sera efficace
                    </small>
                </div>
                
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">
                        Continuer
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ÉTAPE 4 : Photo -->
            <div class="step-card" id="step4">
                <div class="step-title">
                    <i class="fas fa-camera"></i>
                    Ajouter une photo
                </div>
                <p class="helper-text">Une image vaut mille mots ! Téléchargez une photo du problème</p>
                
                <!-- Zone de drag & drop -->
                <div class="upload-area" id="uploadArea">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <h5>Glissez-déposez votre photo ici</h5>
                    <p class="mb-2">ou cliquez pour sélectionner un fichier</p>
                    <small>Formats supportés: JPG, PNG, JPEG (Max: 5MB)</small>
                </div>
                
                <!-- Input file caché -->
                <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                
                <!-- Aperçu de l'image -->
                <div class="image-preview-container" id="imagePreviewContainer">
                    <img src="" alt="Aperçu" class="image-preview" id="imagePreview">
                    <div class="preview-actions">
                        <button type="button" class="btn btn-outline-danger remove-image-btn" id="removeImageBtn">
                            <i class="fas fa-trash me-1"></i> Supprimer
                        </button>
                    </div>
                </div>
                
                <!-- Message d'information -->
                <div class="alert alert-info border-0 rounded-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-lg me-3 text-info"></i>
                        <div class="small">
                            <strong>Conseil :</strong> Une photo nette et bien cadrée nous aide à mieux comprendre le problème.
                            Assurez-vous que l'image montre clairement la situation.
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="button" class="btn btn-primary btn-premium nextBtn">
                        Continuer
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ÉTAPE 5 : Localisation et finalisation -->
            <div class="step-card" id="step5">
                <div class="step-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Localisation
                </div>
                <p class="helper-text">Indiquez où se situe le problème</p>
                
                <!-- Instructions pour la localisation -->
                <div class="alert alert-warning border-0 rounded-3 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-lg me-3 text-warning"></i>
                        <div>
                            <strong>Important :</strong> Vous avez deux options pour nous indiquer la localisation.
                            Choisissez celle qui vous convient le mieux.
                        </div>
                    </div>
                </div>
                
                <div class="row g-3 mb-4">
                    <!-- Localisation automatique -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-lift" 
                             style="cursor: pointer; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);"
                             id="autoLocationBtn">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                                <h5 class="text-primary mb-2">Localisation automatique</h5>
                                <p class="text-muted small mb-0">Nous détecterons votre position actuelle</p>
                                <div class="mt-3">
                                    <span class="badge bg-primary bg-opacity-20 text-primary px-3 py-1">
                                        <i class="fas fa-mobile-alt me-1"></i> Recommandé
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Localisation manuelle -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-lift" 
                             style="cursor: pointer; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);"
                             id="manualLocationBtn">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-map-pin fa-3x text-secondary mb-3"></i>
                                <h5 class="text-secondary mb-2">Localisation manuelle</h5>
                                <p class="text-muted small mb-0">Entrez l'adresse manuellement</p>
                                <div class="mt-3">
                                    <span class="badge bg-secondary bg-opacity-20 text-secondary px-3 py-1">
                                        <i class="fas fa-keyboard me-1"></i> Alternative
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Champs de localisation -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                
                <!-- Champs d'adresse manuelle (cachés par défaut) -->
                <div class="manual-location-fields d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <input type="text" name="adresse" class="form-control" placeholder="Numéro et rue">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="ville" class="form-control" placeholder="Ville">
                        </div>
                    </div>
                </div>
                
                <!-- Statut de localisation -->
                <div id="locationStatus" class="alert alert-success border-0 rounded-3 d-none">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-lg me-3 text-success"></i>
                        <div class="small">
                            <strong>Localisation prête !</strong>
                            <span id="locationText">Votre position sera détectée lors de l'envoi.</span>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-premium prevBtn">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="submit" class="btn btn-success btn-premium" id="submitBtn">
                        <span>Terminer le signalement</span>
                        <div class="loading-spinner"></div>
                        <i class="fas fa-check confirmation-check"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 5;
let isSubmitting = false;
let selectedImage = null;
let locationMethod = 'auto'; // 'auto' ou 'manual'

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    updateUI();
    setupImageUpload();
    setupLocationSelection();
});

function updateUI() {
    // Masquer toutes les étapes
    document.querySelectorAll('.step-card').forEach(card => {
        card.classList.remove('active');
    });
    
    // Afficher l'étape actuelle
    document.getElementById(`step${currentStep}`).classList.add('active');
    
    // Mettre à jour les indicateurs
    document.querySelectorAll('.step-circle').forEach((circle, index) => {
        const numberSpan = circle.querySelector('span');
        const checkIcon = circle.querySelector('i');
        
        if (index + 1 < currentStep) {
            circle.classList.add('active');
            numberSpan.style.display = 'none';
            checkIcon.style.display = 'inline-block';
        } else if (index + 1 === currentStep) {
            circle.classList.add('active');
            numberSpan.style.display = 'inline-block';
            checkIcon.style.display = 'none';
        } else {
            circle.classList.remove('active');
            numberSpan.style.display = 'inline-block';
            checkIcon.style.display = 'none';
        }
    });
    
    // Mettre à jour la barre de progression
    const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
    document.getElementById('progressBar').style.width = `${progressPercentage}%`;
}

// Navigation entre les étapes
document.querySelectorAll('.nextBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        const currentStepCard = document.getElementById(`step${currentStep}`);
        const requiredFields = currentStepCard.querySelectorAll('[required]');
        let isValid = true;
        
        // Validation des champs requis
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
                field.focus();
                
                // Animation d'erreur
                field.style.animation = 'none';
                setTimeout(() => {
                    field.style.animation = 'shake 0.5s';
                }, 10);
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (isValid) {
            currentStep = Math.min(totalSteps, currentStep + 1);
            updateUI();
            
            // Scroll vers le haut pour mobile
            if (window.innerWidth < 768) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    });
});

document.querySelectorAll('.prevBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        currentStep = Math.max(1, currentStep - 1);
        updateUI();
    });
});

// Animation de shake pour les erreurs
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    .is-invalid {
        border-color: #ef4444 !important;
    }
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
`;
document.head.appendChild(style);

// Gestion de l'upload d'image
function setupImageUpload() {
    const uploadArea = document.getElementById('uploadArea');
    const imageInput = document.getElementById('imageInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageBtn = document.getElementById('removeImageBtn');
    
    // Cliquer sur la zone d'upload
    uploadArea.addEventListener('click', () => {
        imageInput.click();
    });
    
    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        if (e.dataTransfer.files.length) {
            const file = e.dataTransfer.files[0];
            if (file.type.startsWith('image/')) {
                handleImageFile(file);
            } else {
                alert('Veuillez sélectionner une image (JPG, PNG, JPEG)');
            }
        }
    });
    
    // Sélection de fichier
    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            const file = e.target.files[0];
            handleImageFile(file);
        }
    });
    
    // Supprimer l'image
    removeImageBtn.addEventListener('click', () => {
        selectedImage = null;
        imageInput.value = '';
        imagePreviewContainer.style.display = 'none';
        imagePreview.src = '';
        uploadArea.style.display = 'block';
    });
    
    function handleImageFile(file) {
        // Validation du type de fichier
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            alert('Format de fichier non supporté. Veuillez sélectionner une image JPG, JPEG ou PNG.');
            return;
        }
        
        // Validation de la taille (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('L\'image est trop volumineuse. Taille maximum: 5MB');
            return;
        }
        
        selectedImage = file;
        
        // Créer un aperçu
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.src = e.target.result;
            imagePreviewContainer.style.display = 'block';
            uploadArea.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

// Gestion de la localisation
function setupLocationSelection() {
    const autoLocationBtn = document.getElementById('autoLocationBtn');
    const manualLocationBtn = document.getElementById('manualLocationBtn');
    const manualLocationFields = document.querySelector('.manual-location-fields');
    const locationStatus = document.getElementById('locationStatus');
    const locationText = document.getElementById('locationText');
    
    autoLocationBtn.addEventListener('click', () => {
        locationMethod = 'auto';
        manualLocationFields.classList.add('d-none');
        autoLocationBtn.style.background = 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%)';
        manualLocationBtn.style.background = 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)';
        locationText.textContent = 'Votre position sera détectée automatiquement lors de l\'envoi.';
        locationStatus.classList.remove('d-none');
    });
    
    manualLocationBtn.addEventListener('click', () => {
        locationMethod = 'manual';
        manualLocationFields.classList.remove('d-none');
        manualLocationBtn.style.background = 'linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%)';
        autoLocationBtn.style.background = 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)';
        locationText.textContent = 'Veuillez remplir les champs d\'adresse ci-dessus.';
        locationStatus.classList.remove('d-none');
    });
    
    // Par défaut, sélectionner la localisation automatique
    autoLocationBtn.click();
}

// Soumission du formulaire
document.getElementById('signalementForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (isSubmitting) return;
    
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('span');
    const spinner = submitBtn.querySelector('.loading-spinner');
    const checkIcon = submitBtn.querySelector('.confirmation-check');
    
    // Désactiver le bouton et montrer le spinner
    isSubmitting = true;
    submitBtn.disabled = true;
    btnText.textContent = 'Envoi en cours...';
    spinner.style.display = 'inline-block';
    checkIcon.style.display = 'none';
    
    // Si localisation automatique, obtenir les coordonnées
    if (locationMethod === 'auto') {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    submitForm();
                },
                function(error) {
                    console.warn('Géolocalisation non disponible:', error);
                    alert('Impossible d\'obtenir votre position. Veuillez passer en mode localisation manuelle.');
                    resetSubmitButton();
                    isSubmitting = false;
                    submitBtn.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            alert('La géolocalisation n\'est pas supportée par votre navigateur. Veuillez passer en mode localisation manuelle.');
            resetSubmitButton();
            isSubmitting = false;
            submitBtn.disabled = false;
        }
    } else {
        // Localisation manuelle - soumettre directement
        submitForm();
    }
    
    function submitForm() {
        // Animation de succès
        setTimeout(() => {
            btnText.textContent = 'Signalement envoyé !';
            spinner.style.display = 'none';
            checkIcon.style.display = 'inline-block';
            
            // Soumettre le formulaire après un court délai
            setTimeout(() => {
                e.target.submit();
            }, 1000);
        }, 500);
    }
    
    function resetSubmitButton() {
        btnText.textContent = 'Terminer le signalement';
        spinner.style.display = 'none';
        checkIcon.style.display = 'none';
    }
});
</script>

@endsection