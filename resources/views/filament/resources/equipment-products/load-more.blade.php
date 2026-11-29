@if ($total > $shown)
    <div class="flex flex-col items-center gap-1 py-4">
        <x-filament::button
            wire:click="loadMoreProducts"
            wire:loading.attr="disabled"
            wire:target="loadMoreProducts"
            color="gray"
            size="sm"
            icon="heroicon-m-chevron-down"
        >
            Tampilkan 30 produk lagi
        </x-filament::button>
        <p class="text-[11px] text-gray-400">Menampilkan {{ number_format($shown) }} dari {{ number_format($total) }} produk</p>
    </div>
@elseif ($total > 0)
    <p class="py-3 text-center text-[11px] text-gray-400">Menampilkan semua {{ number_format($total) }} produk</p>
@endif
