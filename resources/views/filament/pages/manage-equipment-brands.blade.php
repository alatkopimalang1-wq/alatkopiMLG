<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 shadow-sm">
            <div>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                    Total {{ count($this->brands) }} Merek Terdaftar
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Merek aktif otomatis tampil pada pilihan form Produk Alat Kopi dan slider Brand Pilihan di beranda.
                </p>
            </div>
            <div class="w-full sm:w-72">
                <input
                    type="search"
                    wire:model.live.debounce.250ms="search"
                    placeholder="Cari nama atau slug merek..."
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm text-gray-900 dark:text-white focus:border-primary-500 focus:outline-none"
                />
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200 dark:divide-gray-800 text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 w-12">#</th>
                            <th class="px-4 py-3 w-16">Logo</th>
                            <th class="px-4 py-3">Nama Merek / Brand</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3 w-28">Status</th>
                            <th class="px-4 py-3 text-right w-56">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse ($this->filteredBrands as $brand)
                            @php
                                $idx = (int) $brand['_index'];
                                $isActive = (bool) ($brand['is_active'] ?? true);
                                $imgPath = $brand['image'] ?? null;
                                if (is_array($imgPath)) {
                                    $imgPath = reset($imgPath) ?: null;
                                }
                                if (! empty($imgPath)) {
                                    $clean = ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', (string) $imgPath), '/');
                                    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $clean);
                                    $finalRel = ($webp !== $clean && file_exists(public_path('storage/' . $webp))) ? $webp : $clean;
                                    $thumbUrl = asset('storage/' . $finalRel);
                                } elseif (! empty($brand['image_url'])) {
                                    $thumbUrl = (string) $brand['image_url'];
                                } else {
                                    $thumbUrl = null;
                                }
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-2.5 text-xs text-gray-400">
                                    {{ $idx + 1 }}
                                </td>
                                <td class="px-4 py-2.5">
                                    @if ($thumbUrl)
                                        <img
                                            src="{{ $thumbUrl }}"
                                            alt="{{ $brand['name'] ?? '' }}"
                                            loading="lazy"
                                            class="h-10 w-10 rounded-lg object-cover border border-gray-200 dark:border-gray-700 bg-white"
                                        />
                                    @else
                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-dashed border-gray-300 dark:border-gray-700 text-xs font-bold text-gray-400">
                                            {{ strtoupper(substr((string) ($brand['name'] ?? '?'), 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 font-semibold text-gray-900 dark:text-white">
                                    {{ $brand['name'] ?? '-' }}
                                    @if (! empty($brand['description']))
                                        <p class="text-xs font-normal text-gray-500 dark:text-gray-400 line-clamp-1">
                                            {{ $brand['description'] }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-xs font-mono text-gray-500 dark:text-gray-400">
                                    {{ $brand['slug'] ?? '-' }}
                                </td>
                                <td class="px-4 py-2.5">
                                    <button
                                        type="button"
                                        wire:click="toggleActive({{ $idx }})"
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold transition {{ $isActive ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}"
                                    >
                                        {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <button
                                            type="button"
                                            wire:click="moveUp({{ $idx }})"
                                            @disabled($idx === 0)
                                            title="Geser Naik"
                                            class="rounded-md border border-gray-200 dark:border-gray-700 px-2 py-1 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 disabled:opacity-30"
                                        >↑</button>
                                        <button
                                            type="button"
                                            wire:click="moveDown({{ $idx }})"
                                            @disabled($idx === count($this->brands) - 1)
                                            title="Geser Turun"
                                            class="rounded-md border border-gray-200 dark:border-gray-700 px-2 py-1 text-xs text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 disabled:opacity-30"
                                        >↓</button>
                                        <x-filament::button
                                            size="xs"
                                            color="gray"
                                            icon="heroicon-m-pencil-square"
                                            wire:click="mountAction('editBrand', { index: {{ $idx }} })"
                                        >
                                            Edit
                                        </x-filament::button>
                                        <x-filament::button
                                            size="xs"
                                            color="danger"
                                            icon="heroicon-m-trash"
                                            wire:click="mountAction('deleteBrand', { index: {{ $idx }} })"
                                        />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada merek yang sesuai pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
