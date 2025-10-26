@extends('layouts.app')
@section('title', 'AYIRA - Créer un compte')
@section('content')
<div style="padding: 3rem 2rem; max-width: 600px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2rem;">✨ CRÉER UN COMPTE</h1>
    
    @if($errors->any())
    <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675;">
        @foreach($errors->all() as $error)
        <p style="margin: 0.25rem 0;">• {{ $error }}</p>
        @endforeach
    </div>
    @endif
    
    <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2.5rem;">
        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-user"></i> Nom complet</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ex: OUEDRAOGO Wendpenga" style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-at"></i> Pseudo</label>
                <input type="text" name="pseudo" required value="{{ old('pseudo') }}" placeholder="Ex: OUED2024" style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
                <small style="color: rgba(255, 255, 255, 0.5); display: block; margin-top: 0.5rem;">Votre identifiant unique sur AYIRA</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="votre.email@exemple.com" style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-globe-africa"></i> Pays</label>
                <select name="pays" required style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
                    <option value="" disabled selected>Choisissez votre pays</option>
                    <option value="Burkina Faso" {{ old('pays') == 'Burkina Faso' ? 'selected' : '' }}>🇧🇫 Burkina Faso</option>
                    <option value="Bénin" {{ old('pays') == 'Bénin' ? 'selected' : '' }}>🇧🇯 Bénin</option>
                    <option value="Côte d'Ivoire" {{ old('pays') == "Côte d'Ivoire" ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire</option>
                    <option value="Mali" {{ old('pays') == 'Mali' ? 'selected' : '' }}>🇲🇱 Mali</option>
                    <option value="Niger" {{ old('pays') == 'Niger' ? 'selected' : '' }}>🇳🇪 Niger</option>
                    <option value="Sénégal" {{ old('pays') == 'Sénégal' ? 'selected' : '' }}>🇸🇳 Sénégal</option>
                    <option value="Togo" {{ old('pays') == 'Togo' ? 'selected' : '' }}>🇹🇬 Togo</option>
                    <option value="Ghana" {{ old('pays') == 'Ghana' ? 'selected' : '' }}>🇬🇭 Ghana</option>
                    <option value="Nigeria" {{ old('pays') == 'Nigeria' ? 'selected' : '' }}>🇳🇬 Nigeria</option>
                    <option value="Cameroun" {{ old('pays') == 'Cameroun' ? 'selected' : '' }}>🇨🇲 Cameroun</option>
                    <option value="France" {{ old('pays') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                    <option value="Canada" {{ old('pays') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                    <option value="Autre" {{ old('pays') == 'Autre' ? 'selected' : '' }}>🌍 Autre</option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
                <small style="color: rgba(255, 255, 255, 0.5); display: block; margin-top: 0.5rem;">Minimum 6 caractères</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••" style="width: 100%; padding: 1rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 0.5rem; font-weight: 600;"><i class="fas fa-gift"></i> Code de parrainage <span style="color: rgba(255, 255, 255, 0.5);">(optionnel)</span></label>
                <div style="position: relative;">
                    <input type="text" name="invitation_code" id="invitationCode" value="{{ old('invitation_code', request('code')) }}" placeholder="Ex: AYIRA_ABC12345" style="width: 100%; padding: 1rem; padding-right: 3rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1rem;">
                    <div id="codeStatus" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); display: none;"></div>
                </div>
                <div id="inviterInfo" style="margin-top: 0.5rem; display: none;">
                    <small style="color: #81c784;"><i class="fas fa-check-circle"></i> Invité par: <strong id="inviterName"></strong> 🎉</small>
                </div>
                <small style="color: rgba(255, 255, 255, 0.5); display: block; margin-top: 0.5rem;">Vous avez été invité par un ami ? Entrez son code !</small>
            </div>

            <button type="submit" id="registerBtn" style="width: 100%; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem; border: none; border-radius: 25px; font-size: 1.2rem; cursor: pointer; font-weight: 600; transition: transform 0.2s;">
                <i class="fas fa-user-plus"></i> Créer mon compte
            </button>

            <p style="text-align: center; margin-top: 1.5rem; color: rgba(255, 255, 255, 0.6);">
                Déjà un compte ? <a href="{{ route('login') }}" style="color: var(--ayira-orange); text-decoration: none; font-weight: 600;">Se connecter</a>
            </p>
        </form>
    </div>
</div>

<script>
let verificationTimeout;
const invitationCodeInput = document.getElementById('invitationCode');
const codeStatus = document.getElementById('codeStatus');
const inviterInfo = document.getElementById('inviterInfo');
const inviterName = document.getElementById('inviterName');

invitationCodeInput.addEventListener('input', function() {
    const code = this.value.trim();
    inviterInfo.style.display = 'none';
    
    if (code.length >= 8) {
        clearTimeout(verificationTimeout);
        codeStatus.style.display = 'block';
        codeStatus.innerHTML = '<i class="fas fa-spinner fa-spin" style="color: var(--ayira-orange);"></i>';
        
        verificationTimeout = setTimeout(() => {
            fetch(`/api/check-invitation/${code}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        codeStatus.innerHTML = '<i class="fas fa-check-circle" style="color: #81c784;"></i>';
                        inviterName.textContent = data.inviter.nom_complet;
                        inviterInfo.style.display = 'block';
                    } else {
                        codeStatus.innerHTML = '<i class="fas fa-times-circle" style="color: #ff7675;"></i>';
                    }
                })
                .catch(() => codeStatus.style.display = 'none');
        }, 500);
    } else {
        codeStatus.style.display = 'none';
    }
});

document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création en cours...';
    btn.style.opacity = '0.7';
});

document.getElementById('registerBtn').addEventListener('mouseenter', function() {
    if (!this.disabled) this.style.transform = 'scale(1.02)';
});
document.getElementById('registerBtn').addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});

window.addEventListener('load', function() {
    const code = invitationCodeInput.value.trim();
    if (code.length >= 8) invitationCodeInput.dispatchEvent(new Event('input'));
});
</script>

<style>
select option { background: rgba(26, 26, 26, 0.95); color: white; }
input:focus, select:focus { outline: none; border-color: var(--ayira-orange) !important; box-shadow: 0 0 10px rgba(243, 156, 18, 0.3); }
</style>
@endsection