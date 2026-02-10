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
        Schema::create('vehicule', function (Blueprint $table) {
    $table->id();
    $table->string('immatriculation', 20)->unique();
    $table->foreignId('id_type_vehicule')->constrained('type_vehicule')->cascadeOnDelete();
    $table->foreignId('id_client')->constrained('client')->cascadeOnDelete();
    $table->foreignId('id_couleur')->constrained('couleur')->cascadeOnDelete();
    $table->integer('annee')->nullable();
    $table->timestamp('date_ajout')->useCurrent();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicule');
    }
};
