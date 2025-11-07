<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Panier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeCommande=true;
        return view('Admin.Commande.Commande',compact('activeCommande'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $result = DB::table('commandes')
        ->select(
            'commandes.id',
            'commandes.codeCommande',
            'commandes.branche',
            'commandes.adresseBranche',
            'commandes.codePanier',
            'commandes.dateLivraison',
            'commandes.commentaire',
            'commandes.moyenPaiement',
            'commandes.nombreArticle',
            'commandes.sousTotal',
            'commandes.created_at',
            'commandes.etatDelete',
            'commandes.total',
            DB::raw('CASE WHEN commandes.etatPaiement = 1 THEN "Payée" WHEN commandes.etatPaiement IS NULL THEN "0" ELSE "en cours" END AS etatPaiement')
        )
        ->where('commandes.etatDelete', '=', 0) // Ajout de la condition where
        ->where('commandes.etatPaiement', '!=', '')
        ->orderBy('commandes.id', 'desc') // Tri par id décroissant
        ->get();

    return response()->json($result);
}



    public function countCommandesEnCours()
    {
        $count = DB::table('commandes')
            ->where('etatPaiement', 0) // Filtrer les commandes en cours de paiement
            ->where('commandes.etatDelete', '=', 0) // Ajout de la condition where
            ->count(); // Compter le nombre de résultats

        return response()->json(['count' => $count]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $checkId = $request->actif;
            $infoId = $request->id;

            $info =Commande::where('id', $infoId)->first();
            if (!$info) {
                return response()->json(['status' => '00', 'message' => 'Commande n\'exite pas'], 401);
            }

            $info->etatPaiement = $checkId;
           
            $info->save();
            return response()->json(['status' => '00', 'message' => 'Demande validée'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
        }


    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Appel de la fonction details en passant $id en paramètre
        $paniers = DB::table('paniers')
            ->join('produits', 'paniers.idProduit', '=', 'produits.id')
            ->join('information_entreprises', 'paniers.idUserEntreprise', '=', 'information_entreprises.idUser')
            ->select(
                'paniers.id',
                'paniers.codePanier',
                'paniers.idProduit',
                'paniers.idUserEntreprise',
                'information_entreprises.nomCommercial as nomEntreprise',
                'information_entreprises.telephone',
                'produits.nomProduit',
                'paniers.quantite',
                'paniers.nomCommercial',
                'paniers.status',
                'paniers.created_at',
                'paniers.updated_at'
            )
            ->where('paniers.codePanier', '=', $id)
            ->get();

        // Retourner la vue avec les données récupérées
        return view('Admin.Commande.details', ['paniers' => $paniers]);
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
    public function destroy(Request $request)
    {
        $data_id = $request->input('deleteCommande');
        $data = Commande::find($data_id);
        try {
             $data->etatDelete ="1";
            // Delete entry from the database
            $data->save();

            Alert::success('status', 'Suppression réussi.');
            return redirect()->back()->withInput();
        } catch (\Illuminate\Database\QueryException $exception) {
            Alert::warning('status', 'Veuillez compléter tous les champs.' . $exception->getMessage());
            return redirect()->back()->withInput();
        } catch (\Exception $e) {
            Alert::error('status', 'Une erreur s\'est produite. Veuillez réessayer plus tard.');
            return redirect()->back()->withInput();
        }
    }
}
