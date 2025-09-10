<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vignette;

class VignetteController extends Controller
{
    /**
     * Lister toutes les vignettes
     */
    public function index()
    {
        $vignettes = Vignette::all();
        return response()->json($vignettes);
    }

    /**
     * Rechercher une vignette par immatriculation
     */
    public function searchByImmatriculation($immatriculation)
    {
        $vignette = Vignette::where('immatriculation', $immatriculation)->first();

        if ($vignette) {
            return response()->json($vignette);
        }

        return response()->json(['message' => 'Vignette non trouvée'], 404);
    }

    /**
     * Ajouter une vignette
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom_prenom' => 'required|string|max:255',
            'immatriculation' => 'required|string|max:100|unique:vignettes',
            'numero_quittance' => 'required|string|max:100',
            'date_vente' => 'required|date',
            'montant' => 'required|numeric',
            'serie' => 'required|string|max:100',
            'date_expiration' => 'required|date',
            'taxe' => 'required|numeric',
        ]);

        $vignette = Vignette::create($request->all());

        return response()->json([
            'message' => 'Vignette créée avec succès',
            'data' => $vignette
        ], 201);
    }

    /**
     * Mettre à jour une vignette
     */
    public function update(Request $request, $id)
    {
        $vignette = Vignette::findOrFail($id);

        $request->validate([
            'nom_prenom' => 'string|max:255',
            'immatriculation' => 'string|max:100|unique:vignettes,immatriculation,' . $id,
            'numero_quittance' => 'string|max:100',
            'date_vente' => 'date',
            'montant' => 'numeric',
            'serie' => 'string|max:100',
            'date_expiration' => 'date',
            'taxe' => 'numeric',
        ]);

        $vignette->update($request->all());

        return response()->json([
            'message' => 'Vignette mise à jour avec succès',
            'data' => $vignette
        ]);
    }

    /**
     * Supprimer une vignette
     */
    public function destroy($id)
    {
        $vignette = Vignette::findOrFail($id);
        $vignette->delete();

        return response()->json(['message' => 'Vignette supprimée avec succès']);
    }
}
