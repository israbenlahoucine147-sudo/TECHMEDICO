<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AiController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\MedecinWebController;
use App\Http\Controllers\PatientWebController;

Route::get('/medecin', [MedecinWebController::class, 'index'])->name('medecin');
Route::get('/patient', [PatientWebController::class, 'index'])->name('patient');

/*
|--------------------------------------------------------------------------
| Web Routes - TechMedico
|--------------------------------------------------------------------------
*/

// --- 1. Public Routes (Anyone can see these) ---
Route::get('/', function () {
    return view('welcome');
})->name('index'); 

Route::get('/search/results', [SearchController::class, 'index'])->name('search.results');
Route::post('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');


// --- 2. Authentication & Verification Routes ---
// We enable 'verify' => true to generate email verification routes automatically
Auth::routes(['verify' => true]); 

// Custom Registration Route to capture the role (Patient/Medecin)
// This allows links like /register/medecin to work perfectly
Route::get('register/{role?}', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])
    ->name('register.role');


// --- 3. Protected Routes (Must be Logged In AND Email Verified) ---
// The 'verified' middleware blocks users until they click the link in their email
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Main User Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // --- 4. Admin Specific Dashboard ---
    Route::get('/admin/dashboard', function () {
        // Prevent non-admins from entering (Security Check)
        if (Auth::user()->email !== 'admin@techmedico.com') {
            return redirect('/home')->with('error', 'Accès refusé.');
        }

        // Fetch all users except the main admin
        $users = User::where('email', '!=', 'admin@techmedico.com')
                     ->orderBy('created_at', 'desc')
                     ->get();

        // Calculate Statistics
        $countTotal = User::count();
        $countMedecins = User::where('role', 'medecin')->count();
        $countPatients = User::where('role', 'patient')->count();

        return view('admin.dashboard', compact('users', 'countTotal', 'countMedecins', 'countPatients'));
    })->name('admin.dashboard');

    // Admin User Management
    Route::delete('/admin/user/{id}', function ($id) {
        if (Auth::user()->email !== 'admin@techmedico.com') {
            return abort(403);
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès');
    })->name('admin.user.delete');

});