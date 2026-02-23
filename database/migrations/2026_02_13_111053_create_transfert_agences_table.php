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
        Schema::create('transfert_agences', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable();
            $table->boolean('etat')->default(0);
            $table->string('statut');
            $table->datetime('date_operation');
            $table->foreignId('agence_id')->constrained('agences')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->datetime('date_reception')->nullable();
            $table->foreignId('agence_reception_id')->nullable()->constrained('agences')->cascadeOnDelete();
            $table->foreignId('user_reception_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('entreprise_id')->nullable()->constrained('entreprises')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfert_agences');
    }
};
