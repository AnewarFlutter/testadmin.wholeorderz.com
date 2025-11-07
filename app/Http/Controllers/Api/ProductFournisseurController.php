<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InformationFournisseur;
use App\Models\Picture;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon; 
class ProductFournisseurController extends Controller
{

    //Liste des PRODUITS de l'utilisateurs connecter FONCTION

    public function getProduitsPublierApi(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $idCategorieProduit = $request->idCategorieProduit;
            $dateDebut = $request->dateDebut;
            $dateFin = $request->dateFin;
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

            $produitsQuery = DB::table('produits')
                ->select(
                    'produits.id',
                    'produits.idUser',
                    'produits.nomProduit',
                    'produits.descriptionProduit',
                    'produits.tarifRegulier',
                      DB::raw('CASE WHEN produits.dateFin <= CURDATE() THEN NULL ELSE produits.tarifPromo END AS tarifPromo'),
                    'produits.dateDebut',
                    'produits.dateFin',
                    'produits.codeProduitSysteme',
                    'produits.codeUGS',
                    'produits.idMarque',
                   
                    'produits.poids',
                    'produits.quantiteEnStock',
                    'produits.etatSuiviQuantite',
                    'produits.etatStock',
                    'produits.autoriserAvis',
                    'produits.etatPublication',
                    'produits.etatEnregistrement',
                    'produits.etatCommande',
                    'produits.seuilStockFaible',
                    'produits.etatDelete',
                    'produits.created_at',
                    'produits.updated_at',
                    'category_products.nomCategorie',
                    'mesures.nomMesure',
                    'marques.nomMarque',
                    'galeries.galerieImage'
                )
                ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
                ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
                ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
                 ->leftJoin('marques', 'produits.idMarque', '=', 'marques.id')
                ->where('produits.idUser', $idUser)
                ->where('produits.etatPublication', '=', '1')
                ->where('produits.etatDelete', '=', '0');

            if ($idCategorieProduit) {
                $produitsQuery->where('produits.idCategorieProduit', $idCategorieProduit);
            }

            if ($dateDebut && $dateFin) {
                $produitsQuery->whereBetween('produits.created_at', [$dateDebut, $dateFin . ' 23:59:59']);
            }

            $produits = $produitsQuery->get();

            // Ajout du chemin complet de l'image de la galerie pour chaque produit
            foreach ($produits as $produit) {
                if ($produit->galerieImage) {
                    $produit->galerieImage = asset("galerieImage/{$produit->galerieImage}");
                } else {
                    $produit->galerieImage = null;
                }
            }

            return response()->json(['status' => '00', 'produit' => $produits], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()], 500);
        }
    }


    public function getProduitsEnregistrerApi(Request $request)
    {
        try {
            $idCategorieProduit = $request->idCategorieProduit;
            $dateDebut = $request->dateDebut;
            $dateFin = $request->dateFin;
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

            // Construire la requête de base
            $produitsQuery = DB::table('produits')
                ->select(
                    'produits.id',
                    'produits.idUser',
                    'produits.nomProduit',
                    'produits.descriptionProduit',
                    'produits.tarifRegulier',
                      DB::raw('CASE WHEN produits.dateFin <= CURDATE() THEN NULL ELSE produits.tarifPromo END AS tarifPromo'),
                    'produits.dateDebut',
                    'produits.dateFin',
                    'produits.codeProduitSysteme',
                    'produits.codeUGS',
                    'produits.quantiteEnStock',
                     'produits.idMarque',
                     
                    'produits.poids',
                    'produits.etatSuiviQuantite',
                    'produits.etatStock',
                    'produits.autoriserAvis',
                    'produits.etatPublication',
                    'produits.etatEnregistrement',
                    'produits.seuilStockFaible',
                    'produits.etatCommande',
                    'produits.etatDelete',
                    'produits.created_at',
                    'produits.updated_at',
                    'category_products.nomCategorie',
                    'mesures.nomMesure',
                     'marques.nomMarque',
                    'galeries.galerieImage'
                )
                ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
                ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
                ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
                 ->leftJoin('marques', 'produits.idMarque', '=', 'marques.id')
                 
                ->where('produits.idUser', $idUser)
                ->where('produits.etatEnregistrement', '=', '1')
                ->where('produits.etatDelete', '=', '0');

            // Appliquer les filtres si présents
            if ($idCategorieProduit) {
                $produitsQuery->where('produits.idCategorieProduit', $idCategorieProduit);
            }

            if ($dateDebut && $dateFin) {
                $produitsQuery->whereBetween('produits.created_at', [$dateDebut, $dateFin . ' 23:59:59']);
            }

            $produits = $produitsQuery->get();

            // Ajout du chemin complet de l'image de la galerie pour chaque produit
            foreach ($produits as $produit) {
                if ($produit->galerieImage) {
                    $produit->galerieImage = asset("galerieImage/{$produit->galerieImage}");
                } else {
                    $produit->galerieImage = null;
                }
            }

            return response()->json(['status' => '00', 'produit' => $produits], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()], 500);
        }
    }





    //AJOUT PRODUITS FONCTION

