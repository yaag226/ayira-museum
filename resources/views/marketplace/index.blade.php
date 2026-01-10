@extends('layouts.app')

@section('title', 'AYIRA - Marketplace des Arts')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/marketplace-common.css') }}">
@endpush

@section('content')
<div class="marketplace-container">
    {{-- HEADER --}}
    <div class="marketplace-header">
        <h1 class="marketplace-title">Marketplace Africaine</h1>
        <p class="marketplace-subtitle">Découvrez l'authenticité de l'art africain</p>
    </div>

    {{-- FILTERS --}}
    <div class="filters-section">
        <a href="{{ route('marketplace.index') }}" 
           class="filter-btn {{ !request()->has('category') ? 'active' : '' }}">
            Toutes
        </a>
        @foreach($categories ?? [] as $category)
        <a href="{{ route('marketplace.index', ['category' => $category['id']]) }}" 
           class="filter-btn {{ request('category') == $category['id'] ? 'active' : '' }}">
            {{ $category['name'] }}
        </a>
        @endforeach
    </div>

    {{-- PRODUCTS GRID --}}
    <div class="products-grid">
        @forelse($artworks as $artwork)
        <div class="product-card" onclick="window.location='{{ route('marketplace.show', $artwork['id']) }}'">
            <div class="product-image">
                @if(!empty($artwork['main_image_url']))
                    <img src="{{ $artwork['main_image_url'] }}" 
                         alt="{{ $artwork['title'] ?? 'Œuvre' }}"
                         onerror="this.parentElement.innerHTML='<div class=\'image-error\'>Image non disponible</div>'">
                @else
                    <div class="image-error">Image non disponible</div>
                @endif
                
                @if($artwork['is_free'] ?? false)
                    <span class="product-badge" style="background: linear-gradient(135deg, #27ae60, #2ecc71);">Gratuit</span>
                @elseif($artwork['is_on_promotion'] ?? false)
                    <span class="product-badge" style="background: linear-gradient(135deg, #e74c3c, #c0392b); top: 1rem; right: 1rem;">
                        -{{ $artwork['discount_percentage'] ?? 0 }}%
                    </span>
                @endif
                
                @if($artwork['is_featured'] ?? false)
                    <span class="product-badge" style="background: linear-gradient(135deg, #f39c12, #e67e22); top: 1rem; left: 1rem; right: auto;">
                        ⭐ Vedette
                    </span>
                @endif
            </div>
            
            <div class="product-info">
                <div class="product-category">{{ $artwork['category_name'] ?? 'Art' }}</div>
                <h3 class="product-title">{{ $artwork['title'] ?? 'Sans titre' }}</h3>
                <p class="product-artist">Artisan: {{ $artwork['author_name'] ?? 'Artiste Anonyme' }}</p>
                <p class="product-description">
                    {{ Str::limit($artwork['description'] ?? 'Œuvre d\'art africaine authentique', 120) }}
                </p>
                
                <div class="product-footer">
                    <span class="product-price {{ ($artwork['is_free'] ?? false) ? 'free' : '' }}">
                        @if($artwork['is_free'] ?? false)
                            Gratuit
                        @else
                            {{ number_format($artwork['current_price'] ?? $artwork['price'] ?? 0, 0, ',', ' ') }}
                            <span class="product-currency">FCFA</span>
                        @endif
                    </span>
                    
                    @if($artwork['is_free'] ?? false)
                        <a href="{{ route('marketplace.show', $artwork['id']) }}" 
                           class="view-btn"
                           onclick="event.stopPropagation();">
                            <i class="fas fa-eye"></i>
                            <span>Voir</span>
                        </a>
                    @else
                        <button class="add-to-cart-btn" 
                                data-artwork-id="{{ $artwork['id'] }}"
                                onclick="event.stopPropagation(); addToCart({{ $artwork['id'] }}, this)">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Ajouter</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="no-artworks-container">
            <i class="fas fa-box-open"></i>
            <p>Aucune œuvre trouvée</p>
        </div>
        @endforelse
    </div>
</div>

{{-- ✅ MODAL DE CONNEXION --}}
<div class="ayira-modal-overlay" id="loginModal">
    <div class="ayira-modal" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeLoginModal()">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="modal-icon">
            <i class="fas fa-lock"></i>
        </div>
        
        <h2 class="modal-title">Connexion requise</h2>
        
        <p class="modal-message">
            Vous devez être connecté pour ajouter des articles au panier.<br>
            <strong>Voulez-vous vous connecter maintenant ?</strong>
        </p>
        
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-secondary" onclick="closeLoginModal()">
                <i class="fas fa-times"></i>
                Annuler
            </button>
            <button class="modal-btn modal-btn-primary" onclick="redirectToLogin()">
                <i class="fas fa-sign-in-alt"></i>
                Se connecter
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
console.log('🚀 Marketplace Script Loaded');

const isAuthenticated = {{ auth()->check() || session('api_token') ? 'true' : 'false' }};
console.log('🔐 Is Authenticated:', isAuthenticated);

async function addToCart(artworkId, buttonElement) {
    console.log('🛒 Adding to cart:', artworkId);
    
    if (!isAuthenticated) {
        console.warn('⚠️ User not authenticated, showing modal');
        showLoginModal();
        return;
    }
    
    const btn = buttonElement;
    if (!btn) {
        console.error('❌ Button not found');
        return;
    }
    
    btn.disabled = true;
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Ajout...</span>';
    
    try {
        const response = await fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                artwork_id: artworkId,
                quantity: 1
            })
        });
        
        console.log('📥 Response status:', response.status);
        
        if (response.status === 401 || response.status === 403) {
            btn.disabled = false;
            btn.innerHTML = originalContent;
            showLoginModal();
            return;
        }
        
        const data = await response.json();
        console.log('📊 Response data:', data);
        
        btn.disabled = false;
        
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> <span>Ajouté!</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            updateCartCount(data.cart_count || 0);
            showNotification('✅ Produit ajouté au panier !', 'success');
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = '';
            }, 2000);
        } else {
            btn.innerHTML = originalContent;
            showNotification('❌ ' + (data.message || 'Erreur'), 'error');
        }
        
    } catch (error) {
        console.error('💥 Fetch error:', error);
        btn.disabled = false;
        btn.innerHTML = originalContent;
        showNotification('❌ Erreur: ' + error.message, 'error');
    }
}

function showLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function redirectToLogin() {
    window.location.href = '{{ route('login') }}';
}

function updateCartCount(count) {
    const badges = document.querySelectorAll('.cart-badge, .cart-count, [data-cart-count]');
    badges.forEach(badge => {
        if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `ayira-toast ${type}`;
    notification.innerHTML = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLoginModal();
});

document.getElementById('loginModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'loginModal') closeLoginModal();
});

console.log('✅ All functions loaded');
</script>
@endpush