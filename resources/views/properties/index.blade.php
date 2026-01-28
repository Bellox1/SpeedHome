@extends('layouts.public')

@section('content')
<style>
    .search-hero-advanced {
        min-height: 480px;
        background: linear-gradient(rgba(11, 48, 55, 0.85), rgba(40, 98, 58, 0.7)), url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        padding: 4rem 1rem;
        margin-bottom: 5rem;
    }
    .hero-content-box {
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        text-align: center;
    }
    .search-input-premium {
        background: white;
        border-radius: 24px;
        padding: 1.5rem;
        display: flex;
        gap: 1.5rem;
        box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        max-width: 900px;
        margin: 3.5rem auto;
        border: 1px solid rgba(255,255,255,0.1);
    }
    @media (max-width: 768px) {
        .search-hero-advanced { min-height: 600px; padding: 2rem 1rem; }
        .search-input-premium {
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.5rem;
            margin: 2rem auto;
        }
        .search-field {
            border-right: none !important;
            padding-right: 0 !important;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }
    }
</style>

<section class="search-hero-advanced">
    <div class="hero-content-box">
        <h1 style="font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 800; color: white; margin-bottom: 1rem; text-shadow: 0 2px 12px rgba(0,0,0,0.3); letter-spacing: -1px;">Trouvez votre <span style="color: var(--secondary-main)">pépite</span> immo.</h1>
        <p style="color: rgba(255,255,255,0.95); font-size: 1.25rem; font-weight: 500; letter-spacing: 0.5px;">Explorez le meilleur de l'immobilier au Bénin</p>
        
        <form action="{{ route('properties.index') }}" method="GET" class="search-input-premium">
            <div class="search-field" style="border-right: 1px solid #f1f5f9; padding-right: 1.5rem; flex: 1.2; text-align: left;">
                <label style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.6rem; display: block; letter-spacing: 1px;">Où recherchez-vous ?</label>
                <input type="text" name="city" placeholder="Ex: Abomey-Calavi" value="{{ request('city') }}" style="width: 100%; border: none; font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); outline: none; background: transparent;">
            </div>
            
            <div class="search-field" style="border-right: 1px solid #f1f5f9; padding-right: 1.5rem; flex: 1; text-align: left;">
                <label style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.6rem; display: block; letter-spacing: 1px;">Type de bien</label>
                <select name="type" style="width: 100%; border: none; font-size: 1.15rem; font-weight: 700; color: var(--primary-dark); outline: none; background: transparent; cursor: pointer;">
                    <option value="">Tout voir</option>
                    <option value="chambre" {{ request('type') == 'chambre' ? 'selected' : '' }}>Chambre</option>
                    <option value="studio" {{ request('type') == 'studio' ? 'selected' : '' }}>Studio</option>
                    <option value="appartement" {{ request('type') == 'appartement' ? 'selected' : '' }}>Appartement</option>
                </select>
            </div>

            <div style="display:flex; align-items:center;">
                <button type="submit" class="btn-primary" style="padding: 1.1rem 3rem; background: var(--secondary-grad); border: none; width: 100%; font-size: 1rem; font-weight: 800;">
                    RECHERCHER
                </button>
            </div>
        </form>

        <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; justify-content: center; padding-bottom: 1rem;">
            <a href="{{ route('properties.index') }}" class="pill {{ !request('type') ? 'active' : '' }}" style="background: {{ !request('type') ? 'var(--secondary-main)' : 'rgba(255,255,255,0.15)' }}; color: white; border: 1px solid {{ !request('type') ? 'var(--secondary-main)' : 'rgba(255,255,255,0.25)' }}; font-weight: 700; padding: 0.7rem 1.8rem; border-radius: 40px; transition: all 0.3s ease;">Tous les biens</a>
            <a href="{{ route('properties.index', ['type' => 'chambre']) }}" class="pill {{ request('type') == 'chambre' ? 'active' : '' }}" style="background: {{ request('type') == 'chambre' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.15)' }}; color: white; border: 1px solid {{ request('type') == 'chambre' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.25)' }}; font-weight: 700; padding: 0.7rem 1.8rem; border-radius: 40px; transition: all 0.3s ease;">Chambres</a>
            <a href="{{ route('properties.index', ['type' => 'studio']) }}" class="pill {{ request('type') == 'studio' ? 'active' : '' }}" style="background: {{ request('type') == 'studio' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.15)' }}; color: white; border: 1px solid {{ request('type') == 'studio' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.25)' }}; font-weight: 700; padding: 0.7rem 1.8rem; border-radius: 40px; transition: all 0.3s ease;">Studios</a>
            <a href="{{ route('properties.index', ['type' => 'appartement']) }}" class="pill {{ request('type') == 'appartement' ? 'active' : '' }}" style="background: {{ request('type') == 'appartement' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.15)' }}; color: white; border: 1px solid {{ request('type') == 'appartement' ? 'var(--secondary-main)' : 'rgba(255,255,255,0.25)' }}; font-weight: 700; padding: 0.7rem 1.8rem; border-radius: 40px; transition: all 0.3s ease;">Appartements</a>
        </div>
    </div>
