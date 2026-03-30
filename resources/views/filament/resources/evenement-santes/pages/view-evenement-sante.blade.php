<x-filament-panels::page>
    <div x-data="{ activeTab: 'resume' }" class="space-y-6">

        {{-- ─────────────────────────────────────
             En-tête Événement de Santé
        ────────────────────────────────────── --}}
        <div
            class="bg-gradient-to-r from-danger-600 via-danger-700 to-danger-800 dark:from-danger-800 dark:via-danger-900 dark:to-gray-900 rounded-2xl shadow-lg p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="flex items-start gap-5">
                    <div
                        class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg ring-4 ring-white/20">
                        <x-dynamic-component :component="$this->typeIcon"
                            class="w-10 h-10 text-white" />
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-2xl font-bold text-white tracking-tight">
                                {{ ucfirst($record->type) }}
                            </h1>
                            <x-filament::badge :color="$this->statutBadgeColor" size="lg" class="font-semibold">
                                {{ ucfirst(str_replace('_', ' ', $record->statut)) }}
                            </x-filament::badge>
                        </div>
                        <p class="text-white/80 mt-1 text-lg">
                            @if ($this->animal)
                                <span class="inline-flex items-center gap-2">
                                    <x-heroicon-o-identification class="w-5 h-5" />
                                    {{ $this->animal->numero_identification }}
                                    @if ($this->animal->nom)
                                        - {{ $this->animal->nom }}
                                    @endif
                                </span>
                            @endif
                        </p>
                        <div class="flex items-center gap-2 mt-3">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-mono bg-white/15 backdrop-blur-sm text-white">
                                📅 {{ $record->date_evenement?->format('d/m/Y H:i') ?? 'Inconnue' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($record->veterinaire)
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm text-white text-sm font-medium">
                            <x-heroicon-o-user class="w-4 h-4" />
                            {{ $record->veterinaire }}
                        </div>
                    @endif

                    @if ($record->date_fin)
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm text-white text-sm font-medium">
                            <x-heroicon-o-clock class="w-4 h-4" />
                            {{ $this->duree ?? 'Durée inconnue' }}
                        </div>
                    @endif

                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-success-500/20 text-success-100 backdrop-blur-sm text-sm font-medium">
                        <x-heroicon-o-currency-euro class="w-4 h-4" />
                        {{ \App\Helpers\CurrencyHelper::formatFCFA($this->coutTotal) }}
                    </div>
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
                        'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-document-text class="w-5 h-5" />
                    Résumé
                </button>

                <button @click="activeTab = 'traitements'"
                    :class="activeTab === 'traitements' ?
                        'bg-warning-100 dark:bg-warning-900/30 text-warning-700 dark:text-warning-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-beaker class="w-5 h-5" />
                    Traitements
                    @if ($this->traitementsEnCours->count() > 0)
                        <x-filament::badge color="danger" size="sm" class="ml-1">
                            {{ $this->traitementsEnCours->count() }}
                        </x-filament::badge>
                    @endif
                </button>

                <button @click="activeTab = 'suivis'"
                    :class="activeTab === 'suivis' ?
                        'bg-info-100 dark:bg-info-900/30 text-info-700 dark:text-info-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-clipboard-document-list class="w-5 h-5" />
                    Suivis
                </button>

                <button @click="activeTab = 'vaccinations'"
                    :class="activeTab === 'vaccinations' ?
                        'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-400' :
                        'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200">
                    <x-heroicon-o-beaker class="w-5 h-5" />
                    Vaccinations
                </button>
            </div>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Résumé
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'resume'" x-transition x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Informations cliniques --}}
                <x-filament::section class="lg:col-span-2 shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-danger-100 dark:bg-danger-900/30">
                                <x-heroicon-o-heart class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                            </div>
                            <span class="font-semibold">Informations Cliniques</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-4">
                        @if ($record->symptomes && is_array($record->symptomes))
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                    <x-heroicon-o-exclamation-triangle class="w-4 h-4 inline mr-1" />
                                    Symptômes observés
                                </dt>
                                <dd class="flex flex-wrap gap-2">
                                    @foreach ($record->symptomes as $symptome)
                                        <x-filament::badge color="danger" size="md">
                                            {{ ucfirst($symptome) }}
                                        </x-filament::badge>
                                    @endforeach
                                </dd>
                            </div>
                        @endif

                        @if ($record->diagnostic)
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                    <x-heroicon-o-clipboard-document-check class="w-4 h-4 inline mr-1" />
                                    Diagnostic
                                </dt>
                                <dd class="text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 rounded-lg p-3">
                                    {{ $record->diagnostic }}
                                </dd>
                            </div>
                        @endif

                        @if ($record->description)
                            <div>
                                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">
                                    <x-heroicon-o-document-text class="w-4 h-4 inline mr-1" />
                                    Description détaillée
                                </dt>
                                <dd class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    {!! nl2br(e($record->description)) !!}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </x-filament::section>

                {{-- Informations générales --}}
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-info-100 dark:bg-info-900/30">
                                <x-heroicon-o-information-circle class="w-5 h-5 text-info-600 dark:text-info-400" />
                            </div>
                            <span class="font-semibold">Général</span>
                        </div>
                    </x-slot>

                    <dl class="space-y-3">
                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Animal concerné</dt>
                            @if ($this->animal)
                                <dd class="font-medium text-gray-900 dark:text-white">
                                    <x-heroicon-o-link class="w-4 h-4 inline mr-1" />
                                    <a href="{{ route('filament.app.resources.animaux.view', $this->animal) }}"
                                        class="text-primary-600 dark:text-primary-400 hover:underline">
                                        {{ $this->animal->numero_identification }}
                                    </a>
                                </dd>
                            @else
                                <dd class="text-gray-400 dark:text-gray-500 italic">Animal supprimé</dd>
                            @endif
                        </div>

                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Type d'événement</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                <x-filament::badge color="primary" size="md">
                                    {{ ucfirst(str_replace('_', ' ', $record->type)) }}
                                </x-filament::badge>
                            </dd>
                        </div>

                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Statut</dt>
                            <dd>
                                <x-filament::badge :color="$this->statutBadgeColor" size="md">
                                    {{ ucfirst(str_replace('_', ' ', $record->statut)) }}
                                </x-filament::badge>
                            </dd>
                        </div>

                        <div
                            class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Date de l'événement</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">
                                {{ $record->date_evenement?->format('d/m/Y H:i') ?? '—' }}
                            </dd>
                        </div>

                        @if ($record->date_fin)
                            <div
                                class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400 text-sm">Date de résolution</dt>
                                <dd class="font-medium text-gray-900 dark:text-white">
                                    {{ $record->date_fin?->format('d/m/Y') ?? '—' }}
                                </dd>
                            </div>
                        @endif

                        @if ($record->veterinaire)
                            <div
                                class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                                <dt class="text-gray-500 dark:text-gray-400 text-sm">Vétérinaire</dt>
                                <dd class="font-medium text-gray-900 dark:text-white">
                                    {{ $record->veterinaire }}
                                </dd>
                            </div>
                        @endif

                        <div
                            class="flex justify-between items-center py-2">
                            <dt class="text-gray-500 dark:text-gray-400 text-sm">Coût total</dt>
                            <dd class="text-lg font-bold text-success-600 dark:text-success-400">
                                {{ \App\Helpers\CurrencyHelper::formatFCFA($this->coutTotal) }}
                            </dd>
                        </div>
                    </dl>
                </x-filament::section>
            </div>

            {{-- Résumé des traitements et vaccinations --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-warning-100 dark:bg-warning-900/30">
                                <x-heroicon-o-beaker class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                            </div>
                            <span class="font-semibold">Traitements associés</span>
                        </div>
                    </x-slot>

                    @if ($this->traitements->count() > 0)
                        <div class="space-y-2">
                            @foreach ($this->traitements->take(3) as $traitement)
                                <div
                                    class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $traitement->medicament }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $traitement->duree_jours }} jours
                                            @if ($traitement->date_fin < now())
                                                <span class="text-success-600 dark:text-success-400">
                                                    ✓ Terminé
                                                </span>
                                            @else
                                                <span class="text-warning-600 dark:text-warning-400">
                                                    ⏳ En cours
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                    <x-filament::badge :color="$traitement->date_fin >= now() ? 'warning' : 'success'"
                                        size="sm">
                                        {{ $traitement->suivis->where('administre', true)->count() }}/{{ $traitement->duree_jours }}
                                    </x-filament::badge>
                                </div>
                            @endforeach
                            @if ($this->traitements->count() > 3)
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center">
                                    + {{ $this->traitements->count() - 3 }} autre(s) traitement(s)
                                </p>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-400 dark:text-gray-500 text-center py-4">
                            Aucun traitement associé
                        </p>
                    @endif
                </x-filament::section>

                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                                <x-heroicon-o-beaker class="w-5 h-5 text-success-600 dark:text-success-400" />
                            </div>
                            <span class="font-semibold">Vaccinations associées</span>
                        </div>
                    </x-slot>

                    @if ($this->vaccinations->count() > 0)
                        <div class="space-y-2">
                            @foreach ($this->vaccinations->take(3) as $vaccination)
                                <div
                                    class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $vaccination->vaccin }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $vaccination->maladie_ciblee }}
                                        </p>
                                    </div>
                                    @if ($vaccination->rappel_effectue)
                                        <x-filament::badge color="success" size="sm">
                                            ✓ Rappel fait
                                        </x-filament::badge>
                                    @else
                                        <x-filament::badge color="gray" size="sm">
                                            En attente
                                        </x-filament::badge>
                                    @endif
                                </div>
                            @endforeach
                            @if ($this->vaccinations->count() > 3)
                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center">
                                    + {{ $this->vaccinations->count() - 3 }} autre(s) vaccination(s)
                                </p>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-400 dark:text-gray-500 text-center py-4">
                            Aucune vaccination associée
                        </p>
                    @endif
                </x-filament::section>
            </div>

            {{-- Documents --}}
            @if ($record->document_url)
                <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200 mt-5">
                    <x-slot name="heading">
                        <div class="flex items-center gap-2.5">
                            <div class="p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700">
                                <x-heroicon-o-document class="w-5 h-5 text-gray-600 dark:text-gray-400" />
                            </div>
                            <span class="font-semibold">Documents joints</span>
                        </div>
                    </x-slot>
                    <div class="flex items-center gap-3">
                        <x-heroicon-o-document class="w-8 h-8 text-primary-600 dark:text-primary-400" />
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 dark:text-white">
                                {{ basename($record->document_url) }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Document médical associé
                            </p>
                        </div>
                        <x-filament::button color="primary" tag="a"
                            href="{{ $record->document_url }}" target="_blank" size="sm">
                            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
                            Ouvrir
                        </x-filament::button>
                    </div>
                </x-filament::section>
            @endif
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Traitements
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'traitements'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-warning-100 dark:bg-warning-900/30">
                            <x-heroicon-o-beaker class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                        </div>
                        <span class="font-semibold">Traitements de cet événement</span>
                    </div>
                </x-slot>

                @if ($this->traitements->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Médicament</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Substance active</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Voie</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Durée</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Période</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Statut</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Coût</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($this->traitements as $traitement)
                                    <tr
                                        class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="py-3 px-3 font-semibold text-gray-900 dark:text-white">
                                            {{ $traitement->medicament }}
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            {{ $traitement->substance_active ?? '—' }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <x-filament::badge color="info" size="sm">
                                                {{ ucfirst(str_replace('_', ' ', $traitement->voie_administration)) }}
                                            </x-filament::badge>
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            {{ $traitement->duree_jours }} jours
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            {{ $traitement->date_debut?->format('d/m/Y') }}
                                            → {{ $traitement->date_fin?->format('d/m/Y') }}
                                        </td>
                                        <td class="py-3 px-3">
                                            @if ($traitement->date_fin >= now())
                                                <x-filament::badge color="warning" size="sm">
                                                    ⏳ En cours
                                                </x-filament::badge>
                                            @else
                                                <x-filament::badge color="success" size="sm">
                                                    ✓ Terminé
                                                </x-filament::badge>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 font-medium text-gray-900 dark:text-white">
                                            {{ $traitement->cout_eur ? \App\Helpers\CurrencyHelper::formatFCFA($traitement->cout_eur) : '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Délais d'attente --}}
                    <div class="mt-6 p-4 bg-warning-50 dark:bg-warning-900/20 rounded-xl border border-warning-200 dark:border-warning-800">
                        <h4 class="font-semibold text-warning-800 dark:text-warning-300 mb-3 flex items-center gap-2">
                            <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                            Délais d'attente actifs
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($this->traitements->where('date_fin', '>=', now()) as $traitement)
                                @if ($traitement->fin_attente_viande && $traitement->fin_attente_viande >= now())
                                    <div
                                        class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white text-sm">
                                                {{ $traitement->medicament }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $this->animal?->nom ?? $this->animal?->numero_identification }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-warning-600 dark:text-warning-400 font-semibold">
                                                Viande : {{ $traitement->joursAttenteViandeRestants() }} j restants
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                jusqu'au {{ $traitement->fin_attente_viande->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-beaker class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">
                            Aucun traitement associé à cet événement
                        </p>
                    </div>
                @endif
            </x-filament::section>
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

                @if ($this->suivisTraitement->count() > 0)
                    <div class="space-y-4">
                        @foreach ($this->traitements as $traitement)
                            <div
                                class="border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                                <div
                                    class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                                    <h4 class="font-semibold text-gray-900 dark:text-white">
                                        {{ $traitement->medicament }}
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $traitement->duree_jours }} jours
                                        | {{ $traitement->voie_administration }}
                                        | Du {{ $traitement->date_debut?->format('d/m') }}
                                        au {{ $traitement->date_fin?->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="p-4">
                                    <div class="grid grid-cols-7 gap-2">
                                        @for ($i = 0; $i < $traitement->duree_jours; $i++)
                                            @php
                                                $dateSuivi = $traitement->date_debut->copy()->addDays($i);
                                                $suivi = $traitement->suivis->firstWhere('date_suivi', $dateSuivi);
                                            @endphp
                                            <div
                                                class="text-center p-2 rounded-lg {{ $suivi ? ($suivi->administre ? 'bg-success-100 dark:bg-success-900/30 border-2 border-success-500' : 'bg-danger-100 dark:bg-danger-900/30 border-2 border-danger-500') : 'bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600' }}">
                                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">
                                                    J{{ $i + 1 }}
                                                </p>
                                                <p class="text-sm font-bold text-gray-900 dark:text-white">
                                                    {{ $dateSuivi->format('d/m') }}
                                                </p>
                                                @if ($suivi)
                                                    @if ($suivi->administre)
                                                        <x-heroicon-o-check-circle
                                                            class="w-5 h-5 text-success-600 dark:text-success-400 mx-auto mt-1" />
                                                    @else
                                                        <x-heroicon-o-x-circle
                                                            class="w-5 h-5 text-danger-600 dark:text-danger-400 mx-auto mt-1" />
                                                    @endif
                                                @else
                                                    <x-heroicon-o-minus-circle
                                                        class="w-5 h-5 text-gray-400 mx-auto mt-1" />
                                                @endif
                                                @if ($suivi && $suivi->note)
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 italic">
                                                        {{ Str::limit($suivi->note, 30) }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Légende --}}
                    <div
                        class="mt-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-200 dark:border-gray-600">
                        <h5 class="font-semibold text-gray-700 dark:text-gray-300 mb-3 text-sm">Légende :</h5>
                        <div class="flex flex-wrap gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-success-100 dark:bg-success-900/30 border-2 border-success-500 flex items-center justify-center">
                                    <x-heroicon-o-check-circle class="w-4 h-4 text-success-600 dark:text-success-400" />
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">Administré</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-danger-100 dark:bg-danger-900/30 border-2 border-danger-500 flex items-center justify-center">
                                    <x-heroicon-o-x-circle class="w-4 h-4 text-danger-600 dark:text-danger-400" />
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">Non administré</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 flex items-center justify-center">
                                    <x-heroicon-o-minus-circle class="w-4 h-4 text-gray-400" />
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
                            Aucun suivi enregistré pour les traitements de cet événement
                        </p>
                    </div>
                @endif
            </x-filament::section>
        </div>

        {{-- ─────────────────────────────────────
             Contenu du tab Vaccinations
        ────────────────────────────────────── --}}
        <div x-show="activeTab === 'vaccinations'" x-transition x-cloak>
            <x-filament::section class="shadow-md hover:shadow-lg transition-shadow duration-200">
                <x-slot name="heading">
                    <div class="flex items-center gap-2.5">
                        <div class="p-1.5 rounded-lg bg-success-100 dark:bg-success-900/30">
                            <x-heroicon-o-beaker class="w-5 h-5 text-success-600 dark:text-success-400" />
                        </div>
                        <span class="font-semibold">Vaccinations de cet événement</span>
                    </div>
                </x-slot>

                @if ($this->vaccinations->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Vaccin</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Maladie ciblée</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Date</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Dose</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Rappel</th>
                                    <th
                                        class="text-left py-3 px-3 font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide">
                                        Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($this->vaccinations as $vaccination)
                                    <tr
                                        class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="py-3 px-3 font-semibold text-gray-900 dark:text-white">
                                            {{ $vaccination->vaccin }}
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            {{ $vaccination->maladie_ciblee }}
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            {{ $vaccination->date_vaccination?->format('d/m/Y') }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <x-filament::badge color="info" size="sm">
                                                {{ $vaccination->dose_ml }} ml
                                            </x-filament::badge>
                                        </td>
                                        <td class="py-3 px-3 text-gray-700 dark:text-gray-300">
                                            @if ($vaccination->date_rappel_prevu)
                                                {{ $vaccination->date_rappel_prevu?->format('d/m/Y') }}
                                                @if (!$vaccination->rappel_effectue && $vaccination->date_rappel_prevu < now())
                                                    <x-filament::badge color="danger" size="sm" class="mt-1">
                                                        ⚠️ En retard
                                                    </x-filament::badge>
                                                @endif
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="py-3 px-3">
                                            @if ($vaccination->rappel_effectue)
                                                <x-filament::badge color="success" size="sm">
                                                    ✓ Complet
                                                </x-filament::badge>
                                            @elseif ($vaccination->date_rappel_prevu && $vaccination->date_rappel_prevu < now())
                                                <x-filament::badge color="danger" size="sm">
                                                    ⚠️ Rappel en retard
                                                </x-filament::badge>
                                            @else
                                                <x-filament::badge color="warning" size="sm">
                                                    ⏳ En attente
                                                </x-filament::badge>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <div class="inline-flex p-4 bg-gray-100 dark:bg-gray-600 rounded-full mb-4">
                            <x-heroicon-o-beaker class="w-10 h-10 text-gray-400" />
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">
                            Aucune vaccination associée à cet événement
                        </p>
                    </div>
                @endif
            </x-filament::section>
        </div>

    </div>
</x-filament-panels::page>
