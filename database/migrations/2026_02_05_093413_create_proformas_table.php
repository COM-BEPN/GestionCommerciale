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
        Schema::create('proformas', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->unique();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->float('montant_brut')->default(0);
            $table->float('remise')->default(0);
            $table->float('montant_hors_taxe')->default(0);
            $table->float('tva')->default(0);
            $table->float('montant_ttc')->default(0);
            $table->string('statut')->nullable();
            $table->string('cloture')->nullable();
            $table->dateTime('date_proformas');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vente_id')->nullable()->constrained('ventes')->onDelete('set null');
            $table->foreignId('agence_id')->constrained('agence')->onDelete('cascade');
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proformas');
    }
};
