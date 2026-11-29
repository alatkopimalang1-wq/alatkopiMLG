<?php

namespace App\Filament\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

/**
 * Opsi dropdown produk bergambar (thumbnail + nama) untuk Select Filament.
 * Pakai bersama ->allowHtml()->searchable() agar daftar produk tampil lengkap
 * dengan foto dan bisa dicari langsung (seperti di Mapping Produk Marketplace).
 */
class ProductSelectOptions
{
    /**
     * @param  Builder|null  $query  Query produk (sudah difilter). Default: semua produk.
     * @param  bool  $withSku  Tampilkan SKU varian di bawah nama (ikut bisa dicari).
     * @param  string  $keyBy  Kolom produk yang dipakai sebagai nilai opsi (default: id).
     * @return array<int|string, string>
     */
    public static function make(?Builder $query = null, bool $withSku = false, string $keyBy = 'id'): array
    {
        $query ??= Product::query();

        return $query
            ->with(['primaryImage', 'images', 'variants'])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Product $product): array => [
                $product->{$keyBy} => static::html($product, $withSku),
            ])
            ->all();
    }

    public static function html(Product $product, bool $withSku = false): string
    {
        $safeName = e($product->name);
        $safeImg = e(static::imageUrl($product));

        $skuLine = '';
        if ($withSku) {
            $skus = $product->variants?->pluck('sku')->filter()->unique()->values() ?? collect();
            if ($skus->isNotEmpty()) {
                $skuLine = '<span style="display:block;font-size:11px;opacity:.6;">SKU: ' . e($skus->implode(', ')) . '</span>';
            }
        }

        return '<div style="display:flex;align-items:center;gap:10px;">'
            . "<img src=\"{$safeImg}\" alt=\"\" loading=\"lazy\" style=\"width:32px;height:32px;border-radius:6px;object-fit:cover;flex-shrink:0;border:1px solid rgba(0,0,0,0.08);\" />"
            . "<span style=\"font-weight:500;\">{$safeName}{$skuLine}</span>"
            . '</div>';
    }

    public static function imageUrl(Product $product): string
    {
        $raw = $product->primaryImage?->path
            ?? $product->images?->first(fn ($img) => ! empty($img->path))?->path
            ?? $product->variants?->first(fn ($v) => ! empty($v->image))?->image;

        if (! $raw) {
            return asset('brand/logo-circle.png');
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        return asset('storage/' . ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', trim($raw)), '/'));
    }
}
