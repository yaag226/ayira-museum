@extends('layouts.app')

@section('title', ($tour['title'] ?? 'Visite Virtuelle') . ' - Viewer VR')

@push('styles')
<style>
    body {
        overflow: hidden;
    }
    
    .vr-viewer-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: #000;
        z-index: 9999;
    }
    
    .vr-controls {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10000;
        display: flex;
        gap: 1rem;
        background: rgba(0, 0, 0, 0.8);
        padding: 1rem 2rem;
        border-radius: 50px;
        backdrop-filter: blur(10px);
    }
    
    .vr-control-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid var(--ayira-orange);
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1.2rem;
    }
    
    .vr-control-btn:hover {
        background: var(--ayira-orange);
        transform: scale(1.1);
    }
    
    .vr-control-btn.active {
        background: var(--ayira-orange);
    }
    
    .vr-exit-btn {
        position: absolute;
        top: 2rem;
        right: 2rem;
        z-index: 10001;
        background: rgba(255, 0, 0, 0.8);
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        font-size: 1.1rem;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .vr-exit-btn:hover {
        background: rgba(255, 0, 0, 1);
        transform: scale(1.05);
    }
    
    .vr-info-panel {
        position: absolute;
        top: 2rem;
        left: 2rem;
        z-index: 10001;
        background: rgba(0, 0, 0, 0.8);
        padding: 1.5rem;
        border-radius: 15px;
        max-width: 300px;
        backdrop-filter: blur(10px);
    }
    
    .vr-info-title {
        font-family: 'Cinzel', serif;
        color: var(--ayira-orange);
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }
    
    .vr-info-text {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    #panorama-viewer {
        width: 100%;
        height: 100%;
    }
    
    .vr-iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10002;
    }
    
    .loading-spinner {
        width: 80px;
        height: 80px;
        border: 5px solid rgba(243, 156, 18, 0.3);
        border-top-color: var(--ayira-orange);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .loading-text {
        color: var(--ayira-orange);
        margin-top: 2rem;
        font-size: 1.2rem;
    }
    
    .vr-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1a1a1a, #0a0a0a);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.6);
    }
    
    .vr-placeholder-icon {
        font-size: 8rem;
        margin-bottom: 2rem;
        opacity: 0.5;
    }
    
    .vr-placeholder-text {
        font-size: 1.5rem;
        text-align: center;
        max-width: 600px;
        padding: 0 2rem;
    }
</style>
@endpush

@section('content')
<div class="vr-viewer-container">
    <!-- Exit Button -->
    <a href="{{ route('virtual-tours.show', $tour['id']) }}" class="vr-exit-btn">
        <i class="fas fa-times"></i> Quitter la Visite
    </a>
    
    <!-- Info Panel -->
    <div class="vr-info-panel">
        <div class="vr-info-title">{{ $tour['title'] }}</div>
        @if(!empty($tour['description']))
            <div class="vr-info-text">{{ Str::limit($tour['description'], 100) }}</div>
        @endif
    </div>
    
    <!-- VR Viewer -->
    <div id="panorama-viewer">
        @if(!empty($tour['vr_project_url']))
            <!-- Loading Overlay -->
            <div class="loading-overlay" id="loadingOverlay">
                <div class="loading-spinner"></div>
                <div class="loading-text">Chargement de la visite virtuelle...</div>
            </div>
            
            <!-- Affichage du projet VR décompressé dans une iframe -->
            <iframe 
                class="vr-iframe" 
                src="{{ $tour['vr_project_url'] }}" 
                allowfullscreen
                allow="xr-spatial-tracking; gyroscope; accelerometer"
                onload="document.getElementById('loadingOverlay').style.display='none'">
            </iframe>
            
        @elseif(!empty($tour['tour_file_url']))
            <!-- Loading Overlay -->
            <div class="loading-overlay" id="loadingOverlay">
                <div class="loading-spinner"></div>
                <div class="loading-text">Chargement de la visite virtuelle...</div>
            </div>
            
            <!-- Affichage du fichier 360 simple -->
            <div id="simple360Viewer"></div>
            
        @else
            <!-- Placeholder si pas de contenu VR -->
            <div class="vr-placeholder">
                <div class="vr-placeholder-icon">🛕</div>
                <div class="vr-placeholder-text">
                    Cette visite virtuelle sera bientôt disponible.<br>
                    Le contenu VR est en cours de préparation.
                </div>
            </div>
        @endif
    </div>
    
    <!-- Controls -->
    @if(!empty($tour['vr_project_url']) || !empty($tour['tour_file_url']))
        <div class="vr-controls">
            <button class="vr-control-btn" id="fullscreenBtn" title="Plein écran">
                <i class="fas fa-expand"></i>
            </button>
            <button class="vr-control-btn" id="infoBtn" title="Informations">
                <i class="fas fa-info-circle"></i>
            </button>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tourData = @json($tour);
    
    const fullscreenBtn = document.getElementById('fullscreenBtn');
    const infoBtn = document.getElementById('infoBtn');
    
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                this.querySelector('i').className = 'fas fa-compress';
            } else {
                document.exitFullscreen();
                this.querySelector('i').className = 'fas fa-expand';
            }
        });
    }
    
    if (infoBtn) {
        infoBtn.addEventListener('click', function() {
            const infoPanel = document.querySelector('.vr-info-panel');
            if (infoPanel) {
                infoPanel.style.display = infoPanel.style.display === 'none' ? 'block' : 'none';
            }
        });
    }
    
    // Gestion du clavier
    document.addEventListener('keydown', function(e) {
        switch(e.key) {
            case 'Escape':
                window.location.href = "{{ route('virtual-tours.show', $tour['id']) }}";
                break;
            case 'f':
            case 'F':
                if (fullscreenBtn) fullscreenBtn.click();
                break;
        }
    });
    
    console.log('🥽 VR Viewer initialized for:', tourData.title);
});
</script>
@endpush
@endsection