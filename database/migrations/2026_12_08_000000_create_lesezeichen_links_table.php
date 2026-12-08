<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Läuft, wenn der Admin das Addon unter System → Erweiterungen einschaltet.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesezeichen_links', function (Blueprint $table) {
            $table->id();
            // Eigener Index: PostgreSQL legt für Fremdschlüssel keinen an.
            $table->foreignId('user_id')->index()->constrained()->cascadeOnDelete();
            $table->string('url', 2000);
            $table->string('title', 200);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesezeichen_links');
    }
};
