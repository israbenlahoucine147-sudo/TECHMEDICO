@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --akdital-blue: #1a3a5a;
        --akdital-gold: #c5a059;
        --sidebar-width: 280px;
    }

    body { font-family: 'Montserrat', sans-serif; background-color: #f4f7f6; }

    .admin-sidebar {
        width: var(--sidebar-width);
        background: var(--akdital-blue);
        height: 100vh;
        position: fixed;
        left: 0; top: 0;
        color: white; padding-top: 20px; z-index: 1000;
    }

    .sidebar-link {
        padding: 15px 25px;
        display: flex; align-items: center;
        color: rgba(255,255,255,0.7);
        text-decoration: none; transition: 0.3s;
        border-left: 4px solid transparent;
    }

    .sidebar-link:hover, .sidebar-link.active {
        background: rgba(255,255,255,0.1);
        color: white; border-left: 4px solid var(--akdital-gold);
    }

    .sidebar-link i { margin-right: 15px; font-size: 1.2rem; }

    .main-content { margin-left: var(--sidebar-width); padding: 40px; }

    .stat-card {
        background: white; border-radius: 15px; padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s;
    }

    .icon-box {
        width: 50px; height: 50px;
        background: rgba(197, 160, 89, 0.1);
        color: var(--akdital-gold);
        border-radius: 10px; display: flex;
        align-items: center; justify-content: center; font-size: 1.3rem;
    }

    .table-container {
        background: white; border-radius: 15px; padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-top: 30px;
    }

    .badge-medecin { background-color: #e3f2fd; color: #0d47a1; }
    .badge-patient { background-color: #f1f8e9; color: #33691e; }
</style>

<div class="admin-sidebar">
    <div class="px-4 mb-5">
        <h4 class="fw-bold">TECH<span style="color:var(--akdital-gold)">MEDICO</span></h4>
        <small class="opacity-50">ADMIN PANEL</small>
    </div>

    <a href="#" class="sidebar-link active"><i class="bi bi-grid"></i> Vue d'ensemble</a>
    <a href="#" class="sidebar-link"><i class="bi bi-people"></i> Utilisateurs</a>
    <a href="#" class="sidebar-link"><i class="bi bi-activity"></i> Logs Système</a>

    <div style="position: absolute; bottom: 20px; width: 100%;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start text-danger">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="mb-5">
        <h2 class="fw-bold" style="color: var(--akdital-blue)">Tableau de Bord</h2>
        <p class="text-muted">Gestion en temps réel des utilisateurs inscrits.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box me-3"><i class="bi bi-people-fill"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $countTotal }}</h3>
                    <small class="text-muted">Total Inscrits</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box me-3"><i class="bi bi-person-badge"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $countMedecins }}</h3>
                    <small class="text-muted">Médecins</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-box me-3"><i class="bi bi-heart-pulse"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $countPatients }}</h3>
                    <small class="text-muted">Patients</small>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <h5 class="fw-bold mb-4">Dernières Inscriptions</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>CNE/CIN</th>
                        <th>Rôle</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="fw-bold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><code>{{ $user->cne }}</code></td>
                        <td>
                            @if($user->role == 'medecin')
                                <span class="badge badge-medecin text-uppercase">Médecin</span>
                            @else
                                <span class="badge badge-patient text-uppercase">Patient</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Aucun utilisateur inscrit.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection