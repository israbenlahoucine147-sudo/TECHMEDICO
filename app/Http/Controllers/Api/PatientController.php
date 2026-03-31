<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function profile()
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient introuvable'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $patient
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function statistics()
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient introuvable'
                ], 404);
            }

            $stats = [
                'total_documents' => $patient->documents()->count(),
                'total_messages' => $patient->messages()->count(),
                'messages_non_lus' => 0,
                'total_avis' => $patient->avis()->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient introuvable'
                ], 404);
            }

            $patient->update($request->only([
                'nom', 'prenom', 'date_naissance', 
                'adresse', 'ville', 'telephone', 'groupe_sanguin'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Profil mis à jour',
                'data' => $patient
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
}