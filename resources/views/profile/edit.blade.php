@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.owner')

@section('content')
@if (session('status') === 'profile-updated')
    <div style="background:#dcfce7; color:#166534; padding:1rem; border-radius:12px; margin-bottom:2rem; font-weight:600;">
        <i class="fas fa-check-circle"></i> Vos informations ont été mises à jour avec succès.
    </div>
@endif

@if (session('status') === 'password-updated')
    <div style="background:#dcfce7; color:#166534; padding:1rem; border-radius:12px; margin-bottom:2rem; font-weight:600;">
        <i class="fas fa-key"></i> Votre mot de passe a été modifié.
    </div>
@endif

<h1 style="font-size:2rem; color:var(--primary); margin-bottom:2rem;">Paramètres du compte</h1>

        <div style="display:grid; grid-template-columns: 1fr; gap:2rem; max-width:800px;">
            <!-- Profile Info -->
            <div style="background:white; padding:2.5rem; border-radius:24px; box-shadow: var(--shadow-premium);">
                <h3 style="margin-bottom:1.5rem;">Informations personnelles</h3>
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                    </div>

                    <button type="submit" class="btn-primary" style="background:var(--secondary)">Enregistrer les modifications</button>
                </form>
            </div>

            <!-- Password Change -->
            <div style="background:white; padding:2.5rem; border-radius:24px; box-shadow: var(--shadow-premium);">
                <h3 style="margin-bottom:1.5rem;">Mise à jour du mot de passe</h3>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label class="form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn-primary">Mettre à jour le mot de passe</button>
                </form>
            </div>
        </div>
@endsection
