@extends('layouts.app')

@section('title', 'AYIRA - Modifier mon Profil')

@push('styles')
<style>
    .edit-container {
        padding: 4rem 2rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .edit-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .edit-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .edit-subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
    }

    .edit-form {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2.5rem;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-label {
        display: block;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }

    .form-label .required {
        color: var(--ayira-red);
        margin-left: 0.25rem;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 1rem;
        border-radius: 10px;
        border: 2px solid rgba(243, 156, 18, 0.3);
        background: rgba(26, 26, 26, 0.5);
        color: white;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--ayira-orange);
        background: rgba(26, 26, 26, 0.7);
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
    }

    .form-input:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background: rgba(26, 26, 26, 0.3);
    }

    .form-help {
        display: block;
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    .form-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 2.5rem 0;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        color: var(--ayira-orange);
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .checkbox-group:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(243, 156, 18, 0.3);
    }

    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: var(--ayira-orange);
    }

    .checkbox-label {
        flex: 1;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2.5rem;
    }

    .btn-submit,
    .btn-cancel {
        flex: 1;
        padding: 1.25rem;
        border-radius: 10px;
        border: none;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5);
    }

    .btn-cancel {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .alert {
        padding: 1.25rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .alert-success {
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid rgba(76, 175, 80, 0.3);
        color: #4caf50;
    }

    .alert-error {
        background: rgba(211, 47, 47, 0.1);
        border: 1px solid rgba(211, 47, 47, 0.3);
        color: #d32f2f;
    }

    .password-toggle {
        position: relative;
    }

    .password-toggle-btn {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        padding: 0.5rem;
        transition: all 0.3s;
    }

    .password-toggle-btn:hover {
        color: var(--ayira-orange);
    }

    @media (max-width: 768px) {
        .edit-container {
            padding: 2rem 1rem;
        }

        .edit-title {
            font-size: 2rem;
        }

        .edit-form {
            padding: 1.5rem;
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="edit-container">
    <div class="edit-header">
        <h1 class="edit-title">✏️ Modifier mon Profil</h1>
        <p class="edit-subtitle">Mettez à jour vos informations personnelles</p>
    </div>

    {{-- Messages de succès/erreur --}}
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error') || $errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span>
            {{ session('error') ?? 'Veuillez corriger les erreurs ci-dessous' }}
            @if($errors->any())
                <ul style="margin: 0.5rem 0 0 1.5rem;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </span>
    </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="edit-form">
        @csrf
        @method('PUT')

        {{-- Informations de base --}}
        <h3 class="section-title">
            <i class="fas fa-user"></i>
            Informations de base
        </h3>

        <div class="form-group">
            <label class="form-label">
                Nom complet
                <span class="required">*</span>
            </label>
            <input 
                type="text" 
                name="nom_complet" 
                class="form-input" 
                value="{{ old('nom_complet', session('user.nom_complet')) }}"
                required
                maxlength="100">
            <span class="form-help">Votre nom et prénom</span>
        </div>

        <div class="form-group">
            <label class="form-label">
                Email
            </label>
            <input 
                type="email" 
                class="form-input" 
                value="{{ session('user.email') }}"
                disabled>
            <span class="form-help">L'email ne peut pas être modifié</span>
        </div>

        <div class="form-group">
            <label class="form-label">
                Pseudo
            </label>
            <input 
                type="text" 
                name="pseudo" 
                class="form-input" 
                value="{{ old('pseudo', session('user.pseudo')) }}"
                maxlength="50">
            <span class="form-help">Nom d'affichage public (optionnel)</span>
        </div>

        <div class="form-group">
            <label class="form-label">
                Pays
            </label>
            <select name="pays" class="form-select">
                <option value="">Sélectionnez votre pays</option>
                <option value="BF" {{ old('pays', session('user.pays')) == 'BF' ? 'selected' : '' }}>Burkina Faso</option>
                <option value="BJ" {{ old('pays', session('user.pays')) == 'BJ' ? 'selected' : '' }}>Bénin</option>
                <option value="CI" {{ old('pays', session('user.pays')) == 'CI' ? 'selected' : '' }}>Côte d'Ivoire</option>
                <option value="SN" {{ old('pays', session('user.pays')) == 'SN' ? 'selected' : '' }}>Sénégal</option>
                <option value="ML" {{ old('pays', session('user.pays')) == 'ML' ? 'selected' : '' }}>Mali</option>
                <option value="NE" {{ old('pays', session('user.pays')) == 'NE' ? 'selected' : '' }}>Niger</option>
                <option value="TG" {{ old('pays', session('user.pays')) == 'TG' ? 'selected' : '' }}>Togo</option>
                <option value="GH" {{ old('pays', session('user.pays')) == 'GH' ? 'selected' : '' }}>Ghana</option>
                <option value="NG" {{ old('pays', session('user.pays')) == 'NG' ? 'selected' : '' }}>Nigeria</option>
                <option value="CM" {{ old('pays', session('user.pays')) == 'CM' ? 'selected' : '' }}>Cameroun</option>
                <option value="FR" {{ old('pays', session('user.pays')) == 'FR' ? 'selected' : '' }}>France</option>
                <option value="CA" {{ old('pays', session('user.pays')) == 'CA' ? 'selected' : '' }}>Canada</option>
                <option value="US" {{ old('pays', session('user.pays')) == 'US' ? 'selected' : '' }}>États-Unis</option>
            </select>
        </div>

        <div class="form-divider"></div>

        {{-- Préférences de notification --}}
        <h3 class="section-title">
            <i class="fas fa-bell"></i>
            Préférences de notification
        </h3>

        <div class="form-group">
            <label class="checkbox-group">
                <input 
                    type="checkbox" 
                    name="email_notifications" 
                    {{ old('email_notifications', session('user.customization_data.email_notifications', true)) ? 'checked' : '' }}>
                <span class="checkbox-label">
                    <strong>Notifications par email</strong><br>
                    <small style="color: rgba(255, 255, 255, 0.5);">Recevoir des notifications sur vos commandes et nouveautés</small>
                </span>
            </label>
        </div>

        <div class="form-group">
            <label class="checkbox-group">
                <input 
                    type="checkbox" 
                    name="newsletter" 
                    {{ old('newsletter', session('user.customization_data.newsletter', false)) ? 'checked' : '' }}>
                <span class="checkbox-label">
                    <strong>Newsletter AYIRA</strong><br>
                    <small style="color: rgba(255, 255, 255, 0.5);">Recevoir nos offres exclusives et actualités culturelles</small>
                </span>
            </label>
        </div>

        <div class="form-divider"></div>

        {{-- Changer le mot de passe --}}
        <h3 class="section-title">
            <i class="fas fa-lock"></i>
            Changer le mot de passe
        </h3>

        <p style="color: rgba(255, 255, 255, 0.6); margin-bottom: 1.5rem;">
            Laissez vide si vous ne souhaitez pas changer votre mot de passe
        </p>

        <div class="form-group">
            <label class="form-label">
                Mot de passe actuel
            </label>
            <div class="password-toggle">
                <input 
                    type="password" 
                    name="current_password" 
                    id="currentPassword"
                    class="form-input"
                    placeholder="••••••••">
                <button type="button" class="password-toggle-btn" onclick="togglePassword('currentPassword')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">
                Nouveau mot de passe
            </label>
            <div class="password-toggle">
                <input 
                    type="password" 
                    name="new_password" 
                    id="newPassword"
                    class="form-input"
                    placeholder="••••••••"
                    minlength="8">
                <button type="button" class="password-toggle-btn" onclick="togglePassword('newPassword')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <span class="form-help">Minimum 8 caractères</span>
        </div>

        <div class="form-group">
            <label class="form-label">
                Confirmer le nouveau mot de passe
            </label>
            <div class="password-toggle">
                <input 
                    type="password" 
                    name="new_password_confirmation" 
                    id="confirmPassword"
                    class="form-input"
                    placeholder="••••••••">
                <button type="button" class="password-toggle-btn" onclick="togglePassword('confirmPassword')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <button type="button" class="btn-cancel" onclick="window.history.back()">
                <i class="fas fa-times"></i>
                Annuler
            </button>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.parentElement.querySelector('.password-toggle-btn i');
    
    if (input.type === 'password') {
        input.type = 'text';
        button.classList.remove('fa-eye');
        button.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        button.classList.remove('fa-eye-slash');
        button.classList.add('fa-eye');
    }
}

// Validation côté client
document.querySelector('form').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const currentPassword = document.getElementById('currentPassword').value;
    
    // Si un nouveau mot de passe est saisi
    if (newPassword || confirmPassword || currentPassword) {
        // Vérifier que tous les champs sont remplis
        if (!currentPassword) {
            e.preventDefault();
            alert('⚠️ Veuillez entrer votre mot de passe actuel');
            return;
        }
        
        if (!newPassword) {
            e.preventDefault();
            alert('⚠️ Veuillez entrer un nouveau mot de passe');
            return;
        }
        
        // Vérifier que les mots de passe correspondent
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('⚠️ Les mots de passe ne correspondent pas');
            return;
        }
        
        // Vérifier la longueur
        if (newPassword.length < 8) {
            e.preventDefault();
            alert('⚠️ Le mot de passe doit contenir au moins 8 caractères');
            return;
        }
    }
});
</script>
@endpush