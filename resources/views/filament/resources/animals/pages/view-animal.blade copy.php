<x-filament-panels::page>
    <div x-data="{ activeTab: 'identite' }" class="space-y-6">

        {{-- ─────────────────────────────────────
             En-tête Animal
        ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    @if ($record->photo_url)
                        <img src="{{ $record->photo_url }}" alt="{{ $record->nom }}"
                            class="w-20 h-20 rounded-lg object-cover border-2 border-gray-200 dark:border-gray-700">
                    @else
                        <div
                            class="w-20 h-20 rounded-lg bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white text-2xl font-bold">
                            {{ strtoupper(substr($record->nom ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $record->nom ?? 'Sans nom' }}
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            {{ ucfirst($record->espece) }}
                            @if ($record->race)
                                <span class="text-gray-400">•</span> {{ $record->race }}
                            @endif
                            <span class="text-gray-400">•</span> {{ $record->sexe === 'M' ? 'Mâle' : 'Femelle' }}
                        </p>
                        <p class="text-sm font-mono text-primary-600 dark:text-primary-400 mt-2">
                            {{ $record->numero_identification }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-filament::badge color="primary">
                        📅 {{ $record->date_naissance?->format('d/m/Y') ?? 'Inconnue' }}
                    </x-filament::badge>

                    @if ($age)
                        <x-filament::badge color="info">
                            {{ $age->y }} ans {{ $age->m }} mois
                        </x-filament::badge>
                    @endif

                    <x-filament::badge :color="$record->lot ? 'success' : 'gray'">
                        🏠 {{ $record->lot?->nom ?? 'Sans lot' }}
                    </x-filament::badge>

                    <x-filament::badge :color="match ($record->statut) {
                        'actif' => 'success',
                        'vendu' => 'warning',
                        'decede' => 'danger',
                        'abattu' => 'gray',
                        default => 'gray',
                    }">
                        {{ ucfirst($record->statut) }}
                    </x-filament::badge>

                    <x-filament::badge :color="match ($record->etat_sante) {
                        'bon' => 'success',
                        'correct' => 'primary',
                        'faible' => 'warning',
                        'malade' => 'danger',
                        'critique' => 'danger',
                        default => 'gray',
                    }">
                        {{ ucfirst($record->etat_sante) }}
                    </x-filament::badge>
                </div>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Tabs Filament
        ────────────────────────────────────── --}}
        <x-filament::tabs>
            <x-filament::tabs.item @click="activeTab = 'identite'" :alpine-active="'activeTab === \'identite\''" icon="heroicon-o-identification">
                Identité
            </x-filament::tabs.item>

            <x-filament::tabs.item @click="activeTab = 'sante'" :alpine-active="'activeTab === \'sante\''" icon="heroicon-o-heart">
                Santé
            </x-filament::tabs.item>

            <x-filament::tabs.item @click="activeTab = 'poids'" :alpine-active="'activeTab === \'poids\''" icon="heroicon-o-scale">
                Poids
            </x-filament::tabs.item>

            <x-filament::tabs.item @click="activeTab = 'alim'" :alpine-active="'activeTab === \'alim\''" icon="heroicon-o-bolt">
                Alimentation
            </x-filament::tabs.item>

            <x-filament::tabs.item @click="activeTab = 'repro'" :alpine-active="'activeTab === \'repro\''" icon="heroicon-o-heart">
                Reproduction
            </x-filament::tabs.item>

            <x-filament::tabs.item @click="activeTab = 'historique'" :alpine-active="'activeTab === \'historique\''" icon="heroicon-o-document-text">
                Historique
            </x-filament::tabs.item>
        </x-filament::tabs>

        {{-- ─────────────────────────────────────
             Contenu du tab Identité
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'identite'" x-transition>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Identité --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-identification class="w-5 h-5" />
                            <span>Informations</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Nom</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->nom ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Espèce</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ ucfirst($record->espece) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Race</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->race ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Sexe</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->sexe === 'M' ? '♂️ Mâle' : '♀️ Femelle' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Robe</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->robe ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Né(e) le</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->date_naissance?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Emplacement --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-map-pin class="w-5 h-5" />
                            <span>Emplacement</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Lot Actuel</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->lot?->nom ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Enclos</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->metadata['enclos'] ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Bâtiment</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->metadata['batiment'] ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Poids --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-scale class="w-5 h-5" />
                            <span>Poids</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between items-center">
                            <dt class="text-gray-500 dark:text-gray-400">Poids actuel</dt>
                            <dd class="text-lg font-bold text-primary-600 dark:text-primary-400">
                                {{ number_format($record->poids_actuel_kg ?? 0, 1) }} kg
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Poids naissance</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $poidsNaissance ? number_format($poidsNaissance, 1) . ' kg' : '—' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">GMQ</dt>
                            <dd
                                class="font-medium {{ $gmq && $gmq > 0 ? 'text-success-600 dark:text-success-400' : ($gmq && $gmq < 0 ? 'text-danger-600 dark:text-danger-400' : 'text-gray-900 dark:text-white') }}">
                                {{ $gmq ? ($gmq > 0 ? '+' : '') . number_format($gmq, 2) . ' kg/j' : '—' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Dernier pesage</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $dernierePesee?->date_pesee?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Valeur --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-currency-euro class="w-5 h-5" />
                            <span>Valeur</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between items-center">
                            <dt class="text-gray-500 dark:text-gray-400">Valeur estimée</dt>
                            <dd class="text-lg font-bold text-success-600 dark:text-success-400">
                                {{ $record->valeur_estimee_eur ? \App\Helpers\CurrencyHelper::formatFCFA($record->valeur_estimee_eur, 0) : '—' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Coût d'élevage</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->prix_acquisition_eur ? \App\Helpers\CurrencyHelper::formatFCFA($record->prix_acquisition_eur, 0) : '—' }}
                            </dd>
                        </div>
                        @if ($record->valeur_estimee_eur && $record->prix_acquisition_eur)
                            <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400 text-xs">Marge potentielle</dt>
                                    <dd
                                        class="font-bold text-xs {{ $record->valeur_estimee_eur - $record->prix_acquisition_eur >= 0 ? 'text-success-600 dark:text-success-400' : 'text-danger-600 dark:text-danger-400' }}">
                                        {{ \App\Helpers\CurrencyHelper::formatFCFA($record->valeur_estimee_eur - $record->prix_acquisition_eur, 0) }}
                                    </dd>
                                </div>
                            </div>
                        @endif
                    </dl>
                </x-filament::section>
            </div>

            {{-- Origine & Notes --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-globe-alt class="w-5 h-5" />
                            <span>Origine</span>
                        </div>
                    </x-slot>
                    <p class="text-gray-700 dark:text-gray-300">{{ $record->origine ?? 'Non renseignée' }}</p>
                </x-filament::section>

                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-document-text class="w-5 h-5" />
                            <span>Notes</span>
                        </div>
                    </x-slot>
                    @if (filled($record->notes))
                        <div class="prose dark:prose-invert max-w-none text-sm text-gray-700 dark:text-gray-300">
                            {!! nl2br(e($record->notes)) !!}
                        </div>
                    @else
                        <p class="text-gray-500 italic">Aucune note</p>
                    @endif
                </x-filament::section>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Santé
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'sante'" x-transition x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                {{-- État de santé --}}
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-heart class="w-5 h-5" />
                            <span>État de santé</span>
                        </div>
                    </x-slot>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 dark:text-gray-400">État général</span>
                            <x-filament::badge :color="match ($record->etat_sante) {
                                'bon' => 'success',
                                'correct' => 'primary',
                                'faible' => 'warning',
                                'malade' => 'danger',
                                'critique' => 'danger',
                                default => 'gray',
                            }" size="lg">
                                {{ ucfirst($record->etat_sante) }}
                            </x-filament::badge>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 dark:text-gray-400">Dernier contrôle</span>
                            <span class="font-medium text-gray-900 dark:text-white">
                                {{ $historiqueSante->first()?->date_evenement?->format('d/m/Y') ?? '—' }}
                            </span>
                        </div>
                        @if ($traitementsEnCours->count() > 0)
                            <div
                                class="p-3 bg-warning-50 dark:bg-warning-900/20 rounded-lg border border-warning-200 dark:border-warning-800">
                                <p class="text-sm text-warning-700 dark:text-warning-400 font-medium">
                                    ⚠️ {{ $traitementsEnCours->count() }} traitement(s) en cours
                                </p>
                            </div>
                        @endif
                        @if ($rappelsVaccins->count() > 0)
                            <div
                                class="p-3 bg-danger-50 dark:bg-danger-900/20 rounded-lg border border-danger-200 dark:border-danger-800">
                                <p class="text-sm text-danger-700 dark:text-danger-400 font-medium">
                                    🔴 {{ $rappelsVaccins->count() }} rappel(s) vaccin
                                </p>
                            </div>
                        @endif
                    </div>
                </x-filament::section>

                {{-- Historique santé --}}
                <x-filament::section class="lg:col-span-2">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-clipboard class="w-5 h-5" />
                            <span>Historique des soins</span>
                        </div>
                    </x-slot>

                    @if ($historiqueSante->count() > 0)
                        <div class="space-y-3">
                            @foreach ($historiqueSante as $event)
                                <div
                                    class="flex items-start gap-3 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                                    <div class="flex-shrink-0">
                                        <x-heroicon-o-heart class="w-6 h-6 text-danger-500" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-4 mb-1">
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $event->type }}
                                            </p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                                {{ $event->date_evenement?->format('d/m/Y') }}</p>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $event->description ?? ($event->diagnostic ?? '—') }}
                                        </p>
                                        @if ($event->veterinaire || $event->cout_eur)
                                            <div
                                                class="flex items-center gap-3 mt-2 text-xs text-gray-500 dark:text-gray-400">
                                                @if ($event->veterinaire)
                                                    <span>👨‍⚕️ {{ $event->veterinaire }}</span>
                                                @endif
                                                @if ($event->cout_eur)
                                                    <span>💰 {{ \App\Helpers\CurrencyHelper::formatFCFA($event->cout_eur, 0) }}
                                                    </span>

                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <x-heroicon-o-heart class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                            <p class="text-gray-500 dark:text-gray-400">Aucun événement de santé enregistré</p>
                        </div>
                    @endif
                </x-filament::section>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Poids
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'poids'" x-transition x-cloak>
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-chart-bar class="w-5 h-5" />
                        <span>Évolution du Poids</span>
                    </div>
                </x-slot>

                @if (count($evolutionPoids['data']) > 0)
                    <div class="h-80">
                        <canvas id="poidsChart"></canvas>
                    </div>
                    <script>
                        const ctx = document.getElementById('poidsChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: @json($evolutionPoids['labels']),
                                datasets: [{
                                    label: 'Poids (kg)',
                                    data: @json($evolutionPoids['data']),
                                    borderColor: '#10B981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    tension: 0.4,
                                    fill: true,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: false
                                    }
                                }
                            }
                        });
                    </script>
                @else
                    <div class="text-center py-12">
                        <x-heroicon-o-scale class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                        <p class="text-gray-500 dark:text-gray-400">Aucune pesée enregistrée</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Alimentation
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'alim'" x-transition x-cloak>
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-bolt class="w-5 h-5" />
                        <span>Historique Alimentaire</span>
                    </div>
                </x-slot>

                @if ($historiqueAlim->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="text-left py-3 px-2 font-medium text-gray-500 dark:text-gray-400">Date
                                    </th>
                                    <th class="text-left py-3 px-2 font-medium text-gray-500 dark:text-gray-400">
                                        Formule</th>
                                    <th class="text-left py-3 px-2 font-medium text-gray-500 dark:text-gray-400">
                                        Quantité</th>
                                    <th class="text-left py-3 px-2 font-medium text-gray-500 dark:text-gray-400">Lot
                                        Distribué</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historiqueAlim as $dist)
                                    <tr class="border-b border-gray-100 dark:border-gray-800">
                                        <td class="py-3 px-2 text-gray-900 dark:text-white">
                                            {{ $dist->date_distribution?->format('d/m/Y') }}</td>
                                        <td class="py-3 px-2 text-gray-900 dark:text-white">
                                            {{ $dist->lotAliment?->formule?->nom ?? '—' }}</td>
                                        <td class="py-3 px-2 font-medium text-gray-900 dark:text-white">
                                            {{ number_format($dist->quantite_kg, 1) }} kg</td>
                                        <td class="py-3 px-2 text-gray-900 dark:text-white">
                                            {{ $dist->lotAliment?->reference ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($moyenneQuotidienne)
                        <div
                            class="mt-4 p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg border border-primary-200 dark:border-primary-800">
                            <p class="text-sm text-primary-700 dark:text-primary-400">
                                📊 Moyenne: <strong>{{ number_format($moyenneQuotidienne, 1) }} kg/jour</strong>
                            </p>
                        </div>
                    @endif
                @else
                    <div class="text-center py-12">
                        <x-heroicon-o-bolt class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                        <p class="text-gray-500 dark:text-gray-400">Aucune distribution enregistrée</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Reproduction
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'repro'" x-transition x-cloak>
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-heart class="w-5 h-5" />
                        <span>Historique de Reproduction</span>
                    </div>
                </x-slot>

                @if ($record->sexe === 'M')
                    <div class="text-center py-12">
                        <x-heroicon-o-information-circle class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                        <p class="text-gray-600 dark:text-gray-400">
                            Cet animal est un mâle
                            @if (str_contains($record->nom, 'castré') || str_contains($record->notes, 'castré'))
                                castré destiné à l'engraissement.
                            @else
                                reproducteur.
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                            Les données de reproduction ne sont pas applicables.
                        </p>
                    </div>
                @elseif($record->sexe === 'F')
                    <div class="text-center py-12">
                        <x-heroicon-o-heart class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                        <p class="text-gray-500 dark:text-gray-400">Aucune donnée de reproduction enregistrée</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Historique
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'historique'" x-transition x-cloak>
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-document-text class="w-5 h-5" />
                        <span>Historique Complet</span>
                    </div>
                </x-slot>

                @if (count($historiqueComplet) > 0)
                    <div class="relative border-l-2 border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                        @foreach ($historiqueComplet as $event)
                            <div class="relative pl-6">
                                <div
                                    class="absolute -left-2.5 top-0 w-5 h-5 rounded-full bg-{{ $event['color'] }}-500 border-2 border-white dark:border-gray-800">
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        <x-dynamic-component :component="'heroicon-o-' . str_replace('heroicon-o-', '', $event['icon'])"
                                            class="w-5 h-5 text-{{ $event['color'] }}-500" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $event['label'] }}
                                            </p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $event['date']->format('d/m/Y') }}</p>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            {{ $event['description'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <x-heroicon-o-document-text class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                        <p class="text-gray-500 dark:text-gray-400">Aucun historique disponible</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

    </div>
</x-filament-panels::page>
