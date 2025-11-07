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
        Schema::create('galeries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idUser')->constrained('users')->nullable();
            $table->foreignId('idCategorieProduit')->constrained('category_products')->nullable();
            $table->string('galerieImage')->nullable();
            $table->tinyInteger('etatImportationImage')->default(0)->nullable(); //0 pour wholeoder et 1 pour les utilisateur
            $table->tinyInteger('etatDelete')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeries');
    }
};
