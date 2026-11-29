<?php

namespace App\Services;

use App\Models\FixedBundle;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

/**
 * Pecah 1 baris pesanan marketplace yang terhubung ke Paket Bundling
 * menjadi baris-baris produk komponen (agar HPP, laporan, dan riwayat stok akurat).
 */
class MarketplaceBundleOrderItems
{
    /**
     * @return int jumlah baris komponen yang disimpan
     */
    public static function sync(Order $order, FixedBundle $bundle, string $mpProductName, string $mpSkuName, float $unitPrice, int $bundleQty): int
    {
        $bundle->loadMissing(['items.product', 'items.variant']);
        $bundleQty = max(1, $bundleQty);
        $lineTotal = max(0.0, $unitPrice) * $bundleQty;

        // Hapus baris lama untuk listing ini (mis. hasil pencocokan otomatis sebelum dipetakan ke paket)
        OrderItem::where('order_id', $order->id)
            ->where('product_name', $mpProductName)
            ->where('variant_label', $mpSkuName)
            ->delete();

        $components = $bundle->items->filter(fn ($item) => $item->product_variant_id && $item->variant);
        if ($components->isEmpty()) {
            return 0;
        }

        // Bobot alokasi harga = harga web varian x qty per paket
        $weights = $components->map(fn ($item) => max(0.0, (float) $item->variant->price) * max(1, (int) $item->quantity));
        $totalWeight = (float) $weights->sum();
        $totalUnits = (int) $components->sum(fn ($item) => max(1, (int) $item->quantity));

        $saved = 0;
        $allocated = 0.0;
        $lastKey = $components->keys()->last();

        foreach ($components as $key => $item) {
            $perBundleQty = max(1, (int) $item->quantity);
            $qty = $perBundleQty * $bundleQty;

            if ($key === $lastKey) {
                $subtotal = round($lineTotal - $allocated, 2);
            } else {
                $share = $totalWeight > 0
                    ? $weights[$key] / $totalWeight
                    : $perBundleQty / max(1, $totalUnits);
                $subtotal = round($lineTotal * $share, 2);
                $allocated += $subtotal;
            }

            $variant = $item->variant;
            $productName = $item->product?->name ?? $variant->product?->name ?? 'Produk';
            $variantLabel = Str::limit(trim(($variant->label ?: 'Standar') . ' (Paket: ' . $bundle->name . ')'), 250, '');

            OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'product_name' => $productName,
                    'variant_label' => $variantLabel,
                ],
                [
                    'product_id' => $item->product_id ?: $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'cost_price' => $variant->cost_price,
                    'price' => $qty > 0 ? round($subtotal / $qty, 2) : 0,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]
            );
            $saved++;
        }

        return $saved;
    }
}
