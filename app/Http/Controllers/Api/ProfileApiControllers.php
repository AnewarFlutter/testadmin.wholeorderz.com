<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Picture;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileApiControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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

            $picture = Picture::where('idUser', $idUser)->first();
            if ($picture) {
                if ($picture->pictureProfil) {
                    $picture->pictureProfil = asset("profilPicture/{$picture->pictureProfil}");
                      $picture->logo = $picture->logo ? asset("logo/{$picture->logo}") : null;
                } else {
                    $picture->pictureProfil = null;
                }
            } else {
                return response()->json(['status' => '01', 'message' => 'picture non trouvée'], 404);
            }

            // Renvoyer la galerie trouvée
            return response()->json(['status' => '00', 'picture' => $picture], 200);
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

     public function update(Request $request)
     {
         try {

             $idUser = $request->idUser;
             $idPicture = $request->idPicture;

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
             $pictureProfil = Picture::find($idPicture);

             if (!$pictureProfil) {
                 // Si l'idPicture n'existe pas, créez un nouvel enregistrement
                 $pictureProfil = new Picture();
                 $pictureProfil->idUser = $idUser;
             } else {
                 // Sinon, mettez à jour l'utilisateur existant
                 $pictureProfil->idUser = $request->idUser;
             }

             if ($request->hasFile('pictureProfil')) {
                 // Supprimer l'ancienne image de profil si elle existe
                 if ($pictureProfil->pictureProfil) {
                     $oldImagePath = public_path('profilPicture/') . $pictureProfil->pictureProfil;
                     if (file_exists($oldImagePath)) {
                         unlink($oldImagePath);
                     }
                 }

                 // Téléchargement de la nouvelle image de profil
                 $file = $request->file('pictureProfil');
                 
                 $extension = $file->getClientOriginalExtension();
                 $filename = time() . "." . $extension;
                 $file->move('profilPicture/', $filename);
                 $pictureProfil->pictureProfil = $filename;
                // dd($pictureProfil);
             }

             // Sauvegarde ou mise à jour des informations de la photo de profil
             $pictureProfil->save();

             // Réponse de réussite
             return response()->json(['status' => '00', 'message' => 'Photo de profil mise à jour avec succès'], 200);
         } catch (\Exception $e) {
             // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
             return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la photo de profil: ' . $e->getMessage()], 500);
         }
     }


 public function updateLogo(Request $request)
     {
         try {

             $idUser = $request->idUser;
             $idLogo = $request->idPicture;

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
             $logo = Picture::find($idLogo);

             if (!$logo) {
                 // Si l'idPicture n'existe pas, créez un nouvel enregistrement
                 $logo = new Picture();
                 $logo->idUser = $idUser;
             } else {
                 // Sinon, mettez à jour l'utilisateur existant
                 $logo->idUser = $request->idUser;
             }

             if ($request->hasFile('logo')) {
                 // Supprimer l'ancienne image de profil si elle existe
                 if ($logo->logo) {
                     $oldImagePath = public_path('logo/') . $logo->logo;
                     if (file_exists($oldImagePath)) {
                         unlink($oldImagePath);
                     }
                 }

                 // Téléchargement de la nouvelle image de profil
                 $file = $request->file('logo');
                 
                 $extension = $file->getClientOriginalExtension();
                 $filename = time() . "." . $extension;
                 $file->move('logo/', $filename);
                 $logo->logo = $filename;
                // dd($logo);
             }

             // Sauvegarde ou mise à jour des informations de la photo de profil
             $logo->save();

             // Réponse de réussite
             return response()->json(['status' => '00', 'message' => 'Photo de profil mise à jour avec succès'], 200);
         } catch (\Exception $e) {
             // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
             return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour de la photo de profil: ' . $e->getMessage()], 500);
         }
     }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
