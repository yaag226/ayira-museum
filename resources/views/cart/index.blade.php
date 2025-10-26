@extends('layouts.app')

@section('title', 'AYIRA - Panier')

@push('styles')
<style>
    .cart-container {
        padding: 3rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
        min-height: calc(100vh - 80px);
    }

    .cart-title {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        text-align: center;
        background: linear-gradient(135deg, var(--ayira-orange), var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 3rem;
    }

    .cart-content {
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9));
        border: 2px solid var(--ayira-orange);
        border-radius: 15px;
        padding: 2rem;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 120px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        margin-bottom: 1.5rem;
        align-items: center;
    }

    .cart-item-image {
        width: 120px;
        height: 120px;
        border-radius: 8px;
        object-fit: cover;
    }

    .cart-item-info h3 {
        color: white;
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .cart-item-info p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
    }

    .cart-item-price {
        font-size: 1.4rem;
        color: var(--gold);
        font-weight: 700;
        font-family: 'Cinzel', serif;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 0.25rem;
    }

    .quantity-control button {
        background: rgba(243, 156, 18, 0.2);
        border: none;
        color: var(--ayira-orange);
        width: 32px;
        height: 32px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .quantity-control button:hover {
        background: var(--ayira-orange);
        color: white;
    }

    .quantity-control button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .quantity-control span {
        color: white;
        font-weight: 600;
        min-width: 30px;
        text-align: center;
    }

    .remove-btn {
        background: rgba(211, 47, 47, 0.2);
        border: 1px solid rgba(211, 47, 47, 0.4);
        color: #d32f2f;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .remove-btn:hover {
        background: #d32f2f;
        color: white;
    }

    .cart-summary {
        margin-top: 2rem;
        border-top: 2px solid var(--ayira-orange);
        padding-top: 2rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .summary-row.total {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gold);
        font-family: 'Cinzel', serif;
    }

    .checkout-btn {
        width: 100%;
        margin-top: 1.5rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 1.25rem;
        border: none;
        border-radius: 12px;
        font-size: 1.2rem;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .checkout-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.5);
    }

    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        color: rgba(255, 255, 255, 0.6);
    }

    .empty-cart i {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .cart-item {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .cart-item-image {
            margin: 0 auto;
        }

        .cart-item-actions {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="cart-container">
    <h1 class="cart-title">🛒 MON PANIER</h1>
    
    <div class="cart-content">
        {{-- ✅ CORRECTION: Vérifier si $cart existe et a des items --}}
        @if($cart && isset($cart['items']) && count($cart['items']) > 0)
            <div id="cart-items">
                {{-- ✅ Boucle sur $cart['items'] --}}
                @foreach($cart['items'] as $item)
                <div class="cart-item" id="item-{{ $item['id'] }}">
                    {{-- ✅ CORRECTION: Accéder à l'artwork de l'item --}}
                    @php
                        $artwork = $item['artwork'] ?? [];
                        $imageUrl = $artwork['main_image_url'] ?? $artwork['main_image'] ?? 'https://via.placeholder.com/120x120?text=AYIRA';
                        $title = $artwork['title'] ?? 'Sans titre';
                        $artist = $artwork['author_name'] ?? 'Artiste';
                    @endphp
                    
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $title }}"
                         class="cart-item-image"
                         onerror="this.src='https://via.placeholder.com/120x120?text={{ urlencode($title) }}'">
                    
                    <div class="cart-item-info">
                        <h3>{{ $title }}</h3>
                        <p>{{ $artist }}</p>
                        <div class="cart-item-price">
                            {{ number_format($item['unit_price'] ?? 0, 0, ',', ' ') }} FCFA
                        </div>
                        
                        <div class="cart-item-actions">
                            <div class="quantity-control">
                                <button onclick="updateQuantity({{ $item['id'] }}, {{ ($item['quantity'] ?? 1) - 1 }})"
                                        {{ ($item['quantity'] ?? 1) <= 1 ? 'disabled' : '' }}>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span id="qty-{{ $item['id'] }}">{{ $item['quantity'] ?? 1 }}</span>
                                <button onclick="updateQuantity({{ $item['id'] }}, {{ ($item['quantity'] ?? 1) + 1 }})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            
                            <button class="remove-btn" onclick="removeItem({{ $item['id'] }})">
                                <i class="fas fa-trash"></i> Retirer
                            </button>
                        </div>
                    </div>
                    
                    <div style="text-align: right;">
                        <div class="cart-item-price" id="total-{{ $item['id'] }}">
                            {{ number_format($item['total_price'] ?? 0, 0, ',', ' ') }} FCFA
                        </div>
                        <p style="color: rgba(255, 255, 255, 0.5); font-size: 0.9rem; margin-top: 0.5rem;">
                            {{ $item['quantity'] ?? 1 }} × {{ number_format($item['unit_price'] ?? 0, 0, ',', ' ') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="cart-summary">
                <div class="summary-row">
                    <span style="color: rgba(255, 255, 255, 0.7);">Sous-total:</span>
                    <span id="subtotal">{{ number_format($subtotal ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="summary-row">
                    <span style="color: rgba(255, 255, 255, 0.7);">Taxe (18%):</span>
                    <span id="tax">{{ number_format($tax ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span id="total">{{ number_format($total ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                
                <button class="checkout-btn" onclick="window.location.href='{{ route('cart.checkout.form') }}'">
                    <i class="fas fa-credit-card"></i> Procéder au paiement
                </button>
                
                <div style="text-align: center; margin-top: 1rem;">
                    <button onclick="clearCart()" 
                            style="background: none; border: 1px solid rgba(211, 47, 47, 0.4); color: #d32f2f; padding: 0.75rem 1.5rem; border-radius: 8px; cursor: pointer;">
                        <i class="fas fa-trash-alt"></i> Vider le panier
                    </button>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">Votre panier est vide</p>
                <a href="{{ route('marketplace.index') }}" 
                   style="display: inline-block; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem 2rem; border-radius: 12px; text-decoration: none; font-weight: 600;">
                    <i class="fas fa-shopping-bag"></i> Découvrir le Marketplace
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// ✅ Mettre à jour la quantité avec gestion d'erreur améliorée
function updateQuantity(itemId, newQuantity) {
    if (newQuantity < 1) {
        removeItem(itemId);
        return;
    }
    
    // Désactiver les boutons pendant la requête
    const buttons = document.querySelectorAll(`#item-${itemId} button`);
    buttons.forEach(btn => btn.disabled = true);
    
    fetch(`/cart/update/${itemId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: newQuantity })
    })
    .then(response => response.json())
    .then(data => {
        console.log('Update response:', data);
        if (data.success) {
            // ✅ Recharger la page pour actualiser le panier
            location.reload();
        } else {
            alert(data.message || 'Erreur lors de la mise à jour');
            buttons.forEach(btn => btn.disabled = false);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la mise à jour. Veuillez réessayer.');
        buttons.forEach(btn => btn.disabled = false);
    });
}

// ✅ Retirer un article avec confirmation
function removeItem(itemId) {
    if (!confirm('Voulez-vous vraiment retirer cet article ?')) return;
    
    fetch(`/cart/remove/${itemId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Remove response:', data);
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression. Veuillez réessayer.');
    });
}

// ✅ Vider le panier
function clearCart() {
    if (!confirm('Voulez-vous vraiment vider tout le panier ?')) return;
    
    fetch('/cart/clear', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Clear response:', data);
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Erreur');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du vidage du panier');
    });
}
</script>
@endpush