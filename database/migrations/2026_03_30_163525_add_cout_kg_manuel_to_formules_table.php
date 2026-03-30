<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('formules', function (Blueprint $table) {
            $table->decimal('cout_kg_manuel', 8, 4)->nullable()->after('cout_kg_calcule')
                ->comment('Coût manuel optionnel, remplace le coût calculé si renseigné');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formules', function (Blueprint $table) {
            $table->dropColumn('cout_kg_manuel');
        });
    }
};
