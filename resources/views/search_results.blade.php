@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center mb-5">
        <i class="bi bi-geo-alt-fill text-gold fs-1 me-3"></i>
        <div>
            <h1 class="playfair fw-bold mb-0">Etablissements à {{ ucfirst($city) }}</h1>
            <p class="text-muted">Nous avons trouvé {{ $cliniques->count() + $medecins->count() }} résultats pour vous.</p>
        </div>
    </div>

    <h3 class="fw-bold mb-4" style="color: var(--akdital-blue);">Cliniques & Centres</h3>
    <div class="row mb-5">
        @forelse($cliniques as $clinique)
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-row h-100">
                
                <div style="width: 160px; background: #f8f9fa;" class="d-flex align-items-center justify-content-center border-end">
                    @if($clinique->image_url)
                        <img src="{{ $clinique->image_url }}" class="h-100 w-100" style="object-fit: cover;">
                    @else
                        <div class="text-center">
                            <i class="bi bi-hospital text-gold display-4"></i>
                            <p class="small text-muted mb-0">SANTÉ</p>
                        </div>
                    @endif
                </div>

                <div class="p-3 flex-grow-1 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h5 class="fw-bold mb-0" style="color: var(--akdital-blue);">{{ $clinique->nom }}</h5>
                        <span class="badge bg-success">Ouvert 24/7</span>
                    </div>
                    
                    <p class="small text-muted mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i> {{ $clinique->adresse }}, <strong>{{ $ville ?? $city }}</strong>
                    </p>
                    
                    <p class="small mb-3">
                        <i class="bi bi-telephone-fill text-primary"></i> {{ $clinique->telephone }}
                    </p>

                    <div class="d-flex gap-2 mt-auto">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($clinique->nom . ' ' . ($ville ?? $city)) }}" 
                           target="_blank" 
                           class="btn btn-gold btn-sm flex-fill rounded-pill py-2 fw-bold text-white">
                            <i class="bi bi-cursor-fill"></i> GPS
                        </a>

                        <a href="tel:{{ str_replace(['-', ' '], '', $clinique->telephone) }}" 
                           class="btn btn-outline-primary btn-sm flex-fill rounded-pill py-2 fw-bold">
                            <i class="bi bi-telephone-outbound-fill"></i> Appeler
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted ps-3">Aucune clinique trouvée dans cette ville.</p>
        @endforelse
    </div>

    <h3 class="fw-bold mb-4" style="color: var(--akdital-blue);">Spécialistes à {{ ucfirst($city) }}</h3>
    <div class="row">
        @forelse($medecins as $medecin)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                <div class="mx-auto bg-light rounded-circle mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-person-fill text-gold fs-1"></i>
                </div>
                <h5 class="fw-bold">{{ $medecin->name }}</h5>
                <p class="text-gold small fw-bold text-uppercase mb-2">{{ $medecin->specialite }}</p>
                <p class="small text-muted mb-3"><i class="bi bi-telephone"></i> {{ $medecin->telephone }}</p>
                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 rounded-pill mt-auto">Prendre Rendez-vous</a>
            </div>
        </div>
        @empty
        <p class="text-muted ps-3">Aucun médecin trouvé dans cette ville.</p>
        @endforelse
    </div>
</div>

<style>
    .text-gold { color: #D4AF37 !important; }
    .btn-gold { background-color: #D4AF37 !important; border-color: #D4AF37 !important; }
    .btn-gold:hover { background-color: #B8860B !important; }
    .playfair { font-family: 'Playfair Display', serif; }
    .rounded-4 { border-radius: 1rem !important; }
</style>
@endsection