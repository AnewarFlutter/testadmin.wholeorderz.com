<?php

namespace App\Http\Controllers;

use App\Models\EntrepriseCat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class EntrepriseCatController extends Controller
{
    public function index()
    {
      $activeCategories=true;
       $activeCategoriesEntreprise=true;
        return view('Admin.Entreprise.entreprise',compact('activeCategories','activeCategoriesEntreprise'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $result = DB::table('entreprise_cats')
            ->select(
                'entreprise_cats.id',
                'entreprise_cats.codeEntreprise',
                'entreprise_cats.entreprise_categorie',
            )->get();

        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $Entreprise = new EntrepriseCat();
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeEntreprise = 'ENT-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $Entreprise->codeEntreprise = $codeEntreprise;
            $Entreprise->entreprise_categorie = $request->input('entreprise_categorie');
            // Convertir en chaîne de caractères
            $Entreprise->save();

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
        $Entreprise = EntrepriseCat::find($id);
        return response()->json([
            'status' => 200,
            'Entreprise' => $Entreprise,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request)
    {
        $Entreprise_id = $request->input('id');
        $Entreprise = EntrepriseCat::find($Entreprise_id);
        try {
            $codeEntreprise = 'ENT-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $Entreprise->codeEntreprise = $codeEntreprise;
            $Entreprise->entreprise_categorie = $request->input('entreprise_categorie');
            // Convertir en chaîne de caractères
            $Entreprise->update();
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
        $data_id = $request->input('deleteEntreprise');
        $data = EntrepriseCat::find($data_id);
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
