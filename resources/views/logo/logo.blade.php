<div class="flex gap-2 items-center justify-center">
    <div class="w-[40px] h-[40px] flex items-center justify-center">
        <img class="rounded-full " src="{{ asset('logo.png') }}" alt="Logo Livestock">
    </div>
    <div>
        <span>SAE {{ auth('web')->user()?->sae?->nom_sae }}</span> <br>
        <span class="text-neutral-500 text-xs">{{ auth('web')->user()?->sae?->nom_universite }}</span>
    </div>


</div>
