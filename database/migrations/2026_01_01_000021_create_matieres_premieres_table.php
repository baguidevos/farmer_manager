<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres_premieres', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom', 200);
            $table->string('categorie', 30)->comment('cereale | tourteau | mineral | vitamine | fourrage | additif | autre');
            $table->string('unite_mesure', 10)->default('kg');
            // quantite_actuelle est maintenu applicativement à partir des mouvements_stock
            $table->decimal('quantite_actuelle', 12, 3)->default(0);
            $table->decimal('seuil_alerte_quantite', 10, 3)->nullable();
            $table->unsignedSmallInteger('seuil_alerte_jours')->nullable()->comment('Jours de stock estimés avant rupture');
            $table->decimal('cout_unitaire_eur', 10, 4)->nullable();
            $table->decimal('cout_moyen_pondere', 10, 4)->nullable()->comment('Mis à jour à chaque entrée stock');
            $table->string('fournisseur', 200)->nullable();
            $table->string('code_fournisseur', 50)->nullable();
            $table->string('emplacement', 100)->nullable()->comment('Ex: Silo A, Entrepôt Nord');
            $table->boolean('actif')->default(true);
            $table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('tenant_id');
            $table->index(['tenant_id', 'exploitation_id']);
            $table->index(['tenant_id', 'categorie']);
            $table->index(['tenant_id', 'actif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matieres_premieres');
    }
};
