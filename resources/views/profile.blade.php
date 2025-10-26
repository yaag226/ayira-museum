<!-- ========================================
     resources/views/profile.blade.php
     ======================================== -->
@extends('layouts.app')
@section('title', 'AYIRA - Mon Profil')
@section('content')
<div style="padding: 3rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 3rem;">👤 MON PROFIL</h1>
    
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2rem; text-align: center;">
            <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; font-size: 4rem;">👤</div>
            <h2 style="font-family: 'Cinzel', serif; color: var(--white); margin-bottom: 0.5rem;">Utilisateur AYIRA</h2>
            <p style="color: rgba(255, 255, 255, 0.6);">Membre depuis 2025</p>
            <button style="margin-top: 1.5rem; width: 100%; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 0.8rem; border: none; border-radius: 25px; cursor: pointer;">
                <i class="fas fa-edit"></i> Modifier le profil
            </button>
        </div>

        <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2rem;">
            <h3 style="font-family: 'Cinzel', serif; color: var(--ayira-orange); margin-bottom: 1.5rem; font-size: 1.8rem;">Informations personnelles</h3>
            <div style="margin-bottom: 1rem;">
                <label style="color: rgba(255, 255, 255, 0.7); display: block; margin-bottom: 0.5rem;">Nom complet</label>
                <input type="text" value="Utilisateur AYIRA" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="color: rgba(255, 255, 255, 0.7); display: block; margin-bottom: 0.5rem;">Email</label>
                <input type="email" value="user@ayira.com" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="color: rgba(255, 255, 255, 0.7); display: block; margin-bottom: 0.5rem;">Pays</label>
                <input type="text" value="Burkina Faso" style="width: 100%; padding: 0.8rem; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white;">
            </div>
            <button style="margin-top: 1.5rem; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem 2rem; border: none; border-radius: 25px; cursor: pointer; font-size: 1.1rem;">
                <i class="fas fa-save"></i> Sauvegarder les modifications
            </button>
        </div>
    </div>
</div>
@endsection
