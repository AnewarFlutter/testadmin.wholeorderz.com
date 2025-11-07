<?php

namespace App\Http\Controllers;

use App\Models\Pays;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $regions = Pays::all();
        $activeTerritoires=true;
       $activeTerritoiresRegion=true;
      return view('Admin.Regions.region',compact('regions','activeTerritoires','activeTerritoiresRegion'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $result = DB::table('zones')
            ->join('pays', 'zones.codePays', '=', 'pays.codePays')
            ->select(
                'zones.id',
                'zones.nomZone',
                'pays.nomPays'
            )
          
            ->get();

        return response()->json($result);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $regions = new Zone();
        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $regions->codePays = $request->input('codePays');
            $regions->nomZone = $request->input('nomZone');
            // Convertir en chaîne de caractères
            $regions->save();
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
    public function edit(string $id)
    {
        $regions = DB::table('zones')
            ->join('pays', 'zones.codePays', '=', 'pays.codePays')
            ->select(
                'zones.id',
                'zones.nomZone',
                'pays.nomPays',
                'zones.codePays'
            )
            ->where('zones.id', '=', $id)
            ->get();
        return response()->json([
            'status' => 200,
            'Regions' => $regions,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $regions_id = $request->input('id');
        $regions = Zone::find($regions_id);

        try {
            // Générer automatiquement un code de catégorie (vous devez définir comment il est généré)
            $regions->codePays = $request->input('codePays');
            $regions->nomZone = $request->input('nomZone');
            // Convertir en chaîne de caractères
         
            $regions->save();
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
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $data_id = $request->input('deleteRegion');
        $data = zone::find($data_id);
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
