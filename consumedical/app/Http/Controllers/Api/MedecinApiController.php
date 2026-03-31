<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Avis;
use App\Models\Message;
use Illuminate\Http\Request;

class MedecinApiController extends Controller
{
    public function profile()
    {
        $medecin = Medecin::where('user_id', 1)->first();

        if (!$medecin) {
            return response()->json(['success' => false, 'message' => 'Médecin non trouvé'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $medecin
        ]);
    }

    public function statistics()
    {
        $medecin = Medecin::where('user_id', 1)->first();

        if (!$medecin) {
            return response()->json(['success' => false, 'message' => 'Médecin non trouvé'], 404);
        }

        $stats = [
            'total_patients' => Patient::count(),
            'rdv_aujourdhui' => RendezVous::where('medecin_id', $medecin->id)
                ->whereDate('date_heure', today())
                ->where('statut', '!=', 'annule')
                ->count(),
            'rdv_semaine' => RendezVous::where('medecin_id', $medecin->id)
                ->whereBetween('date_heure', [now(), now()->addDays(7)])
                ->where('statut', '!=', 'annule')
                ->count(),
            'total_avis' => Avis::where('medecin_id', $medecin->id)->count(),
            'note_moyenne' => round(Avis::where('medecin_id', $medecin->id)->avg('note') ?? 0, 1),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    public function patients(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        $patients = $query->get();

        return response()->json([
            'success' => true,
            'data' => $patients
        ]);
    }

    public function rendezvous(Request $request)
    {
        $medecin = Medecin::where('user_id', 1)->first();

        $query = RendezVous::where('medecin_id', $medecin->id)->with('patient');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date')) {
            $query->whereDate('date_heure', $request->date);
        }

        $rendezvous = $query->orderBy('date_heure', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $rendezvous
        ]);
    }

    public function rendezvousAujourdhui()
    {
        $medecin = Medecin::where('user_id', 1)->first();

        $rdv = RendezVous::where('medecin_id', $medecin->id)
            ->whereDate('date_heure', today())
            ->where('statut', '!=', 'annule')
            ->with('patient')
            ->orderBy('date_heure')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rdv
        ]);
    }

    public function updateRendezVousStatut(Request $request, $id)
    {
        $medecin = Medecin::where('user_id', 1)->first();

        $rdv = RendezVous::where('medecin_id', $medecin->id)->findOrFail($id);

        $rdv->update(['statut' => $request->statut]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour'
        ]);
    }

    public function avis()
    {
        $medecin = Medecin::where('user_id', 1)->first();

        $avis = Avis::where('medecin_id', $medecin->id)
            ->with('patient')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $avis
        ]);
    }


    /**
 * Liste des messages
 */
public function messages()
{
    $medecin = Medecin::where('user_id', 1)->first();

    $messages = Message::where(function($q) use ($medecin) {
        $q->where('expediteur_id', $medecin->id)
          ->where('expediteur_type', 'medecin');
    })->orWhere(function($q) use ($medecin) {
        $q->where('destinataire_id', $medecin->id)
          ->where('destinataire_type', 'medecin');
    })->with(['patient', 'medecin'])
    ->orderBy('created_at', 'desc')
    ->get();

    return response()->json([
        'success' => true,
        'data' => $messages
    ]);
}

/**
 * Conversation avec un patient
 */
public function conversation($patientId)
{
    $medecin = Medecin::where('user_id', 1)->first();
    $patient = Patient::findOrFail($patientId);

    $messages = Message::where(function($q) use ($patient, $medecin) {
        $q->where('expediteur_type', 'patient')
          ->where('expediteur_id', $patient->id)
          ->where('destinataire_type', 'medecin')
          ->where('destinataire_id', $medecin->id);
    })->orWhere(function($q) use ($patient, $medecin) {
        $q->where('expediteur_type', 'medecin')
          ->where('expediteur_id', $medecin->id)
          ->where('destinataire_type', 'patient')
          ->where('destinataire_id', $patient->id);
    })->orderBy('created_at', 'asc')->get();

    // Marquer comme lus
    Message::where('expediteur_type', 'patient')
        ->where('expediteur_id', $patient->id)
        ->where('destinataire_type', 'medecin')
        ->where('destinataire_id', $medecin->id)
        ->where('lu', false)
        ->update(['lu' => true]);

    return response()->json([
        'success' => true,
        'data' => [
            'patient' => $patient,
            'messages' => $messages
        ]
    ]);
}

/**
 * Envoyer un message
 */
public function sendMessage(Request $request)
{
    $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'contenu' => 'required|string',
    ]);

    $medecin = Medecin::where('user_id', 1)->first();

    $message = Message::create([
        'expediteur_id' => $medecin->id,
        'expediteur_type' => 'medecin',
        'destinataire_id' => $request->patient_id,
        'destinataire_type' => 'patient',
        'contenu' => $request->contenu,
        'lu' => false,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Message envoyé',
        'data' => $message
    ], 201);
}
}