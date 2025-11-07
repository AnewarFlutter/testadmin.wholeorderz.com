<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesure;
use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MesureController extends Controller
{

public function mesureApi()
    {
        try {
            $mesure = Mesure::all();
            return response()->json(['status' => '00', 'data' => $mesure], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }


    public function editMesureApi($id) {
        try {
            $mesure = Mesure::findOrFail($id);
            // Renvoyer la mesure trouvée
            return response()->json(['status' => '00', 'mesure' => $mesure], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération de la mesure: ' . $e->getMessage()], 500);
        }
    }

    public function updateMesureApi(Request $request, $id) {
        try {
            $categorie = Mesure::findOrFail($id);

            // Mettre à jour les propriétés de la mesure
            $categorie->nomCategorie = $request->nomCategorie;

            $categorie->save();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'mesure mise à jour avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la mesure: ' . $e->getMessage()], 500);
        }
    }

    public function deleteMesureApi($id) {
        try {
            $categorie = Mesure::findOrFail($id);
            $categorie->delete();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'mesure supprimée avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression de la mesure: ' . $e->getMessage()], 500);
        }
    }

}
