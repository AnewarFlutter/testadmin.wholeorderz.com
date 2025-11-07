<?php

namespace App\Http\Controllers;

use App\Models\Mesure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class MesureSystemController extends Controller
{
    /**
     * Afficher la liste des ressources.
     */
    public function index()
    {
        $activeCategories=true;
        $activeCategoriesMesure=true;
        return view('Admin.Mesure.mesure',compact('activeCategories','activeCategoriesMesure'));
    }

    /**
     * Afficher le formulaire pour créer une nouvelle ressource.
     */
    public function create()
    {
        $result = DB::table('mesures')
            ->select(
                'mesures.id',
                'mesures.codeMesure',
                'mesures.nomMesure',
            )->get();
        return response()->json($result);
    }

    /**
     * Enregistrer une ressource nouvellement créée dans le stockage.
     */
    public function store(Request $request)
    {
        $mesure = new Mesure();
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeMesure = 'MES-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $mesure->codeMesure = $codeMesure;
            $mesure->nomMesure = $request->input('nomMesure');
            // Convertir en chaîne de caractères
            $mesure->save();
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
     * Afficher la ressource spécifiée.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Afficher le formulaire pour éditer la ressource spécifiée.
     */
    public function edit($id)
    {
        $Measurement = Mesure::find($id);
        return response()->json([
            'status' => 200,
            'Measurement' => $Measurement,
        ]);
    }

    /**
     * Mettre à jour la ressource spécifiée dans le stockage.
     */
    public function update(Request $request)
    {
        $mesure_id = $request->input('id');
        $mesure = Mesure::find($mesure_id);
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeMesure = 'MES-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $mesure->codeMesure = $codeMesure;
            $mesure->nomMesure = $request->input('nomMesure');
            // Convertir en chaîne de caractères
            $mesure->update();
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
     * Supprimer la ressource spécifiée du stockage.
     */
    public function destroy(Request $request)
    {
        $data_id = $request->input('deleteMesure');
        $data = Mesure::find($data_id);
        try {
            // Supprimer l'entrée de la base de données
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

