<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->date('dateinscription');
            $table->foreignId('filiere_id')->constrained('filieres')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->unique(['etudiant_id', 'filiere_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
