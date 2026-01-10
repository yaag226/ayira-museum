@extends('layouts.app')

@section('title', $artwork['title'] . ' - AYIRA')

@push('styles')
<!-- ✅ REMPLACER TOUS LES STYLES INLINE PAR CE FICHIER CSS -->
<link rel="stylesheet" href="{{ asset('css/marketplace-detail.css') }}">
@endpush

@section('content')
<div class="detail-container">
    <!-- Back Button -->
    <a href="{{ route('marketplace.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Retour au Marketplace
    </a>

    <!-- Main Product Grid -->
    <div class="product-detail-grid">
        <!-- Visual Section (Images + 3D + Audio) -->
        <div class="visual-section">
            <!-- Main Viewer -->
            <div class="visual-container">
                <!-- Toggle 2D/3D si modèle 3D disponible -->
                @if(!empty($artwork['model_3d_glb']))
                <div class="view-toggle">
                    <button class="view-toggle-btn active" onclick="switchView('2d')" id="btn-2d">
                        <i class="fas fa-image"></i> Images
                    </button>
                    <button class="view-toggle-btn" onclick="switchView('3d')" id="btn-3d">
                        <i class="fas fa-cube"></i> 3D
                    </button>
                </div>
                @endif

                <!-- Vue 2D (Photos) -->
                <div class="main-viewer" id="photo-viewer">
                    <img src="{{ $artwork['main_image_url'] ?? 'https://via.placeholder.com/800x600?text=AYIRA' }}" 
                         alt="{{ $artwork['title'] }}" 
                         class="photo-view" 
                         id="main-image">
                </div>

                <!-- Vue 3D (Modèle GLB) -->
                @if(!empty($artwork['model_3d_glb']))
                <div class="model-3d-viewer" id="model-3d-viewer">
                    <!-- Le canvas Three.js sera inséré ici -->
                </div>
                @endif
            </div>

            <!-- Thumbnails Gallery -->
            @php
                $images = [];
                
                // Image principale
                if (!empty($artwork['main_image_url'])) {
                    $images[] = [
                        'url' => $artwork['main_image_url'],
                        'label' => 'Principale'
                    ];
                }
                
                // Image secondaire (thumbnail)
                if (!empty($artwork['thumbnail'])) {
                    $baseUrl = config('services.ayira_api.url');
                    $baseUrl = str_replace('/api', '', $baseUrl);
                    
                    $thumbnailUrl = $artwork['thumbnail'];
                    if (!str_starts_with($thumbnailUrl, 'http')) {
                        if (str_starts_with($thumbnailUrl, 'storage/')) {
                            $thumbnailUrl = $baseUrl . '/' . $thumbnailUrl;
                        } else {
                            $thumbnailUrl = $baseUrl . '/storage/' . $thumbnailUrl;
                        }
                    }
                    
                    $images[] = [
                        'url' => $thumbnailUrl,
                        'label' => 'Vue 2'
                    ];
                }
                
                // Autres médias (si disponibles)
                if (!empty($artwork['media']) && is_array($artwork['media'])) {
                    foreach ($artwork['media'] as $index => $media) {
                        if ($media['type'] === 'image') {
                            $mediaUrl = $media['file_path'];
                            if (!str_starts_with($mediaUrl, 'http')) {
                                $mediaUrl = $baseUrl . '/storage/' . $mediaUrl;
                            }
                            $images[] = [
                                'url' => $mediaUrl,
                                'label' => 'Vue ' . ($index + 3)
                            ];
                        }
                    }
                }
            @endphp

            @if(count($images) > 1)
            <div class="thumbnails-gallery">
                @foreach($images as $index => $image)
                <div class="thumbnail-item {{ $index === 0 ? 'active' : '' }}" 
                     onclick="changeImage('{{ $image['url'] }}', this)">
                    <img src="{{ $image['url'] }}" alt="{{ $image['label'] }}">
                    <div class="thumbnail-label">{{ $image['label'] }}</div>
                </div>
                @endforeach
                
                <!-- Thumbnail 3D -->
                @if(!empty($artwork['model_3d_glb']))
                <div class="thumbnail-item" onclick="switchView('3d')">
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(243, 156, 18, 0.1);">
                        <i class="fas fa-cube" style="font-size: 2rem; color: var(--ayira-orange);"></i>
                    </div>
                    <div class="thumbnail-label">Modèle 3D</div>
                </div>
                @endif
            </div>
            @endif

              <!-- ✅ SECTION AUDIO MULTILINGUE -->
            @php
                $audios = $artwork['audios'] ?? [];
                $languageNames = [
                    'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
                    'en' => ['name' => 'English', 'flag' => '🇬🇧'],
                    'moore' => ['name' => 'Mooré', 'flag' => '🇧🇫'],
                    'dioula' => ['name' => 'Dioula', 'flag' => '🇨🇮'],
                    'peulh' => ['name' => 'Peulh', 'flag' => '🇸🇳']
                ];
            @endphp

            @if(!empty($audios) && count($audios) > 0)
            <div class="audio-section">
                <div class="audio-header">
                    <i class="fas fa-volume-up"></i>
                    <span>Descriptions Audio Disponibles</span>
                </div>
                <div class="audio-languages">
                    @foreach($audios as $audio)
                        @php
                            $lang = $audio['language'] ?? 'fr';
                            $langInfo = $languageNames[$lang] ?? ['name' => ucfirst($lang), 'flag' => '🔊'];
                            $baseUrl = config('services.ayira_api.url', config('app.url'));
                            $baseUrl = str_replace('/api', '', $baseUrl);
                            
                            $audioUrl = $audio['audio_file'] ?? '';
                            if (!str_starts_with($audioUrl, 'http')) {
                                if (str_starts_with($audioUrl, 'storage/')) {
                                    $audioUrl = $baseUrl . '/' . $audioUrl;
                                } else {
                                    $audioUrl = $baseUrl . '/storage/' . $audioUrl;
                                }
                            }
                        @endphp
                        
                        <div class="audio-language-item">
                            <div class="audio-lang-header">
                                <div class="audio-lang-name">
                                    <span class="audio-lang-flag">{{ $langInfo['flag'] }}</span>
                                    <span>{{ $langInfo['name'] }}</span>
                                </div>
                                @if(!empty($audio['duration']))
                                <span class="audio-duration">
                                    {{ gmdate("i:s", $audio['duration']) }}
                                </span>
                                @endif
                            </div>
                            <audio class="audio-player" controls preload="metadata">
                                <source src="{{ $audioUrl }}" type="audio/mpeg">
                                Votre navigateur ne supporte pas la lecture audio.
                            </audio>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>


        <!-- Info Section -->
        <div class="info-section">
            <!-- Badge -->
            @if($artwork['is_featured'] ?? false)
            <span class="product-badge-detail">⭐ En Vedette</span>
            @elseif($artwork['is_on_promotion'] ?? false)
            <span class="product-badge-detail">🔥 Promotion</span>
            @elseif($artwork['is_free'] ?? false)
            <span class="product-badge-detail">🎁 Gratuit</span>
            @endif

            <!-- Title -->
            <h1 class="product-title-detail">{{ $artwork['title'] }}</h1>

            <!-- Category Badge -->
            <span class="category-badge">
                <i class="fas fa-tag"></i>
                {{ $artwork['category']['name'] ?? 'Art Africain' }}
            </span>

            <!-- Artist Card -->
            @php
                $artistName = $artwork['artist']['nom_complet'] ?? 
                             $artwork['artist']['name'] ?? 
                             $artwork['author_name'] ?? 
                             'Artiste Anonyme';
                
               // ✅ CORRECTION: Récupérer la vraie nationalité
    $artistCountry = $artwork['artist']['nationality'] ??  // PRIORITÉ 1
                    $artwork['artist']['pays'] ??          // PRIORITÉ 2
                    $artwork['artist']['country'] ??       // PRIORITÉ 3
                    $artwork['author_country'] ??          // PRIORITÉ 4
                    'Non spécifiée';                       // Par défaut
                
                $artistPhoto = $artwork['artist']['photo_url'] ?? 
                              $artwork['artist']['photo'] ?? 
                              null;
                
                $artistBio = $artwork['artist']['bio'] ?? 
                            $artwork['artist']['biography'] ?? 
                            null;
            @endphp

            @if(isset($artwork['artist']) || isset($artwork['author_name']))
            <div class="artist-card">
                @if($artistPhoto)
                <img src="{{ $artistPhoto }}" 
                     alt="{{ $artistName }}"
                     class="artist-avatar"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($artistName) }}&background=f39c12&color=fff&size=80'">
                @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($artistName) }}&background=f39c12&color=fff&size=80"
                     alt="{{ $artistName }}"
                     class="artist-avatar">
                @endif
                
                <div class="artist-info">
                    <h3>{{ $artistName }}</h3>
                    <p class="artist-country">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $artistCountry }}
                    </p>
                    @if($artistBio)
                    <p>{{ Str::limit($artistBio, 150) }}</p>
                    @endif
                </div>
            </div>
            @endif

                      {{-- PRIX --}}
            <div class="price-section">
                <div class="price-label">Prix</div>
                <div>
                    @if($artwork['is_free'] ?? false)
                        <span class="price-value" style="color: #4caf50;">Gratuit</span>
                    @else
                        <span class="price-value">{{ number_format($artwork['current_price'] ?? $artwork['price'], 0, ',', ' ') }}</span>
                        <span class="price-currency">FCFA</span>
                        
                        @if(($artwork['is_on_promotion'] ?? false) && isset($artwork['discount_percentage']) && $artwork['discount_percentage'] > 0)
                        <div style="margin-top: 0.5rem; color: var(--ayira-red); font-size: 0.9rem;">
                            <del>{{ number_format($artwork['price'], 0, ',', ' ') }} FCFA</del>
                            <span style="margin-left: 0.5rem; color: var(--gold);">
                                -{{ $artwork['discount_percentage'] }}%
                            </span>
                        </div>
                        @endif
                    @endif
                </div>
            </div>

          {{-- DESCRIPTION --}}
