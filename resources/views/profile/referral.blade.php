@extends('layouts.app')

@section('title', 'AYIRA - Programme de Parrainage')

@push('styles')
<style>
    .referral-container {
        padding: 4rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .referral-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .referral-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .referral-subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(211, 47, 47, 0.1));
        border: 2px solid var(--gold);
        border-radius: 16px;
        padding: 3rem;
        margin-bottom: 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(243, 156, 18, 0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-icon {
        font-size: 4rem;
        color: var(--gold);
        margin-bottom: 1.5rem;
    }

    .hero-title {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .hero-text {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.2rem;
        line-height: 1.8;
        max-width: 700px;
        margin: 0 auto 2rem;
    }

    .reward-highlight {
        display: inline-block;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 1rem 0;
    }

    /* Code de parrainage */
    .referral-code-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2.5rem;
        margin-bottom: 3rem;
    }

    .code-box {
        background: rgba(26, 26, 26, 0.5);
        border: 3px dashed var(--gold);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .code-label {
        display: block;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 1rem;
    }

    .code-value {
        font-family: 'Courier New', monospace;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold);
        letter-spacing: 4px;
        margin-bottom: 1.5rem;
        word-break: break-all;
    }

    .code-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .code-btn {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .code-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .code-btn.secondary {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.3);
    }

    /* Statistiques */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s;
    }

    .stat-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-4px);
    }

    .stat-icon {
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .stat-value {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
    }

    /* Comment ça marche */
    .how-it-works {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2.5rem;
        margin-bottom: 3rem;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
        text-align: center;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .step-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        position: relative;
    }

    .step-number {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        color: white;
    }

    .step-icon {
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin: 1.5rem 0 1rem;
    }

    .step-title {
        font-size: 1.2rem;
        color: white;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .step-text {
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.6;
    }

    /* Liste des parrainages */
    .referrals-list-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2.5rem;
    }

    .referral-item {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }

    .referral-item:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--ayira-orange);
    }

    .referral-info {
        flex: 1;
    }

    .referral-name {
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }

    .referral-date {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.9rem;
    }

    .referral-reward {
        background: rgba(76, 175, 80, 0.1);
        border: 1px solid rgba(76, 175, 80, 0.3);
        color: #81c784;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    @media (max-width: 768px) {
        .referral-container {
            padding: 2rem 1rem;
        }

        .referral-title {
            font-size: 2rem;
        }

        .hero-section {
            padding: 2rem 1rem;
        }

        .code-value {
            font-size: 1.5rem;
        }

        .code-actions {
            flex-direction: column;
        }

        .code-btn {
            width: 100%;
            justify-content: center;
        }

        .referral-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .steps-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="referral-container">
    <div class="referral-header">
        <h1 class="referral-title">🎁 Programme de Parrainage</h1>
        <p class="referral-subtitle">Partagez AYIRA et gagnez des pièces !</p>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <div class="hero-icon">🎉</div>
            <h2 class="hero-title">Gagnez des récompenses en partageant AYIRA</h2>
            <p class="hero-text">
                Invitez vos amis à rejoindre AYIRA et recevez des pièces à chaque inscription !
                Plus vous parrainez, plus vous gagnez.
            </p>
            <div class="reward-highlight">
                💰 100 Pièces par parrainage
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $coinsInfo['parrainage_stats']['total_invitations'] ?? 0 }}</div>
            <div class="stat-label">Parrainages réussis</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-coins"></i></div>
            <div class="stat-value">{{ number_format($coinsInfo['parrainage_stats']['coins_from_invitations'] ?? 0) }}</div>
            <div class="stat-label">Pièces gagnées</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-trophy"></i></div>
            <div class="stat-value">#{{ $coinsInfo['leaderboard_position']['rank'] ?? 'N/A' }}</div>
            <div class="stat-label">Votre classement</div>
        </div>
    </div>

    <!-- Code de parrainage -->
    <div class="referral-code-section">
        <h2 class="section-title">Votre Code de Parrainage</h2>
        
        <div class="code-box">
            <span class="code-label">Partagez ce code avec vos amis</span>
            <div class="code-value" id="referralCode">{{ $coinsInfo['player_info']['invitation_code'] ?? 'N/A' }}</div>
            
            <div class="code-actions">
                <button class="code-btn" onclick="copyReferralCode()">
                    <i class="fas fa-copy"></i>
                    <span>Copier le code</span>
                </button>
                
                <button class="code-btn secondary" onclick="shareOnWhatsApp()">
                    <i class="fab fa-whatsapp"></i>
                    <span>Partager sur WhatsApp</span>
                </button>
                
                <button class="code-btn secondary" onclick="shareOnFacebook()">
                    <i class="fab fa-facebook"></i>
                    <span>Partager sur Facebook</span>
                </button>
                
                <button class="code-btn secondary" onclick="shareOnTwitter()">
                    <i class="fab fa-twitter"></i>
                    <span>Partager sur Twitter</span>
                </button>
            </div>
        </div>

        <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid rgba(76, 175, 80, 0.3); 
                    border-radius: 10px; padding: 1.5rem; color: #81c784; margin-top: 2rem; text-align: center;">
            <i class="fas fa-info-circle"></i>
            <strong>Comment ça marche :</strong> Votre ami doit utiliser ce code lors de son inscription pour que vous receviez tous les deux vos récompenses !
        </div>
    </div>

    <!-- Comment ça marche -->
    <div class="how-it-works">
        <h2 class="section-title">Comment ça marche ?</h2>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon"><i class="fas fa-share-alt"></i></div>
                <h3 class="step-title">Partagez votre code</h3>
                <p class="step-text">
                    Envoyez votre code de parrainage unique à vos amis par WhatsApp, email ou réseaux sociaux
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon"><i class="fas fa-user-plus"></i></div>
                <h3 class="step-title">Votre ami s'inscrit</h3>
                <p class="step-text">
                    Il utilise votre code lors de son inscription sur AYIRA et crée son compte
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon"><i class="fas fa-gift"></i></div>
                <h3 class="step-title">Recevez vos pièces</h3>
                <p class="step-text">
                    Vous recevez automatiquement 100 pièces NERRE dès que votre ami valide son compte !
                </p>
            </div>
        </div>
    </div>

    <!-- Liste des parrainages -->
    <div class="referrals-list-section">
        <h2 class="section-title">
            Vos Parrainages ({{ count($coinsInfo['parrainages'] ?? []) }})
        </h2>

        @if(!empty($coinsInfo['parrainages']) && count($coinsInfo['parrainages']) > 0)
            @foreach($coinsInfo['parrainages'] as $referral)
            <div class="referral-item">
                <div class="referral-info">
                    <div class="referral-name">
                        <i class="fas fa-user-check" style="color: var(--ayira-orange); margin-right: 0.5rem;"></i>
                        {{ $referral['nom_complet'] ?? 'Utilisateur' }}
                    </div>
                    <div class="referral-date">
                        <i class="far fa-calendar"></i>
                        Inscrit le {{ \Carbon\Carbon::parse($referral['date_verification'] ?? now())->format('d/m/Y') }}
                    </div>
                </div>
                <div class="referral-reward">
                    <i class="fas fa-coins"></i>
                    +{{ number_format($referral['coins_gagne'] ?? 0) }} pièces
                </div>
            </div>
            @endforeach
        @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <h3 style="color: rgba(255, 255, 255, 0.7); margin-bottom: 0.5rem;">
                Aucun parrainage pour le moment
            </h3>
            <p>
                Partagez votre code avec vos amis pour commencer à gagner des pièces !
            </p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const referralCode = '{{ $coinsInfo['player_info']['invitation_code'] ?? '' }}';
