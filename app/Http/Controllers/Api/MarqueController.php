<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Marque;
use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MarqueController extends Controller
{
   
 
   
   
    public function marqueApi()
    {
        try {
            $marque = Marque::all();
            return response()->json(['status' => '00', 'data' => $marque], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }

    public function editMarqueApi($id)
    {
        try {
            $marque = Marque::findOrFail($id);
            // Renvoyer la marque trouvée
            return response()->json(['status' => '00', 'marque' => $marque], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération de la marque: ' . $e->getMessage()], 500);
        }
    }

    public function updateMarqueApi(Request $request, $id)
    {
        try {
            $marque = Marque::findOrFail($id);

            // Mettre à jour les propriétés de la marque
            $marque->nomCategorie = $request->nomCategorie;

            $marque->save();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'marque mise à jour avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la marque: ' . $e->getMessage()], 500);
        }
    }

    public function deleteMarqueApi($id)
    {
        try {
            $marque = Marque::findOrFail($id);
            $marque->delete();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'marque supprimée avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression de la marque: ' . $e->getMessage()], 500);
        }
    }
}
