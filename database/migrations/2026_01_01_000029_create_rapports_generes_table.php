<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapports_generes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('exploitation_id')
                ->nullable()
                ->constrained('exploitations')
                ->nullOnDelete();
            $table->string('type', 50)->comment('synthese | alimentation | sante | tracabilite_lot | conformite');
            $table->string('format', 10)->comment('pdf | excel | png');
            $table->string('nom_fichier', 200);
            $table->text('s3_key');
            $table->unsignedBigInteger('taille_octets')->nullable();
            $table->json('parametres')->nullable()->comment('Filtres utilisés : dates, espèces, lots, niveau de détail');
            $table->date('date_debut_periode')->nullable();
            $table->date('date_fin_periode')->nullable();
            $table->foreignUuid('genere_par')->constrained('users')->restrictOnDelete();
            $table->timestamp('expires_at')->nullable()->comment('Expiration de l\'URL signée S3');
            $table->timestamp('created_at')->useCurrent();

            $table->index('tenant_id');
            $table->index(['tenant_id', 'type']);
            $table->index(['tenant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapports_generes');
    }
};
