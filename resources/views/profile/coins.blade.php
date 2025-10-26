@extends('layouts.app')

@section('title', 'AYIRA - Mes Pièces')

@push('styles')
<style>
    .coins-container {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .coins-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .coins-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .coins-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 4rem;
    }

    .coins-card {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(211, 47, 47, 0.1));
        border: 1px solid rgba(243, 156, 18, 0.3);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
    }

    .coins-icon {
        font-size: 3rem;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .coins-label {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
    }

    .coins-value {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .coins-subtext {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .rank-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 4rem;
        text-align: center;
    }

    .rank-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
    }

    .rank-display {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .rank-item {
        padding: 1.5rem;
    }

    .rank-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold);
    }

    .rank-label {
        color: rgba(255, 255, 255, 0.6);
        margin-top: 0.5rem;
    }

    .referral-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 4rem;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
    }

    .referral-code {
        background: rgba(26, 26, 26, 0.5);
        border: 2px dashed rgba(243, 156, 18, 0.3);
        border-radius: 8px;
        padding: 1.5rem;
        text-align: center;
        margin-bottom: 2rem;
    }

    .code-label {
        display: block;
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 0.75rem;
    }

    .code-value {
        font-family: 'Courier New', monospace;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--gold);
        margin-bottom: 1rem;
        word-break: break-all;
    }

    .copy-btn {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 600;
    }

    .copy-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .referrals-list {
        margin-top: 2rem;
    }

    .referral-item {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .referral-info {
        flex: 1;
    }

    .referral-name {
        color: white;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .referral-date {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .referral-reward {
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid rgba(76, 175, 80, 0.3);
        color: #81c784;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
    }

    .gains-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 2rem;
    }

    .gains-table th {
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .gains-table td {
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
    }

    .gains-table tr:hover {
        background: rgba(255, 255, 255, 0.02);
    }

    .gains-amount {
        color: var(--gold);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .coins-container {
            padding: 2rem 1rem;
        }

        .coins-title {
            font-size: 1.8rem;
        }

        .coins-grid {
            grid-template-columns: 1fr;
        }

        .rank-display {
            grid-template-columns: 1fr;
        }

        .referral-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="coins-container">
    <div class="coins-header">
        <h1 class="coins-title">Mes Pièces NERRE</h1>
        <p style="color: rgba(255, 255, 255, 0.6);">Gagnez et échangez vos pièces pour des réductions</p>
    </div>

    <!-- Cartes principales -->
    <div class="coins-grid">
        <!-- Solde total -->
        <div class="coins-card">
            <div class="coins-icon"><i class="fas fa-coins"></i></div>
            <div class="coins-label">Solde Total</div>
            <div class="coins-value">{{ number_format($coinsInfo['player_info']['total_coins'] ?? 0) }}</div>
            <div class="coins-subtext">Pièces disponibles</div>
        </div>

        <!-- Pièces des parrainages -->
        <div class="coins-card">
            <div class="coins-icon"><i class="fas fa-share-alt"></i></div>
            <div class="coins-label">Gains par Parrainage</div>
            <div class="coins-value">
                {{ number_format($coinsInfo['parrainage_stats']['coins_from_invitations'] ?? 0) }}
            </div>
            <div class="coins-subtext">
                {{ $coinsInfo['parrainage_stats']['total_invitations'] ?? 0 }} parrainages
            </div>
        </div>

        <!-- Classement -->
        <div class="coins-card">
            <div class="coins-icon"><i class="fas fa-trophy"></i></div>
            <div class="coins-label">Classement</div>
            <div class="coins-value">
                #{{ $coinsInfo['leaderboard_position']['rank'] ?? 'N/A' }}
            </div>
            <div class="coins-subtext">
                sur {{ $coinsInfo['leaderboard_position']['total_players'] ?? 0 }} joueurs
            </div>
        </div>
    </div>

    <!-- Section Classement -->
    <div class="rank-section">
        <h2 class="rank-title">Mon Classement</h2>
        <div class="rank-display">
            <div class="rank-item">
                <div class="rank-label">Position</div>
                <div class="rank-number">#{{ $coinsInfo['leaderboard_position']['rank'] ?? 0 }}</div>
            </div>
            <div class="rank-item">
                <div class="rank-label">Total Joueurs</div>
                <div class="rank-number">{{ $coinsInfo['leaderboard_position']['total_players'] ?? 0 }}</div>
            </div>
            <div class="rank-item">
                <div class="rank-label">Percentile</div>
                <div class="rank-number">{{ $coinsInfo['leaderboard_position']['percentile'] ?? 0 }}%</div>
            </div>
        </div>
    </div>

    <!-- Section Parrainage -->
    @if($coinsInfo['parrainage_stats'] ?? false)
    <div class="referral-section">
        <h2 class="section-title">Programme de Parrainage</h2>

        <div class="referral-code">
            <span class="code-label">Votre code de parrainage unique</span>
            <div class="code-value">{{ $coinsInfo['player_info']['invitation_code'] ?? 'N/A' }}</div>
            <button class="copy-btn" onclick="copyToClipboard('{{ $coinsInfo['player_info']['invitation_code'] ?? '' }}')">
                <i class="fas fa-copy"></i> Copier le code
            </button>
        </div>

        <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); 
                    border-radius: 8px; padding: 1rem; color: #81c784; margin-bottom: 2rem;">
            <i class="fas fa-info-circle"></i>
            Gagnez <strong>100 pièces</strong> pour chaque ami qui s'inscrit avec votre code!
        </div>

        @if(!empty($coinsInfo['parrainages']) && count($coinsInfo['parrainages']) > 0)
        <h3 style="color: white; margin-top: 2rem; margin-bottom: 1rem;">Vos Parrainages ({{ count($coinsInfo['parrainages']) }})</h3>
        <div class="referrals-list">
            @foreach($coinsInfo['parrainages'] as $referral)
            <div class="referral-item">
                <div class="referral-info">
                    <div class="referral-name">{{ $referral['nom_complet'] ?? 'Utilisateur' }}</div>
                    <div class="referral-date">
                        Inscrit le {{ $referral['date_verification'] ?? 'N/A' }}
                    </div>
                </div>
                <div class="referral-reward">
                    +{{ number_format($referral['coins_gagne'] ?? 0) }} pièces
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="color: rgba(255, 255, 255, 0.5); text-align: center; padding: 2rem;">
            Vous n'avez pas encore de parrainages. Partagez votre code avec vos amis!
        </p>
        @endif
    </div>
    @endif

    <!-- Historique des gains -->
    @if(!empty($coinsInfo['recent_gains']) && count($coinsInfo['recent_gains']) > 0)
    <div class="referral-section">
        <h2 class="section-title">Historique Récent (30 jours)</h2>
        <table class="gains-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Pièces Gagnées</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coinsInfo['recent_gains'] as $gain)
                <tr>
                    <td>{{ $gain['description'] ?? '-' }}</td>
                    <td>
                        @switch($gain['type'] ?? 'autre')
                            @case('invitation')
                                <span style="color: var(--ayira-orange);">Parrainage</span>
                            @break
                            @case('purchase')
                                <span style="color: #81c784;">Achat</span>
                            @break
                            @case('achievement')
                                <span style="color: var(--gold);">Succès</span>
                            @break
                            @default
                                <span style="color: rgba(255, 255, 255, 0.6);">Autre</span>
                        @endswitch
                    </td>
                    <td class="gains-amount">+{{ number_format($gain['coins'] ?? 0) }}</td>
                    <td>{{ $gain['date'] ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target;
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copié!';
        btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
        
        setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
        }, 2000);
    }).catch(() => {
        alert('Erreur lors de la copie');
    });
}
</script>
@endpush