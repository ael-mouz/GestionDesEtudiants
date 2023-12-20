<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Uploaded photos and CVs when UPLOADS_DISK=database, so they survive
 * hosts with a temporary disk (Render free plan). Same file in both apps.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichiers', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('mime', 120);
            $table->unsignedInteger('size');
            $table->longText('contenu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichiers');
    }
};
