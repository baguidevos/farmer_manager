<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots_aliment', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('formule_id')->constrained('formules')->restrictOnDelete();
            $table->string('reference', 30)->comment('Ex: LA-20260320-001');
            $table->decimal('quantite_preparee_kg', 10, 3);
            $table->decimal('quantite_restante_kg', 10, 3)->comment('Décrémenté à chaque distribution');
            $table->timestamp('date_preparation');
            $table->string('emplacement', 100)->nullable()->comment('Ex: Silo A, Silo B');
            $table->decimal('cout_total_eur', 10, 2)->nullable();
            $table->foreignUuid('prepare_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            // Référence unique par tenant (race condition gérée applicativement)
            $table->unique(['tenant_id', 'reference']);
            $table->index('tenant_id');
            $table->index(['tenant_id', 'exploitation_id']);
            $table->index('date_preparation');
            $table->index('formule_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots_aliment');
    }
};
