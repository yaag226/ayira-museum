@extends('layouts.app')

@section('title', 'Commande ' . ($order['order_number'] ?? '') . ' - AYIRA')

@push('styles')
<style>
    .order-detail-container {
        padding: 4rem 2rem;
        max-width: 1400px;
        margin: 0 auto;
        min-height: 100vh;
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

    /* En-tête de la commande */
    .order-header-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .order-title-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .order-title {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        color: var(--ayira-orange);
    }

    .order-status-badge {
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-size: 0.95rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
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

    .order-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: rgba(255, 255, 255, 0.7);
    }

    .meta-icon {
        font-size: 1.2rem;
        color: var(--ayira-orange);
    }

    .meta-content {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .meta-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.5);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .meta-value {
        font-size: 1rem;
        color: white;
        font-weight: 600;
    }

    /* Suivi de la commande - Timeline */
    .tracking-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .tracking-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .timeline {
        position: relative;
        padding-left: 3rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 1.5rem;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, 
            var(--ayira-orange) 0%, 
            rgba(243, 156, 18, 0.3) 50%,
            rgba(255, 255, 255, 0.1) 100%
        );
    }

    .timeline-item {
        position: relative;
        padding-bottom: 2.5rem;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -2.4rem;
        top: 0.5rem;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        z-index: 2;
        box-shadow: 0 0 0 4px rgba(26, 26, 26, 1);
    }

    .timeline-item.completed .timeline-marker {
        background: linear-gradient(135deg, #4caf50, #45a047);
        color: white;
    }

    .timeline-item.active .timeline-marker {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        animation: pulse 2s infinite;
    }

    .timeline-item.pending .timeline-marker {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.4);
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 4px rgba(26, 26, 26, 1), 0 0 0 6px rgba(243, 156, 18, 0.3);
        }
        50% {
            box-shadow: 0 0 0 4px rgba(26, 26, 26, 1), 0 0 0 12px rgba(243, 156, 18, 0);
        }
    }

    .timeline-content {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 1.25rem;
        margin-left: 1rem;
    }

    .timeline-item.completed .timeline-content {
        border-color: rgba(76, 175, 80, 0.2);
    }

    .timeline-item.active .timeline-content {
        border-color: rgba(243, 156, 18, 0.3);
        background: rgba(243, 156, 18, 0.05);
    }

    .timeline-step {
        font-weight: 700;
        color: white;
        margin-bottom: 0.5rem;
        font-size: 1.05rem;
    }

    .timeline-item.completed .timeline-step {
        color: #4caf50;
    }

    .timeline-item.active .timeline-step {
        color: var(--ayira-orange);
    }

    .timeline-description {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 0.75rem;
    }

    .timeline-date {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Grid principale */
    .order-content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* Articles de la commande */
    .order-items-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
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

    .items-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .item-card {
        display: flex;
        gap: 1.25rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 1rem;
        transition: all 0.3s;
    }

    .item-card:hover {
        border-color: rgba(243, 156, 18, 0.3);
        transform: translateX(5px);
    }

    .item-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        flex-shrink: 0;
    }

    .item-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .item-title {
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .item-author {
        color: var(--ayira-orange);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .item-meta {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .item-pricing {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
    }

    .item-unit-price {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .item-total-price {
        color: var(--gold);
        font-weight: 700;
        font-size: 1.3rem;
    }

    .item-download-btn {
        background: rgba(76, 175, 80, 0.2);
        color: #4caf50;
        border: 1px solid rgba(76, 175, 80, 0.3);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        margin-top: 0.5rem;
    }

    .item-download-btn:hover {
        background: rgba(76, 175, 80, 0.3);
        border-color: #4caf50;
    }

    /* Résumé de la commande */
    .order-summary-section {
        position: sticky;
        top: 2rem;
        height: fit-content;
    }

    .summary-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 1.5rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        color: rgba(255, 255, 255, 0.7);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-row.total {
        border-top: 2px solid rgba(243, 156, 18, 0.3);
        padding-top: 1rem;
        margin-top: 1rem;
        color: var(--gold);
        font-weight: 700;
        font-size: 1.3rem;
    }

    .summary-label {
        font-weight: 500;
    }

    .summary-value {
        font-weight: 700;
    }

    /* Informations de paiement et livraison */
    .info-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-title {
        font-weight: 700;
        color: white;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.05rem;
    }

    .info-content {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
    }

    .info-item {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .info-item-label {
        color: rgba(255, 255, 255, 0.5);
        min-width: 100px;
    }

    .info-item-value {
        color: white;
        font-weight: 600;
    }

    /* Actions */
    .actions-section {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-action {
        flex: 1;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
        color: var(--ayira-orange);
    }

    .btn-secondary:hover {
        background: rgba(243, 156, 18, 0.1);
        border-color: var(--ayira-orange);
    }

    @media (max-width: 1024px) {
        .order-content-grid {
            grid-template-columns: 1fr;
        }

        .order-summary-section {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .order-detail-container {
            padding: 2rem 1rem;
        }

        .order-title {
            font-size: 1.5rem;
        }

        .item-card {
            flex-direction: column;
        }

        .item-image {
            width: 100%;
            height: 200px;
        }

        .item-pricing {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .actions-section {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="order-detail-container">
    <a href="{{ route('orders.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Retour aux commandes</span>
    </a>

    <!-- En-tête de la commande -->
    <div class="order-header-section">
        <div class="order-title-row">
            <h1 class="order-title">
                <i class="fas fa-receipt"></i> 
                Commande {{ $order['order_number'] ?? 'N/A' }}
            </h1>
            
            <div class="order-status-badge status-{{ $order['status'] ?? 'pending' }}">
                @switch($order['status'] ?? 'pending')
                    @case('pending')
                        <i class="fas fa-clock"></i> En attente de paiement
                        @break
                    @case('processing')
                        <i class="fas fa-spinner fa-spin"></i> En traitement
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
            </div>
        </div>

        <div class="order-meta">
            <div class="meta-item">
                <i class="fas fa-calendar-alt meta-icon"></i>
                <div class="meta-content">
                    <span class="meta-label">Date de commande</span>
                    <span class="meta-value">
                        {{ isset($order['created_at']) ? \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y à H:i') : 'N/A' }}
                    </span>
                </div>
            </div>

            <div class="meta-item">
                <i class="fas fa-credit-card meta-icon"></i>
                <div class="meta-content">
                    <span class="meta-label">Paiement</span>
                    <span class="meta-value">
                        @switch($order['payment_method'] ?? 'card')
                            @case('card') Carte bancaire @break
                            @case('mobile_money') Mobile Money @break
                            @case('bank_transfer') Virement bancaire @break
                            @default {{ ucfirst($order['payment_method'] ?? 'N/A') }} @break
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="meta-item">
                <i class="fas fa-truck meta-icon"></i>
                <div class="meta-content">
                    <span class="meta-label">Livraison</span>
                    <span class="meta-value">
                        @switch($order['delivery_method'] ?? 'digital_download')
                            @case('digital_download') Téléchargement @break
                            @case('shipping') Livraison physique @break
                            @case('pickup') Retrait sur place @break
                            @default {{ ucfirst($order['delivery_method'] ?? 'N/A') }} @break
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="meta-item">
                <i class="fas fa-box meta-icon"></i>
                <div class="meta-content">
                    <span class="meta-label">Articles</span>
                    <span class="meta-value">{{ count($order['items'] ?? []) }} article(s)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Suivi de la commande - Timeline -->
    <div class="tracking-section">
        <h2 class="tracking-title">
            <i class="fas fa-route"></i>
            Suivi de la commande
        </h2>

        <div class="timeline">
            @php
                $currentStatus = $order['status'] ?? 'pending';
                $steps = [
                    'pending' => [
                        'title' => 'Commande reçue',
                        'description' => 'Votre commande a été enregistrée et est en attente de confirmation de paiement.',
                        'icon' => 'fa-file-invoice',
                        'completed' => true
                    ],
                    'processing' => [
                        'title' => 'Paiement confirmé',
                        'description' => 'Votre paiement a été validé. Nous préparons vos fichiers numériques.',
                        'icon' => 'fa-check-circle',
                        'completed' => in_array($currentStatus, ['processing', 'shipped', 'completed'])
                    ],
                    'shipped' => [
                        'title' => 'Fichiers prêts',
                        'description' => 'Vos œuvres numériques sont prêtes à être téléchargées depuis votre espace.',
                        'icon' => 'fa-cloud-download-alt',
                        'completed' => in_array($currentStatus, ['shipped', 'completed'])
                    ],
                    'completed' => [
                        'title' => 'Commande livrée',
                        'description' => 'Votre commande est terminée. Vous pouvez télécharger vos fichiers à tout moment.',
                        'icon' => 'fa-flag-checkered',
                        'completed' => $currentStatus === 'completed'
                    ],
                ];

                // Si la commande est annulée
                if ($currentStatus === 'cancelled') {
                    $steps = [
                        'pending' => $steps['pending'],
                        'cancelled' => [
                            'title' => 'Commande annulée',
                            'description' => 'Cette commande a été annulée. Si vous avez effectué un paiement, il sera remboursé.',
                            'icon' => 'fa-times-circle',
                            'completed' => true
                        ]
                    ];
                }
            @endphp

            @foreach($steps as $statusKey => $step)
            <div class="timeline-item {{ $step['completed'] ? 'completed' : ($currentStatus === $statusKey ? 'active' : 'pending') }}">
                <div class="timeline-marker">
                    <i class="fas {{ $step['icon'] }}"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-step">{{ $step['title'] }}</div>
                    <div class="timeline-description">{{ $step['description'] }}</div>
                    @if($step['completed'] && isset($order['updated_at']))
                    <div class="timeline-date">
                        <i class="far fa-clock"></i>
                        {{ \Carbon\Carbon::parse($order['updated_at'])->format('d/m/Y à H:i') }}
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="order-content-grid">
        <!-- Articles commandés -->
        <div class="order-items-section">
            <h2 class="section-title">
                <i class="fas fa-shopping-bag"></i>
                Articles commandés
            </h2>

            <div class="items-list">
                @foreach($order['items'] ?? [] as $item)
                <div class="item-card">
                    <img src="{{ $item['artwork']['main_image_url'] ?? 'https://via.placeholder.com/100' }}" 
                         alt="{{ $item['artwork']['title'] ?? 'Artwork' }}" 
                         class="item-image">
                    
                    <div class="item-details">
                        <div>
                            <div class="item-title">{{ $item['artwork']['title'] ?? 'Sans titre' }}</div>
                            <div class="item-author">
                                <i class="fas fa-user"></i> {{ $item['artwork']['author_name'] ?? 'Artiste' }}
                            </div>
                            <div class="item-meta">
                                <span><i class="fas fa-tag"></i> {{ $item['artwork']['category']['name'] ?? 'Art' }}</span>
                                <span><i class="fas fa-paint-brush"></i> {{ $item['artwork']['type'] ?? 'digital' }}</span>
                            </div>
                        </div>

                        @if($currentStatus === 'completed')
                        <a href="{{ route('downloads.show', $item['artwork_id']) }}" class="item-download-btn">
                            <i class="fas fa-download"></i> Télécharger
                        </a>
                        @endif
                    </div>

                    <div class="item-pricing">
                        <div>
                            <div class="item-unit-price">
                                {{ number_format($item['unit_price'] ?? 0, 0, ',', ' ') }} FCFA × {{ $item['quantity'] ?? 1 }}
                            </div>
                            <div class="item-total-price">
                                {{ number_format($item['total_price'] ?? 0, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Sidebar -->
        <div class="order-summary-section">
            <!-- Résumé -->
            <div class="summary-card">
                <h3 class="section-title" style="margin-bottom: 1rem; font-size: 1.2rem;">
                    <i class="fas fa-calculator"></i>
                    Résumé
                </h3>

                <div class="summary-row">
                    <span class="summary-label">Sous-total</span>
                    <span class="summary-value">{{ number_format($order['subtotal'] ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>

                @if(($order['discount'] ?? 0) > 0)
                <div class="summary-row" style="color: #4caf50;">
                    <span class="summary-label">Réduction</span>
                    <span class="summary-value">-{{ number_format($order['discount'], 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                @if(($order['tax'] ?? 0) > 0)
                <div class="summary-row">
                    <span class="summary-label">Taxes</span>
                    <span class="summary-value">{{ number_format($order['tax'], 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                <div class="summary-row total">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">{{ number_format($order['total'] ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>

            <!-- Informations de facturation -->
            <div class="info-card">
                <div class="info-title">
                    <i class="fas fa-file-invoice"></i>
                    Facturation
                </div>
                <div class="info-content">
                    @if(isset($order['billing_info']))
                        <div class="info-item">
                            <span class="info-item-label">Nom:</span>
                            <span class="info-item-value">{{ $order['billing_info']['name'] ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item-label">Email:</span>
                            <span class="info-item-value">{{ $order['billing_info']['email'] ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-item-label">Téléphone:</span>
                            <span class="info-item-value">{{ $order['billing_info']['phone'] ?? 'N/A' }}</span>
                        </div>
                    @else
                        <p style="color: rgba(255, 255, 255, 0.5);">Informations non disponibles</p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="actions-section">
                @if($currentStatus === 'completed')
                <a href="{{ route('profile.downloads') }}" class="btn-action btn-primary">
                    <i class="fas fa-download"></i>
                    Télécharger tout
                </a>
                @endif
                
                <a href="{{ route('orders.index') }}" class="btn-action btn-secondary">
                    <i class="fas fa-list"></i>
                    Mes commandes
                </a>
            </div>

            @if($currentStatus === 'completed')
            <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); border-radius: 8px; padding: 1rem; margin-top: 1rem; color: #81c784; font-size: 0.9rem; text-align: center;">
                <i class="fas fa-info-circle"></i> Vos fichiers sont disponibles à vie dans votre espace
            </div>
            @endif
        </div>
    </div>
</div>
@endsection