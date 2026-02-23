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
        Schema::create('detail_transfert_agences', function (Blueprint $table) {
            $table->id();
            $table->float('quantite')->default(0);
            $table->float('qte_recu')->nullable()->default(0);
            $table->foreignId('transfert_agence_id')->constrained('transfert_agences')->onDelete('cascade');
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transfert_agences');
    }
};
