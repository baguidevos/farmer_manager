<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('especes_config', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('code_espece', 20)->comment('bovin | caprin | ovin | volaille | porcin');
            $table->string('libelle', 100);
            $table->char('prefix_id', 3)->comment('BOV | CAP | OVN | VOL | POR');
            $table->decimal('poids_mature_min_kg', 8, 2)->nullable();
            $table->decimal('poids_mature_max_kg', 8, 2)->nullable();
            $table->decimal('gmq_normal_min', 6, 3)->nullable()->comment('kg/jour');
            $table->decimal('gmq_normal_max', 6, 3)->nullable();
            $table->unsignedSmallInteger('age_abattage_mois_min')->nullable();
            $table->unsignedSmallInteger('age_abattage_mois_max')->nullable();
            $table->unsignedSmallInteger('gestation_jours')->nullable();
            $table->boolean('actif')->default(true);

            $table->unique(['exploitation_id', 'code_espece']);
            $table->index('exploitation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('especes_config');
    }
};