<div class="description-section">
    <h2 class="description-title">Description</h2>
    <div class="description-text">
        {!! nl2br(e($artwork['description'] ?? 'Œuvre d\'art africaine authentique.')) !!}
    </div>
</div>

{{-- SPÉCIFICATIONS --}}
<div class="specs-section">
    <h2 class="specs-title">Spécifications</h2>
    
    <div class="spec-item">
        <span class="spec-label">Type</span>
        <span class="spec-value">
            @switch($artwork['type'] ?? 'art')
                @case('digital') 🎨 Art Numérique @break
                @case('audio') 🎵 Œuvre Audio @break
                @case('video') 🎥 Vidéo @break
                @case('3d_model') 🎲 Modèle 3D @break
                @case('plastic') 🖼️ Arts Plastiques @break
                @default 🎨 Œuvre d'Art @break
            @endswitch
        </span>
    </div>
    
    <div class="spec-item">
        <span class="spec-label">Catégorie</span>
        <span class="spec-value">{{ $artwork['category']['name'] ?? 'Art' }}</span>
    </div>
    
    @if(isset($artwork['subcategory']) && $artwork['subcategory'])
    <div class="spec-item">
        <span class="spec-label">Sous-catégorie</span>
        <span class="spec-value">{{ $artwork['subcategory']['name'] }}</span>
    </div>
    @endif
    
    <div class="spec-item">
        <span class="spec-label">Disponibilité</span>
        <span class="spec-value">
            @if($artwork['is_available'] ?? true)
                <span style="color: #4caf50;">✓ En stock</span>
            @else
                <span style="color: #d32f2f;">✗ Indisponible</span>
            @endif
        </span>
    </div>
    
    <div class="spec-item">
        <span class="spec-label">Téléchargeable</span>
        <span class="spec-value">
            @if($artwork['is_downloadable'] ?? false)
                <span style="color: #4caf50;">✓ Oui</span>
            @else
                <span style="color: rgba(255, 255, 255, 0.5);">✗ Non</span>
            @endif
        </span>
    </div>
    
    <div class="spec-item">
        <span class="spec-label">Vues</span>
        <span class="spec-value">
            <i class="fas fa-eye" style="color: var(--ayira-orange); margin-right: 0.5rem;"></i>
            {{ number_format($artwork['views_count'] ?? 0) }}
        </span>
    </div>
    
    <div class="spec-item">
        <span class="spec-label">Likes</span>
        <span class="spec-value">
            <i class="fas fa-heart" style="color: #d32f2f; margin-right: 0.5rem;"></i>
            {{ number_format($artwork['likes_count'] ?? 0) }}
        </span>
    </div>

    <div class="spec-item">
        <span class="spec-label">Unity ID</span>
        <span class="spec-value">{{ $artwork['unity_id'] ?? 'N/A' }}</span>
    </div>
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
@php
    $hasAudioMedia = false;
    if (($artwork['type'] ?? '') === 'audio' && !empty($artwork['media']) && is_array($artwork['media'])) {
        foreach ($artwork['media'] as $media) {
            if (($media['type'] ?? '') === 'audio') {
                $hasAudioMedia = true;
                break;
            }
        }
    }
