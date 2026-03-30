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
        Schema::table('naissances', function (Blueprint $table) {
            $table->string('numero_portee')->nullable()->after('petit_id')
                ->comment('Identifiant unique pour regrouper les petits d\'une même portée');

            $table->index('numero_portee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('naissances', function (Blueprint $table) {
            $table->dropIndex(['numero_portee']);
            $table->dropColumn('numero_portee');
        });
    }
};
