<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between mb-4">
            <x-slot name="heading">
                Actions Rapides
            </x-slot>
        </div>

        {{-- <div class="grid grid-cols-2 gap-4"> --}}
        <div class="flex gap-4">

            @foreach ($actions as $action)
                <x-filament::button href="{{ $action['url'] }}" :icon="$action['icon']" :color="$action['color']" tag="a">
                    {{ $action['label'] }}
                    <span class="text-xs text-gray-500 dark:text-gray-400 text-center mt-1">
                        {{ $action['description'] }}
                    </span>
                </x-filament::button>
            @endforeach
        {{-- </div> --}}
        </div>

    </x-filament::section>
</x-filament-widgets::widget>
