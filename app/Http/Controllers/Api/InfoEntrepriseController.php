<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InfoEntrepriseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }


public function getInfoEntrepriseController(Request $request)
{
    try {
        // Validation des entrées
        $request->validate([
            'idUser' => 'required|integer',
        ]);

        $idUser = $request->idUser;

        // Récupération du token depuis le header Authorization
        $bearerToken = $request->header('Authorization');

        if (empty($bearerToken)) {
            return response()->json(['status' => '01', 'message' => 'Token manquant'], 401);
        }

        // Enlever le préfixe 'Bearer ' pour obtenir le token
        $token = str_replace('Bearer ', '', $bearerToken);

        // Récupération de l'utilisateur
        $user = User::find($idUser);

        if (!$user || $user->tokenUser !== $token) {
            return response()->json(['status' => '01', 'message' => 'Token invalide ou utilisateur introuvable'], 401);
        }

        // Récupération des informations de l'entreprise
        $entreprise = DB::table('information_entreprises')
            ->select(
                'information_entreprises.nomCommercial',
                'information_entreprises.telephone',
                'information_entreprises.adresse'
            )
            ->where('information_entreprises.idUser', '=', $idUser)
            ->first();

        // Vérifier si l'entreprise existe
        if (!$entreprise) {
            return response()->json(['status' => '01', 'message' => 'Entreprise non trouvée'], 404);
        }

        // Réponse en cas de succès
        return response()->json(['status' => '00', 'Information_entreprise' => $entreprise], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['status' => '01', 'message' => 'Validation échouée', 'erreurs' => $e->errors()], 400);
    } catch (\Exception $e) {
        return response()->json(['status' => '01', 'message' => 'Erreur interne : ' . $e->getMessage()], 500);
    }
}



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
