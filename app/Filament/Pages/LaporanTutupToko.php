<?php

namespace App\Filament\Pages;

use App\Models\PosStoreClosing;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanTutupToko extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::LockClosed;

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan Tutup Toko';

    protected static ?string $title = 'Laporan Tutup Toko Harian (POS)';

    protected static ?string $slug = 'laporan-tutup-toko';

    protected static ?int $navigationSort = 6;

    public string $period = 'this_month'; // today, last_7_days, this_month, last_month, all, custom_range

    public string $startDate = '';

    public string $endDate = '';

    public string $search = '';

    protected string $view = 'filament.pages.laporan-tutup-toko';

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return (bool) ($user?->canViewReports());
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
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
    }

    /**
     * @return array{0: Carbon, 1: Carbon}|null
     */
    protected function resolveDateRange(): ?array
    {
        return match ($this->period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'last_7_days' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'this_month' => [now()->startOfMonth(), now()->endOfDay()],
            'last_month' => [
                now()->subMonthNoOverflow()->startOfMonth(),
                now()->subMonthNoOverflow()->endOfMonth(),
            ],
            'custom_range' => [
                Carbon::parse($this->startDate ?: now()->startOfMonth()->format('Y-m-d'))->startOfDay(),
                Carbon::parse($this->endDate ?: now()->format('Y-m-d'))->endOfDay(),
            ],
            default => null,
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function getReportData(): array
    {
        $range = $this->resolveDateRange();
        $query = PosStoreClosing::query()->with('user:id,name');

        if ($range !== null) {
            $query->whereDate('closing_date', '>=', $range[0]->toDateString())
                ->whereDate('closing_date', '<=', $range[1]->toDateString());
        }

        $search = mb_strtolower(trim($this->search));
        $records = $query->latest('closing_date')->latest('id')->get();

        $rows = [];
        $totalNetSales = 0.0;
        $totalTransactions = 0;
        $totalActualCash = 0.0;
        $totalExpectedCash = 0.0;
        $totalCashDiff = 0.0;
        $totalActualNonCash = 0.0;
        $totalExpectedNonCash = 0.0;
        $totalNonCashDiff = 0.0;
        $totalCashTaken = 0.0;
        $totalCashOut = 0.0;

        foreach ($records as $rec) {
            $cashierName = $rec->user?->name ?? 'Kasir';
            if ($search !== '') {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $cashierName,
                    $rec->closing_date?->format('d/m/Y'),
                    $rec->notes,
                ])));
                if (! str_contains($haystack, $search)) {
                    continue;
                }
            }

            $netSales = (float) $rec->net_sales;
            $expectedCash = (float) $rec->system_expected_cash;
            $actualCash = (float) $rec->actual_cash;
            $cashDiff = (float) $rec->cash_difference;
            $expectedNonCash = (float) $rec->system_expected_non_cash;
            $actualNonCash = (float) $rec->actual_non_cash;
            $nonCashDiff = (float) $rec->non_cash_difference;
            $cashTaken = (float) $rec->system_cash_taken;
            $cashOut = (float) $rec->system_cash_out;

            $totalNetSales += $netSales;
            $totalTransactions += (int) $rec->total_transactions;
            $totalExpectedCash += $expectedCash;
            $totalActualCash += $actualCash;
            $totalCashDiff += $cashDiff;
            $totalExpectedNonCash += $expectedNonCash;
            $totalActualNonCash += $actualNonCash;
            $totalNonCashDiff += $nonCashDiff;
            $totalCashTaken += $cashTaken;
            $totalCashOut += $cashOut;

            $rows[] = [
                'id' => $rec->id,
                'closing_date' => $rec->closing_date?->format('d M Y') ?? '-',
                'closed_at' => $rec->closed_at?->format('d/m/Y H:i') ?? $rec->created_at?->format('d/m/Y H:i') ?? '-',
                'user_name' => $cashierName,
                'total_transactions' => (int) $rec->total_transactions,
                'items_sold' => (int) $rec->items_sold,
                'net_sales' => $netSales,
                'system_cash_sales' => (float) $rec->system_cash_sales,
                'system_non_cash_sales' => (float) $rec->system_non_cash_sales,
                'system_cash_out' => $cashOut,
                'system_cash_taken' => $cashTaken,
                'system_expected_cash' => $expectedCash,
                'actual_cash' => $actualCash,
                'cash_difference' => $cashDiff,
                'system_expected_non_cash' => $expectedNonCash,
                'actual_non_cash' => $actualNonCash,
                'non_cash_difference' => $nonCashDiff,
                'notes' => $rec->notes,
            ];
        }

        return [
            'rows' => $rows,
            'count' => count($rows),
            'total_net_sales' => $totalNetSales,
            'total_transactions' => $totalTransactions,
            'total_expected_cash' => $totalExpectedCash,
            'total_actual_cash' => $totalActualCash,
            'total_cash_diff' => $totalCashDiff,
            'total_expected_non_cash' => $totalExpectedNonCash,
            'total_actual_non_cash' => $totalActualNonCash,
            'total_non_cash_diff' => $totalNonCashDiff,
            'total_cash_taken' => $totalCashTaken,
            'total_cash_out' => $totalCashOut,
        ];
    }

    public function deleteClosing(int $id): void
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (! $user || ! $user->isOwner()) {
            Notification::make()
                ->title('Hanya Owner yang dapat menghapus riwayat Tutup Toko.')
                ->danger()
                ->send();

            return;
        }

        PosStoreClosing::findOrFail($id)->delete();

        Notification::make()
            ->title('Riwayat Tutup Toko berhasil dihapus.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon(Heroicon::ArrowDownTray)
                ->color('gray')
                ->action(fn () => $this->exportCsv()),
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $report = $this->getReportData();
        $filename = 'laporan-tutup-toko-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, [
                'Tanggal Tutup',
                'Waktu Tutup',
                'Kasir',
                'Transaksi',
                'Item Terjual',
                'Omzet Bersih',
                'Tunai Sistem',
                'Tunai Aktual',
                'Selisih Tunai',
                'Setor Tunai ke Rekening',
                'Kas Keluar Tunai',
                'Non-Tunai Sistem',
                'Non-Tunai Aktual',
                'Selisih Non-Tunai',
                'Catatan',
            ]);

            foreach ($report['rows'] as $row) {
                fputcsv($out, [
                    $row['closing_date'],
                    $row['closed_at'],
                    $row['user_name'],
                    $row['total_transactions'],
                    $row['items_sold'],
                    (int) round($row['net_sales']),
                    (int) round($row['system_expected_cash']),
                    (int) round($row['actual_cash']),
                    (int) round($row['cash_difference']),
                    (int) round($row['system_cash_taken']),
                    (int) round($row['system_cash_out']),
                    (int) round($row['system_expected_non_cash']),
                    (int) round($row['actual_non_cash']),
                    (int) round($row['non_cash_difference']),
                    $row['notes'] ?? '',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