@endphp

@if($hasAudioMedia)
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
                    @php
                        $baseUrl = config('services.ayira_api.url', config('app.url'));
                        $baseUrl = str_replace('/api', '', $baseUrl);
                        
                        $videoUrl = $videoMedia['file_path'] ?? '';
                        if (!str_starts_with($videoUrl, 'http')) {
                            if (str_starts_with($videoUrl, 'storage/')) {
                                $videoUrl = $baseUrl . '/' . $videoUrl;
                            } elseif (str_starts_with($videoUrl, '/storage/')) {
                                $videoUrl = $baseUrl . $videoUrl;
                            } else {
                                $videoUrl = $baseUrl . '/storage/' . $videoUrl;
                            }
                        }
                    @endphp
                    <video id="videoPlayer" controls preload="metadata">
                        <source src="{{ $videoUrl }}" type="{{ $videoMedia['mime_type'] ?? 'video/mp4' }}">
                        <source src="{{ $videoUrl }}" type="video/webm">
                        <source src="{{ $videoUrl }}" type="video/ogg">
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

@php
    // Récupérer le fichier audio principal pour les œuvres de type "audio"
    $mainAudioFile = null;
    $audioArtwork = null;
    
    if (($artwork['type'] ?? '') === 'audio') {
        // Chercher dans les médias
        if (!empty($artwork['media']) && is_array($artwork['media'])) {
            foreach ($artwork['media'] as $media) {
                if ($media['type'] === 'audio') {
                    $mainAudioFile = $media;
                    break;
                }
            }
        }
        
        // Sinon, chercher dans les audios (premier audio trouvé)
        if (!$mainAudioFile && !empty($artwork['audios']) && is_array($artwork['audios'])) {
            $mainAudioFile = $artwork['audios'][0] ?? null;
        }
        
        // Récupérer l'artwork (image de couverture)
        if ($mainAudioFile) {
            $audioArtwork = $mainAudioFile['artwork_url'] ?? $mainAudioFile['artwork'] ?? $artwork['main_image_url'] ?? null;
            
            // Normaliser l'URL de l'artwork si nécessaire
            if ($audioArtwork && !str_starts_with($audioArtwork, 'http')) {
                $baseUrl = config('services.ayira_api.url', config('app.url'));
                $baseUrl = str_replace('/api', '', $baseUrl);
                
                if (str_starts_with($audioArtwork, 'storage/')) {
                    $audioArtwork = $baseUrl . '/' . $audioArtwork;
                } elseif (str_starts_with($audioArtwork, '/storage/')) {
                    $audioArtwork = $baseUrl . $audioArtwork;
                } else {
                    $audioArtwork = $baseUrl . '/storage/' . $audioArtwork;
                }
            }
        }
    }
