@extends('layouts.app')

@section('title', 'AYIRA - Détails Œuvre')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .detail-container {
        min-height: 100vh;
        padding: 2rem 1rem;
        max-width: 1800px;
        margin: 0 auto;
    }

    /* BOUTON RETOUR */
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .back-button:hover {
        background: rgba(243, 156, 18, 0.1);
        transform: translateX(-5px);
        border-color: var(--ayira-orange);
    }

    /* LAYOUT PRINCIPAL */
    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* SECTION VISUELLE (Photo + 3D) */
    .visual-section {
        position: sticky;
        top: 2rem;
        height: fit-content;
    }

    .visual-container {
        position: relative;
        width: 100%;
        height: 600px;
        background: rgba(0, 0, 0, 0.4);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .photo-view {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 2rem;
    }

    .model-3d-view {
        width: 100%;
        height: 100%;
        display: none;
    }

    .model-3d-view.active {
        display: block;
    }

    .view-controls {
        position: absolute;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 0.75rem;
        background: rgba(0, 0, 0, 0.7);
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        backdrop-filter: blur(10px);
    }

    .control-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .control-btn:hover {
        background: var(--ayira-orange);
        border-color: var(--ayira-orange);
        transform: scale(1.1);
    }

    .control-btn.active {
        background: var(--ayira-orange);
        border-color: var(--ayira-orange);
    }

    /* SECTION INFORMATIONS */
    .info-section {
        color: white;
    }

    .product-badge-detail {
        display: inline-block;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
    }

    .product-title-detail {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        color: white;
        margin-bottom: 1rem;
        line-height: 1.2;
        font-weight: 700;
    }

    .product-artist-detail {
        font-size: 1.2rem;
        color: var(--ayira-orange);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .product-origin {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 2rem;
    }

    .price-section {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .price-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }

    .price-value {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--gold);
        font-weight: 700;
    }

    .price-currency {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.6);
        margin-left: 0.5rem;
    }

    /* SECTION ARTISAN */
    .artist-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .artist-header {
        display: flex;
        gap: 1.5rem;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .artist-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--ayira-orange);
        flex-shrink: 0;
    }

    .artist-info {
        flex: 1;
    }

    .artist-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 0.5rem;
    }

    .artist-name {
        font-size: 1.2rem;
        color: white;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .artist-location {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
    }

    .artist-bio {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.7;
        font-size: 0.95rem;
    }

    /* DESCRIPTION AVEC AUDIO */
    .description-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .description-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .description-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
    }

    .language-selector {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .lang-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.7);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .lang-btn:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
        color: var(--ayira-orange);
    }

    .lang-btn.active {
        background: var(--ayira-orange);
        border-color: var(--ayira-orange);
        color: white;
    }

    .audio-player {
        background: rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .play-button {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .play-button:hover {
        transform: scale(1.1);
        box-shadow: 0 5px 20px rgba(243, 156, 18, 0.5);
    }

    .audio-progress {
        flex: 1;
        height: 6px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 3px;
        position: relative;
        cursor: pointer;
    }

    .audio-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--ayira-orange), var(--ayira-red));
        border-radius: 3px;
        width: 0%;
        transition: width 0.1s linear;
    }

    .audio-time {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        font-variant-numeric: tabular-nums;
    }

    .description-text {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
        font-size: 1.05rem;
    }

    /* SPÉCIFICATIONS */
    .specs-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .specs-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .spec-item:last-child {
        border-bottom: none;
    }

    .spec-label {
        color: rgba(255, 255, 255, 0.6);
        font-weight: 500;
    }

    .spec-value {
        color: white;
        font-weight: 600;
    }

    /* ACTIONS */
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-primary {
        flex: 1;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1.25rem 2rem;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.4);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        padding: 1.25rem 2rem;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-secondary:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    @media (max-width: 1024px) {
        .product-detail-grid {
            grid-template-columns: 1fr;
        }

        .visual-section {
            position: static;
        }

        .visual-container {
            height: 450px;
        }

        .product-title-detail {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 768px) {
        .detail-container {
            padding: 1rem;
        }

        .product-title-detail {
            font-size: 1.8rem;
        }

        .price-value {
            font-size: 2rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .language-selector {
            width: 100%;
        }

        .lang-btn {
            flex: 1;
        }

        .visual-container {
            height: 350px;
        }

        .artist-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .artist-photo {
            width: 80px;
            height: 80px;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-container">
    <a href="{{ route('marketplace') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Retour au Marketplace</span>
    </a>

    <div class="product-detail-grid">
        <!-- SECTION VISUELLE -->
        <div class="visual-section">
            <div class="visual-container">
                <img 
                    src="https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?w=1200&q=90" 
                    alt="Masque Bambara" 
                    class="photo-view"
                    id="photoView"
                >
                <div id="model3dView" class="model-3d-view"></div>

                <div class="view-controls">
                    <button class="control-btn" id="toggle3D" title="Vue 3D">
                        <i class="fas fa-cube"></i>
                    </button>
                    <button class="control-btn" id="zoomIn" title="Zoom +">
                        <i class="fas fa-search-plus"></i>
                    </button>
                    <button class="control-btn" id="zoomOut" title="Zoom -">
                        <i class="fas fa-search-minus"></i>
                    </button>
                    <button class="control-btn" id="rotate" title="Rotation auto">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button class="control-btn" id="fullscreen" title="Plein écran">
                        <i class="fas fa-expand"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- SECTION INFORMATIONS -->
        <div class="info-section">
            <div class="product-badge-detail">Authentique</div>
            
            <h1 class="product-title-detail">Masque Bambara</h1>
            <p class="product-artist-detail">Artisan: Mamadou Konaté</p>
            <p class="product-origin">
                <i class="fas fa-map-marker-alt"></i> Mali, Région de Ségou
            </p>

            <!-- PRIX -->
            <div class="price-section">
                <div class="price-label">Prix</div>
                <div>
                    <span class="price-value">557,500</span>
                    <span class="price-currency">FCFA</span>
                </div>
            </div>

            <!-- SECTION ARTISAN -->
            <div class="artist-section">
                <div class="artist-header">
                    <img 
                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80" 
                        alt="Mamadou Konaté" 
                        class="artist-photo"
                    >
                    <div class="artist-info">
                        <h3 class="artist-title">L'Artisan</h3>
                        <p class="artist-name">Mamadou Konaté</p>
                        <p class="artist-location">
                            <i class="fas fa-map-marker-alt"></i> Mali, Région de Ségou
                        </p>
                    </div>
                </div>
                <div class="artist-bio">
                    <p>
                        Mamadou Konaté est un maître sculpteur de la tradition Bambara, formé dès son plus jeune âge 
                        par son grand-père, gardien des savoirs ancestraux. Avec plus de 25 ans d'expérience, il 
                        perpétue l'art millénaire de la sculpture sur bois sacré, tout en y insufflant sa vision 
                        contemporaine. Ses œuvres sont reconnues à travers toute l'Afrique de l'Ouest pour leur 
                        authenticité et leur qualité exceptionnelle.
                    </p>
                </div>
            </div>

            <!-- DESCRIPTION AVEC AUDIO -->
            <div class="description-section">
                <div class="description-header">
                    <h2 class="description-title">Description</h2>
                    <div class="language-selector">
                        <button class="lang-btn active" data-lang="fr">Français</button>
                        <button class="lang-btn" data-lang="moore">Mooré</button>
                        <button class="lang-btn" data-lang="bissa">Bissa</button>
                        <button class="lang-btn" data-lang="dioula">Dioula</button>
                        <button class="lang-btn" data-lang="en">English</button>
                    </div>
                </div>

                <div class="audio-player">
                    <button class="play-button" id="playBtn">
                        <i class="fas fa-play"></i>
                    </button>
                    <div class="audio-progress" id="audioProgress">
                        <div class="audio-progress-bar" id="audioProgressBar"></div>
                    </div>
                    <span class="audio-time" id="audioTime">0:00 / 0:00</span>
                </div>

                <div class="description-text" id="descriptionText">
                    <p>
                        Ce masque Bambara authentique est une pièce exceptionnelle de l'art traditionnel malien. 
                        Sculpté à la main dans du bois sacré par le maître artisan Mamadou Konaté, ce masque 
                        représente l'esprit ancestral du peuple Bambara.
                    </p>
                    <br>
                    <p>
                        Utilisé lors des cérémonies initiatiques et des rituels de passage, ce masque incarne 
                        la connexion entre le monde visible et invisible. Chaque détail sculpté raconte une 
                        histoire millénaire transmise de génération en génération.
                    </p>
                    <br>
                    <p>
                        Cette œuvre d'art est non seulement un objet de collection, mais aussi un témoignage 
                        vivant de la richesse culturelle et spirituelle de l'Afrique de l'Ouest.
                    </p>
                </div>
            </div>

            <!-- SPÉCIFICATIONS -->
            <div class="specs-section">
                <h2 class="specs-title">Spécifications</h2>
                <div class="spec-item">
                    <span class="spec-label">Matériau</span>
                    <span class="spec-value">Bois sacré (Iroko)</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Dimensions</span>
                    <span class="spec-value">45cm x 25cm x 15cm</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Poids</span>
                    <span class="spec-value">2.3 kg</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Époque</span>
                    <span class="spec-value">Contemporain (2023)</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Certificat</span>
                    <span class="spec-value">Authenticité incluse</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">État</span>
                    <span class="spec-value">Neuf</span>
                </div>
            </div>

            <!-- BOUTONS D'ACTION -->
            <div class="action-buttons">
                <button class="btn-primary">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Ajouter au panier</span>
                </button>
                <button class="btn-secondary">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
    // ==================== TOGGLE PHOTO / 3D ====================
    const toggle3DBtn = document.getElementById('toggle3D');
    const photoView = document.getElementById('photoView');
    const model3dView = document.getElementById('model3dView');

    let scene, camera, renderer, model, animationId;
    let isRotating = false;
    let is3DMode = false;

    toggle3DBtn.addEventListener('click', () => {
        is3DMode = !is3DMode;
        
        if (is3DMode) {
            toggle3DBtn.classList.add('active');
            photoView.style.display = 'none';
            model3dView.classList.add('active');
            if (!scene) initThreeJS();
        } else {
            toggle3DBtn.classList.remove('active');
            photoView.style.display = 'block';
            model3dView.classList.remove('active');
            if (animationId) cancelAnimationFrame(animationId);
        }
    });

    // ==================== THREE.JS - MODÈLE 3D ====================
    function initThreeJS() {
        const container = document.getElementById('model3dView');
        
        // Scene
        scene = new THREE.Scene();
        scene.background = new THREE.Color(0x0a0a0a);
        
        // Camera
        camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
        camera.position.set(0, 0, 5);
        
        // Renderer
        renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        container.appendChild(renderer.domElement);
        
        // Lumières
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
        scene.add(ambientLight);
        
        const directionalLight = new THREE.DirectionalLight(0xf39c12, 0.8);
        directionalLight.position.set(5, 5, 5);
        scene.add(directionalLight);
        
        const directionalLight2 = new THREE.DirectionalLight(0xffd700, 0.5);
        directionalLight2.position.set(-5, 3, -5);
        scene.add(directionalLight2);
        
        // Créer un masque simple (géométrie de base)
        const geometry = new THREE.Group();
        
        // Face du masque
        const faceGeometry = new THREE.BoxGeometry(1.5, 2, 0.3);
        const faceMaterial = new THREE.MeshPhongMaterial({ 
            color: 0x8B4513,
            shininess: 30
        });
        const face = new THREE.Mesh(faceGeometry, faceMaterial);
        geometry.add(face);
        
        // Yeux
        const eyeGeometry = new THREE.CylinderGeometry(0.15, 0.15, 0.35, 32);
        const eyeMaterial = new THREE.MeshPhongMaterial({ color: 0x000000 });
        
        const leftEye = new THREE.Mesh(eyeGeometry, eyeMaterial);
        leftEye.position.set(-0.4, 0.4, 0.2);
        leftEye.rotation.x = Math.PI / 2;
        geometry.add(leftEye);
        
        const rightEye = new THREE.Mesh(eyeGeometry, eyeMaterial);
        rightEye.position.set(0.4, 0.4, 0.2);
        rightEye.rotation.x = Math.PI / 2;
        geometry.add(rightEye);
        
        // Nez
        const noseGeometry = new THREE.ConeGeometry(0.2, 0.6, 4);
        const noseMaterial = new THREE.MeshPhongMaterial({ color: 0x654321 });
        const nose = new THREE.Mesh(noseGeometry, noseMaterial);
        nose.position.set(0, 0, 0.4);
        nose.rotation.x = Math.PI / 2;
        geometry.add(nose);
        
        // Bouche
        const mouthGeometry = new THREE.TorusGeometry(0.3, 0.05, 16, 50, Math.PI);
        const mouthMaterial = new THREE.MeshPhongMaterial({ color: 0x000000 });
        const mouth = new THREE.Mesh(mouthGeometry, mouthMaterial);
        mouth.position.set(0, -0.5, 0.2);
        mouth.rotation.x = Math.PI;
        geometry.add(mouth);
        
        // Décorations
        const decoGeometry = new THREE.TorusGeometry(0.15, 0.05, 8, 20);
        const decoMaterial = new THREE.MeshPhongMaterial({ color: 0xffd700 });
        
        const deco1 = new THREE.Mesh(decoGeometry, decoMaterial);
        deco1.position.set(-0.6, 0.8, 0.2);
        geometry.add(deco1);
        
        const deco2 = new THREE.Mesh(decoGeometry, decoMaterial);
        deco2.position.set(0.6, 0.8, 0.2);
        geometry.add(deco2);
        
        model = geometry;
        scene.add(model);
        
        animate();
        
        // Resize handler
        window.addEventListener('resize', onWindowResize);
    }

    function animate() {
        animationId = requestAnimationFrame(animate);
        
        if (isRotating && model) {
            model.rotation.y += 0.01;
        }
        
        renderer.render(scene, camera);
    }

    function onWindowResize() {
        if (!camera || !renderer) return;
        const container = document.getElementById('model3dView');
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    }

    // ==================== CONTRÔLES 3D ====================
    document.getElementById('zoomIn').addEventListener('click', () => {
        if (camera) camera.position.z = Math.max(camera.position.z - 0.5, 2);
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
        if (camera) camera.position.z = Math.min(camera.position.z + 0.5, 10);
    });

    document.getElementById('rotate').addEventListener('click', (e) => {
        isRotating = !isRotating;
        e.currentTarget.style.background = isRotating ? 'var(--ayira-orange)' : 'rgba(255, 255, 255, 0.1)';
    });

    document.getElementById('fullscreen').addEventListener('click', () => {
        const container = document.querySelector('.visual-container');
        if (container.requestFullscreen) {
            container.requestFullscreen();
        }
    });

    // ==================== AUDIO MULTILINGUE ====================
    const langBtns = document.querySelectorAll('.lang-btn');
    const descriptionText = document.getElementById('descriptionText');
    const playBtn = document.getElementById('playBtn');
    const audioProgress = document.getElementById('audioProgress');
    const audioProgressBar = document.getElementById('audioProgressBar');
    const audioTime = document.getElementById('audioTime');
    
    let isPlaying = false;
    let currentAudio = null;

    const descriptions = {
        fr: `
            <p>Ce masque Bambara authentique est une pièce exceptionnelle de l'art traditionnel malien. 
            Sculpté à la main dans du bois sacré par le maître artisan Mamadou Konaté, ce masque 
            représente l'esprit ancestral du peuple Bambara.</p><br>
            <p>Utilisé lors des cérémonies initiatiques et des rituels de passage, ce masque incarne 
            la connexion entre le monde visible et invisible. Chaque détail sculpté raconte une 
            histoire millénaire transmise de génération en génération.</p>
        `,
        moore: `
            <p>Bambara masga ned yɛlma yaa tʋʋm-kãsem tɩ yell sõamã. 
            Mamadou Konaté la yʋʋm tɩ zãmb yaa tʋʋmde ne kãsem tɩ n pa ye pʋgẽ. 
            Masga na kẽn ye Bambara rĩmba tɩ yãmb wã.</p><br>
            <p>Yelle tɩ b tõog n zɩnd n kẽ kãsem, masga nin kẽn na n bɩ tẽeb la tẽn-kãsem 
            tɩ n wae tɩ b sã n kẽ.</p>
        `,
        bissa: `
            <p>Bambara bi ŋmaaku bi yɛ́ɛ́ naama tɛ́ɛ́ ɔ Mali yɛɛ lɛɛkɩ tɛ́ɛ́. 
            Mamadou Konaté bi á lɛ tɔɔbɩ ɔ taanɩ bi ti yɛɛ kʊnɔ tɛ́ɛ́ fɩá. 
            Bi ŋmaaku à kɛ Bambara pɔkɔɔ bi yɛɛbʊá lɛ́ɛ́kɩ.</p><br>
            <p>Fɩ́ á lɛ à kɛ bíkpɛɛyá tɛ́ɛ́ lɛ́ kpɛ̀dɩ̀ɛ́, bi ŋmaaku à lɔ bɔ́ yʊkɔɔ lɛ́ yʊkɔɔ 
            tɩ bɩ wá zɔ̃á tà.</p>
        `,
        dioula: `
            <p>Bambara kungo nin ye fɛɛn juman ye Mali ka kɔrɔba la. 
            Mamadou Konaté y'a dabɔ a bolo la ni yiriwa sanu ye. 
            Kungo nin b'a jira ko Bambara mɔgɔw ka banbaliw tun be.</p><br>
            <p>A bɛ kɛ sariyaw la ani fɛɛnw la, kungo nin ye jɛ ye 
            dunia nin ni dunia wɛrɛ cɛ. Fɛɛn bɛɛ min dabɔlen a kɔnɔ, 
            o bɛ ko kɔrɔba fɔ ka bɔ siko jan.</p>
        `,
        en: `
            <p>This authentic Bambara mask is an exceptional piece of traditional Malian art. 
            Hand-carved from sacred wood by master artisan Mamadou Konaté, this mask 
            represents the ancestral spirit of the Bambara people.</p><br>
            <p>Used during initiation ceremonies and rites of passage, this mask embodies 
            the connection between the visible and invisible worlds. Every carved detail tells 
            a millennial story passed down through generations.</p>
        `
    };

    langBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            langBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const lang = btn.dataset.lang;
            descriptionText.innerHTML = descriptions[lang];
            
            // Stop current audio
            if (currentAudio) {
                currentAudio.pause();
                isPlaying = false;
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
            }
        });
    });

    // Simuler la lecture audio
    playBtn.addEventListener('click', () => {
        isPlaying = !isPlaying;
        
        if (isPlaying) {
            playBtn.innerHTML = '<i class="fas fa-pause"></i>';
            simulateAudioPlayback();
        } else {
            playBtn.innerHTML = '<i class="fas fa-play"></i>';
        }
    });

    function simulateAudioPlayback() {
        let progress = 0;
        const duration = 45; // 45 secondes
        
        const interval = setInterval(() => {
            if (!isPlaying) {
                clearInterval(interval);
                return;
            }
            
            progress += 0.1;
            const percentage = (progress / duration) * 100;
            audioProgressBar.style.width = percentage + '%';
            
            const currentTime = Math.floor(progress);
            const minutes = Math.floor(currentTime / 60);
            const seconds = currentTime % 60;
            audioTime.textContent = `${minutes}:${seconds.toString().padStart(2, '0')} / 0:45`;
            
            if (progress >= duration) {
                clearInterval(interval);
                isPlaying = false;
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
                audioProgressBar.style.width = '0%';
                audioTime.textContent = '0:00 / 0:45';
            }
        }, 100);
    }

    // Progress bar click
    audioProgress.addEventListener('click', (e) => {
        const rect = audioProgress.getBoundingClientRect();
        const percent = (e.clientX - rect.left) / rect.width;
        audioProgressBar.style.width = (percent * 100) + '%';
    });
</script>
@endpush