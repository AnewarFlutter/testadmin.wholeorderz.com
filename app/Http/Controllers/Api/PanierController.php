<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Panier;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PanierController extends Controller
{

public function getProduitPanier(Request $request)
    {
        try {
            
            $idUserEntreprise = $request->idUser;
            $bearerToken = $request->header('Authorization');
            $idPanier = $request->idProduitPanier;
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
            
             // Mettre à jour la quantité du produit dans le panier
             DB::table('paniers')
            ->where('idUserEntreprise', $idUserEntreprise)
            ->where('id', $idPanier)
            ->update(['quantite' => $nouvelleQuantite]);
            
            // Récupérer les détails des paniers et des produits non finalisés
            $paniers = DB::table('paniers')
                ->join('produits', 'paniers.idProduit', '=', 'produits.id')
                ->join('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
                ->join('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
                ->join('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
                ->select(
                    'paniers.id',
                    'paniers.idProduit',
                    'paniers.idUserEntreprise',
                    'paniers.nomCommercial',
                    'paniers.quantite',
                    'paniers.codePanier',
                    'produits.id as produit_id',
                    'produits.idUser',
                    'produits.nomProduit',
                    'produits.idCategorieProduit',
                    'category_products.nomCategorie',
                    'produits.descriptionProduit',
                    'produits.idGalerieImage',
                    'produits.tarifRegulier',
                    'produits.tarifPromo',
                    'produits.dateDebut',
                    'produits.dateFin',
                    'produits.codeProduitSysteme',
                    'produits.codeUGS',
                    'produits.quantiteEnStock',
                    'produits.etatStock',
                    'produits.idUniteMesure',
                    'mesures.nomMesure',
                    'galeries.id as galerie_id',
                    'galeries.galerieImage',
                    'galeries.nomImage'
                )
                ->where('paniers.idUserEntreprise', $idUserEntreprise)
                ->where('paniers.status', 'non finalisé')
                ->get();

            // Ajout du chemin complet pour les images
            foreach ($paniers as $panier) {
                if ($panier->galerieImage) {
                    $panier->galerieImage = asset("galerieImage/{$panier->galerieImage}");
                } else {
                    $panier->galerieImage = null;
                }
            }

            // Regrouper les produits par codePanier
            $groupedPaniers = $paniers->groupBy('codePanier');

            // Compter le nombre total de produits dans les paniers
            $totalProduits = $paniers->count();

            // Calculer la somme des tarifRegulier et tarifPromo des produits dans les paniers en multipliant par la quantité
            $totalTarifRegulier = $paniers->reduce(function ($carry, $item) {
                return $carry + ($item->tarifRegulier * $item->quantite);
            }, 0);

            $totalTarifPromo = $paniers->reduce(function ($carry, $item) {
                return $carry + ($item->tarifPromo * $item->quantite);
            }, 0);

            return response()->json([
                'status' => '00',
                'message' => 'Paniers récupérés avec succès',
                'paniers' => $groupedPaniers,
                'totalProduits' => $totalProduits,
                'totalTarifRegulier' => $totalTarifRegulier,
                'totalTarifPromo' => $totalTarifPromo,
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json([
                'status' => '01',
                'message' => 'Erreur lors de la récupération des paniers: ' . $e->getMessage()
            ], 500);
        }
    }




  public function panierStore(Request $request)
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
            
            $EtatStockProduit = Produits::where('id', $produit)->first();
       
        if ($EtatStockProduit && $EtatStockProduit->etatStock == 1) {
            // Retourner un message d'alerte si le produit est en rupture de stock
            return response()->json(['status' => '01', 'message' => 'Ce produit est en rupture de stock'], 400);
        }

            $existingPanier = Panier::where('idUserEntreprise', $idAuthUser)
                                    ->where('status', 'non finalisé')
                                    ->first();

            $codePanier = $existingPanier ? $existingPanier->codePanier : uniqid('panier_', true);
            
         

  
            // Vérifier si le produit existe déjà dans le panier
            $existingProduit = Panier::where('idUserEntreprise', $idAuthUser)
                                     ->where('codePanier', $codePanier)
                                     ->where('idProduit', $produit)
                                     ->first();

            if ($existingProduit) {
                return response()->json(['status' => '01', 'message' => 'Le produit est déjà dans le panier'], 400);
            }
            
            
      

            $panier = new Panier;
            $panier->idProduit = $produit;
            $panier->idUserEntreprise = $idAuthUser;
            $panier->nomCommercial = $nomCommercial;
            $panier->quantite = $quantite;
            $panier->codePanier = $codePanier;

            $panier->save();

            return response()->json(['status' => '00', 'message' => 'Panier mis à jour avec succès', 'codePanier' => $codePanier], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour du panier: ' . $e->getMessage()], 500);
        }
    }


//Pour le web
   public function edit(Request $request)
    {
        try {
        $idUserEntreprise = $request->idUser;
        $id = $request->idProduitPanier;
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

            $panier = Panier::findOrFail($id);
             return response()->json([
            'status' => 200,
            'Panier' => $panier,
        ]);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la recuperation du produit du panier: ' . $e->getMessage()], 500);
        }
    }
    
       public function update(Request $request)
    {
        try {
        $idUserEntreprise = $request->idUser;
        $id = $request->idProduitPanier;
        $quantite = $request->quantite;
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

            $panier = Panier::findOrFail($id);
            $panier->quantite = $quantite;
            $panier->save();
        return response()->json(['status' => '00', 'message' => 'panier modifier avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la recuperation du produit du panier: ' . $e->getMessage()], 500);
        }
    }
    
    
  //pour le web  

    public function deletePanierApi(Request $request)
    {
        try {
        $idUserEntreprise = $request->idUser;
        $id = $request->idProduitPanier;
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

            $panier = Panier::findOrFail($id);
            $panier->delete();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'panier supprimée avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression du panier: ' . $e->getMessage()], 500);
        }
    }
}
