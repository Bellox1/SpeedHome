@extends('layouts.public')

@section('content')
<style>
    .about-hero {
        background: linear-gradient(rgba(11, 48, 55, 0.85), rgba(11, 48, 55, 0.8)), url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 8rem 1.25rem;
        text-align: center;
    }
    .about-card {
        background: white;
        border-radius: 32px;
        padding: 4rem;
        box-shadow: var(--shadow-small);
        margin-top: -4rem;
        position: relative;
        z-index: 10;
        border: 1px solid #f1f5f9;
        margin-bottom: 5rem;
    }
    @media (max-width: 768px) {
        .about-card { padding: 2rem; margin-top: -2rem; }
    }
</style>

<div class="about-hero">
    <div class="container">
        <h1 style="font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 800; margin-bottom: 1rem;">
            À propos de <i class="fas fa-bolt-lightning" style="color: var(--secondary-main);"></i> SPEED<span style="color: var(--secondary-main);">HOME</span>
        </h1>
        <p style="font-size: 1.25rem; opacity: 0.9; max-width: 700px; margin: 0 auto;">L'excellence immobilière à la vitesse supérieure au Bénin.</p>
    </div>
</div>

<div class="container">
    <div class="about-card">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; align-items: center;">
            <div>
                <h2 style="font-size: 2.2rem; color: var(--primary-dark); margin-bottom: 1.5rem; font-weight: 800;">Notre Mission</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
                    Chez <span style="font-weight: 800; color: var(--primary-dark);"><i class="fas fa-bolt-lightning" style="color: var(--secondary-main); font-size: 0.9em;"></i> SPEED<span style="color: var(--secondary-main);">HOME</span></span>, nous croyons que trouver un logement ne devrait pas être un parcours du combattant. Notre mission est de digitaliser et simplifier le marché immobilier béninois en offrant une plateforme ultra-rapide, sécurisée et premium.
                </p>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--bg-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--secondary-main);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <span style="font-weight: 600;">Logements vérifiés et audités</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--bg-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--secondary-main);">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <span style="font-weight: 600;">Visites planifiées en 24h</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--bg-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--secondary-main);">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <span style="font-weight: 600;">Sécurité et transparence totale</span>
                    </div>
                </div>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80" alt="Immobilier" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-premium);">
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-bottom: 10rem;">
        <h2 style="font-size: 2.2rem; color: var(--primary-dark); margin-bottom: 4rem; font-weight: 800;">Pourquoi nous choisir ?</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <span class="value" style="color: var(--secondary-main);">500+</span>
                <span class="label">Logements Certifiés</span>
            </div>
            <div class="stat-card">
                <span class="value" style="color: var(--secondary-main);">1200+</span>
                <span class="label">Étudiants Logés</span>
            </div>
            <div class="stat-card">
                <span class="value" style="color: var(--secondary-main);">24h</span>
                <span class="label">Temps Moyen de Visite</span>
            </div>
        </div>
    </div>
</div>
@endsection
