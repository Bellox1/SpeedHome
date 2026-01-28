@extends('layouts.public')

@section('content')
<style>
    .contact-hero {
        background: var(--primary-dark);
        color: white;
        padding: 8rem 1.25rem;
        text-align: center;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 4rem;
        margin-top: -4rem;
        margin-bottom: 5rem;
    }
    .info-box {
        background: white;
        padding: 3rem;
        border-radius: 32px;
        box-shadow: var(--shadow-small);
        border: 1px solid #f1f5f9;
        height: min-content;
    }
    .form-box {
        background: white;
        padding: 4rem;
        border-radius: 32px;
        box-shadow: var(--shadow-premium);
        border: 1px solid #f1f5f9;
    }
    .contact-item {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .contact-icon {
        width: 50px;
        height: 50px;
        background: var(--bg-light);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--secondary-main);
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    @media (max-width: 992px) {
        .contact-grid { grid-template-columns: 1fr; gap: 2rem; }
        .form-box { padding: 2.5rem; }
    }
</style>

<div class="contact-hero">
    <div class="container">
        <h1 style="font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 800; margin-bottom: 1rem;">
            Contactez <i class="fas fa-bolt-lightning" style="color: var(--secondary-main);"></i> SPEED<span style="color: var(--secondary-main);">HOME</span>
        </h1>
        <p style="font-size: 1.25rem; opacity: 0.8;">Une question ? Notre équipe vous répond en moins de 2 heures.</p>
    </div>
</div>

<div class="container">
    <div class="contact-grid">
        <div class="info-box">
            <h2 style="font-size: 1.8rem; margin-bottom: 2rem; color: var(--primary-dark); font-weight: 800;">Nos coordonnées</h2>
            
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Adresse</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Abomey-Calavi, Quartier Universitaire, Bénin</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Téléphone</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">+229 90 00 00 00</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div>
                    <h4 style="margin-bottom: 0.3rem;">Email</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">contact@speedhome.bj</p>
                </div>
            </div>

            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #f1f5f9;">
                <h4 style="margin-bottom: 1rem;">Suivez-nous</h4>
                <div style="display: flex; gap: 1rem;">
                    <a href="#" class="contact-icon" style="text-decoration: none;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="contact-icon" style="text-decoration: none;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="contact-icon" style="text-decoration: none;"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="form-box">
            <h2 style="font-size: 2.2rem; margin-bottom: 2.5rem; color: var(--primary-dark); font-weight: 800;">Envoyez un message</h2>
            
            @if(session('success'))
                <div style="background: rgba(40, 98, 58, 0.1); color: var(--secondary-main); padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid rgba(40, 98, 58, 0.2);">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control" placeholder="Votre nom complet" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label">Sujet</label>
                    <input type="text" name="subject" class="form-control" placeholder="Comment pouvons-nous vous aider ?" required>
                </div>
                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Votre message détaillé..." required></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; padding: 1.5rem; font-size: 1.1rem; border: none;">ENVOYER LE MESSAGE</button>
            </form>
        </div>
    </div>
</div>
@endsection
