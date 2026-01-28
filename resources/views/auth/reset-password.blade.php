<x-guest-layout>
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h3 style="font-size: 1.5rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 1rem;">Nouveau mot de passe</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Veuillez définir votre nouveau mot de passe sécurisé.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <label class="form-label">Adresse Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" required readonly>
            @if($errors->has('email'))
                <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control" required autofocus placeholder="••••••••">
            @if($errors->has('password'))
                <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label class="form-label">Confirmation</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
            @if($errors->has('password_confirmation'))
                <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('password_confirmation') }}</p>
            @endif
        </div>

        <button type="submit" style="background: var(--primary-grad); width: 100%; margin-top: 1rem;">
            RÉINITIALISER LE MOT DE PASSE
        </button>
    </form>
</x-guest-layout>
