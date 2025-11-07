<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     
         //====================================================================Fournisseur=========================================================================================
    public function index() {}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    
    public function chiffreAffaireMensuel(Request $request)
    {
        // Validation des entrées
        $request->validate([
            'idUser' => 'required|integer',
        ]);
    
        $idUser = $request->idUser;
    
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
    
        try {
            // Récupérer les distributions pour l'année en cours et regrouper par mois
            $result = DB::table('distributions')
                ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
                ->join('produits', 'distributions.idProduit', '=', 'produits.id')
                ->select(
                    DB::raw('MONTH(commandes.created_at) as mois'),
                    DB::raw('YEAR(commandes.created_at) as annee'),
                    DB::raw('SUM(distributions.quantite * IFNULL(produits.tarifPromo, produits.tarifRegulier)) as totalVente')
                )
                ->whereYear('commandes.created_at', '=', now()->year)
                ->where('commandes.etatPaiement', '=', 1)
                ->where('commandes.etatDelete', '=', 0)
                ->where('distributions.idFournisseur', '=', $idUser)
                ->groupBy('mois', 'annee')
                ->orderBy('annee', 'asc')
                ->orderBy('mois', 'asc')
                ->get();
    
            // Préparer les données pour ApexCharts
            $mois = ["janvier", "février", "mars", "avril", "mai", "juin", "juillet", "août", "septembre", "octobre", "novembre", "décembre"];
            $categories = [];
            $data = [];
            foreach ($result as $item) {
                $categories[] = $mois[$item->mois - 1];
                $data[] = $item->totalVente;
            }
    
            // Retourner le résultat sous forme de réponse JSON
            return response()->json([
                'status' => '00',
                'series' => [[
                    'name' => 'Chiffre d\'affaire',
                    'data' => $data
                ]],
                'categories' => $categories
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
        }
    }

public function totalVente(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

    $bearerToken = $request->header('Authorization');

    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $query = DB::table('distributions')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->select(
                'distributions.quantite',
                'produits.tarifRegulier',
                'produits.tarifPromo'
            )
            ->where('commandes.etatPaiement', '=', 1)
            ->where('commandes.etatDelete', '=', 0)
            ->where('distributions.idFournisseur', '=', $idUser);

        // Ajout du filtre par dates
        if ($dateDebut && $dateFin) {
            $query->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        } else {
            // Par défaut, filtre sur le mois en cours
            $query->whereMonth('commandes.created_at', '=', now()->month)
                  ->whereYear('commandes.created_at', '=', now()->year);
        }

        $result = $query->get();

        $totalVente = 0;
        foreach ($result as $item) {
            $tarif = $item->tarifPromo ? $item->tarifPromo : $item->tarifRegulier;
            $totalVente += $item->quantite * $tarif;
        }

        return response()->json([
            'status' => '00',
            'totalVente' => $totalVente,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}


    
    public function totalProduits(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;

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

    try {
        // Ajout du filtre de date
        $query = DB::table('produits')
            ->where('etatDelete', 0)
            ->where('idUser', $idUser);

        if ($request->has('dateDebut') && $request->has('dateFin')) {
            $query->whereBetween('created_at', [$request->dateDebut, $request->dateFin]);
        }

        // Récupérer le total des produits
        $totalProduits = $query->count();

        // Retourner le résultat sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'totalProduit' => $totalProduits,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des produits : ' . $e->getMessage()], 500);
    }
}

public function topVentesJournee(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;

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

    try {
        // Ajout du filtre de date
        $query = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->select(
                'produits.nomProduit',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', '=', 1)
            ->where('commandes.etatDelete', '=', 0)
            ->where('distributions.idClient', '=', $idUser);

        if ($request->has('dateDebut') && $request->has('dateFin')) {
            $query->whereBetween('commandes.created_at', [$request->dateDebut, $request->dateFin]);
        } else {
            $query->whereDate('commandes.created_at', '=', now()->toDateString());
        }

        $topProduits = $query
            ->groupBy('produits.nomProduit')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        // Préparer les données pour le graphique
        $series = [];
        $labels = [];
        foreach ($topProduits as $produit) {
            $series[] = $produit->totalQuantite;
            $labels[] = $produit->nomProduit;
        }

        // Retourner le résultat sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des ventes: ' . $e->getMessage()], 500);
    }
}

public function topCategorieJournee(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;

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

    try {
        // Ajout du filtre de date
        $query = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'category_products.nomCategorie',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', '=', 1)
            ->where('commandes.etatDelete', '=', 0)
            ->where('distributions.idClient', '=', $idUser);

        if ($request->has('date_debut') && $request->has('date_fin')) {
            $query->whereBetween('commandes.created_at', [$request->dateDebut, $request->dateFin]);
        } else {
            $query->whereDate('commandes.created_at', '=', now()->toDateString());
        }

        $topCategories = $query
            ->groupBy('category_products.nomCategorie')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        // Préparer les données pour le graphique
        $series = [];
        $labels = [];
        foreach ($topCategories as $categorie) {
            $series[] = $categorie->totalQuantite;
            $labels[] = $categorie->nomCategorie;
        }

        // Retourner le résultat sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des ventes: ' . $e->getMessage()], 500);
    }
}
    
 
   public function topVentesMois(Request $request)
{
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

    $bearerToken = $request->header('Authorization');
    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $topProduitsQuery = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->select(
                'produits.nomProduit',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', '=', 1)
            ->where('distributions.idFournisseur', '=', $idUser);

        // Appliquer les filtres de date si fournis
        if (!empty($dateDebut) && !empty($dateFin)) {
            $topProduitsQuery->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        } elseif (!empty($dateDebut)) {
            $topProduitsQuery->whereDate('commandes.created_at', '>=', $dateDebut);
        } elseif (!empty($dateFin)) {
            $topProduitsQuery->whereDate('commandes.created_at', '<=', $dateFin);
        } else {
            // Par défaut, filtrer par le mois et l'année en cours
            $topProduitsQuery->whereMonth('commandes.created_at', '=', now()->month)
                ->whereYear('commandes.created_at', '=', now()->year);
        }

        $topProduits = $topProduitsQuery
            ->groupBy('produits.nomProduit')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        $series = [];
        $labels = [];
        foreach ($topProduits as $produit) {
            $series[] = $produit->totalQuantite;
            $labels[] = $produit->nomProduit;
        }

        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des ventes: ' . $e->getMessage()], 500);
    }
}

 public function topCategorieMois(Request $request)
{
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

    $bearerToken = $request->header('Authorization');
    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $topCategoriesQuery = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'category_products.nomCategorie',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', '=', 1)
            ->where('distributions.idFournisseur', '=', $idUser);

        // Appliquer les filtres de date si fournis
        if (!empty($dateDebut) && !empty($dateFin)) {
            $topCategoriesQuery->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        } elseif (!empty($dateDebut)) {
            $topCategoriesQuery->whereDate('commandes.created_at', '>=', $dateDebut);
        } elseif (!empty($dateFin)) {
            $topCategoriesQuery->whereDate('commandes.created_at', '<=', $dateFin);
        } else {
            $topCategoriesQuery->whereMonth('commandes.created_at', '=', now()->month)
                ->whereYear('commandes.created_at', '=', now()->year);
        }

        $topCategories = $topCategoriesQuery
            ->groupBy('category_products.nomCategorie')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        $series = [];
        $labels = [];
        foreach ($topCategories as $categorie) {
            $series[] = $categorie->totalQuantite;
            $labels[] = $categorie->nomCategorie;
        }

        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des catégories: ' . $e->getMessage()], 500);
    }
}


public function totalCommandePayer(Request $request)
{
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

    $bearerToken = $request->header('Authorization');
    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $totalCommandeQuery = DB::table('commandes')
            ->where('etatPaiement', '=', 1)
            ->where('branche', '=', $idUser);

        // Appliquer les filtres de date si fournis
        if (!empty($dateDebut) && !empty($dateFin)) {
            $totalCommandeQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
        } elseif (!empty($dateDebut)) {
            $totalCommandeQuery->whereDate('created_at', '>=', $dateDebut);
        } elseif (!empty($dateFin)) {
            $totalCommandeQuery->whereDate('created_at', '<=', $dateFin);
        } else {
            $totalCommandeQuery->whereMonth('created_at', '=', now()->month)
                ->whereYear('created_at', '=', now()->year);
        }

        $totalCommandes = $totalCommandeQuery->count();

        return response()->json([
            'status' => '00',
            'totalCommandes' => $totalCommandes,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération du total des commandes: ' . $e->getMessage()], 500);
    }
}



  public function totalCommandeNonPayer(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        $result = DB::table('distributions')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->select(
                'distributions.quantite',
                'produits.tarifRegulier',
                'produits.tarifPromo'
            )
            ->where('commandes.etatPaiement', '=', 0)
            ->where('commandes.etatDelete', '=', 0)
            ->where('distributions.idFournisseur', '=', $idUser);

        // Appliquer les filtres de date si fournis
        if (!empty($dateDebut) && !empty($dateFin)) {
            $result->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        } elseif (!empty($dateDebut)) {
            $result->whereDate('commandes.created_at', '>=', $dateDebut);
        } elseif (!empty($dateFin)) {
            $result->whereDate('commandes.created_at', '<=', $dateFin);
        } else {
            $result->whereMonth('commandes.created_at', '=', now()->month)
                   ->whereYear('commandes.created_at', '=', now()->year);
        }

        $result = $result->get();

        // Calculer le total des commandes non payées
        $totalCommandes = 0;
        foreach ($result as $item) {
            $tarif = $item->tarifPromo ? $item->tarifPromo : $item->tarifRegulier;
            $totalCommandes += $item->quantite * $tarif;
        }

        return response()->json([
            'status' => '00',
            'totalCommandes' => $totalCommandes,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}


public function totalClients(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        $query = DB::table('distributions')
            ->where('idFournisseur', '=', $idUser);

        // Appliquer les filtres de date si fournis
        if (!empty($dateDebut) && !empty($dateFin)) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        } elseif (!empty($dateDebut)) {
            $query->whereDate('created_at', '>=', $dateDebut);
        } elseif (!empty($dateFin)) {
            $query->whereDate('created_at', '<=', $dateFin);
        }

        $totalClients = $query->distinct('idClient')->count('idClient');

        return response()->json([
            'status' => '00',
            'totalClients' => $totalClients,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des clients: ' . $e->getMessage()], 500);
    }
}

    //=================================================================================================================================================================
    //=========================================================================================Entreprise========================================================================
    
public function montantTotalAchat(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date|after_or_equal:dateDebut',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        // Construire la requête de base
        $query = DB::table('commandes')
            ->where('etatDelete', '=', 0)
            ->whereIn('id', function ($query) use ($idUser) {
                $query->select('idCommande')
                    ->from('distributions')
                    ->where('idClient', '=', $idUser);
            });

        // Ajouter le filtrage par dates uniquement si les dates sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        }

        // Récupérer le nombre total de commandes et la somme des sous-totaux
        $result = $query->selectRaw('COUNT(*) as totalCommandes, SUM(sousTotal) as montantTotal')->first();

        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'totalCommandes' => $result->totalCommandes,
            'montantTotal' => $result->montantTotal,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}




public function montantPyAchat(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date|after_or_equal:dateDebut',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        // Construire la requête de base
        $query = DB::table('commandes')
            ->where('etatDelete', '=', 0)
            ->where('etatPaiement', '=', 1)
            ->whereIn('id', function ($query) use ($idUser) {
                $query->select('idCommande')
                    ->from('distributions')
                    ->where('idClient', '=', $idUser);
            });

        // Ajouter le filtrage par dates uniquement si les dates sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        }

        // Récupérer le nombre total de commandes et la somme des sous-totaux
        $result = $query->selectRaw('COUNT(*) as totalCommandes, SUM(sousTotal) as montantTotal')->first();

        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'totalCommandes' => $result->totalCommandes,
            'montantTotalPayer' => $result->montantTotal,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}



 public function montantNpyAchat(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date|after_or_equal:dateDebut',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        // Construire la requête de base
        $query = DB::table('commandes')
            ->where('etatPaiement', '=', 0)
            ->where('etatDelete', '=', 0)
            ->whereIn('id', function ($query) use ($idUser) {
                $query->select('idCommande')
                    ->from('distributions')
                    ->where('idClient', '=', $idUser);
            });

        // Ajouter le filtrage par dates uniquement si les dates sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        }

        // Récupérer le nombre total de commandes et la somme des sous-totaux
        $result = $query->selectRaw('COUNT(*) as totalCommandes, SUM(sousTotal) as montantTotal')->first();

        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'totalCommandes' => $result->totalCommandes,
            'montantTotalachatNonPayer' => $result->montantTotal,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
}




public function topEntrepriseAchatMois(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;
    $bearerToken = $request->header('Authorization');

    // Vérification du token dans l'en-tête
    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    // Extraction du token sans le préfixe 'Bearer '
    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    // Validation du token de l'utilisateur
    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $query = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->select(
                'produits.nomProduit',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', 1)
            ->where('commandes.etatDelete', 0)
            ->where('distributions.idClient', $idUser);

        // Ajout du filtre par dates si les valeurs sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        }

        $topProduits = $query
            ->groupBy('produits.nomProduit')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        // Préparation des données pour le graphique
        $series = $topProduits->pluck('totalQuantite');
        $labels = $topProduits->pluck('nomProduit');

        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des ventes: ' . $e->getMessage()], 500);
    }
}

public function topEntrepriseAchatCategorieMois(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;
    $bearerToken = $request->header('Authorization');

    // Vérification du token dans l'en-tête
    if (empty($bearerToken)) {
        return response()->json(['status' => '01', 'message' => 'Token vide'], 401);
    }

    // Extraction du token sans le préfixe 'Bearer '
    $token = str_replace('Bearer ', '', $bearerToken);
    $user = User::find($idUser);

    // Validation du token de l'utilisateur
    if (!$user || $user->tokenUser != $token) {
        return response()->json(['status' => '01', 'message' => 'Erreur de token'], 401);
    }

    try {
        $query = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'category_products.nomCategorie',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->where('commandes.etatPaiement', 1)
            ->where('commandes.etatDelete', 0)
            ->where('distributions.idClient', $idUser);

        // Ajout du filtre par dates si les valeurs sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('commandes.created_at', [$dateDebut, $dateFin]);
        }

        $topCategories = $query
            ->groupBy('category_products.nomCategorie')
            ->orderBy('totalQuantite', 'desc')
            ->limit(5)
            ->get();

        // Préparation des données pour le graphique
        $series = $topCategories->pluck('totalQuantite');
        $labels = $topCategories->pluck('nomCategorie');

        return response()->json([
            'status' => '00',
            'series' => $series,
            'labels' => $labels,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des ventes: ' . $e->getMessage()], 500);
    }
}

    
    public function NombreCommandeTotalAchat(Request $request)
{
    // Validation des entrées
    $request->validate([
        'idUser' => 'required|integer',
        'dateDebut' => 'nullable|date',
        'dateFin' => 'nullable|date|after_or_equal:dateDebut',
    ]);

    $idUser = $request->idUser;
    $dateDebut = $request->dateDebut;
    $dateFin = $request->dateFin;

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

    try {
        // Construire la requête de base
        $query = DB::table('commandes')
            ->where('etatDelete', '=', 0)
            ->whereIn('id', function ($query) use ($idUser) {
                $query->select('idCommande')
                    ->from('distributions')
                    ->where('idClient', '=', $idUser);
            });

        // Ajouter le filtrage par dates uniquement si les dates sont fournies
        if ($dateDebut && $dateFin) {
            $query->whereBetween('created_at', [$dateDebut, $dateFin]);
        }

        // Récupérer le nombre total de commandes et la somme des sous-totaux
        $result = $query->selectRaw('COUNT(*) as totalCommandes, SUM(sousTotal) as montantTotal')->first();

        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'status' => '00',
            'totalCommandes' => $result->totalCommandes,
        ], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
    }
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
