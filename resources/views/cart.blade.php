<!-- ========================================
     resources/views/cart.blade.php
     ======================================== -->
@extends('layouts.app')
@section('title', 'AYIRA - Panier')
@section('content')
<div style="padding: 3rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 3rem;">🛒 MON PANIER</h1>
    
    <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2rem;">
        <div id="cart-items">
            <p style="text-align: center; color: rgba(255, 255, 255, 0.6); font-size: 1.2rem;">Votre panier est vide</p>
        </div>
        
        <div style="margin-top: 2rem; border-top: 2px solid var(--ayira-orange); padding-top: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.5rem; color: var(--white);">Total:</h3>
                <h3 style="font-size: 2rem; color: var(--gold); font-weight: 700;">0 €</h3>
            </div>
            <button style="width: 100%; margin-top: 1rem; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem; border: none; border-radius: 25px; font-size: 1.2rem; cursor: pointer; font-weight: 600;">
                <i class="fas fa-credit-card"></i> Procéder au paiement
            </button>
        </div>
    </div>
</div>
@endsection