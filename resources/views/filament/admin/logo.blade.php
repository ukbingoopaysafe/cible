<div
    x-data="{}"
    x-bind:class="{ 'justify-center w-full !gap-0': ! $store.sidebar.isOpen, 'justify-start gap-3.5': $store.sidebar.isOpen }"
    class="flex items-center select-none transition-all duration-200"
    dir="rtl"
>
    <div class="relative flex-shrink-0 flex items-center justify-center">
        <img
            src="{{ asset('images/brand/icon-tight.png') }}"
            alt="Cible Real Estate"
            class="h-10 w-10 object-contain drop-shadow-xs transition-transform duration-300 hover:scale-105"
            loading="eager"
        />
    </div>

    <div
        x-show="$store.sidebar.isOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 rtl:translate-x-2 ltr:-translate-x-2"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 rtl:translate-x-2 ltr:-translate-x-2"
        class="flex flex-col text-right leading-none overflow-hidden"
    >
        <span class="cible-brand-title font-['beIN'] text-[21px] font-bold tracking-tight text-white drop-shadow-xs leading-snug">
            سيبل العقارية
        </span>
        <span class="cible-brand-tagline font-['Jost'] text-[11px] font-semibold uppercase tracking-[0.22em] text-[#C4A369] mt-0.5">
            Cible Real Estate
        </span>
    </div>
</div>
