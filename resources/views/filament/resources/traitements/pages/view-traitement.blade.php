<x-filament-panels::page>
    <div x-data="{ activeTab: 'resume' }" class="space-y-6">

        {{-- ─────────────────────────────────────
             En-tête Traitement
        ────────────────────────────────────── --}}
        <div
            class="bg-gradient-to-r from-warning-600 via-warning-700 to-warning-800 dark:from-warning-800 dark:via-warning-900 dark:to-gray-900 rounded-2xl shadow-lg p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex items-start gap-5">
                    <div
                        class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg ring-4 ring-white/20">
                        <x-heroicon-o-beaker class="w-10 h-10 text-white" />
                    </div>
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-white tracking-tight">
                            {{ $record->medicament }}
                        </h1>
                        @if ($record->substance_active)
                            <p class="text-white/80 mt-1 text-lg">
                                {{ $record->substance_active }}
                            </p>
                        @endif
                        <div class="flex items-center gap-2 mt-3">
                            @if ($this->animal)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-mono bg-white/15 backdrop-blur-sm text-white">
                                    🔖 {{ $this->animal->numero_identification }}
                                </span>
                            @endif
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-mono bg-white/15 backdrop-blur-sm text-white">
                                💉 {{ ucfirst(str_replace('_', ' ', $record->voie_administration)) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $statut = $this->statut;
                    @endphp
                    <x-filament::badge :color="match ($statut) {
                        'en_cours' => 'warning',
                        'termine' => 'success',
                        'incomplete' => 'danger',
                        default => 'gray',
                    }" size="lg" class="font-semibold">
                        @if ($statut === 'en_cours')
                            ⏳ En cours
                        @elseif($statut === 'termine')
                            ✓ Terminé
                        @else
                            ⚠️ Incomplet
                        @endif
                    </x-filament::badge>

                    @if ($this->joursRestants > 0)
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm text-white text-sm font-medium">
                            <x-heroicon-o-clock class="w-4 h-4" />
                            {{ $this->joursRestants }} jour(s) restant(s)
                        </div>
                    @endif

                    @if ($this->attenteViandeActive || $this->attenteLaitActive)
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-danger-500/20 text-danger-100 backdrop-blur-sm text-sm font-medium">
                            <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                            Délai d'attente actif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Tabs de navigation
        ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-2">
            <div class="flex flex-wrap gap-1">
                <button @click="activeTab = 'resume'"
                    :class="activeTab === 'resume' ?
                        'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-document-text class="w-5 h-5" />
                    Résumé
                </button>

                <button @click="activeTab = 'suivis'"
                    :class="activeTab === 'suivis' ?
                        'bg-info-100 dark:bg-info-900/30 text-info-700 dark:text-info-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
                    Suivis
                    @if ($this->suivisNonAdministres->count() > 0)
                        <x-filament::badge color="danger" size="sm" class="ml-1">
                            {{ $this->suivisNonAdministres->count() }}
                        </x-filament::badge>
                    @endif
                </button>

                <button @click="activeTab = 'attente'"
                    :class="activeTab === 'attente' ?
                        'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-stop class="w-5 h-5" />
                    Délais d'attente
                </button>

                <button @click="activeTab = 'event'"
                    :class="activeTab === 'event' ?
                        'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-heart class="w-5 h-5" />
                    Événement
                </button>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Résumé
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'resume'" x-transition x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Informations traitement --}}
                <x-filament::section class="lg:col-span-2 shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-warning-100 dark:bg-warning-900/30">
                                <x-heroicon-o-beaker class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                            </div>
                            <span class="font-semibold">Informations du traitement</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-beaker class="w-4 h-4 inline mr-1" />
                                    Médicament
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ $record->medicament }}
                                </dd>
                            </div>

                            @if ($record->substance_active)
                                <div>
                                    <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                        {{-- <x-heroicon-o-pill  /> --}}
                                        <svg fill="#000000" class="w-4 h-4 inline mr-1" viewBox="0 0 256 256"
                                            id="Flat" xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M210.82861,45.17139a49.25561,49.25561,0,0,0-69.65722,0l-96,96a49.25509,49.25509,0,0,0,69.65722,69.65722l96-96A49.31171,49.31171,0,0,0,210.82861,45.17139Zm-101.65722,160a41.25458,41.25458,0,0,1-58.34278-58.34278L96,101.657,154.34277,160Zm96-96L160,154.343,101.65723,96l45.17138-45.17139a41.25458,41.25458,0,0,1,58.34278,58.34278ZM187.3623,85.70654a3.99987,3.99987,0,0,1-.09814,5.65576l-24.41553,23.584a4.00017,4.00017,0,0,1-5.55859-5.75391l24.416-23.584A3.99914,3.99914,0,0,1,187.3623,85.70654Z">
                                                </path>
                                            </g>
                                        </svg>
                                        Substance active
                                    </dt>
                                    <dd class="text-gray-900 dark:text-white font-medium">
                                        {{ $record->substance_active }}
                                    </dd>
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-adjustments-horizontal class="w-4 h-4 inline mr-1" />
                                    Dosage
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ $record->dosage }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-arrow-right class="w-4 h-4 inline mr-1" />
                                    Voie
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ ucfirst(str_replace('_', ' ', $record->voie_administration)) }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-clock class="w-4 h-4 inline mr-1" />
                                    Fréquence
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ $record->frequence ?? '—' }}
                                </dd>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-calendar class="w-4 h-4 inline mr-1" />
                                    Date de début
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ $record->date_debut?->format('d/m/Y') ?? '—' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                    <x-heroicon-o-calendar-days class="w-4 h-4 inline mr-1" />
                                    Date de fin
                                </dt>
                                <dd class="text-gray-900 dark:text-white font-medium">
                                    {{ $record->date_fin?->format('d/m/Y') ?? '—' }}
                                </dd>
                            </div>
                        </div>

                        @if ($record->lot_medicament || $record->date_expiration_medicament)
                            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                @if ($record->lot_medicament)
                                    <div>
                                        <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                            <x-heroicon-o-tag class="w-4 h-4 inline mr-1" />
                                            N° Lot
                                        </dt>
                                        <dd class="text-gray-900 dark:text-white font-medium">
                                            {{ $record->lot_medicament }}
                                        </dd>
                                    </div>
                                @endif

                                @if ($record->date_expiration_medicament)
                                    <div>
                                        <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                            <x-heroicon-o-exclamation-triangle class="w-4 h-4 inline mr-1" />
                                            Expiration
                                        </dt>
                                        <dd
                                            class="text-gray-900 dark:text-white font-medium {{ $record->date_expiration_medicament < now() ? 'text-danger-600' : '' }}">
                                            {{ $record->date_expiration_medicament?->format('d/m/Y') ?? '—' }}
                                        </dd>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </dl>
                </x-filament::section>

                {{-- Progression --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                                <x-heroicon-o-chart-bar class="w-5 h-5 text-info-600 dark:text-info-400" />
                            </div>
                            <span class="font-semibold">Progression</span>
                        </div>
                    </x-slot>

                    <div class="space-y-4">
                        <div class="text-center">
                            <p class="text-4xl font-bold text-warning-600 dark:text-warning-400">
                                {{ $this->progression }}%
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $this->suivisAdministres->count() }} / {{ $record->duree_jours }} doses
                            </p>
                        </div>

                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-warning-500 to-warning-600 transition-all duration-500"
                                style="width: {{ $this->progression }}%"></div>
                        </div>

                        <div class="space-y-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Administrées</span>
                                <x-filament::badge color="success" size="sm">
                                    {{ $this->suivisAdministres->count() }}
                                </x-filament::badge>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">En attente</span>
                                <x-filament::badge color="danger" size="sm">
                                    {{ $this->suivisNonAdministres->count() }}
                                </x-filament::badge>
                            </div>
                        </div>
                    </div>
                </x-filament::section>
            </div>

            {{-- Animal et coût --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                                <x-heroicon-o-identification class="w-5 h-5 text-primary-600 dark:text-primary-400" />
                            </div>
                            <span class="font-semibold">Animal traité</span>
                        </div>
                    </x-slot>

                    @if ($this->animal)
                        <div class="flex items-center gap-4">
                            <div
                                class="w-16 h-16 rounded-xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                @if ($this->animal->photo_url)
                                    <img src="{{ $this->animal->photo_url }}" alt="{{ $this->animal->nom }}"
                                        class="w-full h-full rounded-xl object-cover">
                                @else
                                    <x-heroicon-o-identification
                                        class="w-8 h-8 text-primary-600 dark:text-primary-400" />
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 dark:text-white">
                                    {{ $this->animal->nom ?? 'Sans nom' }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $this->animal->numero_identification }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    {{ ucfirst($this->animal->espece) }}
                                    @if ($this->animal->race)
                                        - {{ $this->animal->race }}
                                    @endif
                                </p>
                            </div>
                            <x-filament::button tag="a" size="sm" color="primary"
                                href="{{ route('filament.app.resources.animaux.view', $this->animal) }}">
                                <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
                                Voir
                            </x-filament::button>
                        </div>
                    @else
                        <p class="text-gray-400 dark:text-gray-500 text-center py-4">
                            Animal non disponible
                        </p>
                    @endif
                </x-filament::section>

                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                                <x-heroicon-o-currency-euro class="w-5 h-5 text-success-600 dark:text-success-400" />
                            </div>
                            <span class="font-semibold">Coût</span>
                        </div>
                    </x-slot>

                    <div class="text-center py-4">
                        <p class="text-3xl font-bold text-success-600 dark:text-success-400">
                            {{ \App\Helpers\CurrencyHelper::formatFCFA($record->cout_eur, 0) }}
                        </p>
                        @if ($record->cout_eur)
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                Coût total du traitement
                            </p>
                        @endif
                    </div>
                </x-filament::section>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Suivis
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'suivis'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                            <x-heroicon-o-clipboard-document-list class="w-5 h-5 text-info-600 dark:text-info-400" />
                        </div>
                        <span class="font-semibold">Suivi des administrations</span>
                    </div>
                </x-slot>

                @if ($record->suivis->count() > 0)
                    <div class="space-y-4">
                        <div class="grid grid-cols-7 gap-2">
                            @for ($i = 0; $i < $record->duree_jours; $i++)
                                @php
                                    $dateSuivi = $record->date_debut->copy()->addDays($i);
                                    $suivi = $record->suivis->firstWhere('date_suivi', $dateSuivi);
                                @endphp
                                <div
                                    class="text-center p-3 rounded-xl {{ $suivi ? ($suivi->administre ? 'bg-success-100 dark:bg-success-900/30 border-2 border-success-500' : 'bg-danger-100 dark:bg-danger-900/30 border-2 border-danger-500') : 'bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600' }}">
                                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                        J{{ $i + 1 }}
                                    </p>
                                    <p class="text-sm font-bold text-gray-900 dark:text-white">
                                        {{ $dateSuivi->format('d/m') }}
                                    </p>
                                    @if ($suivi)
                                        @if ($suivi->administre)
                                            <x-heroicon-o-check-circle
                                                class="w-6 h-6 text-success-600 dark:text-success-400 mx-auto mt-1" />
                                        @else
                                            <x-heroicon-o-x-circle
                                                class="w-6 h-6 text-danger-600 dark:text-danger-400 mx-auto mt-1" />
                                        @endif
                                    @else
                                        <x-heroicon-o-minus-circle class="w-6 h-6 text-gray-400 mx-auto mt-1" />
                                    @endif
                                    @if ($suivi && $suivi->note)
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 italic px-1">
                                            {{ Str::limit($suivi->note, 40) }}
                                        </p>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- Légende --}}
                    <div
                        class="mt-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-600">
                        <h5 class="font-semibold text-gray-700 dark:text-gray-300 mb-3 text-sm">Légende :</h5>
                        <div class="flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-success-100 dark:bg-success-900/30 border-2 border-success-500 flex items-center justify-center">
                                    <x-heroicon-o-check-circle
                                        class="w-5 h-5 text-success-600 dark:text-success-400" />
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">Administré</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-danger-100 dark:bg-danger-900/30 border-2 border-danger-500 flex items-center justify-center">
                                    <x-heroicon-o-x-circle class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">Non administré</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center">
                                    <x-heroicon-o-minus-circle class="w-5 h-5 text-gray-400" />
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">Non planifié</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-clipboard-document-list class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">
                            Aucun suivi enregistré pour ce traitement
                        </p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">
                            Les suivis sont créés automatiquement pour chaque jour du traitement
                        </p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Délais d'attente
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'attente'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-danger-100 dark:bg-danger-900/30">
                            <x-heroicon-o-stop class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                        </div>
                        <span class="font-semibold">Délais d'attente avant consommation</span>
                    </div>
                </x-slot>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Viande --}}
                    <div
                        class="p-6 rounded-xl border-2 {{ $this->attenteViandeActive ? 'border-danger-500 bg-danger-50 dark:bg-danger-900/20' : 'border-success-500 bg-success-50 dark:bg-success-900/20' }}">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-lg text-gray-900 dark:text-white">
                                🥩 Viande
                            </h4>
                            @if ($this->attenteViandeActive)
                                <x-filament::badge color="danger" size="lg">
                                    ⚠️ En attente
                                </x-filament::badge>
                            @else
                                <x-filament::badge color="success" size="lg">
                                    ✓ Autorisé
                                </x-filament::badge>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Délai initial</span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ $record->delai_attente_viande_jours }} jours
                                </span>
                            </div>

                            @if ($this->attenteViandeActive)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Jours restants</span>
                                    <span class="font-bold text-danger-600 dark:text-danger-400">
                                        {{ $this->joursAttenteViandeRestants }} jours
                                    </span>
                                </div>

                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                        Fin d'attente le
                                    </p>
                                    <p class="text-lg font-bold text-danger-600 dark:text-danger-400">
                                        {{ $record->fin_attente_viande?->format('d/m/Y') ?? '—' }}
                                    </p>
                                </div>
                            @else
                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Délai d'attente terminé le
                                    </p>
                                    <p class="text-lg font-bold text-success-600 dark:text-success-400">
                                        {{ $record->fin_attente_viande?->format('d/m/Y') ?? '—' }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Lait --}}
                    <div
                        class="p-6 rounded-xl border-2 {{ $this->attenteLaitActive ? 'border-danger-500 bg-danger-50 dark:bg-danger-900/20' : 'border-success-500 bg-success-50 dark:bg-success-900/20' }}">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-lg text-gray-900 dark:text-white">
                                🥛 Lait
                            </h4>
                            @if ($this->attenteLaitActive)
                                <x-filament::badge color="danger" size="lg">
                                    ⚠️ En attente
                                </x-filament::badge>
                            @else
                                <x-filament::badge color="success" size="lg">
                                    ✓ Autorisé
                                </x-filament::badge>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Délai initial</span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ $record->delai_attente_lait_jours }} jours
                                </span>
                            </div>

                            @if ($this->attenteLaitActive)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Jours restants</span>
                                    <span class="font-bold text-danger-600 dark:text-danger-400">
                                        {{ $this->joursAttenteLaitRestants }} jours
                                    </span>
                                </div>

                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                        Fin d'attente le
                                    </p>
                                    <p class="text-lg font-bold text-danger-600 dark:text-danger-400">
                                        {{ $record->fin_attente_lait?->format('d/m/Y') ?? '—' }}
                                    </p>
                                </div>
                            @else
                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Délai d'attente terminé le
                                    </p>
                                    <p class="text-lg font-bold text-success-600 dark:text-success-400">
                                        {{ $record->fin_attente_lait?->format('d/m/Y') ?? '—' }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Alertes --}}
                @if ($this->attenteViandeActive || $this->attenteLaitActive)
                    <div
                        class="mt-6 p-5 bg-danger-50 dark:bg-danger-900/20 rounded-xl border border-danger-200 dark:border-danger-800">
                        <div class="flex items-start gap-3">
                            <x-heroicon-o-exclamation-triangle
                                class="w-6 h-6 text-danger-600 dark:text-danger-400 flex-shrink-0 mt-0.5" />
                            <div>
                                <h5 class="font-semibold text-danger-800 dark:text-danger-300 mb-2">
                                    ⚠️ Attention - Délais d'attente en cours
                                </h5>
                                <p class="text-sm text-danger-700 dark:text-danger-400">
                                    @if ($this->attenteViandeActive && $this->attenteLaitActive)
                                        La consommation de la viande et du lait de cet animal est
                                        <strong>interdite</strong>
                                        jusqu'à la fin des délais d'attente.
                                    @elseif($this->attenteViandeActive)
                                        La consommation de la viande de cet animal est <strong>interdite</strong>
                                        jusqu'à la fin du délai d'attente.
                                    @else
                                        La consommation du lait de cet animal est <strong>interdite</strong>
                                        jusqu'à la fin du délai d'attente.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Événement
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'event'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-primary-100 dark:bg-primary-900/30">
                            <x-heroicon-o-heart class="w-5 h-5 text-primary-600 dark:text-primary-400" />
                        </div>
                        <span class="font-semibold">Événement de santé associé</span>
                    </div>
                </x-slot>

                @if ($this->evenement)
                    <div class="space-y-4">
                        <div
                            class="flex items-center justify-between p-4 bg-primary-50 dark:bg-primary-900/20 rounded-xl border border-primary-200 dark:border-primary-800">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-14 h-14 rounded-xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                    <x-dynamic-component :component="$this->evenement->type === 'maladie' ? 'heroicon-o-bug-ant' : 'heroicon-o-heart'"
                                        class="w-7 h-7 text-primary-600 dark:text-primary-400" />
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ ucfirst(str_replace('_', ' ', $this->evenement->type)) }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $this->evenement->date_evenement?->format('d/m/Y') ?? '—' }}
                                    </p>
                                </div>
                            </div>
                            <x-filament::badge :color="match ($this->evenement->statut) {
                                'ouvert' => 'info',
                                'en_cours' => 'warning',
                                'resolu' => 'success',
                                'chronique' => 'danger',
                                default => 'gray',
                            }" size="lg">
                                {{ ucfirst(str_replace('_', ' ', $this->evenement->statut)) }}
                            </x-filament::badge>
                        </div>

                        @if ($this->evenement->diagnostic)
                            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                                <h5 class="font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    <x-heroicon-o-clipboard-document-check class="w-4 h-4 inline mr-1" />
                                    Diagnostic
                                </h5>
                                <p class="text-gray-700 dark:text-gray-300">
                                    {{ $this->evenement->diagnostic }}
                                </p>
                            </div>
                        @endif

                        @if ($this->evenement->symptomes && is_array($this->evenement->symptomes))
                            <div>
                                <h5 class="font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4 inline mr-1" />
                                    Symptômes
                                </h5>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($this->evenement->symptomes as $symptome)
                                        <x-filament::badge color="danger" size="md">
                                            {{ ucfirst($symptome) }}
                                        </x-filament::badge>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <x-filament::button tag="a" color="primary"
                                href="{{ route('filament.app.resources.evenements-sante.view', $this->evenement) }}">
                                <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
                                Voir l'événement complet
                            </x-filament::button>
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-heart class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">
                            Aucun événement de santé associé
                        </p>
                    </div>
                @endif
            </x-filament::section>
        </div>

    </div>
</x-filament-panels::page>
