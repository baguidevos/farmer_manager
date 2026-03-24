<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 20)->default('member')->comment('owner | admin | member');
            $table->foreignUuid('permission_group_id')
                ->nullable()
                ->constrained('permission_groups')
                ->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->foreignUuid('invite_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->json('metadata')->nullable()->comment('Préférences notifs, etc.');
            $table->timestamp('created_at')->useCurrent();

            // Un utilisateur ne peut appartenir qu'une fois à un tenant
            $table->unique(['tenant_id', 'user_id']);
            $table->index(['tenant_id', 'role']);
            $table->index('user_id');
            $table->index('permission_group_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_members');
    }
};
