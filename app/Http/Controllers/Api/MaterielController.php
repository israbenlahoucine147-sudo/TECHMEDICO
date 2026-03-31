<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materiel;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    /**
     * Liste du matériel
     */
    public function index(Request $request)
    {
        $medecin = Medecin::where('user_id', 1)->first();

        $query = Materiel::where('medecin_id', $medecin->id);

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $materiels = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $materiels
        ]);
    }

    /**
     * Créer un matériel
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie' => 'required|in:equipement,consommable,medicament',
            'quantite' => 'required|integer|min:0',
            'quantite_min' => 'required|integer|min:0',
            'statut' => 'required|in:disponible,en_maintenance,hors_service',
        ]);

        $medecin = Medecin::where('user_id', 1)->first();

        $materiel = Materiel::create([
            'medecin_id' => $medecin->id,
            'nom' => $request->nom,
            'reference' => $request->reference,
            'categorie' => $request->categorie,
            'quantite' => $request->quantite,
            'quantite_min' => $request->quantite_min,
            'description' => $request->description,
            'date_achat' => $request->date_achat,
            'prix_unitaire' => $request->prix_unitaire,
            'statut' => $request->statut,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Matériel ajouté',
            'data' => $materiel
        ], 201);
    }

    /**
     * Mettre à jour
     */
    public function update(Request $request, $id)
    {
        $medecin = Medecin::where('user_id', 1)->first();
        $materiel = Materiel::where('medecin_id', $medecin->id)->findOrFail($id);

        $materiel->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Matériel mis à jour',
            'data' => $materiel
        ]);
    }

    /**
     * Supprimer
     */
    public function destroy($id)
    {
        $medecin = Medecin::where('user_id', 1)->first();
        $materiel = Materiel::where('medecin_id', $medecin->id)->findOrFail($id);

        $materiel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Matériel supprimé'
        ]);
    }
}