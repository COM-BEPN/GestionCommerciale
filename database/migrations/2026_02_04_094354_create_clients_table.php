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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('email')->nullable()->unique();
            $table->string('telephone')->nullable();
            $table->string('ville')->nullable();
            $table->string('adresse')->nullable();
            $table->string('code_client')->nullable()->unique();
            $table->string('numero_fiscale')->nullable()->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('type_client_id')->constrained('type_clients')->onDelete('cascade');
            $table->foreignId('condition_commerciale_id')->constrained('condition_commerciales')->onDelete('cascade');
            $table->foreignId('entreprise_id')->constrained('entreprises')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
