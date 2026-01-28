@extends('layouts.owner')

@section('content')
<div class="form-card" style="max-width: 100%; width: 100%;">
    <div style="margin-bottom: 3rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 2rem;">
        <h1 style="font-size: 2.2rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 0.5rem;">Publier une annonce</h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;">Veuillez fournir des informations précises pour accélérer la validation.</p>
    </div>

    @if($errors->any())
        <div style="background: rgba(155, 34, 38, 0.05); color: var(--danger-main); padding: 1.5rem; border-radius: 16px; margin-bottom: 3rem; border: 1px solid rgba(155, 34, 38, 0.1);">
            <ul style="margin-left: 1.5rem; font-weight: 600;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('owner.properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem;">
            <!-- Colonne 1 -->
            <div>
                <h3 style="margin-bottom: 2rem; color: var(--secondary-main); font-weight: 800; display: flex; align-items: center; gap: 0.8rem;">
                    <span style="width: 32px; height: 32px; background: var(--secondary-main); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">1</span>
                    Localisation & Type
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" placeholder="Ex: Abomey-Calavi" value="{{ old('city') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Quartier</label>
                        <input type="text" name="neighborhood" class="form-control" placeholder="Ex: Zogbadjè" value="{{ old('neighborhood') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Titre de l'annonce</label>
                    <input type="text" name="title" class="form-control" placeholder="Ex: Studio moderne avec balcon" value="{{ old('title') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Type de logement</label>
                    <select name="type" class="form-control" required>
                        <option value="chambre">Chambre</option>
                        <option value="studio" selected>Studio</option>
                        <option value="appartement">Appartement</option>
                    </select>
                </div>

                <h3 style="margin: 3rem 0 2rem; color: var(--secondary-main); font-weight: 800; display: flex; align-items: center; gap: 0.8rem;">
                    <span style="width: 32px; height: 32px; background: var(--secondary-main); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">2</span>
                    Conditions & Détails
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Loyer (FCFA)</label>
                        <input type="number" name="monthly_rent" class="form-control" placeholder="Ex: 30000" value="{{ old('monthly_rent') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mois d'avance απαιités</label>
                        <input type="number" name="months_advance" class="form-control" placeholder="Ex: 3" value="{{ old('months_advance') }}" required min="1">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description détaillée</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Décrivez les atouts du logement...">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Colonne 2 -->
            <div>
                <h3 style="margin-bottom: 2rem; color: var(--secondary-main); font-weight: 800; display: flex; align-items: center; gap: 0.8rem;">
                    <span style="width: 32px; height: 32px; background: var(--secondary-main); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">3</span>
                    Commodités
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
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

                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 3rem; background: #f8fafc; padding: 1.5rem; border-radius: 20px;">
                    <label style="display: flex; align-items:center; gap: 1rem; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="has_garage" value="1" style="width: 20px; height: 20px; accent-color: var(--secondary-main);"> 
                        Disponibilité d'un Garage
                    </label>
                    <label style="display: flex; align-items:center; gap: 1rem; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="has_kitchen" value="1" style="width: 20px; height: 20px; accent-color: var(--secondary-main);"> 
                        Cuisine interne
                    </label>
                    <label style="display: flex; align-items:center; gap: 1rem; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="has_terrace" value="1" style="width: 20px; height: 20px; accent-color: var(--secondary-main);"> 
                        Terrasse Personnelle
                    </label>
                    <label style="display: flex; align-items:center; gap: 1rem; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="is_furnished" value="1" style="width: 20px; height: 20px; accent-color: var(--secondary-main);"> 
                        Logement Meublé
                    </label>
                </div>

                <h3 style="margin-bottom: 2rem; color: var(--secondary-main); font-weight: 800; display: flex; align-items: center; gap: 0.8rem;">
                    <span style="width: 32px; height: 32px; background: var(--secondary-main); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">4</span>
                    Photos du Bien (Min 2)
                </h3>
                
                <div style="background: white; padding: 2rem; border-radius: 24px; border: 2px dashed #e2e8f0; text-align: center;">
                    <input type="file" name="photos[]" id="createPhotoInput" class="form-control" multiple required accept="image/*" style="display: none;">
                    <label for="createPhotoInput" style="cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                        <div style="width: 60px; height: 60px; background: var(--bg-light); color: var(--secondary-main); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div style="font-weight: 700;">Cliquez pour ajouter des photos</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Maintenez Ctrl pour en sélectionner plusieurs</div>
                    </label>
                    
                    <div id="createPreviewContainer" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 2rem;"></div>
                </div>

                <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid #f1f5f9;">
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 1.5rem; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane"></i> PUBLIER MON ANNONCE
                    </button>
                    <p style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                        En publiant, vous acceptez nos conditions générales de diffusion.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('createPhotoInput').addEventListener('change', function(e) {
    const container = document.getElementById('createPreviewContainer');
    container.innerHTML = '';
    
    const files = Array.from(e.target.files);
    
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;

        const div = document.createElement('div');
        div.style.cssText = 'aspect-ratio:1; border-radius:12px; overflow:hidden; border:2px solid #f1f5f9; box-shadow: var(--shadow-small);';
        
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.cssText = 'width:100%; height:100%; object-fit:cover;';
        
        div.appendChild(img);
        container.appendChild(div);
        
        img.onload = function() {
            URL.revokeObjectURL(this.src);
        }
    });
});
</script>
@endsection
