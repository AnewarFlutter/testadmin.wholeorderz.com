<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use App\Models\Panier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavorisController extends Controller
{

      public function getProduitFavoris(Request $request)
    {
        try {
            $idUserEntreprise = $request->idUser;
            $bearerToken = $request->header('Authorization');
            $idFavoris = $request->idProduitFavoris;
            $nouvelleQuantite = $request->quantite;

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Retirer le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupérer l'utilisateur
            $user = User::find($idUserEntreprise);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }

            // Mettre à jour la quantité du produit dans les favoris si les deux paramètres sont fournis
            if (!empty($idFavoris) && !empty($nouvelleQuantite)) {
                $updateResult = DB::table('favoris')
                    ->where('idUserEntreprise', $idUserEntreprise)
                    ->where('id', $idFavoris)
                    ->update(['quantite' => $nouvelleQuantite]);

                // Vérifier si la mise à jour a réussi
                if ($updateResult === 0) {
                    return response()->json(['status' => '01', 'message' => 'Mise à jour échouée ou aucun changement détecté'], 400);
                }
            }

            // Récupérer les détails des favoris non finalisés
            $favoris = DB::table('favoris')
                ->join('produits', 'favoris.idProduit', '=', 'produits.id')
                ->join('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
                ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
                ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
                ->select(
                    'favoris.id',
                    'favoris.idProduit',
                    'favoris.idUserEntreprise',
                    'favoris.nomCommercial',
                    'favoris.quantite',
                    'favoris.codeFavoris',
                    'produits.id as produit_id',
                    'produits.idUser',
                    'produits.nomProduit',
                    'produits.idCategorieProduit',
                    'produits.descriptionProduit',
                    'produits.idGalerieImage',
                    'produits.tarifRegulier',
                    'produits.tarifPromo',
                    'produits.codeProduitSysteme',
                    'produits.codeUGS',
                    'produits.quantiteEnStock',
                    'produits.etatStock',
                    'produits.idUniteMesure',
                    'mesures.nomMesure',
                    'galeries.id as galerie_id',
                    'galeries.galerieImage',
                    'galeries.nomImage',
                    'pictures.logo',
                )
                ->where('favoris.idUserEntreprise', $idUserEntreprise)
                ->where('favoris.status', 'non finalisé')
                ->get();

            // Ajout du chemin complet pour les images
            foreach ($favoris as $favori) {
                if ($favori->galerieImage) {
                    $favori->galerieImage = asset("galerieImage/{$favori->galerieImage}");
                } else {
                    $favori->galerieImage = null;
                }
                
                 if ($favori->logo) {
                    $favori->logo =  asset("logo/{$favori->logo}");
                } else {
                    $favori->logo = null;
                }
            }

            // Regrouper les produits par codePanier
            $groupedFavoris = $favoris->groupBy('codePanier');

            // Compter le nombre total de produits dans les paniers
            $totalProduits = $favoris->count();

            return response()->json([
                'status' => '00',
                'message' => 'Paniers récupérés avec succès',
                'produitsFavoris' => $groupedFavoris,
                'totalProduits' => $totalProduits,
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json([
                'status' => '01',
                'message' => 'Erreur lors de la récupération des paniers: ' . $e->getMessage()
            ], 500);
        }
    }





public function favoriStore(Request $request)
{
    try {
        $idAuthUser = $request->idUser;
        $produit = $request->idProduit;
        $nomCommercial = $request->nomCommercial;
        $quantite = isset($request->quantite) ? $request->quantite : 1;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::find($idAuthUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        $existingPanier = Favori::where('idUserEntreprise', $idAuthUser)
                                ->where('status', 'non finalisé')
                                ->first();

        $codePanier = $existingPanier ? $existingPanier->codeFavoris : uniqid('favoris_', true);

        // Vérifier si le produit existe déjà dans le panier
        $existingProduit = Favori::where('idUserEntreprise', $idAuthUser)
                                 ->where('codeFavoris', $codePanier)
                                 ->where('idProduit', $produit)
                                 ->first();

        if ($existingProduit) {
            return response()->json(['status' => '01', 'message' => 'Le produit est déjà dans la favoris'], 400);
        }

        $panier = new Favori;
        $panier->idProduit = $produit;
        $panier->idUserEntreprise = $idAuthUser;
        $panier->nomCommercial = $nomCommercial;
        $panier->quantite = $quantite;
        $panier->codeFavoris = $codePanier;

        $panier->save();

        return response()->json([
            'status' => '00',
            'message' => 'favoris mis à jour avec succès',
            'codePanier' => $codePanier,
            'idProduit' => $produit
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour du favoris ' . $e->getMessage()], 500);
    }
}



    public function deleteFavoriApi(Request $request)
    {
        try {
        $idUserEntreprise = $request->idUser;
        $id = $request->idProduitFavoris;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Retirer le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupérer l'utilisateur
        $user = User::find($idUserEntreprise);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

            $favoris = Favori::findOrFail($id);
            $favoris->delete();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'favoris supprimée avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression du panier: ' . $e->getMessage()], 500);
        }
    }
}
