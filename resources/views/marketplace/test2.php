@extends('layouts.app')

@section('title', $artwork['title'] . ' - AYIRA')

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

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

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

    .artist-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }

    .artist-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--ayira-orange);
    }

    .artist-info {
        flex: 1;
    }

    .artist-name {
        font-size: 1.3rem;
        color: var(--ayira-orange);
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .artist-origin {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .artist-bio {
        margin-top: 0.75rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.6;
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

    .description-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .description-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
    }

    .description-text {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
        font-size: 1.05rem;
    }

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
        text-decoration: none;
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

    .btn-download {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .btn-download:hover {
        box-shadow: 0 10px 30px rgba(46, 204, 113, 0.4);
    }

    /* ✅ NOUVEAUX STYLES POUR LES BOUTONS DE PREVIEW */
    .btn-preview {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
        border: none;
        color: white;
    }

    .btn-preview:hover {
        background: linear-gradient(135deg, #8e44ad, #732d91);
        box-shadow: 0 10px 30px rgba(142, 68, 173, 0.4);
    }

    .btn-preview i {
        font-size: 1.2rem;
    }

    /* ✅ STYLES POUR LA MODALE DE PREVIEW */
    .media-preview-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 10000;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(10px);
        animation: fadeIn 0.3s ease-out;
    }

    .media-preview-modal.active {
        display: flex;
    }

    .preview-content {
        position: relative;
        width: 90%;
        max-width: 1200px;
        max-height: 90vh;
        background: rgba(26, 26, 26, 0.95);
        border-radius: 20px;
        border: 2px solid rgba(243, 156, 18, 0.3);
        padding: 2rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: slideUp 0.4s ease-out;
    }

    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .preview-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--ayira-orange);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .preview-title i {
        font-size: 1.5rem;
    }

    .close-preview {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .close-preview:hover {
        background: rgba(243, 156, 18, 0.2);
        transform: rotate(90deg);
    }

    .preview-body {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* Styles pour les vidéos */
    .video-preview-container {
        position: relative;
        width: 100%;
        max-height: 600px;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
    }

    .video-preview-container video {
        width: 100%;
        height: auto;
        max-height: 600px;
        display: block;
    }

    /* Styles pour les audios */
    .audio-preview-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .audio-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
    }

    .audio-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .audio-language-badge {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    .audio-duration {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .audio-player-wrapper {
        background: rgba(0, 0, 0, 0.3);
        padding: 1rem;
        border-radius: 8px;
    }

    .audio-player-wrapper audio {
        width: 100%;
        height: 54px;
        border-radius: 8px;
    }

    /* Custom audio player styling */
    audio::-webkit-media-controls-panel {
        background: rgba(243, 156, 18, 0.1);
    }

    audio::-webkit-media-controls-play-button {
        background-color: var(--ayira-orange);
        border-radius: 50%;
    }

    .preview-info {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
    }

    .preview-info strong {
        color: var(--ayira-orange);
    }

    .preview-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .btn-preview-action {
        flex: 1;
        padding: 1rem 2rem;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-preview-purchase {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
    }

    .btn-preview-purchase:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Responsive pour la modale */
    @media (max-width: 768px) {
        .preview-content {
            width: 95%;
            padding: 1.5rem;
            max-height: 95vh;
            overflow-y: auto;
        }

        .preview-title {
            font-size: 1.3rem;
        }

        .video-preview-container {
            max-height: 400px;
        }

        .preview-actions {
            flex-direction: column;
        }
    }

    .similar-section {
        margin-top: 4rem;
    }

    .similar-title {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
        text-align: center;
    }

    .similar-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .view-toggle {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .view-btn {
        flex: 1;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: rgba(255, 255, 255, 0.6);
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .view-btn.active {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-color: transparent;
        color: white;
    }

    .view-btn:hover:not(.active) {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    .thumbnails-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .thumbnail-item {
        aspect-ratio: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .thumbnail-item:hover {
        border-color: var(--ayira-orange);
        transform: scale(1.05);
    }

    .thumbnail-item.active {
        border-color: var(--ayira-orange);
        box-shadow: 0 0 20px rgba(243, 156, 18, 0.5);
    }

    .thumbnail-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #model-3d-viewer {
        display: none;
        width: 100%;
        height: 100%;
        position: relative;
    }

    #photo-viewer {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    @media (max-width: 1200px) {
        .product-detail-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .visual-section {
            position: relative;
            top: 0;
        }

        .visual-container {
            height: 500px;
        }
    }

    @media (max-width: 768px) {
        .product-title-detail {
            font-size: 2rem;
        }

        .price-value {
            font-size: 2rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
        }

        .visual-container {
            height: 400px;
        }

        .thumbnails-grid {
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        }





 /* ✅ STYLES POUR LES BOUTONS DE PREVIEW */
    .btn-preview {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
        border: none;
        color: white;
    }

    .btn-preview:hover {
        background: linear-gradient(135deg, #8e44ad, #732d91);
        box-shadow: 0 10px 30px rgba(142, 68, 173, 0.4);
    }

    .btn-preview i {
        font-size: 1.2rem;
    }

    /* ✅ MODALE DE PREVIEW */
    .media-preview-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 10000;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(10px);
        animation: fadeIn 0.3s ease-out;
    }

    .media-preview-modal.active {
        display: flex;
    }

    .preview-content {
        position: relative;
        width: 90%;
        max-width: 1200px;
        max-height: 90vh;
        background: rgba(26, 26, 26, 0.95);
        border-radius: 20px;
        border: 2px solid rgba(243, 156, 18, 0.3);
        padding: 2rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: slideUp 0.4s ease-out;
    }

    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .preview-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--ayira-orange);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .preview-title i {
        font-size: 1.5rem;
    }

    .close-preview {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .close-preview:hover {
        background: rgba(243, 156, 18, 0.2);
        transform: rotate(90deg);
    }

    .preview-body {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* Vidéos */
    .video-preview-container {
        position: relative;
        width: 100%;
        max-height: 600px;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
    }

    .video-preview-container video {
        width: 100%;
        height: auto;
        max-height: 600px;
        display: block;
    }

    /* Audios */
    .audio-preview-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .audio-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
    }

    .audio-header-preview {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .audio-language-badge {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    .audio-duration-preview {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .audio-player-wrapper {
        background: rgba(0, 0, 0, 0.3);
        padding: 1rem;
        border-radius: 8px;
    }

    .audio-player-wrapper audio {
        width: 100%;
        height: 54px;
        border-radius: 8px;
    }

    .preview-info {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.6;
    }

    .preview-info strong {
        color: var(--ayira-orange);
    }

    .preview-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .btn-preview-action {
        flex: 1;
        padding: 1rem 2rem;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-preview-purchase {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
    }

    .btn-preview-purchase:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .preview-content {
            width: 95%;
            padding: 1.5rem;
            max-height: 95vh;
            overflow-y: auto;
        }

        .preview-title {
            font-size: 1.3rem;
        }

        .video-preview-container {
            max-height: 400px;
        }

        .preview-actions {
            flex-direction: column;
        }
    }







    }
</style>
@endpush

@section('content')
<div class="detail-container">
    <!-- Bouton retour -->
    <a href="{{ route('marketplace.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Retour à la galerie</span>
    </a>

    <div class="product-detail-grid">
        <!-- Section visuelle -->
        <div class="visual-section">
            <div class="visual-container">
                <!-- Vue 2D par défaut -->
                <div id="photo-viewer">
                    <img 
                        id="main-image"
                        src="{{ $artwork['main_image_url'] ?? 'https://via.placeholder.com/800x600?text=AYIRA' }}" 
                        alt="{{ $artwork['title'] }}"
                        class="photo-view"
                    >
                </div>

                <!-- Vue 3D (si disponible) -->
                @if(!empty($artwork['model_3d_glb']))
                <div id="model-3d-viewer"></div>
                @endif
            </div>

            <!-- Toggle 2D/3D -->
            @if(!empty($artwork['model_3d_glb']))
            <div class="view-toggle">
                <button id="btn-2d" class="view-btn active" onclick="switchView('2d')">
                    <i class="fas fa-image"></i> Vue 2D
                </button>
                <button id="btn-3d" class="view-btn" onclick="switchView('3d')">
                    <i class="fas fa-cube"></i> Vue 3D
                </button>
            </div>
            @endif

            <!-- Miniatures (si plusieurs médias) -->
            @if(!empty($artwork['media']) && count($artwork['media']) > 0)
            <div class="thumbnails-grid">
                @foreach($artwork['media'] as $index => $media)
                    @if($media['type'] === 'image')
                    <div class="thumbnail-item {{ $index === 0 ? 'active' : '' }}" 
                         onclick="changeImage('{{ $media['file_path'] }}', this)">
                        <img src="{{ $media['file_path'] }}" alt="Miniature {{ $index + 1 }}">
                    </div>
                    @endif
                @endforeach
            </div>
            @endif
        </div>

        <!-- Section informations -->
        <div class="info-section">
            <!-- Badge du type -->
            <span class="product-badge-detail">
                @switch($artwork['type'] ?? 'digital')
                    @case('plastic') Arts Plastiques @break
                    @case('digital') Art Numérique @break
                    @case('audio') Œuvre Audio @break
                    @case('video') Vidéo @break
                    @case('3d_model') Modèle 3D @break
                    @default Art Numérique
                @endswitch
            </span>

            <!-- Titre -->
            <h1 class="product-title-detail">{{ $artwork['title'] }}</h1>

            <!-- Carte artiste -->
            <div class="artist-card">
                <img 
                    src="{{ $artwork['author_photo'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($artwork['author_name'] ?? 'Artiste') . '&size=80&background=F39C12&color=fff' }}" 
                    alt="{{ $artwork['author_name'] ?? 'Artiste' }}"
                    class="artist-photo"
                >
                <div class="artist-info">
                    <div class="artist-name">{{ $artwork['author_name'] ?? 'Artiste Anonyme' }}</div>
                    @if(!empty($artwork['author_country']))
                    <div class="artist-origin">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $artwork['author_country'] }}
                    </div>
                    @endif
                    @if(!empty($artwork['author_bio']))
                    <div class="artist-bio">{{ Str::limit($artwork['author_bio'], 150) }}</div>
                    @endif
                </div>
            </div>

            <!-- Prix -->
            <div class="price-section">
                <div class="price-label">Prix</div>
                <div class="price-value">
                    @if($artwork['is_free'])
                        <span style="color: #27ae60;">GRATUIT</span>
                    @else
                        {{ number_format($artwork['current_price'] ?? 0, 0, ',', ' ') }}
                        <span class="price-currency">FCFA</span>
                    @endif
                </div>
                
                @if(isset($artwork['is_on_promotion']) && $artwork['is_on_promotion'] && $artwork['discount_percentage'] > 0)
                <div style="margin-top: 1rem;">
                    <span style="color: rgba(255,255,255,0.5); text-decoration: line-through; font-size: 1.2rem;">
                        {{ number_format($artwork['price'], 0, ',', ' ') }} FCFA
                    </span>
                    <span style="background: #27ae60; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; margin-left: 1rem; font-weight: 600;">
                        -{{ $artwork['discount_percentage'] }}%
                    </span>
                </div>
                @endif
            </div>

            <!-- Description -->
            <div class="description-section">
                <h2 class="description-title">Description</h2>
                <p class="description-text">{{ $artwork['description'] ?? 'Aucune description disponible.' }}</p>
            </div>

            <!-- Spécifications -->
            <div class="specs-section">
                <h2 class="specs-title">Caractéristiques</h2>
                <div class="spec-item">
                    <span class="spec-label">Catégorie</span>
                    <span class="spec-value">{{ $artwork['category_name'] ?? 'Art' }}</span>
                </div>
                <div class="spec-item">
                    <span class="spec-label">Type</span>
                    <span class="spec-value">
                        @switch($artwork['type'] ?? 'digital')
                            @case('plastic') Arts Plastiques @break
                            @case('digital') Art Numérique @break
                            @case('audio') Œuvre Audio @break
                            @case('video') Vidéo @break
                            @case('3d_model') Modèle 3D @break
                            @default Art Numérique
                        @endswitch
                    </span>
                </div>
                @if(isset($artwork['likes_count']))
                <div class="spec-item">
                    <span class="spec-label">Likes</span>
                    <span class="spec-value">{{ number_format($artwork['likes_count'], 0, ',', ' ') }}</span>
                </div>
                @endif
                @if(isset($artwork['views_count']))
                <div class="spec-item">
                    <span class="spec-label">Vues</span>
                    <span class="spec-value">{{ number_format($artwork['views_count'], 0, ',', ' ') }}</span>
                </div>
                @endif
            </div>

        {{-- BOUTONS D'ACTION --}}
<div class="action-buttons">
    {{-- ✅ BOUTON PREVIEW VIDÉO --}}
    @if(($artwork['type'] ?? '') === 'video' && !empty($artwork['media']))
        @php
            $videoMedia = collect($artwork['media'])->firstWhere('type', 'video');
        @endphp
        @if($videoMedia)
        <button class="btn-secondary btn-preview" onclick="openVideoPreview()">
            <i class="fas fa-play-circle"></i>
            <span>Voir un extrait</span>
        </button>
        @endif
    @endif

    {{-- ✅ BOUTON PREVIEW AUDIO --}}
    @if(($artwork['type'] ?? '') === 'audio' && !empty($artwork['audios']) && count($artwork['audios']) > 0)
    <button class="btn-secondary btn-preview" onclick="openAudioPreview()">
        <i class="fas fa-headphones"></i>
        <span>Écouter un extrait</span>
    </button>
    @endif

    {{-- ✅ LOGIQUE: Gratuit = SEULEMENT télécharger, Payant = panier --}}
    @if($artwork['is_free'] ?? false)
        {{-- Si gratuit et téléchargeable: SEULEMENT le bouton télécharger --}}
        @if($artwork['is_downloadable'] ?? false)
        <a href="{{ route('downloads.show', $artwork['id']) }}" class="btn-primary btn-download">
            <i class="fas fa-download"></i>
            <span>Télécharger Gratuitement</span>
        </a>
        @else
        <button class="btn-primary" style="opacity: 0.6; cursor: not-allowed;" disabled>
            <i class="fas fa-info-circle"></i>
            <span>Gratuit - Non téléchargeable</span>
        </button>
        @endif
    @else
        {{-- Si payant: bouton panier --}}
        @if($artwork['is_available'] ?? true)
        <button class="btn-primary" onclick="addToCart({{ $artwork['id'] }})" id="addCartBtn">
            <i class="fas fa-shopping-cart"></i>
            <span>Ajouter au panier</span>
        </button>
        @else
        <button class="btn-primary" disabled style="opacity: 0.5; cursor: not-allowed;">
            <i class="fas fa-ban"></i>
            <span>Indisponible</span>
        </button>
        @endif
    @endif
    
    {{-- Bouton Like --}}
    <button class="btn-secondary" onclick="toggleLike({{ $artwork['id'] }})" id="likeBtn">
        <i class="fas fa-heart {{ ($artwork['is_liked'] ?? false) ? '' : 'far' }}" 
           style="{{ ($artwork['is_liked'] ?? false) ? 'color: #d32f2f;' : '' }}"></i>
        <span>{{ ($artwork['is_liked'] ?? false) ? 'Liké' : 'Liker' }}</span>
    </button>
</div>

                @if(isset($artwork['is_downloadable']) && $artwork['is_downloadable'])
                    <a href="{{ route('downloads.show', $artwork['id']) }}" class="btn-secondary btn-download">
                        <i class="fas fa-download"></i>
                        <span>Télécharger</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

      {{-- ✅ MODALE VIDEO PREVIEW --}}
    @if(($artwork['type'] ?? '') === 'video' && !empty($artwork['media']))
        @php
            $videoMedia = collect($artwork['media'])->firstWhere('type', 'video');
        @endphp
        @if($videoMedia)
        <div id="videoPreviewModal" class="media-preview-modal">
            <div class="preview-content">
                <div class="preview-header">
                    <div class="preview-title">
                        <i class="fas fa-play-circle"></i>
                        <span>Aperçu Vidéo</span>
                    </div>
                    <button class="close-preview" onclick="closeVideoPreview()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="preview-body">
                    <div class="video-preview-container">
                        <video id="videoPlayer" controls>
                            <source src="{{ $videoMedia['file_path'] }}" type="{{ $videoMedia['mime_type'] ?? 'video/mp4' }}">
                            Votre navigateur ne supporte pas la lecture vidéo.
                        </video>
                    </div>
                    <div class="preview-info">
                        <p><strong>Note:</strong> Ceci est un aperçu de l'œuvre. Pour accéder à la version complète en haute qualité, veuillez l'acheter.</p>
                    </div>
                    @if(!($artwork['is_free'] ?? false))
                    <div class="preview-actions">
                        <button class="btn-preview-action btn-preview-purchase" onclick="closeVideoPreview(); addToCart({{ $artwork['id'] }})">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Acheter maintenant</span>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    @endif

    {{-- ✅ MODALE AUDIO PREVIEW --}}
    @if(($artwork['type'] ?? '') === 'audio' && !empty($artwork['audios']))
    <div id="audioPreviewModal" class="media-preview-modal">
        <div class="preview-content">
            <div class="preview-header">
                <div class="preview-title">
                    <i class="fas fa-headphones"></i>
                    <span>Aperçu Audio</span>
                </div>
                <button class="close-preview" onclick="closeAudioPreview()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="preview-body">
                <div class="audio-preview-container">
                    @foreach($artwork['audios'] as $audio)
                    <div class="audio-item">
                        <div class="audio-header-preview">
                            <span class="audio-language-badge">
                                @switch($audio['language'])
                                    @case('fr') Français @break
                                    @case('en') English @break
                                    @case('moore') Mooré @break
                                    @case('dioula') Dioula @break
                                    @case('peulh') Peulh @break
                                    @default {{ $audio['language'] }}
                                @endswitch
                            </span>
                            @if(!empty($audio['duration']))
                            <span class="audio-duration-preview">
                                <i class="far fa-clock"></i>
                                {{ gmdate('i:s', $audio['duration']) }}
                            </span>
                            @endif
                        </div>
                        <div class="audio-player-wrapper">
                            <audio controls preload="metadata">
                                <source src="{{ $audio['audio_file'] }}" type="audio/mpeg">
                                Votre navigateur ne supporte pas la lecture audio.
                            </audio>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="preview-info">
                    <p><strong>Note:</strong> Ces extraits vous permettent de découvrir l'œuvre. Pour accéder à l'intégralité en haute qualité, veuillez l'acheter.</p>
                </div>
                @if(!($artwork['is_free'] ?? false))
                <div class="preview-actions">
                    <button class="btn-preview-action btn-preview-purchase" onclick="closeAudioPreview(); addToCart({{ $artwork['id'] }})">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Acheter maintenant</span>
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Œuvres similaires -->
    @if(!empty($similarArtworks) && count($similarArtworks) > 0)
    <div class="similar-section">
        <h2 class="similar-title">Œuvres Similaires</h2>
        <div class="similar-grid">
            @foreach($similarArtworks as $similar)
            <a href="{{ route('marketplace.show', $similar['id']) }}" class="product-card">
                <div class="product-image-container">
                    <img src="{{ $similar['main_image_url'] ?? 'https://via.placeholder.com/400x280?text=AYIRA' }}" 
                         alt="{{ $similar['title'] }}" 
                         class="product-image">
                    @if(isset($similar['is_on_promotion']) && $similar['is_on_promotion'])
                    <span class="promo-badge">-{{ $similar['discount_percentage'] ?? 0 }}%</span>
                    @endif
                </div>
                <div class="product-info">
                    <h3 class="product-title">{{ $similar['title'] }}</h3>
                    <p class="product-artist">{{ $similar['author_name'] ?? 'Artiste' }}</p>
                    <div class="product-footer">
                        <span class="product-price">
                            {{ number_format($similar['current_price'] ?? 0, 0, ',', ' ') }} FCFA
                        </span>
                        <div class="product-stats">
                            <span><i class="fas fa-heart"></i> {{ $similar['likes_count'] ?? 0 }}</span>
                            <span><i class="fas fa-eye"></i> {{ $similar['views_count'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<!-- Three.js pour le viewer 3D -->
@if(!empty($artwork['model_3d_glb']))
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
@endif

<script>
// Ajouter au panier
function addToCart(artworkId) {
    const btn = event.currentTarget;
    const originalContent = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Ajout...</span>';
    
    fetch('{{ route('cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            artwork_id: artworkId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> <span>Ajouté !</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            showNotification('✅ Œuvre ajoutée au panier !', 'success');
            
            setTimeout(() => {
                btn.style.background = '';
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }, 2000);
        } else {
            btn.disabled = false;
            btn.innerHTML = originalContent;
            
            if (data.message && data.message.includes('connecter')) {
                if (confirm('Vous devez être connecté pour ajouter au panier. Se connecter maintenant ?')) {
                    window.location.href = '{{ route('login') }}';
                }
            } else {
                alert(data.message || 'Erreur lors de l\'ajout au panier');
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        btn.disabled = false;
        btn.innerHTML = originalContent;
        alert('Erreur lors de l\'ajout au panier');
    });
}

// Toggle Like
function toggleLike(artworkId) {
    const btn = document.getElementById('likeBtn');
    const icon = btn.querySelector('i');
    const text = btn.querySelector('span');
    
    fetch('{{ route('marketplace.like', $artwork['id']) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.data.is_liked) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#d32f2f';
                text.textContent = 'Liké';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '';
                text.textContent = 'Liker';
            }
        } else {
            if (data.message && data.message.includes('connecter')) {
                if (confirm('Vous devez être connecté pour liker. Se connecter maintenant ?')) {
                    window.location.href = '{{ route('login') }}';
                }
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}
console.log('🚀 AYIRA Artwork Detail Loaded');

// ✅ CHANGER D'IMAGE
function changeImage(imageUrl, thumbnailElement) {
    const mainImage = document.getElementById('main-image');
    if (mainImage) {
        mainImage.src = imageUrl;
    }
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-item').forEach(thumb => {
        thumb.classList.remove('active');
    });
    if (thumbnailElement) {
        thumbnailElement.classList.add('active');
    }
    
    // Switch to 2D view
    switchView('2d');
}

// ✅ SWITCH ENTRE 2D/3D
function switchView(view) {
    const photoViewer = document.getElementById('photo-viewer');
    const model3dViewer = document.getElementById('model-3d-viewer');
    const btn2d = document.getElementById('btn-2d');
    const btn3d = document.getElementById('btn-3d');
    
    if (view === '2d') {
        if (photoViewer) photoViewer.style.display = 'flex';
        if (model3dViewer) model3dViewer.style.display = 'none';
        if (btn2d) btn2d.classList.add('active');
        if (btn3d) btn3d.classList.remove('active');
    } else if (view === '3d') {
        if (photoViewer) photoViewer.style.display = 'none';
        if (model3dViewer) model3dViewer.style.display = 'block';
        if (btn2d) btn2d.classList.remove('active');
        if (btn3d) btn3d.classList.add('active');
        
        // Init 3D if not already done
        if (!window.threeDInitialized) {
            init3DViewer();
        }
    }
}

// ✅ INIT 3D VIEWER
let scene, camera, renderer, controls, model;
window.threeDInitialized = false;

function init3DViewer() {
    @if(!empty($artwork['model_3d_glb']))
    window.threeDInitialized = true;
    
    const container = document.getElementById('model-3d-viewer');
    const width = container.clientWidth;
    const height = container.clientHeight;
    
    // Scene
    scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0a0a0a);
    
    // Camera
    camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
    camera.position.set(0, 0, 5);
    
    // Renderer
    renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(width, height);
    renderer.shadowMap.enabled = true;
    container.appendChild(renderer.domElement);
    
    // Lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(5, 10, 7.5);
    directionalLight.castShadow = true;
    scene.add(directionalLight);
    
    const pointLight = new THREE.PointLight(0xF39C12, 0.5);
    pointLight.position.set(-5, 5, -5);
    scene.add(pointLight);
    
    // Controls
    controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.autoRotate = true;
    controls.autoRotateSpeed = 2;
    
    // Load GLB Model
    const baseUrl = '{{ config('services.ayira_api.url', config('app.url')) }}'.replace('/api', '');
    let modelUrl = '{{ $artwork['model_3d_glb'] }}';
    
    if (!modelUrl.startsWith('http')) {
        if (modelUrl.startsWith('storage/')) {
            modelUrl = baseUrl + '/' + modelUrl;
        } else {
            modelUrl = baseUrl + '/storage/' + modelUrl;
        }
    }
    
    const loader = new THREE.GLTFLoader();
    loader.load(
        modelUrl,
        function (gltf) {
            model = gltf.scene;
            
            // Center and scale model
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const scale = 2 / maxDim;
            
            model.scale.multiplyScalar(scale);
            model.position.sub(center.multiplyScalar(scale));
            
            scene.add(model);
            animate();
        },
        function (xhr) {
            console.log((xhr.loaded / xhr.total * 100) + '% loaded');
        },
        function (error) {
            console.error('Error loading 3D model:', error);
        }
    );
    
    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    
    // Handle resize
    window.addEventListener('resize', function() {
        const width = container.clientWidth;
        const height = container.clientHeight;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
    });
    @endif
}

// Ouvrir la preview vidéo
function openVideoPreview() {
    const modal = document.getElementById('videoPreviewModal');
    const video = document.getElementById('videoPlayer');
    
    if (modal && video) {
        modal.classList.add('active');
        video.currentTime = 0;
        document.body.style.overflow = 'hidden';
    }
}

// Fermer la preview vidéo
function closeVideoPreview() {
    const modal = document.getElementById('videoPreviewModal');
    const video = document.getElementById('videoPlayer');
    
    if (modal && video) {
        video.pause();
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Ouvrir la preview audio
function openAudioPreview() {
    const modal = document.getElementById('audioPreviewModal');
    
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Fermer la preview audio
function closeAudioPreview() {
    const modal = document.getElementById('audioPreviewModal');
    
    if (modal) {
        const audioPlayers = modal.querySelectorAll('audio');
        audioPlayers.forEach(player => {
            player.pause();
            player.currentTime = 0;
        });
        
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Fermer avec Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeVideoPreview();
        closeAudioPreview();
    }
});

// Fermer en cliquant sur le fond
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('media-preview-modal')) {
        closeVideoPreview();
        closeAudioPreview();
    }
});

console.log('✅ All functions loaded including media preview');




</script>
@endpush