@endphp

{{-- ✅ CORRECTION: MODALE AUDIO PREVIEW - Utilise artwork_media au lieu de artwork_audios --}}
@php
    // Récupérer TOUS les fichiers audio depuis artwork_media
    $audioMediaFiles = [];
    
    if (($artwork['type'] ?? '') === 'audio' && !empty($artwork['media']) && is_array($artwork['media'])) {
        foreach ($artwork['media'] as $media) {
            if (($media['type'] ?? '') === 'audio') {
                $audioMediaFiles[] = $media;
            }
        }
    }
    
    // Fallback: Si pas de média audio trouvé, essayer dans audios
    if (empty($audioMediaFiles) && !empty($artwork['audios']) && is_array($artwork['audios'])) {
        $audioMediaFiles = $artwork['audios'];
    }
@endphp

{{-- ✅ MODALE AUDIO PREVIEW --}}
@if(($artwork['type'] ?? '') === 'audio' && !empty($audioMediaFiles))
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
                @foreach($audioMediaFiles as $audio)
                <div class="audio-item">
                    <div class="audio-header-preview">
                        <span class="audio-language-badge">
                            @php
                                // Extraire la langue depuis le file_name ou file_path
                                $language = 'fr'; // Par défaut
                                $fileName = $audio['file_name'] ?? $audio['file_path'] ?? '';
                                
                                if (str_contains($fileName, '_fr') || str_contains($fileName, '/fr/')) {
                                    $language = 'fr';
                                } elseif (str_contains($fileName, '_en') || str_contains($fileName, '/en/')) {
                                    $language = 'en';
                                } elseif (str_contains($fileName, '_moore') || str_contains($fileName, '/moore/')) {
                                    $language = 'moore';
                                } elseif (str_contains($fileName, '_dioula') || str_contains($fileName, '/dioula/')) {
                                    $language = 'dioula';
                                } elseif (str_contains($fileName, '_peulh') || str_contains($fileName, '/peulh/')) {
                                    $language = 'peulh';
                                }
                                
                                // Si la langue est explicitement définie dans le média
                                if (isset($audio['language'])) {
                                    $language = $audio['language'];
                                }
                            @endphp
                            
                            @switch($language)
                                @case('fr') 🇫🇷 Français @break
                                @case('en') 🇬🇧 English @break
                                @case('moore') 🇧🇫 Mooré @break
                                @case('dioula') 🇨🇮 Dioula @break
                                @case('peulh') 🇸🇳 Peulh @break
                                @default 🔊 {{ ucfirst($language) }}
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
                            @php
                                $baseUrl = config('services.ayira_api.url', config('app.url'));
                                $baseUrl = str_replace('/api', '', $baseUrl);
                                
                                // Utiliser file_path pour artwork_media
                                $audioUrl = $audio['file_path'] ?? $audio['audio_file'] ?? '';
                                
                                if (!str_starts_with($audioUrl, 'http')) {
                                    if (str_starts_with($audioUrl, 'storage/')) {
                                        $audioUrl = $baseUrl . '/' . $audioUrl;
                                    } elseif (str_starts_with($audioUrl, '/storage/')) {
                                        $audioUrl = $baseUrl . $audioUrl;
                                    } else {
                                        $audioUrl = $baseUrl . '/storage/' . $audioUrl;
                                    }
                                }
                            @endphp
                            <source src="{{ $audioUrl }}" type="{{ $audio['mime_type'] ?? 'audio/mpeg' }}">
                            Votre navigateur ne supporte pas la lecture audio.
                        </audio>
                    </div>
                    
                    {{-- Afficher des infos supplémentaires si disponibles --}}
                    @if(!empty($audio['file_name']))
                    <div style="margin-top: 0.5rem; font-size: 0.85rem; color: rgba(255, 255, 255, 0.5);">
                        <i class="fas fa-file-audio"></i> {{ $audio['file_name'] }}
                    </div>
                    @endif
                    
                    @if(!empty($audio['file_size']))
                    <div style="margin-top: 0.25rem; font-size: 0.85rem; color: rgba(255, 255, 255, 0.5);">
                        <i class="fas fa-hdd"></i> {{ number_format($audio['file_size'] / 1024, 2) }} MB
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            <div class="preview-info">
                <p><strong>Note:</strong> Ces extraits vous permettent de découvrir l'œuvre. Pour accéder à l'intégralité en haute qualité et sans limitation, veuillez l'acheter.</p>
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
        </div>
    </div>

 {{-- OEUVRES SIMILAIRES --}}
    @if(!empty($similarArtworks) && count($similarArtworks) > 0)
    <div style="margin-top: 4rem;">
        <h2 style="font-family: 'Cinzel', serif; font-size: 2rem; color: var(--ayira-orange); margin-bottom: 2rem; text-align: center;">
            Œuvres Similaires
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            @foreach($similarArtworks as $similar)
            <div onclick="window.location.href='{{ route('marketplace.show', $similar['id']) }}'" 
                 style="cursor: pointer; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; overflow: hidden; transition: all 0.3s;">
                <img src="{{ $similar['main_image_url'] ?? $similar['main_image_url'] ?? 'https://via.placeholder.com/300x200' }}" 
                     alt="{{ $similar['title'] }}" 
                     style="width: 100%; height: 200px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/300x200?text={{ urlencode($similar['title']) }}'">
                <div style="padding: 1.5rem;">
                    <h3 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">{{ $similar['title'] }}</h3>
                    <p style="color: var(--ayira-orange); font-size: 0.9rem; margin-bottom: 0.25rem;">
                        {{ $similar['author_name'] ?? 'Artiste' }}
                    </p>
                    <p style="color: rgba(255, 255, 255, 0.6); font-size: 0.9rem;">
                        @if($similar['is_free'] ?? false)
                            <span style="color: #4caf50; font-weight: bold;">Gratuit</span>
                        @else
                            {{ number_format($similar['current_price'] ?? $similar['price'], 0, ',', ' ') }} FCFA
                        @endif
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Ajouter au panier
function addToCart(artworkId) {
    const btn = document.getElementById('addCartBtn');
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
            btn.innerHTML = '<i class="fas fa-check"></i> <span>Ajouté!</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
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
                if (confirm('Vous devez Ãªtre connectÃ© pour liker. Se connecter maintenant ?')) {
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
    console.log('🔄 Switching to view:', view);
    
    const photoViewer = document.getElementById('photo-viewer');
    const model3dViewer = document.getElementById('model-3d-viewer');
    const btn2d = document.getElementById('btn-2d');
    const btn3d = document.getElementById('btn-3d');
    
    if (view === '2d') {
        if (photoViewer) photoViewer.style.display = 'flex';
        if (model3dViewer) model3dViewer.style.display = 'none';
        if (btn2d) btn2d.classList.add('active');
        if (btn3d) btn3d.classList.remove('active');
        console.log('✅ Switched to 2D view');
    } else if (view === '3d') {
        if (photoViewer) photoViewer.style.display = 'none';
        if (model3dViewer) model3dViewer.style.display = 'block';
        if (btn2d) btn2d.classList.remove('active');
        if (btn3d) btn3d.classList.add('active');
        
        console.log('✅ Switched to 3D view');
        
        // Init 3D if not already done
        if (!window.threeDInitialized) {
            console.log('🎬 Initializing 3D viewer for the first time...');
            init3DViewer();
        } else {
            console.log('ℹ️  3D viewer already initialized');
        }
    }
}

// ✅ INIT 3D VIEWER
let scene, camera, renderer, controls, model;
window.threeDInitialized = false;

function init3DViewer() {
    @if(!empty($artwork['model_3d_glb']))
    console.log('🎲 Initializing 3D Viewer...');
    window.threeDInitialized = true;
    
    const container = document.getElementById('model-3d-viewer');
    if (!container) {
        console.error('❌ Container model-3d-viewer not found');
        return;
    }
    
    const width = container.clientWidth;
    const height = container.clientHeight;
    
    console.log('📐 Container size:', width, 'x', height);
    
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
    
    // ✅ CONSTRUCTION CORRECTE DE L'URL
    const baseUrl = '{{ config("services.ayira_api.url", config("app.url")) }}'.replace('/api', '');
    let modelPath = '{{ $artwork["model_3d_glb"] }}';
    
    console.log('🔗 Base URL:', baseUrl);
    console.log('📁 Model path from DB:', modelPath);
    
    // Construire l'URL complète du modèle
    let modelUrl;
    
    if (modelPath.startsWith('http://') || modelPath.startsWith('https://')) {
        // URL complète déjà fournie
        modelUrl = modelPath;
    } else if (modelPath.startsWith('storage/')) {
        // Chemin commence par storage/
        modelUrl = baseUrl + '/' + modelPath;
    } else if (modelPath.startsWith('/storage/')) {
        // Chemin commence par /storage/
        modelUrl = baseUrl + modelPath;
    } else {
        // Chemin sans storage/ (ex: artworks/3d-models/fichier.glb)
        modelUrl = baseUrl + '/storage/' + modelPath;
    }
    
    console.log('🎯 Final model URL:', modelUrl);
    
    // Vérifier que THREE.GLTFLoader existe
    if (typeof THREE.GLTFLoader === 'undefined') {
        console.error('❌ THREE.GLTFLoader is not loaded!');
        console.error('Make sure the GLTFLoader script is included before this code');
        return;
    }
    
    // Load GLB Model
    const loader = new THREE.GLTFLoader();
    
    console.log('⏳ Loading 3D model...');
    
    loader.load(
        modelUrl,
        function (gltf) {
            console.log('✅ 3D model loaded successfully!');
            model = gltf.scene;
            
            // Center and scale model
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const scale = 2 / maxDim;
            
            console.log('📦 Model size:', size);
            console.log('📏 Scale factor:', scale);
            
            model.scale.multiplyScalar(scale);
            model.position.sub(center.multiplyScalar(scale));
            
            scene.add(model);
            animate();
            
            console.log('🎨 3D scene ready!');
        },
        function (xhr) {
            const percentComplete = (xhr.loaded / xhr.total * 100).toFixed(2);
            console.log('📊 Loading progress:', percentComplete + '%');
        },
        function (error) {
            console.error('❌ Error loading 3D model:', error);
            console.error('URL attempted:', modelUrl);
            console.error('Error details:', error.message);
            
            // Afficher un message d'erreur à l'utilisateur
            const container = document.getElementById('model-3d-viewer');
            if (container) {
                container.innerHTML = `
                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #F39C12; text-align: center; padding: 2rem;">
                        <div>
                            <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                            <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">Impossible de charger le modèle 3D</p>
                            <p style="font-size: 0.9rem; opacity: 0.7;">Vérifiez que le fichier existe et est accessible</p>
                        </div>
                    </div>
                `;
            }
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
    
    @else
    console.warn('⚠️ No 3D model assigned to this artwork');
    @endif
}

// ✅ FONCTION POUR TESTER L'URL DU MODÈLE
function test3DModelUrl() {
    @if(!empty($artwork['model_3d_glb']))
    const baseUrl = '{{ config("services.ayira_api.url", config("app.url")) }}'.replace('/api', '');
    let modelPath = '{{ $artwork["model_3d_glb"] }}';
    
    let modelUrl;
    if (modelPath.startsWith('http://') || modelPath.startsWith('https://')) {
        modelUrl = modelPath;
    } else if (modelPath.startsWith('storage/')) {
        modelUrl = baseUrl + '/' + modelPath;
    } else if (modelPath.startsWith('/storage/')) {
        modelUrl = baseUrl + modelPath;
    } else {
        modelUrl = baseUrl + '/storage/' + modelPath;
    }
    
    console.log('🧪 Testing 3D model URL...');
    console.log('URL:', modelUrl);
    
    fetch(modelUrl, { method: 'HEAD' })
        .then(response => {
            if (response.ok) {
                console.log('✅ Model file is accessible!');
                console.log('File size:', response.headers.get('Content-Length'), 'bytes');
                console.log('Content type:', response.headers.get('Content-Type'));
            } else {
                console.error('❌ Model file not accessible');
                console.error('Status:', response.status, response.statusText);
            }
        })
        .catch(error => {
            console.error('❌ Error testing model URL:', error);
        });
    @endif
}

// Appeler le test au chargement de la page
console.log('🎬 Page loaded, 3D viewer ready');
test3DModelUrl();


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


// ✅ NOTIFICATIONS
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : type === 'warning' ? '#f39c12' : '#3498db'};
        color: white;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        z-index: 99999;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
document.head.appendChild(style);

// ✅ TÉLÉCHARGER
function downloadArtwork(artworkId) {
    fetch(`/marketplace/artworks/${artworkId}/download`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const link = document.createElement('a');
            link.href = data.download_url;
            link.download = data.filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } else {
            showNotification('❌ ' + (data.message || 'Erreur'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('❌ Erreur lors du téléchargement', 'error');
    });
}

console.log('✅ All functions loaded');
</script>
@endpush