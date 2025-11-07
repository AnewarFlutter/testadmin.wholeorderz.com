<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Produits;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $restaurant = User::where('role', '1')->count();
        $fournisseur = User::where('role', '2')->count();
        $admin = User::where('role', '3')->count();
        $produits = Produits::count();
        $activeDashboard=true;
        return view('Admin.dashboard',compact('restaurant','fournisseur','admin','activeDashboard','produits'));
    }
    
    
    
    
    
    public function topProduitVentesMois(Request $request)
 {
  

    try {
        // Récupérer les produits les plus vendus du mois en cours pour tous les utilisateurs
        $topProduits = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->select(
                'produits.nomProduit',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->whereMonth('commandes.created_at', '=', now()->month)
            ->whereYear('commandes.created_at', '=', now()->year)
            ->where('commandes.etatPaiement', '=', 1) // Commandes payées uniquement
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


public function topCategorieMois(Request $request)
{
    
    try {
        // Récupérer les catégories les plus vendues du mois en cours
        $topCategories = DB::table('distributions')
            ->join('produits', 'distributions.idProduit', '=', 'produits.id')
            ->join('commandes', 'distributions.idCommande', '=', 'commandes.id')
            ->join('category_products', 'produits.idCategorieProduit', '=', 'category_products.id')
            ->select(
                'category_products.nomCategorie',
                DB::raw('SUM(distributions.quantite) as totalQuantite')
            )
            ->whereMonth('commandes.created_at', '=', now()->month)
            ->whereYear('commandes.created_at', '=', now()->year)
            ->where('commandes.etatPaiement', '=', 1) // Commandes payées uniquement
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


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
