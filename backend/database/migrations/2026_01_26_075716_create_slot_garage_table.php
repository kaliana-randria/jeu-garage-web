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
        Schema::create('slot_garage', function (Blueprint $table) {
    $table->id();
    $table->integer('numero')->unique();
    $table->integer('type_slot'); // 0 ou 1
    $table->boolean('est_occupe')->default(false);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slot_garage');
    }
};
