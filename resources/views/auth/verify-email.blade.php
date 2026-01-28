<x-guest-layout>
    <div style="margin-bottom: 2.5rem; text-align: center;">
        <h3 style="font-size: 1.5rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 1rem;">Vérifiez votre email</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5;">
            Merci de vous être inscrit ! Avant de commencer, veuillez vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer par email.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div style="background: var(--success-main); color: white; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; font-size: 0.85rem; text-align: center;">
            <i class="fas fa-paper-plane"></i> Un nouveau lien de vérification a été envoyé à l'adresse fournie lors de l'inscription.
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" style="background: var(--primary-grad); width: 100%;">
                RENVOYER L'EMAIL DE VÉRIFICATION
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background: transparent; color: var(--danger-main); border: 1px solid var(--danger-main); width: 100%;">
                DÉCONNEXION
            </button>
        </form>
    </div>
</x-guest-layout>
