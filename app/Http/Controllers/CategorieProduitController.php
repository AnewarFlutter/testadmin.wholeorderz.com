<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class CategorieProduitController extends Controller
{
    /**
     * Afficher la liste des ressources.
     */
    public function index()
    {
        $activeCategories=true;
        $activeCategoriesProduit=true;
        return view('Admin.Categorie.categorie',compact('activeCategories','activeCategoriesProduit'));
    }

    /**
     * Afficher le formulaire pour créer une nouvelle ressource.
     */
    public function create()
    {
        $result = DB::table('category_products')
            ->select(
                'category_products.id',
                'category_products.codeCategorie',
                'category_products.nomCategorie',
            )->get();

        return response()->json($result);
    }

    /**
     * Enregistrer une ressource nouvellement créée dans le stockage.
     */
    public function store(Request $request)
    {
        $category = new CategoryProduct();
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $codeCategorie = 'CAT-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $category->codeCategorie = $codeCategorie;
            $category->nomCategorie = $request->input('nomCategorie');
            // Convertir en chaîne de caractères

            $category->save();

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
        $ProductCategory = CategoryProduct::find($id);
        return response()->json([
            'status' => 200,
            'ProductCategory' => $ProductCategory,
        ]);
    }

    /**
     * Mettre à jour la ressource spécifiée dans le stockage.
     */
    public function update(Request $request)
    {
        $category_id = $request->input('id');
        $category = CategoryProduct::find($category_id);
        try {
            $codeCategorie = 'CAT-' . strtoupper(uniqid()); // Exemple de génération d'un code unique
            $category->codeCategorie = $codeCategorie;
            $category->nomCategorie = $request->input('nomCategorie');
            // Convertir en chaîne de caractères

            $category->update();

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
        $data_id = $request->input('deleteCategorie');
       
        $data = CategoryProduct::find($data_id);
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

