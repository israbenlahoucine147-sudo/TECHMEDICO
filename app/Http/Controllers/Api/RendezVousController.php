<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\Patient;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    /**
     * Liste des rendez-vous du patient
     */
    public function patientIndex()
    {
        $patient = Patient::where('user_id', 1)->first(); // TODO: auth()->user()->patient

        $rendezvous = RendezVous::where('patient_id', $patient->id)
            ->with('medecin')
            ->orderBy('date_heure', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rendezvous
        ]);
    }

    /**
     * Créer un rendez-vous
     */
    public function store(Request $request)
    {
        $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'date_heure' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $patient = Patient::where('user_id', 1)->first();

        $rdv = RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'motif' => $request->motif,
            'statut' => 'en_attente',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous créé avec succès',
            'data' => $rdv->load('medecin')
        ], 201);
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancel($id)
    {
        $patient = Patient::where('user_id', 1)->first();
        
        $rdv = RendezVous::where('patient_id', $patient->id)->findOrFail($id);
        
        $rdv->update(['statut' => 'annule']);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous annulé'
        ]);
    }
}