public function ajouterProduitApi(Request $request)
{
    try {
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

        // Vérification de la quantité et du seuil de stock
        if (!empty($request->quantiteEnStock) && empty($request->seuilStockFaible)) {
            return response()->json(['status' => '01', 'message' => 'Veuillez définir un seuil de stock faible si vous ajoutez la quantité.'], 400);
        }

        $produit = new Produits();
        $produit->idUser = $idUser;
        $produit->nomProduit = $request->nomProduit;
        $produit->idCategorieProduit = $request->idCategorieProduit;
        $produit->descriptionProduit = $request->descriptionProduit;
        $produit->idGalerieImage = $request->idGalerieImage;
        $produit->tarifRegulier = $request->tarifRegulier;
        $produit->idMarque = $request->idMarque;
        $produit->poids = $request->poids;
        $produit->tarifPromo = $request->tarifPromo;
        $produit->dateDebut = $request->dateDebut;
        $produit->dateFin = $request->dateFin;
        $produit->codeProduitSysteme = Str::random(8);
        $produit->codeUGS = $request->codeUGS;
        $produit->quantiteEnStock = $request->quantiteEnStock;
        $produit->etatSuiviQuantite = $request->etatSuiviQuantite;
        $produit->etatStock = $request->etatStock;
        $produit->idUniteMesure = $request->idUniteMesure;
        $produit->autoriserAvis = $request->autoriserAvis;
        $produit->etatPublication = $request->etatPublication;
        $produit->seuilStockFaible = $request->seuilStockFaible; 
        $produit->etatCommande = $request->etatCommande;
        $produit->etatEnregistrement = $request->etatEnregistrement;
        $produit->save();

        // Réponse de réussite
        return response()->json(['status' => '00', 'message' => 'Données enregistrées avec succès'], 201);
    } catch (\Exception $e) {
        // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
        return response()->json(['status' => '01', 'message' => 'Erreur lors de l\'enregistrement des données: ' . $e->getMessage()], 500);
    }
}



    //EDIT PRODUITS FONCTION

    public function editProduitApi(Request $request)
    {

        try {
            $idUser = $request->idUser;
            $idProduits = $request->idProduit;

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

            $produit = Produits::findOrFail($idProduits);
            // Renvoyer le produit trouvé
            return response()->json(['status' => '00', 'produit' => $produit], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération du produit: ' . $e->getMessage()], 500);
        }
    }

    //UPDATE PRODUITS FONCTION



    public function updateProduitApi(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $idProduits = $request->idProduit;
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


            $produit = Produits::findOrFail($idProduits);

            $champsModifiables = [
                'nomProduit', 'idCategorieProduit', 'descriptionProduit',
                'idGalerieImage', 'tarifRegulier', 'tarifPromo', 'idMarque',
                'poids','dateDebut', 'dateFin', 'codeUGS', 'quantiteEnStock',
                'etatSuiviQuantite', 'etatStock', 'idUniteMesure','seuilStockFaible',
                'autoriserAvis', 'etatPublication', 'etatEnregistrement','etatCommande',
            ];

            foreach ($champsModifiables as $champ) {
                if ($request->has($champ)) {
                    $produit->$champ = $request->$champ;
                }
            }

            $produit->codeProduitSysteme = Str::random(8);

            $produit->update();

            return response()->json(['status' => '00', 'message' => 'Produit mis à jour avec succès'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour du produit: ' . $e->getMessage()], 500);
        }
    }

    //DELETE PRODUITS FONCTION

   public function deleteProduitApi(Request $request)
{
    try {
        $idUser = $request->idUser;
        $idProduits = $request->idProduit;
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

        // Vérifier si l'ID produit est un tableau
        if (is_array($idProduits)) {
            // Traitement pour suppression multiple
            foreach ($idProduits as $idProduit) {
                $produit = Produits::find($idProduit);
                if (!$produit) {
                    return response()->json(['status' => '01', 'message' => 'Un des produits spécifiés n\'existe pas'], 404);
                }

                $produit->etatDelete = '1';
                $produit->save();
            }
        } else {
            // Traitement pour suppression simple
            $produit = Produits::find($idProduits);
            if (!$produit) {
                return response()->json(['status' => '01', 'message' => 'Le produit spécifié n\'existe pas'], 404);
            }

            $produit->etatDelete = '1';
            $produit->save();
        }

        // Réponse de réussite
        return response()->json(['status' => '00', 'message' => 'Produit(s) supprimé(s) avec succès'], 200);
    } catch (\Exception $e) {
        // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression du produit: ' . $e->getMessage()], 500);
    }
}


public function kyckyv(Request $request)
{
    try {
        $idUser = $request->idUser;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        $kycKyv = InformationFournisseur::where('idUser', $idUser)->first();

        if ($request->hasFile('carteNationnale')) {
            // Supprimer l'ancienne image si elle existe
            if ($kycKyv->carteNationnale && file_exists(public_path('document/' . $kycKyv->carteNationnale))) {
                unlink(public_path('document/' . $kycKyv->carteNationnale));
            }

            // Téléchargement de la nouvelle image
            $file = $request->file('carteNationnale');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . "." . $extension;
            $file->move('document/', $filename);
            $kycKyv->carteNationnale = $filename;
        }

        if ($request->hasFile('papierEntreprise')) {
            // Supprimer l'ancienne image si elle existe
            if ($kycKyv->papierEntreprise && file_exists(public_path('document/' . $kycKyv->papierEntreprise))) {
                unlink(public_path('document/' . $kycKyv->papierEntreprise));
            }

            // Téléchargement de la nouvelle image
            $file = $request->file('papierEntreprise');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . "." . $extension;
            $file->move('document/', $filename);
            $kycKyv->papierEntreprise = $filename;
        }

        $kycKyv->statusDemande = $request->statusDemande;
        $kycKyv->save();

        return response()->json(['status' => '00', 'message' => 'Document mis à jour avec succès'], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour des documents: ' . $e->getMessage()], 500);
    }
}


public function getStatut(Request $request){
    try{
    $idUser = $request->idUser;
    $bearerToken = $request->header('Authorization');

    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    $kycKyv = InformationFournisseur::where('idUser', $idUser)->first();


    return response()->json(['status' => '00', 'Inforamations' => $kycKyv], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour des documents: ' . $e->getMessage()], 500);
    }
}


//=============================================WEB API==========================================================

public function getProduitWebPublierParginate(Request $request)
{
    try {
        $idUser = $request->idUser;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        $perPage = $request->get('perPage', 20);  // Nombre d'éléments par page, 10 par défaut
        $produits = DB::table('produits')
            ->distinct()
            ->select(
                'produits.id',
                'produits.idUser',
                'produits.nomProduit',
                'produits.descriptionProduit',
                'produits.tarifRegulier',
                'produits.tarifPromo',
                'produits.dateDebut',
                'produits.dateFin',
                'produits.idMarque',
                'produits.poids',
                'produits.codeProduitSysteme',
                'produits.codeUGS',
                'produits.quantiteEnStock',
                'produits.etatSuiviQuantite',
                'produits.etatStock',
                'produits.autoriserAvis',
                'produits.etatPublication',
                'produits.etatCommande',
                'produits.etatEnregistrement',
                'produits.etatDelete',
                'produits.created_at',
                'produits.updated_at',
                'produits.seuilStockFaible',
                'category_products.nomCategorie',
                'mesures.nomMesure',
                 'marques.nomMarque',
                'galeries.galerieImage',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomFournisseur',
                'pictures.logo',
            )
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
            ->leftJoin('marques', 'produits.idMarque', '=', 'marques.id')
            ->leftJoin('information_fournisseurs', 'produits.idUser', '=', 'information_fournisseurs.idUser')
            ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
            ->where('produits.idUser', $idUser)
            ->where('produits.etatPublication', '=', '1')
            ->where('produits.etatDelete', '=', '0')
            ->paginate($perPage);  // Utiliser paginate pour la pagination

        foreach ($produits as $produit) {
            $produit->galerieImage = $produit->galerieImage ? asset("galerieImage/{$produit->galerieImage}") : null;
            $produit->logo = $produit->logo ? asset("logo/{$produit->logo}") : null;
        }

        return response()->json(['status' => '00', 'produits' => $produits], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits: ' . $e->getMessage()], 500);
    }
}
    
public function getProduitWebPublier(Request $request)
{
    try {
        $idUser = $request->idUser;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Modification de la requête SQL pour gérer tarifPromo
        $produits = DB::table('produits')
            ->distinct()
            ->select(
                'produits.id',
                'produits.idUser',
                'produits.nomProduit',
                'produits.descriptionProduit',
                'produits.tarifRegulier',
                DB::raw('CASE WHEN produits.dateFin <= CURDATE() THEN NULL ELSE produits.tarifPromo END AS tarifPromo'),
                'produits.dateDebut',
                'produits.dateFin',
                'produits.idMarque',

                'produits.poids',
                'produits.codeProduitSysteme',
                'produits.codeUGS',
                'produits.quantiteEnStock',
                'produits.etatSuiviQuantite',
                'produits.etatStock',
                'produits.autoriserAvis',
                'produits.etatPublication',
                'produits.etatCommande',
                'produits.etatEnregistrement',
                'produits.etatDelete',
                'produits.created_at',
                'produits.updated_at',
                'produits.seuilStockFaible',
                'category_products.nomCategorie',
                'mesures.nomMesure',
                 'marques.nomMarque',
                'galeries.galerieImage',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomFournisseur',
                'pictures.logo',
            )
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
             ->leftJoin('marques', 'produits.idMarque', '=', 'marques.id')
            ->leftJoin('information_fournisseurs', 'produits.idUser', '=', 'information_fournisseurs.idUser')
            ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
            ->where('produits.idUser', $idUser) // Filtrer par utilisateur
            ->where('produits.etatPublication', '=', '1') // Filtrer par produits enregistrés
            ->where('produits.etatDelete', '=', '0') // Filtrer par produits non supprimés
            ->get(); 

        // Mise à jour des chemins d'image
        foreach ($produits as $produit) {
            if ($produit->galerieImage) {
                $produit->galerieImage = asset("galerieImage/{$produit->galerieImage}");
            } else {
                $produit->galerieImage = null;
            }

            if ($produit->logo) {
                $produit->logo = asset("logo/{$produit->logo}");
            } else {
                $produit->logo = null;
            }
        }

        return response()->json(['status' => '00', 'produits' => $produits], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits: ' . $e->getMessage()], 500);
    }
}






public function getProduitWebEnregistrer(Request $request)
{
    try {
        $idUser = $request->idUser;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        $produits = DB::table('produits')
        ->distinct()
            ->select(
                'produits.id',
                'produits.idUser',
                'produits.nomProduit',
                'produits.descriptionProduit',
                'produits.tarifRegulier',
                  DB::raw('CASE WHEN produits.dateFin <= CURDATE() THEN NULL ELSE produits.tarifPromo END AS tarifPromo'),
                'produits.dateDebut',
                'produits.dateFin',
                'produits.idMarque',
             
                'produits.poids',
                'produits.codeProduitSysteme',
                'produits.codeUGS',
                'produits.quantiteEnStock',
                'produits.etatSuiviQuantite',
                'produits.etatStock',
                'produits.autoriserAvis',
                'produits.etatPublication',
                'produits.etatCommande',
                'produits.etatEnregistrement',
                'produits.etatDelete',
                'produits.created_at',
                'produits.updated_at',
                'produits.seuilStockFaible',
                'category_products.nomCategorie',
                'mesures.nomMesure',
                 'marques.nomMarque',
                'galeries.galerieImage',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomFournisseur',
                'pictures.logo',
            )
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
             ->leftJoin('marques', 'produits.idMarque', '=', 'marques.id')
            ->leftJoin('information_fournisseurs', 'produits.idUser', '=', 'information_fournisseurs.idUser')
            ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
            ->where('produits.idUser', $idUser) // Filtrer par utilisateur
            ->where('produits.etatEnregistrement', '=', '1') // Filtrer par produits enregistrés
            ->where('produits.etatDelete', '=', '0') // Filtrer par produits non supprimés
            ->get(); 

        foreach ($produits as $produit) {
            if ($produit->galerieImage) {
                $produit->galerieImage = asset("galerieImage/{$produit->galerieImage}");
            } else {
                $produit->galerieImage = null;
            }

            if ($produit->logo) {
                $produit->logo = asset("logo/{$produit->logo}");
            } else {
                $produit->logo = null;
            }
        }

        return response()->json(['status' => '00', 'produits' => $produits], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits: ' . $e->getMessage()], 500);
    }
}

 
 
             
public function getAllWebProduit(Request $request) {
            
                $idUser = $request->idUser;
                $idProduit = $request->idProduit;
                $bearerToken = $request->header('Authorization');
            
                if (empty($bearerToken)) {
                    return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
                }
            
                $token = str_replace('Bearer ', '', $bearerToken);
                $user = User::find($idUser);
            
                if (!$user || $user->tokenUser != $token) {
                    return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
                }
            
                $image = DB::table('produits')
                    ->select(
                        'produits.id',
                        'galeries.galerieImage',
                        
                    )
                    ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
                    ->where('produits.id', $idProduit)
                    ->first();
            
                if (!$image) {
                    return response()->json(['status' => '01', 'message' => 'Produit non trouvé'], 404);
                }
            
                // Modifier l'URL de l'image après avoir vérifié que $image existe
                $image->galerieImage = asset("galerieImage/{$image->galerieImage}");
            
                return response()->json([
                    'status' => '00',
                    'message' => 'Succès',
                    'data' => $image
                ], 200);
            }

     
     
     
}














