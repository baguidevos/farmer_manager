<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom', 100);
            $table->string('type', 30)->comment('enclos | engraissement | reproduction | vente | transformation');
            $table->text('description')->nullable();
            $table->unsignedInteger('capacite_max')->nullable();
            $table->string('batiment', 100)->nullable();
            $table->boolean('actif')->default(true);
            $table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('tenant_id');
            $table->index(['tenant_id', 'exploitation_id']);
            $table->index(['tenant_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
