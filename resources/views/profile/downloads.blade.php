@extends('layouts.app')

@section('title', 'AYIRA - Mes Téléchargements')

@push('styles')
<style>
    .downloads-container {
        padding: 4rem 2rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .downloads-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .downloads-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .downloads-subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
    }

    /* Stats Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s;
    }

    .stat-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-4px);
    }

    .stat-icon {
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .stat-value {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
    }

    /* Filters */
    .filters-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-label {
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
    }

    .filter-select {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        border: 1px solid rgba(243, 156, 18, 0.3);
        background: rgba(26, 26, 26, 0.5);
        color: white;
        cursor: pointer;
        transition: all 0.3s;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--ayira-orange);
    }

    /* Downloads Grid */
    .downloads-grid {
        display: grid;
        gap: 1.5rem;
    }

    .download-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        gap: 1.5rem;
        align-items: center;
        transition: all 0.3s;
    }

    .download-card:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--ayira-orange);
        transform: translateY(-2px);
    }

    .download-thumbnail {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid var(--ayira-orange);
        flex-shrink: 0;
    }

    .download-info {
        flex: 1;
        min-width: 0;
    }

    .download-title {
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        color: white;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .download-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .meta-item {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .download-date {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
    }

    .download-type-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .type-music {
        background: rgba(156, 39, 176, 0.2);
        color: #ba68c8;
    }

    .type-video {
        background: rgba(244, 67, 54, 0.2);
        color: #ef5350;
    }

    .type-ebook {
        background: rgba(33, 150, 243, 0.2);
        color: #42a5f5;
    }

    .type-audio {
        background: rgba(255, 152, 0, 0.2);
        color: #ffa726;
    }

    .download-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .action-btn {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-download {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
    }

    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
    }

    .btn-view {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border: 1px solid rgba(243, 156, 18, 0.3);
    }

    .btn-view:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    /* Empty State */
    .empty-state {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-icon {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 1rem;
    }

    .empty-text {
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .empty-action {
        display: inline-block;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .empty-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5);
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .page-link {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        text-decoration: none;
        transition: all 0.3s;
    }

    .page-link:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    .page-link.active {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-color: transparent;
    }

    @media (max-width: 768px) {
        .downloads-container {
            padding: 2rem 1rem;
        }

        .downloads-title {
            font-size: 2rem;
        }

        .download-card {
            flex-direction: column;
            text-align: center;
        }

        .download-thumbnail {
            width: 100%;
            height: 200px;
        }

        .download-meta {
            justify-content: center;
        }

        .download-actions {
            width: 100%;
        }

        .action-btn {
            width: 100%;
        }

        .filters-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-select {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="downloads-container">
    <div class="downloads-header">
        <h1 class="downloads-title">📥 Mes Téléchargements</h1>
        <p class="downloads-subtitle">Accédez à toutes vos œuvres téléchargées</p>
    </div>

    {{-- Statistiques --}}
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-download"></i></div>
            <div class="stat-value">{{ $totalDownloads ?? 0 }}</div>
            <div class="stat-label">Téléchargements totaux</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-music"></i></div>
            <div class="stat-value">{{ $downloadsByType['music'] ?? 0 }}</div>
            <div class="stat-label">Musiques</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-video"></i></div>
            <div class="stat-value">{{ $downloadsByType['video'] ?? 0 }}</div>
            <div class="stat-label">Vidéos</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-book"></i></div>
            <div class="stat-value">{{ $downloadsByType['ebook'] ?? 0 }}</div>
            <div class="stat-label">eBooks</div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="filters-section">
        <span class="filter-label">Filtrer par :</span>
        
        <select class="filter-select" id="typeFilter" onchange="filterDownloads()">
            <option value="">Tous les types</option>
            <option value="music">Musique</option>
            <option value="video">Vidéo</option>
            <option value="ebook">eBook</option>
            <option value="audio">Audio</option>
        </select>

        <select class="filter-select" id="sortFilter" onchange="filterDownloads()">
            <option value="recent">Plus récents</option>
            <option value="oldest">Plus anciens</option>
            <option value="title">Titre (A-Z)</option>
        </select>
    </div>

    {{-- Liste des téléchargements --}}
    @if(!empty($downloads) && count($downloads) > 0)
    <div class="downloads-grid" id="downloadsGrid">
        @foreach($downloads as $download)
        <div class="download-card" data-type="{{ $download['type'] }}" data-date="{{ $download['downloaded_at'] }}">
            <img src="{{ $download['artwork']['main_image_url'] ?? $download['artwork']['main_image'] ?? 'https://via.placeholder.com/120' }}" 
                 alt="{{ $download['artwork']['title'] }}"
                 class="download-thumbnail">
            
            <div class="download-info">
                <h3 class="download-title">{{ $download['artwork']['title'] }}</h3>
                
                <div class="download-meta">
                    <span class="meta-item">
                        <i class="fas fa-user"></i>
                        {{ $download['artwork']['author_name'] ?? 'Inconnu' }}
                    </span>
                    
                    <span class="download-type-badge type-{{ $download['type'] }}">
                        {{ ucfirst($download['type']) }}
                    </span>
                    
                    @if(isset($download['file_count']))
                    <span class="meta-item">
                        <i class="fas fa-file"></i>
                        {{ $download['file_count'] }} fichier{{ $download['file_count'] > 1 ? 's' : '' }}
                    </span>
                    @endif
                </div>
                
                <div class="download-date">
                    <i class="far fa-clock"></i>
                    Téléchargé le {{ \Carbon\Carbon::parse($download['downloaded_at'])->format('d/m/Y à H:i') }}
                </div>
            </div>
            
            <div class="download-actions">
                <a href="{{ route('downloads.show', $download['artwork']['id']) }}" 
                   class="action-btn btn-download">
                    <i class="fas fa-download"></i>
                    <span>Télécharger</span>
                </a>
                
                <a href="{{ route('marketplace.show', $download['artwork']['id']) }}" 
                   class="action-btn btn-view">
                    <i class="fas fa-eye"></i>
                    <span>Voir l'œuvre</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if(isset($pagination) && $pagination['total_pages'] > 1)
    <div class="pagination">
        @if($pagination['current_page'] > 1)
        <a href="?page={{ $pagination['current_page'] - 1 }}" class="page-link">
            <i class="fas fa-chevron-left"></i>
        </a>
        @endif

        @for($i = 1; $i <= $pagination['total_pages']; $i++)
        <a href="?page={{ $i }}" 
           class="page-link {{ $i == $pagination['current_page'] ? 'active' : '' }}">
            {{ $i }}
        </a>
        @endfor

        @if($pagination['current_page'] < $pagination['total_pages'])
        <a href="?page={{ $pagination['current_page'] + 1 }}" class="page-link">
            <i class="fas fa-chevron-right"></i>
        </a>
        @endif
    </div>
    @endif

    @else
    {{-- Empty State --}}
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-folder-open"></i>
        </div>
        <h2 class="empty-title">Aucun téléchargement</h2>
        <p class="empty-text">
            Vous n'avez pas encore téléchargé d'œuvres.<br>
            Explorez notre marketplace pour découvrir des créations uniques !
        </p>
        <a href="{{ route('marketplace.index') }}" class="empty-action">
            <i class="fas fa-shopping-bag"></i>
            Explorer le Marketplace
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function filterDownloads() {
    const typeFilter = document.getElementById('typeFilter').value;
    const sortFilter = document.getElementById('sortFilter').value;
    const cards = Array.from(document.querySelectorAll('.download-card'));
    
    // Filtrer par type
    cards.forEach(card => {
        const cardType = card.getAttribute('data-type');
        if (typeFilter === '' || cardType === typeFilter) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Trier
    const grid = document.getElementById('downloadsGrid');
    const visibleCards = cards.filter(card => card.style.display !== 'none');
    
    visibleCards.sort((a, b) => {
        if (sortFilter === 'recent') {
            return new Date(b.getAttribute('data-date')) - new Date(a.getAttribute('data-date'));
        } else if (sortFilter === 'oldest') {
            return new Date(a.getAttribute('data-date')) - new Date(b.getAttribute('data-date'));
        } else if (sortFilter === 'title') {
            const titleA = a.querySelector('.download-title').textContent;
            const titleB = b.querySelector('.download-title').textContent;
            return titleA.localeCompare(titleB);
        }
    });
    
    // Réorganiser
    visibleCards.forEach(card => grid.appendChild(card));
}

// Animation d'entrée pour les cartes
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.download-card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.4s ease-out';
            
            requestAnimationFrame(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            });
        }, index * 50);
    });
});
</script>
@endpush