@extends('layouts.admin')

@section('content')
<div style="margin-bottom:2rem; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="font-size:2rem; color:var(--primary);">Publier un logement</h1>
        <p style="color:var(--text-muted)">En tant qu'administrateur, votre annonce sera publiée immédiatement.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted); text-decoration:none;"><i class="fas fa-arrow-left"></i> Retour</a>
</div>

<div style="background:white; border-radius:24px; padding:3rem; box-shadow: var(--shadow-premium);">
    <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
                <h3 style="margin-bottom:2rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">1. Localisation & Détails</h3>
                
                <div class="form-group">
                    <label class="form-label">Titre de l'annonce</label>
                    <input type="text" name="title" class="form-control" placeholder="Ex: Studio VIP près de l'UAC" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" value="Abomey-Calavi" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quartier</label>
                        <input type="text" name="neighborhood" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="6" placeholder="Bref résumé du bien..."></textarea>
                </div>

                <h3 style="margin:2.5rem 0 1.5rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">2. Caractéristiques</h3>
                <div class="form-row" style="margin-bottom: 2rem;">
                    <div class="form-group">
                        <label class="form-label">Type de bien</label>
                        <select name="type" class="form-control" required>
                            <option value="chambre">Chambre</option>
                            <option value="studio" selected>Studio</option>
                            <option value="appartement">Appartement</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type de douche</label>
                        <select name="bathroom_type" class="form-control" required>
                            <option value="privée">Privée</option>
                            <option value="partagée">Partagée</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Chambres</label>
                        <input type="number" name="bedroom_count" class="form-control" value="1" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Salons</label>
                        <input type="number" name="living_room_count" class="form-control" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Douches</label>
                        <input type="number" name="bathroom_count" class="form-control" value="1" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Cuisines</label>
                        <input type="number" name="kitchen_count" class="form-control" value="0" min="0">
                    </div>
                </div>
            </div>

            <div>
                <h3 style="margin-bottom:2rem; color:var(--secondary); border-bottom:1px solid #f1f5f9; padding-bottom:1rem;">3. Conditions & Prix</h3>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Mois d'avance <span style="color:red">*</span></label>
                        <input type="number" name="months_advance" class="form-control" placeholder="Ex: 3" required min="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Caution (CFA)</label>
                        <input type="number" name="deposit_amount" class="form-control" placeholder="0">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Loyer Proprio (CFA)</label>
                        <input type="number" name="monthly_rent" class="form-control" placeholder="Ex: 25000" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Loyer Public (CFA)</label>
                        <input type="number" name="public_price" class="form-control" placeholder="Ex: 28000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nombre de pièces</label>
                    <input type="number" name="rooms" class="form-control" value="1" min="1">
                </div>

                <div class="form-group" style="margin:1.5rem 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_garage" value="1"> Garage
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_kitchen" value="1"> Cuisine interne
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="has_terrace" value="1"> Terrasse
                    </label>
                    <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                        <input type="checkbox" name="is_furnished" value="1"> Meublé
                    </label>
                </div>

                <div style="background:#f8fafc; padding:1.5rem; border:2px dashed #cbd5e1; border-radius:16px;">
                    <label class="form-label" style="font-weight:700;">Ajouter des photos</label>
                    <input type="file" name="photos[]" id="adminPhotoInput" class="form-control" multiple accept="image/*" required>
                    <div id="adminPreviewContainer" style="display:grid; grid-template-columns: repeat(2, 1fr); gap:0.5rem; margin-top:1rem;"></div>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; padding:1.2rem; margin-top:2rem; font-weight:700;">
                    PUBLIER IMMÉDIATEMENT
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('adminPhotoInput').addEventListener('change', function(e) {
    const container = document.getElementById('adminPreviewContainer');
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
