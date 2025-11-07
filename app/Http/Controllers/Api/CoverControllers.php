<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Couverture;
use App\Models\Picture;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoverControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $bearerToken = $request->header('Authorization');
            $idUser = $request->idUser;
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

            $imageCouverture = Couverture::where('idUser', $idUser)->first();

            if ($imageCouverture) {
                if ($imageCouverture->imageCouverture) {
                    $imageCouverture->imageCouverture = asset("imageCouverture/{$imageCouverture->imageCouverture}");
                } else {
                    $imageCouverture->imageCouverture = null;
                }
            } else {
                return response()->json(['status' => '01', 'message' => 'picture non trouvée'], 404);
            }

            // Renvoyer la galerie trouvée
            return response()->json(['status' => '00', 'imageCouverture' => $imageCouverture], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération de la picture: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function updateCoveDonnee(Request $request)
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

            // Valider la longueur de la chaîne bio
            $validator = Validator::make($request->all(), [
                'bio' => 'nullable|string', // Ajustez la taille maximale selon vos besoins
                'jourDebutOuvrable' => 'nullable|string|max:191',
                'jourFinOuvrable' => 'nullable|string|max:191',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => '01', 'message' => $validator->errors()->first()], 400);
            }

            // Récupération ou création de l'enregistrement dans la table Couverture
            $donnee = Couverture::firstOrNew(['idUser' => $idUser]);

            if ($request->filled('bio')) {
                $donnee->bio = $request->bio;

            }
            if ($request->filled('jourDebutOuvrable')) {
                $donnee->jourDebutOuvrable = $request->jourDebutOuvrable;

            }
            if ($request->filled('jourFinOuvrable')) {
                $donnee->jourFinOuvrable = $request->jourFinOuvrable;

            }

            $donnee->save();

            // Renvoyer la réponse de succès
            return response()->json(['status' => '00', 'message' => 'Données mises à jour avec succès'], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour des données: ' . $e->getMessage()], 500);
        }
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


     public function update(Request $request)
     {
         try {
             $idUser = $request->idUser;
             $idImageCouverture = $request->idImageCouverture;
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

             // Vérifiez si l'idPicture existe
             $imageCouverture = Couverture::find($idImageCouverture);

             if (!$imageCouverture) {
                 // Si l'idPicture n'existe pas, créez un nouvel enregistrement
                 $imageCouverture = new Couverture();
                 $imageCouverture->idUser = $idUser;
             } else {
                 // Sinon, mettez à jour l'utilisateur existant
                 $imageCouverture->idUser = $request->idUser;
             }

             if ($request->hasFile('imageCouverture')) {
                 // Supprimer l'image existante du dossier s'il y en a une
                 if ($imageCouverture->imageCouverture && file_exists(public_path('imageCouverture/' . $imageCouverture->imageCouverture))) {
                     unlink(public_path('imageCouverture/' . $imageCouverture->imageCouverture));
                 }

                 // Télécharger la nouvelle image
                 $file = $request->file('imageCouverture');
                 $extension = $file->getClientOriginalExtension();
                 $filename = time() . "." . $extension;
                 $file->move('imageCouverture/', $filename);
                 $imageCouverture->imageCouverture = $filename;
             }

             // Sauvegarde ou mise à jour des informations de la photo de profil
             $imageCouverture->save();

             // Réponse de réussite
             return response()->json(['status' => '00', 'message' => 'Photo de profil mise à jour avec succès'], 200);
         } catch (\Exception $e) {
             // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
             return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la photo de profil: ' . $e->getMessage()], 500);
         }
     }

//====================================WEB=================================================

     public function tableCouverture(Request $request)
{
    try {
        // Récupération des données de la requête
        $idUser = $request->idUser;
        
        $idImageCouverture = $request->idImageCouverture;
        $bio = $request->bio;
        $bearerToken = $request->header('Authorization');

        // Vérification de la présence du token
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Suppression du préfixe 'Bearer ' pour obtenir uniquement le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupération de l'utilisateur à partir de l'idUser
        $user = User::find($idUser);
        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Vérification si l'image de couverture existe
        $imageCouverture = Couverture::find($idImageCouverture);
        if (!$imageCouverture) {
            // Si non, création d'un nouvel enregistrement
            $imageCouverture = new Couverture();
            $imageCouverture->idUser = $idUser;
            $imageCouverture->bio = $bio;
        } else {
            // Sinon, mise à jour des données existantes
            $imageCouverture->idUser = $idUser;
            $imageCouverture->bio = $bio;
        }

        // Gestion de l'upload de l'image si présente
        if ($request->hasFile('imageCouverture')) {
            // Suppression de l'ancienne image si elle existe
            if (!empty($imageCouverture->imageCouverture) && file_exists(public_path('imageCouverture/' . $imageCouverture->imageCouverture))) {
                unlink(public_path('imageCouverture/' . $imageCouverture->imageCouverture));
            }

            // Upload de la nouvelle image
            $file = $request->file('imageCouverture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('imageCouverture'), $filename);
            $imageCouverture->imageCouverture = $filename;
        }

        // Sauvegarde des données dans la base
        $imageCouverture->save();

        // Retour de la réponse de succès
        return response()->json(['status' => '00', 'message' => 'Photo de couverture mise à jour avec succès'], 200);
    } catch (\Exception $e) {
        // Gestion des exceptions avec retour d'un message d'erreur
        return response()->json([
            'status' => '01',
            'message' => 'Erreur lors de la mise à jour de la photo de couverture: ' . $e->getMessage()
        ], 500);
    }
}



public function jourOuvrableDonnee(Request $request)
{
    try {
        $idUser = $request->idUser;
        $bearerToken = $request->header('Authorization');

        // Vérification du token Bearer
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Suppression du préfixe 'Bearer ' pour extraire le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Vérification de l'utilisateur et du token
        $user = User::find($idUser);
        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Validation des données entrantes
        $validator = Validator::make($request->all(), [
            'jourDebutOuvrable' => 'nullable|string|max:191',
            'jourFinOuvrable' => 'nullable|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '01', 'message' => $validator->errors()->first()], 400);
        }

        // Vérification de l'existence de l'enregistrement
        $donnee = Couverture::where('idUser', $idUser)->first();

        if ($donnee) {
            // Mettre à jour les données existantes
            if ($request->filled('jourDebutOuvrable')) {
                $donnee->jourDebutOuvrable = $request->jourDebutOuvrable;
            }
            if ($request->filled('jourFinOuvrable')) {
                $donnee->jourFinOuvrable = $request->jourFinOuvrable;
            }
        } else {
            // Créer un nouvel enregistrement si aucun n'existe
            $donnee = new Couverture();
            $donnee->idUser = $idUser;
            $donnee->jourDebutOuvrable = $request->jourDebutOuvrable ?? null;
            $donnee->jourFinOuvrable = $request->jourFinOuvrable ?? null;
        }

        // Sauvegarder les données
        $donnee->save();

        // Réponse de succès
        return response()->json(['status' => '00', 'message' => 'Données mises à jour avec succès'], 200);
    } catch (\Exception $e) {
        // Gestion des erreurs
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour des données: ' . $e->getMessage()], 500);
    }
}

     
//============================================================================================

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
