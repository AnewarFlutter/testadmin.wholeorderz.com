<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galerie;
use App\Models\Produits;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GalerieController extends Controller
{

  public function galerieApi(Request $request)
{
    try {
        $idUser = $request->idUser;
        $idCategorieProduit = $request->idCategorieProduit;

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

        // Construire la requête avec une jointure sur la table category_products
        $query = DB::table('galeries')
            ->join('category_products', 'galeries.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'galeries.id',
                'galeries.idUser',
                'galeries.idCategorieProduit',
                'galeries.galerieImage',
                'galeries.created_at',
                'galeries.updated_at',
                'galeries.etatImportationImage',
                'category_products.nomCategorie'
            )
            ->where('galeries.idUser', $idUser)
            ->where('galeries.etatImportationImage', '=', '1')
            ->where('galeries.etatDelete', '=', '0')
            ->orderBy('galeries.id', 'asc');
        // Ajouter une condition sur idCategorieProduit uniquement s'il est fourni
        if (!empty($idCategorieProduit)) {
            $query->where('galeries.idCategorieProduit', '=', $idCategorieProduit);
        }

        // Exécuter la requête
        $galeries = $query->get();

        // Modifier le chemin de l'image si disponible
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


    public function galerieWholeOder(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $idCategorieProduit = $request->idCategorieProduit;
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

            // Construire la requête initiale
            $query = DB::table('galeries')
                ->join('category_products', 'galeries.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'galeries.id',
                'galeries.idUser',
                'galeries.idCategorieProduit',
                'galeries.galerieImage',
                'galeries.created_at',
                'galeries.updated_at',
                'galeries.etatImportationImage',
                'category_products.nomCategorie'
            )
                ->where('galeries.etatImportationImage', '=', '0');

            // Ajouter une condition sur idCategorieProduit uniquement s'il est fourni
            if (!empty($idCategorieProduit)) {
                $query->where('galeries.idCategorieProduit', '=', $idCategorieProduit);
            }

            // Exécuter la requête
            $galeries = $query->get();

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



 public function ajouterGalerieApi(Request $request)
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

        // Créer une nouvelle instance de Galerie avec les données de la requête
        $galerie = new Galerie();
        $galerie->idUser = $idUser;
        $galerie->idCategorieProduit = $request->idCategorieProduit;

        if ($request->hasFile('galerieImage')) {
            $file = $request->file('galerieImage');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . "." . $extension;
            $file->move('galerieImage/', $filename);
            $galerie->galerieImage = $filename;
        }

        $galerie->etatImportationImage = '1';

        // Enregistrer la galerie dans la base de données
        $galerie->save();

        // Créer une réponse personnalisée avec l'ordre des clés souhaité
        $responseData = [
            'id' => $galerie->id,
            'idUser' => $galerie->idUser,
            'idCategorieProduit' => $galerie->idCategorieProduit,
            'galerieImage' => $galerie->galerieImage,
            'etatImportationImage' => $galerie->etatImportationImage,
            'created_at' => $galerie->created_at,
            'updated_at' => $galerie->updated_at,
        ];

        // Réponse de réussite avec l'objet galerie dans l'ordre souhaité
        return response()->json(['status' => '00', 'message' => 'Galerie ajoutée avec succès', 'galerie' => $responseData], 201);

    } catch (\Exception $e) {
        // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
        return response()->json(['status' => '01', 'message' => 'Erreur lors de l\'ajout de la galerie: ' . $e->getMessage()], 500);
    }
}


    public function editGalerieApi(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $idGalerie = $request->idGalerie;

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

            $galerie = Galerie::find($idGalerie);

            if ($galerie) {
                if ($galerie->galerieImage) {
                    $galerie->galerieImage = asset("galerieImage/{$galerie->galerieImage}");
                } else {
                    $galerie->galerieImage = null;
                }
            } else {
                return response()->json(['status' => '01', 'message' => 'Galerie non trouvée'], 404);
            }

            // Renvoyer la galerie trouvée
            return response()->json(['status' => '00', 'galerie' => $galerie], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération de la galerie: ' . $e->getMessage()], 500);
        }
    }


    public function updateGalerieApi(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $idGalerie = $request->idGalerie;
          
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


            $galerie = Galerie::findOrFail($idGalerie);

            // Mettre à jour les propriétés de la galerie
            $galerie->idUser = $request->idUser;
            $galerie->idCategorieProduit = $request->idCategorieProduit;
            if ($request->hasFile('galerieImage')) {
                $file = $request->file('galerieImage');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move('galerieImage/', $filename);
                $galerie->galerieImage = $filename;
            }
            $galerie->etatImportationImage = '1';
            $galerie->update();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'Galerie mise à jour avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la galerie: ' . $e->getMessage(),$idGalerie], 500);
        }
    }


    public function deleteGalerieApi(Request $request)
    {
        try {
            $idUser = $request->idUser;

            $idGaleries = $request->idGalerie;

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

            $galerie = Galerie::findOrFail($idGaleries);

            if (!$galerie) {
                return response()->json(['status' => '01', 'message' => 'Le galerie spécifié n\'existe pas'], 404);
            }

            $galerie->etatDelete = '1';
            $galerie->save();

            // Réponse de réussite
            return response()->json(['status' => '00', 'message' => 'Galerie supprimé avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la suppression du galerie: ' . $e->getMessage()], 500);
        }
    }




   public function galerieApiWeb(Request $request)
{
    try {
        $idUser = $request->idUser;
        $idImage = $request->idImage;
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

        // Construire la requête initiale
        $query = DB::table('galeries')
            ->join('category_products', 'galeries.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'galeries.id',
                'galeries.nomImage',
                'galeries.idUser',
                'galeries.idCategorieProduit',
                'galeries.galerieImage',
                'galeries.created_at',
                'galeries.updated_at',
                'category_products.nomCategorie'
            )
            ->where('galeries.etatDelete', '=', '0');

        // Ajouter une condition sur idImage uniquement s'il est fourni
        if (!empty($idImage)) {
            $query->where('galeries.id', '=', $idImage);
        }

        // Exécuter la requête
        $galeries = $query->get();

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


