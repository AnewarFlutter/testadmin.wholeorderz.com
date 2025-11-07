<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produits;
use App\Models\InformationEntreprise;
use App\Models\User;
use App\Models\Notation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductEntrepriseController extends Controller
{



public function getProduitsEntrepriseApi(Request $request)
{
    try {
        // Validation des entrées
        $request->validate([
            'idUser' => 'required|integer',
            'idZone' => 'nullable|integer',
            'fournisseurUserId' => 'nullable|integer', // Nouveau paramètre pour le filtre
            'nomProduit' => 'nullable|string', // Nouveau paramètre pour le filtre
            'idCategorieProduit' => 'nullable|integer',
            'page' => 'integer|min:1|nullable',
        ]);

        $idUser = $request->idUser;
        $idZone = $request->idZone;
        $fournisseurUserId = $request->fournisseurUserId; // Nouveau paramètre
        $nomProduit = $request->nomProduit; // Nouveau paramètre
        $idCategorieProduit = $request->idCategorieProduit; // Nouveau paramètre
        $bearerToken = $request->header('Authorization');
        $page = $request->page ?? 1;
        $perPage = 9; // Nombre de résultats par page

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

        // Initialisation de la requête de base
        $query = DB::table('information_fournisseurs')
            ->select(
                'information_fournisseurs.id as fournisseurId',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomPays',
                'information_fournisseurs.nomFournisseur',
                'information_fournisseurs.codePays',
                'information_fournisseurs.telephone',
                'information_fournisseurs.adresse',
                'information_fournisseurs.idZone',
                'information_fournisseurs.idUser as fournisseurUserId',
                'information_fournisseurs.idFournissseurCategorie',
                'information_fournisseurs.created_at as fournisseurCreatedAt',
                'information_fournisseurs.updated_at as fournisseurUpdatedAt',
                'produits.id as produitId',
                'produits.nomProduit',
                'produits.idCategorieProduit',
                'produits.descriptionProduit',
                'produits.idGalerieImage',
                'produits.tarifRegulier',
                  DB::raw('CASE WHEN produits.dateFin <= CURDATE() THEN NULL ELSE produits.tarifPromo END AS tarifPromo'),
                'produits.dateDebut',
                'produits.dateFin',
                'produits.codeProduitSysteme',
                'produits.codeUGS',
                'produits.quantiteEnStock',
                'produits.etatSuiviQuantite',
                'produits.etatStock',
                'produits.idUniteMesure',
                'mesures.nomMesure',
                'category_products.nomCategorie',
                'produits.autoriserAvis',
                'produits.etatPublication',
                'produits.etatEnregistrement',
                'produits.etatDelete',
                'galeries.galerieImage',
                'pictures.logo',
                'pictures.pictureProfil',
                'produits.created_at as produitCreatedAt',
                'produits.updated_at as produitUpdatedAt'
            )
            ->leftJoin('produits', 'information_fournisseurs.idUser', '=', 'produits.idUser')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
            ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->where('produits.etatPublication', '=', '1');

        // Ajout de la condition sur idZone si fourni
        if (!is_null($idZone)) {
            $query->where('information_fournisseurs.idZone', '=', $idZone);
        }

        // Ajout de la condition sur fournisseurUserId si fourni
        if (!is_null($fournisseurUserId)) {
            $query->where('information_fournisseurs.idUser', '=', $fournisseurUserId);
        }

        // Ajout de la condition sur nomProduit si fourni
        if (!is_null($nomProduit)) {
            $query->where('produits.nomProduit', 'like', '%' . $nomProduit . '%');
        }

        // Ajout de la condition sur idCategorieProduit si fourni
        if (!is_null($idCategorieProduit)) {
            $query->where('produits.idCategorieProduit', '=', $idCategorieProduit);
        }

        // Pagination
        $produits = $query->paginate($perPage, ['*'], 'page', $page);

        // Ajout du chemin complet pour les images et mise à jour du tarifPromo si nécessaire
        foreach ($produits as $produit) {
            $produit->galerieImage = $produit->galerieImage ? asset("galerieImage/{$produit->galerieImage}") : null;
            $produit->logo = $produit->logo ? asset("logo/{$produit->logo}") : null;
            $produit->pictureProfil = $produit->pictureProfil ? asset("profilePicture/{$produit->pictureProfil}") : null;

        }

        return response()->json(['status' => '00', 'produits' => $produits], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation des entrées échouée: ' . $e->errors()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des données: ' . $e->getMessage()], 500);
    }
}




  

