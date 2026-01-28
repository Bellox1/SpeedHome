<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accès Sécurisé - SPEED HOME</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(11, 48, 55, 0.8), rgba(40, 98, 58, 0.6)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: white;
            width: 100%;
            max-width: 550px;
            border-radius: 32px;
            padding: 4rem;
            box-shadow: 0 40px 100px rgba(0,0,0,0.5);
            animation: fadeInScale 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 3rem;
        }
        .auth-logo i {
            font-size: 3rem;
            color: var(--secondary-main);
            margin-bottom: 1rem;
        }
        .auth-logo h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-dark);
            letter-spacing: -1px;
        }
        button[type="submit"] {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary-grad);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 2rem;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(11, 48, 55, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(11, 48, 55, 0.3);
            background: var(--secondary-grad);
        }
        .auth-link {
            display: block;
            text-align: center;
            margin-top: 2rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 700;
        }
        .auth-link:hover {
            color: var(--secondary-main);
        }

        /* Role Buttons Styling */
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 0;
        }
        .role-option {
            position: relative;
        }
        .role-option input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        .role-card {
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            padding: 1.5rem 1rem;
            border-radius: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
        }
        .role-card i {
            font-size: 1.8rem;
            color: var(--text-muted);
        }
        .role-card span {
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.2;
        }
        .role-option input:checked + .role-card {
            border-color: var(--secondary-main);
            background: white;
            box-shadow: 0 10px 20px rgba(40, 98, 58, 0.1);
        }
        .role-option input:checked + .role-card i {
            color: var(--secondary-main);
        }
        .role-option input:checked + .role-card span {
            color: var(--secondary-main);
        }

        @media (max-width: 480px) {
            .auth-card { padding: 2.5rem 1.5rem; }
            .role-selector { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="antialiased">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="/" style="text-decoration: none;">
                <i class="fas fa-bolt-lightning"></i>
                <h2>SPEED<span style="color: var(--secondary-main);">HOME</span></h2>
            </a>
        </div>

        {{ $slot }}
    </div>
</body>
</html>
