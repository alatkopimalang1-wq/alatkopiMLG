<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedMarketplaceProduct extends Model
{
    protected $fillable = [
        'platform',
        'marketplace_product_id',
        'marketplace_product_name',
        'reason',
    ];

    /**
     * @var array<string, array{ids: array<string, bool>, names: array<string, bool>}>
     */
    protected static array $cache = [];

    public static function clearRuntimeCache(): void
    {
        static::$cache = [];
    }

    public static function isBlocked(string $platform, ?string $marketplaceProductId, ?string $marketplaceProductName): bool
    {
        if (! isset(static::$cache[$platform])) {
            $rows = static::where('platform', $platform)->get(['marketplace_product_id', 'marketplace_product_name']);
            $ids = [];
            $names = [];
            foreach ($rows as $row) {
                if (! empty($row->marketplace_product_id)) {
                    $ids[(string) $row->marketplace_product_id] = true;
                }
                if (! empty($row->marketplace_product_name)) {
                    $names[mb_strtolower(trim((string) $row->marketplace_product_name))] = true;
                }
            }
            static::$cache[$platform] = ['ids' => $ids, 'names' => $names];
        }

        if ($marketplaceProductId !== null && $marketplaceProductId !== '' && isset(static::$cache[$platform]['ids'][(string) $marketplaceProductId])) {
            return true;
        }

        if ($marketplaceProductName !== null && $marketplaceProductName !== '') {
            $norm = mb_strtolower(trim($marketplaceProductName));
            if (isset(static::$cache[$platform]['names'][$norm])) {
                return true;
            }
        }

        return false;
    }
}
