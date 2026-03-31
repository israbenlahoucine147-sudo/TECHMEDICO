<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\MedecinController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\AvisController;
use App\Http\Controllers\Api\RendezVousController;
use App\Http\Controllers\Api\MedecinApiController;
use App\Http\Controllers\Api\MaterielController;

// Test API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API MediConnect fonctionne !',
        'timestamp' => now()
    ]);
});

// Routes publiques (pas besoin d'auth)
Route::prefix('public')->group(function () {
    Route::get('/medecins', [MedecinController::class, 'index']);
    Route::get('/medecins/{id}', [MedecinController::class, 'show']);
    Route::get('/specialites', [MedecinController::class, 'specialites']);
    Route::get('/villes', [MedecinController::class, 'villes']);
});

// Routes patient
Route::prefix('patient')->group(function () {
    // Profil
    Route::get('/profile', [PatientController::class, 'profile']);
    Route::put('/profile', [PatientController::class, 'updateProfile']);
    Route::get('/statistics', [PatientController::class, 'statistics']);
    
    // Documents
    Route::get('/documents', [DocumentController::class, 'index']);
    Route::post('/documents', [DocumentController::class, 'upload']);
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy']);
    
    // Messages
    Route::get('/messages/unread', [MessageController::class, 'unreadCount']);
    Route::get('/messages/{medecin_id}', [MessageController::class, 'conversation']);
    Route::post('/messages', [MessageController::class, 'send']);
    
    // Rendez-vous
    Route::get('/rendezvous', [RendezVousController::class, 'patientIndex']);
    Route::post('/rendezvous', [RendezVousController::class, 'store']);
    Route::delete('/rendezvous/{id}', [RendezVousController::class, 'cancel']);
    
    // Avis
    Route::get('/avis', [AvisController::class, 'index']);
    Route::post('/avis', [AvisController::class, 'store']);
    Route::delete('/avis/{id}', [AvisController::class, 'destroy']);
});

// Routes médecin
Route::prefix('medecin')->group(function () {
    // Profil
    Route::get('/profile', [MedecinApiController::class, 'profile']);
    Route::put('/profile', [MedecinApiController::class, 'updateProfile']);
    Route::get('/statistics', [MedecinApiController::class, 'statistics']);
    
    // Patients
    Route::get('/patients', [MedecinApiController::class, 'patients']);
    
    // Rendez-vous
    Route::get('/rendezvous', [MedecinApiController::class, 'rendezvous']);
    Route::get('/rendezvous/aujourdhui', [MedecinApiController::class, 'rendezvousAujourdhui']);
    Route::put('/rendezvous/{id}/statut', [MedecinApiController::class, 'updateRendezVousStatut']);
    
    // Messages
    Route::get('/messages', [MedecinApiController::class, 'messages']);
    Route::get('/messages/{patient_id}', [MedecinApiController::class, 'conversation']);
    Route::post('/messages', [MedecinApiController::class, 'sendMessage']);
    
    // Matériel
    Route::get('/materiels', [MaterielController::class, 'index']);
    Route::post('/materiels', [MaterielController::class, 'store']);
    Route::put('/materiels/{id}', [MaterielController::class, 'update']);
    Route::delete('/materiels/{id}', [MaterielController::class, 'destroy']);
    
    // Avis
    Route::get('/avis', [MedecinApiController::class, 'avis']);
});