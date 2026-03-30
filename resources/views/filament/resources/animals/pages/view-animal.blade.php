<x-filament-panels::page>
    <div x-data="{ activeTab: 'identite' }" class="space-y-6">

        {{-- ─────────────────────────────────────
             En-tête Animal - Style amélioré
        ────────────────────────────────────── --}}
        <div
            class="bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800 dark:from-primary-800 dark:via-primary-900 dark:to-gray-900 rounded-2xl shadow-lg p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex items-start gap-5">
                    @if ($record->photo_url)
                        <img src="{{ $record->photo_url }}" alt="{{ $record->nom }}"
                            class="w-24 h-24 rounded-2xl object-cover shadow-lg ring-4 ring-white/20">
                    @else
                        <div
                            class="w-24 h-24 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-3xl font-bold shadow-lg ring-4 ring-white/20">
                            {{ strtoupper(substr($record->nom ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-white tracking-tight">
                            {{ $record->nom ?? 'Sans nom' }}
                        </h1>
                        <p class="text-white/80 mt-2 text-lg">
                            {{ ucfirst($record->espece) }}
                            @if ($record->race)
                                <span class="text-white/50 mx-2">|</span> {{ $record->race }}
                            @endif
                            <span class="text-white/50 mx-2">|</span>
                            <span class="inline-flex items-center gap-1">
                                {{ $record->sexe === 'M' ? '♂' : '♀' }} {{ $record->sexe === 'M' ? 'Mâle' : 'Femelle' }}
                            </span>
                        </p>
                        <div class="flex items-center gap-2 mt-3">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-mono bg-white/15 backdrop-blur-sm text-white">
                                🔖 {{ $record->numero_identification }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm text-white text-sm font-medium">
                        <x-heroicon-o-calendar class="w-4 h-4" />
                        {{ $record->date_naissance?->format('d/m/Y') ?? 'Inconnue' }}
                    </div>

                    @if ($age)
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm text-white text-sm font-medium">
                            <x-heroicon-o-clock class="w-4 h-4" />
                            {{ $age->y }} ans {{ $age->m }} mois
                        </div>
                    @endif

                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg {{ $record->lot ? 'bg-success-500/20 text-success-100' : 'bg-white/15 text-white' }} backdrop-blur-sm text-sm font-medium">
                        <x-heroicon-o-home class="w-4 h-4" />
                        {{ $record->lot?->nom ?? 'Sans lot' }}
                    </div>

                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium backdrop-blur-sm
                        {{ match ($record->statut) {
                            'actif' => 'bg-success-500/20 text-success-100',
                            'vendu' => 'bg-warning-500/20 text-warning-100',
                            'decede' => 'bg-danger-500/20 text-danger-100',
                            'abattu' => 'bg-gray-500/20 text-gray-100',
                            default => 'bg-white/15 text-white',
                        } }}">
                        <x-heroicon-o-check-circle class="w-4 h-4" />
                        {{ ucfirst($record->statut) }}
                    </div>

                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium backdrop-blur-sm
                        {{ match ($record->etat_sante) {
                            'bon' => 'bg-success-500/20 text-success-100',
                            'correct' => 'bg-primary-500/20 text-primary-100',
                            'faible' => 'bg-warning-500/20 text-warning-100',
                            'malade' => 'bg-danger-500/20 text-danger-100',
                            'critique' => 'bg-danger-500/20 text-danger-100',
                            default => 'bg-white/15 text-white',
                        } }}">
                        <x-heroicon-o-heart class="w-4 h-4" />
                        {{ ucfirst($record->etat_sante) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Tabs - Style moderne avec underline
        ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-2">
            <div class="flex flex-wrap gap-1">
                <button @click="activeTab = 'identite'"
                    :class="activeTab === 'identite' ?
                        'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-identification class="w-5 h-5" />
                    Identité
                </button>

                <button @click="activeTab = 'sante'"
                    :class="activeTab === 'sante' ?
                        'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-heart class="w-5 h-5" />
                    Santé
                </button>

                <button @click="activeTab = 'poids'"
                    :class="activeTab === 'poids' ?
                        'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-scale class="w-5 h-5" />
                    Poids
                </button>

                <button @click="activeTab = 'alim'"
                    :class="activeTab === 'alim' ?
                        'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-bolt class="w-5 h-5" />
                    Alimentation
                </button>

                <button @click="activeTab = 'repro'"
                    :class="activeTab === 'repro' ? 'bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-heart class="w-5 h-5" />
                    Reproduction
                </button>

                <button @click="activeTab = 'historique'"
                    :class="activeTab === 'historique' ? 'bg-info-100 dark:bg-info-900/30 text-info-700 dark:text-info-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-document-text class="w-5 h-5" />
                    Historique
                </button>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Identité
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'identite'" x-transition x-cloak>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- Identité --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                                <x-heroicon-o-identification class="w-5 h-5 text-primary-600 dark:text-primary-400" />
                            </div>
                            <span class="font-semibold">Informations</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-3">
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Nom</dt>
                            <dd class="font-semibold text-gray-900 dark:text-white">{{ $record->nom ?? '—' }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Espèce</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ ucfirst($record->espece) }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Race</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->race ?? '—' }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Sexe</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->sexe === 'M' ? '♂️ Mâle' : '♀️ Femelle' }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Robe</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->robe ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Né(e) le</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->date_naissance?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Emplacement --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                                <x-heroicon-o-map-pin class="w-5 h-5 text-info-600 dark:text-info-400" />
                            </div>
                            <span class="font-semibold">Emplacement</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-3">
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Lot Actuel</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $record->lot?->nom ?? '—' }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Enclos</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->metadata['enclos'] ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Bâtiment</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->metadata['batiment'] ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Poids --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                                <x-heroicon-o-scale class="w-5 h-5 text-success-600 dark:text-success-400" />
                            </div>
                            <span class="font-semibold">Poids</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-3">
                        <div
                            class="flex justify-between items-center py-2.5 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Poids actuel</dt>
                            <dd class="text-xl font-bold text-primary-600 dark:text-primary-400">
                                {{ number_format($record->poids_actuel_kg ?? 0, 1) }} kg
                            </dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Poids naissance</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $poidsNaissance ? number_format($poidsNaissance, 1) . ' kg' : '—' }}</dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">GMQ</dt>
                            <dd
                                class="font-semibold {{ $gmq && $gmq > 0 ? 'text-success-600 dark:text-success-400' : ($gmq && $gmq < 0 ? 'text-danger-600 dark:text-danger-400' : 'text-gray-900 dark:text-white') }}">
                                {{ $gmq ? ($gmq > 0 ? '↗ ' : '↘ ') . number_format($gmq, 2) . ' kg/j' : '—' }}
                            </dd>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Dernier pesage</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $dernierePesee?->date_pesee?->format('d/m/Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-filament::section>

                {{-- Valeur --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                                <x-heroicon-o-currency-euro class="w-5 h-5 text-success-600 dark:text-success-400" />
                            </div>
                            <span class="font-semibold">Valeur</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-3">
                        <div
                            class="flex justify-between items-center py-2.5 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Valeur estimée</dt>
                            <dd class="text-xl font-bold text-success-600 dark:text-success-400">
                                {{ $record->valeur_estimee_eur ? \App\Helpers\CurrencyHelper::formatFCFA($record->valeur_estimee_eur) : '—' }}
                            </dd>
                        </div>
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Coût d'élevage</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->prix_acquisition_eur ? \App\Helpers\CurrencyHelper::formatFCFA($record->prix_acquisition_eur) : '—' }}
                            </dd>
                        </div>
                        @if ($record->valeur_estimee_eur && $record->prix_acquisition_eur)
                            <div class="pt-3 mt-1">
                                <div class="flex justify-between items-center">
                                    <dt class="text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wide">Marge
                                        potentielle</dt>
                                    <dd
                                        class="font-bold text-sm px-2 py-1 rounded-md {{ $record->valeur_estimee_eur - $record->prix_acquisition_eur >= 0 ? 'bg-success-100 dark:bg-success-900/30 text-success-600 dark:text-success-400' : 'bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400' }}">
                                        {{ \App\Helpers\CurrencyHelper::formatFCFA($record->valeur_estimee_eur - $record->prix_acquisition_eur) }}
                                    </dd>
                                </div>
                            </div>
                        @endif
                    </dl>
                </x-filament::section>
            </div>

            {{-- Origine & Notes --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-warning-100 dark:bg-warning-900/30">
                                <x-heroicon-o-globe-alt class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                            </div>
                            <span class="font-semibold">Origine</span>
                        </div>
                    </x-slot>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        {{ $record->origine ?? 'Non renseignée' }}</p>
                </x-filament::section>

                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700">
                                <x-heroicon-o-document-text class="w-5 h-5 text-gray-600 dark:text-gray-400" />
                            </div>
                            <span class="font-semibold">Notes</span>
                        </div>
                    </x-slot>
                    @if (filled($record->notes))
                        <div
                            class="prose dark:prose-invert max-w-none text-sm text-gray-700 dark:text-gray-300 leading-relaxed">
                            {!! nl2br(e($record->notes)) !!}
                        </div>
                    @else
                        <p class="text-gray-400 dark:text-gray-500 italic text-center py-4">Aucune note renseignée</p>
                    @endif
                </x-filament::section>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Santé
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'sante'" x-transition x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- État de santé --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-danger-100 dark:bg-danger-900/30">
                                <x-heroicon-o-heart class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                            </div>
                            <span class="font-semibold">État de santé</span>
                        </div>
                    </x-slot>

                    <div class="space-y-4">
                        <div
                            class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400 text-sm">État général</span>
                            <x-filament::badge :color="match ($record->etat_sante) {
                                'bon' => 'success',
                                'correct' => 'primary',
                                'faible' => 'warning',
                                'malade' => 'danger',
                                'critique' => 'danger',
                                default => 'gray',
                            }" size="md" class="font-medium">
                                {{ ucfirst($record->etat_sante) }}
                            </x-filament::badge>
                        </div>
                        <div
                            class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400 text-sm">Dernier contrôle</span>
                            <span class="font-medium text-gray-900 dark:text-white">
                                {{ $historiqueSante->first()?->date_evenement?->format('d/m/Y') ?? '—' }}
                            </span>
                        </div>
                        @if ($traitementsEnCours->count() > 0)
                            <div
                                class="p-4 bg-warning-50 dark:bg-warning-900/20 rounded-xl border border-warning-200 dark:border-warning-800 flex items-start gap-3">
                                <x-heroicon-o-exclamation-triangle
                                    class="w-5 h-5 text-warning-600 dark:text-warning-400 flex-shrink-0 mt-0.5" />
                                <div>
                                    <p class="text-sm text-warning-800 dark:text-warning-300 font-semibold">
                                        {{ $traitementsEnCours->count() }} traitement(s) en cours
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($rappelsVaccins->count() > 0)
                            <div
                                class="p-4 bg-danger-50 dark:bg-danger-900/20 rounded-xl border border-danger-200 dark:border-danger-800 flex items-start gap-3">
                                <x-heroicon-o-bell-alert
                                    class="w-5 h-5 text-danger-600 dark:text-danger-400 flex-shrink-0 mt-0.5" />
                                <div>
                                    <p class="text-sm text-danger-800 dark:text-danger-300 font-semibold">
                                        {{ $rappelsVaccins->count() }} rappel(s) vaccin à prévoir
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </x-filament::section>

                {{-- Historique santé --}}
                <x-filament::section class="lg:col-span-2 shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                                <x-heroicon-o-clipboard class="w-5 h-5 text-info-600 dark:text-info-400" />
                            </div>
                            <span class="font-semibold">Historique des soins</span>
                        </div>
                    </x-slot>

                    @if ($historiqueSante->count() > 0)
                        <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                            @foreach ($historiqueSante as $event)
                                <div
                                    class="flex items-start gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700/50 dark:to-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-600 hover:shadow-md transition-all duration-200">
                                    <div class="flex-shrink-0">
                                        <div class="p-2 bg-danger-100 dark:bg-danger-900/30 rounded-lg">
                                            <x-heroicon-o-heart class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-4 mb-2">
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $event->type }}
                                            </p>
                                            <p
                                                class="text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap bg-white dark:bg-gray-800 px-2 py-1 rounded-md">
                                                {{ $event->date_evenement?->format('d/m/Y') }}
                                            </p>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                            {{ $event->description ?? ($event->diagnostic ?? '—') }}
                                        </p>
                                        @if ($event->veterinaire || $event->cout_eur)
                                            <div class="flex items-center gap-3 text-xs">
                                                @if ($event->veterinaire)
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-1 bg-white dark:bg-gray-800 rounded-md text-gray-600 dark:text-gray-400">
                                                        <x-heroicon-o-user class="w-3 h-3" />
                                                        {{ $event->veterinaire }}
                                                    </span>
                                                @endif
                                                @if ($event->cout_eur)
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-1 bg-white dark:bg-gray-800 rounded-md text-gray-600 dark:text-gray-400">
                                                        <x-heroicon-o-currency-euro class="w-3 h-3" />
                                                        {{ \App\Helpers\CurrencyHelper::formatFCFA($event->cout_eur, 0) }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-700 rounded-full mb-4">
                                <x-heroicon-o-heart class="w-10 h-10 text-gray-400" />
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun événement de santé enregistré
                            </p>
                        </div>
                    @endif
                </x-filament::section>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Poids
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'poids'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                            <x-heroicon-o-chart-bar class="w-5 h-5 text-success-600 dark:text-success-400" />
                        </div>
                        <span class="font-semibold">Évolution du Poids</span>
                    </div>
                </x-slot>

                @if (count($evolutionPoids['data']) > 0)
                    <div
                        class="h-80 bg-gradient-to-b from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-xl p-4">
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
                                    borderWidth: 3,
                                    pointBackgroundColor: '#10B981',
                                    pointBorderColor: '#fff',
                                    pointBorderWidth: 2,
                                    pointRadius: 5,
                                    pointHoverRadius: 7,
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
                                    },
                                    tooltip: {
                                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                        padding: 12,
                                        titleFont: {
                                            size: 14
                                        },
                                        bodyFont: {
                                            size: 13
                                        },
                                        cornerRadius: 8,
                                        displayColors: false,
                                        callbacks: {
                                            label: function(context) {
                                                return context.parsed.y.toFixed(1) + ' kg';
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: false,
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.05)'
                                        },
                                        ticks: {
                                            font: {
                                                size: 12
                                            },
                                            callback: function(value) {
                                                return value + ' kg';
                                            }
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false
                                        },
                                        ticks: {
                                            font: {
                                                size: 12
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-scale class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune pesée enregistrée</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Commencez par ajouter des données de
                            poids</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Alimentation
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'alim'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-warning-100 dark:bg-warning-900/30">
                            <x-heroicon-o-bolt class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                        </div>
                        <span class="font-semibold">Historique Alimentaire</span>
                    </div>
                </x-slot>

                @if ($historiqueAlim->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Date</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Formule</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Quantité</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Lot Distribué</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($historiqueAlim as $dist)
                                    <tr
                                        class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="py-3 px-3 text-gray-900 dark:text-white font-medium">
                                            {{ $dist->date_distribution?->format('d/m/Y') }}</td>
                                        <td class="py-3 px-3 text-gray-900 dark:text-white">
                                            {{ $dist->lotAliment?->formule?->nom ?? '—' }}</td>
                                        <td class="py-3 px-3">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 font-semibold text-xs">
                                                <x-heroicon-o-scale class="w-3.5 h-3.5 mr-1" />
                                                {{ number_format($dist->quantite_kg, 1) }} kg
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-gray-900 dark:text-white">
                                            {{ $dist->lotAliment?->reference ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($moyenneQuotidienne)
                        <div
                            class="mt-5 p-5 bg-gradient-to-r from-primary-50 to-primary-100/50 dark:from-primary-900/20 dark:to-primary-900/10 rounded-xl border border-primary-200 dark:border-primary-800">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-primary-500 rounded-lg">
                                        <x-heroicon-o-chart-bar class="w-5 h-5 text-white" />
                                    </div>
                                    <span class="text-sm text-primary-700 dark:text-primary-300 font-medium">Moyenne
                                        quotidienne</span>
                                </div>
                                <span class="text-2xl font-bold text-primary-700 dark:text-primary-400">
                                    {{ number_format($moyenneQuotidienne, 1) }} kg/jour
                                </span>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-bolt class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune distribution enregistrée</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Commencez par ajouter des
                            distributions d'aliments</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Reproduction
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'repro'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-pink-100 dark:bg-pink-900/30">
                            <x-heroicon-o-heart class="w-5 h-5 text-pink-600 dark:text-pink-400" />
                        </div>
                        <span class="font-semibold">Historique de Reproduction</span>
                    </div>
                </x-slot>

                @if ($record->sexe === 'M')
                    <div
                        class="text-center py-16 bg-gradient-to-b from-blue-50 to-white dark:from-blue-900/20 dark:to-gray-800 rounded-xl">
                        <div class="inline-flex p-5 bg-blue-100 dark:bg-blue-900/30 rounded-full mb-5">
                            <x-heroicon-o-identification class="w-12 h-12 text-blue-600 dark:text-blue-400" />
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 text-lg font-medium">
                            Cet animal est un mâle
                            @if (str_contains($record->nom, 'castré') || str_contains($record->notes, 'castré'))
                                <span class="text-blue-600 dark:text-blue-400">castré destiné à l'engraissement</span>.
                            @else
                                <span class="text-blue-600 dark:text-blue-400">reproducteur</span>.
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-3">
                            Les données de reproduction ne sont pas applicables.
                        </p>
                    </div>
                @elseif($record->sexe === 'F')
                    <div
                        class="text-center py-16 bg-gradient-to-b from-pink-50 to-white dark:from-pink-900/20 dark:to-gray-800 rounded-xl">
                        <div class="inline-flex p-5 bg-pink-100 dark:bg-pink-900/30 rounded-full mb-5">
                            <x-heroicon-o-heart class="w-12 h-12 text-pink-600 dark:text-pink-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucune donnée de reproduction
                            enregistrée</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">Ajoutez des événements de reproduction
                            pour suivre le cycle de l'animal</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Historique
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'historique'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                            <x-heroicon-o-document-text class="w-5 h-5 text-info-600 dark:text-info-400" />
                        </div>
                        <span class="font-semibold">Historique Complet</span>
                    </div>
                </x-slot>

                @if (count($historiqueComplet) > 0)
                    <div class="relative max-h-[600px] overflow-y-auto pr-2">
                        <div
                            class="absolute left-6 top-0 bottom-0 w-0.5 bg-gradient-to-b from-primary-500 via-primary-500 to-gray-300 dark:to-gray-600">
                        </div>
                        <div class="space-y-6">
                            @foreach ($historiqueComplet as $event)
                                <div class="relative pl-14">
                                    <div
                                        class="absolute left-3 top-1 w-6 h-6 rounded-full bg-{{ $event['color'] }}-500 border-4 border-white dark:border-gray-800 shadow-md flex items-center justify-center">
                                        <x-dynamic-component :component="'heroicon-s-' . str_replace('heroicon-o-', '', $event['icon'])" class="w-3.5 h-3.5 text-white" />
                                    </div>
                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white dark:from-gray-700/50 dark:to-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-600 hover:shadow-md transition-all duration-200">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="font-semibold text-gray-900 dark:text-white">
                                                {{ $event['label'] }}
                                            </p>
                                            <p
                                                class="text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 px-2.5 py-1 rounded-md">
                                                {{ $event['date']->format('d/m/Y') }}
                                            </p>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                            {{ $event['description'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-document-text class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Aucun historique disponible</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">L'historique de l'animal apparaîtra
                            ici</p>
                    </div>
                @endif
            </x-filament::section>
        </div>

    </div>
</x-filament-panels::page>
