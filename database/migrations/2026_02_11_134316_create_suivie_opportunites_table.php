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
        Schema::create('suivie_opportunites', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->text('detail')->nullable();
            $table->dateTime('date_action');
            $table->foreignId('gestion_opportunite_id')->constrained('gestion_opportunites')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
            $table->foreignId('contact_client_id')->nullable()->constrained('contact_clients')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suivie_opportunites');
    }
};
