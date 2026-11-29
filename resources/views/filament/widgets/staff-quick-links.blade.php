<x-filament-widgets::widget>
    @php
        $palette = [
            'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
            'sky' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400',
            'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
            'rose' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400',
            'indigo' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400',
            'violet' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',
            'gray' => 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-300',
        ];
    @endphp

    <x-filament::section>
        <x-slot name="heading">Akses Cepat</x-slot>
        <x-slot name="description">Halo, {{ auth()->user()?->name }} — pilih pekerjaan yang ingin dikerjakan.</x-slot>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @foreach ($this->getLinks() as $link)
                <a href="{{ $link['url'] }}"
                   wire:navigate
                   class="group flex items-center gap-3 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 p-3 transition hover:border-primary-400 hover:shadow-sm active:scale-[0.98]">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $palette[$link['color']] ?? $palette['gray'] }}">
                        <x-filament::icon :icon="$link['icon']" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold text-gray-900 dark:text-white group-hover:text-primary-600">{{ $link['label'] }}</span>
                        <span class="block truncate text-xs text-gray-500 dark:text-gray-400">{{ $link['desc'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
