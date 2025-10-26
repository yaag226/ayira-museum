@extends('layouts.app')

@section('title', 'AYIRA - Métaverse Culturel')

@push('styles')
<style>
    .metaverse-container {
        min-height: 100vh;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .metaverse-header {
        text-align: center;
        margin-bottom: 2rem;
        animation: fadeInDown 0.8s ease-out;
    }

    .metaverse-title {
        font-family: 'Cinzel', serif;
        font-size: 3.5rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }

    .metaverse-description {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.8);
        max-width: 800px;
        margin: 0 auto 2rem;
    }

    /* Unity Container */
    .unity-wrapper {
        width: 100%;
        max-width: 1400px;
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9));
        border: 3px solid var(--ayira-orange);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 20px 60px rgba(243, 156, 18, 0.3);
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    .unity-container {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
        background: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    #unity-canvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .loading-screen {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(10, 10, 10, 0.95), rgba(26, 26, 26, 0.95));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10;
        transition: opacity 0.5s;
    }

    .loading-screen.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .loader {
        width: 100px;
        height: 100px;
        border: 5px solid rgba(243, 156, 18, 0.2);
        border-top-color: var(--ayira-orange);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 2rem;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .loading-text {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .loading-progress {
        width: 300px;
        height: 6px;
        background: rgba(243, 156, 18, 0.2);
        border-radius: 3px;
        overflow: hidden;
    }

    .loading-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, var(--ayira-orange), var(--gold));
        width: 0%;
        transition: width 0.3s;
    }

    /* Controls Panel */
    .controls-panel {
        margin-top: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .control-btn {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.2), rgba(211, 47, 47, 0.2));
        border: 2px solid var(--ayira-orange);
        color: var(--white);
        padding: 1rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Montserrat', sans-serif;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .control-btn:hover {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.4), rgba(211, 47, 47, 0.4));
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(243, 156, 18, 0.3);
    }

    .control-btn i {
        font-size: 1.2rem;
    }

    /* Instructions Panel */
    .instructions-panel {
        margin-top: 2rem;
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.8), rgba(10, 10, 10, 0.8));
        border: 2px solid rgba(243, 156, 18, 0.3);
        border-radius: 15px;
        padding: 2rem;
    }

    .instructions-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .instructions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .instruction-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .instruction-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .instruction-text {
        color: rgba(255, 255, 255, 0.8);
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .metaverse-title {
            font-size: 2.5rem;
        }

        .unity-wrapper {
            padding: 1rem;
        }

        .controls-panel {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="metaverse-container">
    <div class="metaverse-header">
        <h1 class="metaverse-title">🌍 MÉTAVERSE CULTUREL AFRICAIN 🌍</h1>
        <p class="metaverse-description">
            Bienvenue dans une expérience immersive unique. Explorez le musée virtuel, 
            interagissez avec les œuvres d'art et découvrez les trésors culturels de l'Afrique.
        </p>
    </div>

    <div class="unity-wrapper">
        <div class="unity-container">
            <!-- Loading Screen -->
            <div class="loading-screen" id="loadingScreen">
                <div class="loader"></div>
                <div class="loading-text">Chargement du Métaverse...</div>
                <div class="loading-progress">
                    <div class="loading-progress-bar" id="progressBar"></div>
                </div>
            </div>

            <!-- Unity WebGL Canvas -->
            <canvas id="unity-canvas"></canvas>
        </div>

        <!-- Controls Panel -->
        <div class="controls-panel">
            <button class="control-btn" onclick="toggleFullscreen()">
                <i class="fas fa-expand"></i>
                <span>Plein Écran</span>
            </button>

            <button class="control-btn" onclick="toggleSound()">
                <i class="fas fa-volume-up" id="soundIcon"></i>
                <span>Son</span>
            </button>

            <button class="control-btn" onclick="resetView()">
                <i class="fas fa-redo"></i>
                <span>Réinitialiser</span>
            </button>

            <button class="control-btn" onclick="showHelp()">
                <i class="fas fa-question-circle"></i>
                <span>Aide</span>
            </button>
        </div>
    </div>

    <!-- Instructions Panel -->
    <div class="instructions-panel">
        <h3 class="instructions-title">🎮 Contrôles de Navigation</h3>
        <div class="instructions-grid">
            <div class="instruction-item">
                <div class="instruction-icon">⌨️</div>
                <div class="instruction-text">
                    <strong>ZQSD / Flèches</strong><br>
                    Déplacez-vous dans le musée
                </div>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon">🖱️</div>
                <div class="instruction-text">
                    <strong>Souris</strong><br>
                    Regardez autour de vous
                </div>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon">👆</div>
                <div class="instruction-text">
                    <strong>Clic Gauche</strong><br>
                    Interagir avec les objets
                </div>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon">🏃</div>
                <div class="instruction-text">
                    <strong>Shift</strong><br>
                    Courir
                </div>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon">🔍</div>
                <div class="instruction-text">
                    <strong>E</strong><br>
                    Examiner les œuvres
                </div>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon">📷</div>
                <div class="instruction-text">
                    <strong>P</strong><br>
                    Mode Photo
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Unity WebGL Configuration
    let unityInstance = null;
    let isSoundEnabled = true;

    // Simuler le chargement Unity
    // IMPORTANT: Remplacez cette simulation par votre vrai chargement Unity
    function loadUnityGame() {
        const progressBar = document.getElementById('progressBar');
        const loadingScreen = document.getElementById('loadingScreen');
        let progress = 0;

        const interval = setInterval(() => {
            progress += Math.random() * 10;
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                setTimeout(() => {
                    loadingScreen.classList.add('hidden');
                }, 500);
            }
            progressBar.style.width = progress + '%';
        }, 200);

        // REMPLACEZ CE CODE PAR VOTRE CHARGEMENT UNITY RÉEL:
        /*
        createUnityInstance(document.querySelector("#unity-canvas"), {
            dataUrl: "/unity/Build/YourGame.data",
            frameworkUrl: "/unity/Build/YourGame.framework.js",
            codeUrl: "/unity/Build/YourGame.wasm",
            streamingAssetsUrl: "/unity/StreamingAssets",
            companyName: "AYIRA",
            productName: "African Museum Metaverse",
            productVersion: "1.0",
        }, (progress) => {
            progressBar.style.width = (100 * progress) + '%';
        }).then((instance) => {
            unityInstance = instance;
            loadingScreen.classList.add('hidden');
        }).catch((message) => {
            console.error('Unity loading failed:', message);
            alert('Erreur de chargement du métaverse. Veuillez actualiser la page.');
        });
        */
    }

    // Plein écran
    function toggleFullscreen() {
        const canvas = document.getElementById('unity-canvas');
        if (!document.fullscreenElement) {
            canvas.requestFullscreen().catch(err => {
                alert('Impossible de passer en plein écran: ' + err.message);
            });
        } else {
            document.exitFullscreen();
        }
    }

    // Toggle son
    function toggleSound() {
        isSoundEnabled = !isSoundEnabled;
        const soundIcon = document.getElementById('soundIcon');
        
        if (isSoundEnabled) {
            soundIcon.className = 'fas fa-volume-up';
            // Si Unity: unityInstance.SendMessage('AudioManager', 'EnableSound');
        } else {
            soundIcon.className = 'fas fa-volume-mute';
            // Si Unity: unityInstance.SendMessage('AudioManager', 'DisableSound');
        }
    }

    // Réinitialiser la vue
    function resetView() {
        if (unityInstance) {
            // unityInstance.SendMessage('Player', 'ResetPosition');
        }
        alert('Position réinitialisée!');
    }

    // Afficher l'aide
    function showHelp() {
        alert('🎮 AIDE:\n\n' +
              '• ZQSD / Flèches: Se déplacer\n' +
              '• Souris: Regarder autour\n' +
              '• Clic Gauche: Interagir\n' +
              '• Shift: Courir\n' +
              '• E: Examiner\n' +
              '• P: Mode Photo\n\n' +
              'Explorez et profitez du musée virtuel!');
    }

    // Charger Unity au chargement de la page
    window.addEventListener('load', () => {
        loadUnityGame();
    });

    // Empêcher le menu contextuel sur le canvas
    document.getElementById('unity-canvas').addEventListener('contextmenu', (e) => {
        e.preventDefault();
    });
</script>
@endpush