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
        Schema::create('bon_commandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->unique();
            $table->dateTime('date_commande');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->onDelete('cascade');
            $table->float('total_brut')->default(0);
            $table->float('remise')->default(0);
            $table->float('total_hors_taxes')->default(0);
            $table->float('tva')->default(0);
            $table->float('total_ttc')->default(0);
            $table->float('avance')->default(0);
            $table->float('solde')->default(0);
            $table->boolean('valider')->default(0);
            $table->boolean('receptionner')->default(0);
            $table->string('statut')->default('en attente');
            $table->text('remarques')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_valider')->constrained('users')->onDelete('set null');
            $table->foreignId('user_receptionner')->constrained('users')->onDelete('set null');
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_commandes');
    }
};
