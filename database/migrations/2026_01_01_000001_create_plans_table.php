<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('nom', 100);
            $table->decimal('prix_mensuel_eur', 8, 2)->default(0);
            $table->decimal('prix_annuel_eur', 8, 2)->default(0);
            $table->unsignedInteger('max_animaux')->nullable()->comment('NULL = illimité');
            $table->unsignedInteger('max_users')->nullable()->comment('NULL = illimité');
            $table->unsignedInteger('max_exploitations')->default(1);
            $table->boolean('offline_enabled')->default(false);
            $table->boolean('api_enabled')->default(false);
            $table->json('features')->default('{}');
            $table->boolean('actif')->default(true);
            $table->timestamp('created_at')->useCurrent();
            // Pas d'updated_at : les plans changent rarement et on veut la date de création fixe
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
