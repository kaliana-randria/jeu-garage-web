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
        Schema::create('tarif_intervention', function (Blueprint $table) {
    $table->id();
    $table->foreignId('id_type_vehicule')->constrained('type_vehicule')->cascadeOnDelete();
    $table->foreignId('id_type_intervention')->constrained('type_intervention')->cascadeOnDelete();
    $table->decimal('prix', 10, 2)->check('prix > 0');
    $table->unique(['id_type_vehicule', 'id_type_intervention']);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_intervention');
    }
};
