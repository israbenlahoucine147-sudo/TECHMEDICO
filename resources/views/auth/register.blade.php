@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-4 d-none d-md-flex align-items-center justify-content-center" 
                         style="background: linear-gradient(45deg, #1A3A5A, #2a5298) !important;">
                        <div class="text-center text-white p-4">
                            <i class="bi bi-shield-check display-1 mb-3" style="color: #C5A059;"></i>
                            <h3 class="fw-bold">TechMedico</h3>
                            <p class="small opacity-75">Vérification d'identité rigoureuse pour votre sécurité.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-8 bg-white p-5">
                        <h2 class="fw-bold mb-2" style="color: #1A3A5A;">Créer un compte</h2>
                        <p class="text-danger small mb-4">
                            <i class="bi bi-exclamation-triangle-fill"></i> 
                            <strong>Attention :</strong> Toute fausse information entraînera la suspension immédiate du compte.
                        </p>
                        
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">Nom Complet</label>
                                    <input type="text" class="form-control bg-light border-0 @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" placeholder="Prénom Nom" required>
                                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">CNE / CIN</label>
                                    <input type="text" class="form-control bg-light border-0 @error('cne') is-invalid @enderror" 
                                           name="cne" value="{{ old('cne') }}" placeholder="Ex: K12345678" required>
                                    @error('cne') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">Téléphone</label>
                                    <input type="tel" class="form-control bg-light border-0 @error('telephone') is-invalid @enderror" 
                                           name="telephone" value="{{ old('telephone') }}" placeholder="0661234567" required>
                                    @error('telephone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">Adresse Email</label>
                                <input type="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" required>
                                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">Ville</label>
                                <input type="text" class="form-control bg-light border-0" name="adresse" value="{{ old('adresse') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">Vous êtes ?</label>
                                <select class="form-select bg-light border-0 fw-bold" name="role" id="roleSelector" onchange="toggleFields()">
                                    {{-- Checks the URL parameter or old input to set the default --}}
                                    <option value="patient" {{ (request()->role == 'patient' || old('role') == 'patient' || (isset($role) && $role == 'patient')) ? 'selected' : '' }}>Patient</option>
                                    <option value="medecin" {{ (request()->role == 'medecin' || old('role') == 'medecin' || (isset($role) && $role == 'medecin')) ? 'selected' : '' }}>Médecin</option>
                                </select>
                            </div>

                            <div id="patientFields">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-uppercase">Assurance Médicale</label>
                                    <select class="form-select bg-light border-0" name="assurance">
                                        <option value="Aucune">Sans Assurance</option>
                                        <option value="CNSS">CNSS</option>
                                        <option value="CNOPS">CNOPS</option>
                                        <option value="AMO">AMO</option>
                                    </select>
                                </div>
                            </div>

                            <div id="medecinFields" style="display:none;">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-uppercase text-primary">Spécialité Médicale</label>
                                    <select class="form-select bg-light border-0 @error('specialite') is-invalid @enderror" name="specialite" id="specialiteInput">
                                        <option value="" selected disabled>Choisir une spécialité...</option>
                                        <option value="Cardiologie">Cardiologie</option>
                                        <option value="Neurologie">Neurologie</option>
                                        <option value="Pédiatrie">Pédiatrie</option>
                                        <option value="Dermatologie">Dermatologie</option>
                                        <option value="Chirurgie">Chirurgie Générale</option>
                                        <option value="Radiologie">Radiologie</option>
                                        <option value="Gynécologie">Gynécologie</option>
                                    </select>
                                    @error('specialite') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-uppercase">Mot de passe</label>
                                    <input type="password" class="form-control bg-light border-0" name="password" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-uppercase">Confirmation</label>
                                    <input type="password" class="form-control bg-light border-0" name="password_confirmation" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm rounded-3" style="background-color: #1A3A5A; border:none;">
                                CRÉER MON COMPTE SÉCURISÉ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    const role = document.getElementById('roleSelector').value;
    const patientDiv = document.getElementById('patientFields');
    const medecinDiv = document.getElementById('medecinFields');
    const specialiteInput = document.getElementById('specialiteInput');

    if (role === 'medecin') {
        patientDiv.style.display = 'none';
        medecinDiv.style.display = 'block';
        specialiteInput.setAttribute('required', 'required');
    } else {
        patientDiv.style.display = 'block';
        medecinDiv.style.display = 'none';
        specialiteInput.removeAttribute('required');
    }
}

// Execute on load to check URL parameters
document.addEventListener('DOMContentLoaded', toggleFields);
</script>
@endsection