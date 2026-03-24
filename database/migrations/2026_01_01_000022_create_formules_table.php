<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom', 200);
            $table->text('description')->nullable();
            $table->string('espece_cible', 20)->comment('bovin | caprin | ovin | volaille | porcin | mixte');
            $table->string('categorie_animaux', 50)->nullable()->comment('croissance | engraissement | lactation | reproduction');
            $table->decimal('proteines_pct', 5, 2)->nullable();
            $table->decimal('energie_mj', 6, 2)->nullable()->comment('Méga-joules par kg');
            $table->decimal('fibres_pct', 5, 2)->nullable();
            $table->decimal('calcium_g', 6, 2)->nullable()->comment('g par kg de formule');
            $table->decimal('phosphore_g', 6, 2)->nullable()->comment('g par kg de formule');
            $table->decimal('cout_kg_calcule', 8, 4)->nullable()->comment('Recalculé à chaque modification des ingrédients');
            $table->string('statut', 20)->default('active')->comment('active | archivee');
            $table->unsignedSmallInteger('version')->default(1);
            $table->foreignUuid('formule_parent_id')
                ->nullable()
                ->constrained('formules')
                ->nullOnDelete()
                ->comment('Référence vers la formule source si duplication');
            $table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('tenant_id');
            $table->index(['tenant_id', 'exploitation_id']);
            $table->index(['tenant_id', 'espece_cible', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formules');
    }
};
