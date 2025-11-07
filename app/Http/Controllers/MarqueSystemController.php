<?php

namespace App\Http\Controllers;

use App\Models\Marque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class MarqueSystemController extends Controller
{
    /**
     * Afficher la liste des ressources.
     */
    public function index()
    {
        $activeCategories = true;
        $activeCategoriesMarque = true;
        return view('Admin.Marque.marque', compact('activeCategories', 'activeCategoriesMarque'));
    }

    /**
     * Afficher le formulaire pour créer une nouvelle ressource.
     */
    public function create()
    {
        $result = DB::table('marques')
            ->select(
                'marques.id',
                'marques.codeMarque',
                'marques.nomMarque',
            )->get();
        return response()->json($result);
    }

    /**
     * Enregistrer une ressource nouvellement créée dans le stockage.
     */
    public function store(Request $request)
    {
        $marque = new Marque();
        try {
            // Générer automatiquement un code de marque
            $codeMarque = 'MAR-' . strtoupper(uniqid());
            $marque->codeMarque = $codeMarque;
            $marque->nomMarque = $request->input('nomMarque');
            $marque->save();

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
        $marque = Marque::find($id);
        return response()->json([
            'status' => 200,
            'marque' => $marque,
        ]);
    }

    /**
     * Mettre à jour la ressource spécifiée dans le stockage.
     */
    public function update(Request $request)
    {
        $marque_id = $request->input('id');
        //dd($marque_id);
        $marque = Marque::find($marque_id);
        try {
            // Générer automatiquement un code de marque
            $codeMarque = 'MAR-' . strtoupper(uniqid());
            $marque->codeMarque = $codeMarque;
            $marque->nomMarque = $request->input('nomMarque');
            $marque->update();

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
        $data_id = $request->input('deleteMarque');
        $data = Marque::find($data_id);
        try {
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
