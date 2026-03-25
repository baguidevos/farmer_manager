<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('naissances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignUuid('mere_id')->constrained('animaux')->restrictOnDelete();
            $table->foreignUuid('pere_id')->nullable()->constrained('animaux')->nullOnDelete();
            $table->foreignUuid('petit_id')->nullable()->constrained('animaux')->nullOnDelete()
                ->comment('NULL = nouveau-né pas encore créé dans la table animaux');
            $table->timestamp('date_naissance');
            $table->decimal('poids_naissance_kg', 6, 2);
            $table->char('sexe', 1)->comment('M | F');
            $table->tinyInteger('etat_sante_naissance')->unsigned()->comment('Score 1 à 5');
            $table->string('type_mise_bas', 20)->default('simple')->comment('simple | double | triple | multiple');
            $table->boolean('assistance_requise')->default(false);
            $table->text('notes')->nullable();
            $table->foreignUuid('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index('mere_id');
            $table->index('petit_id');
            $table->index('date_naissance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('naissances');
    }
};
