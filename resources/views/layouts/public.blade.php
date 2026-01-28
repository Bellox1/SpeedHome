<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPEED HOME - Immobilier Rapide & Premium')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    <style>
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-dark);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-toggle { display: block; }
            .nav-links {
                display: none;
                position: absolute;
                top: 80px;
                left: 0;
                width: 100%;
                background: white;
                flex-direction: column;
                padding: 2rem;
                gap: 1.5rem;
                box-shadow: 0 10px 15px rgba(0,0,0,0.1);
                border-bottom: 3px solid var(--secondary-main);
                z-index: 1000;
            }
            .nav-links.active { display: flex; }
        }

        footer a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s;
        }
        footer a:hover {
            opacity: 1;
        }
    </style>
</head>
<body style="min-height: 100vh; display: flex; flex-direction: column;">
    <nav>
        <div class="container">
            <a href="{{ route('welcome') }}" class="logo">
                <i class="fas fa-bolt-lightning" style="color: var(--secondary-main)"></i>
                SPEED<span>HOME</span>
            </a>
            
            <button class="mobile-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('properties.index') }}">Logements</a></li>
                <li><a href="{{ route('about') }}">À Propos</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main style="flex: 1;">
        @yield('content')
    </main>

    <footer style="background: var(--primary-dark); color: white; padding: 5rem 0; margin-top: 5rem; border-radius: 40px 40px 0 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 4rem; margin-bottom: 4rem;">
                <!-- Brand Section -->
                <div>
                    <div class="logo" style="color: white; margin-bottom: 1.5rem; font-size: 2rem;">
                        <i class="fas fa-bolt-lightning" style="color: var(--secondary-main)"></i>
                        SPEED<span style="color: var(--secondary-main)">HOME</span>
                    </div>
                    <p style="opacity: 0.7; line-height: 1.8;">L'excellence immobilière à la vitesse supérieure. La plateforme de confiance pour trouver votre logement au Bénin en un temps record.</p>
                </div>

                <!-- Navigation Section -->
                <div>
                    <h4 style="font-size: 1.2rem; margin-bottom: 1.5rem; color: var(--secondary-main);">Navigation</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 1rem;">
                        <li><a href="{{ route('welcome') }}">Accueil</a></li>
                        <li><a href="{{ route('properties.index') }}">Catalogue des biens</a></li>
                        <li><a href="{{ route('about') }}">À Propos de nous</a></li>
                        <li><a href="{{ route('contact') }}">Nous contacter</a></li>
                    </ul>
                </div>

                <!-- Actions Section -->
                <div>
                    <h4 style="font-size: 1.2rem; margin-bottom: 1.5rem; color: var(--secondary-main);">Espace Partenaire</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 1rem;">
                        @guest
                            <li><a href="{{ route('register') }}">Devenir Propriétaire</a></li>
                            <li><a href="{{ route('login') }}">Connexion Agent / Propriétaire</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}">Accéder à mon tableau de bord</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: white; opacity: 0.8; cursor: pointer; padding: 0; font-size: 1rem; font-family: inherit;">Déconnexion</button>
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>

                <!-- Contact Section -->
                <div>
                    <h4 style="font-size: 1.2rem; margin-bottom: 1.5rem; color: var(--secondary-main);">Contact</h4>
                    <p style="opacity: 0.7; margin-bottom: 1rem;"><i class="fas fa-envelope" style="margin-right: 0.5rem;"></i> contact@speedhome.bj</p>
                    <p style="opacity: 0.7;"><i class="fas fa-phone" style="margin-right: 0.5rem;"></i> +229 90 00 00 00</p>
                </div>
            </div>

            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
                <p style="opacity: 0.5; font-size: 0.9rem;">&copy; {{ date('Y') }} SPEED HOME Premium Real Estate. Tous droits réservés.</p>
                <div style="display: flex; gap: 1.5rem; font-size: 1.2rem; opacity: 0.7;">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('menuToggle');
        const nav = document.getElementById('navLinks');
        btn.addEventListener('click', () => {
            nav.classList.toggle('active');
            btn.querySelector('i').classList.toggle('fa-bars');
            btn.querySelector('i').classList.toggle('fa-times');
        });
    </script>
    @stack('scripts')
</body>
</html>
