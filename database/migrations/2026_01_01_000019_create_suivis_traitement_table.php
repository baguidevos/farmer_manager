<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suivis_traitement', function (Blueprint $table) {
            $table->id();

            $table->foreignId('traitement_id')->constrained('traitements')->cascadeOnDelete();
            $table->foreignId('administre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_suivi');
            $table->boolean('administre')->default(false);
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Une seule ligne de suivi par traitement par jour
            $table->unique(['traitement_id', 'date_suivi']);
            $table->index('date_suivi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivis_traitement');
    }
};
