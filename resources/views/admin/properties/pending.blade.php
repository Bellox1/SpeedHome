@extends('layouts.admin')

@section('content')
<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 2rem; color: var(--primary-dark); font-weight: 800;">Annonces en Attente</h1>
    <p style="color: var(--text-muted);">Veuillez auditer et fixer le prix public pour ces annonces.</p>
</div>

<div style="display: grid; gap: 2.5rem;">
    @forelse($properties as $property)
        <div style="background: white; border-radius: 28px; overflow: hidden; display: flex; flex-wrap: wrap; box-shadow: var(--shadow-small); border: 1px solid rgba(11, 48, 55, 0.05);">
            <!-- Image Section -->
            <div style="flex: 1; min-width: 300px; height: 260px;">
                @if($property->photos->count() > 0)
                    <img src="{{ asset('storage/' . $property->photos->first()->path) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: #f8fafc; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image fa-3x" style="color: #cbd5e1"></i>
                    </div>
                @endif
            </div>
            
            <!-- Details Section -->
            <div style="flex: 2; min-width: 300px; padding: 2rem; display: flex; flex-direction: column; justify-content: center;">
                <div style="margin-bottom: 0.8rem;">
                    <span style="background: var(--bg-light); color: var(--secondary-main); padding: 0.3rem 0.8rem; border-radius: 8px; font-size: 0.75rem; font-weight: 800; border: 1px solid rgba(40, 98, 58, 0.1);">
                        {{ strtoupper($property->type) }}
                    </span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 0.5rem;">{{ $property->title }}</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">
                    <i class="fas fa-user-circle"></i> {{ $property->owner->name }} • <i class="fas fa-map-marker-alt"></i> {{ $property->neighborhood }}
                </p>
                
                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    <div>
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); font-weight: 700;">Loyer Proprio</div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: var(--primary-dark);">{{ number_format($property->monthly_rent, 0, ',', ' ') }} <small>CFA</small></div>
                    </div>
                    <div>
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); font-weight: 700;">Avance</div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: var(--primary-dark);">{{ $property->months_advance }} <small>MOIS</small></div>
                    </div>
                </div>
            </div>

            <!-- Action Section -->
            <div style="flex: 1; min-width: 300px; padding: 2rem; background: #f8fafc; border-left: 1px solid #f1f5f9; display: flex; flex-direction: column; justify-content: center; gap: 1.5rem;">
                <form action="{{ route('admin.properties.approve', $property) }}" method="POST">
                    @csrf
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label class="form-label">Prix Public Conseillé (CFA)</label>
                        <input type="number" name="public_price" class="form-control" value="{{ $property->monthly_rent }}" required style="background: white; border-width: 1px;">
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; background: var(--secondary-grad);">
                        <i class="fas fa-check-circle"></i> APPROUVER & PUBLIER
                    </button>
                </form>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <a href="{{ route('admin.properties.edit', $property) }}" class="btn-primary" style="background: white; color: var(--primary-dark); border: 1px solid #e2e8f0; font-size: 0.8rem;">
                        <i class="fas fa-edit"></i> ÉDITER
                    </a>
                    <form action="{{ route('admin.properties.reject', $property) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary" style="width: 100%; background: transparent; color: var(--danger-main); border: 1px solid rgba(155, 34, 38, 0.2); font-size: 0.8rem;">
                            <i class="fas fa-times"></i> REJETER
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 6rem; background: white; border-radius: 32px; border: 2px dashed #f1f5f9;">
            <p style="color: var(--text-muted);">Aucune annonce en attente de vérification.</p>
        </div>
    @endforelse
</div>
@endsection
