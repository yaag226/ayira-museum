@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/profile-theme.css') }}">
    

@push('styles')
<style>
    .profile-container {
        padding: 3rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .profile-title {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        text-align: center;
        background: linear-gradient(135deg, var(--ayira-orange), var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 3rem;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
    }

    .profile-sidebar {
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9));
        border: 2px solid var(--ayira-orange);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
    }

    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }

    .profile-name {
        font-family: 'Cinzel', serif;
        color: var(--white);
        margin-bottom: 0.5rem;
        font-size: 1.5rem;
    }

    .profile-member-since {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .profile-edit-btn {
        margin-top: 1.5rem;
        width: 100%;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.8rem;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .profile-edit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .profile-stats {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-item {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        color: rgba(255, 255, 255, 0.8);
    }

    .stat-value {
        color: var(--ayira-orange);
        font-weight: 700;
    }

    .profile-main {
        background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9));
        border: 2px solid var(--ayira-orange);
        border-radius: 15px;
        padding: 2rem;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        color: var(--ayira-orange);
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
    }

    .info-grid {
        display: grid;
        gap: 1.5rem;
    }

    .info-group {
        margin-bottom: 1rem;
    }

    .info-label {
        color: rgba(255, 255, 255, 0.7);
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .info-value {
        width: 100%;
        padding: 0.8rem;
        border-radius: 10px;
        border: 2px solid rgba(243, 156, 18, 0.3);
        background: rgba(26, 26, 26, 0.5);
        color: white;
        font-size: 1rem;
        pointer-events: none;
    }

    .coins-section {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(211, 47, 47, 0.1));
        border: 2px solid var(--gold);
        border-radius: 15px;
        padding: 2rem;
        margin-top: 2rem;
        text-align: center;
    }

    .coins-amount {
        font-family: 'Cinzel', serif;
        font-size: 3rem;
        color: var(--gold);
        font-weight: 700;
    }

    .coins-label {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-container">
    <h1 class="profile-title">👤 MON PROFIL</h1>
    
    <div class="profile-grid">
        {{-- SIDEBAR --}}
        <div class="profile-sidebar">
            <div class="profile-avatar">
                {{ strtoupper(substr($user['nom_complet'] ?? 'U', 0, 1)) }}
            </div>
            
            <h2 class="profile-name">{{ $user['nom_complet'] ?? 'Utilisateur' }}</h2>
            <p class="profile-member-since">
                Membre depuis {{ \Carbon\Carbon::parse($user['created_at'])->format('Y') }}
            </p>
            
            <button class="profile-edit-btn" onclick="window.location.href='{{ route('profile.edit') }}'">
                <i class="fas fa-edit"></i> Modifier le profil
            </button>
            
            <div class="profile-stats">
                <div class="stat-item">
                    <span>Ayira Coins</span>
                    <span class="stat-value">{{ $user['ayira_coins'] ?? 0 }}</span>
                </div>
                <div class="stat-item">
                    <span>Invitations</span>
                    <span class="stat-value">{{ $user['total_invitations'] ?? 0 }}</span>
                </div>
                @if(isset($coinsInfo))
                <div class="stat-item">
                    <span>Rang</span>
                    <span class="stat-value">#{{ $coinsInfo['leaderboard_position']['rank'] ?? '?' }}</span>
                </div>
                @endif
            </div>
            
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <a href="{{ route('profile.dashboard') }}" 
                   style="display: block; color: var(--ayira-orange); padding: 0.75rem; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; transition: all 0.3s;">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="{{ route('profile.coins') }}" 
                   style="display: block; color: var(--ayira-orange); padding: 0.75rem; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; transition: all 0.3s;">
                    <i class="fas fa-coins"></i> Mes Coins
                </a>
                <a href="{{ route('profile.referral') }}" 
                   style="display: block; color: var(--ayira-orange); padding: 0.75rem; text-decoration: none; border-radius: 8px; margin-bottom: 0.5rem; transition: all 0.3s;">
                    <i class="fas fa-user-plus"></i> Parrainage
                </a>
                <a href="{{ route('orders.index') }}" 
                   style="display: block; color: var(--ayira-orange); padding: 0.75rem; text-decoration: none; border-radius: 8px; transition: all 0.3s;">
                    <i class="fas fa-shopping-bag"></i> Mes Commandes
                </a>
            </div>
        </div>
        
        {{-- MAIN CONTENT --}}
        <div class="profile-main">
            <h3 class="section-title">Informations personnelles</h3>
            
            <div class="info-grid">
                <div class="info-group">
                    <label class="info-label">Nom complet</label>
                    <input type="text" 
                           class="info-value" 
                           value="{{ $user['nom_complet'] ?? '' }}" 
                           readonly>
                </div>
                
                <div class="info-group">
                    <label class="info-label">Email</label>
                    <input type="email" 
                           class="info-value" 
                           value="{{ $user['email'] ?? '' }}" 
                           readonly>
                </div>
                
                @if(isset($user['pseudo']))
                <div class="info-group">
                    <label class="info-label">Pseudo</label>
                    <input type="text" 
                           class="info-value" 
                           value="{{ $user['pseudo'] }}" 
                           readonly>
                </div>
                @endif
                
                @if(isset($user['pays']))
                <div class="info-group">
                    <label class="info-label">Pays</label>
                    <input type="text" 
                           class="info-value" 
                           value="{{ $user['pays'] }}" 
                           readonly>
                </div>
                @endif
                
                @if(isset($user['invitation_code']))
                <div class="info-group">
                    <label class="info-label">Code d'invitation</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" 
                               class="info-value" 
                               id="invitationCode"
                               value="{{ $user['invitation_code'] }}" 
                               readonly
                               style="flex: 1;">
                        <button onclick="copyInvitationCode()" 
                                style="background: var(--ayira-orange); color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 10px; cursor: pointer; font-weight: 600;">
                            <i class="fas fa-copy"></i> Copier
                        </button>
                    </div>
                </div>
                @endif
            </div>
            
            {{-- SECTION AYIRA COINS --}}
            @if(isset($coinsInfo))
            <div class="coins-section">
                <p class="coins-label">💰 Mes Ayira Coins</p>
                <div class="coins-amount">{{ $coinsInfo['player_info']['total_coins'] ?? 0 }}</div>
                <p style="color: rgba(255, 255, 255, 0.6); margin-top: 1rem; font-size: 0.9rem;">
                    Vous êtes classé #{{ $coinsInfo['leaderboard_position']['rank'] ?? '?' }} 
                    sur {{ $coinsInfo['leaderboard_position']['total_players'] ?? '?' }} joueurs
                </p>
                
                <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1.5rem;">
                    <a href="{{ route('profile.coins') }}" 
                       class="profile-edit-btn" 
                       style="width: auto; padding: 0.8rem 1.5rem; display: inline-block; text-decoration: none;">
                        <i class="fas fa-chart-line"></i> Détails
                    </a>
                    <a href="{{ route('profile.referral') }}" 
                       class="profile-edit-btn" 
                       style="width: auto; padding: 0.8rem 1.5rem; display: inline-block; text-decoration: none; background: linear-gradient(135deg, #27ae60, #2ecc71);">
                        <i class="fas fa-gift"></i> Gagner plus
                    </a>
                </div>
            </div>
            @endif
            
            {{-- BOUTON MODIFIER --}}
            <div style="margin-top: 2rem;">
                <a href="{{ route('profile.edit') }}" 
                   class="profile-edit-btn">
                    <i class="fas fa-edit"></i> Modifier mes informations
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyInvitationCode() {
    const code = document.getElementById('invitationCode');
    code.select();
    document.execCommand('copy');
    
    const btn = event.target.closest('button');
    const originalContent = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Copié!';
    btn.style.background = '#27ae60';
    
    setTimeout(() => {
        btn.innerHTML = originalContent;
        btn.style.background = 'var(--ayira-orange)';
    }, 2000);
}
</script>
@endpush