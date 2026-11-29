<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class BackfillMarketplaceStock extends Command
{
    protected $signature = 'marketplace:backfill-stock {--dry-run : Hanya tampilkan daftar tanpa memotong stok}';

    protected $description = 'Potong stok website untuk pesanan marketplace (TikTok/Shopee) tersimpan yang stoknya belum terpotong';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        $orders = Order::query()
            ->where(fn ($q) => $q->where('order_number', 'like', 'TTS-%')->orWhere('order_number', 'like', 'SP-%'))
            ->where('payment_status', 'paid')
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->with('items.variant.product', 'items.product')
            ->orderBy('id')
            ->get()
            ->filter(fn (Order $o) => empty((is_array($o->payment_details) ? $o->payment_details : [])['stock_deducted_at']));

        if ($orders->isEmpty()) {
            $this->info('Tidak ada pesanan marketplace yang perlu dipotong stoknya.');

            return self::SUCCESS;
        }

        $rows = [];
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if (! $item->product_variant_id && ! $item->product_id) {
                    continue;
                }
                $rows[] = [
                    $order->order_number,
                    $item->variant?->product?->name ?? $item->product?->name ?? $item->product_name,
                    $item->variant?->label ?? '-',
                    $item->variant?->sku ?? '-',
                    (int) $item->quantity,
                    $item->variant?->stock ?? $item->product?->stock,
                ];
            }
        }

        $this->table(['Pesanan', 'Produk Website', 'Varian', 'SKU', 'Qty', 'Stok Saat Ini'], $rows);
        $this->line("Total pesanan: {$orders->count()}");

        if ($dry) {
            $this->warn('Mode dry-run: stok belum diubah.');

            return self::SUCCESS;
        }

        foreach ($orders as $order) {
            $order->syncMarketplaceStock();
        }

        $this->info("Stok berhasil dipotong untuk {$orders->count()} pesanan marketplace.");

        return self::SUCCESS;
    }
}
