
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedecinWebController;
use App\Http\Controllers\PatientWebController;

// Test
Route::get('/test-medecin', function() {
    return 'TEST MÉDECIN FONCTIONNE !';
});

// Redirection racine
Route::get('/', function() {
    return redirect()->route('patient.dashboard');
});

// ==========================================
// ROUTES PATIENT
// ==========================================
Route::prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/medecins', [PatientWebController::class, 'medecins'])->name('medecins');
    Route::get('/medecins/{id}', [PatientWebController::class, 'showMedecin'])->name('medecins.show');
    
    // Rendez-vous
    Route::get('/mes-rendezvous', [PatientWebController::class, 'mesRendezVous'])->name('rendezvous');
    Route::post('/rendezvous', [PatientWebController::class, 'storeRendezVous'])->name('rendezvous.store');
    Route::delete('/rendezvous/{id}', [PatientWebController::class, 'cancelRendezVous'])->name('rendezvous.cancel');
    
    // Messages
    Route::get('/messages', [PatientWebController::class, 'messages'])->name('messages');
    Route::get('/messages/{medecinId}', [PatientWebController::class, 'conversation'])->name('messages.conversation');
    Route::post('/messages', [PatientWebController::class, 'sendMessage'])->name('messages.send');
    
    // Documents
    Route::get('/documents', [PatientWebController::class, 'documents'])->name('documents');
    Route::post('/documents', [PatientWebController::class, 'storeDocument'])->name('documents.store');
    Route::delete('/documents/{id}', [PatientWebController::class, 'destroyDocument'])->name('documents.destroy');
    
    // Avis
    Route::get('/mes-avis', [PatientWebController::class, 'mesAvis'])->name('avis');
    Route::post('/avis', [PatientWebController::class, 'storeAvis'])->name('avis.store');
    Route::delete('/avis/{id}', [PatientWebController::class, 'destroyAvis'])->name('avis.destroy');
});

// ==========================================
// ROUTES MÉDECIN
// ==========================================
Route::prefix('medecin')->name('medecin.')->group(function () {
    Route::get('/dashboard', [MedecinWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/patients', [MedecinWebController::class, 'patients'])->name('patients');
    Route::get('/rendezvous', [MedecinWebController::class, 'rendezvous'])->name('rendezvous');
    Route::put('/rendezvous/{id}/statut', [MedecinWebController::class, 'updateRendezVousStatut'])->name('rendezvous.updateStatut');
    Route::get('/avis', [MedecinWebController::class, 'avis'])->name('avis');
    Route::get('/profil', [MedecinWebController::class, 'profil'])->name('profil');
    
    // Matériel
    Route::get('/materiels', [MedecinWebController::class, 'materiels'])->name('materiels');
    Route::post('/materiels', [MedecinWebController::class, 'storeMateriel'])->name('materiels.store');
    Route::put('/materiels/{id}', [MedecinWebController::class, 'updateMateriel'])->name('materiels.update');
    Route::delete('/materiels/{id}', [MedecinWebController::class, 'destroyMateriel'])->name('materiels.destroy');


    Route::get('/messages', [MedecinWebController::class, 'messages'])->name('messages');
    Route::get('/messages/{patientId}', [MedecinWebController::class, 'conversation'])->name('messages.conversation');
    Route::post('/messages', [MedecinWebController::class, 'sendMessage'])->name('messages.send');
});
// FIN ROUTES MÉDECIN