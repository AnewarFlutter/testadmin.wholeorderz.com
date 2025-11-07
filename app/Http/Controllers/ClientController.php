<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $activeClientProfile=true;
        $activeServiceClient=true;
        return view('Admin.CompteClient.CompteClient',compact('activeClientProfile','activeServiceClient'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
      public function create()
    {
        $result = DB::table('users')
            ->select(
                'users.id',
                'users.name',
                'users.first_name',
                'users.email',
                'users.role',
                DB::raw("CASE 
                            WHEN users.role = 1 THEN 'Fournisseur' 
                            WHEN users.role = 2 THEN 'Entreprise' 
                            ELSE 'Autre' 
                        END AS role_description"),
                DB::raw("LPAD('*', 14, '*') AS password")
            )
            ->where('role', '!=', 3) // Exclure les utilisateurs avec le rôle 3
           ->orderBy('id', 'desc') 
            ->get();
    
        return response()->json($result);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


 


    


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
        public function edit(string $id)
    {
        $user = User::find($id); // Remplacer la virgule par un point-virgule
    
        return response()->json([
            'status' => 200,
            'User' => $user,
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     
     
   
    
     public function update(Request $request){
         
         $user = User::find($request->input('id'));
      
        if ($user) {
            // Vérification du mot de passe actuel
            if ($request->input('confirmation_password') == $request->input('password')) {
                try {
                    $user->password = Hash::make($request->input('password'));
                    $user->save();

                    Alert::success('Success', 'Password updated successfully.');
                    return redirect()->back();
                } catch (Exception $e) {
                    Alert::error('Error', 'An error occurred. Please try again later.');
                    return redirect()->back();
                }
            } else {
                Alert::warning('Warning', 'Current password is incorrect.');
                return redirect()->back();
            }
        } else {
            Alert::warning('Warning', 'User not found.');
            return redirect()->back();
        }
    
     }
        /**
         * Remove the specified resource from storage.
         *
         * @param  int  $id
         * @return \Illuminate\Http\Response
      
         */
         
         
         
         

  public function destroy(Request $request)
{
    $data_id = $request->input('deleteClient');
    $user = User::find($data_id);

    if (!$user) {
        Alert::error('Utilisateur introuvable', 'Erreur de suppression');
        return back();
    }

    try {
        DB::beginTransaction(); // Démarrer une transaction

        // Vérifier le rôle de l'utilisateur
        if ($user->role == 1) { // Si c'est un fournisseur
            // Supprimer les enregistrements associés dans la table autre_categorie_fourniseurs
            DB::table('autre_categorie_fourniseurs')
                ->where('idUser', $user->id)
                ->delete();

            // Supprimer les enregistrements associés dans la table information_fournisseurs
            DB::table('information_fournisseurs')
                ->where('idUser', $user->id)
                ->delete();
        } elseif ($user->role == 2) { // Si c'est une entreprise
            // Supprimer les enregistrements associés dans la table information_entreprises
            DB::table('information_entreprises')
                ->where('idUser', $user->id)
                ->delete();
        }

        // Supprimer l'utilisateur de la table users
        $user->delete();

        DB::commit(); // Valider la transaction

        Alert::success('Compte supprimé avec succès', 'Opération réussie');
        return back();
    } catch (\Exception $exception) {
        DB::rollBack(); // Annuler la transaction en cas d'erreur
        Alert::error('Une erreur s\'est produite', 'Veuillez réessayer plus tard');
        return back();
    }
}

    
    }










