<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements_sante', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->string('type', 30)->comment('maladie | soin_curatif | soin_preventif | vaccination | vermifuge | chirurgie | controle | autre');
            $table->timestamp('date_evenement');
            $table->string('statut', 20)->default('ouvert')->comment('ouvert | en_cours | resolu | chronique');
            // MySQL n'a pas de type text[] natif → on stocke les symptômes en JSON
            $table->json('symptomes')->nullable()->comment('Array JSON de symptômes ex: ["fievre","toux"]');
            $table->text('diagnostic')->nullable();
            $table->text('description')->nullable();
            $table->string('veterinaire', 200)->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->text('document_url')->nullable()->comment('S3 key : ordonnance, résultat labo');
            $table->timestamp('date_fin')->nullable()->comment('Date guérison ou résolution');
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'animal_id']);
            $table->index(['exploitation_id', 'type', 'date_evenement']);
            $table->index(['animal_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements_sante');
    }
};
