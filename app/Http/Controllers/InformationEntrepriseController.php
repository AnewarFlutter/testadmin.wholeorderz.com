<?php

namespace App\Http\Controllers;

use App\Models\InformationEntreprise;
use App\Mail\AutorisationAccesMail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class InformationEntrepriseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeInformations=true;
        $activeInformationsEntreprise=true;
        
        return view('Admin.InformationEntreprise.InformationEntreprise',compact('activeInformations','activeInformationsEntreprise'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $result = DB::table('users')
        ->leftJoin('pictures', 'users.id', '=', 'pictures.idUser')
        ->join('information_entreprises', 'users.id', '=', 'information_entreprises.idUser')
        ->join('entreprise_cats', 'information_entreprises.idEntrepriseCategorie', '=', 'entreprise_cats.id')
        ->select(
           'users.id',
                'users.name',
                'users.first_name',
                'users.email',
                'users.matricule',
                'users.autorisationAcces',
                'pictures.logo',
                'pictures.pictureProfil',
                'information_entreprises.nomCommercial',
                'information_entreprises.nomPays',
                'information_entreprises.nomEntreprise',
                DB::raw("
                CASE
                    WHEN information_entreprises.statusDemande = 0 THEN 'en cours'
                    WHEN information_entreprises.statusDemande = 1 THEN 'valider'
                    WHEN information_entreprises.statusDemande = 2 THEN 'rejectée'
                    ELSE 'Pas demande KYC'
                END as statusDemande
            "),
                'information_entreprises.codePays',
                'information_entreprises.telephone',
                'information_entreprises.adresse',
                'information_entreprises.carteNationnale',
                'information_entreprises.papierEntreprise',
                'information_entreprises.created_at',
                'entreprise_cats.entreprise_categorie',
        )
        ->where('users.role','=','2')
        ->orderBy('information_entreprises.id', 'desc')
        ->get();


    return response()->json($result);
    }
    /**
     * Store a newly created resource in storage.
     */


     public function countEntrepriseEnCours()
     {
         $count = DB::table('information_entreprises')
        // Filtrer les commandes en cours de paiement
             ->count(); // Compter le nombre de résultats

         return response()->json(['count' => $count]);
     }
     public function store(Request $request)
    {
        try {
            $checkId = $request->actif;
            $infoId = $request->id;

            $info =InformationEntreprise::where('idUser', $infoId)->first();
            if (!$info) {
                Alert::error('status', 'Information entreprise non trouvée.');
                return redirect()->back()->withInput();
            }

            $info->statusDemande = $checkId;

            $info->save();
            return response()->json(['status' => '00', 'message' => 'Demande validée'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
        }


    }
    
    public function autorisationAccesEntreprise(Request $request)
    {
        try {
            $checkId = $request->actif;
            $infoId = $request->id;

            $info =User::where('id', $infoId)->first();
            if (!$info) {
                Alert::error('status', 'Information entreprise non trouvée.');
                return redirect()->back()->withInput();
            }
    
            $info->autorisationAcces = $checkId;
            if($checkId == '1'){
                  $details = [
            'name' => $info->name,
            'first_name' => $info->first_name
             ];
             // Envoyer un email à l'utilisateur après approbation
               Mail::to($info->email)->send(new AutorisationAccesMail($details));
            }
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
