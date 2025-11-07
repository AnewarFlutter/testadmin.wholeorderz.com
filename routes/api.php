<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\GalerieController;
use App\Http\Controllers\Api\MesureController;
use App\Http\Controllers\Api\MarqueController;
use App\Http\Controllers\Api\ProductFournisseurController;
use App\Http\Controllers\Api\ProductEntrepriseController;
use App\Http\Controllers\Api\ConversationsController;
use App\Http\Controllers\Api\CoverControllers;
use App\Http\Controllers\Api\FavorisController;
use App\Http\Controllers\Api\PanierController;
use App\Http\Controllers\Api\InfoFounrnisseurController;
use App\Http\Controllers\Api\InfoEntrepriseController;
use App\Http\Controllers\Api\ProfileApiControllers;
use App\Http\Controllers\InformationFournisseurController;
use App\Http\Controllers\Api\StatistiqueInfoController;

use App\Models\InformationFournisseur;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'loginApi']);
Route::post('/register', [AuthController::class, 'registerApi']);
Route::get('/personne', [AuthController::class, 'personne']);
Route::get('/pays', [AuthController::class, 'paysApi']);
Route::post('/zone', [AuthController::class, 'GetZone']);

Route::post('/verify-otp', [AuthController::class, 'verifyOTP']);
Route::post('/resend-otp', [AuthController::class, 'resendOTP']);
Route::post('/resend-otp-reset-password', [AuthController::class, 'resendOTPResetPassword']);

