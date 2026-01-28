@extends('layouts.owner')

@section('content')
<div class="card-form" style="margin:0; width:100%; max-width:1100px;">
    <div style="margin-bottom:3rem; display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 style="font-size:2rem; color:var(--primary); margin-bottom:0.5rem;">Modifier l'annonce</h1>
            <p style="color:var(--text-muted)">ID: #{{ $property->id }} • Statut: <strong>{{ ucfirst($property->status) }}</strong></p>
        </div>
        <a href="{{ route('owner.dashboard') }}" style="color:var(--text-muted); text-decoration:none;"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    @if($errors->any())
        <div style="background:#fee2e2; color:#b91c1c; padding:1.5rem; border-radius:12px; margin-bottom:2rem;">
            <ul style="margin-left:1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORMULAIRE PRINCIPAL -->
    <form action="{{ route('owner.properties.update', $property) }}" method="POST" enctype="multipart/form-data" id="mainOwnerUpdateForm">
        @csrf
        @method('PUT')
        
    <style>
        .edit-grid {
            display: grid; 
            grid-template-columns: 2fr 1fr; 
            gap: 3rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        @media (max-width: 992px) {
            .edit-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .form-row {
                grid-template-columns: 1fr !important; /* Force single column on mobile */
            }
            .form-group, .form-control {
                width: 100%;
            }
        }
    </style>
    
    <div class="edit-grid">
            <div>
                <h3 style="margin-bottom:1.5rem; border-left:4px solid var(--secondary); padding-left:1rem;">1. Localisation & Type</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Titre de l'annonce</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type de logement</label>
                        <select name="type" class="form-control" required>
                            <option value="chambre" {{ old('type', $property->type) == 'chambre' ? 'selected' : '' }}>Chambre</option>
                            <option value="studio" {{ old('type', $property->type) == 'studio' ? 'selected' : '' }}>Studio</option>
                            <option value="appartement" {{ old('type', $property->type) == 'appartement' ? 'selected' : '' }}>Appartement</option>
                        </select>
                    </div>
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
                    <label class="form-label">Proximité (Université, École...)</label>
                    <input type="text" name="university_proximity" class="form-control" placeholder="Ex: UAC, ENEAM..." value="{{ old('university_proximity', $property->university_proximity) }}">
                </div>

                <h3 style="margin:2.5rem 0 1.5rem; border-left:4px solid var(--secondary); padding-left:1rem;">2. Conditions Financières</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Loyer mensuel (FCFA)</label>
                        <input type="number" name="monthly_rent" class="form-control" value="{{ old('monthly_rent', $property->monthly_rent) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mois d'avance exigeables</label>
                        <input type="number" name="months_advance" class="form-control" value="{{ old('months_advance', $property->months_advance) }}" required min="1">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Caution (FCFA)</label>
                    <input type="number" name="deposit_amount" class="form-control" value="{{ old('deposit_amount', $property->deposit_amount) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Description détaillée</label>
                    <textarea name="description" class="form-control" rows="5">{{ old('description', $property->description) }}</textarea>
                </div>
            </div>

            <div>
                <h3 style="margin-bottom:1.5rem; border-left:4px solid var(--secondary); padding-left:1rem;">3. Équipements</h3>
                <div class="form-group">
                    <label class="form-label">Type de douche/WC</label>
                    <select name="bathroom_type" class="form-control" required>
                        <option value="privée" {{ old('bathroom_type', $property->bathroom_type) == 'privée' ? 'selected' : '' }}>Privée</option>
                        <option value="partagée" {{ old('bathroom_type', $property->bathroom_type) == 'partagée' ? 'selected' : '' }}>Partagée</option>
                    </select>
                </div>

                <div class="form-row" style="margin-bottom: 2rem;">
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

                <div style="display:grid; grid-template-columns: 1fr; gap:0.8rem; margin-bottom:1.5rem;">
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_garage" value="1" {{ $property->has_garage ? 'checked' : '' }}> Garage disponible
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_kitchen" value="1" {{ $property->has_kitchen ? 'checked' : '' }}> Cuisine interne
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_terrace" value="1" {{ $property->has_terrace ? 'checked' : '' }}> Terrasse Personnelle
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="is_furnished" value="1" {{ $property->is_furnished ? 'checked' : '' }}> Meublé
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label">Nombre de pièces</label>
                    <input type="number" name="rooms" class="form-control" value="{{ old('rooms', $property->rooms) }}" min="1">
                </div>

                <h3 style="margin-bottom:1.5rem; border-left:4px solid var(--secondary); padding-left:1rem;">4. Galerie Photos</h3>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:0.8rem; margin-bottom:2rem;">
                    @foreach($property->photos as $photo)
                        <div style="position:relative; aspect-ratio:1; border-radius:10px; overflow:hidden; border:1px solid #e2e8f0;">
                            <img src="{{ asset('storage/' . $photo->path) }}" style="width:100%; height:100%; object-fit:cover;">
                            <button type="button" onclick="executeOwnerPhotoDelete('{{ route('owner.properties.photos.delete', $photo) }}')"
                                    style="position:absolute; top:5px; right:5px; background:#ef4444; color:white; border:none; width:28px; height:28px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; z-index:50;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div style="background:#fff; padding:1.5rem; border:2px dashed #cbd5e1; border-radius:16px; margin-bottom:2rem;">
                    <label class="form-label" style="font-weight:700;">Ajouter des photos</label>
                    <input type="file" name="photos[]" id="ownerPhotoInputAjax" class="form-control" multiple accept="image/*">
                    <div id="ownerPhotoPreviewAjax" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:0.5rem; margin-top:1rem;"></div>
                </div>

                <div style="padding:1.5rem; background:var(--primary); color:white; border-radius:16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                    <p style="font-size:0.85rem; margin-bottom:1.5rem; line-height:1.5;">
                        <i class="fas fa-shield-alt"></i> En enregistrant, votre annonce sera examinée par notre équipe.
                    </p>
                    <button type="submit" class="btn-primary" style="width:100%; background:var(--secondary); border:none; padding:1rem; font-weight:700; cursor:pointer;">
                        ENREGISTRER
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
/**
 * Gère la suppression d'une photo de manière isolée via un formulaire dynamique.
 */
function executeOwnerPhotoDelete(url) {
    if (confirm('Voulez-vous supprimer cette photo ?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        form.appendChild(method);

        document.body.appendChild(form);
        form.submit();
    }
}

document.getElementById('ownerPhotoInputAjax').addEventListener('change', function(e) {
    const container = document.getElementById('ownerPhotoPreviewAjax');
    container.innerHTML = '';
    const files = Array.from(e.target.files);
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const div = document.createElement('div');
        div.style.cssText = 'aspect-ratio:1; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.cssText = 'width:100%; height:100%; object-fit:cover;';
        div.appendChild(img);
        container.appendChild(div);
        img.onload = function() { URL.revokeObjectURL(this.src); }
    });
});
</script>
@endsection
