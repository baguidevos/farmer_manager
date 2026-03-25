<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->foreignUuid('evenement_id')
                ->nullable()
                ->constrained('evenements_sante')
                ->nullOnDelete()
                ->comment('Lié à un événement de santé si vaccination curative');
            $table->string('maladie_ciblee', 100)->comment('Ex: Clostridioses, Pasteurellose');
            $table->string('vaccin', 200)->comment('Nom commercial du vaccin');
            $table->string('lot_vaccin', 50)->nullable();
            $table->date('date_expiration_vaccin')->nullable();
            $table->date('date_vaccination');
            $table->decimal('dose_ml', 6, 2)->nullable();
            $table->string('voie', 30)->nullable();
            $table->date('date_rappel_prevu')->nullable();
            $table->boolean('rappel_effectue')->default(false);
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->unsignedSmallInteger('delai_attente_jours')->default(0);
            // Calculé applicativement : date_vaccination + delai_attente_jours
            $table->date('fin_attente')->nullable();
            $table->foreignUuid('administre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_vaccination']);
            $table->index(['date_rappel_prevu', 'rappel_effectue']);
            $table->index('fin_attente');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
