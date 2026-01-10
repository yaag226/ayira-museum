<!-- ========================================
     resources/views/about.blade.php
     ======================================== -->
@extends('layouts.app')
@section('title', 'AYIRA - À propos')
@section('content')
<div style="padding: 3rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2rem;">ℹ️ À PROPOS D'AYIRA</h1>
    
    <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 3rem; line-height: 1.8; color: rgba(255, 255, 255, 0.8);">
        <h2 style="font-family: 'Cinzel', serif; color: var(--ayira-orange); margin-bottom: 1.5rem;">Notre Mission</h2>
        <p style="margin-bottom: 2rem; font-size: 1.1rem;">
            AYIRA est né d'une vision : rendre la richesse culturelle africaine accessible au monde entier à travers les technologies immersives. Notre musée virtuel combine patrimoine ancestral et innovation numérique pour créer une expérience unique et éducative.
        </p>

        <h2 style="font-family: 'Cinzel', serif; color: var(--ayira-orange); margin-bottom: 1.5rem;">Notre Histoire</h2>
        <p style="margin-bottom: 2rem; font-size: 1.1rem;">
            Fondé en 2025, par Ibrah Jacob KONFE  founder of MossHigh Studios UI & UX | AR & VR | 3D and Virtual Xperience et Medaillé d’Or en Creation Numerique aux IX jeux de la Francophonie & Developper par YANKININ Abdoulaye Aliou Gande  Digital Engineering  Student | Game Developer, Mobile/Web Developer & VR, AYIRA veut etre la référence en matière de patrimoine culturel africain numérique. notre mission c'est de valoriser plus de 5000 œuvres référencées et avoir des partenariats avec 50 pays africains, tout en continuant d'enrichir notre collection chaque jour.
        </p>

        <h2 style="font-family: 'Cinzel', serif; color: var(--ayira-orange); margin-bottom: 1.5rem;">Nos Valeurs</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
            <div style="background: rgba(243, 156, 18, 0.1); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--ayira-orange);">
                <h4 style="color: var(--ayira-orange); margin-bottom: 0.5rem;">🌍 Préservation</h4>
                <p>Protéger et valoriser le patrimoine culturel africain</p>
            </div>
            <div style="background: rgba(243, 156, 18, 0.1); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--ayira-orange);">
                <h4 style="color: var(--ayira-orange); margin-bottom: 0.5rem;">🎓 Éducation</h4>
                <p>Transmettre les connaissances aux générations futures</p>
            </div>
            <div style="background: rgba(243, 156, 18, 0.1); padding: 1.5rem; border-radius: 10px; border-left: 4px solid var(--ayira-orange);">
                <h4 style="color: var(--ayira-orange); margin-bottom: 0.5rem;">🚀 Innovation</h4>
                <p>Utiliser les technologies de pointe pour l'accessibilité</p>
            </div>
        </div>

        <div style="margin-top: 3rem; text-align: center;">
            <a href="{{ route('metaverse') }}" style="display: inline-block; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem 2.5rem; border-radius: 25px; text-decoration: none; font-size: 1.2rem; font-weight: 600;">
                Découvrir le Musée Virtuel 3D
            </a>
        </div>
    </div>
</div>
@endsection
