<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->unique()->constrained('animaux')->restrictOnDelete()
                ->comment('UNIQUE : un seul décès par animal');
            $table->timestamp('date_deces');
            $table->string('cause', 50)->comment('maladie_infectieuse | digestif | respiratoire | predation | accident | indeterminee | autre');
            $table->text('cause_detail')->nullable();
            $table->boolean('prelevement_demande')->default(false);
            $table->string('numero_dossier_labo', 50)->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index('date_deces');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deces');
    }
};
