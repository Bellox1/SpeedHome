@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
    <div>
        <h1 style="font-size: 2rem; color: var(--primary-dark); font-weight: 800;">Logements Publiés</h1>
        <p style="color: var(--text-muted);">Voici le catalogue actuellement visible pour les clients.</p>
    </div>
    <div style="background: white; padding: 0.8rem 1.5rem; border-radius: 16px; box-shadow: var(--shadow-small); font-weight: 700; color: var(--secondary-main);">
        Total: {{ $properties->count() }} actifs
    </div>
</div>

<div class="property-grid">
    @forelse($properties as $property)
        <div class="property-card">
            <div class="property-img">
                @if($property->photos->count() > 0)
                    <img src="{{ asset('storage/' . $property->photos->first()->path) }}" alt="">
                @endif
                <div class="badge" style="background: var(--success-main);">EN LIGNE</div>
            </div>
            <div class="property-info" style="padding: 1.5rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--secondary-main); margin-bottom: 0.5rem;">
                    {{ number_format($property->public_price, 0, ',', ' ') }} <small style="font-size: 0.8rem; color: var(--text-muted);">FCFA</small>
                </div>
                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.8rem; color: var(--primary-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $property->title }}</h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                    <i class="fas fa-user-circle"></i> {{ $property->owner->name }}<br>
                    <i class="fas fa-map-marker-alt"></i> {{ $property->neighborhood }}
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem;">
                    <a href="{{ route('properties.show', $property) }}" class="btn-primary" style="background: white; color: var(--primary-dark); border: 1px solid #e2e8f0; font-size: 0.8rem;">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                    <a href="{{ route('admin.properties.edit', $property) }}" class="btn-primary" style="font-size: 0.8rem;">
                        <i class="fas fa-edit"></i> Étiter
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1/-1; text-align: center; padding: 5rem; background: white; border-radius: 32px; border: 2px dashed #f1f5f9;">
            <p style="color: var(--text-muted);">Aucun logement publié pour le moment.</p>
        </div>
    @endforelse
</div>
@endsection