Route::post('/information/entreprise', [AuthController::class, 'informationEntreprise']);
Route::post('/information/fournisseur', [AuthController::class, 'informationFournisseur']);
Route::get('/entreprise/categorie', [AuthController::class, 'entreprise_categorie']);
Route::get('/fournisseur/categorie', [AuthController::class, 'fournisseur_categorie']);
Route::post('/picture', [AuthController::class, 'pictureApi']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verifyOTP/resetPassword', [AuthController::class, 'verifyOTPResetPassword']);
Route::get('/users', [AuthController::class, 'getUsers']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/verification-token', [AuthController::class, 'verificationToken'])->name('verification.token');


//PRODUIT ROUTE
Route::group(['prefix' => 'produits'], function () {
    Route::get('/publier', [ProductFournisseurController::class, 'getProduitsPublierApi']);
    Route::get('/enregistrer', [ProductFournisseurController::class, 'getProduitsEnregistrerApi']);
    Route::post('/ajout', [ProductFournisseurController::class, 'ajouterProduitApi']);
    Route::get('/edit', [ProductFournisseurController::class, 'editProduitApi']);
    Route::put('/update', [ProductFournisseurController::class, 'updateProduitApi']);
    Route::put('/delete', [ProductFournisseurController::class, 'deleteProduitApi']);
    //Route de recuperation des Categorie Api
    Route::get('/categories', [CategoryController::class, 'categoryApi']);
    Route::get('/mesures', [MesureController::class, 'mesureApi']);
    Route::get('/marque', [MarqueController::class, 'marqueApi']);
    //Entreprise

    Route::get('/entreprise', [ProductEntrepriseController::class, 'getProduitsEntrepriseApi']);
    Route::post('/details', [ProductEntrepriseController::class, 'detailProduitEntrepriseApi']);
});



//GALERIE ROUTE
Route::group(['prefix' => 'galeries'], function () {
    Route::get('/utilisateur', [GalerieController::class, 'galerieApi']);
    Route::get('/wholeOder', [GalerieController::class, 'galerieWholeOder']);
    Route::post('/ajout', [GalerieController::class, 'ajouterGalerieApi']);
    Route::get('/edit', [GalerieController::class, 'editGalerieApi']);
    Route::post('/update', [GalerieController::class, 'updateGalerieApi']);
    Route::put('/delete', [GalerieController::class, 'deleteGalerieApi']);
    Route::post('/filtre/wholeOder', [CategoryController::class, 'filtreGalerieApiWholeOders']);
    Route::post('/filtre/fournisseur', [CategoryController::class, 'filtreGalerieApiFournsieur']);
    Route::get('/web', [GalerieController::class, 'galerieApiWeb']);
    
});


//Messagerie Interne route
Route::group(['prefix' => 'Conversations'], function () {

    Route::Post("/fournisseur", [ConversationsController::class, 'getConversationFournisseur']);
    Route::Post("/entreprise", [ConversationsController::class, 'getConversationEntreprise']);

    Route::Post("/showFournisseur", [ConversationsController::class, 'showFournisseur']);
    Route::Post("/showEntreprise", [ConversationsController::class, 'showEntreprise']);

    Route::Post("/storeFournisseur", [ConversationsController::class, 'storeFournisseur']);
    Route::Post("/storeEntreprise", [ConversationsController::class, 'storeEntreprise']);
});


Route::group(['prefix' => 'user'], function () {
    Route::post('/zone', [ProductEntrepriseController::class, 'getUserZone']);
    Route::post('/zone/produit', [ProductEntrepriseController::class, 'filitreProduitEntreprise']);


});

//Route Panier
Route::group(['prefix' => 'panier'], function () {
    Route::post('/entreprise', [PanierController::class, 'getProduitPanier']);
    Route::post('/ajouter', [PanierController::class, 'panierStore']);
    Route::get('/editer', [PanierController::class, 'edit']);
    Route::get('/modifier', [PanierController::class, 'update']);
    Route::delete('/supprimer', [PanierController::class, 'deletePanierApi']);
});


//Route Panier
Route::group(['prefix' => 'favoris'], function () {
    Route::post('/entreprise', [FavorisController::class, 'getProduitFavoris']);
    Route::post('/ajouter', [FavorisController::class, 'favoriStore']);
    Route::delete('/supprimer', [FavorisController::class, 'deleteFavoriApi']);
});


    Route::get('/profile', [ProfileApiControllers::class, 'index']);
    Route::post('/upProfile', [ProfileApiControllers::class, 'update']);
    Route::get('/covers', [CoverControllers::class, 'index']);
    Route::post('/upCover', [CoverControllers::class, 'update']);
    Route::get('/donnee', [CoverControllers::class, 'updateCoveDonnee']);
    Route::post('/tableCouverture', [CoverControllers::class, 'tableCouverture']);
    Route::post('/jourOuvrableDonnee', [CoverControllers::class, 'jourOuvrableDonnee']);
    Route::post('/updateLogo', [ProfileApiControllers::class, 'updateLogo']);
    

    
    



    Route::post('/commandes', [CommandeController::class, 'CommandeStore']);
    Route::get('/getCommandeEntreprise', [CommandeController::class, 'getCommandeEntreprise']);
    
    Route::post('/paiement', [CommandeController::class, 'Commande']);
    Route::get('fournisseur/commande', [CommandeController::class, 'getCommandesFournisseur']);
    Route::get('show/commande', [CommandeController::class, 'showDetailCommande']);
    Route::post('/status/commande', [CommandeController::class, 'statusCommande']);
    
    //Entreprise
     Route::get('entreprise/commande', [CommandeController::class, 'getCommandesEntreprise']);
     Route::get('detail/commande', [CommandeController::class, 'showDetailCommandeEntreprise']);
     Route::get('/commande/paytech', [CommandeController::class, 'CommandePayementPaytech']);
     
    
    
    

    Route::post('/kyckyv', [ProductFournisseurController::class, 'kyckyv']);
    Route::get('/satutsKycKyv', [ProductFournisseurController::class,'getStatut']);
    
    
    Route::get('/produitWeb', [ProductFournisseurController::class,'getProduitWebPublier']);
    Route::get('/produitWebEnregistrer', [ProductFournisseurController::class,'getProduitWebEnregistrer']);  
    Route::get('/produitAllWeb', [ProductFournisseurController::class,'getAllWebProduit']);
    Route::get('/produitPublierParginate', [ProductFournisseurController::class,'getProduitWebPublierParginate']);
    
    
    
    Route::post('/Entreprisekyckyv', [ProductEntrepriseController::class, 'kyckyv']);
    Route::get('/satutsEntrepriseKycKyv', [ProductEntrepriseController::class,'getStatut']);
    
    Route::get('/getNotation', [ProductEntrepriseController::class, 'getNotation']);
    Route::get('/postNotation', [ProductEntrepriseController::class, 'postNotation']);
    
    
   Route::get('/donnee/fournisseur', [InfoFounrnisseurController::class, 'getInfoFournisseur']);
   Route::get('/donnee/entreprise', [InfoEntrepriseController::class, 'getInfoEntrepriseController']);
   Route::get('/donnee/fournisseurprofile', [InfoFounrnisseurController::class, 'getInfoFournisseurProfile']);
   
    
    
    Route::group(['prefix' => 'fournisseurs'], function () {
        //Statistique
    Route::get('/totalVente', [StatistiqueInfoController::class, 'totalVente']);
    Route::get('/topVentesMois', [StatistiqueInfoController::class, 'topVentesMois']);
    Route::get('/topCategorieMois', [StatistiqueInfoController::class, 'topCategorieMois']);
    Route::get('/totalCommandePayer', [StatistiqueInfoController::class, 'totalCommandePayer']);
    Route::get('/totalCommandeNonPayer', [StatistiqueInfoController::class, 'totalCommandeNonPayer']);
    Route::get('/totalClients', [StatistiqueInfoController::class, 'totalClients']);
    Route::get('/totalProduits', [StatistiqueInfoController::class, 'totalProduits']);
    
    Route::get('/chiffreAffaireMensuel', [StatistiqueInfoController::class, 'chiffreAffaireMensuel']);


    Route::get('/topVentesJournee', [StatistiqueInfoController::class, 'topVentesJournee']);
    Route::get('/topCategorieJournee', [StatistiqueInfoController::class, 'topCategorieJournee']);
    
    });
    
    
        Route::group(['prefix' => 'entreprise'], function () {
        //Statistique
    Route::get('/montantToAchat', [StatistiqueInfoController::class, 'montantTotalAchat']);
    Route::get('/montantPyAchat', [StatistiqueInfoController::class, 'montantPyAchat']);
    Route::get('/montantNpyAchat', [StatistiqueInfoController::class, 'montantNpyAchat']);
    Route::get('/topCategorieAchatMois', [StatistiqueInfoController::class, 'topEntrepriseAchatCategorieMois']);
    Route::get('/topProduitAchatMois', [StatistiqueInfoController::class, 'topEntrepriseAchatMois']);
    Route::get('/NombreCommandeTotalAchat', [StatistiqueInfoController::class, 'NombreCommandeTotalAchat']);
    

    
    });
    
  
    
