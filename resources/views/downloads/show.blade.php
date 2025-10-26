@extends('layouts.app')

@section('title', 'Téléchargement - ' . $artwork['title'])

@push('styles')
<style>
    .download-container {
        min-height: 100vh;
        padding: 2rem 1rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .download-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .download-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .artwork-preview {
        display: flex;
        gap: 2rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 3rem;
    }

    .artwork-image {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid var(--ayira-orange);
    }

    .artwork-details {
        flex: 1;
        color: white;
    }

    .artwork-details h2 {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .artwork-details p {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 0.5rem;
    }

    .download-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .file-list {
        display: grid;
        gap: 1rem;
    }

    .file-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }

    .file-item:hover {
        background: rgba(243, 156, 18, 0.05);
        border-color: rgba(243, 156, 18, 0.3);
        transform: translateX(5px);
    }

    .file-info {
        flex: 1;
        color: white;
    }

    .file-name {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .file-meta {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        display: flex;
        gap: 1rem;
    }

    .btn-download-file {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-download-file:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(46, 204, 113, 0.4);
    }

    .btn-download-file:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-download-all {
        width: 100%;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1.5rem;
        border-radius: 12px;
        cursor: pointer;
        font-size: 1.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        transition: all 0.3s ease;
        margin-top: 2rem;
    }

    .btn-download-all:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.4);
    }

    .btn-download-all:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .alert {
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .alert-success {
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid rgba(76, 175, 80, 0.3);
        color: #4caf50;
    }

    .alert-warning {
        background: rgba(255, 152, 0, 0.1);
        border: 1px solid rgba(255, 152, 0, 0.3);
        color: #ff9800;
    }

    .alert-error {
        background: rgba(244, 67, 54, 0.1);
        border: 1px solid rgba(244, 67, 54, 0.3);
        color: #f44336;
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .loading-overlay.active {
        display: flex;
    }

    .loading-content {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 3rem;
        border-radius: 16px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(243, 156, 18, 0.2);
        border-top-color: var(--ayira-orange);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 1.5rem;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .artwork-preview {
            flex-direction: column;
            text-align: center;
        }

        .artwork-image {
            margin: 0 auto;
        }

        .file-item {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .file-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="download-container">
    {{-- Header --}}
    <div class="download-header">
        <h1 class="download-title">
            <i class="fas fa-download"></i>
            Téléchargement
        </h1>
        <p style="color: rgba(255, 255, 255, 0.7); font-size: 1.1rem;">
            Téléchargez vos fichiers en toute sécurité
        </p>
    </div>

    {{-- Aperçu de l'œuvre --}}
    <div class="artwork-preview">
        <img 
            src="{{ $artwork['main_image_url'] ?? 'https://via.placeholder.com/200' }}" 
            alt="{{ $artwork['title'] }}"
            class="artwork-image"
            onerror="this.src='https://via.placeholder.com/200?text=AYIRA'"
        >
        <div class="artwork-details">
            <h2>{{ $artwork['title'] }}</h2>
            <p><strong>Artiste:</strong> {{ $artwork['author_name'] ?? 'Artiste Anonyme' }}</p>
            <p><strong>Type:</strong> 
                @switch($artwork['type'] ?? 'art')
                    @case('digital') 🎨 Art Numérique @break
                    @case('audio') 🎵 Œuvre Audio @break
                    @case('video') 🎥 Vidéo @break
                    @case('3d_model') 🎲 Modèle 3D @break
                    @default 🎨 Œuvre d'Art @break
                @endswitch
            </p>
            <p><strong>Catégorie:</strong> {{ $artwork['category']['name'] ?? 'Art' }}</p>
        </div>
    </div>

    {{-- Messages d'alerte --}}
    @if(!$downloadInfo['can_download'])
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Téléchargement non autorisé</strong>
                <p style="margin-top: 0.5rem; font-size: 0.95rem;">
                    {{ $downloadInfo['message'] ?? 'Vous n\'êtes pas autorisé à télécharger cette œuvre.' }}
                </p>
                @if($downloadInfo['reason'])
                    <p style="margin-top: 0.25rem; font-size: 0.9rem; opacity: 0.8;">
                        Raison: {{ $downloadInfo['reason'] }}
                    </p>
                @endif
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('marketplace.show', $artwork['id']) }}" 
               style="display: inline-flex; align-items: center; gap: 0.75rem; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i>
                <span>Retour à l'œuvre</span>
            </a>
        </div>
    @else
        <div class="alert alert-success">
            <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Téléchargement autorisé</strong>
                <p style="margin-top: 0.5rem; font-size: 0.95rem;">
                    {{ $downloadInfo['message'] ?? 'Vous pouvez télécharger les fichiers ci-dessous.' }}
                </p>
            </div>
        </div>

        {{-- Section des fichiers --}}
        <div class="download-section">
            <h3 class="section-title">
                <i class="fas fa-file-archive"></i>
                Fichiers disponibles ({{ count($downloadInfo['files']) }})
            </h3>

            @if(empty($downloadInfo['files']))
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
                    <p>Aucun fichier disponible pour cette œuvre.</p>
                </div>
            @else
                <div class="file-list">
                    @foreach($downloadInfo['files'] as $file)
                    <div class="file-item">
                        <div class="file-info">
                            <div class="file-name">
                                <i class="fas fa-file" style="color: var(--ayira-orange); margin-right: 0.5rem;"></i>
                                {{ $file['name'] }}
                            </div>
                            <div class="file-meta">
                                @if(isset($file['type']))
                                <span><i class="fas fa-tag"></i> {{ strtoupper($file['type']) }}</span>
                                @endif
                                @if(isset($file['size_human']))
                                <span><i class="fas fa-hdd"></i> {{ $file['size_human'] }}</span>
                                @endif
                                @if(isset($file['language']))
                                <span><i class="fas fa-language"></i> {{ $file['language'] }}</span>
                                @endif
                            </div>
                        </div>
                        <button 
                            class="btn-download-file" 
                            onclick="downloadFile('{{ $file['url'] }}', '{{ $file['name'] }}')"
                            data-filename="{{ $file['name'] }}"
                        >
                            <i class="fas fa-download"></i>
                            <span>Télécharger</span>
                        </button>
                    </div>
                    @endforeach
                </div>

                {{-- Bouton télécharger tout --}}
                @if(count($downloadInfo['files']) > 1)
                <button 
                    class="btn-download-all" 
                    onclick="downloadAllFiles()"
                    id="downloadAllBtn"
                >
                    <i class="fas fa-file-archive"></i>
                    <span>Télécharger tout en ZIP ({{ count($downloadInfo['files']) }} fichiers)</span>
                </button>
                @endif
            @endif
        </div>

        {{-- Informations supplémentaires --}}
        <div class="alert" style="background: rgba(33, 150, 243, 0.1); border-color: rgba(33, 150, 243, 0.3); color: #2196f3;">
            <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Informations importantes</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.5rem; font-size: 0.95rem; opacity: 0.9;">
                    <li>Les fichiers sont téléchargés directement dans votre navigateur</li>
                    <li>La vitesse de téléchargement dépend de votre connexion internet</li>
                    <li>Assurez-vous d'avoir suffisamment d'espace de stockage</li>
                    <li>Les téléchargements sont sécurisés et confidentiels</li>
                </ul>
            </div>
        </div>
    @endif
</div>

{{-- Loading Overlay --}}
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <div class="spinner"></div>
        <h3 style="color: white; font-size: 1.3rem; margin-bottom: 0.5rem;">
            Téléchargement en cours...
        </h3>
        <p style="color: rgba(255, 255, 255, 0.7);" id="loadingMessage">
            Préparation des fichiers
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
/**
 * Télécharger un fichier individuel
 */
function downloadFile(fileUrl, fileName) {
    showLoading('Téléchargement de ' + fileName);
    
    // Créer un lien temporaire pour déclencher le téléchargement
    const link = document.createElement('a');
    link.href = fileUrl;
    link.download = fileName;
    link.style.display = 'none';
    document.body.appendChild(link);
    
    // Déclencher le téléchargement
    link.click();
    
    // Nettoyer
    setTimeout(() => {
        document.body.removeChild(link);
        hideLoading();
        showSuccess('Téléchargement démarré : ' + fileName);
    }, 1000);
}

/**
 * Télécharger tous les fichiers en ZIP
 */
function downloadAllFiles() {
    const btn = document.getElementById('downloadAllBtn');
    const originalHTML = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Création du ZIP...</span>';
    
    showLoading('Création du fichier ZIP en cours...');
    
    // URL de téléchargement ZIP
    const zipUrl = '{{ route("downloads.zip", $artwork["id"]) }}';
    
    // Créer un lien temporaire
    const link = document.createElement('a');
    link.href = zipUrl;
    link.style.display = 'none';
    document.body.appendChild(link);
    
    // Déclencher le téléchargement
    link.click();
    
    // Nettoyer et réactiver le bouton après un délai
    setTimeout(() => {
        document.body.removeChild(link);
        hideLoading();
        btn.disabled = false;
        btn.innerHTML = originalHTML;
        showSuccess('Téléchargement ZIP démarré !');
    }, 2000);
}

/**
 * Afficher le loader
 */
function showLoading(message = 'Chargement...') {
    const overlay = document.getElementById('loadingOverlay');
    const messageEl = document.getElementById('loadingMessage');
    messageEl.textContent = message;
    overlay.classList.add('active');
}

/**
 * Masquer le loader
 */
function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.remove('active');
}

/**
 * Afficher un message de succès
 */
function showSuccess(message) {
    // Créer une notification temporaire
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideIn 0.3s ease;
    `;
    notification.innerHTML = `
        <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Supprimer après 3 secondes
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Ajouter les animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
@endpush