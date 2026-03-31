@extends('layouts.patient')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="text-center py-5">
            <i class="bi bi-exclamation-triangle" style="font-size: 5rem; color: var(--akdital-gold);"></i>
            <h2 class="playfair text-blue mt-4">{{ $message }}</h2>
            <p class="text-muted mt-3">Veuillez exécuter les commandes SQL ci-dessous dans phpMyAdmin :</p>
            
            <div class="search-box mt-4 text-start" style="max-width: 800px; margin: 0 auto;">
                <h5 class="text-blue mb-3">1. Créer un utilisateur</h5>
                <pre style="background: #f5f5f5; padding: 15px; border-left: 3px solid var(--akdital-gold);">
INSERT INTO users (name, email, email_verified_at, password, created_at, updated_at) 
VALUES ('Patient Test', 'patient@test.com', NOW(), '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());
                </pre>

                <h5 class="text-blue mb-3 mt-4">2. Créer un patient</h5>
                <pre style="background: #f5f5f5; padding: 15px; border-left: 3px solid var(--akdital-gold);">
INSERT INTO patients (user_id, nom, prenom, ville, telephone, groupe_sanguin, date_naissance, created_at, updated_at)
VALUES (1, 'Alami', 'Mohamed', 'Nador', '0612345678', 'A+', '1990-05-15', NOW(), NOW());
                </pre>

                <h5 class="text-blue mb-3 mt-4">3. Créer des médecins</h5>
                <pre style="background: #f5f5f5; padding: 15px; border-left: 3px solid var(--akdital-gold);">
INSERT INTO medecins (user_id, nom, prenom, specialite, telephone, email, adresse, ville, accepte_nouveaux_patients, created_at, updated_at)
VALUES 
(1, 'Benali', 'Ahmed', 'Cardiologie', '0612345679', 'benali@test.com', '123 Rue Hassan II', 'Nador', 1, NOW(), NOW()),
(1, 'El Fassi', 'Fatima', 'Pédiatrie', '0612345680', 'elfassi@test.com', '456 Avenue Mohamed V', 'Nador', 1, NOW(), NOW()),
(1, 'Alaoui', 'Karim', 'Dermatologie', '0612345681', 'alaoui@test.com', '789 Boulevard Zerktouni', 'Casablanca', 1, NOW(), NOW());
                </pre>

                <div class="mt-4">
                    <a href="{{ route('patient.dashboard') }}" class="btn btn-gold">
                        <i class="bi bi-arrow-clockwise me-2"></i>Rafraîchir la page
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection