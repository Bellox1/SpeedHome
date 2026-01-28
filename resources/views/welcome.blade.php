@extends('layouts.public')

@section('content')
<style>
    .hero-advanced {
        height: 90vh;
        background: linear-gradient(rgba(11, 48, 55, 0.9), rgba(40, 98, 58, 0.7)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        padding: 0 5%;
    }
    .hero-glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 4rem;
        border-radius: 40px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 900px;
        animation: fadeInUp 1s ease-out;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .feature-card {
        padding: 3rem;
        background: white;
        border-radius: 32px;
        box-shadow: 0 20px 40px rgba(11, 48, 55, 0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #f8f8f8;
    }
    .feature-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px rgba(11, 48, 55, 0.1);
    }
    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 2rem;
    }
</style>

<div class="hero-advanced">
    <div class="container" style="display: flex; justify-content: center;">
        <div class="hero-glass">
            <div style="margin-bottom: 2rem; display: inline-flex; align-items: center; gap: 0.8rem; background: var(--secondary-grad); padding: 0.6rem 1.5rem; border-radius: 30px; font-size: 0.85rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <i class="fas fa-bolt-lightning"></i> Fast Track Real Estate
            </div>
            <h1 style="font-size: clamp(2.5rem, 8vw, 4.5rem); font-weight: 800; line-height: 1.1; margin-bottom: 2rem; color: #ffffff; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">Vivez l'immobilier à la vitesse <br><span style="color: var(--secondary-main)">SPEED HOME</span></h1>
            <p style="font-size: clamp(1rem, 3vw, 1.3rem); opacity: 0.95; max-width: 700px; margin: 0 auto 4rem; line-height: 1.6; color: rgba(255,255,255,0.9); font-weight: 500;">La plateforme élite pour trouver un logement au Bénin. Plus qu'une recherche, une expérience premium, rapide et sécurisée.</p>
            
            <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('properties.index') }}" class="btn-primary" style="padding: 1.2rem 3rem; font-size: 1.1rem; border: none; min-width: 250px;">Explorer les pépites</a>
                <a href="{{ route('register') }}" class="btn-primary" style="padding: 1.2rem 3rem; font-size: 1.1rem; background: white; color: var(--primary-dark); border: none; min-width: 250px;">Devenir Propriétaire</a>
            </div>
        </div>
    </div>
</div>

<section class="section" style="background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2 style="font-size: clamp(2rem, 5vw, 3rem); color: var(--primary-dark); font-weight: 800; margin-bottom: 1rem;">Pourquoi SPEED HOME ?</h2>
            <p style="color: var(--text-muted); font-size: 1.2rem; font-weight: 500;">L'excellence opérationnelle au service de votre confort.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; margin-top: 5rem;">
            <div class="feature-card">
                <div class="icon-box" style="background: rgba(19, 78, 94, 0.1); color: var(--secondary-main);">
                    <i class="fas fa-gauge-high"></i>
                </div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1.2rem; font-weight: 800; color: var(--primary-dark);">Vitesse Record</h3>
                <p style="color: var(--text-muted); line-height: 1.8; font-weight: 500;">Visitez et validez votre futur logement en moins de 24h grâce à notre réseau d'agents hyper-réactifs.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box" style="background: rgba(40, 98, 58, 0.1); color: var(--success-main);">
                    <i class="fas fa-gem"></i>
                </div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1.2rem; font-weight: 800; color: var(--primary-dark);">Selection Premium</h3>
                <p style="color: var(--text-muted); line-height: 1.8; font-weight: 500;">Oubliez les taudis. Chaque annonce sur SPEED HOME est rigoureusement auditée selon des standards de luxe.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box" style="background: rgba(40, 98, 58, 0.1); color: var(--secondary-main);">
                    <i class="fas fa-handshake-angle"></i>
                </div>
                <h3 style="font-size: 1.5rem; margin-bottom: 1.2rem; font-weight: 800; color: var(--primary-dark);">Service Conciergerie</h3>
                <p style="color: var(--text-muted); line-height: 1.8; font-weight: 500;">On s'occupe de tout : paperasse, état des lieux et facilitation avec le bailleur. Zéro stress.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--bg-light); border-radius: 60px 60px 0 0;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:4rem; flex-wrap: wrap; gap: 2rem;">
            <div>
                <h2 style="font-size: 2.5rem; color: var(--primary-dark); font-weight: 800;">Dernières Opportunités</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 0.5rem; font-weight: 500;">Saisissez votre chance avant les autres.</p>
            </div>
            <a href="{{ route('properties.index') }}" style="color: var(--secondary-main); font-weight: 700; text-decoration:none; display:flex; align-items:center; gap:0.5rem; font-size: 1.1rem;">
                Voir tout le catalogue <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        @php
            $latestProperties = \App\Models\Property::where('status', 'published')->latest()->take(3)->get();
        @endphp

        <div class="property-grid">
            @foreach($latestProperties as $property)
                <div class="property-card" style="border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
                    <div class="property-img">
                        @if($property->photos->count() > 0)
                            <img src="{{ asset('storage/' . $property->photos->first()->path) }}" style="width:100%; height:100%; object-fit:cover;">
                        @endif
                        <div class="badge" style="background: var(--secondary-grad);">{{ ucfirst($property->type) }}</div>
                    </div>
                    <div class="property-info" style="padding: 2.5rem;">
                        <div style="font-size: 1.8rem; font-weight: 800; color: var(--secondary-main); margin-bottom: 0.5rem;">
                            {{ number_format($property->public_price ?? $property->monthly_rent, 0, ',', ' ') }} <small style="font-size: 0.85rem; color: var(--text-muted);">FCFA/mois</small>
                        </div>
                        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; color: var(--primary-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $property->title }}</h3>
                        <div class="property-location" style="margin-bottom: 2rem; font-size: 1rem; font-weight: 500;">
                            <i class="fas fa-map-marker-alt" style="color: var(--secondary-main)"></i> {{ $property->neighborhood }}, {{ $property->city }}
                        </div>
                        <a href="{{ route('properties.show', $property) }}" class="btn-primary" style="display:block; text-align:center; background: var(--primary-dark); border: none; font-size: 0.95rem;">
                            DÉCOUVRIR CE BIEN
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="background: var(--primary-grad); color: white; padding: 10rem 5%; text-align:center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h2 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 2rem;">Prêt à changer de dimension ?</h2>
        <p style="font-size: 1.4rem; opacity: 0.8; margin-bottom: 4rem;">Rejoignez les centaines d'étudiants et de cadres qui ont trouvé leur bonheur avec SPEED HOME.</p>
        <a href="{{ route('register') }}" class="btn-primary" style="background: white; color: var(--primary-dark); padding: 1.5rem 4rem; font-size: 1.2rem; font-weight: 800; border-radius: 20px; border: none;">REJOINDRE L'AVENTURE</a>
    </div>
</section>
@endsection
