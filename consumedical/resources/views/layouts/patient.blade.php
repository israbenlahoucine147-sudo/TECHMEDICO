<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechMedico - Espace Patient')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --akdital-blue: #1a3a5a;
            --akdital-gold: #c5a059;
            --soft-white: #f8f9fa;
        }
        body { 
            font-family: 'Montserrat', sans-serif; 
            color: #333; 
            overflow-x: hidden; 
            line-height: 1.6; 
            background: var(--soft-white);
        }
        h1, h2, .playfair { 
            font-family: 'Playfair Display', serif; 
        }
        .navbar { 
            background: white; 
            border-bottom: 1px solid rgba(197, 160, 89, 0.3); 
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand { 
            font-weight: 700; 
            color: var(--akdital-blue) !important; 
            letter-spacing: 2px; 
            font-size: 1.5rem;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--akdital-blue) 0%, #2c5282 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .hero-title { 
            font-size: 2.5rem; 
            font-weight: 700; 
            margin-bottom: 0.5rem; 
        }
        .card-custom {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background: white;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .stat-card {
            padding: 2rem; 
            text-align: center; 
            background: white;
            border-left: 5px solid var(--akdital-gold);
            height: 100%;
        }
        .stat-number { 
            font-size: 2.5rem; 
            font-weight: 700; 
            color: var(--akdital-gold); 
            margin: 0;
        }
        .btn-gold { 
            background: var(--akdital-gold); 
            color: white !important; 
            border: none; 
            padding: 12px 30px; 
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.3s;
        }
        .btn-gold:hover {
            background: #b08f4a;
            transform: translateY(-2px);
        }
        .btn-blue {
            background: var(--akdital-blue);
            color: white !important;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 4px;
        }
        .btn-blue:hover {
            background: #0f2438;
        }
        .section-padding { 
            padding: 2rem 0; 
        }
        .text-gold { 
            color: var(--akdital-gold); 
        }
        .text-blue {
            color: var(--akdital-blue);
        }
        .nav-link {
            color: var(--akdital-blue) !important;
            font-weight: 600;
            padding: 10px 20px !important;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--akdital-gold) !important;
        }
        .badge-gold {
            background: var(--akdital-gold);
            color: white;
        }
        .badge-success { background: #27ae60; }
        .badge-warning { background: #f39c12; }
        .badge-danger { background: #e74c3c; }
        .badge-secondary { background: #95a5a6; }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand playfair" href="{{ route('patient.dashboard') }}">
                <i class="bi bi-hospital me-2"></i>TechMedico
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}" 
                           href="{{ route('patient.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.medecins*') ? 'active' : '' }}" 
                           href="{{ route('patient.medecins') }}">
                            <i class="bi bi-person-badge me-1"></i>Médecins
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.rendezvous*') ? 'active' : '' }}" 
                           href="{{ route('patient.rendezvous') }}">
                            <i class="bi bi-calendar-check me-1"></i>Rendez-vous
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.documents*') ? 'active' : '' }}" 
                           href="{{ route('patient.documents') }}">
                            <i class="bi bi-folder me-1"></i>Documents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('patient.messages*') ? 'active' : '' }}" 
                           href="{{ route('patient.messages') }}">
                            <i class="bi bi-chat me-1"></i>Messages
                        </a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="#" class="btn btn-gold btn-sm">
                            <i class="bi bi-person-circle me-1"></i>Profil
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Contenu -->
    @yield('content')

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: var(--akdital-blue); color: white;">
        <div class="container">
            <p class="mb-0">&copy; 2026 TechMedico - Espace Patient - Tous droits réservés</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>