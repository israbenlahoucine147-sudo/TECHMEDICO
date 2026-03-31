<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Medecin::query();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('specialite', 'like', "%{$search}%")
                      ->orWhere('ville', 'like', "%{$search}%");
                });
            }

            if ($request->filled('specialite')) {
                $query->where('specialite', $request->specialite);
            }

            if ($request->filled('ville')) {
                $query->where('ville', $request->ville);
            }

            $medecins = $query->paginate(12);

            return response()->json([
                'success' => true,
                'data' => $medecins
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $medecin = Medecin::with(['avis.patient', 'tarifs'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $medecin
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Médecin introuvable'
            ], 404);
        }
    }

    public function specialites()
    {
        try {
            $specialites = Medecin::distinct()->pluck('specialite');

            return response()->json([
                'success' => true,
                'data' => $specialites
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function villes()
    {
        try {
            $villes = Medecin::distinct()->pluck('ville');

            return response()->json([
                'success' => true,
                'data' => $villes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
}