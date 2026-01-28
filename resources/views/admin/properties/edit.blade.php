@extends('layouts.admin')

@section('content')
<div style="margin-bottom:2rem; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="font-size:2rem; color:var(--primary);">Édition Administrative</h1>
        <p style="color:var(--text-muted)">Logement #{{ $property->id }} • Proprio: {{ $property->owner->name }}</p>
    </div>
    <a href="{{ route('admin.properties.published') }}" style="color:var(--text-muted); text-decoration:none;"><i class="fas fa-arrow-left"></i> Annuler</a>
</div>

<div style="background:white; border-radius:24px; padding:3rem; box-shadow: var(--shadow-premium);">
    <!-- FORMULAIRE PRINCIPAL - PASSÉ EN POST DIRECT -->
    <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data" id="finalAdminForm">
        @csrf
        <!-- Plus besoin de @method('PUT') car on utilise une route POST dédiée -->
        <style>
            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
            }
            @media (max-width: 992px) {
                .form-row {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:4rem;">
            <div>
                <h3 style="margin-bottom:2rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">1. Informations Principales</h3>
                
                <div class="form-group">
                    <label class="form-label">Titre de l'annonce</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $property->city) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quartier</label>
                        <input type="text" name="neighborhood" class="form-control" value="{{ old('neighborhood', $property->neighborhood) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="6">{{ old('description', $property->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Proximité (Université...)</label>
                    <input type="text" name="university_proximity" class="form-control" value="{{ old('university_proximity', $property->university_proximity) }}">
                </div>

                <h3 style="margin:2.5rem 0 1.5rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">2. Gestion des Photos</h3>
                
                <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:1rem; margin-bottom:2rem;">
                    @foreach($property->photos as $photo)
                        <div style="position:relative; aspect-ratio:1; border-radius:12px; overflow:hidden; border:2px solid #f1f5f9;">
                            <img src="{{ asset('storage/' . $photo->path) }}" style="width:100%; height:100%; object-fit:cover;">
                            <button type="button" onclick="adminDeletePhotoExecute('{{ route('admin.properties.photos.delete', $photo) }}')" 
                                    style="position:absolute; top:5px; right:5px; background:#ef4444; color:white; border:none; width:26px; height:26px; border-radius:50%; cursor:pointer; z-index:50; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-times" style="font-size:0.8rem;"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div style="background:#f8fafc; padding:2rem; border:2px dashed #cbd5e1; border-radius:16px;">
                    <label class="form-label" style="font-weight:700;">Ajouter de nouvelles photos</label>
                    <input type="file" name="photos[]" id="adminNewPhotoInput" class="form-control" multiple accept="image/*">
                    <div id="adminNewPhotoPreview" style="display:grid; grid-template-columns: repeat(5, 1fr); gap:0.5rem; margin-top:1rem;"></div>
                </div>
            </div>

            <div>
                <h3 style="margin-bottom:2rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">3. Conditions & Prix</h3>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Mois d'avance</label>
                        <input type="number" name="months_advance" class="form-control" value="{{ old('months_advance', $property->months_advance) }}" required min="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Caution (CFA)</label>
                        <input type="number" name="deposit_amount" class="form-control" value="{{ old('deposit_amount', $property->deposit_amount) }}">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Prix Proprio</label>
                        <input type="number" name="monthly_rent" class="form-control" value="{{ old('monthly_rent', $property->monthly_rent) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prix Public</label>
                        <input type="number" name="public_price" class="form-control" value="{{ old('public_price', $property->public_price) }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control" required>
                            <option value="chambre" {{ $property->type == 'chambre' ? 'selected' : '' }}>Chambre</option>
                            <option value="studio" {{ $property->type == 'studio' ? 'selected' : '' }}>Studio</option>
                            <option value="appartement" {{ $property->type == 'appartement' ? 'selected' : '' }}>Appartement</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Douche</label>
                        <select name="bathroom_type" class="form-control" required>
                            <option value="privée" {{ $property->bathroom_type == 'privée' ? 'selected' : '' }}>Privée</option>
                            <option value="partagée" {{ $property->bathroom_type == 'partagée' ? 'selected' : '' }}>Partagée</option>
                        </select>
                    </div>
                </div>

                <div class="form-row" style="margin-top: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Chambres</label>
                        <input type="number" name="bedroom_count" class="form-control" value="{{ old('bedroom_count', $property->bedroom_count) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Salons</label>
                        <input type="number" name="living_room_count" class="form-control" value="{{ old('living_room_count', $property->living_room_count) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Douches</label>
                        <input type="number" name="bathroom_count" class="form-control" value="{{ old('bathroom_count', $property->bathroom_count) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cuisines</label>
                        <input type="number" name="kitchen_count" class="form-control" value="{{ old('kitchen_count', $property->kitchen_count) }}" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nombre de pièces</label>
                    <input type="number" name="rooms" class="form-control" value="{{ old('rooms', $property->rooms) }}" min="1">
                </div>

                <div style="margin:2rem 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <label style="display:flex; align-items:center; gap:0.6rem; cursor:pointer;">
                        <input type="checkbox" name="has_garage" value="1" {{ $property->has_garage ? 'checked' : '' }}> Garage
                    </label>
                    <label style="display:flex; align-items:center; gap:0.6rem; cursor:pointer;">
                        <input type="checkbox" name="has_kitchen" value="1" {{ $property->has_kitchen ? 'checked' : '' }}> Cuisine interne
                    </label>
                    <label style="display:flex; align-items:center; gap:0.6rem; cursor:pointer;">
                        <input type="checkbox" name="has_terrace" value="1" {{ $property->has_terrace ? 'checked' : '' }}> Terrasse
                    </label>
                    <label style="display:flex; align-items:center; gap:0.6rem; cursor:pointer;">
                        <input type="checkbox" name="is_furnished" value="1" {{ $property->is_furnished ? 'checked' : '' }}> Meublé
                    </label>
                </div>

                <div style="margin-top:3rem;">
                    <button type="submit" class="btn-primary" style="width:100%; padding:1.2rem; font-weight:700; border:none; cursor:pointer;">
                        SAUVEGARDER LES CHANGEMENTS
                    </button>
                    <p style="text-align:center; font-size:0.8rem; color:var(--text-muted); margin-top:2rem;">
                        <i class="fas fa-lock text-secondary"></i> Modification sécurisée par POST direct.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
/**
 * Suppression de photo par formulaire éphémère.
 * On utilise DELETE ici, mais c'est une route différente.
 */
function adminDeletePhotoExecute(url) {
    if (confirm('Supprimer cette photo ?')) {
        const f = document.createElement('form');
        f.method = 'POST';
        f.action = url;
        const c = document.createElement('input');
        c.type = 'hidden'; c.name = '_token'; c.value = '{{ csrf_token() }}';
        f.appendChild(c);
        const m = document.createElement('input');
        m.type = 'hidden'; m.name = '_method'; m.value = 'DELETE';
        f.appendChild(m);
        document.body.appendChild(f);
        f.submit();
    }
}

document.getElementById('adminNewPhotoInput').addEventListener('change', function(e) {
    const container = document.getElementById('adminNewPhotoPreview');
    container.innerHTML = '';
    const files = Array.from(e.target.files);
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const div = document.createElement('div');
        div.style.cssText = 'aspect-ratio:1; border-radius:10px; overflow:hidden; border:1px solid #e2e8f0;';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.cssText = 'width:100%; height:100%; object-fit:cover;';
        div.appendChild(img);
        container.appendChild(div);
        img.onload = function() { URL.revokeObjectURL(this.src); }
    });
});

// Sécurité anti-injection : on force le nettoyage de tout champ _method parasite au chargement
window.onload = function() {
    const parasites = document.querySelectorAll('input[name="_method"]');
    parasites.forEach(p => {
        if (p.closest('#finalAdminForm')) {
            p.remove(); // On ne veut AUCUN spoofing dans le formulaire de base
        }
    });
};
</script>
@endsection