const shareMessage = `🎨 Rejoignez-moi sur AYIRA, la plateforme culturelle africaine !\n\nUtilisez mon code de parrainage : ${referralCode}\n\nDécouvrez des œuvres uniques et gagnez des récompenses !\n\n👉 `;
const shareUrl = 'https://ayira.com/register?ref=' + referralCode;

function copyReferralCode() {
    const codeElement = document.getElementById('referralCode');
    const code = codeElement.textContent;
    
    navigator.clipboard.writeText(code).then(() => {
        const btn = event.target.closest('button');
        const originalContent = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-check"></i> <span>Copié !</span>';
        btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
        
        setTimeout(() => {
            btn.innerHTML = originalContent;
            btn.style.background = 'linear-gradient(135deg, var(--ayira-orange), var(--ayira-red))';
        }, 2000);
        
        showNotification('✅ Code copié dans le presse-papier !', 'success');
    }).catch(err => {
        console.error('Erreur de copie:', err);
        showNotification('❌ Erreur lors de la copie', 'error');
    });
}

function shareOnWhatsApp() {
    const message = encodeURIComponent(shareMessage + shareUrl);
    window.open(`https://wa.me/?text=${message}`, '_blank');
}

function shareOnFacebook() {
    const url = encodeURIComponent(shareUrl);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
}

function shareOnTwitter() {
    const text = encodeURIComponent(shareMessage);
    const url = encodeURIComponent(shareUrl);
    window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank');
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? 'rgba(76, 175, 80, 0.9)' : 'rgba(211, 47, 47, 0.9)'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>
@endpush