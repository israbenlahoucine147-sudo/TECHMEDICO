@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock-fill text-gold display-1"></i>
                        <h2 class="fw-bold mt-3" style="color: var(--akdital-blue);">Bienvenue</h2>
                        <p class="text-muted">Accédez à votre espace TechMedico</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="btn btn-link p-0 small text-decoration-none text-gold fw-bold" href="{{ route('password.request') }}">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold rounded-3 shadow-sm text-uppercase">
                            Se Connecter
                        </button>
                    </form>

                    @if (Route::has('register'))
                        <div class="text-center mt-4">
                            <p class="small text-muted">Vous n'avez pas de compte ? 
                                <a href="{{ route('register') }}" class="text-gold fw-bold text-decoration-none">Créer un compte</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-gold { color: #3756d4 !important; }
    .btn-gold { 
        background-color: #D4AF37 !important; 
        border-color: #D4AF37 !important; 
        color: white !important;
        transition: all 0.3s ease;
    }
    .btn-gold:hover { 
        background-color: #c18b04 !important; 
        transform: translateY(-2px);
    }
    .rounded-4 { border-radius: 1.25rem !important; }
</style>
@endsection