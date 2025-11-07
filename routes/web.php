<?php

use App\Http\Controllers\CategorieProduitController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\EntrepriseCatController;

use App\Http\Controllers\FournisseurCatController;
use App\Http\Controllers\GalerieSystemController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MesureSystemController;
use App\Http\Controllers\MarqueSystemController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\UnderController;
use App\Models\EntrepriseCat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\InformationEntrepriseController;
use App\Http\Controllers\InformationFournisseurController;
use App\Http\Controllers\RegionController;
use App\Models\InformationFournisseur;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});



Route::middleware(['auth', 'verified'])->group(function () {
    // Route Dashboard
    Route::resource('/home', HomeController::class);
    Route::get('/topVentesMois', [HomeController::class, 'topProduitVentesMois'])->name('topProduitVentesMois.count');
    Route::get('/topCategorieMois', [HomeController::class, 'topCategorieMois'])->name('topCategorieMois.count');

    // Route Two-factor authentication
    Route::resource('two-factor-authentication', TwoFactorController::class);

    // Route Create under - users
    Route::resource('/Gestion+Utilisateurs', UnderController::class);
    Route::get('/Gestion+utilisateur/edit/{id}', [UnderController::class, 'edit'])->name('under.edit');
    Route::put("/update+utilisateur", [UnderController::class, 'update'])->name('update-under');
    Route::delete("/delete+utilisateur", [UnderController::class, 'destroy'])->name('delete-under');

    // Route profil
    Route::resource("/Gestion+Profil",ProfileController::class);
    Route::put('/Profil', [ProfileController::class, 'update'])->name('update-profile');
    Route::put('/User/Profil', [ProfileController::class, 'userInformation'])->name('user-profile-information.update');
    Route::put('/Password', [ProfileController::class, 'updatePassword'])->name('user-password.update');







    // Route pour afficher la page de compte du client (anciennement profil)
    Route::get('/client/account', [ClientController::class, 'index'])->name('account.client');
    
    // Route pour récupérer la liste des utilisateurs (en excluant ceux avec le rôle 3)
    Route::get('/client/users', [ClientController::class, 'create'])->name('users.list.client');
    
    // Route pour afficher un utilisateur pour modification
    Route::get('/client/edit/{id}', [ClientController::class, 'edit'])->name('edit.client');
    
    // Route pour mettre à jour les informations d'un utilisateur
    Route::put('/client/update', [ClientController::class, 'update'])->name('update.client');
    
    // Route pour supprimer un utilisateur
    Route::delete('/client/delete', [ClientController::class, 'destroy'])->name('delete.client');



    Route::resource('/Gestion+Country', CountryController::class);
    Route::get('/Gestion+Country/edit/{id}', [CountryController::class, 'edit'])->name('gestionCountry.edit');
    Route::put('/update+Country', [CountryController::class, 'update'])->name('update-Country');
    Route::delete("/delete+Country", [CountryController::class, 'destroy'])->name('delete-Country');

    Route::resource('/Gestion+Region', RegionController::class);
    Route::get('/Gestion+Region/edit/{id}', [RegionController::class, 'edit'])->name('gestionRegion.edit');
    Route::put('/update+Region', [RegionController::class, 'update'])->name('update-Region');
    Route::delete("/delete+Region", [RegionController::class, 'destroy'])->name('delete-Region');

    //Entreprise
      Route::resource('/Categorie+Entreprise', EntrepriseCatController::class);
      Route::get('/Categorie+Entreprise/edit/{id}', [EntrepriseCatController::class, 'edit'])->name('gestionEntreprise.edit');
      Route::put('/update+Entreprise', [EntrepriseCatController::class, 'update'])->name('update-Entreprise');
      Route::delete("/delete+Entreprise", [EntrepriseCatController::class, 'destroy'])->name('delete-Entreprise');

   //Fournisseur
      Route::resource('/Categorie+Fournisseur', FournisseurCatController::class);
      Route::get('/Categorie+Fournisseur/edit/{id}', [FournisseurCatController::class, 'edit'])->name('gestionFournisseur.edit');
      Route::put('/update+Fournisseur', [FournisseurCatController::class, 'update'])->name('update-Fournisseur');
      Route::delete('/delete+Fournisseur', [FournisseurCatController::class, 'destroy'])->name('delete-Fournisseur');

     //Categorie

       Route::resource('/Categorie+Produit', CategorieProduitController::class);
       Route::get('/Categorie+Produit/edit/{id}', [CategorieProduitController::class, 'edit'])->name('gestionCategorie.edit');
       Route::put('/Update+Categorie', [CategorieProduitController::class, 'update'])->name('update-Categorie');
       Route::delete("/delete+Categorie", [CategorieProduitController::class, 'destroy'])->name('delete-Categorie');

     //Galerie

       Route::resource('/Galerie+Produit', GalerieSystemController::class);
       Route::get('/Galerie+Produit/edit/{id}', [GalerieSystemController::class, 'edit'])->name('gestionGalerie.edit');
       Route::put('/Galerie+Produit', [GalerieSystemController::class, 'update'])->name('update-Galerie');
       Route::delete("/delete+Galerie", [GalerieSystemController::class, 'destroy'])->name('delete-Galerie');

        //Categorie

        Route::resource('/Categorie+Mesure', MesureSystemController::class);
        Route::get('/Categorie+Mesure/edit/{id}', [MesureSystemController::class, 'edit'])->name('gestionMesure.edit');
        Route::put('/Update+Mesure', [MesureSystemController::class, 'update'])->name('update-Mesure');
        Route::delete("/delete+Mesure", [MesureSystemController::class, 'destroy'])->name('delete-Mesure');

        Route::resource('/Categorie+Marque', MarqueSystemController::class);
        Route::get('/Categorie+Marque/edit/{id}', [MarqueSystemController::class, 'edit'])->name('gestionMarque.edit');
        Route::put('/Update+Marque', [MarqueSystemController::class, 'update'])->name('update-Marque');
        Route::delete("/delete+Marque", [MarqueSystemController::class, 'destroy'])->name('delete-Marque');


        Route::resource('/Information+Entreprise', InformationEntrepriseController::class);
        Route::resource('/Information+Fournisseur', InformationFournisseurController::class);

        Route::resource("/Gestion+Compte",CompteController::class);
        Route::get('/Gestion+Compte/edit/{id}', [CompteController::class, 'edit'])->name('gestionCompte.edit');
        Route::put('/Compte+Produit', [CompteController::class, 'update'])->name('update-Compte');
        Route::delete("/delete+Compte", [CompteController::class, 'destroy'])->name('delete-Compte');



        Route::get('/detail/panier/{id}', [CommandeController::class, 'show']);

        Route::resource('/Commande+Entreprise', CommandeController::class);    
        Route::get('/Commande+count', [CommandeController::class, 'countCommandesEnCours'])->name('compterCommande');
         Route::delete("/delete+Commande", [CommandeController::class, 'destroy'])->name('delete-Commande');
         
        Route::get('/fournisseur+count', [InformationFournisseurController::class, 'countFournisseurEnCours'])->name('compterFournisseur');
        Route::get('/kyc+count', [InformationFournisseurController::class, 'countKycEnCours'])->name('compterKyc');
        Route::post('/autorisation/fournisseurs', [InformationFournisseurController::class, 'autorisationAccesFournisseur'])->name('autorisationAcces.fournisseur');
        
        
        Route::get('/entreprise+count', [InformationEntrepriseController::class, 'countEntrepriseEnCours'])->name('countEntrepriseEnCours');
        Route::post('/autorisation/entreprises', [InformationEntrepriseController::class, 'autorisationAccesEntreprise'])->name('autorisationAcces.entreprise');
});

