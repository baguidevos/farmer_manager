<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Note : Laravel a déjà une table 'password_reset_tokens' par défaut.
        // Cette migration la remplace/surcharge avec notre schéma UUID complet.
        // Supprimez la migration par défaut de Laravel si elle existe.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->useCurrent()->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
