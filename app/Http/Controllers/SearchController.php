<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Clinique;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->input('city'); // Ex: Nador
        $query = $request->input('query'); // Ex: Scanner ou Dr Alami

        // 1. Chercher les Cliniques dans cette ville
        $cliniques = Clinique::where('ville', 'like', "%$city%")
            ->when($query, function ($q) use ($query) {
                return $q->where('nom', 'like', "%$query%");
            })->get();

        // 2. Chercher les Médecins dans cette ville
        $medecins = User::where('role', 'medecin')
            ->where('adresse', 'like', "%$city%")
            ->when($query, function ($q) use ($query) {
                return $q->where('name', 'like', "%$query%")
                         ->orWhere('specialite', 'like', "%$query%");
            })->get();

        return view('search_results', compact('cliniques', 'medecins', 'city'));
    }
}

