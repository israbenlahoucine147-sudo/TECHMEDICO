<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // Importation importante pour la fonction

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Par défaut (si ce n'est pas l'admin), on redirige vers l'accueil
    protected $redirectTo = '/'; 

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Cette fonction gère la redirection personnalisée après connexion
     */
    protected function authenticated(Request $request, $user)
    {
        // 1. Vérification si c'est l'ADMIN (Mets ton email admin ici)
        if ($user->email == 'admin@techmedico.com') {
            return redirect()->route('admin.dashboard');
        }

        // 2. Si c'est un Patient ou Médecin classique, redirection par défaut
        return redirect('/');
    }
}