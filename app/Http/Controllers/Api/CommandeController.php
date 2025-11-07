<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\NotifFournisseur;
use App\Models\Commande;
use App\Models\CategoryProduct;
use App\Models\Distribution;
use App\Models\InformationEntreprise;
use App\Models\InformationFournisseur;
use App\Models\Panier;
use App\Models\Mesure;
use App\Models\Produits;
use App\Models\Galerie;
use App\Models\Picture;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;

class CommandeController extends Controller
{

public function CommandePayementPaytech(Request $request)
{
    try {
        // Récupérer le codeCommande depuis la requête
        $codeCommande = $request->input('codeCommande');
        
        // Vérifier si la commande existe
        $commande = Commande::where('codeCommande', $codeCommande)->first();
        
        if (!$commande) {
            return response()->json([
                'status' => '01', 
                'message' => 'Commande introuvable'
            ], 404);
        }
        
        // Chiffrer idUser avec la clé "wholeorderMassar"
        $idUserEncrypted = encrypt($commande->idUser, 'wholeorderMassar');
        
        // Retourner codeCommande et idUser chiffré
        return response()->json([
            'status' => '00',
            'data' => [
                'codeCommande' => $commande->codeCommande,
                'idUser' => $idUserEncrypted
            ]
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => '01',
            'message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    
   public function Commande(Request $request)
  {
      try {
          $idUser = $request->input('idUser');
          $bearerToken = $request->header('Authorization');
          $codeCommande = $request->input('codeCommande');
          $etatPaiement = $request->input('etatPaiement');

          if (empty($bearerToken)) {
              return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
          }

          // Retirer le préfixe 'Bearer ' pour obtenir le token
          $token = str_replace('Bearer ', '', $bearerToken);

          // Récupérer l'utilisateur
          $user = User::find($idUser);

          if (!$user || $user->tokenUser != $token) {
              return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
          }

          $infoUser = InformationEntreprise::where('idUser', $idUser)->first();
          $telephone = $infoUser->telephone;
          // Vérifier si une commande avec le même codeCommande existe déjà
          $commande = Commande::where('codeCommande', $codeCommande)->first();
          if (!$commande) {
              return response()->json(['status' => '01', 'message' => 'Commande introuvable'], 404);
          }

          if ($commande->etatPaiement !== null) {
              return response()->json(['status' => '01', 'message' => 'Commande déjà enregistrée et payée avec ce codeCommande'], 400);
          }

          // Mettre à jour l'état de paiement
          $commande->etatPaiement = $etatPaiement; // 0 = En cours ; 1 = Payé ; 3 = À la livraison

          $commande->save();

          // Mettre à jour le statut de tous les Paniers avec le codeCommande donné
          $paniers = Panier::where('codePanier', $commande->codePanier)->get();
          foreach ($paniers as $panier) {
              $panier->status = "finalisé";
              $panier->save();
          }

          // Récupérer les fournisseurs des produits dans le panier
          // Récupérer les fournisseurs des produits dans le panier
        $fournisseurs = [];
        foreach ($paniers as $panier) {
            $produit = Produits::find($panier->idProduit);
            if ($produit) {
                $fournisseur = User::find($produit->idUser);
                if ($fournisseur) {
                    // Enregistrer dans la table distributions
                    $distribution = new Distribution();
                    $distribution->idCommande = $commande->id;
                    $distribution->idProduit = $produit->id;
                    $distribution->idFournisseur = $fournisseur->id;
                    $distribution->quantite = $panier->quantite;
                    $distribution->idClient = $idUser;
                    $distribution->save();

                    // Ajouter à la liste des fournisseurs uniques
                    if (!in_array($fournisseur, $fournisseurs)) {
                        $fournisseurs[] = $fournisseur;
                    }
                }
            }
        }
        // Récupérer les utilisateurs dont le rôle est "3"
        $usersRole3 = User::where('role', '3')->get();
          // Envoyer un email à chaque fournisseur
          foreach ($fournisseurs as $fournisseur) {
              Mail::to($fournisseur->email)->send(new NotifFournisseur($commande, $fournisseur));
          }


           // Envoyer un email à chaque utilisateur dont le rôle est "3"
        foreach ($usersRole3 as $userRole3) {
            Mail::to($userRole3->email)->send(new NotifFournisseur($commande, $userRole3));
        }
          // Retourner une réponse de succès avec la commande mise à jour
          return response()->json(['status' => '00', 'commande' => $commande, 'telephone' => $telephone], 200);
      } catch (\Exception $e) {
          // Retourner une réponse d'erreur en cas d'exception
          return response()->json(['status' => '01', 'message' => 'Erreur lors de la sauvegarde de la commande: ' . $e->getMessage()], 500);
      }
  }


 public function CommandeStore(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Retirer le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupérer l'utilisateur
            $user = User::find($idUser);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }

            // Vérifier si une commande avec le même codeCommande existe déjà
            $infoUser = InformationEntreprise::where('idUser', $idUser)->first();
            $telephone = $infoUser->telephone;

            // Créer une nouvelle instance de Commande avec les données validées
            $commande = new Commande();
            $codeCommande = 'COM-' . strtoupper(uniqid());
            $commande->codeCommande = $codeCommande;
            $commande->codePanier = $request->codePanier;
            $commande->branche = $request->branche;
            $commande->idUser = $user->id;
            $commande->adresseBranche = $request->adresseBranche;
            $commande->dateLivraison = $request->dateLivraison;
            $commande->nombreArticle = $request->nombreArticle;
            $commande->sousTotal = $request->sousTotal;
            $commande->total = $request->total;
            $commande->commentaire = $request->commentaire ?? null; // Si commentaire est null, le définir explicitement à null
            $commande->moyenPaiement = $request->moyenPaiement;
            $commande->etatPaiement = $request->etatPaiement; // 0 = En cours ; 1 = Payé ; 3 = À la livraison
            $commande->nombreArticle = $request->nombreArticle; // 0 =
            $commande->sousTotal =$request->sousTotal;
            $commande->codePostal =$request->codePostal;
            $commande->remiseTotale =$request->remiseTotale;
            $commande->totalTarifRegulier =$request->totalTarifRegulier;
            $commande->total = $request->total;
            $commande->save();

            // Retourner une réponse de succès avec la commande créée
            return response()->json(['status' => '00', 'commande' => $commande, 'telephone' => $telephone], 200);
        } catch (\Exception $e) {
            // Retourner une réponse d'erreur en cas d'exception
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la sauvegarde de la commande: ' . $e->getMessage()], 500);
        }
    }


    public function getCommandesFournisseur(Request $request)
{
    try {
        $idUser = $request->idUser;
        $dateDebut = $request->dateDebut;
        $dateFin = $request->dateFin;
        $codeCommande = $request->codeCommande;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Remove 'Bearer ' prefix to get the token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Retrieve the user
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Retrieve commandes with date filter
        $commandes = Commande::when($dateDebut, function ($query, $dateDebut) {
                return $query->where('created_at', '>=', $dateDebut);
            })
            ->when($dateFin, function ($query, $dateFin) {
                return $query->where('created_at', '<=', $dateFin . ' 23:59:59');
            })
            ->when($codeCommande, function ($query, $codeCommande) {
                return $query->where('codeCommande', $codeCommande);
            })
            ->where('etatDelete', 0) // Filter by etatDelete here
            ->pluck('id'); // Get only the IDs of the commandes

        // Retrieve distributions based on filtered commandes
        $distributions = Distribution::where('idFournisseur', $idUser)
            ->whereIn('idCommande', $commandes)
            ->get();

        $firstDistribution = $distributions->first();
        if (!$firstDistribution) {
            return response()->json(['status' => '01', 'message' => 'Aucune distribution trouvée'], 404);
        }

        // Vérifiez si le profil existe
        $picture = Picture::where('idUser', $firstDistribution->idClient)->first();
        $logo = null; // Valeur par défaut du logo
        if ($picture && $picture->logo) {
            $logo = asset("logo/{$picture->logo}");
        }

        // Récupérez les informations de l'entreprise
        $infoClient = InformationEntreprise::where('idUser', $firstDistribution->idClient)->first();
        $nomCommercial = $infoClient ? $infoClient->nomCommercial : 'Nom commercial inconnu'; // Valeur par défaut

        $resultCommandes = collect();    

        foreach ($distributions as $distribution) {
            $commande = Commande::find($distribution->idCommande);
            if ($commande) {
                // Check si la commande existe déjà dans la collection
                if (!$resultCommandes->has($commande->id)) {
                    $resultCommandes->put($commande->id, [
                        'commande' => [
                            'id' => $commande->id,
                            'codeCommande' => $commande->codeCommande,
                            'branche' => $commande->branche,
                            'etatPaiement' => $commande->etatPaiement,
                            'created_at' => $commande->created_at,
                            'dateLivraison' => $commande->dateLivraison,
                            'total' => $commande->total,
                            'idUser' => $distribution->idClient,
                            'status' => $distribution->status,
                        ],
                        'logo' => $logo, // Ajout du logo, même s'il est null
                        'nomCommercial' => $nomCommercial, // Nom commercial avec valeur par défaut
                    ]);
                }
            }
        }

        $resultCommandes = $resultCommandes->reverse();
        return response()->json(['status' => '00', 'commandes' => $resultCommandes->values()], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}



public function showDetailCommande(Request $request)
{
    try {
        $request->validate([
            'idUser' => 'required|exists:users,id',
            'idCommande' => 'required|exists:commandes,id',
        ]);

        $idUser = $request->idUser;
        $idCommande = $request->idCommande;

        // Vérifier la présence du token d'autorisation
        $bearerToken = $request->header('Authorization');
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupérer l'utilisateur et vérifier le token
        $user = User::findOrFail($idUser);
        if ($user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Récupérer les distributions pour l'utilisateur
        $distributions = Distribution::where('idFournisseur', $idUser)
            ->when($idCommande, function ($query, $idCommande) {
                return $query->where('idCommande', $idCommande);
            })
            ->get();

        if ($distributions->isEmpty()) {
            return response()->json(['status' => '01', 'message' => 'Aucune distribution trouvée'], 404);
        }

        // Récupérer les informations de l'entreprise pour le téléphone à partir du premier distribution
        $firstDistribution = $distributions->first();
        $infoClient = InformationEntreprise::where('idUser', $firstDistribution->idClient)->first();


        if (!$infoClient) {
            return response()->json(['status' => '01', 'message' => 'Informations de l\'entreprise non trouvées'], 404);
        }
        $telephone = $infoClient->telephone;

        // Initialiser la collection des commandes
        $commandes = collect();

        foreach ($distributions as $distribution) {
            $commande = Commande::find($distribution->idCommande);
            if ($commande) {
                if (!$commandes->has($commande->id)) {
                    $commandes->put($commande->id, [
                        'commande' => $commande,
                        'produits' => [],
                        'status' => $distribution->status,
                    ]);
                }
                $commandes->transform(function ($item, $key) use ($distribution) {
                    if ($key == $distribution->idCommande) {
                        $produit = Produits::find($distribution->idProduit);
                        if ($produit) {
                            // Récupérer l'image depuis la table galeries
                            $galerie = Galerie::where('id', $produit->idGalerieImage)->first();
                            if ($galerie) {
                                $produit->galerieImage = asset("galerieImage/{$galerie->galerieImage}");
                            } else {
                                $produit->galerieImage = null;
                            }

                            // Récupérer le nom de la catégorie
                            $nomCategorie = CategoryProduct::where('id', $produit->idCategorieProduit)->value('nomCategorie');
                            $nomMesure = Mesure::where('id', $produit->idUniteMesure)->value('nomMesure');

                            $item['produits'][] = [
                                'produit' => $produit,
                                'quantite' => $distribution->quantite,
                                'nomCategorie' => $nomCategorie ?? 'Non défini',
                                'nomMesure' =>$nomMesure ?? 'Non défini',
                            ];
                        }
                    }
                    return $item;
                });
            }
        }

        return response()->json([
            'status' => '00',
            'telephone' => $telephone,
            'commandes' => $commandes->values()
        ], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation error: ' . $e->getMessage()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}



    
    
 public function statusCommande(Request $request)
{
    try {
        // Valider les entrées de la requête
        $request->validate([
            'idUser' => 'required|exists:users,id',
            'idCommande' => 'required|exists:commandes,id', // Commande existante
            'status' => 'required'
        ]);

        $idUser = $request->idUser; // Utilisé comme idFournisseur
        $idCommande = $request->idCommande;
        $status = $request->status;

        // Vérifier la présence du token d'autorisation
        $bearerToken = $request->header('Authorization');
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupérer l'utilisateur et vérifier le token
        $user = User::findOrFail($idUser);
        if ($user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Récupérer toutes les distributions pour ce fournisseur (idUser) et cette commande
        $distributions = Distribution::where('idCommande', $idCommande)
            ->where('idFournisseur', $idUser) // Utilisation de $idUser comme $idFournisseur
            ->get();

        if ($distributions->isEmpty()) {
            return response()->json(['status' => '01', 'message' => 'Aucune distribution trouvée pour ce fournisseur et cette commande'], 404);
        }

        // Mettre à jour le statut pour toutes les distributions trouvées
        foreach ($distributions as $distribution) {
            $distribution->status = $status;
            $distribution->save();
        }

        return response()->json(['status' => '00', 'message' => 'Statut mis à jour pour toutes les commandes de ce fournisseur'], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la mise à jour du statut : ' . $e->getMessage()], 500);
    }
}




public function getCommandesEntreprise(Request $request)
{
    try {
        $idUser = $request->idUser;
        $dateDebut = $request->dateDebut;  
        $dateFin = $request->dateFin;
        $codeCommande = $request->codeCommande;
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        // Supprimer le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupérer l'utilisateur
        $user = User::find($idUser);

        if (!$user || $user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Filtrer les commandes
        $commandes = Commande::when($dateDebut, function ($query, $dateDebut) {
                return $query->where('created_at', '>=', $dateDebut);
            })
            ->when($dateFin, function ($query, $dateFin) {
                return $query->where('created_at', '<=', $dateFin . ' 23:59:59');
            })
            ->when($codeCommande, function ($query, $codeCommande) {
                return $query->where('codeCommande', $codeCommande);
            })
            ->where('etatDelete', 0)
            ->pluck('id');

        // Filtrer les distributions
        $distributions = Distribution::where('idClient', $idUser)
            ->whereIn('idCommande', $commandes)
            ->get();

        $firstDistribution = $distributions->first();

        if (!$firstDistribution) {
            // Si aucune distribution, retourner une réponse vide
            return response()->json(['status' => '00', 'commandes' => []], 200);
        }

        $idClient = $firstDistribution->idClient;

        // Récupérer l'image
        $picture = Picture::where('idUser', $idClient)->first();
        $logo = $picture && $picture->logo ? asset("logo/{$picture->logo}") : null;

        // Récupérer les informations de l'entreprise
        $infoClient = InformationEntreprise::where('idUser', $idClient)->first();

        if (!$infoClient) {
            return response()->json(['status' => '01', 'message' => 'Informations de l\'entreprise non trouvées'], 404);
        }

        $nomCommercial = $infoClient->nomCommercial;

        // Préparer les commandes
        $resultCommandes = collect();
        foreach ($distributions as $distribution) {
            $commande = Commande::find($distribution->idCommande);
            if ($commande) {
                if (!$resultCommandes->has($commande->id)) {
                    $resultCommandes->put($commande->id, [
                        'commande' => [
                            'id' => $commande->id,
                            'codeCommande' => $commande->codeCommande,
                            'branche' => $commande->branche,
                            'created_at' => $commande->created_at,
                            'dateLivraison' => $commande->dateLivraison,
                            'etatPaiement' => $commande->etatPaiement,
                            'total' => $commande->total,
                            'idUser' => $distribution->idClient,
                        ],
                        'logo' => $logo,
                        'nomCommercial' => $nomCommercial
                    ]);
                }
            }
        }

        // Inverser l'ordre des commandes
        $resultCommandes = $resultCommandes->reverse();

        return response()->json(['status' => '00', 'commandes' => $resultCommandes->values()], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}



public function showDetailCommandeEntreprise(Request $request)
{
    try {
        $request->validate([
            'idUser' => 'required|exists:users,id',
            'idCommande' => 'required|exists:commandes,id',
        ]);

        $idUser = $request->idUser;
        $idCommande = $request->idCommande;

        // Vérification du token
        $bearerToken = $request->header('Authorization');
        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
        }

        $token = str_replace('Bearer ', '', $bearerToken);
        $user = User::findOrFail($idUser);
        if ($user->tokenUser != $token) {
            return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
        }

        // Récupération des distributions
        $distributions = Distribution::where('idClient', $idUser)
            ->when($idCommande, function ($query, $idCommande) {
                return $query->where('idCommande', $idCommande);
            })
            ->get();

        if ($distributions->isEmpty()) {
            return response()->json(['status' => '01', 'message' => 'Aucune distribution trouvée'], 404);
        }

        // Récupération du téléphone du client
        $infoClient = InformationEntreprise::where('idUser', $idUser)->first();
        if (!$infoClient) {
            return response()->json(['status' => '01', 'message' => 'Informations de l\'entreprise non trouvées'], 404);
        }
        $telephone = $infoClient->telephone;

        $commandes = collect();

        foreach ($distributions as $distribution) {
            $commande = Commande::find($distribution->idCommande);
            if ($commande) {
                if (!$commandes->has($commande->id)) {
                    $commandes->put($commande->id, [
                        'commande' => $commande,
                        'produits' => [],
                    ]);
                }

                $commandes->transform(function ($item, $key) use ($distribution) {
                    if ($key == $distribution->idCommande) {
                        $produit = Produits::find($distribution->idProduit);
                        if ($produit) {
                            // Récupérer l'image
                            $galerie = Galerie::where('id', $produit->idGalerieImage)->first();
                            $produit->galerieImage = $galerie ? asset("galerieImage/{$galerie->galerieImage}") : null;

                            $nomCategorie = CategoryProduct::where('id', $produit->idCategorieProduit)->value('nomCategorie');
                            $nomMesure = Mesure::where('id', $produit->idUniteMesure)->value('nomMesure');
                            // Récupération des informations du fournisseur
                            $infoFournisseur = InformationFournisseur::where('idUser', $distribution->idFournisseur)->first();
                            $nomCommercialFournisseur = $infoFournisseur ? $infoFournisseur->nomCommercial : 'Fournisseur non défini';

                            $item['produits'][] = [
                                'produit' => $produit,
                                'nomCategorie' => $nomCategorie ?? 'Non défini',
                                'nomMesure' =>$nomMesure ?? 'Non défini',
                                'quantite' => $distribution->quantite,
                                'status' => $distribution->status,
                                'nomFournisseur' => $nomCommercialFournisseur,
                            ];
                        }
                    }
                    return $item;
                });
            }
        }

        return response()->json([
            'status' => '00',
            'telephone' => $telephone,
            'commandes' => $commandes->values()
        ], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation error: ' . $e->getMessage()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}


    
    
    
    //========================================Pour la partie web================================================
    
     public function getCommandeEntreprise(Request $request)
    {
        try {
            $idUser = $request->idUser;
            $codeCommande = $request->codeCommande;
            $bearerToken = $request->header('Authorization');

            if (empty($bearerToken)) {
                return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
            }

            // Retirer le préfixe 'Bearer ' pour obtenir le token
            $token = str_replace('Bearer ', '', $bearerToken);

            // Récupérer l'utilisateur
            $user = User::find($idUser);

            if (!$user || $user->tokenUser != $token) {
                return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
            }

            // Vérifier si une commande avec le même codeCommande existe déjà
            $infoUser = InformationEntreprise::where('idUser', $idUser)->first();
            $telephone = $infoUser->telephone;

            // Créer une nouvelle instance de Commande avec les données validées
            $commande = Commande::where('codeCommande', $codeCommande)->first();
           

            // Retourner une réponse de succès avec la commande créée
            return response()->json(['status' => '00', 'commande' => $commande, 'telephone' => $telephone], 200);
        } catch (\Exception $e) {
            // Retourner une réponse d'erreur en cas d'exception
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la sauvegarde de la commande: ' . $e->getMessage()], 500);
        }
    }
    //=========================================================================================================================================
}
