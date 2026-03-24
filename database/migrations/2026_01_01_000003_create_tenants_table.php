<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('plan_id')->constrained('plans')->restrictOnDelete();
            $table->string('nom', 200);
            $table->string('slug', 100)->unique();
            $table->string('siret', 20)->nullable()->unique();
            $table->string('numero_ede', 20)->nullable();
            $table->string('adresse_ligne1', 200)->nullable();
            $table->string('adresse_ligne2', 200)->nullable();
            $table->string('code_postal', 10)->nullable();
            $table->string('ville', 100)->nullable();
            $table->char('pays', 2)->default('FR');
            $table->string('telephone', 20)->nullable();
            $table->string('email_contact', 255)->nullable();
            $table->text('logo_url')->nullable();
            $table->string('certification', 50)->nullable()->comment('bio | label_rouge | igp');
            $table->char('devise', 3)->default('EUR');
            $table->string('unite_poids', 5)->default('kg');
            $table->string('format_date', 20)->default('DD/MM/YYYY');
            $table->string('timezone', 50)->default('Europe/Paris');
            $table->char('langue', 5)->default('fr-FR');
            $table->string('statut', 20)->default('trial')->comment('trial | active | suspended | cancelled');
            $table->timestamp('trial_ends_at')->nullable();
            $table->string('stripe_customer_id', 50)->nullable();
            $table->string('stripe_subscription_id', 50)->nullable();
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('slug');
            $table->index('statut');
            $table->index('plan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
