<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ProcureFlowr - Service Achat')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts - Modern Professional Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Global Font Settings */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            font-weight: 400;
            line-height: 1.6;
            letter-spacing: -0.01em;
            margin: 0px;
            
        }

        .navbar-brand, .nav-link {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            letter-spacing: -0.02em;
            
        }

        .logout{
            border: solid 2px #ff0000;
            border-radius: 20px;
            color: #ff0000;
            transition: all 0.3s ease;
        }
        .logout:hover{
            background-color: #000;
            color: #fff;
            transform: translateY(-2px);
        }
        .nav-link{
            font-weight: bold;
            position: relative;
            transition: all 0.3s ease;
            padding-bottom: 8px !important;
            
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #ff0000, #ff6b35);
            transition: all 0.4s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link:hover {
            color: #ff0000 !important;
            transform: translateY(-2px);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        .navbar-brand:hover {
            transform: scale(1.05);
            color: #ff0000 !important;
        }
        .navbar{
          background: white;
        }

        /* Profile Dropdown Styles */
        .profile-dropdown {
            position: relative;
        }

        .profile-toggle {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            background: rgba(255, 0, 0, 0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .profile-toggle:hover {
            background: rgba(255, 0, 0, 0.2);
            border-color: #ff0000;
            transform: translateY(-2px);
            color: #ff0000;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ff0000;
            margin-right: 0.75rem;
            transition: all 0.3s ease;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-name {
            font-weight: 600;
            font-size: 0.9rem;
            line-height: 1.2;
            margin: 0;
        }

        .profile-role {
            font-size: 0.75rem;
            opacity: 0.8;
            margin: 0;
        }

        .dropdown-menu-custom {
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.15),
                0 10px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            min-width: 280px;
            padding: 1rem;
            margin-top: 0.5rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
        }

        .profile-dropdown:hover .dropdown-menu-custom {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            text-align: center;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .dropdown-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ff0000;
            margin-bottom: 0.5rem;
        }

        .dropdown-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2c3e50;
            margin: 0;
        }

        .dropdown-email {
            font-size: 0.85rem;
            color: #6c757d;
            margin: 0;
        }

        .dropdown-item-custom {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border-radius: 10px;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
        }

        .dropdown-item-custom:hover {
            background: rgba(255, 0, 0, 0.1);
            color: #ff0000;
            transform: translateX(5px);
        }

        .dropdown-item-custom i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        @yield('styles')
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('service_achat.home') }}">
            <i class="fas fa-shopping-cart me-2"></i>Home
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav" style="width: 98%; display: flex; justify-content: space-between; align-items: center;">
                <div class="d-flex">
                    <a class="nav-link active" aria-current="page" href="{{ route('service_achat_consultation') }}">
                        <i class="fas fa-search me-2"></i>Consultation
                    </a>
                    <a class="nav-link active" href="{{ route('service_achat_suivi_factures') }}">
                       <i class="fas fa-file-invoice me-2"></i>Suivi Factures
                   </a>
                   <a class="nav-link active" href="{{ route('service_achat_etat_demandes') }}">
                       <i class="fas fa-chart-bar me-2"></i>État Demandes
                   </a>
                   <a class="nav-link active" href="{{ route('service_achat_bande_commande') }}">
                       <i class="fas fa-file-export me-2"></i>Bande de Commande
                   </a>
                   <a class="nav-link active" href="{{ route('service_achat.suivi.cloturees') }}">
                       <i class="fas fa-history me-2"></i>Demandes Cloturées
                   </a>
                </div>

                <div class="d-flex align-items-center">
                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown me-3">
                        <div class="profile-toggle">
                            <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('images/default-avatar.png') }}"
                                 alt="Profile" class="profile-avatar">
                            <div class="profile-info">
                                <div class="profile-name">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</div>
                                <div class="profile-role">{{ auth()->user()->Role->name ?? 'Service Achat' }}</div>
                            </div>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </div>

                        <div class="dropdown-menu-custom">
                            <div class="dropdown-header">
                                <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('images/default-avatar.png') }}"
                                     alt="Profile" class="dropdown-avatar">
                                <div class="dropdown-name">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</div>
                                <div class="dropdown-email">{{ auth()->user()->email }}</div>
                            </div>

                            <a href="{{ route('achats.profile') }}" class="dropdown-item-custom">
                                <i class="fas fa-user"></i>
                                Mon Profil
                            </a>

                            <a href="{{ route('achats.profile.edit') }}" class="dropdown-item-custom">
                                <i class="fas fa-edit"></i>
                                Modifier Profil
                            </a>

                            <a href="{{ route('achats.profile.photo') }}" class="dropdown-item-custom">
                                <i class="fas fa-camera"></i>
                                Changer Photo
                            </a>

                            <a href="{{ route('achats.profile.password') }}" class="dropdown-item-custom">
                                <i class="fas fa-lock"></i>
                                Changer Mot de Passe
                            </a>

                            <div style="border-top: 1px solid rgba(0, 0, 0, 0.1); margin: 0.5rem 0; padding-top: 0.5rem;">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item-custom" style="width: 100%; border: none; background: none; text-align: left;">
                                        <i class="fas fa-sign-out-alt"></i>
                                        Se Déconnecter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
@yield('scripts')
</body>
</html>
