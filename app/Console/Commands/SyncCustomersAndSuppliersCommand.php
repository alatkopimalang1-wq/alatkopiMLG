<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Order;
use App\Models\ProductPurchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Console\Command;

class SyncCustomersAndSuppliersCommand extends Command
{
    protected $signature = 'app:sync-customers-suppliers';

    protected $description = 'Backfill customers and suppliers tables from existing users, orders, and product purchases';

    public function handle(): int
    {
        $custCount = 0;

        // 1. From registered customer users
        User::query()
            ->where(function ($q) {
                $q->where('role', 'customer')
                    ->orWhere(function ($q2) {
                        $q2->whereNull('role')->whereNull('pos_role');
                    });
            })
            ->chunkById(100, function ($users) use (&$custCount) {
                foreach ($users as $user) {
                    $phone = trim((string) ($user->phone ?? ''));
                    $email = trim((string) ($user->email ?? ''));
                    $name = trim((string) ($user->name ?? ''));
                    if ($name === '') {
                        continue;
                    }

                    $query = Customer::query();
                    if ($user->id) {
                        $query->where('user_id', $user->id);
                    }
                    if ($phone !== '' && $phone !== '-') {
                        $query->orWhere('phone', $phone);
                    } elseif ($email !== '') {
                        $query->orWhere('email', $email);
                    } else {
                        $query->orWhere('name', $name);
                    }

                    $customer = $query->first();
                    if (! $customer) {
                        Customer::create([
                            'name' => $name,
                            'phone' => ($phone !== '' && $phone !== '-') ? $phone : null,
                            'email' => $email !== '' ? $email : null,
                            'address' => $user->address ?: null,
                            'city' => $user->city ?: null,
                            'user_id' => $user->id,
                            'is_active' => true,
                        ]);
                        $custCount++;
                    }
                }
            });

        // 2. From existing POS orders only (do not auto-import website checkout customers)
        $ignoredNames = ['pelanggan kasir', 'pelanggan toko', 'pelanggan', 'pelanggan website', 'guest', '-'];
        Order::query()
            ->where('order_number', 'like', 'POS-%')
            ->whereNotNull('customer_name')
            ->orderByDesc('id')
            ->chunkById(200, function ($orders) use (&$custCount, $ignoredNames) {
                foreach ($orders as $order) {
                    $name = trim((string) ($order->customer_name ?? ''));
                    $phone = trim((string) ($order->customer_phone ?? ''));
                    if ($name === '' || in_array(strtolower($name), $ignoredNames, true)) {
                        continue;
                    }
                    // Skip masked marketplace names like A***f R***
                    if (str_contains($name, '***') || str_contains($phone, '***')) {
                        continue;
                    }

                    $cleanPhone = ($phone !== '' && $phone !== '-') ? $phone : null;
                    $existing = $cleanPhone
                        ? Customer::where('phone', $cleanPhone)->first()
                        : Customer::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();

                    if (! $existing) {
                        Customer::create([
                            'name' => $name,
                            'phone' => $cleanPhone,
                            'address' => $order->customer_address ?: null,
                            'user_id' => $order->user_id ?: null,
                            'is_active' => true,
                        ]);
                        $custCount++;
                    }
                }
            });

        // 3. From product_purchases suppliers
        $supCount = 0;
        ProductPurchase::query()
            ->whereNotNull('supplier_name')
            ->where('supplier_name', '!=', '')
            ->orderByDesc('id')
            ->chunkById(100, function ($purchases) use (&$supCount) {
                foreach ($purchases as $po) {
                    $name = trim((string) $po->supplier_name);
                    if ($name === '' || $name === '-') {
                        continue;
                    }
                    $exists = Supplier::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
                    if (! $exists) {
                        Supplier::create([
                            'name' => $name,
                            'phone' => trim((string) ($po->supplier_phone ?? '')) ?: null,
                            'address' => trim((string) ($po->supplier_address ?? '')) ?: null,
                            'is_active' => true,
                        ]);
                        $supCount++;
                    }
                }
            });

        $this->info("Synced {$custCount} new customers and {$supCount} new suppliers.");

        return self::SUCCESS;
    }
}
