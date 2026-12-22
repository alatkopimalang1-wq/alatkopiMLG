<x-filament-panels::page>
    @php
        $report = $this->getReportData();
        $fmt = fn ($val) => 'Rp ' . number_format((float) $val, 0, ',', '.');
        $fmtSigned = fn ($val) => ((float) $val >= 0 ? '+Rp ' : '-Rp ') . number_format(abs((float) $val), 0, ',', '.');
        $isOwner = auth()->user()?->isOwner() ?? false;
    @endphp

    <div class="space-y-6">
        {{-- Filter Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ([
                    'today' => 'Hari Ini',
                    'last_7_days' => '7 Hari',
                    'this_month' => 'Bulan Ini',
                    'last_month' => 'Bulan Lalu',
                    'all' => 'Semua',
                    'custom_range' => 'Rentang Tanggal',
                ] as $key => $label)
                    <button
                        type="button"
                        wire:click="setPeriod('{{ $key }}')"
                        class="cursor-pointer rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $this->period === $key ? 'bg-primary-600 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($this->period === 'custom_range')
                    <input
                        type="date"
                        wire:model.live="startDate"
                        class="rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs font-semibold text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    />
                    <span class="text-xs text-gray-400">s/d</span>
                    <input
                        type="date"
                        wire:model.live="endDate"
                        class="rounded-xl border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs font-semibold text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    />
                @endif

                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari kasir / catatan..."
                    class="w-48 rounded-xl border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs text-gray-900 outline-none focus:border-primary-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                />
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Total Omzet Tutup Toko
                </div>
                <div class="mt-2 text-2xl font-black text-gray-900 dark:text-white">
                    {{ $fmt($report['total_net_sales']) }}
                </div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ $report['count'] }} sesi tutup toko · {{ number_format($report['total_transactions'], 0, ',', '.') }} transaksi
                </div>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-xs dark:border-emerald-900/50 dark:bg-emerald-950/20">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">
                    Total Tunai Aktual (Laci)
                </div>
                <div class="mt-2 text-2xl font-black text-emerald-900 dark:text-emerald-200">
                    {{ $fmt($report['total_actual_cash']) }}
                </div>
                <div class="mt-1 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                    Sistem: {{ $fmt($report['total_expected_cash']) }} · Selisih: {{ $fmtSigned($report['total_cash_diff']) }}
                </div>
            </div>

            <div class="rounded-2xl border border-blue-200 bg-blue-50/50 p-5 shadow-xs dark:border-blue-900/50 dark:bg-blue-950/20">
                <div class="text-xs font-semibold uppercase tracking-wider text-blue-800 dark:text-blue-300">
                    Total Non-Tunai Aktual
                </div>
                <div class="mt-2 text-2xl font-black text-blue-900 dark:text-blue-200">
                    {{ $fmt($report['total_actual_non_cash']) }}
                </div>
                <div class="mt-1 text-xs font-medium text-blue-700 dark:text-blue-300">
                    Sistem: {{ $fmt($report['total_expected_non_cash']) }} · Selisih: {{ $fmtSigned($report['total_non_cash_diff']) }}
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-200 bg-indigo-50/50 p-5 shadow-xs dark:border-indigo-900/50 dark:bg-indigo-950/20">
                <div class="text-xs font-semibold uppercase tracking-wider text-indigo-800 dark:text-indigo-300">
                    Setor Tunai ke Rekening
                </div>
                <div class="mt-2 text-2xl font-black text-indigo-900 dark:text-indigo-200">
                    {{ $fmt($report['total_cash_taken']) }}
                </div>
                <div class="mt-1 text-xs font-medium text-indigo-700 dark:text-indigo-300">
                    Kas Keluar Tunai: {{ $fmt($report['total_cash_out']) }}
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-400">
                            <th class="px-4 py-3">Tanggal &amp; Kasir</th>
                            <th class="px-4 py-3 text-right">Omzet</th>
                            <th class="px-4 py-3 text-right">Setor ke Rekening</th>
                            <th class="px-4 py-3 text-right">Tunai (Sistem / Aktual)</th>
                            <th class="px-4 py-3 text-center">Selisih Tunai</th>
                            <th class="px-4 py-3 text-right">Non-Tunai (Sistem / Aktual)</th>
                            <th class="px-4 py-3 text-center">Selisih Non-Tunai</th>
                            <th class="px-4 py-3">Catatan</th>
                            @if ($isOwner)
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($report['rows'] as $row)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-gray-800/40">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $row['closing_date'] }}</div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ $row['user_name'] }} · {{ $row['closed_at'] }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $fmt($row['net_sales']) }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $row['total_transactions'] }} trx · {{ $row['items_sold'] }} pcs</div>
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-indigo-700 dark:text-indigo-300">
                                    {{ $fmt($row['system_cash_taken']) }}
                                    @if ($row['system_cash_out'] > 0)
                                        <div class="text-[10px] font-medium text-rose-600 dark:text-rose-400">
                                            Keluar: -{{ $fmt($row['system_cash_out']) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $fmt($row['actual_cash']) }}</div>
                                    <div class="text-[10px] text-gray-500">Sistem: {{ $fmt($row['system_expected_cash']) }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if (abs($row['cash_difference']) < 1)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            Sesuai
                                        </span>
                                    @elseif ($row['cash_difference'] > 0)
                                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                                            {{ $fmtSigned($row['cash_difference']) }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                            {{ $fmtSigned($row['cash_difference']) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $fmt($row['actual_non_cash']) }}</div>
                                    <div class="text-[10px] text-gray-500">Sistem: {{ $fmt($row['system_expected_non_cash']) }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if (abs($row['non_cash_difference']) < 1)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            Sesuai
                                        </span>
                                    @elseif ($row['non_cash_difference'] > 0)
                                        <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                                            {{ $fmtSigned($row['non_cash_difference']) }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                            {{ $fmtSigned($row['non_cash_difference']) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="max-w-xs px-4 py-3 text-gray-600 dark:text-gray-300">
                                    {{ $row['notes'] ?: '—' }}
                                </td>
                                @if ($isOwner)
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            type="button"
                                            wire:click="deleteClosing({{ $row['id'] }})"
                                            wire:confirm="Hapus riwayat tutup toko ini?"
                                            class="cursor-pointer rounded-lg px-2 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isOwner ? 9 : 8 }}" class="px-4 py-10 text-center text-xs text-gray-400">
                                    Belum ada riwayat Tutup Toko pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
