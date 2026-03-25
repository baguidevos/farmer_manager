<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permission_groups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom', 100);
            $table->text('description')->nullable();
            $table->char('couleur', 7)->nullable()->comment('Hex color ex: #2E7D32');
            // Structure JSON :
            // {
            //   "animaux":      { "view": true, "create": true, "edit": true,  "delete": false },
            //   "sante":        { "view": true, "create": true, "edit": true,  "delete": false },
            //   "alimentation": { "view": true, "create": false,"edit": false, "delete": false },
            //   "stock":        { "view": true, "create": true, "edit": true,  "delete": false },
            //   "tracabilite":  { "view": true, "create": false,"edit": false, "delete": false },
            //   "rapports":     { "view": true, "create": true, "edit": false, "delete": false },
            //   "settings":     { "view": false,"edit": false },
            //   "membres":      { "view": false,"create": false,"edit": false, "delete": false }
            // }
            $table->json('permissions')->nullable();
            $table->boolean('is_default')->default(false)->comment('Groupe assigné aux nouveaux membres');
            $table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['exploitation_id', 'nom']);
            $table->index('exploitation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_groups');
    }
};
