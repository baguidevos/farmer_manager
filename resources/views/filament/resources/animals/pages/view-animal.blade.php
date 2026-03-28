<x-filament-panels::page>
    <div class="space-y-6">
        
        {{-- ─────────────────────────────────────
             En-tête Animal
        ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $record->nom ?? 'Sans nom' }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        {{ ucfirst($record->espece) }} 
                        @if($record->race) - {{ $record->race }} @endif
                        @if($record->sexe === 'M') - Mâle @else - Femelle @endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400">ID Animal</p>
                    <p class="text-lg font-mono font-semibold text-primary-600 dark:text-primary-400">
                        {{ $record->numero_identification }}
                    </p>
                </div>
            </div>

            {{-- Info Badges --}}
            <div class="flex flex-wrap gap-2 mt-4">
                <x-filament::badge color="primary">
                    📅 {{ $record->date_naissance?->format('d/m/Y') ?? 'Inconnue' }}
                </x-filament::badge>
                
                @if($age)
                    <x-filament::badge color="info">
                        {{ $age->y }} ans {{ $age->m }} mois
                    </x-filament::badge>
                @endif

                <x-filament::badge :color="$record->lot ? 'success' : 'gray'">
                    🏠 {{ $record->lot?->nom ?? 'Sans lot' }}
                </x-filament::badge>

                <x-filament::badge :color="match($record->statut) {
                    'actif' => 'success',
                    'vendu' => 'warning',
                    'decede' => 'danger',
                    'abattu' => 'gray',
                    default => 'gray',
                }">
                    @if($record->statut === 'actif') ✅ @endif
                    {{ ucfirst($record->statut) }}
                </x-filament::badge>

                <x-filament::badge :color="match($record->etat_sante) {
                    'bon' => 'success',
                    'correct' => 'primary',
                    'faible' => 'warning',
                    'malade' => 'danger',
                    'critique' => 'danger',
                    default => 'gray',
                }">
                    @if($record->etat_sante === 'bon') ✅ @endif
                    {{ ucfirst($record->etat_sante) }}
                </x-filament::badge>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Cards d'Informations
        ────────────────────────────────────── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            
            {{-- Identité --}}
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-identification class="w-5 h-5" />
                        <span>Identité</span>
                    </div>
                </x-slot>

                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">ID Animal</dt>
                        <dd class="font-mono font-medium">{{ $record->numero_identification }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Nom</dt>
                        <dd class="font-medium">{{ $record->nom ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Espèce</dt>
                        <dd class="font-medium">{{ ucfirst($record->espece) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Race</dt>
                        <dd class="font-medium">{{ $record->race ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Sexe</dt>
                        <dd class="font-medium">{{ $record->sexe === 'M' ? '♂️ Mâle' : '♀️ Femelle' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Robe</dt>
                        <dd class="font-medium">{{ $record->robe ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Né(e) le</dt>
                        <dd class="font-medium">{{ $record->date_naissance?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Origine</dt>
                        <dd class="font-medium">{{ $record->origine ?? '—' }}</dd>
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
                        <dt class="text-gray-500">Lot Actuel</dt>
                        <dd class="font-medium">{{ $record->lot?->nom ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Enclos</dt>
                        <dd class="font-medium">{{ $record->metadata['enclos'] ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Bâtiment</dt>
                        <dd class="font-medium">{{ $record->metadata['batiment'] ?? '—' }}</dd>
                    </div>
                </dl>
            </x-filament::section>

            {{-- État de Santé --}}
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-2">
                        <x-heroicon-o-heart class="w-5 h-5" />
                        <span>Santé</span>
                    </div>
                </x-slot>

                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">État général</dt>
                        <dd class="font-medium">
                            <x-filament::badge :color="match($record->etat_sante) {
                                'bon' => 'success',
                                'correct' => 'primary',
                                'faible' => 'warning',
                                'malade' => 'danger',
                                default => 'gray',
                            }">
                                {{ ucfirst($record->etat_sante) }}
                            </x-filament::badge>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Dernier contrôle</dt>
                        <dd class="font-medium">
                            {{ $historiqueSante->first()?->date_evenement?->format('d/m/Y') ?? '—' }}
                        </dd>
                    </div>
                    @if($traitementsEnCours->count() > 0)
                        <div class="mt-3 p-2 bg-warning-50 dark:bg-warning-900/20 rounded">
                            <p class="text-xs text-warning-700 dark:text-warning-400">
                                ⚠️ {{ $traitementsEnCours->count() }} traitement(s) en cours
                            </p>
                        </div>
                    @endif
                    @if($rappelsVaccins->count() > 0)
                        <div class="mt-2 p-2 bg-danger-50 dark:bg-danger-900/20 rounded">
                            <p class="text-xs text-danger-700 dark:text-danger-400">
                                🔴 {{ $rappelsVaccins->count() }} rappel(s) vaccin à faire
                            </p>
                        </div>
                    @endif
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
                        <dt class="text-gray-500">Poids actuel</dt>
                        <dd class="text-lg font-bold text-primary-600 dark:text-primary-400">
                            {{ number_format($record->poids_actuel_kg ?? 0, 1) }} kg
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Poids naissance</dt>
                        <dd class="font-medium">{{ $poidsNaissance ? number_format($poidsNaissance, 1) . ' kg' : '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">GMQ</dt>
                        <dd class="font-medium {{ $gmq && $gmq > 0 ? 'text-success-600' : ($gmq && $gmq < 0 ? 'text-danger-600' : '') }}">
                            {{ $gmq ? ($gmq > 0 ? '+' : '') . number_format($gmq, 2) . ' kg/j' : '—' }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Dernier pesage</dt>
                        <dd class="font-medium">{{ $dernierePesee?->date_pesee?->format('d/m/Y') ?? '—' }}</dd>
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
                        <dt class="text-gray-500">Valeur estimée</dt>
                        <dd class="text-lg font-bold text-success-600 dark:text-success-400">
                            {{ $record->valeur_estimee_eur ? number_format($record->valeur_estimee_eur, 2) . ' €' : '—' }}
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Coût d'élevage</dt>
                        <dd class="font-medium">{{ $record->prix_acquisition_eur ? number_format($record->prix_acquisition_eur, 2) . ' €' : '—' }}</dd>
                    </div>
                    @if($record->valeur_estimee_eur && $record->prix_acquisition_eur)
                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between">
                                <dt class="text-gray-500 text-xs">Marge potentielle</dt>
                                <dd class="font-bold text-xs {{ ($record->valeur_estimee_eur - $record->prix_acquisition_eur) >= 0 ? 'text-success-600' : 'text-danger-600' }}">
                                    {{ number_format($record->valeur_estimee_eur - $record->prix_acquisition_eur, 2) }} €
                                </dd>
                            </div>
                        </div>
                    @endif
                </dl>
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Onglets d'Historique
        ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex -mb-px">
                    <button 
                        onclick="document.getElementById('tab-sante').classList.remove('hidden'); document.getElementById('tab-alim').classList.add('hidden'); document.getElementById('tab-poids').classList.add('hidden'); document.getElementById('tab-repro').classList.add('hidden'); document.getElementById('tab-historique').classList.add('hidden');"
                        class="py-4 px-6 text-sm font-medium text-primary-600 border-b-2 border-primary-600 hover:text-primary-500">
                        🏥 Santé
                    </button>
                    <button 
                        onclick="document.getElementById('tab-sante').classList.add('hidden'); document.getElementById('tab-alim').classList.remove('hidden'); document.getElementById('tab-poids').classList.add('hidden'); document.getElementById('tab-repro').classList.add('hidden'); document.getElementById('tab-historique').classList.add('hidden');"
                        class="py-4 px-6 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                        🌾 Alimentation
                    </button>
                    <button 
                        onclick="document.getElementById('tab-sante').classList.add('hidden'); document.getElementById('tab-alim').classList.add('hidden'); document.getElementById('tab-poids').classList.remove('hidden'); document.getElementById('tab-repro').classList.add('hidden'); document.getElementById('tab-historique').classList.add('hidden');"
                        class="py-4 px-6 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                        ⚖️ Poids
                    </button>
                    <button 
                        onclick="document.getElementById('tab-sante').classList.add('hidden'); document.getElementById('tab-alim').classList.add('hidden'); document.getElementById('tab-poids').classList.add('hidden'); document.getElementById('tab-repro').classList.remove('hidden'); document.getElementById('tab-historique').classList.add('hidden');"
                        class="py-4 px-6 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                        🍼 Reproduction
                    </button>
                    <button 
                        onclick="document.getElementById('tab-sante').classList.add('hidden'); document.getElementById('tab-alim').classList.add('hidden'); document.getElementById('tab-poids').classList.add('hidden'); document.getElementById('tab-repro').classList.add('hidden'); document.getElementById('tab-historique').classList.remove('hidden');"
                        class="py-4 px-6 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">
                        📋 Historique Complet
                    </button>
                </nav>
            </div>

            <div class="p-6">
                {{-- Onglet Santé --}}
                <div id="tab-sante">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Historique de Santé</h3>
                        <x-filament::button color="danger" size="sm" icon="heroicon-o-plus">
                            Nouveau Soin
                        </x-filament::button>
                    </div>

                    @if($historiqueSante->count() > 0)
                        <div class="space-y-3">
                            @foreach($historiqueSante as $event)
                                <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div class="flex-shrink-0">
                                        <x-heroicon-o-heart class="w-6 h-6 text-danger-500" />
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="font-medium">{{ $event->type }}</p>
                                            <p class="text-sm text-gray-500">{{ $event->date_evenement?->format('d/m/Y') }}</p>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            {{ $event->description ?? $event->diagnostic ?? '—' }}
                                        </p>
                                        @if($event->veterinaire || $event->cout_eur)
                                            <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                                                @if($event->veterinaire)
                                                    <span>👨‍⚕️ {{ $event->veterinaire }}</span>
                                                @endif
                                                @if($event->cout_eur)
                                                    <span>💰 {{ number_format($event->cout_eur, 2) }} €</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Aucun événement de santé enregistré</p>
                    @endif
                </div>

                {{-- Onglet Alimentation --}}
                <div id="tab-alim" class="hidden">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Historique Alimentaire</h3>
                    </div>

                    @if($historiqueAlim->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="text-left py-2">Date</th>
                                        <th class="text-left py-2">Formule</th>
                                        <th class="text-left py-2">Quantité</th>
                                        <th class="text-left py-2">Lot Distribué</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($historiqueAlim as $dist)
                                        <tr class="border-b border-gray-100 dark:border-gray-800">
                                            <td class="py-2">{{ $dist->date_distribution?->format('d/m/Y') }}</td>
                                            <td class="py-2">{{ $dist->lotAliment?->formule?->nom ?? '—' }}</td>
                                            <td class="py-2 font-medium">{{ number_format($dist->quantite_kg, 1) }} kg</td>
                                            <td class="py-2">{{ $dist->lotAliment?->reference ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($moyenneQuotidienne)
                            <p class="text-sm text-gray-500 mt-3">
                                Moyenne: <strong>{{ number_format($moyenneQuotidienne, 1) }} kg/jour</strong>
                            </p>
                        @endif
                    @else
                        <p class="text-gray-500 text-center py-8">Aucune distribution enregistrée</p>
                    @endif
                </div>

                {{-- Onglet Poids --}}
                <div id="tab-poids" class="hidden">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Évolution du Poids</h3>
                    </div>

                    @if(count($evolutionPoids['data']) > 0)
                        <div class="h-64">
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
                                         @json($evolutionPoids['data']),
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
                                        legend: { display: false }
                                    },
                                    scales: {
                                        y: { beginAtZero: false }
                                    }
                                }
                            });
                        </script>
                    @else
                        <p class="text-gray-500 text-center py-8">Aucune pesée enregistrée</p>
                    @endif
                </div>

                {{-- Onglet Reproduction --}}
                <div id="tab-repro" class="hidden">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Historique de Reproduction</h3>
                    </div>

                    @if($record->sexe === 'M')
                        <div class="text-center py-8">
                            <x-heroicon-o-information-circle class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                            <p class="text-gray-600 dark:text-gray-400">
                                Cet animal est un mâle 
                                @if(str_contains($record->nom, 'castré') || str_contains($record->notes, 'castré'))
                                    castré destiné à l'engraissement.
                                @else
                                    reproducteur.
                                @endif
                            </p>
                            <p class="text-sm text-gray-500 mt-2">
                                Les données de reproduction ne sont pas applicables.
                            </p>
                        </div>
                    @elseif($record->sexe === 'F')
                        <p class="text-gray-500 text-center py-8">Aucune donnée de reproduction enregistrée</p>
                    @endif
                </div>

                {{-- Onglet Historique Complet --}}
                <div id="tab-historique" class="hidden">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Historique Complet</h3>
                        <x-filament::button color="primary" size="sm" icon="heroicon-o-document-arrow-down">
                            Exporter PDF
                        </x-filament::button>
                    </div>

                    @if(count($historiqueComplet) > 0)
                        <div class="relative border-l-2 border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                            @foreach($historiqueComplet as $event)
                                <div class="relative pl-6">
                                    <div class="absolute -left-2 top-0 w-4 h-4 rounded-full bg-{{ $event['color'] }}-500 border-2 border-white dark:border-gray-800"></div>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-shrink-0">
                                            <x-dynamic-component 
                                                :component="'heroicon-o-' . str_replace('heroicon-o-', '', $event['icon'])" 
                                                class="w-5 h-5 text-{{ $event['color'] }}-500" 
                                            />
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <p class="font-medium">{{ $event['label'] }}</p>
                                                <p class="text-sm text-gray-500">{{ $event['date']->format('d/m/Y') }}</p>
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
                        <p class="text-gray-500 text-center py-8">Aucun historique disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>