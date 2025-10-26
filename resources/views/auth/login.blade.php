@extends('layouts.app')
@section('title', 'AYIRA - Connexion')
@section('content')
<div style="padding: 3rem 2rem; max-width: 600px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2rem;">🔐 CONNEXION</h1>
    
    {{-- Messages d'erreur/succès --}}
    @if(session('error'))
    <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675;">
        <p style="margin: 0;"><strong>❌ Erreur :</strong> {{ session('error') }}</p>
    </div>
    @endif
    @if(session('success'))
    <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #81c784;">
        <p style="margin: 0;"><strong>✅ Succès :</strong> {{ session('success') }}</p>
    </div>
    @endif
    @if($errors->any())
    <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675;">
        @foreach($errors->all() as $error)
        <p style="margin: 0.25rem 0;">• {{ $error }}</p>
        @endforeach
    </div>
    @endif
    
    <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2.5rem;">
        <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
            @csrf
            
            {{-- Nom complet ou pseudo --}}
            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;">
                    <i class="fas fa-user"></i> Nom complet ou Pseudo
                </label>
                <input 
                    type="text" 
                    name="identifier" 
                    required 
                    value="{{ old('identifier') }}" 
                    placeholder="Ex: OUEDRAOGO Wendpanga ou OUED2025"
                    style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;"
                    autocomplete="username">
                <small style="color: rgba(255, 255, 255, 0.5); display: block; margin-top: 0.5rem;">
                    Vous pouvez utiliser votre nom complet ou votre pseudo
                </small>
            </div>
            
            <div style="margin-bottom: 2rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;">
                    <i class="fas fa-lock"></i> Mot de passe
                </label>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    placeholder="••••••••"
                    style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;"
                    autocomplete="current-password">
            </div>
            
            <div style="margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" name="remember" id="remember" style="width: 20px; height: 20px; cursor: pointer;">
                <label for="remember" style="color: rgba(255, 255, 255, 0.7); cursor: pointer;">Se souvenir de moi</label>
            </div>
            
            <button type="submit" id="loginBtn" style="width: 100%; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem; border: none; border-radius: 25px; font-size: 1.2rem; cursor: pointer; font-weight: 600; transition: transform 0.2s;">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
            
            <p style="text-align: center; margin-top: 1.5rem; color: rgba(255, 255, 255, 0.6);">
                Pas encore de compte ? <a href="{{ route('register') }}" style="color: var(--ayira-orange); text-decoration: none; font-weight: 600; transition: color 0.3s;">Créer un compte</a>
            </p>
        </form>
    </div>
</div>

<script>
// Désactiver le bouton pendant la soumission
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion en cours...';
    btn.style.opacity = '0.7';
});

// Effet hover sur le bouton
const loginBtn = document.getElementById('loginBtn');
loginBtn.addEventListener('mouseenter', function() {
    if (!this.disabled) {
        this.style.transform = 'scale(1.02)';
    }
});
loginBtn.addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});
</script>

<style>
input:focus {
    outline: none;
    border-color: var(--ayira-orange) !important;
    box-shadow: 0 0 10px rgba(243, 156, 18, 0.3);
}
</style>
@endsection