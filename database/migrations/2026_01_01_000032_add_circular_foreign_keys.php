<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exploitations', function (Blueprint $table) {
            $table->foreign('created_par')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('current_exploitation_id')->references('id')->on('exploitations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('exploitations', function (Blueprint $table) {
            $table->dropForeign(['created_par']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['current_exploitation_id']);
        });
    }
};
