<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;
use Exception;

class AiController extends Controller
{
    public function chat(Request $request)
    {
        try {
            $userMessage = $request->input('message');

           
            $apiKey = env('OPENAI_API_KEY');
            
            if (!$apiKey) {
                return response()->json(['reply' => "Erreur : La clé OPENAI_API_KEY est manquante dans le fichier .env"]);
            }

            
            $client = OpenAI::client($apiKey);

            $result = $client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => 'Tu es l assistant médical de TechMedico au Maroc. Sois bref et pro.'
                    ],
                    ['role' => 'user', 'content' => $userMessage],
                ],
            ]);

            return response()->json([
                'reply' => $result->choices[0]->message->content
            ]);

        } catch (Exception $e) {
            
            return response()->json([
                'reply' => "Erreur technique : " . $e->getMessage()
            ], 500);
        }
    }
}