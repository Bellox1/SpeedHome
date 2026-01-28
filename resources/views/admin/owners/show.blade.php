@extends('layouts.admin')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="font-size:2rem; color:var(--primary);">Détails du Propriétaire</h1>
    <a href="{{ route('admin.owners.index') }}" style="color:var(--text-muted); text-decoration:none;"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>

<div style="display:grid; grid-template-columns: 350px 1fr; gap:2rem;">
    <!-- Owner Profile -->
    <div style="background:white; padding:2rem; border-radius:24px; box-shadow: var(--shadow-premium); height: fit-content;">
        <div style="text-align:center; margin-bottom:2rem;">
            <div style="width:100px; height:100px; background:var(--secondary); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:3rem; font-weight:700; margin: 0 auto 1rem;">
                {{ substr($owner->name, 0, 1) }}
            </div>
            <h2 style="color:var(--primary);">{{ $owner->name }}</h2>
            <p style="color:var(--text-muted);">{{ ucfirst($owner->role) }}</p>
        </div>
        
        <div style="border-top: 1px solid #f1f5f9; padding-top:1.5rem;">
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; font-size:0.8rem; color:var(--text-muted); text-transform:uppercase; font-weight:700;">Email</label>
                <div style="font-weight:600; color:var(--primary);">{{ $owner->email }}</div>
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; font-size:0.8rem; color:var(--text-muted); text-transform:uppercase; font-weight:700;">Téléphone</label>
                <div style="font-weight:600; color:var(--primary);">{{ $owner->phone ?? 'Non renseigné' }}</div>
            </div>
            <div style="margin-bottom:1.5rem;">
                <label style="display:block; font-size:0.8rem; color:var(--text-muted); text-transform:uppercase; font-weight:700;">Membre depuis</label>
                <div style="font-weight:600; color:var(--primary);">{{ $owner->created_at->format('d F Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Owner Properties -->
    <div>
        <h3 style="margin-bottom:1.5rem; color:var(--primary);">Liste de ses biens ({{ $owner->properties->count() }})</h3>
        
        <div style="display:grid; gap:1.5rem;">
            @forelse($owner->properties as $property)
                <div style="background:white; border-radius:20px; overflow:hidden; display:grid; grid-template-columns: 180px 1fr 150px; box-shadow: var(--shadow-small);">
                    <div style="height:150px;">
                        @if($property->photos->count() > 0)
                            <img src="{{ asset('storage/' . $property->photos->first()->path) }}" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <div style="width:100%; height:100%; background:#f1f5f9; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div style="padding:1.5rem;">
                        <span class="badge" style="background: {{ $property->status == 'published' ? 'var(--secondary)' : 'var(--accent)' }}; color:white; font-size:0.7rem;">{{ strtoupper(__($property->status)) }}</span>
                        <h4 style="margin-top:0.5rem; color:var(--primary);">{{ $property->title }}</h4>
                        <p style="font-size:0.85rem; color:var(--text-muted);">{{ $property->neighborhood }}, {{ $property->city }}</p>
                    </div>
                    <div style="padding:1.5rem; display:flex; align-items:center; justify-content:center; background:#f8fafc; border-left:1px solid #f1f5f9;">
                        <a href="{{ route('properties.show', $property) }}" class="btn-primary" style="background:transparent; color:var(--primary); border:1px solid #e2e8f0; padding:0.5rem 1rem; font-size:0.8rem; text-decoration:none;">Détails</a>
                    </div>
                </div>
            @empty
                <div style="text-align:center; padding:3rem; background:white; border-radius:20px; color:var(--text-muted);">
                    Ce propriétaire n'a pas encore soumis de biens.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
