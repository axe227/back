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
    Schema::create('vignettes', function (Blueprint $table) {
        $table->id();
        $table->string('nom_prenom');
        $table->string('immatriculation');
        $table->string('numero_quittance');
        $table->date('date_vente');
        $table->decimal('montant', 10, 2);
        $table->string('serie');
        $table->date('date_expiration');
        $table->decimal('taxe', 10, 2);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
