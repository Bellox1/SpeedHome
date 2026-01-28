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
        max-width: 500px;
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
    .password-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
        .password-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }
</style>

<div class="auth-page-hero">
    <div class="auth-card-clean">
        <h2>Devenir Propriétaire</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nom Complet</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Votre nom complet">
            </div>

            <div class="form-group">
                <label class="form-label">Adresse Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="email@exemple.com">
            </div>

            <div class="form-group">
                <label class="form-label">Numéro de Téléphone (WhatsApp)</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="+229 90 00 00 00">
            </div>

            <div class="password-grid">
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" class="form-control" required placeholder="••••••••" style="padding-right: 40px;">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmation</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••" style="padding-right: 40px;">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword(this)"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem; border: none; padding: 1rem; font-size: 1rem;">
                CRÉER MON COMPTE PROPRIO
            </button>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('login') }}" style="color: var(--text-muted); text-decoration: none; font-weight: 600; font-size: 0.9rem;">Déjà inscrit ? Connectez-vous ici</a>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword(icon) {
        const input = icon.previousElementSibling;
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