</section>

<div class="container">
    <div style="margin-bottom: 4rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.25rem;">
        <h2 style="font-size: 2.2rem; color: var(--primary-dark); font-weight: 800; letter-spacing: -0.5px;">Résultats ({{ $properties->total() }})</h2>
        <div style="color: var(--text-muted); font-weight: 700; font-size: 1rem; background: white; padding: 0.6rem 1.2rem; border-radius: 12px; border: 1px solid #f1f5f9; box-shadow: var(--shadow-small);">
            <i class="fas fa-check-circle" style="color: var(--secondary-main); margin-right: 0.5rem;"></i> Logements audités SPEED HOME
        </div>
    </div>

    <div class="property-grid">
        @forelse($properties as $property)
            <div class="property-card">
                <div class="property-img">
                    @if($property->photos->count() > 0)
                        <img src="{{ asset('storage/' . $property->photos->first()->path) }}" alt="{{ $property->title }}">
                    @else
                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#f8fafc; color:#cbd5e1;">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    @endif
                    <div class="badge" style="background: var(--primary-grad);">{{ strtoupper($property->type) }}</div>
                </div>
                <div class="property-info" style="padding: 2.5rem;">
                    <div style="font-size: 1.8rem; font-weight: 800; color: var(--secondary-main); margin-bottom: 0.6rem;">
                        {{ number_format($property->public_price ?? $property->monthly_rent, 0, ',', ' ') }} <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">FCFA/mois</span>
                    </div>
                    <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1rem; color: var(--primary-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; letter-spacing: -0.3px;">{{ $property->title }}</h3>
                    
                    <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--text-muted); margin-bottom: 2.2rem; font-size: 1rem; font-weight: 600;">
                        <i class="fas fa-map-marker-alt" style="color: var(--secondary-main)"></i> {{ $property->neighborhood }}, {{ $property->city }}
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9;">
                        <div style="text-align: center;">
                            <div style="font-size: 1.15rem; font-weight: 800; color: var(--primary-dark);">{{ $property->rooms }}</div>
                            <div style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted); font-weight: 800; letter-spacing: 0.5px;">Pièces</div>
                        </div>
                        <div style="text-align: center; border-left: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9;">
                            <div style="font-size: 1.15rem; font-weight: 800; color: var(--primary-dark);"><i class="fas fa-{{ $property->is_furnished ? 'couch' : 'times' }}" style="font-size: 0.95rem; color: var(--secondary-main);"></i></div>
                            <div style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted); font-weight: 800; letter-spacing: 0.5px;">Meublé</div>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 1.15rem; font-weight: 800; color: var(--primary-dark);">{{ $property->months_advance }}</div>
                            <div style="font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted); font-weight: 800; letter-spacing: 0.5px;">Mois Av.</div>
                        </div>
                    </div>

                    <a href="{{ route('properties.show', $property) }}" class="btn-primary" style="display:block; text-align:center; width:100%; margin-top: 2rem; background: var(--primary-dark); color: white; border: none; font-weight: 800; padding: 1.2rem;">
                        DÉCOUVRIR LES DÉTAILS
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 8rem 2rem; background: #fcfcfc; border-radius: 40px; border: 2px dashed #f1f5f9;">
                <div style="width: 90px; height: 90px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2.5rem; box-shadow: var(--shadow-small);">
                    <i class="fas fa-search fa-2x" style="color: var(--secondary-main);"></i>
                </div>
                <h3 style="font-size: 1.8rem; color: var(--primary-dark); margin-bottom: 1.2rem; font-weight: 800;">Aucun trésor trouvé</h3>
                <p style="color: var(--text-muted); font-weight: 600; font-size: 1.1rem;">Essayez d'élargir votre zone de recherche ou modifiez vos filtres.</p>
            </div>
        @endforelse
    </div>

    <div style="margin: 6rem 0; display: flex; justify-content: center;">
        {{ $properties->links() }}
    </div>
</div>
@endsection
