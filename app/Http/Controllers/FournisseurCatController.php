<?php

namespace App\Http\Controllers;

use App\Models\FournisseurCat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class FournisseurCatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $activeCategories=true;
       $activeCategoriesFournisseur=true;
        return view('Admin.Fournisseur.fournisseur',compact('activeCategories','activeCategoriesFournisseur'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $result = DB::table('fournisseur_cats')
            ->select(
                'fournisseur_cats.id',
                'fournisseur_cats.codeFournisseur',
                'fournisseur_cats.fournisseur_categorie',
            )->get();

        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fournisseur = new FournisseurCat();
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeFournisseur = 'FOU-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $fournisseur->codeFournisseur = $codeFournisseur;
            $fournisseur->fournisseur_categorie = $request->input('fournisseur_categorie');
            // Convertir en chaîne de caractères
            $fournisseur->save();

            Alert::success('status', 'Ajout réussi.');
            return redirect()->back()->withInput();
        } catch (\Illuminate\Database\QueryException $exception) {
            Alert::warning('status', 'Veuillez compléter tous les champs.' . $exception->getMessage());
            return redirect()->back()->withInput();
        } catch (\Exception $e) {
            Alert::error('status', 'Une erreur s\'est produite. Veuillez réessayer plus tard.');
            return redirect()->back()->withInput();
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
    public function edit($id)
    {
        $Fournisseur = FournisseurCat::find($id);
        return response()->json([
            'status' => 200,
            'Fournisseur' => $Fournisseur,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request)
    {
        $Category_id = $request->input('id');
        $fournisseur = FournisseurCat::find($Category_id);
        try {

            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeFournisseur = 'FOU-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $fournisseur->codeFournisseur = $codeFournisseur;
            $fournisseur->fournisseur_categorie = $request->input('fournisseur_categorie');
            $fournisseur->update();


            Alert::success('status', 'Mise à jour réussie.');
            return redirect()->back()->withInput();
        } catch (\Illuminate\Database\QueryException $exception) {
            Alert::warning('status', 'Veuillez compléter tous les champs.' . $exception->getMessage());
            return redirect()->back()->withInput();
        } catch (\Exception $e) {
            Alert::error('status', 'Une erreur s\'est produite. Veuillez réessayer plus tard.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $data_id = $request->input('deleteFournisseur');
        $data = FournisseurCat::find($data_id);



        try {
            // Delete entry from the database
            $data->delete();

            Alert::success('status', 'Supprimé avec succès.');
            return redirect()->back()->withInput();
       } catch (\Illuminate\Database\QueryException $exception) {
         Alert::warning('status', 'Veuillez compléter tous les champs.');
         return redirect()->back()->withInput();
       } catch (\Exception $e) {
         Alert::error('status', 'Une erreur s\'est produite. Veuillez réessayer plus tard.');
         return redirect()->back()->withInput();
       }
    }
}
