<x-guest-layout>
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h3 style="font-size: 1.5rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 1rem;">Confirmation sécurisée</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Il s'agit d'une zone sécurisée. Veuillez confirmer votre mot de passe pour continuer.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required autofocus placeholder="••••••••">
            @if($errors->has('password'))
                <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <button type="submit" style="background: var(--primary-grad); width: 100%; margin-top: 1rem;">
            CONFIRMER
        </button>
    </form>
</x-guest-layout>
