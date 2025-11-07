<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InfoFounrnisseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }


public function getInfoFournisseur(Request $request)
{
    try {
        // Validation des entrées
        $request->validate([
            'idUser' => 'required|integer',
            'idFournisseur' => 'required|integer',
        ]);

        $idUser = $request->idUser;
        $idFournisseur = $request->idFournisseur;

        // Récupération du token depuis le header Authorization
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

        // Récupération des informations du fournisseur
        $fournisseur = DB::table('users')
            ->leftJoin('pictures', 'users.id', '=', 'pictures.idUser')
            ->leftJoin('couvertures', 'users.id', '=', 'couvertures.idUser')
            ->join('information_fournisseurs', 'users.id', '=', 'information_fournisseurs.idUser')
            ->join('fournisseur_cats', 'information_fournisseurs.idFournissseurCategorie', '=', 'fournisseur_cats.id')
            ->join('zones', 'information_fournisseurs.idZone', '=', 'zones.id')
            ->select(
                'users.id',
                'users.name',
                'users.first_name',
                'users.email',
                'users.matricule',
                'pictures.logo',
                'pictures.pictureProfil',
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.nomPays',
                'information_fournisseurs.nomFournisseur',
                'information_fournisseurs.codePays',
                'information_fournisseurs.telephone',
                'information_fournisseurs.adresse',
                'fournisseur_cats.fournisseur_categorie',
                'couvertures.imageCouverture',
                'zones.nomZone'
            )
            ->where('users.role', '=', '1')
            ->where('users.id', '=', $idFournisseur)
            ->first();

        // Vérifier si le fournisseur existe
        if (!$fournisseur) {
            return response()->json(['status' => '01', 'message' => 'Fournisseur non trouvé'], 404);
        }

        // Ajout des URLs complètes pour les images
        $fournisseur->logo = $fournisseur->logo ? asset("logo/{$fournisseur->logo}") : null;
        $fournisseur->pictureProfil = $fournisseur->pictureProfil ? asset("profilePicture/{$fournisseur->pictureProfil}") : null;
        $fournisseur->imageCouverture = $fournisseur->imageCouverture ? asset("imageCouverture/{$fournisseur->imageCouverture}") : null;
        // Récupération des produits associés au fournisseur
        $produits = DB::table('produits')
            ->leftJoin('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->leftJoin('mesures', 'produits.idUniteMesure', '=', 'mesures.id')
            ->leftJoin('galeries', 'produits.idGalerieImage', '=', 'galeries.id')
            ->where('produits.idUser', '=', $idFournisseur)
            ->select(
                'produits.id',
                'produits.nomProduit',
                'category_products.nomCategorie as nomCategorieProduit',
                'produits.descriptionProduit',
                'produits.tarifRegulier',
                'produits.tarifPromo',
                'produits.codeUGS',
                'produits.quantiteEnStock',
                'produits.etatStock',
                'mesures.nomMesure as uniteMesure',
                'galeries.galerieImage as galerieImage'
            )
            ->get();

        // Ajout des URLs complètes pour les images de galerie
        foreach ($produits as $produit) {
            $produit->galerieImage = $produit->galerieImage ? asset("galerieImage/{$produit->galerieImage}") : null;
        }

        // Ajout des produits à la réponse
        $fournisseur->produits = $produits;

        return response()->json(['status' => '00', 'Information fournisseur' => $fournisseur], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation des entrées échouée: ' . $e->errors()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des données: ' . $e->getMessage()], 500);
    }
}



//=============================================WEB====================================================

public function getInfoFournisseurProfile(Request $request)
{
    try {
        // Validation des entrées
        $request->validate([
            'idUser' => 'required|integer',
        ]);

        $idUser = $request->idUser;

        // Récupération du token depuis le header Authorization
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token manquant'], 401);
        }

        // Enlever le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupération de l'utilisateur
        $user = User::find($idUser);

        if (!$user || $user->tokenUser !== $token) {
            return response()->json(['status' => '01', 'message' => 'Token invalide ou utilisateur introuvable'], 401);
        }

        // Récupération des informations de l'entreprise
        $fournisseur = DB::table('information_fournisseurs')
            ->select(
                'information_fournisseurs.nomCommercial',
                'information_fournisseurs.telephone',
                'information_fournisseurs.adresse'
            )
            ->where('information_fournisseurs.idUser', '=', $idUser)
            ->first();

        // Vérifier si l'entreprise existe
        if (!$fournisseur) {
            return response()->json(['status' => '01', 'message' => 'Fournisseur non trouvée'], 404);
        }

        // Réponse en cas de succès
        return response()->json(['status' => '00', 'information_fournisseur' => $fournisseur], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation échouée', 'erreurs' => $e->errors()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur interne : ' . $e->getMessage()], 500);
    }
}


//=====================================================================================================

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