public function detailProduitEntrepriseApi(Request $request)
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

        $produits = DB::table('produits')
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
                'produits.etatSuiviQuantite',
                'produits.etatStock',
                'produits.autoriserAvis',
                'produits.etatPublication',
                'produits.etatEnregistrement',
                'produits.etatDelete',
                'category_products.nomCategorie',
                'mesures.nomMesure',
                'galeries.galerieImage',
                'users.name',
                'users.first_name',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomFournisseur',
                'information_fournisseurs.codePays',
                'information_fournisseurs.idZone',
                'information_fournisseurs.telephone',
                'information_fournisseurs.adresse',
                'pictures.logo',
                'pictures.pictureProfil',
                'produits.created_at',
                'produits.updated_at',
            )
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
            ->leftJoin('users', 'produits.idUser', '=', 'users.id')
            ->leftJoin('information_fournisseurs', 'produits.idUser', '=', 'information_fournisseurs.idUser')
            ->leftJoin('pictures', 'produits.idUser', '=', 'pictures.idUser')
            ->where('produits.etatPublication', '=', '1')
            ->where('produits.id', '=', $idProduits)
            ->where('produits.etatDelete', '=', '0')
            ->get();

        foreach ($produits as $produit) {
          

            // ✅ Formater les chemins d'image
            $produit->galerieImage = $produit->galerieImage ? asset("galerieImage/{$produit->galerieImage}") : null;
            $produit->logo = $produit->logo ? asset("logo/{$produit->logo}") : null;
            $produit->pictureProfil = $produit->pictureProfil ? asset("profilePictures/{$produit->pictureProfil}") : null;
        }

        return response()->json(['status' => '00', 'produit' => $produits], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => '01',
            'message' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()
        ], 500);
    }
}



  public function getUserZone(Request $request)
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


            $zones = DB::table('zones as z')
                ->distinct()
                ->join('information_entreprises as ie', 'ie.codePays', '=', 'z.codePays')
                ->where('ie.idUser', $idUser)
                ->select('z.*')
                ->get();

            return response()->json(['status' => '00', 'zones' => $zones], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des zone de l\'utilisateur: ' . $e->getMessage()], 500);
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

        $kycKyv = InformationEntreprise::where('idUser', $idUser)->first();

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



 
   public function getStatut(Request $request)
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

            $kycKyv = InformationEntreprise::where('idUser', $idUser)->first();


            return response()->json(['status' => '00', 'Inforamations' => $kycKyv], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour des documents: ' . $e->getMessage()], 500);
        }
    }
        
        
        
    public function getNotation(Request $request)
    {
        try {
            // Récupération des données de la requête
            $idUser = $request->idUser;
            $idProduit = $request->idProduit;
            $bearerToken = $request->header('Authorization');

            // Vérification si le token est vide
            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Suppression du préfixe 'Bearer ' du token
            $token = str_replace('Bearer ', '', $bearerToken);
            // Récupération de l'utilisateur par son ID
            $user = User::find($idUser);

            // Vérification si l'utilisateur existe et si le token est valide
            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }


            $Notation = Notation::where('idProduit', $idProduit)->first();

            // Retour des informations de la notation
            return response()->json(['status' => '00', 'notation' => $Notation], 200);
        } catch (\Exception $e) {
            // Gestion des erreurs et retour du message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la notation: ' . $e->getMessage()], 500);
        }
    }

      public function postNotation(Request $request)
{
    try {
        // Récupération des données de la requête
        $idUser = $request->idUser;
        $idProduit = $request->idProduit;
        $bearerToken = $request->header('Authorization');

        // Vérification si le token est vide
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Suppression du préfixe 'Bearer ' du token
        $token = str_replace('Bearer ', '', $bearerToken);
        // Récupération de l'utilisateur par son ID
        $user = User::find($idUser);

        // Vérification si l'utilisateur existe et si le token est valide
        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Vérification de la note (elle ne doit pas dépasser 5)
        if ($request->note > 5) {
            return response()->json(['status' => '01', 'message' => 'La note ne doit pas dépasser 5'], 400);
        }

        // Vérification si une notation existe déjà pour cet utilisateur et ce produit
        $notation = Notation::where('idUser', $idUser)
                            ->where('idProduit', $idProduit)
                            ->first();

        if ($notation) {
            // Mise à jour de la notation existante
            $notation->note = $request->note;
            $notation->commentaire = $request->commentaire;
        } else {
            // Création d'une nouvelle notation
            $notation = new Notation();
            $notation->idUser = $idUser;
            $notation->idProduit = $idProduit;
            $notation->note = $request->note;
            $notation->commentaire = $request->commentaire;
        }

        // Sauvegarde de la notation
        $notation->save();

        // Retour des informations de la notation
        return response()->json(['status' => '00', 'message' => 'Succès'], 200);
    } catch (\Exception $e) {
        // Gestion des erreurs et retour du message d'erreur
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la notation: ' . $e->getMessage()], 500);
    }
}


}


