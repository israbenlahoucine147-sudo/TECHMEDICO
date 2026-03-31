<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Patient;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function conversation($medecinId)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            $messages = Message::where(function($query) use ($patient, $medecinId) {
                $query->where('expediteur_id', $patient->id)
                      ->where('expediteur_type', 'patient')
                      ->where('destinataire_id', $medecinId)
                      ->where('destinataire_type', 'medecin');
            })->orWhere(function($query) use ($patient, $medecinId) {
                $query->where('expediteur_id', $medecinId)
                      ->where('expediteur_type', 'medecin')
                      ->where('destinataire_id', $patient->id)
                      ->where('destinataire_type', 'patient');
            })->orderBy('created_at', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $messages
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function send(Request $request)
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            $message = Message::create([
                'expediteur_id' => $patient->id,
                'expediteur_type' => 'patient',
                'destinataire_id' => $request->medecin_id,
                'destinataire_type' => 'medecin',
                'contenu' => $request->contenu,
                'lu' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message envoyé',
                'data' => $message
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }

    public function unreadCount()
    {
        try {
            $patient = Patient::where('user_id', 1)->first();

            $count = Message::where('destinataire_id', $patient->id)
                           ->where('destinataire_type', 'patient')
                           ->where('lu', false)
                           ->count();

            return response()->json([
                'success' => true,
                'data' => ['count' => $count]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
}