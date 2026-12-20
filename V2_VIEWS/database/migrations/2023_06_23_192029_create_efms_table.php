<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('efms', function (Blueprint $table) {
            $table->id();
            $table->decimal('note', 4, 2);
            $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->unique(['etudiant_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('efms');
    }
};
