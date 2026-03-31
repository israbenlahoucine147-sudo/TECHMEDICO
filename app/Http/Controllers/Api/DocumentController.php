<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DocumentMedical;
use App\Models\Patient;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient introuvable'
                ], 404);
            }

            $documents = DocumentMedical::where('patient_id', $patient->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $documents
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function upload(Request $request)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            if (!$patient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Patient introuvable'
                ], 404);
            }

            if ($request->hasFile('fichier')) {
                $file = $request->file('fichier');
                $taille = $file->getSize();
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('documents'), $filename);

                $document = DocumentMedical::create([
                    'patient_id' => $patient->id,
                    'nom' => $request->nom,
                    'type' => $request->type,
                    'fichier' => $filename,
                    'taille' => $taille,
                    'description' => $request->description
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Document uploadé',
                    'data' => $document
                ], 201);
            }

            return response()->json([
                'success' => false,
                'message' => 'Aucun fichier'
            ], 400);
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
            $document = DocumentMedical::where('patient_id', $patient->id)->findOrFail($id);

            $filepath = public_path('documents/' . $document->fichier);
            if (file_exists($filepath)) {
                unlink($filepath);
            }
            
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Document supprimé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
}