@extends('layouts.public')

@section('content')
<style>
    .auth-page-hero {
        min-height: 80vh;
        background: linear-gradient(rgba(11, 48, 55, 0.8), rgba(40, 98, 58, 0.6)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4rem 1rem;
    }
    .auth-card-clean {
        background: white;
        width: 100%;
        max-width: 480px;
        border-radius: 32px;
        padding: 3.5rem;
        box-shadow: 0 30px 60px rgba(0,0,0,0.2);
    }
    .auth-card-clean h2 {
        font-size: 2rem;
        color: var(--primary-dark);
        font-weight: 800;
        margin-bottom: 2rem;
        text-align: center;
        letter-spacing: -1px;
    }
    .password-wrapper {
        position: relative;
    }
    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: var(--text-muted);
        z-index: 10;
    }
    @media (max-width: 768px) {
        .auth-card-clean {
            padding: 2rem !important;
        }
    }
</style>

<div class="auth-page-hero">
    <div class="auth-card-clean">
        <h2>Accès Propriétaire</h2>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Adresse Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="Vôtre email">
                @if($errors->has('email'))
                    <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('email') }}</p>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="passwordInput" class="form-control" required placeholder="••••••••" style="padding-right: 40px;">
                    <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                </div>
                @if($errors->has('password'))
                    <p style="color: var(--danger-main); font-size: 0.8rem; margin-top: 0.5rem;">{{ $errors->first('password') }}</p>
                @endif
            </div>

            <label style="display:flex; align-items:center; gap:0.5rem; margin-bottom: 2rem; cursor:pointer; font-size:0.9rem; color:var(--text-muted); font-weight: 600;">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width:18px; height:18px; accent-color: var(--secondary-main);"> Se souvenir de moi
            </label>

            <button type="submit" class="btn-primary" style="width: 100%; border: none; padding: 1rem; font-size: 1rem;">
                SE CONNECTER
            </button>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('register') }}" style="color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 0.9rem; display: block; margin-bottom: 0.8rem;">Pas encore de compte ? S'inscrire</a>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color: var(--secondary-main); text-decoration: none; font-weight: 700; font-size: 0.85rem;">Mot de passe oublié ?</a>
                @endif
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(icon) {
        const input = document.getElementById('passwordInput');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
