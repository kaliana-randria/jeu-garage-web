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
        Schema::create('client', function (Blueprint $table) {
            $table->id(); // id SERIAL PRIMARY KEY
            $table->string('login', 50)->unique(); // login UNIQUE NOT NULL
            $table->string('email', 100)->unique(); // email UNIQUE NOT NULL
            $table->string('mot_de_passe', 255); // mot_de_passe NOT NULL
            $table->string('telephone', 20)->nullable(); // telephone optionnel
            $table->text('adresse')->nullable(); // adresse optionnelle
            $table->timestamp('date_inscription')->useCurrent(); // default CURRENT_TIMESTAMP
            $table->timestamps(); // created_at & updated_at (facultatif mais pratique)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client');
    }
};
