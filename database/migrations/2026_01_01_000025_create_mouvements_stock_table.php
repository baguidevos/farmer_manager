<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('matiere_id')->constrained('matieres_premieres')->cascadeOnDelete();
            $table->string('type', 10)->comment('entree | sortie | ajustement | perte');
            $table->decimal('quantite', 12, 3)->comment('Toujours positif — le signe est porté par le type');
            $table->decimal('cout_unitaire_eur', 10, 4)->nullable()->comment('Prix d\'achat pour ce lot d\'entrée');
            $table->timestamp('date_mouvement');
            $table->text('motif')->nullable();
            $table->string('reference_externe', 100)->nullable()->comment('N° bon de livraison fournisseur');
            $table->foreignUuid('lot_aliment_id')
                ->nullable()
                ->constrained('lots_aliment')
                ->nullOnDelete()
                ->comment('Renseigné si la sortie concerne une préparation d\'aliment');
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'matiere_id', 'date_mouvement']);
            $table->index('lot_aliment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
