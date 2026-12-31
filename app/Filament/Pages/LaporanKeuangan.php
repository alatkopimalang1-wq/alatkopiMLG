<?php

namespace App\Filament\Pages;

use App\Models\CashTransfer;
use App\Models\Order;
use App\Models\PosCashFlow;
use App\Models\PosMoneyExchange;
use App\Models\ProductPurchase;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanKeuangan extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan Keuangan';

    protected static ?string $title = 'Laporan Keuangan (Kas Rekening & Tunai)';

    protected static ?string $slug = 'laporan-keuangan';

    protected static ?int $navigationSort = 5;

    public string $period = 'all'; // all, today, yesterday, this_month, last_month, custom_range

    public string $startDate = '';

    public string $endDate = '';

    public string $cashTypeFilter = 'all'; // all, rekening, tunai

    public string $channelFilter = 'all'; // all, pos, web, marketplace

    public string $search = '';

    protected string $view = 'filament.pages.laporan-keuangan';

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
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('transferKas')
                ->label('Transfer Kas')
                ->icon(Heroicon::ArrowsRightLeft)
                ->color('primary')
                ->modalHeading('Transfer Kas (Tunai ↔ Rekening)')
                ->modalDescription('Catat perpindahan dana antara Kas Tunai dan Kas Rekening tanpa mengubah total seluruh kas.')
                ->modalSubmitActionLabel('Simpan Transfer')
                ->form([
                    Select::make('direction')
                        ->label('Arah Transfer')
                        ->options([
                            'tunai_to_rekening' => 'Kas Tunai → Kas Rekening (Setor Tunai)',
                            'rekening_to_tunai' => 'Kas Rekening → Kas Tunai (Tarik Tunai)',
                        ])
                        ->default('tunai_to_rekening')
                        ->required(),
                    TextInput::make('amount')
                        ->label('Nominal Transfer (Rp)')
                        ->numeric()
                        ->minValue(1)
                        ->prefix('Rp')
                        ->required(),
                    DateTimePicker::make('transferred_at')
                        ->label('Tanggal & Waktu Transfer')
                        ->default(now())
                        ->required(),
                    Textarea::make('notes')
                        ->label('Catatan (Opsional)')
                        ->placeholder('Contoh: Setor uang tunai kasir ke BCA')
                        ->rows(2)
                        ->maxLength(255),
                ])
                ->action(function (array $data): void {
                    $direction = (string) ($data['direction'] ?? 'tunai_to_rekening');
                    $from = $direction === 'rekening_to_tunai' ? 'rekening' : 'tunai';
                    $to = $from === 'tunai' ? 'rekening' : 'tunai';

                    CashTransfer::create([
                        'from_account' => $from,
                        'to_account' => $to,
                        'amount' => max(0, (float) ($data['amount'] ?? 0)),
                        'notes' => ! empty($data['notes']) ? trim((string) $data['notes']) : null,
                        'transferred_at' => $data['transferred_at'] ?? now(),
                        'user_id' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('Transfer kas berhasil dicatat')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function deleteTransfer(int $id): void
    {
        $transfer = CashTransfer::find($id);
        if ($transfer) {
            $transfer->delete();

            Notification::make()
                ->title('Riwayat transfer kas dihapus')
                ->success()
                ->send();
        }
    }

    /**
     * Resolve period date range, or null for all-time.
     *
     * @return array{0: Carbon, 1: Carbon}|null
     */
    protected function resolveDateRange(): ?array
    {
        return match ($this->period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'this_month' => [now()->startOfMonth(), now()->endOfDay()],
            'last_month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            'custom_range' => [
                $this->startDate ? Carbon::parse($this->startDate)->startOfDay() : now()->startOfMonth(),
                $this->endDate ? Carbon::parse($this->endDate)->endOfDay() : now()->endOfDay(),
            ],
            default => null,
        };
    }

    public function getReportDataProperty(): array
    {
        $query = Order::query()->where('payment_status', 'paid');

        $range = $this->resolveDateRange();
        if ($range !== null) {
            $query->whereBetween('created_at', $range);
        }

        /** @var Collection<int, Order> $orders */
        $orders = $query->latest('created_at')->get();

        $rekeningSales = 0.0;
        $rekeningCount = 0;
        $rekeningByChannel = [
            'pos' => 0.0,
            'web' => 0.0,
            'marketplace' => 0.0,
        ];

        $tunaiSales = 0.0;
        $tunaiCount = 0;
        $tunaiByChannel = [
            'pos' => 0.0,
            'web' => 0.0,
            'marketplace' => 0.0,
        ];

        $rows = [];
        $search = trim(mb_strtolower($this->search));

        foreach ($orders as $order) {
            $method = strtolower(trim((string) ($order->payment_method ?? '')));
            $isSplit = $method === 'split';
            $amounts = $order->getCashAndNonCashAmounts();
            $isCash = ! $isSplit && $amounts['cash'] > 0 && $amounts['non_cash'] <= 0;
            $cashType = $isSplit ? 'split' : ($isCash ? 'tunai' : 'rekening');
            $amount = max(0.0, (float) ($order->total_amount ?? 0));

            if ($order->is_pos) {
                $channelKey = 'pos';
                $channelLabel = 'POS Kasir';
            } elseif ($order->is_ecommerce) {
                $channelKey = 'marketplace';
                $src = strtolower((string) ($order->payment_details['source'] ?? ''));
                $channelLabel = match (true) {
                    $src === 'shopee' => 'Marketplace (Shopee)',
                    $src === 'tokopedia' => 'Marketplace (Tokopedia)',
                    $src === 'tiktok' || str_starts_with((string) $order->order_number, 'TTS-') => 'Marketplace (TikTok)',
                    default => 'Marketplace',
                };
            } else {
                $channelKey = 'web';
                $channelLabel = 'Website';
            }

            if ($isSplit) {
                if ($amounts['cash'] > 0) {
                    $tunaiSales += $amounts['cash'];
                    $tunaiCount++;
                    $tunaiByChannel[$channelKey] += $amounts['cash'];
                }
                if ($amounts['non_cash'] > 0) {
                    $rekeningSales += $amounts['non_cash'];
                    $rekeningCount++;
                    $rekeningByChannel[$channelKey] += $amounts['non_cash'];
                }
            } elseif ($isCash) {
                $tunaiSales += $amount;
                $tunaiCount++;
                $tunaiByChannel[$channelKey] += $amount;
            } else {
                $rekeningSales += $amount;
                $rekeningCount++;
                $rekeningByChannel[$channelKey] += $amount;
            }

            if ($this->cashTypeFilter === 'tunai') {
                if ($amounts['cash'] <= 0) {
                    continue;
                }
            } elseif ($this->cashTypeFilter === 'rekening') {
                if ($amounts['non_cash'] <= 0) {
                    continue;
                }
            }
            if ($this->channelFilter !== 'all' && $this->channelFilter !== $channelKey) {
                continue;
            }
            if ($search !== '') {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $order->order_number,
                    $order->customer_name,
                    $channelLabel,
                    $order->payment_method_label,
                ])));
                if (! str_contains($haystack, $search)) {
                    continue;
                }
            }

            $displayAmount = match ($this->cashTypeFilter) {
                'tunai' => $amounts['cash'],
                'rekening' => $amounts['non_cash'],
                default => $amount,
            };
            $displayCashTypeLabel = match ($this->cashTypeFilter) {
                'tunai' => 'Tunai',
                'rekening' => 'Rekening',
                default => $isSplit ? 'Split (Tunai + Rekening)' : ($isCash ? 'Tunai' : 'Rekening'),
            };

            $rows[] = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'date_time' => $order->created_at?->format('d/m/Y H:i') ?? '-',
                'channel_key' => $channelKey,
                'channel_label' => $channelLabel,
                'customer_name' => $order->customer_name ?: 'Pelanggan',
                'payment_method_label' => $order->payment_method_label,
                'cash_type' => $cashType,
                'cash_type_label' => $displayCashTypeLabel,
                'amount' => $displayAmount,
            ];
        }

        // Cash Transfers between Tunai & Rekening
        $transferQuery = CashTransfer::query()->with('user:id,name');
        if ($range !== null) {
            $transferQuery->whereBetween('transferred_at', $range);
        }
        $transfers = $transferQuery->latest('transferred_at')->get();

        $rekeningTransferNet = 0.0;
        $tunaiTransferNet = 0.0;
        $transferRows = [];

        foreach ($transfers as $t) {
            $amt = (float) $t->amount;
            if ($t->from_account === 'tunai' && $t->to_account === 'rekening') {
                $tunaiTransferNet -= $amt;
                $rekeningTransferNet += $amt;
                $dirLabel = 'Tunai → Rekening';
            } else {
                $rekeningTransferNet -= $amt;
                $tunaiTransferNet += $amt;
                $dirLabel = 'Rekening → Tunai';
            }

            $transferRows[] = [
                'id' => $t->id,
                'transferred_at' => $t->transferred_at?->format('d/m/Y H:i') ?? '-',
                'from_account' => $t->from_account,
                'to_account' => $t->to_account,
                'direction_label' => $dirLabel,
                'amount' => $amt,
                'notes' => $t->notes ?: '-',
                'user_name' => $t->user?->name ?? 'Admin',
            ];
        }

        $rekeningTotal = $rekeningSales + $rekeningTransferNet;
        $tunaiTotal = $tunaiSales + $tunaiTransferNet;

        // Paid Product Purchases (PO) deduction
        $purchaseQuery = ProductPurchase::query()
            ->where('is_paid', true)
            ->where('status', '!=', ProductPurchase::STATUS_DIBATALKAN);

        if ($range !== null) {
            $purchaseQuery->where(function ($q) use ($range) {
                $q->whereBetween('paid_at', [$range[0]->toDateString(), $range[1]->toDateString()])
                    ->orWhere(function ($sub) use ($range) {
                        $sub->whereNull('paid_at')
                            ->whereBetween('purchase_date', [$range[0]->toDateString(), $range[1]->toDateString()]);
                    });
            });
        }

        $purchases = $purchaseQuery->latest('id')->get();
        $rekeningPurchaseOut = 0.0;
        $tunaiPurchaseOut = 0.0;
        $purchaseRows = [];

        foreach ($purchases as $po) {
            $amt = max(0.0, (float) ($po->total_amount ?? 0));
            $pm = ($po->payment_method ?? ProductPurchase::PAYMENT_REKENING) === ProductPurchase::PAYMENT_TUNAI
                ? 'tunai'
                : 'rekening';

            if ($pm === 'tunai') {
                $tunaiPurchaseOut += $amt;
            } else {
                $rekeningPurchaseOut += $amt;
            }

            $purchaseRows[] = [
                'id' => $po->id,
                'purchase_number' => $po->purchase_number,
                'date' => ($po->paid_at ?? $po->purchase_date ?? $po->created_at)?->format('d/m/Y') ?? '-',
                'supplier_name' => $po->supplier_name ?: '—',
                'payment_method' => $pm,
                'payment_method_label' => ProductPurchase::PAYMENT_LABELS[$pm] ?? 'Rekening',
                'amount' => $amt,
            ];
        }

        $rekeningTotal -= $rekeningPurchaseOut;
        $tunaiTotal -= $tunaiPurchaseOut;

        // POS Cash Flow (Kas Masuk / Kas Keluar via Tunai atau Rekening)
        $cashflowQuery = PosCashFlow::query()->with('user:id,name');
        if ($range !== null) {
            $cashflowQuery->whereBetween('recorded_at', $range);
        }
        $cashflows = $cashflowQuery->latest('recorded_at')->get();

        $rekeningCashflowNet = 0.0;
        $tunaiCashflowNet = 0.0;
        $cashflowRows = [];

        foreach ($cashflows as $cf) {
            $amt = max(0.0, (float) ($cf->amount ?? 0));

            if ($cf->category === PosCashFlow::CATEGORY_CASH_WITHDRAWAL) {
                $tunaiTransferNet -= $amt;
                $rekeningTransferNet += $amt;
                $tunaiTotal -= $amt;
                $rekeningTotal += $amt;

                $transferRows[] = [
                    'id' => 'pos-cf-'.$cf->id,
                    'transferred_at' => $cf->recorded_at?->format('d/m/Y H:i') ?? '-',
                    'from_account' => 'tunai',
                    'to_account' => 'rekening',
                    'direction_label' => 'Tunai → Rekening (POS)',
                    'amount' => $amt,
                    'notes' => $cf->description ?: 'Setor tunai sebagian dari laci POS',
                    'user_name' => $cf->user?->name ?? 'Kasir',
                ];

                continue;
            }

            $signed = $cf->type === 'in' ? $amt : -$amt;
            $pm = ($cf->payment_method ?? PosCashFlow::PAYMENT_TUNAI) === PosCashFlow::PAYMENT_REKENING
                ? 'rekening'
                : 'tunai';

            if ($pm === 'rekening') {
                $rekeningCashflowNet += $signed;
            } else {
                $tunaiCashflowNet += $signed;
            }

            $cashflowRows[] = [
                'id' => $cf->id,
                'recorded_at' => $cf->recorded_at?->format('d/m/Y H:i') ?? '-',
                'type' => $cf->type,
                'type_label' => $cf->type_label,
                'category_label' => $cf->category_label,
                'description' => $cf->description ?: '-',
                'payment_method' => $pm,
                'payment_method_label' => PosCashFlow::PAYMENT_LABELS[$pm] ?? 'Tunai',
                'amount' => $amt,
                'signed_amount' => $signed,
                'user_name' => $cf->user?->name ?? 'Kasir',
            ];
        }

        $rekeningTotal += $rekeningCashflowNet;
        $tunaiTotal += $tunaiCashflowNet;

        // POS Money Exchanges (Tukar Uang Tunai <-> QRIS)
        $exchangeQuery = PosMoneyExchange::query();
        if ($range !== null) {
            $exchangeQuery->whereBetween('exchanged_at', $range);
        }
        $exchanges = $exchangeQuery->get();
        $tunaiToQrisTotal = (float) $exchanges->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');
        $qrisToTunaiTotal = (float) $exchanges->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount');
        $rekeningExchangeNet = $tunaiToQrisTotal - $qrisToTunaiTotal;
        $tunaiExchangeNet = $qrisToTunaiTotal - $tunaiToQrisTotal;
        $rekeningTotal += $rekeningExchangeNet;
        $tunaiTotal += $tunaiExchangeNet;

        $filteredTotal = array_sum(array_column($rows, 'amount'));

        return [
            'rekening_sales' => $rekeningSales,
            'rekening_transfer_net' => $rekeningTransferNet,
            'rekening_purchase_out' => $rekeningPurchaseOut,
            'rekening_cashflow_net' => $rekeningCashflowNet,
            'rekening_exchange_net' => $rekeningExchangeNet,
            'rekening_total' => $rekeningTotal,
            'rekening_count' => $rekeningCount,
            'rekening_by_channel' => $rekeningByChannel,
            'tunai_sales' => $tunaiSales,
            'tunai_transfer_net' => $tunaiTransferNet,
            'tunai_purchase_out' => $tunaiPurchaseOut,
            'tunai_cashflow_net' => $tunaiCashflowNet,
            'tunai_exchange_net' => $tunaiExchangeNet,
            'tunai_total' => $tunaiTotal,
            'tunai_count' => $tunaiCount,
            'tunai_by_channel' => $tunaiByChannel,
            'grand_total' => $rekeningTotal + $tunaiTotal,
            'total_count' => $rekeningCount + $tunaiCount,
            'filtered_total' => $filteredTotal,
            'rows' => $rows,
            'transfers' => $transferRows,
            'purchases' => $purchaseRows,
            'cashflows' => $cashflowRows,
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $report = $this->reportData;
        $rows = $report['rows'];
        $filename = 'laporan-keuangan-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($rows, $report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No',
                'Tanggal',
                'No. Order',
                'Channel',
                'Pelanggan',
                'Metode Pembayaran',
                'Jenis Kas',
                'Nominal (Rp)',
            ]);

            foreach ($rows as $idx => $row) {
                fputcsv($out, [
                    $idx + 1,
                    $row['date_time'],
                    $row['order_number'],
                    $row['channel_label'],
                    $row['customer_name'],
                    $row['payment_method_label'],
                    $row['cash_type_label'],
                    (int) round($row['amount']),
                ]);
            }

            fputcsv($out, ['', '', '', '', '', '', 'TOTAL FILTER', (int) round($report['filtered_total'])]);
            fputcsv($out, ['', '', '', '', '', '', 'TOTAL KAS REKENING', (int) round($report['rekening_total'])]);
            fputcsv($out, ['', '', '', '', '', '', 'TOTAL KAS TUNAI', (int) round($report['tunai_total'])]);
            fputcsv($out, ['', '', '', '', '', '', 'TOTAL SELURUH KAS', (int) round($report['grand_total'])]);

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
