<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use App\Models\Galerie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalerieSystemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category=CategoryProduct::all();
        $activeGalerie=true;
        return view ('Admin.Galerie.galerie',compact('category','activeGalerie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $result = DB::table('galeries')
        ->select('galeries.id',
                 'galeries.idUser',
                 'galeries.nomImage',
                 'galeries.idCategorieProduit',
                 'galeries.galerieImage',
                 'galeries.created_at',
                 'galeries.updated_at',
                 'category_products.nomCategorie')
        ->where('galeries.etatImportationImage', '=', '0')
        ->join('category_products', 'galeries.idCategorieProduit', '=', 'category_products.id')
        ->get();
       return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Créer une nouvelle instance de Galerie avec les données de la requête
            $galerie = new Galerie();
            $galerie->idCategorieProduit = $request->input('idCategorieProduit');
            $galerie->nomImage = $request->input('nomImage');
            if ($request->hasFile('galerieImage')) {
                $file = $request->file('galerieImage');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move('galerieImage/', $filename);
                $galerie->galerieImage = $filename;
            }
            $galerie->etatImportationImage = '0';
            // Enregistrer la galerie dans la base de données

          //  dd($galerie);
            $galerie->save();


            return back()->with('status', 'Add successfully.');

        } catch (\Illuminate\Database\QueryException $exception) {
            return back()->with('warning-status', 'Please complete all fields');
        } catch (\Exception $e) {
            return back()->with('error-status', 'An error has occurred. Please try again later.');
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
    public function edit(string $id)
    {
        $Gallery = Galerie::find($id);
        return response()->json([
            'status' => 200,
            'Gallery' => $Gallery,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $galerie_id = $request->input('id');
            $galerie = Galerie::find($galerie_id);

            // Supprimer l'image existante si elle existe dans le dossier public
            if ($galerie->galerieImage) {
                $existingImagePath = public_path('galerieImage/' . $galerie->galerieImage);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }

            // Mettre à jour les propriétés de la galerie
            $galerie->idCategorieProduit = $request->input('idCategorieProduit');
            $galerie->nomImage = $request->input('nomImage');
            if ($request->hasFile('galerieImage')) {
                $file = $request->file('galerieImage');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move('galerieImage/', $filename);
                $galerie->galerieImage = $filename;
            }
            $galerie->etatImportationImage ='0';
            $galerie->update();

            return back()->with('status', 'Image update successfully.');

        } catch (\Illuminate\Database\QueryException $exception) {
            return back()->with('warning-status', 'Please complete all fields');
        } catch (\Exception $e) {
            return back()->with('error-status', 'An error has occurred. Please try again later.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Request $request)
    {
        $data_id = $request->input('deleteGallery');
        $data = Galerie::find($data_id);
        try {
            // Delete entry from the database
            $data->delete();

            return back()->with('status', 'Image deleted successfully.');
        } catch (\Illuminate\Database\QueryException $exception) {
            return back()->with('error-status', 'An error has occurred. Please try again later.');
        }
    }
}
