<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use App\Models\Produits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

public function categoryApi()
    {
        try {
            $categories = CategoryProduct::all();
            
              // Ajout du chemin complet de l'image de la galerie pour chaque produit
            foreach ($categories as $categorie) {
                if ($categorie->imageCategorie) {
                    $categorie->imageCategorie = asset("categorieImage/{$categorie->imageCategorie}");
                } else {
                    $categorie->imageCategorie = null;
                }
            }
            return response()->json(['status' => '00', 'data' => $categories], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }


    public function editCategorieApi($id) {
        try {
            $categorie = CategoryProduct::findOrFail($id);
            // Renvoyer la catégorie trouvée
            return response()->json(['status' => '00', 'categorie' => $categorie], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération de la catégorie: ' . $e->getMessage()], 500);
        }
    }

    public function updateCategorieApi(Request $request, $id) {
        try {
            $categorie = CategoryProduct::findOrFail($id);

            // Mettre à jour les propriétés de la catégorie
            $categorie->nomCategorie = $request->nomCategorie;

            $categorie->save();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'Catégorie mise à jour avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la catégorie: ' . $e->getMessage()], 500);
        }
    }

    public function deleteCategorieApi($id) {
        try {
            $categorie = CategoryProduct::findOrFail($id);
            $categorie->delete();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'Catégorie supprimée avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression de la catégorie: ' . $e->getMessage()], 500);
        }
    }
    
    
       public function filtreGalerieApiWholeOders(Request $request)
    {
        try {
            $idCategorieProduit = $request->idCategorieProduit;
            $idUser = $request->idUser;
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Enlever le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupération de l'utilisateur
            $user = User::find($idUser);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }


            $galeries = DB::table('galeries')
                ->select(
                    'galeries.id',
                    'galeries.nomImage',
                    'galeries.idCategorieProduit',
                    'galeries.galerieImage',
                    'galeries.etatImportationImage',
                )
                ->where('galeries.etatImportationImage', '=', '0')
                ->where('galeries.idCategorieProduit', '=', $idCategorieProduit)
                ->get();
            foreach ($galeries as $galerie) {
                if ($galerie->galerieImage) {
                    $galerie->galerieImage = asset("galerieImage/{$galerie->galerieImage}");
                } else {
                    $galerie->galerieImage = null;
                }
            }
            return response()->json(['status' => '00', 'galeries' => $galeries], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()], 500);
        }
    }

    public function filtreGalerieApiFournsieur(Request $request)
    {
        try {
            $idCategorieProduit = $request->idCategorieProduit;
            $idUser = $request->idUser;
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Enlever le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupération de l'utilisateur
            $user = User::find($idUser);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }


            $galeries = DB::table('galeries')
                ->select(
                    'galeries.id',
                    'galeries.nomImage',
                    'galeries.idCategorieProduit',
                    'galeries.galerieImage',
                    'galeries.etatImportationImage',
                )
                ->where('galeries.etatImportationImage', '=', '1')
                ->where('galeries.idCategorieProduit', '=', $idCategorieProduit)
                ->get();
            foreach ($galeries as $galerie) {
                if ($galerie->galerieImage) {
                    $galerie->galerieImage = asset("galerieImage/{$galerie->galerieImage}");
                } else {
                    $galerie->galerieImage = null;
                }
            }
            return response()->json(['status' => '00', 'galeries' => $galeries], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()], 500);
        }
    }
}
