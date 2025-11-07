<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessage;
use App\Http\Requests\StoreRequestMessage;
use App\Models\User;
use App\Repository\ConversationRepository;
use Illuminate\Auth\AuthManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConversationsController extends Controller
{

    private $r;

    public function __construct(ConversationRepository $conversationRepository)
    {
        $this->r = $conversationRepository;
    }

    // Liste des discussionsdu cote fournisseur

    public function getConversationFournisseur(Request $request)
    {
        try {
            // Récupération de l'ID de l'utilisateur authentifié

            $idUserAuth = $request->idUser;

            // Récupération du token Bearer depuis l'en-tête Authorization
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Enlever le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupération de l'utilisateur
            $user = User::find($idUserAuth);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }


            // Retourne les utilisateurs ayant envoyé au moins un message au fournisseur
            return response()->json([
                'status' => '00',
                'message requete' => 'Demande effecté avec succès',
                'users' => $this->r->getConversionUser($idUserAuth),
                'unread' => $this->r->unreadCount($idUserAuth)
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message requete' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()
            ], 500);
        }
    }


    // Liste des discussions du cote Entreprise
    public function getConversationEntreprise(Request $request)
    {
        try {
            // Récupération de l'ID de l'utilisateur authentifié
            // Récupération de l'ID de l'utilisateur authentifié
            $idUserAuth = $request->idUser;
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Enlever le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupération de l'utilisateur
            $user = User::find($idUserAuth);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }


            // Retourne les conversations de l'utilisateur avec d'autres utilisateurs et le nombre de messages non lus
            return response()->json([
                'status' => '00',
                'message requete' => 'Demande effecté avec succès',
                'users' => $this->r->getConversation($idUserAuth),
                'unread' => $this->r->unreadCount($idUserAuth)
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message requete' => 'Erreur lors de la récupération des produits de l\'utilisateur: ' . $e->getMessage()
            ], 500);
        }
    }



    //Acces a la Dicussion cote fournisseur
    public function showFournisseur(Request $request)
    {
        try {
            // Récupération des paramètres de la requête

        $idUserAuth = $request->idUserAuth;

        // Récupération du token Bearer depuis l'en-tête Authorization
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Enlever le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupération de l'utilisateur
        $user = User::find($idUserAuth);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

            $idUserEntrepriseRecu = $request->idUserEntreprise;

            // Récupération de l'utilisateur entreprise
            $UserEntreprise = User::findOrFail($idUserEntrepriseRecu);

            // Récupération des messages échangés avec l'entreprise, ordonnés du plus récent au plus ancien
            $messages = $this->r->getMessageFor($idUserAuth, $idUserEntrepriseRecu)->get()->reverse();

            // Récupération du nombre de messages non lus
            $unread = $this->r->unreadCount($idUserAuth);

            // Marquer tous les messages comme lus s'il y a des messages non lus de l'entreprise actuelle
            if (isset($unread[$idUserEntrepriseRecu])) {
                $this->r->readAllFrom($idUserEntrepriseRecu, $idUserAuth);
                unset($unread[$idUserEntrepriseRecu]);
            }

            // Retourne les détails du fournisseur, les messages échangés et le nombre de messages non lus
            return response()->json([
                'status' => '00',
                'message requete' => 'Demande effecté avec succès',
                'users' => $this->r->getConversionUser($idUserAuth),
                'user' => $UserEntreprise,
                'messages' => $messages,
                'unread' => $unread
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message' => 'Erreur lors de l\'affichage des détails du fournisseur: ' . $e->getMessage()
            ], 500);
        }
    }



    //Acces a la Dicussion cote Entreprise
    public function showEntreprise(Request $request)
    {
        try {
            // Récupération des paramètres de la requête
             // Récupération de l'ID de l'utilisateur authentifié
             $idUserAuth = $request->idUserAuth;
             $bearerToken = $request->header('Authorization');

             if (empty($bearerToken)) {
                 return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
             }

             // Enlever le préfixe 'Bearer ' pour obtenir le token
             $token = str_replace('Bearer ', '', $bearerToken);

             // Récupération de l'utilisateur
             $user = User::find($idUserAuth);

             if (!$user || $user->tokenUser != $token) {
                 return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
             }

             // ID de celui qui est connecté
            $idUserFournisseurRecu = $request->idUserFournisseur;  // ID du fournisseur

            // Récupération de l'utilisateur fournisseur
            $UserFournisseur = User::find($idUserFournisseurRecu);

            // Récupération des messages échangés avec le fournisseur, paginés par 5
            $messages = $this->r->getMessageFor($idUserAuth, $idUserFournisseurRecu)->get()->reverse();

            // Récupération du nombre de messages non lus
            $unread = $this->r->unreadCount($idUserAuth);

            // Marquer tous les messages comme lus s'il y a des messages non lus du fournisseur actuel
            if (isset($unread[$idUserFournisseurRecu])) {
                $this->r->readAllFrom($idUserFournisseurRecu, $idUserAuth);
                unset($unread[$idUserFournisseurRecu]);
            }

            // Retourne les détails de l'entreprise, les messages échangés et le nombre de messages non lus
            return response()->json([
                'status' => '00',
                'message requete' => 'Demande effecté avec succès',
                'users' => $this->r->getConversation($idUserAuth),
                'user' => $UserFournisseur,
                'messages' => $messages,
                'unread' => $unread
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message requete' => 'Erreur lors de l\'affichage des détails de l\'entreprise: ' . $e->getMessage()
            ], 500);
        }
    }


    // Envoi du message cote Fournisseur
    public function storeFournisseur(Request $request)
    {
        try {
            // Récupération des paramètres de la requête
             // Récupération de l'ID de l'utilisateur authentifié
             $idUserAuth = $request->idUserAuth;
             $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Enlever le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupération de l'utilisateur
        $user = User::find($idUserAuth);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

              // ID de celui qui est connecté
            $idUserEntrepriseRecu = $request->idUserEntreprise;  // ID de l'entreprise destinataire
            $content = $request->content;  // Contenu du message

            // Création du message dans le système
            $this->r->createMessage(
                $content,
                $idUserAuth,
                $idUserEntrepriseRecu
            );

            // Retourne une réponse JSON indiquant que le message a été envoyé avec succès
            return response()->json([
                'status' => '00',
                'message' => 'Message envoyé avec succès'
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message' => 'Erreur lors de l\'envoi du message: ' . $e->getMessage()
            ], 500);
        }
    }

    // Envoi du message cote Entreprise
    public function storeEntreprise(Request $request)
    {
        try {
            // Récupération des paramètres de la requête
            // Récupération de l'ID de l'utilisateur authentifié
            $idUserAuth = $request->idUserAuth;

            $bearerToken = $request->header('Authorization');
           
            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Enlever le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupération de l'utilisateur
            $user = User::find($idUserAuth);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }

            // ID de celui qui est connecté
            $idUserFournisseurRecu = $request->idUserFournisseur;  // ID du fournisseur destinataire
            $content = $request->content;  // Contenu du message

            // Création du message dans le système
            $this->r->createMessage(
                $content,
                $idUserAuth,
                $idUserFournisseurRecu
            );

            // Retourne une réponse JSON indiquant que le message a été envoyé avec succès
            return response()->json([
                'status' => '00',
                'message' => 'Message envoyé avec succès'
            ], 200);
        } catch (\Exception $e) {
            // En cas d'erreur, retourne un message d'erreur avec le code 500
            return response()->json([
                'status' => '01',
                'message' => 'Erreur lors de l\'envoi du message: ' . $e->getMessage()
            ], 500);
        }
    }
}
