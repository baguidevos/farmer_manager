<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nom = fake()->company();

        return [
            'plan_id' => Plan::factory(),
            'nom' => $nom,
            'slug' => Str::slug($nom) . '-' . fake()->randomNumber(4),
            'siret' => fake()->optional()->numerify('##############'),
            'numero_ede' => fake()->optional()->numerify('########'),
            'adresse_ligne1' => fake()->optional()->streetAddress(),
            'code_postal' => fake()->optional()->postcode(),
            'ville' => fake()->optional()->city(),
            'pays' => 'FR',
            'telephone' => fake()->optional()->phoneNumber(),
            'email_contact' => fake()->optional()->safeEmail(),
            'certification' => fake()->optional()->randomElement(['bio', 'label_rouge', 'igp']),
            'devise' => 'EUR',
            'unite_poids' => 'kg',
            'format_date' => 'DD/MM/YYYY',
            'timezone' => 'Europe/Paris',
            'langue' => 'fr-FR',
            'statut' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ];
    }

    /**
     * Indicate that the tenant is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'active',
            'trial_ends_at' => null,
        ]);
    }

    /**
     * Indicate that the tenant is on trial.
     */
    public function onTrial(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'trial',
            'trial_ends_at' => now()->addDays(14),
        ]);
    }

    /**
     * Indicate that the tenant is suspended.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'suspended',
        ]);
    }

    /**
     * Indicate that the tenant has a specific certification.
     */
    public function withCertification(string $certification): static
    {
        return $this->state(fn (array $attributes) => [
            'certification' => $certification,
        ]);
    }
}