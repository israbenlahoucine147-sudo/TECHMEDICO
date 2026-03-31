<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Patient;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index()
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            $avis = Avis::where('patient_id', $patient->id)
                ->with('medecin')
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data' => $avis
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            $avis = Avis::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'medecin_id' => $request->medecin_id
                ],
                [
                    'note' => $request->note,
                    'commentaire' => $request->commentaire
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Avis enregistré',
                'data' => $avis
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();
            $avis = Avis::where('patient_id', $patient->id)->findOrFail($id);
            $avis->delete();

            return response()->json([
                'success' => true,
                'message' => 'Avis supprimé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
}