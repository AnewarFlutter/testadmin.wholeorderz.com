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
        Schema::create('information_entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('Nom_commercial')->nullable();
            $table->string('Nom_Entreprise')->nullable();
            $table->string('code_pays')->nullable();
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('pays')->nullable();
            $table->bigInteger('idUser')->unsigned()->nullable();
            $table->foreign('idUser')->references('id')->on('users');
            $table->bigInteger('idEntreprise_categorie')->unsigned()->nullable();
            $table->foreign('idEntreprise_categorie')->references('id')->on('entreprise_cats');
            $table->unsignedBigInteger('idZone')->nullable();
            $table->foreign('idZone')->references('id')->on('zone')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_entreprises');
    }
};
