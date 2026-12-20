<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('codemodule', 20);
            $table->string('libellemodule');
            $table->unsignedTinyInteger('coef')->default(1);
            $table->foreignId('filiere_id')->constrained('filieres')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->unique(['filiere_id', 'codemodule']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
