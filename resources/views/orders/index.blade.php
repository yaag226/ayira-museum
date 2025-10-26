@extends('layouts.app')

@section('title', 'Mes Commandes - AYIRA')

@push('styles')
<style>
    .orders-container {
        padding: 4rem 2rem;
        max-width: 1400px;
        margin: 0 auto;
        min-height: 100vh;
    }

    .orders-header {
        margin-bottom: 3rem;
    }

    .orders-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
        text-align: center;
    }

    .orders-subtitle {
        text-align: center;
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.1rem;
    }

    /* Filtres */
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

    .filter-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-label {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .filter-select {
        background: rgba(26, 26, 26, 0.5);
        border: 2px solid rgba(243, 156, 18, 0.3);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--ayira-orange);
    }

    /* Stats rapides */
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s;
    }

    .stat-card:hover {
        border-color: rgba(243, 156, 18, 0.3);
        transform: translateY(-2px);
    }

    .stat-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }

    .stat-value {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        color: var(--gold);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Liste des commandes */
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .order-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
        cursor: pointer;
    }

    .order-card:hover {
        border-color: var(--ayira-orange);
        transform: translateX(5px);
        box-shadow: 0 5px 20px rgba(243, 156, 18, 0.2);
    }

    .order-header {
        background: rgba(255, 255, 255, 0.03);
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .order-number {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        color: var(--ayira-orange);
        font-weight: 600;
    }

    .order-date {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .order-status {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-processing {
        background: rgba(33, 150, 243, 0.2);
        color: #2196f3;
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .status-completed {
        background: rgba(76, 175, 80, 0.2);
        color: #4caf50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .status-cancelled {
        background: rgba(211, 47, 47, 0.2);
        color: #d32f2f;
        border: 1px solid rgba(211, 47, 47, 0.3);
    }

    .status-shipped {
        background: rgba(156, 39, 176, 0.2);
        color: #9c27b0;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    .order-body {
        padding: 1.5rem;
    }

    .order-items {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .order-item {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .item-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .item-info {
        flex: 1;
    }

    .item-title {
        color: white;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .item-details {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .item-price {
        color: var(--gold);
        font-weight: 700;
        font-size: 1.1rem;
    }

    .order-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.01);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .order-total {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .total-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .total-value {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--gold);
        font-weight: 700;
    }

    .order-actions {
        display: flex;
        gap: 0.75rem;
    }

    .btn-view {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }

    .btn-download {
        background: rgba(76, 175, 80, 0.2);
        color: #4caf50;
        border: 1px solid rgba(76, 175, 80, 0.3);
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-download:hover {
        background: rgba(76, 175, 80, 0.3);
        border-color: #4caf50;
    }

    /* Message vide */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 1rem;
    }

    .empty-text {
        color: rgba(255, 255, 255, 0.4);
        margin-bottom: 2rem;
    }

    .btn-marketplace {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-marketplace:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }

    @media (max-width: 768px) {
        .orders-container {
            padding: 2rem 1rem;
        }

        .orders-title {
            font-size: 2rem;
        }

        .filters-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-select {
            width: 100%;
        }

        .order-header,
        .order-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .order-actions {
            flex-direction: column;
        }

        .item-image {
            width: 60px;
            height: 60px;
        }
    }
</style>
@endpush

@section('content')
<div class="orders-container">
    <div class="orders-header">
        <h1 class="orders-title">Mes Commandes</h1>
        <p class="orders-subtitle">Suivez l'état de toutes vos commandes</p>
    </div>

    @if(session('success'))
    <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #81c784; text-align: center;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675; text-align: center;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    @if(!empty($orders) && count($orders) > 0)
        <!-- Stats rapides -->
        <div class="quick-stats">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value">{{ count($orders) }}</div>
                <div class="stat-label">Total Commandes</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value">{{ collect($orders)->where('status', 'pending')->count() }}</div>
                <div class="stat-label">En Attente</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-value">{{ collect($orders)->where('status', 'completed')->count() }}</div>
                <div class="stat-label">Complétées</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-value">{{ number_format(collect($orders)->sum('total'), 0, ',', ' ') }}</div>
                <div class="stat-label">FCFA Total</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <div class="filter-group">
                <label class="filter-label">Statut:</label>
                <select class="filter-select" id="statusFilter">
                    <option value="">Tous</option>
                    <option value="pending">En attente</option>
                    <option value="processing">En traitement</option>
                    <option value="shipped">Expédiée</option>
                    <option value="completed">Complétée</option>
                    <option value="cancelled">Annulée</option>
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Période:</label>
                <select class="filter-select" id="periodFilter">
                    <option value="">Toutes</option>
                    <option value="week">Cette semaine</option>
                    <option value="month">Ce mois</option>
                    <option value="year">Cette année</option>
                </select>
            </div>
        </div>

        <!-- Liste des commandes -->
        <div class="orders-list">
            @foreach($orders as $order)
            <div class="order-card" data-status="{{ $order['status'] ?? 'pending' }}" 
                 onclick="window.location.href='{{ route('orders.show', $order['order_number'] ?? $order['id']) }}'">
                
                <div class="order-header">
                    <div>
                        <div class="order-number">
                            <i class="fas fa-hashtag"></i> {{ $order['order_number'] ?? 'CMD-' . ($order['id'] ?? '000') }}
                        </div>
                        <div class="order-date">
                            <i class="far fa-calendar"></i> 
                            {{ isset($order['created_at']) ? \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y à H:i') : 'Date inconnue' }}
                        </div>
                    </div>
                    
                    <span class="order-status status-{{ $order['status'] ?? 'pending' }}">
                        @switch($order['status'] ?? 'pending')
                            @case('pending')
                                <i class="fas fa-clock"></i> En attente
                                @break
                            @case('processing')
                                <i class="fas fa-spinner"></i> En traitement
                                @break
                            @case('shipped')
                                <i class="fas fa-truck"></i> Expédiée
                                @break
                            @case('completed')
                                <i class="fas fa-check-circle"></i> Complétée
                                @break
                            @case('cancelled')
                                <i class="fas fa-times-circle"></i> Annulée
                                @break
                            @default
                                <i class="fas fa-question-circle"></i> {{ ucfirst($order['status'] ?? 'inconnu') }}
                        @endswitch
                    </span>
                </div>

                <div class="order-body">
                    <div class="order-items">
                        @php
                            $items = $order['items'] ?? [];
                            $displayItems = array_slice($items, 0, 3);
                            $remainingCount = count($items) - 3;
                        @endphp

                        @foreach($displayItems as $item)
                        <div class="order-item">
                            <img src="{{ $item['artwork']['main_image_url'] ?? 'https://via.placeholder.com/80' }}" 
                                 alt="{{ $item['artwork']['title'] ?? 'Artwork' }}" 
                                 class="item-image">
                            <div class="item-info">
                                <div class="item-title">{{ $item['artwork']['title'] ?? 'Sans titre' }}</div>
                                <div class="item-details">
                                    Quantité: {{ $item['quantity'] ?? 1 }} × 
                                    {{ number_format($item['unit_price'] ?? 0, 0, ',', ' ') }} FCFA
                                </div>
                            </div>
                            <div class="item-price">
                                {{ number_format($item['total_price'] ?? 0, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        @endforeach

                        @if($remainingCount > 0)
                        <div style="color: rgba(255, 255, 255, 0.5); font-size: 0.9rem; text-align: center; padding: 0.5rem;">
                            + {{ $remainingCount }} autre(s) article(s)
                        </div>
                        @endif
                    </div>
                </div>

                <div class="order-footer">
                    <div class="order-total">
                        <div class="total-label">Total</div>
                        <div class="total-value">{{ number_format($order['total'] ?? 0, 0, ',', ' ') }} FCFA</div>
                    </div>
                    
                    <div class="order-actions">
                        <a href="{{ route('orders.show', $order['order_number'] ?? $order['id']) }}" 
                           class="btn-view" onclick="event.stopPropagation()">
                            <i class="fas fa-eye"></i> Détails
                        </a>
                        
                        @if(($order['status'] ?? '') === 'completed')
                        <a href="{{ route('profile.downloads') }}" 
                           class="btn-download" onclick="event.stopPropagation()">
                            <i class="fas fa-download"></i> Télécharger
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- État vide -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2 class="empty-title">Aucune commande</h2>
            <p class="empty-text">Vous n'avez pas encore passé de commande sur AYIRA</p>
            <a href="{{ route('marketplace.index') }}" class="btn-marketplace">
                <i class="fas fa-store"></i>
                <span>Explorer le Marketplace</span>
            </a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Filtres
document.getElementById('statusFilter')?.addEventListener('change', function() {
    filterOrders();
});

document.getElementById('periodFilter')?.addEventListener('change', function() {
    filterOrders();
});

function filterOrders() {
    const statusFilter = document.getElementById('statusFilter')?.value;
    const periodFilter = document.getElementById('periodFilter')?.value;
    const orders = document.querySelectorAll('.order-card');
    
    orders.forEach(order => {
        let show = true;
        
        // Filtre par statut
        if (statusFilter && order.dataset.status !== statusFilter) {
            show = false;
        }
        
        // Vous pouvez ajouter le filtre par période ici si nécessaire
        
        order.style.display = show ? 'block' : 'none';
    });
}
</script>
@endpush