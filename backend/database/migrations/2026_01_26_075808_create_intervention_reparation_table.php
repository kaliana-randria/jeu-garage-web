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
        Schema::create('intervention_reparation', function (Blueprint $table) {
    $table->id();
    $table->foreignId('id_reparation')->constrained('reparation')->cascadeOnDelete();
    $table->foreignId('id_type_intervention')->constrained('type_intervention')->cascadeOnDelete();
    $table->integer('statut')->default(0);
    $table->integer('unite_travail_requise');
    $table->unique(['id_reparation', 'id_type_intervention']);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intervention_reparation');
    }
};
