@extends('layouts.app')

@section('title', 'AYIRA - Finaliser la commande')

@push('styles')
<style>
    .checkout-container {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .checkout-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 3rem;
        text-align: center;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .checkout-form {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
    }

    .form-section {
        margin-bottom: 2.5rem;
    }

    .form-section-title {
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-row.full {
        grid-template-columns: 1fr;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0.75rem;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .form-input,
    .form-select,
    .form-textarea {
        background: rgba(26, 26, 26, 0.5);
        border: 2px solid rgba(243, 156, 18, 0.3);
        color: white;
        padding: 0.75rem;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--ayira-orange);
        background: rgba(26, 26, 26, 0.7);
        box-shadow: 0 0 10px rgba(243, 156, 18, 0.2);
    }

    .form-textarea {
        min-height: 100px;
        resize: vertical;
    }

    .payment-methods {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .payment-option {
        flex: 1;
        position: relative;
    }

    .payment-input {
        display: none;
    }

    .payment-label {
        display: block;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(243, 156, 18, 0.2);
        padding: 1rem;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s;
        color: rgba(255, 255, 255, 0.7);
    }

    .payment-input:checked + .payment-label {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.2), rgba(211, 47, 47, 0.1));
        border-color: var(--ayira-orange);
        color: var(--ayira-orange);
        font-weight: 600;
    }

    .order-summary {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        height: fit-content;
        position: sticky;
        top: 2rem;
    }

    .summary-title {
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        color: white;
        margin-bottom: 1.5rem;
    }

    .order-items {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }

    .order-item-name {
        color: rgba(255, 255, 255, 0.8);
    }

    .order-item-price {
        color: var(--gold);
        font-weight: 600;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        color: rgba(255, 255, 255, 0.7);
    }

    .summary-row.total {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1rem;
        margin-top: 1rem;
        color: var(--gold);
        font-weight: 700;
        font-size: 1.2rem;
    }

    .submit-btn {
        width: 100%;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1.25rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        margin-top: 2rem;
        transition: all 0.3s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(243, 156, 18, 0.4);
    }

    .back-link {
        color: var(--ayira-orange);
        text-decoration: none;
        margin-top: 1rem;
        display: inline-block;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }

        .order-summary {
            position: static;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .payment-methods {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="checkout-container">
    <h1 class="checkout-title">Finaliser la Commande</h1>

    @if ($errors->any())
    <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675;">
        <strong>Erreurs:</strong>
        <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('cart.checkout.submit') }}" method="POST" class="checkout-grid">
        @csrf

        <div class="checkout-form">
            <!-- Informations de facturation -->
            <div class="form-section">
                <h3 class="form-section-title">Adresse de Facturation</h3>

                <div class="form-row full">
                    <div class="form-group">
                        <label class="form-label">Nom complet *</label>
                        <input type="text" name="billing_name" class="form-input" 
                               value="{{ old('billing_name', session('user.nom_complet')) }}" required>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="billing_email" class="form-input" 
                               value="{{ old('billing_email', session('user.email')) }}" required>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" name="billing_phone" class="form-input" 
                               value="{{ old('billing_phone') }}" required>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label class="form-label">Adresse *</label>
                        <input type="text" name="billing_address" class="form-input" 
                               value="{{ old('billing_address') }}" required 
                               placeholder="Rue, numéro, quartier">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ville *</label>
                        <input type="text" name="billing_city" class="form-input" 
                               value="{{ old('billing_city') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pays *</label>
                        <input type="text" name="billing_country" class="form-input" 
                               value="{{ old('billing_country', 'Burkina Faso') }}" required>
                    </div>
                </div>
            </div>

            <!-- Méthode de paiement -->
            <div class="form-section">
                <h3 class="form-section-title">Méthode de Paiement</h3>

                <div class="payment-methods">
                    <div class="payment-option">
                        <input type="radio" id="card" name="payment_method" value="card" 
                               class="payment-input" checked>
                        <label for="card" class="payment-label">
                            <i class="fas fa-credit-card"></i> Carte Bancaire
                        </label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="mobile" name="payment_method" value="mobile_money" 
                               class="payment-input">
                        <label for="mobile" class="payment-label">
                            <i class="fas fa-mobile-alt"></i> Mobile Money
                        </label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="transfer" name="payment_method" value="bank_transfer" 
                               class="payment-input">
                        <label for="transfer" class="payment-label">
                            <i class="fas fa-university"></i> Virement
                        </label>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="form-section">
                <h3 class="form-section-title">Notes (Optionnel)</h3>

                <div class="form-group">
                    <label class="form-label">Ajouter une note à votre commande</label>
                    <textarea name="notes" class="form-textarea" 
                              placeholder="Instructions de livraison, demandes spéciales...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Conditions -->
            <div class="form-section">
                <div class="form-group" style="flex-direction: row; align-items: flex-start; gap: 0.75rem;">
                    <input type="checkbox" id="terms" name="terms" required 
                           style="margin-top: 0.25rem;">
                    <label for="terms" style="color: rgba(255, 255, 255, 0.7); margin: 0;">
                        J'accepte les <a href="{{ route('terms') }}" target="_blank" 
                           style="color: var(--ayira-orange); text-decoration: none;">conditions d'utilisation</a>
                    </label>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-lock"></i> Confirmer la Commande
            </button>

            <a href="{{ route('cart.index') }}" class="back-link">
                ← Retour au panier
            </a>
        </div>

        <!-- Résumé de commande -->
        <div class="order-summary">
            <h3 class="summary-title">Résumé de Commande</h3>

            <div class="order-items">
                {{-- ✅ CORRECTION: Parcourir les items correctement --}}
                @if(isset($items) && count($items) > 0)
                    @foreach($items as $item)
                    @php
                        $artwork = $item['artwork'] ?? [];
                        $title = $artwork['title'] ?? 'Sans titre';
                        $quantity = $item['quantity'] ?? 1;
                        $unitPrice = $item['unit_price'] ?? 0;
                        $totalPrice = $item['total_price'] ?? ($unitPrice * $quantity);
                    @endphp
                    <div class="order-item">
                        <span class="order-item-name">
                            {{ $title }}
                            @if($quantity > 1)
                            × {{ $quantity }}
                            @endif
                        </span>
                        <span class="order-item-price">
                            {{ number_format($totalPrice, 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                    @endforeach
                @endif
            </div>

            @if(isset($totals))
                @if(($totals['discount'] ?? 0) > 0)
                <div class="summary-row" style="color: #4caf50;">
                    <span>Réduction:</span>
                    <span>-{{ number_format($totals['discount'], 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                @if(($totals['shipping'] ?? 0) > 0)
                <div class="summary-row">
                    <span>Frais de port:</span>
                    <span>{{ number_format($totals['shipping'], 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                <div class="summary-row">
                    <span>Sous-total:</span>
                    <span>{{ number_format($totals['subtotal'] ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>

                <div class="summary-row">
                    <span>Taxe:</span>
                    <span>{{ number_format($totals['tax'] ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>

                <div class="summary-row total">
                    <span>Total à payer:</span>
                    <span>{{ number_format($totals['total'] ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
            @endif

            <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); 
                        border-radius: 8px; padding: 1rem; margin-top: 1.5rem; color: #81c784; font-size: 0.9rem;">
                <i class="fas fa-shield-alt"></i> Paiement sécurisé avec SSL
            </div>
        </div>
    </form>
</div>
@endsection