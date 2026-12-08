<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('semaine');
            $table->unsignedInteger('charge_totale');
            $table->decimal('poids_kg', 5, 1)->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'semaine']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
