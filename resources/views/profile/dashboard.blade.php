@extends('layouts.app')

@section('title', 'AYIRA - Mon Tableau de Bord')

@push('styles')
<style>
    .profile-container {
        padding: 4rem 2rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .profile-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3rem;
    }

    .profile-title {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--ayira-orange);
    }

    .profile-nav {
        display: flex;
        gap: 1rem;
    }

    .nav-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(243, 156, 18, 0.2);
        color: rgba(255, 255, 255, 0.8);
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s;
    }

    .nav-btn:hover,
    .nav-btn.active {
        background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red));
        border-color: transparent;
        color: white;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        transition: all 0.3s;
    }

    .dashboard-card:hover {
        border-color: var(--ayira-orange);
        transform: translateY(-4px);
    }

    .card-icon {
        font-size: 2.5rem;
        color: var(--ayira-orange);
        margin-bottom: 1rem;
    }

    .card-title {
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        color: white;
        margin-bottom: 0.5rem;
    }

    .card-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .card-text {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .card-link {
        display: inline-block;
        margin-top: 1rem;
        color: var(--ayira-orange);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .card-link:hover {
        transform: translateX(5px);
    }

    .stats-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 3rem;
    }

    .stats-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .stat-box {
        text-align: center;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.95rem;
    }

    .recent-orders {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 2rem;
        overflow-x: auto;
    }

    .orders-title {
        font-family: 'Cinzel', serif;
        font-size: 1.5rem;
        color: var(--ayira-orange);
        margin-bottom: 2rem;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table th {
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .orders-table td {
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
    }

    .orders-table tr:hover {
        background: rgba(255, 255, 255, 0.02);
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-completed {
        background: rgba(76, 175, 80, 0.2);
        color: #4caf50;
    }

    .status-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #fbc02d;
    }

    .status-cancelled {
        background: rgba(211, 47, 47, 0.2);
        color: #d32f2f;
    }

    .view-link {
        color: var(--ayira-orange);
        text-decoration: none;
        font-weight: 600;
    }

    .view-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .profile-nav {
            flex-wrap: wrap;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .orders-table {
            font-size: 0.9rem;
        }

        .orders-table th,
        .orders-table td {
            padding: 0.75rem;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <h1 class="profile-title">Mon Tableau de Bord</h1>
        <div class="profile-nav">
            <a href="{{ route('profile.index') }}" class="nav-btn">
                <i class="fas fa-user"></i> Profil
            </a>
            <a href="{{ route('profile.coins') }}" class="nav-btn">
                <i class="fas fa-coins"></i> Pièces
            </a>
            <a href="{{ route('profile.downloads') }}" class="nav-btn">
                <i class="fas fa-download"></i> Téléchargements
            </a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="nav-btn" style="cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    <!-- Cartes principales -->
    <div class="dashboard-grid">
        <!-- Informations utilisateur -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-user-circle"></i></div>
            <h3 class="card-title">Profil</h3>
            <p class="card-text">
                {{ session('user.nom_complet') ?? 'Utilisateur' }}<br>
                <small style="color: rgba(255, 255, 255, 0.4);">{{ session('user.email') ?? '' }}</small>
            </p>
            <a href="{{ route('profile.edit') }}" class="card-link">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>

        <!-- Pièces AYIRA -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-coins"></i></div>
            <h3 class="card-title">Pièces NERRE</h3>
            <div class="card-value">{{ number_format(session('user.ayira_coins') ?? 0) }}</div>
            <a href="{{ route('profile.coins') }}" class="card-link">
                <i class="fas fa-arrow-right"></i> Voir détails
            </a>
        </div>

        <!-- Commandes -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-shopping-bag"></i></div>
            <h3 class="card-title">Mes Commandes</h3>
            <p class="card-text">Gérez vos achats et suivez vos commandes</p>
            <a href="{{ route('orders.index') }}" class="card-link">
                <i class="fas fa-arrow-right"></i> Voir mes commandes
            </a>
        </div>

        <!-- Mes Likes -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-heart"></i></div>
            <h3 class="card-title">Mes Favoris</h3>
            <p class="card-text">Découvrez les œuvres que vous avez aimées</p>
            <a href="{{ route('marketplace.likes') }}" class="card-link">
                <i class="fas fa-arrow-right"></i> Voir favoris
            </a>
        </div>

        <!-- Téléchargements -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-download"></i></div>
            <h3 class="card-title">Téléchargements</h3>
            <p class="card-text">Accédez à vos fichiers téléchargés</p>
            <a href="{{ route('profile.downloads') }}" class="card-link">
                <i class="fas fa-arrow-right"></i> Voir fichiers
            </a>
        </div>

        <!-- Parrainage -->
        <div class="dashboard-card">
            <div class="card-icon"><i class="fas fa-share-alt"></i></div>
            <h3 class="card-title">Parrainage</h3>
            <p class="card-text">Gagnez des pièces en parrainant vos amis</p>
            <a href="{{ route('profile.referral') }}" class="card-link">
                <i class="fas fa-arrow-right"></i> Voir programme
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-section">
        <h2 class="stats-title">Statistiques</h2>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number">{{ $totalOrders ?? 0 }}</div>
                <div class="stat-label">Commandes effectuées</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">{{ $totalSpent ?? 0 }}</div>
                <div class="stat-label">Total dépensé (FCFA)</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">{{ $totalLikes ?? 0 }}</div>
                <div class="stat-label">Œuvres aimées</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">{{ $memberSince ?? 'N/A' }}</div>
                <div class="stat-label">Membre depuis</div>
            </div>
        </div>
    </div>

    <!-- Commandes récentes -->
    @if(!empty($recentOrders) && count($recentOrders) > 0)
    <div class="recent-orders">
        <h2 class="orders-title">Commandes Récentes</h2>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Numéro de commande</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>#{{ $order['number'] ?? '-' }}</td>
                    <td>{{ $order['created_at'] ?? '-' }}</td>
                    <td>{{ number_format($order['total'] ?? 0, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @php
                            $statusClass = 'status-pending';
                            $statusText = $order['status'] ?? 'En attente';
                            
                            if ($order['status'] == 'completed') {
                                $statusClass = 'status-completed';
                                $statusText = 'Complétée';
                            } elseif ($order['status'] == 'cancelled') {
                                $statusClass = 'status-cancelled';
                                $statusText = 'Annulée';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order['number']) }}" class="view-link">
                            Voir détails
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection