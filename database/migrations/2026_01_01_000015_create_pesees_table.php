<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->decimal('poids_kg', 8, 2);
            $table->timestamp('date_pesee');
            $table->string('methode', 20)->nullable()->comment('balance | ruban | estimation');
            $table->decimal('note_gmq', 6, 3)->nullable()->comment('Gain Moyen Quotidien calculé à l\'insertion');
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_pesee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesees');
    }
};
