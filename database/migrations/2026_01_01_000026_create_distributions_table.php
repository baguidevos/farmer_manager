<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('lot_aliment_id')->constrained('lots_aliment')->restrictOnDelete();
            $table->string('destinataire_type', 10)->comment('animal | lot');
            $table->foreignUuid('animal_id')
                ->nullable()
                ->constrained('animaux')
                ->cascadeOnDelete()
                ->comment('NULL si destinataire_type = lot');
            $table->foreignUuid('lot_id')
                ->nullable()
                ->constrained('lots')
                ->cascadeOnDelete()
                ->comment('NULL si destinataire_type = animal');
            $table->decimal('quantite_kg', 10, 3);
            $table->decimal('quantite_par_animal_kg', 8, 3)->nullable()->comment('Renseigné si distribution par lot');
            $table->unsignedInteger('nombre_animaux')->nullable()->comment('Effectif du lot au moment de la distribution');
            $table->timestamp('date_distribution');
            $table->string('observateur', 200)->nullable();
            $table->text('notes')->nullable();
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            // La contrainte CHECK (animal_id XOR lot_id) est gérée dans le Model via une validation
            // ou un observer, MySQL 8 supporte CHECK mais Laravel Schema Builder ne l'expose pas
            // proprement pour cette logique conditionnelle — on l'ajoute en raw SQL ci-dessous.

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'animal_id']);
            $table->index(['exploitation_id', 'lot_aliment_id']);
            $table->index(['exploitation_id', 'date_distribution']);
        });

        // Contrainte CHECK MySQL 8 native
        DB::statement('
            ALTER TABLE distributions
            ADD CONSTRAINT chk_distributions_destinataire
            CHECK (
                (destinataire_type = \'animal\' AND animal_id IS NOT NULL AND lot_id IS NULL)
                OR
                (destinataire_type = \'lot\' AND lot_id IS NOT NULL AND animal_id IS NULL)
            )
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
