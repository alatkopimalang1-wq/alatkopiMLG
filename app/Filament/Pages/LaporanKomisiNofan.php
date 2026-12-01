<?php

namespace App\Filament\Pages;

use App\Models\Order;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanKomisiNofan extends Page
{
    public const COMMISSION_RATE = 0.01;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Komisi Staf Nofan';

    protected static ?string $title = 'Laporan Komisi Staf Nofan (1% Omset POS & Website)';

    protected static ?string $slug = 'laporan-komisi-nofan';

    protected static ?int $navigationSort = 2;

    public string $period = 'this_month'; // daily, custom_range, this_month, custom_month

    public string $selectedDate = '';

    public string $selectedMonth = '';

    public string $startDate = '';

    public string $endDate = '';

    protected string $view = 'filament.pages.laporan-komisi-nofan';

    public static function getNavigationLabel(): string
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return $user?->isNofanStaff() ? 'Komisi Saya' : 'Komisi Staf Nofan';
    }

    public function getTitle(): string
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return $user?->isNofanStaff()
            ? 'Komisi Saya (1% Omset POS & Website)'
            : 'Laporan Komisi Staf Nofan (1% Omset POS & Website)';
    }

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return (bool) ($user?->canAccessLaporanKomisiNofan());
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
        $this->selectedMonth = now()->format('Y-m');
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    protected function resolveDateRange(): array
    {
        return match ($this->period) {
            'daily' => [
                $this->selectedDate ? Carbon::parse($this->selectedDate)->startOfDay() : now()->startOfDay(),
                $this->selectedDate ? Carbon::parse($this->selectedDate)->endOfDay() : now()->endOfDay(),
            ],
            'custom_month' => [
                $this->selectedMonth ? Carbon::createFromFormat('Y-m', $this->selectedMonth)->startOfMonth() : now()->startOfMonth(),
                $this->selectedMonth ? Carbon::createFromFormat('Y-m', $this->selectedMonth)->endOfMonth() : now()->endOfMonth(),
            ],
            'custom_range' => [
                $this->startDate ? Carbon::parse($this->startDate)->startOfDay() : now()->startOfMonth(),
                $this->endDate ? Carbon::parse($this->endDate)->endOfDay() : now()->endOfDay(),
            ],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }

    /**
     * Hitung omset penjualan POS dan Website yang berstatus lunas serta komisi 1%.
     *
     * @return array<string, mixed>
     */
    public function getReportDataProperty(): array
    {
        [$start, $end] = $this->resolveDateRange();

        /** @var Collection<int, Order> $orders */
        $orders = Order::query()
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->latest('created_at')
            ->get(['id', 'order_number', 'total_amount', 'payment_details', 'created_at']);

        $websiteTotal = 0.0;
        $websiteCount = 0;
        $posTotal = 0.0;
        $posCount = 0;
        $dailyMap = [];

        foreach ($orders as $order) {
            if ($order->is_ecommerce) {
                continue;
            }

            $amount = max(0.0, (float) ($order->total_amount ?? 0));
            $dateKey = $order->created_at?->format('Y-m-d') ?? now()->format('Y-m-d');

            if (! isset($dailyMap[$dateKey])) {
                $dailyMap[$dateKey] = [
                    'date_key' => $dateKey,
                    'date_label' => Carbon::parse($dateKey)->translatedFormat('d M Y'),
                    'pos' => 0.0,
                    'website' => 0.0,
                    'total' => 0.0,
                    'commission' => 0.0,
                    'transactions' => 0,
                ];
            }

            if ($order->is_pos) {
                $posTotal += $amount;
                $posCount++;
                $dailyMap[$dateKey]['pos'] += $amount;
            } else {
                $websiteTotal += $amount;
                $websiteCount++;
                $dailyMap[$dateKey]['website'] += $amount;
            }

            $dailyMap[$dateKey]['transactions']++;
            $dailyMap[$dateKey]['total'] += $amount;
            $dailyMap[$dateKey]['commission'] = round($dailyMap[$dateKey]['total'] * self::COMMISSION_RATE, 2);
        }

        krsort($dailyMap);

        $combinedTotal = $posTotal + $websiteTotal;
        $totalCount = $posCount + $websiteCount;

        return [
            'period_label' => $start->format('d M Y').' - '.$end->format('d M Y'),
            'commission_rate_percent' => 1,
            'pos_total' => $posTotal,
            'pos_count' => $posCount,
            'pos_commission' => round($posTotal * self::COMMISSION_RATE, 2),
            'website_total' => $websiteTotal,
            'website_count' => $websiteCount,
            'website_commission' => round($websiteTotal * self::COMMISSION_RATE, 2),
            'combined_total' => $combinedTotal,
            'total_count' => $totalCount,
            'commission_total' => round($combinedTotal * self::COMMISSION_RATE, 2),
            'daily_rows' => array_values($dailyMap),
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $report = $this->reportData;
        $filename = 'laporan-komisi-nofan-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Tanggal',
                'Omset POS (Rp)',
                'Omset Website (Rp)',
                'Total Omset POS & Website (Rp)',
                'Total Transaksi',
                'Komisi 1% (Rp)',
            ]);

            foreach ($report['daily_rows'] as $row) {
                fputcsv($out, [
                    $row['date_label'],
                    (int) round($row['pos']),
                    (int) round($row['website']),
                    (int) round($row['total']),
                    $row['transactions'],
                    round((float) $row['commission'], 2),
                ]);
            }

            fputcsv($out, [
                'TOTAL KESELURUHAN',
                (int) round($report['pos_total']),
                (int) round($report['website_total']),
                (int) round($report['combined_total']),
                $report['total_count'],
                round((float) $report['commission_total'], 2),
            ]);

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
