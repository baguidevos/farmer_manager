<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Stats Grid --}}
        <div class="lg:col-span-3">
            {{ $this->statsEffectifWidget }}
        </div>

        {{-- Evolution Chart --}}
        <div class="lg:col-span-2">
            {{ $this->evolutionEffectifWidget }}
        </div>

        {{-- Repartition + Alertes + Actions --}}
        <div class="space-y-6">
            {{ $this->repartitionEspeceWidget }}
            {{ $this->alertesRecentesWidget }}
            {{ $this->actionsRapidesWidget }}
        </div>
    </div>
</x-filament-panels::page>