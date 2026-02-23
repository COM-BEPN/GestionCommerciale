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
        Schema::create('gestion_opportunites', function (Blueprint $table) {
            $table->id();
            $table->string('designation');
            $table->string('revenu')->nullable();
            $table->string('probabilite')->nullable();
            $table->string('priorite')->nullable();
            $table->string('statut')->nullable();
            $table->boolean('etat')->default(0);
            $table->string('lieu')->nullable();
            $table->dateTime('date_visite');
            $table->dateTime('date_fermeture')->nullable();
            $table->text('detail')->nullable();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('contact_client_id')->nullable()->constrained('contact_clients')->onDelete('cascade');
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('entreprise_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gestion_opportunites');
    }
};
