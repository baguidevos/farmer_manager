<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')
                ->nullable()
                ->constrained('exploitations')
                ->nullOnDelete();
            $table->string('type', 30)->comment('stock_bas | animal_malade | fin_attente_medicament | rappel_vaccination | gestation_prolongee | maintenance');
            $table->string('priorite', 10)->comment('low | medium | high | critical');
            $table->string('titre', 200);
            $table->text('message');
            $table->string('entite_type', 30)->nullable()->comment('animal | matiere_premiere | traitement');
            // entite_id est un UUID polymorphique, pas de FK car pointe vers plusieurs tables
            $table->uuid('entite_id')->nullable();
            $table->string('statut', 20)->default('active')->comment('active | acknowledged | resolved');
            $table->foreignUuid('acknowledged_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['tenant_id', 'statut']);
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'priorite', 'statut']);
            $table->index(['entite_type', 'entite_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
