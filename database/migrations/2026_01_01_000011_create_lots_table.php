<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->uuid('numero_exploitation')->comment('Ex: 550e8400-e29b-41d4-a716-446655440000')->unique();
            $table->string('nom', 100);
            $table->string('type', 30)->comment('enclos | engraissement | reproduction | vente | transformation');
            $table->text('description')->nullable();
            $table->unsignedInteger('capacite_max')->nullable();
            $table->string('batiment', 100)->nullable();
            $table->boolean('actif')->default(true);
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
