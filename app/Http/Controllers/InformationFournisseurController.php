<?php

namespace App\Http\Controllers;

use App\Models\InformationFournisseur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Mail\AutorisationAccesMail;
use Illuminate\Support\Facades\Mail;

use RealRashid\SweetAlert\Facades\Alert;

class InformationFournisseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $activeInformations=true;
         $activeInformationsFounrisseur=true;
        return view('Admin.InformationFournisseur.InformationFournisseur',compact('activeInformations','activeInformationsFounrisseur'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $result = DB::table('users')
            ->leftJoin('pictures', 'users.id', '=', 'pictures.idUser')
            ->join('information_fournisseurs', 'users.id', '=', 'information_fournisseurs.idUser')
            ->join('fournisseur_cats', 'information_fournisseurs.idFournissseurCategorie', '=', 'fournisseur_cats.id')
            ->join('zones', 'information_fournisseurs.idZone', '=', 'zones.id')
            ->select(
                'users.id',
                'users.name',
                'users.first_name',
                'users.email',
                'users.matricule',
                'users.autorisationAcces',
                'pictures.logo',
                'pictures.pictureProfil',
                'information_fournisseurs.nomCommercial',
                DB::raw("
                    CASE
                        WHEN information_fournisseurs.statusDemande = 0 THEN 'en cours'
                        WHEN information_fournisseurs.statusDemande = 1 THEN 'valider'
                        WHEN information_fournisseurs.statusDemande = 2 THEN 'rejectée'
                        ELSE 'Pas demande KYC'
                    END as statusDemande
                "),
                'information_fournisseurs.nomPays',
                'information_fournisseurs.nomFournisseur',
                'information_fournisseurs.codePays',
                'information_fournisseurs.telephone',
                'information_fournisseurs.adresse',
                'information_fournisseurs.idZone',
                'information_fournisseurs.carteNationnale',
                'information_fournisseurs.papierEntreprise',
                'information_fournisseurs.idFournissseurCategorie',
                'fournisseur_cats.fournisseur_categorie',
                'fournisseur_cats.created_at',
                'zones.nomZone',
                'zones.codePays as zoneCodePays',
                
            )
            ->where('users.role', '=', '1')
            ->orderBy('information_fournisseurs.id', 'desc')
            ->get();
   //dd($result);
        return response()->json($result);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $checkId = $request->actif;
            $infoId = $request->id;

            $info =InformationFournisseur::where('idUser', $infoId)->first();
            if (!$info) {
                Alert::error('status', 'Information fournisseur non trouvée.');
                return redirect()->back()->withInput();
            }

            $info->statusDemande = $checkId;

            $info->save();
            return response()->json(['status' => '00', 'message' => 'Demande validée'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => '01', 'message' => 'Erreur lors de la récupération des commandes: ' . $e->getMessage()], 500);
        }


    }

     public function autorisationAccesFournisseur(Request $request)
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
    
    public function countFournisseurEnCours()
    {
        $count = DB::table('information_fournisseurs')
       // Filtrer les commandes en cours de paiement
            ->count(); // Compter le nombre de résultats

        return response()->json(['count' => $count]);
    }

    public function countKycEnCours()
    {
        $count = DB::table('information_fournisseurs')
            ->where('statusDemande', 0) // Filtrer les commandes en cours de paiement
            ->count(); // Compter le nombre de résultats

        return response()->json(['count' => $count]);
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
