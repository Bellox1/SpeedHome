@extends('layouts.owner')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
    <div>
        <h1 style="font-size: 2rem; color: var(--primary-dark); font-weight: 800;">Mes Annonces</h1>
        <p style="color: var(--text-muted);">Gérez votre patrimoine et suivez vos validations en temps réel.</p>
    </div>
    <a href="{{ route('owner.properties.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> Nouveau Logement
    </a>
</div>

<div class="property-grid">
    @forelse($properties as $property)
        <div class="property-card">
            <div class="property-img">
                @if($property->photos->count() > 0)
                    <img src="{{ asset('storage/' . $property->photos->first()->path) }}" alt="{{ $property->title }}">
                @else
                    <div style="width:100%; height:100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image fa-2x" style="color: #cbd5e1"></i>
                    </div>
                @endif
                <div class="badge" style="background: {{ $property->status == 'published' ? 'var(--secondary-main)' : ($property->status == 'pending' ? '#f59e0b' : '#ef4444') }}; cursor: default;">
                    {{ $property->status_label }}
                </div>
            </div>
            <div class="property-info">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--secondary-main); margin-bottom: 0.5rem;">
                    {{ number_format($property->monthly_rent, 0, ',', ' ') }} <small style="font-size: 0.8rem; color: var(--text-muted);">FCFA/mois</small>
                </div>
                <h3 style="font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 1rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $property->title }}</h3>
                
                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.85rem;">
                    <i class="fas fa-calendar-alt"></i> Publié le {{ $property->created_at->format('d/m/Y') }}
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem;">
                    <a href="{{ route('properties.show', $property) }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background: white; color: var(--primary-dark); border: 1px solid #e2e8f0; font-size: 0.85rem; padding: 0.6rem; border-radius: 14px; text-decoration: none; font-weight: 700; transition: all 0.2s;">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                    <a href="{{ route('owner.properties.edit', $property) }}" class="btn-primary" style="font-size: 0.85rem; padding: 0.6rem;">
                        <i class="fas fa-edit"></i> Éditer
                    </a>
                    
                    @if($property->status == 'published')
                        <form action="{{ route('owner.properties.rented', $property) }}" method="POST" style="grid-column: 1 / span 2;">
                            @csrf
                            <button type="submit" class="btn-primary" style="width:100%; background: var(--secondary-main); font-size: 0.85rem; padding: 0.6rem;">
                                <i class="fas fa-check-circle"></i> Marquer comme loué
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1/-1; text-align: center; padding: 6rem; background: white; border-radius: 32px; border: 2px dashed #f1f5f9;">
            <div style="width: 80px; height: 80px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                <i class="fas fa-building-circle-exclamation fa-2x" style="color: #cbd5e1"></i>
            </div>
            <h3 style="color: var(--primary-dark); margin-bottom: 1rem;">Aucune annonce active</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Vous n'avez pas encore publié de logement sur SPEED HOME.</p>
            <a href="{{ route('owner.properties.create') }}" class="btn-primary">
                Publier ma première annonce
            </a>
        </div>
    @endforelse
</div>
@endsection
