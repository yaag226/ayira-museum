@extends('layouts.app')

@section('title', 'AYIRA - Marketplace des Arts')

@push('styles')
<style>
    .marketplace-container {
        padding: 4rem 3rem;
        max-width: 1600px;
        margin: 0 auto;
    }

    .marketplace-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .marketplace-title {
        font-family: 'Cinzel', serif;
        font-size: 3.5rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .marketplace-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.6);
        font-weight: 400;
    }

    .filters-section {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 4rem;
    }

    .filter-btn {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(243, 156, 18, 0.2);
        color: rgba(255, 255, 255, 0.8);
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
        font-weight: 500;
        letter-spacing: 0.3px;
        text-decoration: none;
        display: inline-block;
    }

    .filter-btn:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
        color: var(--ayira-orange);
        transform: translateY(-2px);
    }

    .filter-btn.active {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-color: transparent;
        color: var(--white);
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2.5rem;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUpProduct 0.6s ease-out forwards;
    }

    @keyframes fadeInUpProduct {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(243, 156, 18, 0.3);
        background: rgba(255, 255, 255, 0.04);
    }

    .product-image {
        width: 100%;
        height: 280px;
        position: relative;
        overflow: hidden;
        background: #0a0a0a;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.08);
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 2;
    }

    .product-info {
        padding: 1.75rem;
    }

    .product-category {
        font-size: 0.8rem;
        color: var(--ayira-orange);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.75rem;
        font-weight: 600;
    }

    .product-title {
        font-family: 'Cinzel', serif;
        font-size: 1.4rem;
        color: var(--white);
        margin-bottom: 0.5rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .product-artist {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 1rem;
        font-weight: 400;
    }

    .product-description {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .product-price {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--gold);
        font-family: 'Cinzel', serif;
    }

    .product-price.free {
        color: #27ae60;
    }

    .product-currency {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        margin-left: 0.3rem;
    }

    .add-to-cart-btn {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: var(--white);
        border: none;
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .add-to-cart-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Bouton VOIR pour les œuvres gratuites */
    .view-btn {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: var(--white);
        border: none;
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .view-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
    }

    .image-error {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(211, 47, 47, 0.1));
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.9rem;
        text-align: center;
        padding: 1rem;
    }

    /* ✅ MODAL DE CONNEXION MODERNE */
    .ayira-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        animation: fadeIn 0.3s ease-out;
    }

    .ayira-modal-overlay.active {
        display: flex;
    }

    .ayira-modal {
        background: linear-gradient(135deg, rgba(20, 20, 20, 0.98), rgba(30, 30, 30, 0.98));
        border: 1px solid rgba(243, 156, 18, 0.3);
        border-radius: 20px;
        max-width: 500px;
        width: 90%;
        padding: 2.5rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: modalSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-close {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.6);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }

    .modal-close:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
        color: var(--ayira-orange);
        transform: rotate(90deg);
    }

    .modal-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        box-shadow: 0 8px 24px rgba(243, 156, 18, 0.4);
    }

    .modal-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: white;
        text-align: center;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .modal-message {
        color: rgba(255, 255, 255, 0.7);
        text-align: center;
        line-height: 1.6;
        margin-bottom: 2rem;
        font-size: 1rem;
    }

    .modal-buttons {
        display: flex;
        gap: 1rem;
    }

    .modal-btn {
        flex: 1;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        border: none;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .modal-btn-primary {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }

    .modal-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5);
    }

    .modal-btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .modal-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
    }

  /* ✅ Notifications Toast */
    .ayira-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        color: white;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 100000;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        animation: slideInRight 0.3s ease-out;
        font-size: 0.95rem;
        font-weight: 500;
        max-width: 400px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .ayira-toast.success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .ayira-toast.error {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
    }

    .ayira-toast.warning {
        background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    .ayira-toast.info {
        background: linear-gradient(135deg, #3498db, #2980b9);
    }

    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }


    /* Responsive */
    @media (max-width: 768px) {
        .marketplace-container {
            padding: 2rem 1rem;
        }

        .marketplace-title {
            font-size: 2.5rem;
        }

        .products-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .ayira-modal {
            padding: 2rem;
            margin: 1rem;
        }

        .modal-buttons {
            flex-direction: column;
        }

        .ayira-toast {
            left: 10px;
            right: 10px;
            max-width: calc(100% - 20px);
        }
    }
</style>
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
        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; color: rgba(255, 255, 255, 0.6);">
            <i class="fas fa-box-open" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-size: 1.2rem;">Aucune œuvre trouvée</p>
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

// Vérifier si l'utilisateur est connecté
const isAuthenticated = {{ auth()->check() || session('api_token') ? 'true' : 'false' }};
console.log('🔐 Is Authenticated:', isAuthenticated);

async function addToCart(artworkId, buttonElement) {
    console.log('🛒 Adding to cart:', artworkId);
    console.log('🔐 Authenticated:', isAuthenticated);
    
    // ✅ SI NON CONNECTÉ : Afficher le modal immédiatement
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
            console.warn('⚠️ Authentication required');
            btn.disabled = false;
            btn.innerHTML = originalContent;
            showLoginModal();
            return;
        }
        
        const data = await response.json();
        console.log('📊 Response data:', data);
        
        btn.disabled = false;
        
        if (data.success) {
            console.log('✅ Cart add successful!');
            btn.innerHTML = '<i class="fas fa-check"></i> <span>Ajouté!</span>';
            btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
            
            updateCartCount(data.cart_count || 0);
            showNotification('✅ Produit ajouté au panier !', 'success');
            
            setTimeout(() => {
                btn.innerHTML = originalContent;
                btn.style.background = '';
            }, 2000);
        } else {
            console.error('❌ Add to cart failed:', data.message);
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
    console.log('🛒 Updating cart count to:', count);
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
    notification.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        z-index: 99999;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Fermer le modal avec Échap
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLoginModal();
});

// Fermer le modal en cliquant sur l'overlay
document.getElementById('loginModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'loginModal') closeLoginModal();
});

console.log('✅ All functions loaded');
</script>
@endpush