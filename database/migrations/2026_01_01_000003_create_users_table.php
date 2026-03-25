<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email')->unique();
            $table->text('avatar_url')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->text('password')->nullable()->comment('NULL si OAuth uniquement');
            $table->string('telephone', 20)->nullable();
            $table->string('provider', 20)->default('local')->comment('local | google | apple');
            $table->string('provider_id', 200)->nullable();
            $table->char('locale', 5)->default('fr-FR');
            $table->timestamp('derniere_connexion_at')->nullable();
            $table->string('statut', 20)->default('active')->comment('active | suspended | deleted');
            $table->text('mfa_secret')->nullable()->comment('TOTP secret chiffré AES-256');
            $table->boolean('mfa_enabled')->default(false);
            $table->json('metadata')->nullable()->comment('Champs supplémentaires : must_change_password, notif_prefs…');
            $table->uuid('current_exploitation_id')
                ->nullable()
                ->index()
                ->comment('L\'exploitation active ou dernièrement consultée par l\'utilisateur');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('email');
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
