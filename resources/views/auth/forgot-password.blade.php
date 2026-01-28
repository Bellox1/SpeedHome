<x-guest-layout>
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h3 style="font-size: 1.5rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 1rem;">Mot de passe oublié ?</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5;">
            Pas de souci. Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation pour en choisir un nouveau.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Adresse Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="email@exemple.com">
            @if($errors->has('email'))
                <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <button type="submit" style="background: var(--primary-grad); width: 100%; margin-top: 1rem;">
            ENVOYER LE LIEN DE RÉINITIALISATION
        </button>

        <div style="text-align: center; margin-top: 2.5rem;">
            <a href="{{ route('login') }}" class="auth-link">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </form>
</x-guest-layout>
