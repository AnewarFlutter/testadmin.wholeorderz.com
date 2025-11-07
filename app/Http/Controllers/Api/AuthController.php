<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\OTPVerificationMail;
use App\Mail\DemandeAccesMail;
use App\Mail\AdminNotificationMail;
use App\Mail\ResetPasswordMail;
use App\Models\EntrepriseCat;
use App\Models\AutreCategorieFourniseur;
use App\Models\FournisseurCat;
use App\Models\InformationEntreprise;
use App\Models\InformationFournisseur;
use App\Models\Personne;
use App\Models\Picture;
use App\Models\Pays;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
  /**
     * Récupère toutes les personnes enregistrées.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function personne()
    {
        try {
            // Récupérer toutes les personnes de la base de données
            $personnes = Personne::all();
            
            // Retourner les personnes en réponse JSON avec un statut 200
            return response()->json(['status' => '00', 'data' => $personnes], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, retourner le message d'erreur avec un statut 500
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }



        //=========================================================================================================

    public function paysApi()
    {
        try {
            $resultats = Pays::all();
            foreach ($resultats as $country) {
                if ($country->flags) {
                    $country->flags = asset("flags/{$country->flags}");
                } else {
                    $country->flags = null;
                }
            }
            return response()->json(['status' => '00', 'data' => $resultats], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }


    public function GetZone(Request $request) {
    try {
        $codePays = $request->codePays;
        $resultats = DB::table('zones')
            ->join('pays', 'zones.codePays', '=', 'pays.codePays')
            ->select('zones.id', 'zones.nomZone', 'pays.codePays', 'pays.nomPays', 'pays.flags')
            ->where('pays.codePays', '=', $codePays)
           ->orderBy('zones.id') // Ordre croissant
            ->get();
        
        foreach ($resultats as $resultat) {
            if ($resultat->flags) {
                $resultat->flags = asset("flags/{$resultat->flags}");
            } else {
                $resultat->flags = null;
            }
        }

        return response()->json(['status' => '00', 'data' => $resultats], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
    }
}


        //=========================================================================================================

        public function loginApi(Request $request)
        {
            try {
                // Récupération des données d'entrée de la requête
                $credentials = $request->only('email', 'password');

                // Tentative d'authentification de l'utilisateur
                if (Auth::attempt($credentials)) {
                    $user = Auth::user();

                    // Générer un nouveau jeton
                        $token = $this->generateToken($user);

                    // Vérification de l'email
                    if ($user->email_verified_at) {
                        // L'email est vérifié, renvoyer le rôle, id de l'utilisateur et le token
                        return response()->json([
                            'status' => '00',
                            'message' => 'Connexion avec succès.',
                            'id' => $user->id,
                            'name' => $user->name,
                            'first_name' => $user->first_name,
                            'email' => $user->email,
                            'role' => $user->role,
                            'autorisationAcces'=>$user->autorisationAcces, //0 = demande faite ; 1 = demande acceptee
                            'tokenUser' => $token,
                        ], 200);
                    } else {
                        // L'email n'est pas vérifié, générer un OTP à 4 chiffres
                        $otpCode = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

                        // Envoi de l'OTP par email
                        Mail::to($user->email)->send(new OTPVerificationMail($otpCode));

                        return response()->json(['status' => '00', 'message' => 'Un email avec l\'OTP a été envoyé à votre adresse.'], 200);
                    }
                } else {
                    // Identifiants incorrects
                    return response()->json(['status' => '01', 'message' => 'Email ou mot de passe incorrect.'], 401);
                }
            } catch (\Exception $e) {
                // Gestion des erreurs
                return response()->json(['status' => '01', 'message' => 'Erreur interne du serveur: ' . $e->getMessage()], 500);
            }
        }



        private function generateToken($user)
        {
            // Générer un nouveau jeton
            $token = Str::random(60);

            // Enregistrer le jeton dans la colonne tokenUser de l'utilisateur
            $user->tokenUser = $token;
            $user->save();

            return $token;
        }


       

    //=========================================================================================================

    public function registerApi(Request $request)
    {
        try {
            // Check if a user with this email already exists
            $existingUser = User::where('email', $request->email)->first();

            // If the user exists and the email_verified_at field is null, delete the user
            if ($existingUser && is_null($existingUser->email_verified_at)) {
                $existingUser->delete();
            }

            // Now, run the validation
            $request->validate([
                'name' => 'required|string',
                'first_name' => 'required|string',
                'role' => 'required|in:1,2',
               
                'password' => 'required|string|min:6',
            ]);

            // Create the 4-digit OTP
            $otpCode = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            // Create the 10-digit matricule
            $matricule = str_pad(random_int(0, 9999), 8, '10', STR_PAD_LEFT);
            // Set the OTP expiration time to 15 minutes from now
            $otpExpiresAt = now()->addMinutes(15);

            // Register the user with the OTP and expiration time
            $user = User::create([
                'name' => $request->name,
                'first_name' => $request->first_name,
                'role' => $request->role,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'otp' => $otpCode,
                'otp_expires_at' => $otpExpiresAt,
                'matricule' => $matricule,
            ]);

            // Send the OTP via email
            Mail::to($user->email)->send(new OTPVerificationMail($otpCode));

            return response()->json(['status' => '00', 'message' => 'Un email avec l\'OTP a été envoyé à votre adresse.'], 201);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur interne du serveur: ' . $e->getMessage()], 500);
        }
    }



    //=========================================================================================================

    public function verifyOTP(Request $request)
    {
        try {
            // Vérifie que l'OTP et l'email sont fournis dans la requête
            $request->validate([
                'otp' => 'required|string',
                'email' => 'required|email',
            ]);

            // Récupère l'utilisateur correspondant à l'email
            $user = User::where('email', $request->email)->first();

            // Vérifie si l'utilisateur existe
            if (!$user) {
                return response()->json(['status' => '01', 'message' => 'Utilisateur non trouvé.'], 404);
            }

            // Vérifie si l'email de l'utilisateur est déjà vérifié
            if ($user->email_verified_at) {
                return response()->json(['status' => '01', 'message' => 'L\'email est déjà vérifié.'], 400);
            }

            // Vérifie si l'OTP a expiré
            if (now()->greaterThan($user->otp_expires_at)) {
                return response()->json(['status' => '01', 'message' => 'OTP expiré.'], 400);
            }

            // Vérifie si l'OTP correspond à celui enregistré dans la base de données
            if ($request->otp === $user->otp) {
                // Met à jour la colonne email_verified_at pour indiquer que l'email a été vérifié
                $user->update([
                    'email_verified_at' => now(),
                    'otp' => null, // Supprime l'OTP après vérification
                    'otp_expires_at' => null, // Supprime l'expiration de l'OTP après vérification
                ]);

                // Retourne le rôle et l'ID de l'utilisateur en plus du message de réussite
                return response()->json([
                    'status' => '00',
                    'message' => 'Email vérifié avec succès.',
                    'role' => $user->role,
                    'id' => $user->id
                ], 200);
            } else {
                // L'OTP est invalide
                return response()->json(['status' => '01', 'message' => 'OTP invalide.'], 401);
            }
        } catch (\Exception $e) {
            // Gestion des erreurs
            return response()->json(['status' => '01', 'message' => 'Erreur interne du serveur: ' . $e->getMessage()], 500);
        }
    }



    //=========================================================================================================
       public function resendOTP(Request $request)
{
    try {
        // Vérifie que l'email est fourni dans la requête
        $request->validate([
            'email' => 'required|email',
        ]);

        // Récupère l'utilisateur correspondant à l'email
        $user = User::where('email', $request->email)->first();

        // Vérifie si l'utilisateur existe
        if (!$user) {
            return response()->json(['status' => '01', 'message' => 'Utilisateur non trouvé.'], 404);
        }

        // Génération d'un nouvel OTP
        $otpCode = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Définir l'heure d'expiration de l'OTP à 15 minutes à partir de maintenant
        $otpExpiresAt = now()->addMinutes(15);

        // Mise à jour de l'OTP de l'utilisateur et de l'heure d'expiration
        $user->update([
            'otp' => $otpCode,
            'otp_expires_at' => $otpExpiresAt,
        ]);

        // Envoi du nouvel OTP par email
        Mail::to($request->email)->send(new OTPVerificationMail($otpCode));

        return response()->json(['status' => '00', 'message' => 'Un nouvel email avec l\'OTP a été envoyé à votre adresse.'], 200);
    } catch (\Exception $e) {
        // Gestion des erreurs
        return response()->json(['status' => '01', 'message' => 'Erreur interne du serveur: ' . $e->getMessage()], 500);
    }
}



    //=========================================================================================================
    public function informationFournisseur(Request $request)
    {
        try {
            // Validation des données reçues dans la requête
            $validatedData = $request->validate([
                'nomCommercial' => 'required|string',
                'nomFournisseur' => 'required|string',
                'codePays' => 'required|string',
                'telephone' => 'required|string',
                'nomPays' => 'nullable|string',
                'adresse' => 'nullable|string',
                'idUser' => 'nullable|integer',
                'idZone' => 'nullable|integer',
                'idFournisseurCategorie' => 'nullable|array',
            ]);

            // Vérifier si l'idUser est présent dans les données validées
            if (isset($validatedData['idUser'])) {
                $existingInformation = InformationFournisseur::where('idUser', $validatedData['idUser'])->first();
                // Si une information existante est trouvée, la supprimer
                if ($existingInformation) {
                    $existingInformation->delete();
                }
            }

            // Création d'une nouvelle instance de InformationFournisseur avec les données validées
            $informationFournisseur = new InformationFournisseur();
            $informationFournisseur->nomCommercial = $validatedData['nomCommercial'];
            $informationFournisseur->nomFournisseur = $validatedData['nomFournisseur'];
            $informationFournisseur->codePays = $validatedData['codePays'];
            $informationFournisseur->telephone = $validatedData['telephone'];
            $informationFournisseur->nomPays = $validatedData['nomPays'];
            $informationFournisseur->adresse = $validatedData['adresse'];
            $informationFournisseur->idUser = $validatedData['idUser'];
            $informationFournisseur->idZone = $validatedData['idZone'];

            // Récupérer les IDs des catégories de fournisseur
            $categories = $validatedData['idFournisseurCategorie'] ?? [];
         
            // Extraire le premier ID de la catégorie
            $firstCategoryId = count($categories) > 0 ? $categories[0] : null;
            
            $informationFournisseur->idFournissseurCategorie = $firstCategoryId;
            $informationFournisseur->save();

            // Extraire les autres IDs de la catégorie
            $otherCategoryIds = count($categories) > 1 ? array_slice($categories, 1) : [];

            // Création d'un nouveau AutreCategorieFourniseur s'il y a des autres catégories
            if (!empty($otherCategoryIds)) {
                foreach ($otherCategoryIds as $categoryId) {
                    $autreCategorieFourniseur = new AutreCategorieFourniseur();
                    $autreCategorieFourniseur->idUser = $validatedData['idUser'];
                    $autreCategorieFourniseur->idAutreFournissseurCategorie = $categoryId;
                    $autreCategorieFourniseur->save();
                }
            }

            // Récupération de l'utilisateur si l'idUser est présent
            if (isset($validatedData['idUser'])) {
                $user = User::find($validatedData['idUser']);

                if ($user) {
                    // Générer un nouveau jeton
                    $token = $this->generateToken($user);

                    // Vérification de l'email
                    if ($user->email_verified_at) {
                        
                        $details = [
                            'name' => $user->name,
                            'email' => $user->email,
                        ];
                    
                       
                      try {
                            Mail::to($user->email)->send(new DemandeAccesMail($details));
        
                            // Envoi d'un e-mail aux administrateurs
                            $admins = User::where('role', 3)->get();
                            foreach ($admins as $admin) {
                                Mail::to($admin->email)->send(new AdminNotificationMail($details));
                            }
        
                      } catch (\Exception $e) {
                            return response()->json(['status' => '01', 'message' => 'Échec de l\'envoi de l\'email: ' . $e->getMessage()], 500);
                        }
                          
                        // L'email est vérifié, renvoyer le rôle, id de l'utilisateur et le token
                        return response()->json([
                            'status' => '00',
                            'message' => 'Connexion avec succès.',
                            'id' => $user->id,
                            'name' => $user->name,
                            'first_name' => $user->first_name,
                            'email' => $user->email,
                             'autorisationAcces'=>$user->autorisationAcces, //0 = demande faite ; 1 = demande acceptee
                            'role' => $user->role,
                            'tokenUser' => $token,
                        ], 200);
                    }
                }
            }

            // Réponse de réussite pour l'enregistrement
            return response()->json(['status' => '00', 'message' => 'Données enregistrées avec succès'], 201);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de l\'enregistrement des données: ' . $e->getMessage()], 500);
        }
    }




    public function informationEntreprise(Request $request)
    {
        try {
            // Validation des données reçues dans la requête
            $validatedData = $request->validate([
                'nomCommercial' => 'required|string',
                'nomEntreprise' => 'required|string',
                'codePays' => 'required|string',
                'telephone' => 'required|string',
                'nomPays' => 'nullable|string',
                'adresse' => 'required|string',
                'idUser' => 'nullable|integer',
                'idEntrepriseCategorie' => 'nullable|integer',
            ]);
            
             // Vérifier si l'idUser est présent dans les données validées
        if (isset($validatedData['idUser'])) {
            $existingInformation = InformationEntreprise::where('idUser', $validatedData['idUser'])->first();
            
            // Si une information existante est trouvée, la supprimer
            if ($existingInformation) {
                $existingInformation->delete();
            }
        }


            // Création d'une nouvelle instance de InformationEntreprise avec les données validées
            $informationEntreprise = new InformationEntreprise();
            $informationEntreprise->nomCommercial = $validatedData['nomCommercial'];
            $informationEntreprise->nomEntreprise = $validatedData['nomEntreprise'];
            $informationEntreprise->codePays = $validatedData['codePays'];
            $informationEntreprise->telephone = $validatedData['telephone'];
            $informationEntreprise->nomPays = $validatedData['nomPays'];
            $informationEntreprise->adresse = $validatedData['adresse'];
            $informationEntreprise->idUser = $validatedData['idUser'];
            $informationEntreprise->idEntrepriseCategorie = $validatedData['idEntrepriseCategorie'];
            $informationEntreprise->save();

            // Récupération de l'utilisateur si l'idUser est présent
            if (isset($validatedData['idUser'])) {
                $user = User::find($validatedData['idUser']);

                if ($user) {
                    // Générer un nouveau jeton
                    $token = $this->generateToken($user);

                    // Vérification de l'email
                    if ($user->email_verified_at) {
                           $details = [
                            'name' => $user->name,
                            'email' => $user->email,
                        ];
                    
                      try {
                        // Envoi de l'email avec le template DemandeAccesMail
                        Mail::to($user->email)->send(new DemandeAccesMail($details));
                            // Envoi d'un email à tous les administrateurs
                        $admins = User::where('role', 3)->get();
                          
                        foreach ($admins as $admin) {

                            Mail::to($admin->email)->send(new AdminNotificationMail($details));
                        }

                      } catch (\Exception $e) {
                            return response()->json(['status' => '01', 'message' => 'Échec de l\'envoi de l\'email: ' . $e->getMessage()], 500);
                      
                      }
                        // L'email est vérifié, renvoyer le rôle, id de l'utilisateur et le token
                        return response()->json([
                            'status' => '00',
                            'message' => 'Connexion avec succès.',
                            'id' => $user->id,
                            'name' => $user->name,
                            'first_name' => $user->first_name,
                             'autorisationAcces'=>$user->autorisationAcces, //0 = demande faite ; 1 = demande acceptee
                            'email' => $user->email,
                            'role' => $user->role,
                            'tokenUser' => $token,
                        ], 200);
                    }
                }
            }

            // Réponse de réussite pour l'enregistrement
            return response()->json(['status' => '00', 'message' => 'Données enregistrées avec succès'], 201);
        } catch (\Exception $e) {
            // En cas d'erreur, renvoyer une réponse d'erreur avec le message d'erreur
            return response()->json(['status' => '01', 'message' => 'Erreur lors de l\'enregistrement des données: ' . $e->getMessage()], 500);
        }
    }


    //=========================================================================================================
     public function entreprise_categorie()
    {
        try {
            $entrepriseCategorie = EntrepriseCat::all();
            return response()->json(['status' => '00', 'data' => $entrepriseCategorie], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }

        //=========================================================================================================

     public function fournisseur_categorie()
    {
        try {
            $fournsisseurCategorie = FournisseurCat::all();
            return response()->json(['status' => '00', 'data' => $fournsisseurCategorie], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => $e->getMessage()], 500);
        }
    }

        //=========================================================================================================
    public function pictureApi(Request $request)
    {
        try {
            $request->validate([
                'idUser' => 'required',
                'logo' => 'file',
                'pictureProfil' => 'file',
            ]);

            $picture = new Picture();
            $picture->idUser = $request->idUser;

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move('logo/', $filename);
                $picture->logo = $filename;
            }

            if ($request->hasFile('pictureProfil')) {
                $file = $request->file('pictureProfil');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move('profilPicture/', $filename);
                $picture->pictureProfil = $filename;
            }

            $picture->save();

            // Réponse JSON en cas de succès
            return response()->json(['status' => '00', 'message' => 'Image(s) enregistrée(s) avec succès'], 200);

        } catch (\Exception $e) {
            // En cas d'échec, renvoyer une réponse JSON avec un message d'erreur
            return response()->json(['status' => '01', 'error' => 'Erreur lors de l\'enregistrement de l\'image: ' . $e->getMessage()], 500);
        }
    }

    //Renitialisation du mot de passe

 //==================================================================================================
    public function forgotPassword(Request $request)
    {
        try {
            // Validation des données de la requête
            $request->validate([
                'email' => 'required|email',
            ]);

            // Vérifie si l'email existe dans la table users
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['status' => '01', 'message' => 'Adresse e-mail non trouvée.'], 404);
            }

            // Génère un code OTP aléatoire
            $otp = mt_rand(1000, 9999); // Génère un nombre aléatoire à 4 chiffres

            // Enregistre le code OTP dans la base de données
            DB::table('password_reset_otp')->insert([
                'email' => $request->email,
                'otp' => $otp,
                'created_at' => now(),
            ]);

            // Envoie le code OTP à l'utilisateur
            Mail::to($request->email)->send(new OTPVerificationMail($otp));

            return response()->json(['status' => '00', 'message' => 'Un code OTP a été envoyé à votre adresse e-mail.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la génération du code OTP: ' . $e->getMessage()], 500);
        }
    }


      public function verifyOTPResetPassword(Request $request)
    {
        try {
            // Validation des données de la requête
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|numeric|digits:4', // Le code OTP doit être composé de 4 chiffres
            ]);

            // Vérifie si l'email existe dans la table users
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['status' => '01', 'message' => 'Adresse e-mail non trouvée.'], 404);
            }

            // Vérifie si le code OTP correspond à celui enregistré dans la base de données
            $otpRecord = DB::table('password_reset_otp')
                            ->where('email', $request->email)
                            ->where('otp', $request->otp)
                            ->first();

            if (!$otpRecord) {
                return response()->json(['status' => '01', 'message' => 'Code OTP incorrect.'], 400);
            }

            return response()->json(['status' => '00', 'message' => 'Code OTP correct.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la vérification du code OTP: ' . $e->getMessage()], 500);
        }
    }
    
    
//=========================================================================================================

 public function resendOTPResetPassword(Request $request)
{
    try {
        // Vérifie que l'email est fourni dans la requête
        $request->validate([
            'email' => 'required|email',
        ]);

        // Récupère l'utilisateur correspondant à l'email
        $user = User::where('email', $request->email)->first();

        // Vérifie si l'utilisateur existe
        if (!$user) {
            return response()->json(['status' => '01', 'message' => 'Utilisateur non trouvé.'], 404);
        }

        // Génération d'un nouvel OTP
        $otpCode = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Mise à jour ou insertion de l'OTP pour cet email
        DB::table('password_reset_otp')->updateOrInsert(
            ['email' => $request->email], // condition
            [
                'otp' => $otpCode,
                'created_at' => now()
            ]
        );

        // Envoi du nouvel OTP par email
        Mail::to($request->email)->send(new OTPVerificationMail($otpCode));

        return response()->json(['status' => '00', 'message' => 'Un nouvel email avec l\'OTP a été envoyé à votre adresse.'], 200);
    } catch (\Exception $e) {
        // Gestion des erreurs
        return response()->json(['status' => '01', 'message' => 'Erreur interne du serveur: ' . $e->getMessage()], 500);
    }
}

//=========================================================================================================

    public function resetPassword(Request $request)
    {
        try {
            // Validation des données de la requête
            $request->validate([
                'email' => 'required|email',
                'newPassword' => 'required|string|min:8', // Confirmer le nouveau mot de passe
                'newPasswordConfirmation' => 'required|string|min:8', // Confirmation du nouveau mot de passe
            ]);

            // Vérifie si l'email existe dans la table users
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['status' => '01', 'message' => 'Adresse e-mail non trouvée.'], 404);
            }

            // Vérifie si le nouveau mot de passe et sa confirmation correspondent
            if ($request->newPassword !== $request->newPasswordConfirmation) {
                return response()->json(['status' => '01', 'message' => 'La confirmation du mot de passe ne correspond pas.'], 400);
            }

            // Met à jour le mot de passe de l'utilisateur
            $user->password = Hash::make($request->newPassword);
            $user->save();

            return response()->json(['status' => '00', 'message' => 'Mot de passe réinitialisé avec succès.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la réinitialisation du mot de passe: ' . $e->getMessage()], 500);
        }
    }


    //==================================================================================

    public function getUsers()
    {
        $result = DB::table('users')
            ->select(
                'users.id',
                'users.name',
                'users.first_name',
                'users.email',
                'users.image',
                'users.email_verified_at',
                DB::raw("LPAD('*', 14, '*') AS password"), // Remplacé par LPAD('*', 14, '*') pour des fins de confidentialité
                'users.role',
                'users.otp',
                'users.remember_token',
                'users.created_at',
                'users.updated_at'
            )
            ->where('role', '!=', 3)
            ->get();
              // Ajout du chemin complet de l'image de la galerie pour chaque produit
              foreach ($result as $results) {
                if ($results->image) {
                    $results->image_path = asset("img/{$results->image}");
                } else {
                    $results->image_path = null;
                }
            }
       if($result->isEmpty()) {
            return response()->json(['status' => '01', 'message' => 'Aucun utilisateur trouvé.'], 404);
        }

        return response()->json(['status' => '00', 'data' => $result], 200);
    }
 
 
 public function verificationToken(Request $request)
{
    // Récupérer les données de la requête
    $idUser = $request->idUser;
    $tokenUser = $request->tokenUser;

    // Vérifier si l'utilisateur existe
    $authUser = User::find($idUser);

    if (!$authUser) {
        // Si l'utilisateur n'existe pas, retourner une erreur
        return response()->json([
            'status' => 'error',
            'message' => 'Utilisateur introuvable.'
        ], 404);
    }

    // Vérifier si le token correspond
    if ($authUser->tokenUser !== $tokenUser) {
        return response()->json([
            'status' => 'error',
            'message' => 'Token invalide.'
        ], 401);
    }

    // Si tout est correct, retourner une réponse positive
    return response()->json([
        'status' => 'success',
        'message' => 'Token validé avec succès.',
        
    ], 200);
}


}


