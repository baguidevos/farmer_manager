<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formules_ingredients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('formule_id')->constrained('formules')->cascadeOnDelete();
            $table->foreignUuid('matiere_id')->constrained('matieres_premieres')->restrictOnDelete();
            $table->decimal('quantite_kg', 10, 3)->comment('Quantité pour 100 kg de formule produite');
            $table->decimal('pourcentage', 5, 2)->comment('Calculé automatiquement : quantite_kg / somme_totale * 100');
            $table->unsignedSmallInteger('ordre')->default(1)->comment('Ordre d\'ajout lors de la préparation');

            // Une matière première ne peut apparaître qu'une fois par formule
            $table->unique(['formule_id', 'matiere_id']);
            $table->index('formule_id');
            $table->index('matiere_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formules_ingredients');
    }
};
