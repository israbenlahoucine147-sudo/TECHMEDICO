<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\Avis;
use App\Models\DocumentMedical;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientWebController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard()
    {
        // Temporaire : ID fixe pour test
        $patient = Patient::where('user_id', 1)->first();
        
        // Vérifier si le patient existe
        if (!$patient) {
            return view('patient.no-data')->with('message', 'Aucun patient trouvé. Veuillez ajouter des données de test.');
        }
        
        $stats = [
            'total_documents' => $patient->documents()->count(),
            'total_messages' => $patient->messages()->count(),
            'messages_non_lus' => 0,
            'total_avis' => 0,
        ];

        return view('patient.dashboard', compact('patient', 'stats'));
    }

    /**
     * Liste des médecins
     */
    public function medecins(Request $request)
    {
        $query = Medecin::query();

        // Recherche texte
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom','like',"%{$search}%")
                  ->orWhere('prenom','like',"%{$search}%")
                  ->orWhere('specialite','like',"%{$search}%")
                  ->orWhere('ville','like',"%{$search}%")
                  ->orWhere('adresse','like',"%{$search}%");
            });
        }

        // filtre spécialité
        if ($request->filled('specialite')) {
            $query->where('specialite',$request->specialite);
        }

        // filtre ville
        if ($request->filled('ville')) {
            $query->where('ville',$request->ville);
        }

        $medecins = $query->paginate(12);

        $specialites = Medecin::distinct()->pluck('specialite');
        $villes = Medecin::distinct()->pluck('ville');

        return view('patient.medecins', compact('medecins','specialites','villes'));
    }

    /**
     * Afficher un médecin
     */
    public function showMedecin($id)
    {
        $medecin = Medecin::with('avis.patient')->findOrFail($id);
        return view('patient.medecin-show', compact('medecin'));
    }

    /**
     * Documents
     */
    public function documents()
    {
        $patient = Patient::where('user_id', 1)->first();
        $documents = $patient->documents()->latest()->get();

        return view('patient.documents', compact('documents'));
    }

    /**
     * Ajouter un document
     */
    public function storeDocument(Request $request)
    {
        $patient = Patient::where('user_id', 1)->first();

        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $taille = $file->getSize();
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('documents'), $filename);

            DocumentMedical::create([
                'patient_id' => $patient->id,
                'nom' => $request->nom,
                'type' => $request->type,
                'fichier' => $filename,
                'taille' => $taille,
                'description' => $request->description
            ]);
        }

        return redirect()->route('patient.documents')
            ->with('success', 'Document ajouté avec succès');
    }

    /**
     * Supprimer document
     */
    public function destroyDocument($id)
    {
        $patient = Patient::where('user_id', 1)->first();
        $document = DocumentMedical::where('patient_id', $patient->id)->findOrFail($id);

        $filepath = public_path('documents/' . $document->fichier);
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        $document->delete();

        return redirect()->route('patient.documents')->with('success', 'Document supprimé');
    }

    /**
     * Messages
     */
    public function messages()
    {
        $patient = Patient::first(); 

        $messages = Message::where(function($q) use ($patient) {
            $q->where('expediteur_id', $patient->id)
              ->where('expediteur_type', 'patient');
        })->orWhere(function($q) use ($patient) {
            $q->where('destinataire_id', $patient->id)
              ->where('destinataire_type', 'patient');
        })->orderBy('created_at', 'asc')->get();

        return view('patient.messages', compact('messages'));
    }

    /**
     * Conversation avec un médecin
     */
    public function conversation($medecinId)
    {
        $patient = Patient::where('user_id', 1)->first();
        
        if (!$patient) {
            return redirect()->route('patient.dashboard')
                ->with('error', 'Patient non trouvé');
        }
        
        $medecin = Medecin::findOrFail($medecinId);

        // Récupérer les messages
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
        Message::where('expediteur_type', 'medecin')
            ->where('expediteur_id', $medecin->id)
            ->where('destinataire_type', 'patient')
            ->where('destinataire_id', $patient->id)
            ->where('lu', false)
            ->update(['lu' => true]);

        return view('patient.conversation', compact('patient', 'medecin', 'messages'));
    }

    /**
     * Envoyer un message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'contenu' => 'required|string',
        ]);

        $patient = Patient::where('user_id', 1)->first();

        if (!$patient) {
            return redirect()->back()->with('error', 'Patient non trouvé');
        }

        Message::create([
            'expediteur_id' => $patient->id,
            'expediteur_type' => 'patient',
            'destinataire_id' => $request->medecin_id,
            'destinataire_type' => 'medecin',
            'contenu' => $request->contenu,
            'lu' => false,
        ]);

        return redirect()->route('patient.messages.conversation', $request->medecin_id)
            ->with('success', 'Message envoyé');
    }

    /**
     * Ajouter un avis
     */
    public function storeAvis(Request $request)
    {
        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'required'
        ]);

        $patient = Patient::where('user_id', 1)->first();

        Avis::updateOrCreate(
            [
                'patient_id' => $patient->id,
                'medecin_id' => $request->medecin_id
            ],
            [
                'note' => $request->note,
                'commentaire' => $request->commentaire
            ]
        );

        return back()->with('success', 'Avis enregistré');
    }

    /**
     * Mes rendez-vous
     */
    public function mesRendezVous()
    {
        $patient = Patient::where('user_id', 1)->first();

        $rendezvous = RendezVous::where('patient_id', $patient->id)
            ->with('medecin')
            ->orderBy('date_heure', 'desc')
            ->paginate(20);

        return view('patient.rendezvous', compact('patient', 'rendezvous'));
    }

    /**
     * Créer un rendez-vous
     */
    public function storeRendezVous(Request $request)
    {
        $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'date_heure' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $patient = Patient::where('user_id', 1)->first();

        RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'motif' => $request->motif,
            'statut' => 'en_attente',
        ]);

        return redirect()->back()->with('success', 'Demande de rendez-vous envoyée au médecin');
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancelRendezVous($id)
    {
        $patient = Patient::where('user_id', 1)->first();
        
        $rdv = RendezVous::where('patient_id', $patient->id)->findOrFail($id);
        
        $rdv->update(['statut' => 'annule']);

        return redirect()->back()->with('success', 'Rendez-vous annulé');
    }
}