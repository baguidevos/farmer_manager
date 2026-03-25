<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferts_lots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->foreignUuid('lot_source_id')
                ->nullable()
                ->constrained('lots')
                ->nullOnDelete()
                ->comment('NULL = animal sans lot avant ce transfert');
            $table->foreignUuid('lot_destination_id')
                ->nullable()
                ->constrained('lots')
                ->nullOnDelete()
                ->comment('NULL = animal sorti de tout lot');
            $table->string('batiment_destination', 100)->nullable();
            $table->timestamp('date_transfert');
            $table->text('motif')->nullable();
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_transfert']);
            $table->index('lot_destination_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts_lots');
    }
};
