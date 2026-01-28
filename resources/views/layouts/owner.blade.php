<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Propriétaire - SPEED HOME</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="sidebar-overlay" id="overlay"></div>

    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar" id="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-bolt-lightning"></i>
                <span style="color: white;">SPEED<span style="color: var(--secondary-main);">HOME</span></span>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> <span>Mes logéments</span></a></li>
                <li><a href="{{ route('owner.properties.create') }}" class="{{ request()->routeIs('owner.properties.create') ? 'active' : '' }}"><i class="fas fa-plus-circle"></i> <span>Publier un bien</span></a></li>
                <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}"><i class="fas fa-user-circle"></i> <span>Mon Profil</span></a></li>
                <li style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1.5rem;">
                    <a href="{{ route('welcome') }}"><i class="fas fa-rocket"></i> <span>Site public</span></a>
                </li>
            </ul>
        </aside>

        <main class="dashboard-main">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem; flex-wrap: wrap; gap: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 style="font-weight: 800; color: var(--primary-dark); font-size: 1.8rem; letter-spacing: -0.5px;">Espace Propriétaire</h2>
                </div>
                
                <div style="display: flex; align-items: center; gap: 1.5rem; background: white; padding: 0.6rem 1rem; border-radius: 20px; box-shadow: var(--shadow-small);">
                    <div style="text-align: right; border-right: 1px solid #f1f5f9; padding-right: 1.5rem;">
                        <div style="font-weight: 800; color: var(--primary-dark); font-size: 0.95rem;">{{ Auth::user()->name }}</div>
                        <small style="color: var(--secondary-main); font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px;">Hôte Certifié</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: var(--danger-main); cursor: pointer; font-size: 1.2rem;" title="Déconnexion">
                            <i class="fas fa-power-off"></i>
                        </button>
                    </form>
                </div>
            </header>

            @if(session('success'))
                <div style="background: var(--success-main); color: white; padding: 1.25rem 2rem; border-radius: 20px; margin-bottom: 3rem; display: flex; align-items: center; gap: 1rem; box-shadow: 0 10px 15px -3px rgba(40, 98, 58, 0.1);">
                    <i class="fas fa-check-circle fa-lg"></i> 
                    <span style="font-weight: 600;">{{ session('success') }}</span>
                </div>
            @endif

            <div class="dashboard-content">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const btn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
        }

        btn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        if (window.innerWidth <= 768) {
            sidebar.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', toggleSidebar);
            });
        }
    </script>
</body>
</html>
