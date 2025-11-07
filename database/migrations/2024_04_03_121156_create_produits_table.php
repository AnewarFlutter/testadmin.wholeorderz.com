<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
        $table->id();
        $table->foreignId('idUser')->constrained('users')->nullable();
        $table->string('nomProduit')->nullable();
        $table->foreignId('idCategorieProduit')->constrained('category_products')->nullable();
        $table->text('descriptionProduit')->nullable();
        $table->foreignId('idGalerieImage')->constrained('galeries')->nullable();
        $table->string('tarifRegulier')->nullable();
        $table->string('tarifPromo')->nullable();
        $table->date('dateDebut')->nullable();
        $table->date('dateFin')->nullable();
        $table->string('codeProduitSysteme')->unique()->nullable();
        $table->string('codeUGS')->nullable();
        $table->integer('quantiteEnStock')->nullable();
        $table->boolean('etatSuiviQuantite')->default(0)->nullable();
        $table->tinyInteger('etatStock')->default(0)->nullable();
        $table->foreignId('idUniteMesure')->constrained('mesures')->nullable();
        $table->boolean('autoriserAvis')->default(0)->nullable();
        $table->boolean('etatEnregistrement')->default(0)->nullable();
        $table->boolean('etatPublication')->default(0)->nullable();
        $table->boolean('etatDelete')->default(0)->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
