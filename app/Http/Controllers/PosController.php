<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\FixedBundle;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PosCashFlow;
use App\Models\PosHeldOrder;
use App\Models\PosMoneyExchange;
use App\Models\PosStoreClosing;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\PosProfitLossExcelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PosController extends Controller
{
    /**
     * Resolve POS payment settings from Owner Dashboard (ManageGeneralSettings)
     * so bank accounts and QRIS always follow what Owner configured.
     *
     * @param  array<string, mixed>|null  $settings
     * @return array<string, mixed>
     */
    protected function resolveOwnerPaymentSettings(?array $settings = null): array
    {
        $settings ??= Setting::all()->pluck('value', 'key')->toArray();

        $posPayment = is_array($settings['pos_payment_settings'] ?? null)
            ? $settings['pos_payment_settings']
            : [];

        $banks = is_array($settings['payment_banks'] ?? null) ? $settings['payment_banks'] : [];
        $activeBankLabels = [];
        foreach ($banks as $bank) {
            if (! is_array($bank)) {
                continue;
            }
            if (array_key_exists('is_active', $bank) && ! $bank['is_active']) {
                continue;
            }
            $bankName = trim((string) ($bank['bank_name'] ?? ''));
            $accNo = trim((string) ($bank['account_number'] ?? ''));
            $holder = trim((string) ($bank['account_holder'] ?? ''));
            if ($bankName !== '' && $accNo !== '') {
                $label = "{$bankName} {$accNo}";
                if ($holder !== '') {
                    $label .= " a/n {$holder}";
                }
                $activeBankLabels[] = $label;
            }
        }

        $ownerBankInfo = ! empty($activeBankLabels)
            ? implode(' | ', $activeBankLabels)
            : (string) ($posPayment['bank_info'] ?? '');

        $qrisMerchant = trim((string) ($settings['payment_qris_merchant_name'] ?? 'ALAT KOPI MALANG'));
        $qrisNmid = trim((string) ($settings['payment_qris_nmid'] ?? ''));
        $qrisImage = $settings['payment_qris_image'] ?? null;
        $qrisImageUrl = ! empty($qrisImage)
            ? (str_starts_with((string) $qrisImage, 'http')
                ? (string) $qrisImage
                : '/storage/'.ltrim((string) $qrisImage, '/'))
            : null;

        $ownerQrisInstructions = "Scan QRIS {$qrisMerchant}"
            .($qrisNmid !== '' ? " (NMID: {$qrisNmid})" : '');

        return [
            'enable_cash' => (bool) ($posPayment['enable_cash'] ?? true),
            'enable_qris' => (bool) ($settings['payment_qris_enabled'] ?? ($posPayment['enable_qris'] ?? true)),
            'enable_debit' => (bool) ($posPayment['enable_debit'] ?? true),
            'enable_bank_transfer' => (bool) ($settings['payment_bank_enabled'] ?? ($posPayment['enable_bank_transfer'] ?? true)),
            'qris_instructions' => $ownerQrisInstructions,
            'qris_merchant_name' => $qrisMerchant,
            'qris_nmid' => $qrisNmid,
            'qris_image_url' => $qrisImageUrl,
            'bank_info' => $ownerBankInfo,
        ];
    }

    /**
     * Render the POS application interface.
     */
    public function index(): Response
    {
        $products = $this->getPosProducts();
        $categories = $this->getPosCategories();

        $user = auth()->user();
        $isStaffCashier = (bool) ($user && ! $user->isOwner());

        $recentOrdersQuery = Order::where(function ($query) {
            $query->where('order_number', 'like', 'POS-%')
                ->orWhere('payment_details->source', 'pos');
        });

        if ($isStaffCashier && $user) {
            $recentOrdersQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        }

        $recentOrders = $recentOrdersQuery
            ->whereDate('created_at', now()->format('Y-m-d'))
            ->latest('created_at')
            ->take(50)
            ->with(['items.serials', 'items.product.primaryImage'])
            ->get()
            ->map(fn (Order $o) => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => $o->customer_name,
                'customer_phone' => $o->customer_phone,
                'customer_address' => $o->customer_address,
                'shipping_cost' => (float) $o->shipping_cost,
                'shipping_courier' => $o->shipping_courier,
                'shipping_service' => $o->shipping_service,
                'total_amount' => (float) $o->total_amount,
                'subtotal' => (float) $o->subtotal,
                'payment_method' => $o->payment_method,
                'payment_method_label' => $o->payment_method_label,
                'payment_status' => $o->payment_status,
                'payment_status_label' => $o->payment_status_label,
                'status' => $o->status,
                'status_label' => $o->status_label,
                'refunded_at' => $o->payment_details['refunded_at'] ?? null,
                'refund_reason' => $o->payment_details['refund_reason'] ?? null,
                'refunded_by_name' => $o->payment_details['refunded_by_name'] ?? null,
                'refund_amount' => isset($o->payment_details['refund_amount']) ? (float) $o->payment_details['refund_amount'] : null,
                'created_at' => $o->created_at->format('d/m/Y H:i'),
                'items_count' => $o->items->sum('quantity'),
                'items' => $o->items->map(fn (OrderItem $i) => [
                    'product_name' => $i->product_name,
                    'variant_label' => $i->variant_label,
                    'image' => $i->product?->primaryImage?->url ?? null,
                    'price' => (float) $i->price,
                    'quantity' => $i->quantity,
                    'subtotal' => (float) $i->subtotal,
                    'custom_notes' => $i->custom_notes,
                    'serial_numbers' => $i->serials->pluck('serial_number')->values()->all(),
                ]),
                'payment_details' => $o->payment_details,
            ]);

        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // Printer & Receipt Settings
        $defaultPrinterSettings = [
            'paper_width' => '80mm',
            'store_name' => $settings['store_name'] ?? 'Alat Kopi Malang',
            'tagline' => $settings['store_tagline'] ?? 'Menyentuh Hati, Merangkai Cerita',
            'address' => $settings['address'] ?? $settings['store_address'] ?? 'Ruko Tlogomas Square Kav.34 Lowokwaru Kota Malang',
            'phone' => $settings['whatsapp_number'] ?? $settings['phone'] ?? '0821-3209-5241',
            'instagram' => $settings['instagram_handle'] ?? '@alat_kopi_malang',
            'receipt_footer' => "Terima kasih atas kunjungan Anda!\nFreshly Roasted with Heart.",
            'auto_print' => false,
            'printer_name' => 'POS80 Printer',
            'printer_driver' => 'POS80 Printer | WINDOWS',
            'receipt_columns' => 46,
            'receipt_columns_58mm' => 32,
            'receipt_columns_80mm' => 46,
            'custom_paper_width_mm' => 80,
            'custom_printable_width_mm' => 72,
            'custom_receipt_columns' => 46,
            'max_item_name_length' => 40,
            'margin_horizontal' => '0mm',
            'margin_feed_lines' => 2,
            'copies' => 1,
            'show_logo' => true,
            'formatting' => 'formatted',
            'open_cash_drawer' => true,
            'line_display' => 'none',
            'is_cashier_printer' => true,
            'font_family' => 'sans-serif',
            'font_size' => 'normal',
            'font_weight' => 'bold',
            'connection_type' => 'usb',
            'usb_printer_name' => 'POS80 Printer',
        ];
        $printerSettings = array_merge(
            $defaultPrinterSettings,
            is_array($settings['pos_printer_settings'] ?? null) ? $settings['pos_printer_settings'] : []
        );

        // Layout & Grid Settings
        $defaultLayoutSettings = [
            'grid_density' => 'normal',
            'grid_columns' => 'auto',
        ];
        $layoutSettings = array_merge(
            $defaultLayoutSettings,
            is_array($settings['pos_layout_settings'] ?? null) ? $settings['pos_layout_settings'] : []
        );

        // Payment Settings (synced from Owner Dashboard: payment_banks & payment_qris_*)
        $paymentSettings = $this->resolveOwnerPaymentSettings($settings);

        // Today's Cash Flow Summary
        $todayDate = now()->format('Y-m-d');
        $cashSalesQuery = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->whereIn('payment_method', ['cash', 'split'])
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $todayDate);

        $refundsQuery = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_status', 'refunded')
            ->whereDate('updated_at', $todayDate);

        $cashInQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $todayDate)->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI);
        $cashOutQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $todayDate)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $cashTakenQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $todayDate)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);

        if ($isStaffCashier && $user) {
            $cashSalesQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
            $refundsQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        }

        // Pengeluaran & pemasukan POS hanya tampil untuk akun pembuatnya, kecuali Owner
        $exchangeQuery = PosMoneyExchange::whereDate('exchanged_at', $todayDate);
        if ($user && ! $user->isOwner()) {
            $cashInQuery->where('user_id', $user->id);
            $cashOutQuery->where('user_id', $user->id);
            $cashTakenQuery->where('user_id', $user->id);
            $exchangeQuery->where('user_id', $user->id);
        }

        $todayCashSales = (float) $cashSalesQuery->get(['id', 'payment_method', 'total_amount', 'payment_details'])
            ->sum(fn (Order $o) => $o->getCashAndNonCashAmounts()['cash']);
        $todayRefunds = (float) $refundsQuery->sum('total_amount');
        $todayRefundCount = $refundsQuery->count();
        $todayCashIn = (float) $cashInQuery->sum('amount');
        $todayCashOut = (float) $cashOutQuery->sum('amount');
        $todayCashTaken = (float) $cashTakenQuery->sum('amount');
        $todayExchangeNet = (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
            - (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

        $cashDrawerToday = [
            'cash_sales' => $todayCashSales,
            'refund_total' => $todayRefunds,
            'refund_count' => $todayRefundCount,
            'cash_in' => $todayCashIn,
            'cash_out' => $todayCashOut,
            'cash_taken' => $todayCashTaken,
            'exchange_net' => $todayExchangeNet,
            'net_cash' => $todayCashSales + $todayCashIn - $todayCashOut - $todayCashTaken + $todayExchangeNet,
        ];

        $userId = auth()->id();
        $heldOrders = PosHeldOrder::holding()
            ->with('user')
            ->get()
            ->map(fn (PosHeldOrder $h) => [
                'id' => $h->id,
                'queue_number' => $h->queue_number,
                'customer_name' => $h->customer_name,
                'customer_phone' => $h->customer_phone,
                'notes' => $h->notes,
                'items' => $h->items,
                'items_count' => collect($h->items)->sum('quantity'),
                'subtotal' => (float) $h->subtotal,
                'discount_amount' => (float) $h->discount_amount,
                'total_amount' => (float) $h->total_amount,
                'held_at' => $h->held_at ? $h->held_at->format('H:i') : $h->created_at->format('H:i'),
                'cashier_name' => $h->user?->name ?? 'Kasir',
                'hold_stock' => (bool) ($h->payment_info['hold_stock'] ?? false),
            ]);

        return Inertia::render('pos', [
            'products' => $products,
            'categories' => $categories,
            'recentOrders' => $recentOrders,
            'heldOrders' => $heldOrders,
            'queueOrders' => $heldOrders,
            'printerSettings' => $printerSettings,
            'paymentSettings' => $paymentSettings,
            'layoutSettings' => $layoutSettings,
            'byobSettings' => Setting::get('byob_settings', []),
            'cashDrawerToday' => $cashDrawerToday,
            'settings' => [
                'printer' => $printerSettings,
                'payments' => $paymentSettings,
                'layout' => $layoutSettings,
            ],
            'todayCashDrawer' => $cashDrawerToday,
            'cashier' => [
                'id' => auth()->id(),
                'name' => auth()->user()?->name ?? 'Kasir Alat Kopi Malang',
                'email' => auth()->user()?->email,
                'role' => auth()->user()?->pos_role ?: (auth()->user()?->role ?? 'kasir'),
                'is_owner' => auth()->user() && auth()->user()->isOwner(),
                'is_admin' => auth()->user() && auth()->user()->isAdmin(),
                'is_staff_restricted' => $isStaffCashier,
                'can_view_profit_loss' => auth()->user() && auth()->user()->isOwner(),
            ],
            'staffList' => (auth()->user() && auth()->user()->isOwner())
                ? User::query()
                    ->where(function ($q) {
                        $q->whereIn('pos_role', ['owner', 'admin', 'kasir'])
                            ->orWhere(function ($q2) {
                                $q2->whereNull('pos_role')
                                    ->whereIn('role', ['owner', 'admin', 'kasir']);
                            });
                    })
                    ->orWhere('id', 1)
                    ->orderBy('name')
                    ->get(['id', 'name', 'email', 'role', 'pos_role', 'phone', 'created_at'])
                : [],
        ]);
    }

    /**
     * Process checkout for POS order.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer',
            'items.*.variant_id' => 'nullable|integer',
            'items.*.product_name' => 'nullable|string|max:255',
            'items.*.variant_label' => 'nullable|string|max:100',
            'items.*.cost_price' => 'nullable|numeric|min:0',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.is_manual' => 'nullable|boolean',
            'items.*.quantity' => 'required|integer|min:1|max:9999',
            'items.*.notes' => 'nullable|string|max:255',
            'items.*.serial_numbers' => 'nullable|array',
            'items.*.serial_numbers.*' => 'nullable|string|max:100',
            'items.*.discount_amount' => 'nullable|numeric|min:0',
            'items.*.discount_type' => 'nullable|string|in:fixed,percent',
            'items.*.discount_value' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string|in:cash,qris,debit,bank_transfer,split',
            'cash_tendered' => 'nullable|numeric|min:0',
            'split_cash_amount' => 'nullable|numeric|min:0',
            'split_non_cash_method' => 'nullable|string|in:qris,debit,bank_transfer',
            'discount_amount' => 'nullable|numeric|min:0',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'customer_address' => 'nullable|string|max:500',
            'shipping_cost' => 'nullable|numeric|min:0',
            'shipping_courier' => 'nullable|string|max:100',
            'shipping_service' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $totalItemDiscounts = 0;
            $orderLines = [];

            foreach ($validated['items'] as $itemData) {
                $variantId = $itemData['variant_id'] ?? null;
                $isManual = ! empty($itemData['is_manual']) || empty($variantId) || $variantId <= 0;

                if ($isManual) {
                    $product = null;
                    $variant = null;
                    $price = max(0, (float) ($itemData['price'] ?? 0));
                    $costPrice = isset($itemData['cost_price']) && $itemData['cost_price'] !== null && $itemData['cost_price'] !== ''
                        ? max(0, (float) $itemData['cost_price'])
                        : 0.0;
                    $productName = ! empty($itemData['product_name']) ? trim($itemData['product_name']) : 'Item Manual';
                    $variantLabel = ! empty($itemData['variant_label']) ? trim($itemData['variant_label']) : 'Manual';
                } else {
                    $variant = ProductVariant::with('product')->lockForUpdate()->find($variantId);
                    if (! $variant) {
                        $product = null;
                        $price = max(0, (float) ($itemData['price'] ?? 0));
                        $costPrice = isset($itemData['cost_price']) && $itemData['cost_price'] !== null && $itemData['cost_price'] !== ''
                            ? max(0, (float) $itemData['cost_price'])
                            : 0.0;
                        $productName = ! empty($itemData['product_name']) ? trim($itemData['product_name']) : 'Item Manual';
                        $variantLabel = ! empty($itemData['variant_label']) ? trim($itemData['variant_label']) : 'Manual';
                    } else {
                        $product = $variant->product;
                        $isByob = $product && ($product->slug === 'byob' || $product->series === 'cybr' || $product->series === 'custom-blend');
                        $price = (isset($itemData['price']) && $itemData['price'] !== null && $itemData['price'] !== '' && (float) $itemData['price'] >= 0)
                            ? (float) $itemData['price']
                            : (float) $variant->price;
                        $costPrice = isset($itemData['cost_price']) && $itemData['cost_price'] !== null && $itemData['cost_price'] !== ''
                            ? max(0, (float) $itemData['cost_price'])
                            : (float) ($variant->cost_price ?? 0);
                        $productName = ($isByob && ! empty($itemData['product_name']))
                            ? trim($itemData['product_name'])
                            : ($product ? $product->name : ($itemData['product_name'] ?? 'Item Produk'));
                        $variantLabel = ($isByob && ! empty($itemData['variant_label']))
                            ? trim($itemData['variant_label'])
                            : ($variant->label ?: ($itemData['variant_label'] ?? 'Standar'));
                    }
                }

                $quantity = (int) $itemData['quantity'];
                $isPreorder = (bool) ($product?->is_preorder ?? false);

                if ($variant && $isPreorder && $product && $product->stock_status === 'out_of_stock') {
                    throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                        'message' => "Produk Pre-Order '{$productName}' ({$variantLabel}) sedang kosong (Habis).",
                    ], 422));
                }

                if ($variant && ! $isPreorder) {
                    $availableStock = (int) ($variant->stock ?? 0);
                    if ($availableStock <= 0 || $quantity > $availableStock) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                            'message' => "Stok '{$productName}' ({$variantLabel}) hanya tersisa {$availableStock} pcs.",
                        ], 422));
                    }
                    $variant->stock = max(0, $availableStock - $quantity);
                    $variant->stock_status = $variant->stock > 0 ? 'in_stock' : 'out_of_stock';
                    $variant->save();
                    $product?->syncStockFromVariants();
                }

                $lineGross = $price * $quantity;
                $itemDiscount = max(0, min($lineGross, (float) ($itemData['discount_amount'] ?? 0)));
                $lineSubtotal = max(0, $lineGross - $itemDiscount);

                $subtotal += $lineGross;
                $totalItemDiscounts += $itemDiscount;

                $notes = $itemData['notes'] ?? null;
                if ($itemDiscount > 0) {
                    $discountNote = 'Diskon: -Rp '.number_format($itemDiscount, 0, ',', '.');
                    $notes = $notes ? "{$notes} ({$discountNote})" : $discountNote;
                }

                $isConsignment = (bool) ($product?->is_consignment ?? false);
                $consignorId = $isConsignment ? $product?->consignor_id : null;
                $vendorPayout = null;
                $storeCommission = null;

                if ($isConsignment && $product) {
                    $split = $product->calculateConsignmentSplit($price, $variant);
                    $vendorPayout = $split['vendor_payout'];
                    $storeCommission = $split['store_commission'];
                }

                $rawSerials = is_array($itemData['serial_numbers'] ?? null) ? $itemData['serial_numbers'] : [];
                $serialNumbers = collect($rawSerials)
                    ->map(fn ($sn) => trim((string) $sn))
                    ->filter(fn ($sn) => $sn !== '')
                    ->unique()
                    ->values()
                    ->all();

                $orderLines[] = [
                    'product_id' => $product?->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $productName,
                    'variant_label' => $variantLabel,
                    'grind_option' => null,
                    'cost_price' => $costPrice,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                    'is_consignment' => $isConsignment,
                    'consignor_id' => $consignorId,
                    'consignment_vendor_payout' => $vendorPayout,
                    'consignment_store_commission' => $storeCommission,
                    'custom_notes' => $notes,
                    '_serial_numbers' => $serialNumbers,
                    '_warranty_label' => $product?->warranty,
                ];
            }

            // Global cart discount is applied on remaining subtotal
            $cartDiscount = max(0, min(max(0, $subtotal - $totalItemDiscounts), (float) ($validated['discount_amount'] ?? 0)));
            $totalDiscount = $totalItemDiscounts + $cartDiscount;
            $shippingCost = max(0, (float) ($validated['shipping_cost'] ?? 0));
            $totalAmount = max(0, ($subtotal - $totalDiscount) + $shippingCost);

            $cashTendered = (float) ($validated['cash_tendered'] ?? 0);
            $splitPaymentDetails = null;
            $paymentChannel = match ($validated['payment_method']) {
                'qris' => 'QRIS Toko Resmi',
                'debit' => 'Mesin EDC',
                'bank_transfer' => 'Transfer Bank',
                default => 'Kasir Tunai',
            };

            if ($validated['payment_method'] === 'split') {
                $splitCashAmount = max(0, (float) ($validated['split_cash_amount'] ?? 0));
                $splitNonCashMethod = (string) ($validated['split_non_cash_method'] ?? '');
                if ($splitCashAmount <= 0 || $splitCashAmount >= $totalAmount) {
                    throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                        'message' => 'Untuk pembayaran split, nominal tunai harus lebih dari Rp 0 dan kurang dari total tagihan.',
                    ], 422));
                }
                if (! in_array($splitNonCashMethod, ['qris', 'debit', 'bank_transfer'], true)) {
                    throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                        'message' => 'Pilih metode non-tunai (QRIS, Debit/EDC, atau Transfer Bank) untuk pembayaran split.',
                    ], 422));
                }
                $splitNonCashAmount = max(0, $totalAmount - $splitCashAmount);
                $effectiveCashTendered = $cashTendered >= $splitCashAmount ? $cashTendered : $splitCashAmount;
                $cashChange = max(0, $effectiveCashTendered - $splitCashAmount);
                $cashTendered = $effectiveCashTendered;
                $nonCashChannelLabel = match ($splitNonCashMethod) {
                    'qris' => 'QRIS',
                    'debit' => 'Debit EDC',
                    'bank_transfer' => 'Transfer Bank',
                };
                $paymentChannel = "Tunai + {$nonCashChannelLabel}";
                $splitPaymentDetails = [
                    'cash_amount' => $splitCashAmount,
                    'cash_tendered' => $effectiveCashTendered,
                    'cash_change' => $cashChange,
                    'non_cash_method' => $splitNonCashMethod,
                    'non_cash_amount' => $splitNonCashAmount,
                ];
            } else {
                $cashChange = ($validated['payment_method'] === 'cash')
                    ? max(0, $cashTendered - $totalAmount)
                    : 0;
            }

            $isShipping = $shippingCost > 0 || ! empty($validated['customer_address']) || ! empty($validated['shipping_courier']);
            $customerAddress = ! empty($validated['customer_address'])
                ? trim($validated['customer_address'])
                : ($isShipping ? 'Alamat Pengiriman' : 'Toko Fisik / POS Kasir');
            $shippingCourier = ! empty($validated['shipping_courier'])
                ? trim($validated['shipping_courier'])
                : ($shippingCost > 0 ? 'Kurir Ekspedisi' : 'POS Kasir (Retail Langsung)');
            $shippingService = ! empty($validated['shipping_service'])
                ? trim($validated['shipping_service'])
                : ($shippingCost > 0 ? 'Pengiriman' : 'Langsung Diterima');

            $orderNumber = Order::generatePosOrderNumber();

            $finalCustomerName = ! empty($validated['customer_name']) ? trim($validated['customer_name']) : 'Pelanggan Kasir';
            $finalCustomerPhone = ! empty($validated['customer_phone']) ? trim($validated['customer_phone']) : '-';

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'customer_name' => $finalCustomerName,
                'customer_phone' => $finalCustomerPhone,
                'customer_address' => $customerAddress,
                'customer_notes' => $validated['notes'] ?? null,
                'shipping_courier' => $shippingCourier,
                'shipping_service' => $shippingService,
                'shipping_cost' => $shippingCost,
                'total_weight_grams' => 0,
                'payment_method' => $validated['payment_method'],
                'payment_channel' => $paymentChannel,
                'payment_status' => 'paid',
                'status' => 'completed',
                'subtotal' => $subtotal,
                'unique_code' => 0,
                'total_amount' => $totalAmount,
                'paid_at' => now(),
                'payment_details' => [
                    'source' => 'pos',
                    'stock_deducted_at' => now()->toIso8601String(),
                    'cashier_id' => auth()->id(),
                    'cashier_name' => auth()->user()?->name ?? 'Kasir',
                    'cash_tendered' => $cashTendered,
                    'cash_change' => $cashChange,
                    'split_payment' => $splitPaymentDetails,
                    'item_discounts' => $totalItemDiscounts,
                    'cart_discount' => $cartDiscount,
                    'discount_amount' => $totalDiscount,
                    'shipping_cost' => $shippingCost,
                    'shipping_courier' => $shippingCourier,
                    'customer_address' => $customerAddress,
                    'discount_breakdown' => [
                        'item_discounts' => $totalItemDiscounts,
                        'cart_discount' => $cartDiscount,
                        'total_discount' => $totalDiscount,
                    ],
                    'notes' => $validated['notes'] ?? null,
                ],
            ]);

            if (strtolower($finalCustomerName) !== 'pelanggan kasir' || ($finalCustomerPhone !== '-' && $finalCustomerPhone !== '')) {
                $cleanPhone = ($finalCustomerPhone !== '-' && $finalCustomerPhone !== '') ? $finalCustomerPhone : null;
                $customer = $cleanPhone
                    ? Customer::where('phone', $cleanPhone)->first()
                    : Customer::whereRaw('LOWER(name) = ?', [strtolower($finalCustomerName)])->first();

                if ($customer) {
                    $updates = [];
                    if ($customer->name === '' && $finalCustomerName !== 'Pelanggan Kasir') {
                        $updates['name'] = $finalCustomerName;
                    }
                    if (! empty($customerAddress) && empty($customer->address)) {
                        $updates['address'] = $customerAddress;
                    }
                    if (! empty($updates)) {
                        $customer->update($updates);
                    }
                } else {
                    Customer::create([
                        'name' => $finalCustomerName,
                        'phone' => $cleanPhone,
                        'address' => $customerAddress ?: null,
                        'is_active' => true,
                    ]);
                }
            }

            $itemSerialMap = [];
            foreach ($orderLines as $line) {
                $serialNumbers = $line['_serial_numbers'] ?? [];
                $warrantyLabel = $line['_warranty_label'] ?? null;
                unset($line['_serial_numbers'], $line['_warranty_label']);

                $createdItem = $order->items()->create($line);
                $recordedSerials = [];

                foreach ($serialNumbers as $sn) {
                    $existingSerial = \App\Models\ProductSerial::where('serial_number', $sn)->lockForUpdate()->first();
                    if ($existingSerial && in_array($existingSerial->status, ['sold', 'in_service'], true)) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                            'success' => false,
                            'message' => "Nomor seri \"{$sn}\" sudah terdaftar terjual atau sedang dalam servis.",
                        ], 422));
                    }

                    $startedAt = now();
                    $expiresAt = \App\Models\ProductSerial::resolveWarrantyExpiry($warrantyLabel, $startedAt);

                    $payload = [
                        'product_id' => $createdItem->product_id,
                        'product_variant_id' => $createdItem->product_variant_id,
                        'order_id' => $order->id,
                        'order_item_id' => $createdItem->id,
                        'product_name' => $createdItem->product_name,
                        'variant_label' => $createdItem->variant_label,
                        'customer_name' => $order->customer_name,
                        'customer_phone' => $order->customer_phone,
                        'source' => 'pos',
                        'status' => 'sold',
                        'warranty_label' => $warrantyLabel,
                        'warranty_started_at' => $startedAt,
                        'warranty_expires_at' => $expiresAt,
                    ];

                    if ($existingSerial) {
                        $existingSerial->update($payload);
                    } else {
                        \App\Models\ProductSerial::create(array_merge($payload, [
                            'serial_number' => $sn,
                            'created_by' => auth()->id(),
                        ]));
                    }

                    $recordedSerials[] = $sn;
                }

                $itemSerialMap[$createdItem->id] = $recordedSerials;
            }

            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi POS berhasil dicatat.',
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'customer_address' => $order->customer_address,
                    'shipping_cost' => (float) $order->shipping_cost,
                    'shipping_courier' => $order->shipping_courier,
                    'shipping_service' => $order->shipping_service,
                    'payment_method' => $order->payment_method,
                    'payment_method_label' => $order->payment_method_label,
                    'subtotal' => (float) $order->subtotal,
                    'discount_amount' => (float) $totalDiscount,
                    'item_discounts' => (float) $totalItemDiscounts,
                    'cart_discount' => (float) $cartDiscount,
                    'total_amount' => (float) $order->total_amount,
                    'cash_tendered' => $cashTendered,
                    'cash_change' => $cashChange,
                    'split_payment' => $splitPaymentDetails,
                    'created_at' => $order->created_at->format('d/m/Y H:i'),
                    'items_count' => count($orderLines),
                    'items' => $order->items->map(fn (OrderItem $i) => [
                        'product_name' => $i->product_name,
                        'variant_label' => $i->variant_label,
                        'image' => $i->product?->primaryImage?->url ?? null,
                        'price' => (float) $i->price,
                        'quantity' => $i->quantity,
                        'subtotal' => (float) $i->subtotal,
                        'custom_notes' => $i->custom_notes,
                        'serial_numbers' => $itemSerialMap[$i->id] ?? [],
                    ]),
                ],
            ]);
        });
    }

    /**
     * Get Sales Report (Harian, Bulanan, Custom).
     */
    public function reports(Request $request): JsonResponse
    {
        $user = auth()->user();
        $isStaffCashier = (bool) ($user && ! $user->isOwner());

        $period = $request->input('period', 'daily');

        if ($period === 'monthly') {
            $monthStr = $request->input('month', now()->format('Y-m'));
            $start = Carbon::parse($monthStr.'-01')->startOfMonth();
            $end = Carbon::parse($monthStr.'-01')->endOfMonth();
            $periodTitle = 'Bulan '.$start->format('F Y');
        } elseif ($period === 'custom') {
            $startDate = $request->input('start_date', now()->subDays(7)->format('Y-m-d'));
            $endDate = $request->input('end_date', now()->format('Y-m-d'));
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $periodTitle = $start->format('d/m/Y').' - '.$end->format('d/m/Y');
        } else {
            // daily
            $dateStr = $request->input('date', now()->format('Y-m-d'));
            $start = Carbon::parse($dateStr)->startOfDay();
            $end = Carbon::parse($dateStr)->endOfDay();
            $periodTitle = 'Hari '.$start->format('d/m/Y');
        }

        // Determine staff scope
        $staffOptions = [];
        $staffBreakdown = [];
        $activeStaffId = 'all';
        $activeStaffName = 'Semua Staf Kasir';

        if ($isStaffCashier && $user) {
            // Strict: Cashier staff can ONLY see their own sales
            $activeStaffId = (string) $user->id;
            $activeStaffName = $user->name;
            $periodTitle .= " (Shift: {$user->name})";
        } else {
            // Owner / Admin can filter by staff_id or view all
            $requestedStaffId = (string) $request->input('staff_id', 'all');
            if ($requestedStaffId !== 'all' && is_numeric($requestedStaffId)) {
                $targetUser = User::find($requestedStaffId);
                if ($targetUser) {
                    $activeStaffId = (string) $targetUser->id;
                    $activeStaffName = $targetUser->name;
                    $periodTitle .= " (Staf: {$targetUser->name})";
                }
            }
        }

        $ordersQuery = Order::where(function ($query) {
            $query->where('order_number', 'like', 'POS-%')
                ->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end]);

        $refundedQuery = Order::where(function ($query) {
            $query->where('order_number', 'like', 'POS-%')
                ->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_status', 'refunded')
            ->whereBetween('updated_at', [$start, $end]);

        $cashFlowInQuery = PosCashFlow::where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->whereBetween('recorded_at', [$start, $end]);
        $cashFlowOutQuery = PosCashFlow::where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->whereBetween('recorded_at', [$start, $end]);
        $cashTakenQuery = PosCashFlow::posOnly()->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->whereBetween('recorded_at', [$start, $end]);
        $allCashExpensesQuery = PosCashFlow::where('type', 'out')->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->whereBetween('recorded_at', [$start, $end]);
        $exchangeQuery = PosMoneyExchange::whereBetween('exchanged_at', [$start, $end]);

        if ($activeStaffId !== 'all') {
            $filterId = (int) $activeStaffId;
            $staffFilterFn = function ($q) use ($filterId) {
                $q->where('user_id', $filterId)
                    ->orWhere('payment_details->cashier_id', $filterId);
            };
            $ordersQuery->where($staffFilterFn);
            $refundedQuery->where($staffFilterFn);
            $cashFlowInQuery->where('user_id', $filterId);
            $cashFlowOutQuery->where('user_id', $filterId);
            $cashTakenQuery->where('user_id', $filterId);
            $allCashExpensesQuery->where('user_id', $filterId);
            $exchangeQuery->where('user_id', $filterId);
        } elseif ($user && ! $user->isOwner()) {
            $cashFlowInQuery->where('user_id', $user->id);
            $cashFlowOutQuery->where('user_id', $user->id);
            $cashTakenQuery->where('user_id', $user->id);
            $allCashExpensesQuery->where('user_id', $user->id);
            $exchangeQuery->where('user_id', $user->id);
        }

        $orders = (clone $ordersQuery)->with('items')->latest()->get();
        $periodExchanges = (clone $exchangeQuery)->with('user:id,name')->latest('exchanged_at')->get();
        $periodExpenses = (clone $allCashExpensesQuery)->with('user:id,name')->latest('recorded_at')->get();
        $periodCashTransfers = (clone $cashTakenQuery)->with('user:id,name')->latest('recorded_at')->get();

        $totalRefunds = (float) $refundedQuery->sum('total_amount');
        $refundTransactions = $refundedQuery->count();

        $totalRevenue = (float) $orders->sum('total_amount');
        $totalTransactions = $orders->count();
        $averageOrderValue = $totalTransactions > 0 ? (float) round($totalRevenue / $totalTransactions) : 0;

        // Money Exchanges impact on Cash vs QRIS
        $tunaiToQrisTotal = (float) $periodExchanges->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');
        $qrisToTunaiTotal = (float) $periodExchanges->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount');
        $cashExchangeNet = $qrisToTunaiTotal - $tunaiToQrisTotal;
        $qrisExchangeNet = $tunaiToQrisTotal - $qrisToTunaiTotal;

        // Cash Drawer Breakdown
        $cashSales = (float) $orders->sum(fn (Order $o) => $o->getCashAndNonCashAmounts()['cash']);
        $cashIn = (float) $cashFlowInQuery->sum('amount');
        $cashOut = (float) $cashFlowOutQuery->sum('amount');
        $cashTaken = (float) $cashTakenQuery->sum('amount');
        $netCash = $cashSales + $cashIn - $cashOut - $cashTaken + $cashExchangeNet;

        // Payment Breakdown
        $methods = [
            'cash' => 'Tunai (Cash)',
            'qris' => 'QRIS',
            'debit' => 'Kartu Debit / EDC',
            'bank_transfer' => 'Transfer Bank',
        ];

        $methodStats = [];
        foreach ($methods as $mKey => $mLabel) {
            $methodStats[$mKey] = ['count' => 0, 'sales_total' => 0.0];
        }

        foreach ($orders as $order) {
            $split = $order->getCashAndNonCashAmounts();
            if ($split['cash'] > 0) {
                $methodStats['cash']['count']++;
                $methodStats['cash']['sales_total'] += $split['cash'];
            }
            if ($split['non_cash'] > 0) {
                $ncKey = $split['non_cash_method'] ?? 'qris';
                if (! isset($methodStats[$ncKey])) {
                    $ncKey = 'qris';
                }
                $methodStats[$ncKey]['count']++;
                $methodStats[$ncKey]['sales_total'] += $split['non_cash'];
            }
        }

        $paymentBreakdown = [];
        foreach ($methods as $mKey => $mLabel) {
            $salesTotal = (float) ($methodStats[$mKey]['sales_total'] ?? 0.0);
            $count = (int) ($methodStats[$mKey]['count'] ?? 0);
            $exchangeNet = match ($mKey) {
                'cash' => $cashExchangeNet,
                'qris' => $qrisExchangeNet,
                default => 0.0,
            };
            $cashTransferIn = $mKey === 'bank_transfer' ? $cashTaken : 0.0;
            $paymentBreakdown[] = [
                'method' => $mKey,
                'label' => $mLabel,
                'count' => $count,
                'sales_total' => $salesTotal,
                'exchange_net' => $exchangeNet,
                'cash_transfer_in' => $cashTransferIn,
                'total' => $salesTotal + $exchangeNet + $cashTransferIn,
            ];
        }

        // Top Selling Products
        $orderIds = $orders->pluck('id')->toArray();
        $topProducts = [];

        if (! empty($orderIds)) {
            $topProducts = OrderItem::whereIn('order_id', $orderIds)
                ->select('product_name', 'variant_label', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_rev'))
                ->groupBy('product_name', 'variant_label')
                ->orderByDesc('total_qty')
                ->take(10)
                ->get()
                ->map(fn ($r) => [
                    'name' => $r->product_name,
                    'variant' => $r->variant_label,
                    'quantity' => (int) $r->total_qty,
                    'total' => (float) $r->total_rev,
                ])
                ->toArray();
        }

        // For Owner/Admin: calculate staffBreakdown and staffOptions
        if (! $isStaffCashier) {
            $allStaffUsers = User::whereIn('role', ['kasir', 'admin', 'owner'])
                ->orWhere('id', 1)
                ->orderBy('name')
                ->get(['id', 'name', 'role', 'email']);

            $staffOptions = $allStaffUsers->map(fn ($u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'role' => $u->role,
            ])->toArray();

            // All paid POS orders in that period to compute breakdown
            $allPeriodOrders = Order::where(function ($query) {
                $query->where('order_number', 'like', 'POS-%')
                    ->orWhere('payment_details->source', 'pos');
            })
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$start, $end])
                ->get();

            $totalAllRevenue = (float) $allPeriodOrders->sum('total_amount');
            $userMap = $allStaffUsers->keyBy('id');

            $grouped = $allPeriodOrders->groupBy(function ($o) {
                return (string) ($o->payment_details['cashier_id'] ?? $o->user_id ?? 0);
            });

            $allPeriodExchanges = PosMoneyExchange::whereBetween('exchanged_at', [$start, $end])->get()->groupBy('user_id');

            foreach ($grouped as $staffIdKey => $staffOrders) {
                $numericStaffId = (int) $staffIdKey;
                $stafObj = $userMap->get($numericStaffId);
                $stafName = $stafObj?->name ?? ($staffOrders->first()->payment_details['cashier_name'] ?? 'Kasir #'.$staffIdKey);
                $stafRole = $stafObj?->role ?? 'kasir';
                $stafRev = (float) $staffOrders->sum('total_amount');
                $stafExchanges = $allPeriodExchanges->get($numericStaffId, collect());
                $stafCashExchangeNet = (float) $stafExchanges->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
                    - (float) $stafExchanges->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');
                $stafCash = (float) $staffOrders->sum(fn (Order $o) => $o->getCashAndNonCashAmounts()['cash']) + $stafCashExchangeNet;
                $stafNonCash = $stafRev - $stafCash;
                $stafTrx = $staffOrders->count();

                $staffBreakdown[] = [
                    'staff_id' => (string) $staffIdKey,
                    'name' => $stafName,
                    'role' => $stafRole,
                    'total_revenue' => $stafRev,
                    'total_transactions' => $stafTrx,
                    'cash_sales' => $stafCash,
                    'non_cash_sales' => $stafNonCash,
                    'average_order_value' => $stafTrx > 0 ? round($stafRev / $stafTrx) : 0,
                    'percentage' => $totalAllRevenue > 0 ? round(($stafRev / $totalAllRevenue) * 100, 1) : 0,
                ];
            }

            usort($staffBreakdown, fn ($a, $b) => $b['total_revenue'] <=> $a['total_revenue']);
        }

        $reportPayload = [
            'period' => $period,
            'period_title' => $periodTitle,
            'start_date' => $start->format('Y-m-d H:i:s'),
            'end_date' => $end->format('Y-m-d H:i:s'),
            'is_staff_restricted' => $isStaffCashier,
            'active_staff_id' => $activeStaffId,
            'active_staff_name' => $activeStaffName,
            'staff_options' => $staffOptions,
            'staff_breakdown' => $staffBreakdown,
            'total_revenue' => $totalRevenue,
            'total_transactions' => $totalTransactions,
            'total_refunds' => $totalRefunds,
            'refund_transactions' => $refundTransactions,
            'average_order_value' => $averageOrderValue,
            'payment_breakdown' => $paymentBreakdown,
            'cash_drawer' => [
                'cash_sales' => $cashSales,
                'cash_in' => $cashIn,
                'cash_out' => $cashOut,
                'cash_taken' => $cashTaken,
                'exchange_net' => $cashExchangeNet,
                'net_cash' => $netCash,
            ],
            'money_exchanges' => $periodExchanges->map(fn (PosMoneyExchange $ex) => [
                'id' => $ex->id,
                'direction' => $ex->direction,
                'direction_label' => $ex->direction_label,
                'amount' => (float) $ex->amount,
                'notes' => $ex->notes,
                'user_name' => $ex->user?->name ?? 'Kasir',
                'exchanged_at' => $ex->exchanged_at?->format('d/m H:i') ?? '-',
            ])->values(),
            'cash_transfers' => $periodCashTransfers->map(fn (PosCashFlow $cf) => [
                'id' => $cf->id,
                'description' => $cf->description ?: 'Setor tunai sebagian dari laci ke rekening',
                'amount' => (float) $cf->amount,
                'user_name' => $cf->user?->name ?? 'Kasir',
                'recorded_at' => $cf->recorded_at?->format('d/m H:i') ?? '-',
            ])->values(),
            'cash_expenses' => $periodExpenses->map(fn (PosCashFlow $cf) => [
                'id' => $cf->id,
                'category' => $cf->category,
                'category_label' => $cf->category_label,
                'description' => $cf->description,
                'amount' => (float) $cf->amount,
                'payment_method' => $cf->payment_method ?? PosCashFlow::PAYMENT_TUNAI,
                'payment_method_label' => $cf->payment_method_label,
                'user_name' => $cf->user?->name ?? 'Kasir',
                'recorded_at' => $cf->recorded_at?->format('d/m H:i') ?? '-',
            ])->values(),
            'top_products' => $topProducts,
            'orders' => $orders->take(50)->map(fn (Order $o) => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => $o->customer_name,
                'total_amount' => (float) $o->total_amount,
                'payment_method_label' => $o->payment_method_label,
                'items_count' => $o->items->sum('quantity'),
                'created_at' => $o->created_at->format('d/m/Y H:i'),
            ]),
        ];

        return response()->json(array_merge([
            'success' => true,
            'report' => $reportPayload,
        ], $reportPayload));
    }

    /**
     * Get Profit & Loss Report (Laporan Laba Rugi POS).
     * Filterable by: today, yesterday, this_month, last_month, custom_month.
     */
    public function profitLossReport(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan laba rugi hanya dapat diakses oleh akun Owner.',
            ], 403);
        }

        $payload = $this->calculateProfitLossData($request);

        return response()->json(array_merge([
            'success' => true,
            'profit_loss' => $payload,
        ], $payload));
    }

    /**
     * Export Profit & Loss Report as multi-sheet Excel (.xlsx).
     */
    public function exportProfitLossExcel(Request $request, PosProfitLossExcelService $excelService): \Illuminate\Http\Response
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            abort(403, 'Laporan laba rugi hanya dapat diakses oleh akun Owner.');
        }

        $data = $this->calculateProfitLossData($request);
        $xlsx = $excelService->generate($data);

        $periodSlug = Str::slug($data['period_title'] ?? 'laporan-laba-rugi');
        $filename = "Laporan_Laba_Rugi_Sanubari_POS_{$periodSlug}_".now()->format('Ymd_His').'.xlsx';

        return response((string) $xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Core calculation logic for Profit & Loss Report.
     */
    protected function calculateProfitLossData(Request $request): array
    {
        $period = $request->input('period', 'today');

        if ($period === 'yesterday') {
            $start = Carbon::yesterday()->startOfDay();
            $end = Carbon::yesterday()->endOfDay();
            $periodTitle = 'Kemarin ('.$start->format('d/m/Y').')';
        } elseif ($period === 'this_month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
            $periodTitle = 'Bulan Ini ('.$start->translatedFormat('F Y').')';
        } elseif ($period === 'last_month') {
            $start = Carbon::now()->subMonth()->startOfMonth();
            $end = Carbon::now()->subMonth()->endOfMonth();
            $periodTitle = 'Bulan Lalu ('.$start->translatedFormat('F Y').')';
        } elseif ($period === 'custom_month') {
            $monthStr = $request->input('month', Carbon::now()->format('Y-m'));
            $start = Carbon::parse($monthStr.'-01')->startOfMonth();
            $end = Carbon::parse($monthStr.'-01')->endOfMonth();
            $periodTitle = 'Bulan '.$start->translatedFormat('F Y');
        } else {
            // today or specific date
            $dateStr = $request->input('date', Carbon::today()->format('Y-m-d'));
            $start = Carbon::parse($dateStr)->startOfDay();
            $end = Carbon::parse($dateStr)->endOfDay();
            $periodTitle = ($dateStr === Carbon::today()->format('Y-m-d'))
                ? 'Hari Ini ('.$start->format('d/m/Y').')'
                : 'Tanggal '.$start->format('d/m/Y');
        }

        // Paid POS Orders
        $ordersQuery = Order::where(function ($query) {
            $query->where('order_number', 'like', 'POS-%')
                ->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end]);

        $orders = (clone $ordersQuery)->with(['items.variant'])->latest()->get();

        $totalTransactions = $orders->count();
        $netSales = (float) $orders->sum('total_amount');
        $grossSales = 0.0;
        $totalCogs = 0.0;
        $itemsSold = 0;
        $itemsWithHppCount = 0;
        $itemsWithoutHppCount = 0;
        $itemBreakdowns = [];
        $dailyTransactions = [];
        $dailyBreakdown = [];

        foreach ($orders as $order) {
            $orderCogs = 0.0;
            $orderGrossSales = 0.0;
            $orderItems = [];

            foreach ($order->items as $item) {
                $qty = (int) $item->quantity;
                $itemsSold += $qty;
                $itemSubtotal = (float) $item->subtotal;
                $grossSales += $itemSubtotal;
                $orderGrossSales += $itemSubtotal;

                $unitCost = ($item->cost_price !== null && $item->cost_price !== '')
                    ? (float) $item->cost_price
                    : (float) ($item->variant?->cost_price ?? 0);
                $itemCost = $qty * $unitCost;
                $totalCogs += $itemCost;
                $orderCogs += $itemCost;

                if ($unitCost > 0) {
                    $itemsWithHppCount += $qty;
                } else {
                    $itemsWithoutHppCount += $qty;
                }

                $key = $item->product_name.' ('.($item->variant_label ?: 'Standar').')';
                if (! isset($itemBreakdowns[$key])) {
                    $itemBreakdowns[$key] = [
                        'product_name' => $item->product_name,
                        'variant_label' => $item->variant_label ?: 'Standar',
                        'quantity' => 0,
                        'unit_price' => (float) $item->price,
                        'unit_cost' => $unitCost,
                        'total_revenue' => 0.0,
                        'total_cost' => 0.0,
                        'gross_profit' => 0.0,
                        'has_hpp' => $unitCost > 0,
                    ];
                }

                $itemBreakdowns[$key]['quantity'] += $qty;
                $itemBreakdowns[$key]['total_revenue'] += $itemSubtotal;
                $itemBreakdowns[$key]['total_cost'] += $itemCost;
                $itemBreakdowns[$key]['gross_profit'] += ($itemSubtotal - $itemCost);

                $orderItems[] = [
                    'product_name' => $item->product_name,
                    'variant_label' => $item->variant_label ?: 'Standar',
                    'quantity' => $qty,
                    'price' => (float) $item->price,
                    'unit_cost' => $unitCost,
                    'subtotal' => $itemSubtotal,
                    'total_cost' => $itemCost,
                    'gross_profit' => ($itemSubtotal - $itemCost),
                    'has_hpp' => $unitCost > 0,
                ];
            }

            $orderNetSales = (float) $order->total_amount;
            $orderGrossProfit = $orderNetSales - $orderCogs;
            $orderMarginPct = $orderNetSales > 0 ? round(($orderGrossProfit / $orderNetSales) * 100, 1) : 0.0;

            $dailyTransactions[] = [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name ?: 'Pelanggan Kasir',
                'customer_phone' => $order->customer_phone,
                'payment_method' => $order->payment_method,
                'payment_method_label' => $order->payment_method_label,
                'created_at_formatted' => $order->created_at->format('d/m/Y H:i'),
                'created_time' => $order->created_at->format('H:i'),
                'created_date' => $order->created_at->format('Y-m-d'),
                'items_count' => $order->items->sum('quantity'),
                'gross_sales' => $orderGrossSales,
                'discount_amount' => (float) $order->discount_amount,
                'net_sales' => $orderNetSales,
                'total_cogs' => $orderCogs,
                'gross_profit' => $orderGrossProfit,
                'margin_pct' => $orderMarginPct,
                'items' => $orderItems,
            ];

            // For monthly: aggregate by day
            $dateKey = $order->created_at->format('Y-m-d');
            if (! isset($dailyBreakdown[$dateKey])) {
                $carbonDate = Carbon::parse($dateKey);
                $dailyBreakdown[$dateKey] = [
                    'date' => $dateKey,
                    'date_label' => $carbonDate->translatedFormat('d F Y'),
                    'short_date' => $carbonDate->format('d/m'),
                    'day_name' => $carbonDate->translatedFormat('l'),
                    'total_transactions' => 0,
                    'items_sold' => 0,
                    'net_sales' => 0.0,
                    'total_cogs' => 0.0,
                    'gross_profit' => 0.0,
                    'total_expenses' => 0.0,
                    'net_profit' => 0.0,
                ];
            }

            $dailyBreakdown[$dateKey]['total_transactions'] += 1;
            $dailyBreakdown[$dateKey]['items_sold'] += $order->items->sum('quantity');
            $dailyBreakdown[$dateKey]['net_sales'] += $orderNetSales;
            $dailyBreakdown[$dateKey]['total_cogs'] += $orderCogs;
            $dailyBreakdown[$dateKey]['gross_profit'] += $orderGrossProfit;
        }

        $totalDiscounts = max(0.0, round($grossSales - $netSales, 2));
        $grossProfit = $netSales - $totalCogs;
        $grossMarginPct = $netSales > 0 ? round(($grossProfit / $netSales) * 100, 2) : 0.0;

        // Cash Flow Expenses (Beban Kas Keluar - kecualikan pengambilan tunai laci)
        $expenseQuery = PosCashFlow::where('type', 'out')
            ->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)
            ->whereBetween('recorded_at', [$start, $end]);
        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');

        $expenseCategories = [
            'operasional' => 'Operasional Toko',
            'bahan_baku' => 'Bahan Baku & Tambahan',
            'kebersihan' => 'Kebersihan & Perlengkapan',
            'transport' => 'Transport & Logistik',
            'gaji' => 'Upah & Gaji Kasir/Barista',
            'lainnya' => 'Pengeluaran Lainnya',
        ];

        $expenseList = (clone $expenseQuery)->with('user')->latest('recorded_at')->get();
        $expenseBreakdown = [];
        foreach ($expenseList->groupBy('category') as $cat => $records) {
            $catLabel = $expenseCategories[$cat] ?? ucfirst(str_replace('_', ' ', $cat));
            $expenseBreakdown[] = [
                'category' => $cat,
                'label' => $catLabel,
                'count' => $records->count(),
                'total' => (float) $records->sum('amount'),
                'records' => $records->map(fn ($r) => [
                    'id' => $r->id,
                    'category' => $r->category,
                    'category_label' => $catLabel,
                    'description' => $r->description ?: 'Pengeluaran Kas',
                    'amount' => (float) $r->amount,
                    'date' => $r->recorded_at->format('d/m/Y'),
                    'time' => $r->recorded_at->format('H:i'),
                    'date_time' => $r->recorded_at->format('d/m/Y H:i'),
                    'short_date_time' => $r->recorded_at->format('d/m H:i'),
                    'user_name' => $r->user?->name ?? 'Kasir',
                ])->values(),
            ];
        }

        $allExpenses = $expenseList->map(fn ($r) => [
            'id' => $r->id,
            'category' => $r->category,
            'category_label' => $expenseCategories[$r->category] ?? ucfirst(str_replace('_', ' ', $r->category)),
            'description' => $r->description ?: 'Pengeluaran Kas',
            'amount' => (float) $r->amount,
            'date' => $r->recorded_at->format('d/m/Y'),
            'time' => $r->recorded_at->format('H:i'),
            'date_time' => $r->recorded_at->format('d/m/Y H:i'),
            'short_date_time' => $r->recorded_at->format('d/m H:i'),
            'user_name' => $r->user?->name ?? 'Kasir',
        ])->values();

        // Calculate daily expenses and daily net profit for each day in dailyBreakdown
        $dailyExpensesMap = [];
        foreach ($expenseList as $exp) {
            $expDate = $exp->recorded_at->format('Y-m-d');
            $dailyExpensesMap[$expDate] = ($dailyExpensesMap[$expDate] ?? 0.0) + (float) $exp->amount;
        }

        // Also include days that had expenses even without order transactions
        foreach ($dailyExpensesMap as $dateKey => $expAmount) {
            if (! isset($dailyBreakdown[$dateKey])) {
                $carbonDate = Carbon::parse($dateKey);
                $dailyBreakdown[$dateKey] = [
                    'date' => $dateKey,
                    'date_label' => $carbonDate->translatedFormat('d F Y'),
                    'short_date' => $carbonDate->format('d/m'),
                    'day_name' => $carbonDate->translatedFormat('l'),
                    'total_transactions' => 0,
                    'items_sold' => 0,
                    'net_sales' => 0.0,
                    'total_cogs' => 0.0,
                    'gross_profit' => 0.0,
                    'total_expenses' => 0.0,
                    'net_profit' => 0.0,
                ];
            }
        }

        foreach ($dailyBreakdown as $dateKey => &$day) {
            $dayExp = $dailyExpensesMap[$dateKey] ?? 0.0;
            $day['total_expenses'] = $dayExp;
            $day['net_profit'] = $day['gross_profit'] - $dayExp;
            $day['margin_pct'] = $day['net_sales'] > 0
                ? round(($day['gross_profit'] / $day['net_sales']) * 100, 1)
                : 0.0;
            $day['net_margin_pct'] = $day['net_sales'] > 0
                ? round(($day['net_profit'] / $day['net_sales']) * 100, 1)
                : 0.0;
        }
        unset($day);

        // Sort dailyBreakdown by date descending
        krsort($dailyBreakdown);
        $dailySummaryList = array_values($dailyBreakdown);

        // Pendapatan Lain-lain (di luar modal awal kasir)
        $otherIncome = (float) PosCashFlow::where('type', 'in')
            ->where('category', '!=', 'modal_awal')
            ->whereBetween('recorded_at', [$start, $end])
            ->sum('amount');

        // Laba Bersih (Net Profit)
        $netProfit = $grossProfit - $totalExpenses + $otherIncome;
        $netMarginPct = $netSales > 0 ? round(($netProfit / $netSales) * 100, 2) : 0.0;

        // Sort items by highest gross profit
        uasort($itemBreakdowns, fn ($a, $b) => $b['gross_profit'] <=> $a['gross_profit']);
        $topMarginProducts = array_values(array_slice($itemBreakdowns, 0, 50));

        $isMonthly = in_array($period, ['this_month', 'last_month', 'custom_month']);

        return [
            'period' => $period,
            'period_title' => $periodTitle,
            'is_monthly' => $isMonthly,
            'start_date' => $start->format('Y-m-d H:i:s'),
            'end_date' => $end->format('Y-m-d H:i:s'),
            'summary' => [
                'total_transactions' => $totalTransactions,
                'items_sold' => $itemsSold,
                'gross_sales' => $grossSales,
                'total_discounts' => $totalDiscounts,
                'net_sales' => $netSales,
                'total_cogs' => $totalCogs,
                'gross_profit' => $grossProfit,
                'gross_margin_pct' => $grossMarginPct,
                'total_expenses' => $totalExpenses,
                'other_income' => $otherIncome,
                'net_profit' => $netProfit,
                'net_margin_pct' => $netMarginPct,
                'items_with_hpp_count' => $itemsWithHppCount,
                'items_without_hpp_count' => $itemsWithoutHppCount,
            ],
            'expense_breakdown' => $expenseBreakdown,
            'expenses' => $allExpenses,
            'top_margin_products' => $topMarginProducts,
            'transactions' => $dailyTransactions,
            'daily_summary' => $dailySummaryList,
        ];
    }

    /**
     * Get Cash Flows (Pemasukan & Pengeluaran Kas Toko).
     * Filterable by: daily, this_month, custom_month.
     */
    public function getCashFlows(Request $request): JsonResponse
    {
        $period = $request->input('period', 'daily');

        if ($period === 'this_month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
            $periodTitle = 'Bulan Ini ('.$start->translatedFormat('F Y').')';
            $isMonthly = true;
        } elseif ($period === 'custom_month') {
            $monthStr = $request->input('month', Carbon::now()->format('Y-m'));
            $start = Carbon::parse($monthStr.'-01')->startOfMonth();
            $end = Carbon::parse($monthStr.'-01')->endOfMonth();
            $periodTitle = 'Bulan '.$start->translatedFormat('F Y');
            $isMonthly = true;
        } else {
            // daily
            $date = $request->input('date', now()->format('Y-m-d'));
            $start = Carbon::parse($date)->startOfDay();
            $end = Carbon::parse($date)->endOfDay();
            $periodTitle = ($date === now()->format('Y-m-d'))
                ? 'Hari Ini ('.$start->format('d/m/Y').')'
                : 'Tanggal '.$start->format('d/m/Y');
            $isMonthly = false;
        }

        $user = auth()->user();
        $isStaffCashier = (bool) ($user && ! $user->isOwner());

        $flowsQuery = PosCashFlow::posOnly()->whereBetween('recorded_at', [$start, $end]);
        $cashInQuery = PosCashFlow::posOnly()->whereBetween('recorded_at', [$start, $end])->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI);
        $cashOutQuery = PosCashFlow::posOnly()->whereBetween('recorded_at', [$start, $end])->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $cashTakenQuery = PosCashFlow::posOnly()->whereBetween('recorded_at', [$start, $end])->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $cashSalesQuery = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_method', 'cash')
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end]);
        $exchangeQuery = PosMoneyExchange::whereBetween('exchanged_at', [$start, $end]);

        if ($isStaffCashier && $user) {
            $cashSalesQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        }

        // Pengeluaran & pemasukan POS hanya tampil untuk akun pembuatnya, kecuali Owner
        if ($user && ! $user->isOwner()) {
            $flowsQuery->where('user_id', $user->id);
            $cashInQuery->where('user_id', $user->id);
            $cashOutQuery->where('user_id', $user->id);
            $cashTakenQuery->where('user_id', $user->id);
            $exchangeQuery->where('user_id', $user->id);
        }

        $mapFlow = fn (PosCashFlow $f) => [
            'id' => $f->id,
            'type' => $f->type,
            'type_label' => $f->type_label,
            'payment_method' => $f->payment_method ?? PosCashFlow::PAYMENT_TUNAI,
            'payment_method_label' => $f->payment_method_label,
            'category' => $f->category,
            'category_label' => $f->category_label,
            'amount' => (float) $f->amount,
            'description' => $f->description,
            'recorded_date' => $f->recorded_at->format('Y-m-d'),
            'recorded_time' => $f->recorded_at->format('H:i'),
            'recorded_at' => $isMonthly ? $f->recorded_at->format('d/m H:i') : $f->recorded_at->format('H:i'),
            'user_name' => $f->user?->name ?? 'Kasir',
        ];

        $flows = (clone $flowsQuery)
            ->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)
            ->latest('recorded_at')
            ->with('user')
            ->get()
            ->map($mapFlow);

        $withdrawals = (clone $flowsQuery)
            ->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)
            ->latest('recorded_at')
            ->with('user')
            ->get()
            ->map($mapFlow);

        $totalIn = (float) $cashInQuery->sum('amount');
        $totalOut = (float) $cashOutQuery->sum('amount');
        $cashTaken = (float) $cashTakenQuery->sum('amount');
        $todayCashSales = (float) $cashSalesQuery->get(['id', 'payment_method', 'total_amount', 'payment_details'])
            ->sum(fn (Order $o) => $o->getCashAndNonCashAmounts()['cash']);
        $exchangeNet = (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
            - (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

        $summary = [
            'cash_sales' => $todayCashSales,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'cash_taken' => $cashTaken,
            'exchange_net' => $exchangeNet,
            'net_cash' => $todayCashSales + $totalIn - $totalOut - $cashTaken + $exchangeNet,
            'cash_in' => $totalIn,
            'cash_out' => $totalOut,
            'period' => $period,
            'period_title' => $periodTitle,
            'is_monthly' => $isMonthly,
        ];

        return response()->json([
            'success' => true,
            'period' => $period,
            'period_title' => $periodTitle,
            'flows' => $flows,
            'cash_flows' => $flows,
            'withdrawals' => $withdrawals,
            'summary' => $summary,
            'cash_drawer' => $summary,
        ]);
    }

    /**
     * Store new Cash Flow (Pemasukan / Pengeluaran Kas).
     */
    public function storeCashFlow(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:in,out',
            'payment_method' => 'nullable|in:tunai,rekening',
            'category' => 'required|string|max:50',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'date' => 'nullable|date',
        ]);

        $recordedAt = now();
        if (! empty($validated['date'])) {
            try {
                $targetDate = Carbon::parse($validated['date']);
                if ($targetDate->isToday()) {
                    $recordedAt = now();
                } else {
                    $recordedAt = $targetDate->setTime(now()->hour, now()->minute, now()->second);
                }
            } catch (\Exception $e) {
                $recordedAt = now();
            }
        }

        $flow = PosCashFlow::create([
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'source' => PosCashFlow::SOURCE_POS,
            'payment_method' => $validated['payment_method'] ?? PosCashFlow::PAYMENT_TUNAI,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'recorded_at' => $recordedAt,
        ]);

        $user = auth()->user();
        $targetDateStr = $recordedAt->format('Y-m-d');
        $inQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI);
        $outQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $takenQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $cashSalesQuery = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_method', 'cash')
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $targetDateStr);
        $exchangeQuery = PosMoneyExchange::whereDate('exchanged_at', $targetDateStr);

        if ($user && ! $user->isOwner()) {
            $inQuery->where('user_id', $user->id);
            $outQuery->where('user_id', $user->id);
            $takenQuery->where('user_id', $user->id);
            $exchangeQuery->where('user_id', $user->id);
            $cashSalesQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        }

        $totalIn = (float) $inQuery->sum('amount');
        $totalOut = (float) $outQuery->sum('amount');
        $cashTaken = (float) $takenQuery->sum('amount');
        $cashSales = (float) $cashSalesQuery->sum('total_amount');
        $exchangeNet = (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
            - (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

        $summary = [
            'cash_sales' => $cashSales,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'cash_taken' => $cashTaken,
            'exchange_net' => $exchangeNet,
            'net_cash' => $cashSales + $totalIn - $totalOut - $cashTaken + $exchangeNet,
            'cash_in' => $totalIn,
            'cash_out' => $totalOut,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Catatan kas berhasil dicatat.',
            'flow' => [
                'id' => $flow->id,
                'type' => $flow->type,
                'type_label' => $flow->type_label,
                'payment_method' => $flow->payment_method ?? PosCashFlow::PAYMENT_TUNAI,
                'payment_method_label' => $flow->payment_method_label,
                'category' => $flow->category,
                'category_label' => $flow->category_label,
                'amount' => (float) $flow->amount,
                'description' => $flow->description,
                'recorded_date' => $targetDateStr,
                'recorded_at' => $flow->recorded_at->format('H:i'),
                'user_name' => auth()->user()?->name ?? 'Kasir',
            ],
            'summary' => $summary,
            'cash_drawer' => $summary,
        ]);
    }

    /**
     * Delete a Cash Flow entry (Khusus Owner).
     */
    public function destroyCashFlow(int $id, Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang memiliki wewenang untuk menghapus data pengeluaran / arus kas.',
            ], 403);
        }

        $flow = PosCashFlow::findOrFail($id);
        $dateStr = $flow->recorded_at->format('Y-m-d');
        $flow->delete();

        $totalIn = (float) PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->sum('amount');
        $totalOut = (float) PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->sum('amount');
        $cashTaken = (float) PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->sum('amount');
        $cashSales = (float) Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_method', 'cash')
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $dateStr)
            ->sum('total_amount');
        $exchangeNet = (float) PosMoneyExchange::whereDate('exchanged_at', $dateStr)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
            - (float) PosMoneyExchange::whereDate('exchanged_at', $dateStr)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

        $summary = [
            'cash_sales' => $cashSales,
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'cash_taken' => $cashTaken,
            'exchange_net' => $exchangeNet,
            'net_cash' => $cashSales + $totalIn - $totalOut - $cashTaken + $exchangeNet,
            'cash_in' => $totalIn,
            'cash_out' => $totalOut,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Catatan kas berhasil dihapus.',
            'summary' => $summary,
            'cash_drawer' => $summary,
        ]);
    }

    /**
     * Get Money Exchanges (Tukar Uang Tunai <-> QRIS).
     */
    public function getMoneyExchanges(Request $request): JsonResponse
    {
        $period = $request->input('period', 'daily');

        if ($period === 'this_month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        } elseif ($period === 'custom_month') {
            $monthStr = $request->input('month', Carbon::now()->format('Y-m'));
            $start = Carbon::parse($monthStr.'-01')->startOfMonth();
            $end = Carbon::parse($monthStr.'-01')->endOfMonth();
        } else {
            $date = $request->input('date', now()->format('Y-m-d'));
            $start = Carbon::parse($date)->startOfDay();
            $end = Carbon::parse($date)->endOfDay();
        }

        $user = auth()->user();
        $query = PosMoneyExchange::whereBetween('exchanged_at', [$start, $end]);

        if ($user && ! $user->isOwner()) {
            $query->where('user_id', $user->id);
        }

        $exchanges = $query
            ->with('user:id,name')
            ->latest('exchanged_at')
            ->get()
            ->map(fn (PosMoneyExchange $ex) => [
                'id' => $ex->id,
                'direction' => $ex->direction,
                'direction_label' => $ex->direction_label,
                'amount' => (float) $ex->amount,
                'notes' => $ex->notes,
                'user_name' => $ex->user?->name ?? 'Kasir',
                'exchanged_at' => $ex->exchanged_at?->format('d/m H:i') ?? '-',
            ]);

        return response()->json([
            'success' => true,
            'exchanges' => $exchanges,
        ]);
    }

    /**
     * Store new Money Exchange (Tukar Uang Tunai <-> QRIS).
     */
    public function storeMoneyExchange(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'direction' => 'required|in:tunai_to_qris,qris_to_tunai',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
            'date' => 'nullable|date',
        ]);

        $exchangedAt = now();
        if (! empty($validated['date'])) {
            try {
                $targetDate = Carbon::parse($validated['date']);
                $exchangedAt = $targetDate->isToday()
                    ? now()
                    : $targetDate->setTime(now()->hour, now()->minute, now()->second);
            } catch (\Exception $e) {
                $exchangedAt = now();
            }
        }

        if ($validated['direction'] === PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS) {
            $user = auth()->user();
            $targetDateStr = $exchangedAt->format('Y-m-d');

            $cashSalesQuery = Order::where(function ($q) {
                $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
            })
                ->where('payment_method', 'cash')
                ->where('payment_status', 'paid')
                ->whereDate('created_at', $targetDateStr);

            $cashInQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)
                ->where('type', 'in')
                ->where('payment_method', PosCashFlow::PAYMENT_TUNAI);

            $cashOutQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)
                ->where('type', 'out')
                ->where('payment_method', PosCashFlow::PAYMENT_TUNAI)
                ->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);

            $cashTakenQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $targetDateStr)
                ->where('type', 'out')
                ->where('payment_method', PosCashFlow::PAYMENT_TUNAI)
                ->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);

            $exQuery = PosMoneyExchange::whereDate('exchanged_at', $targetDateStr);

            if ($user && ! $user->isOwner()) {
                $cashSalesQuery->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                        ->orWhere('payment_details->cashier_id', $user->id);
                });
                $cashInQuery->where('user_id', $user->id);
                $cashOutQuery->where('user_id', $user->id);
                $cashTakenQuery->where('user_id', $user->id);
                $exQuery->where('user_id', $user->id);
            }

            $cashSales = (float) $cashSalesQuery->sum('total_amount');
            $cashIn = (float) $cashInQuery->sum('amount');
            $cashOut = (float) $cashOutQuery->sum('amount');
            $cashTaken = (float) $cashTakenQuery->sum('amount');
            $exNet = (float) (clone $exQuery)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
                - (float) (clone $exQuery)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

            $estimatedDrawerCash = $cashSales + $cashIn - $cashOut - $cashTaken + $exNet;

            if ((float) $validated['amount'] > $estimatedDrawerCash) {
                Cache::forget('pos_products_catalog_v1');

            return response()->json([
                    'success' => false,
                    'message' => 'Estimasi Kas di Laci (Rp ' . number_format(max(0, $estimatedDrawerCash), 0, ',', '.') . ') kurang dari nominal yang ditukar (Rp ' . number_format((float) $validated['amount'], 0, ',', '.') . ').',
                ], 422);
            }
        }

        $exchange = PosMoneyExchange::create([
            'user_id' => auth()->id(),
            'direction' => $validated['direction'],
            'amount' => $validated['amount'],
            'notes' => $validated['notes'] ?? null,
            'exchanged_at' => $exchangedAt,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tukar uang berhasil dicatat.',
            'exchange' => [
                'id' => $exchange->id,
                'direction' => $exchange->direction,
                'direction_label' => $exchange->direction_label,
                'amount' => (float) $exchange->amount,
                'notes' => $exchange->notes,
                'user_name' => auth()->user()?->name ?? 'Kasir',
                'exchanged_at' => $exchange->exchanged_at->format('d/m H:i'),
            ],
        ]);
    }

    /**
     * Delete a Money Exchange entry (Khusus Owner).
     */
    public function destroyMoneyExchange(int $id, Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang memiliki wewenang untuk menghapus data tukar uang.',
            ], 403);
        }

        $exchange = PosMoneyExchange::findOrFail($id);
        $exchange->delete();

        return response()->json([
            'success' => true,
            'message' => 'Catatan tukar uang berhasil dihapus.',
        ]);
    }

    /**
     * Save Printer or Payment Settings.
     */
    public function saveSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:printer,payment,payments,appearance,layout',
            'settings' => 'required|array',
        ]);

        $type = $validated['type'];
        if ($type === 'printer') {
            Setting::set('pos_printer_settings', $validated['settings']);
        } elseif ($type === 'payment' || $type === 'payments') {
            $paymentSettings = $validated['settings'];
            if (! ($request->user()?->isOwner() ?? false)) {
                $existing = Setting::get('pos_payment_settings', []);
                $resolved = $this->resolveOwnerPaymentSettings();
                $paymentSettings['qris_instructions'] = $existing['qris_instructions'] ?? $resolved['qris_instructions'];
                $paymentSettings['bank_info'] = $existing['bank_info'] ?? $resolved['bank_info'];
            }
            Setting::set('pos_payment_settings', $paymentSettings);
        } elseif ($type === 'appearance' || $type === 'layout') {
            Setting::set('pos_layout_settings', $validated['settings']);
        }

        $message = match ($type) {
            'printer' => 'Pengaturan printer & struk berhasil disimpan.',
            'appearance', 'layout' => 'Pengaturan layout & density tampilan berhasil disimpan.',
            default => 'Pengaturan pembayaran berhasil disimpan.',
        };

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Get recent POS orders with date filter (Hari Ini, Kemarin, Custom Tanggal).
     */
    public function orders(Request $request): JsonResponse
    {
        $user = auth()->user();
        $isStaffCashier = (bool) ($user && ! $user->isOwner());

        $filter = $request->input('filter', 'today');
        $search = trim((string) $request->input('search', ''));

        $query = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')
                ->orWhere('payment_details->source', 'pos');
        });

        if ($isStaffCashier && $user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        } elseif ($request->filled('staff_id') && $request->input('staff_id') !== 'all') {
            $staffId = (int) $request->input('staff_id');
            $query->where(function ($q) use ($staffId) {
                $q->where('user_id', $staffId)
                    ->orWhere('payment_details->cashier_id', $staffId);
            });
        }

        if ($filter === 'today') {
            $query->whereDate('created_at', now()->format('Y-m-d'));
        } elseif ($filter === 'yesterday') {
            $query->whereDate('created_at', now()->subDay()->format('Y-m-d'));
        } elseif ($filter === 'custom') {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            if ($startDate && $endDate) {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($startDate) {
                $query->whereDate('created_at', $startDate);
            } elseif ($endDate) {
                $query->whereDate('created_at', $endDate);
            }
        }

        $statusFilter = $request->input('status', 'all');
        if ($statusFilter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($statusFilter === 'refunded') {
            $query->where('payment_status', 'refunded');
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query
            ->latest('created_at')
            ->take(150)
            ->with('items.serials')
            ->get()
            ->map(fn (Order $o) => [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'customer_name' => $o->customer_name,
                'customer_phone' => $o->customer_phone,
                'customer_address' => $o->customer_address,
                'shipping_cost' => (float) $o->shipping_cost,
                'shipping_courier' => $o->shipping_courier,
                'shipping_service' => $o->shipping_service,
                'total_amount' => (float) $o->total_amount,
                'subtotal' => (float) $o->subtotal,
                'payment_method' => $o->payment_method,
                'payment_method_label' => $o->payment_method_label,
                'payment_status' => $o->payment_status,
                'payment_status_label' => $o->payment_status_label,
                'status' => $o->status,
                'status_label' => $o->status_label,
                'refunded_at' => $o->payment_details['refunded_at'] ?? null,
                'refund_reason' => $o->payment_details['refund_reason'] ?? null,
                'refunded_by_name' => $o->payment_details['refunded_by_name'] ?? null,
                'refund_amount' => isset($o->payment_details['refund_amount']) ? (float) $o->payment_details['refund_amount'] : null,
                'created_at' => $o->created_at->format('d/m/Y H:i'),
                'items_count' => $o->items->sum('quantity'),
                'items' => $o->items->map(fn (OrderItem $i) => [
                    'product_name' => $i->product_name,
                    'variant_label' => $i->variant_label,
                    'image' => $i->product?->primaryImage?->url ?? null,
                    'price' => (float) $i->price,
                    'quantity' => $i->quantity,
                    'subtotal' => (float) $i->subtotal,
                    'custom_notes' => $i->custom_notes,
                    'serial_numbers' => $i->serials->pluck('serial_number')->values()->all(),
                ]),
                'payment_details' => $o->payment_details,
            ]);

        $summary = [
            'total_count' => $orders->count(),
            'total_amount' => (float) $orders->where('payment_status', '!=', 'refunded')->sum('total_amount'),
            'refund_count' => $orders->where('payment_status', 'refunded')->count(),
            'refund_amount' => (float) $orders->where('payment_status', 'refunded')->sum('total_amount'),
        ];

        return response()->json([
            'success' => true,
            'orders' => $orders,
            'summary' => $summary,
            'filter' => $filter,
            'status' => $statusFilter,
            'is_staff_restricted' => $isStaffCashier,
        ]);
    }

    /**
     * Process Refund for a POS transaction.
     */
    public function refundOrder(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);

        $order = Order::with('items')->findOrFail($id);

        if ($order->payment_status === 'refunded') {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Transaksi #'.$order->order_number.' sudah pernah di-refund sebelumnya.',
            ], 422);
        }

        $user = $request->user();
        $refundAmount = isset($validated['refund_amount']) && (float) $validated['refund_amount'] > 0
            ? min((float) $order->total_amount, (float) $validated['refund_amount'])
            : (float) $order->total_amount;

        $order->payment_status = 'refunded';
        $order->status = 'refunded';

        $details = is_array($order->payment_details) ? $order->payment_details : [];
        $details['refunded_at'] = now()->format('d/m/Y H:i');
        $details['refunded_by_id'] = $user?->id;
        $details['refunded_by_name'] = $user?->name ?? 'Kasir';
        $details['refund_reason'] = trim($validated['reason']);
        $details['refund_amount'] = $refundAmount;

        $order->payment_details = $details;
        $order->save();

        // Calculate updated cash drawer for today
        $todayDate = now()->format('Y-m-d');
        $todayCashSales = (float) Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_method', 'cash')
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $todayDate)
            ->sum('total_amount');

        $todayCashIn = (float) PosCashFlow::posOnly()->whereDate('recorded_at', $todayDate)->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->sum('amount');
        $todayCashOut = (float) PosCashFlow::posOnly()->whereDate('recorded_at', $todayDate)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL)->sum('amount');

        return response()->json([
            'success' => true,
            'message' => "Transaksi #{$order->order_number} berhasil di-refund sebesar Rp ".number_format($refundAmount, 0, ',', '.').'.',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'customer_address' => $order->customer_address,
                'shipping_cost' => (float) $order->shipping_cost,
                'shipping_courier' => $order->shipping_courier,
                'shipping_service' => $order->shipping_service,
                'total_amount' => (float) $order->total_amount,
                'subtotal' => (float) $order->subtotal,
                'payment_method' => $order->payment_method,
                'payment_method_label' => $order->payment_method_label,
                'payment_status' => $order->payment_status,
                'payment_status_label' => $order->payment_status_label,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'refunded_at' => $details['refunded_at'],
                'refund_reason' => $details['refund_reason'],
                'refunded_by_name' => $details['refunded_by_name'],
                'refund_amount' => $refundAmount,
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'items_count' => $order->items->sum('quantity'),
                'items' => $order->items->map(fn (OrderItem $i) => [
                    'product_name' => $i->product_name,
                    'variant_label' => $i->variant_label,
                    'price' => (float) $i->price,
                    'quantity' => $i->quantity,
                    'subtotal' => (float) $i->subtotal,
                    'custom_notes' => $i->custom_notes,
                ]),
                'payment_details' => $order->payment_details,
            ],
            'cash_drawer' => [
                'cash_sales' => $todayCashSales,
                'cash_in' => $todayCashIn,
                'cash_out' => $todayCashOut,
                'net_cash' => $todayCashSales + $todayCashIn - $todayCashOut,
            ],
        ]);
    }

    /**
     * Get list of active held queue orders.
     */
    public function getQueue(): JsonResponse
    {
        $held = PosHeldOrder::holding()
            ->with('user')
            ->get()
            ->map(fn (PosHeldOrder $h) => [
                'id' => $h->id,
                'queue_number' => $h->queue_number,
                'customer_name' => $h->customer_name,
                'customer_phone' => $h->customer_phone,
                'customer_address' => $h->payment_info['customer_address'] ?? null,
                'shipping_cost' => (float) ($h->payment_info['shipping_cost'] ?? 0),
                'shipping_courier' => $h->payment_info['shipping_courier'] ?? null,
                'notes' => $h->notes,
                'items' => $h->items,
                'items_count' => collect($h->items)->sum('quantity'),
                'subtotal' => (float) $h->subtotal,
                'discount_amount' => (float) $h->discount_amount,
                'total_amount' => (float) $h->total_amount,
                'held_at' => $h->held_at ? $h->held_at->format('H:i') : $h->created_at->format('H:i'),
                'cashier_name' => $h->user?->name ?? 'Kasir',
                'hold_stock' => (bool) ($h->payment_info['hold_stock'] ?? false),
            ]);

        return response()->json([
            'success' => true,
            'queue' => $held,
            'count' => $held->count(),
        ]);
    }

    /**
     * Store new held queue order.
     */
    public function storeQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'customer_address' => 'nullable|string|max:500',
            'shipping_cost' => 'nullable|numeric|min:0',
            'shipping_courier' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'discount_amount' => 'nullable|numeric|min:0',
            'hold_stock' => 'nullable|boolean',
        ]);

        $holdStock = (bool) ($validated['hold_stock'] ?? false);
        $subtotal = 0;
        $totalItemDiscounts = 0;
        foreach ($validated['items'] as $item) {
            $gross = (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1);
            $subtotal += $gross;
            $itemDisc = max(0, min($gross, (float) ($item['discount_amount'] ?? 0)));
            $totalItemDiscounts += $itemDisc;
        }

        $cartDiscount = min(max(0, $subtotal - $totalItemDiscounts), (float) ($validated['discount_amount'] ?? 0));
        $totalDiscount = $totalItemDiscounts + $cartDiscount;
        $shippingCost = max(0, (float) ($validated['shipping_cost'] ?? 0));
        $totalAmount = max(0, ($subtotal - $totalDiscount) + $shippingCost);

        $heldOrder = DB::transaction(function () use ($validated, $holdStock, $subtotal, $totalDiscount, $shippingCost, $totalAmount) {
            $heldStockItems = [];

            if ($holdStock) {
                foreach ($validated['items'] as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $productId = ! empty($item['product_id']) ? (int) $item['product_id'] : null;
                    $variantId = ! empty($item['variant_id']) ? (int) $item['variant_id'] : null;

                    if (! $productId && ! $variantId) {
                        continue;
                    }

                    $product = $productId ? Product::lockForUpdate()->find($productId) : null;
                    $variant = $variantId ? ProductVariant::lockForUpdate()->find($variantId) : null;
                    if (! $product && $variant && $variant->product_id) {
                        $product = Product::lockForUpdate()->find($variant->product_id);
                    }

                    $isPreorder = (bool) ($product?->is_preorder ?? false);
                    if ($isPreorder) {
                        continue;
                    }

                    if ($variant) {
                        $available = (int) ($variant->stock ?? 0);
                        if ($available < $qty) {
                            $pName = $product?->name ?? ($item['product_name'] ?? 'Produk');
                            $vLabel = $variant->label ?? ($item['variant_label'] ?? '');
                            throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                                'success' => false,
                                'message' => "Stok '{$pName}' ({$vLabel}) tidak mencukupi untuk di-hold (tersisa {$available} pcs).",
                            ], 422));
                        }
                        $variant->stock = max(0, $available - $qty);
                        $variant->stock_status = $variant->stock > 0 ? 'in_stock' : 'out_of_stock';
                        $variant->save();
                        $product?->syncStockFromVariants();

                        $heldStockItems[] = [
                            'product_id' => $product?->id,
                            'variant_id' => $variant->id,
                            'qty' => $qty,
                        ];
                    } elseif ($product && $product->variants()->count() === 0) {
                        $available = (int) ($product->stock ?? 0);
                        if ($available < $qty) {
                            throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                                'success' => false,
                                'message' => "Stok '{$product->name}' tidak mencukupi untuk di-hold (tersisa {$available} pcs).",
                            ], 422));
                        }
                        $product->stock = max(0, $available - $qty);
                        $product->stock_status = $product->stock > 0 ? 'in_stock' : 'out_of_stock';
                        $product->save();

                        $heldStockItems[] = [
                            'product_id' => $product->id,
                            'variant_id' => null,
                            'qty' => $qty,
                        ];
                    }
                }
            }

            return PosHeldOrder::create([
                'user_id' => auth()->id(),
                'queue_number' => PosHeldOrder::generateQueueNumber(),
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => $validated['customer_phone'] ? trim($validated['customer_phone']) : null,
                'notes' => $validated['notes'] ? trim($validated['notes']) : null,
                'payment_info' => [
                    'shipping_cost' => $shippingCost,
                    'shipping_courier' => $validated['shipping_courier'] ?? null,
                    'customer_address' => $validated['customer_address'] ?? null,
                    'hold_stock' => $holdStock,
                    'held_stock_items' => $heldStockItems,
                ],
                'items' => $validated['items'],
                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'total_amount' => $totalAmount,
                'status' => 'holding',
                'held_at' => now(),
            ]);
        });

        if ($holdStock) {
            Cache::forget('pos_products_catalog_v1');
        }

        return response()->json([
            'success' => true,
            'message' => $holdStock
                ? "Pesanan atas nama {$heldOrder->customer_name} berhasil disimpan ke antrian (stok di-hold)."
                : "Pesanan atas nama {$heldOrder->customer_name} berhasil disimpan ke antrian.",
            'held_order' => [
                'id' => $heldOrder->id,
                'queue_number' => $heldOrder->queue_number,
                'customer_name' => $heldOrder->customer_name,
                'customer_phone' => $heldOrder->customer_phone,
                'customer_address' => $heldOrder->payment_info['customer_address'] ?? null,
                'shipping_cost' => (float) ($heldOrder->payment_info['shipping_cost'] ?? 0),
                'shipping_courier' => $heldOrder->payment_info['shipping_courier'] ?? null,
                'notes' => $heldOrder->notes,
                'items' => $heldOrder->items,
                'items_count' => collect($heldOrder->items)->sum('quantity'),
                'subtotal' => (float) $heldOrder->subtotal,
                'discount_amount' => (float) $heldOrder->discount_amount,
                'total_amount' => (float) $heldOrder->total_amount,
                'held_at' => now()->format('H:i'),
                'cashier_name' => auth()->user()?->name ?? 'Kasir',
                'hold_stock' => $holdStock,
            ],
            'queue_count' => PosHeldOrder::where('status', 'holding')->count(),
        ]);
    }

    /**
     * Delete or restore a held queue order (releasing any held stock).
     */
    public function destroyQueue(int $id): JsonResponse
    {
        $releasedStock = false;

        DB::transaction(function () use ($id, &$releasedStock) {
            $held = PosHeldOrder::where('id', $id)->lockForUpdate()->firstOrFail();

            $heldStockItems = $held->payment_info['held_stock_items'] ?? [];
            if (! empty($held->payment_info['hold_stock']) && is_array($heldStockItems) && count($heldStockItems) > 0) {
                foreach ($heldStockItems as $si) {
                    $qty = max(1, (int) ($si['qty'] ?? 1));
                    $productId = ! empty($si['product_id']) ? (int) $si['product_id'] : null;
                    $variantId = ! empty($si['variant_id']) ? (int) $si['variant_id'] : null;

                    if ($variantId) {
                        $variant = ProductVariant::lockForUpdate()->find($variantId);
                        if ($variant) {
                            $variant->stock = (int) ($variant->stock ?? 0) + $qty;
                            $variant->stock_status = $variant->stock > 0 ? 'in_stock' : 'out_of_stock';
                            $variant->save();
                            $product = $productId ? Product::find($productId) : ($variant->product_id ? Product::find($variant->product_id) : null);
                            $product?->syncStockFromVariants();
                            $releasedStock = true;
                        }
                    } elseif ($productId) {
                        $product = Product::lockForUpdate()->find($productId);
                        if ($product) {
                            $product->stock = (int) ($product->stock ?? 0) + $qty;
                            $product->stock_status = $product->stock > 0 ? 'in_stock' : 'out_of_stock';
                            $product->save();
                            $releasedStock = true;
                        }
                    }
                }
            }

            $held->delete();
        });

        if ($releasedStock) {
            Cache::forget('pos_products_catalog_v1');
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan di antrian berhasil dihapus.',
            'released_stock' => $releasedStock,
            'queue_count' => PosHeldOrder::where('status', 'holding')->count(),
        ]);
    }

    /**
     * Create a digital pre-bill record and generate an A4 PDF invoice link for WhatsApp.
     */
    public function createPreBill(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'notes' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'discount_amount' => 'nullable|numeric|min:0',
            'include_bank' => 'nullable|boolean',
        ]);

        $subtotal = 0;
        $totalItemDiscounts = 0;
        foreach ($validated['items'] as $item) {
            $gross = (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1);
            $subtotal += $gross;
            $itemDisc = max(0, min($gross, (float) ($item['discount_amount'] ?? 0)));
            $totalItemDiscounts += $itemDisc;
        }

        $cartDiscount = min(max(0, $subtotal - $totalItemDiscounts), (float) ($validated['discount_amount'] ?? 0));
        $totalDiscount = $totalItemDiscounts + $cartDiscount;
        $totalAmount = max(0, $subtotal - $totalDiscount);

        $customerName = trim($validated['customer_name'] ?? '') ?: 'Pelanggan Alat Kopi Malang';
        $customerPhone = $validated['customer_phone'] ? trim($validated['customer_phone']) : null;
        $notes = $validated['notes'] ? trim($validated['notes']) : null;

        $token = PosHeldOrder::generateInvoiceToken();

        // Get payment settings (synced from Owner Dashboard)
        $paymentSettings = $this->resolveOwnerPaymentSettings();

        $heldOrder = PosHeldOrder::create([
            'user_id' => auth()->id(),
            'queue_number' => PosHeldOrder::generateQueueNumber(),
            'invoice_token' => $token,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'notes' => $notes,
            'payment_info' => [
                'bank_info' => $paymentSettings['bank_info'] ?? null,
                'qris_instructions' => $paymentSettings['qris_instructions'] ?? null,
                'include_bank' => (bool) ($validated['include_bank'] ?? true),
            ],
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'discount_amount' => $totalDiscount,
            'total_amount' => $totalAmount,
            'status' => 'prebill',
            'held_at' => now(),
        ]);

        $invoiceUrl = url("/pos/invoice/{$token}");
        $pdfDownloadUrl = url("/pos/invoice/{$token}?download=1");

        // Format clean WhatsApp message containing the A4 PDF invoice link
        $cleanPhone = preg_replace('/[^0-9]/', '', $customerPhone ?? '');
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62'.substr($cleanPhone, 1);
        }

        $formattedTotal = number_format($totalAmount, 0, ',', '.');
        $itemCount = collect($validated['items'])->sum('quantity');

        $waMessage = "*INVOICE DIGITAL RESMI (A4 PDF) — ALAT KOPI MALANG*\n";
        $waMessage .= "Menyentuh Hati, Merangkai Cerita\n";
        $waMessage .= "========================================\n";
        $waMessage .= "Halo Kak *{$customerName}*,\n";
        $waMessage .= "Berikut adalah tautan Invoice Digital Resmi (A4) untuk pesanan Anda:\n\n";
        $waMessage .= "*DOWNLOAD & LIHAT INVOICE PDF (A4):*\n";
        $waMessage .= "{$pdfDownloadUrl}\n\n";
        $waMessage .= "----------------------------------------\n";
        $waMessage .= "No. Invoice   : #{$token}\n";
        $waMessage .= "Jumlah Item   : {$itemCount} item\n";
        $waMessage .= "Total Tagihan : Rp {$formattedTotal}\n";
        $waMessage .= "Status        : Menunggu Pembayaran\n";
        $waMessage .= "----------------------------------------\n";
        if (! empty($validated['include_bank']) && ! empty($paymentSettings['bank_info'])) {
            $waMessage .= "*Rekening Transfer:*\n{$paymentSettings['bank_info']}\n";
            $waMessage .= "----------------------------------------\n";
        }
        $waMessage .= "Tautan di atas dapat langsung dibuka untuk mengunduh invoice A4 PDF resmi atau dicetak.\n";
        $waMessage .= 'Terima kasih telah berbelanja di Alat Kopi Malang!';

        $waUrl = $cleanPhone
            ? "https://wa.me/{$cleanPhone}?text=".rawurlencode($waMessage)
            : 'https://wa.me/?text='.rawurlencode($waMessage);

        return response()->json([
            'success' => true,
            'token' => $token,
            'invoice_url' => $invoiceUrl,
            'pdf_download_url' => $pdfDownloadUrl,
            'whatsapp_url' => $waUrl,
            'whatsapp_message' => $waMessage,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'total_amount' => $totalAmount,
            'held_order_id' => $heldOrder->id,
        ]);
    }

    /**
     * Show digital A4 invoice PDF view for a pre-bill or completed POS order.
     */
    public function showInvoice(string $token, Request $request)
    {
        $held = PosHeldOrder::where('invoice_token', $token)
            ->orWhere('queue_number', $token)
            ->with('user')
            ->first();

        if ($held) {
            $siteSettings = [
                'site_name' => Setting::get('site_name', 'Alat Kopi Malang'),
                'tagline' => Setting::get('site_tagline', 'Menyentuh Hati, Merangkai Cerita'),
                'address' => Setting::get('contact_address', 'Ruko Tlogomas Square Kav.34 Lowokwaru Kota Malang'),
                'phone' => Setting::get('contact_phone', '0821-3209-5241'),
                'email' => Setting::get('contact_email', 'halo@sanubariroastery.id'),
            ];

            $paymentSettings = $this->resolveOwnerPaymentSettings();

            $orderData = [
                'id' => $held->id,
                'order_number' => $held->invoice_token ?: $held->queue_number,
                'queue_number' => $held->queue_number,
                'customer_name' => $held->customer_name ?: 'Pelanggan Alat Kopi Malang',
                'customer_phone' => $held->customer_phone ?: '-',
                'customer_notes' => $held->notes,
                'cashier_name' => $held->user?->name ?? 'Muhamad Ridwan',
                'payment_method_label' => 'Kasir / Transfer Bank / QRIS',
                'payment_status' => 'pending',
                'payment_status_label' => 'MENUNGGU PEMBAYARAN',
                'status' => 'prebill',
                'status_label' => 'Estimasi Pesanan (Pre-Bill)',
                'subtotal' => (float) $held->subtotal,
                'discount_amount' => (float) $held->discount_amount,
                'total_amount' => (float) $held->total_amount,
                'created_at' => $held->created_at->format('d/m/Y H:i'),
                'bank_info' => $paymentSettings['bank_info'] ?? $held->payment_info['bank_info'] ?? null,
                'qris_instructions' => $paymentSettings['qris_instructions'] ?? $held->payment_info['qris_instructions'] ?? null,
                'qris_image_url' => $paymentSettings['qris_image_url'] ?? null,
                'items' => collect($held->items)->map(function ($it, $idx) {
                    $qty = (int) ($it['quantity'] ?? 1);
                    $price = (float) ($it['price'] ?? 0);
                    $disc = (float) ($it['discount_amount'] ?? 0);
                    $gross = $price * $qty;

                    return [
                        'id' => $idx + 1,
                        'product_name' => $it['product_name'] ?? 'Item Kopi',
                        'variant_label' => $it['variant_label'] ?? 'Standar',
                        'image' => $it['image'] ?? null,
                        'price' => $price,
                        'quantity' => $qty,
                        'discount_amount' => $disc,
                        'subtotal' => max(0, $gross - $disc),
                    ];
                })->toArray(),
            ];

            return Inertia::render('pos/invoice', [
                'order' => $orderData,
                'settings' => $siteSettings,
                'autoDownload' => $request->query('download') === '1',
            ]);
        }

        // Fallback: Check if it's an online/completed Order number
        $order = Order::where('order_number', $token)->with('items')->first();
        if ($order) {
            return redirect()->route('orders.invoice', [
                'orderNumber' => $order->order_number,
                'download' => $request->query('download'),
            ]);
        }

        abort(404, 'Invoice tidak ditemukan atau telah kedaluwarsa.');
    }

    /**
     * Download or fetch catalog data for offline POS operation.
     */
    public function catalog(Request $request): JsonResponse
    {
        $products = $this->getPosProducts(true);
        $categories = $this->getPosCategories(true);
        $settings = Setting::get('pos_settings', []);

        $payload = [
            'success' => true,
            'source' => 'sanubari_pos_server',
            'timestamp' => now()->toIso8601String(),
            'categories' => $categories,
            'products' => $products,
            'byob_settings' => Setting::get('byob_settings', []),
            'settings' => $settings,
        ];

        if ($request->boolean('download')) {
            $filename = 'sanubari_pos_catalog_'.now()->format('Ymd_His').'.json';

            return response()->json($payload, 200, [
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        return response()->json($payload);
    }

    /**
     * Synchronize offline orders batch from local storage into the central database.
     */
    public function syncOfflineOrders(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'orders' => 'required|array|min:1',
            'orders.*.offline_id' => 'required|string',
            'orders.*.items' => 'required|array|min:1',
            'orders.*.payment_method' => 'required|string',
            'orders.*.cash_tendered' => 'nullable|numeric|min:0',
            'orders.*.split_cash_amount' => 'nullable|numeric|min:0',
            'orders.*.split_non_cash_method' => 'nullable|string|in:qris,debit,bank_transfer',
            'orders.*.discount_amount' => 'nullable|numeric|min:0',
            'orders.*.customer_name' => 'nullable|string|max:100',
            'orders.*.customer_phone' => 'nullable|string|max:30',
            'orders.*.customer_address' => 'nullable|string|max:500',
            'orders.*.shipping_cost' => 'nullable|numeric|min:0',
            'orders.*.shipping_courier' => 'nullable|string|max:100',
            'orders.*.shipping_service' => 'nullable|string|max:100',
            'orders.*.notes' => 'nullable|string|max:500',
            'orders.*.created_at' => 'nullable|string',
        ]);

        $syncedOrders = [];

        DB::transaction(function () use ($validated, &$syncedOrders) {
            foreach ($validated['orders'] as $orderData) {
                // Prevent duplicate syncing using offline_id
                $offlineId = (string) $orderData['offline_id'];
                $existing = Order::whereJsonContains('payment_details->offline_id', $offlineId)->first();
                if ($existing) {
                    $syncedOrders[] = [
                        'offline_id' => $offlineId,
                        'order_number' => $existing->order_number,
                        'total_amount' => (float) $existing->total_amount,
                        'status' => 'already_synced',
                    ];

                    continue;
                }

                $subtotal = 0;
                $totalItemDiscounts = 0;
                $orderLines = [];

                foreach ($orderData['items'] as $itemData) {
                    $variantId = $itemData['variant_id'] ?? null;
                    $variant = (! empty($variantId) && $variantId > 0)
                        ? ProductVariant::with('product')->find($variantId)
                        : null;
                    $product = $variant?->product
                        ?? ((! empty($itemData['product_id']) && $itemData['product_id'] > 0) ? Product::find($itemData['product_id']) : null);

                    $price = isset($itemData['price']) && is_numeric($itemData['price'])
                        ? (float) $itemData['price']
                        : ($variant ? (float) $variant->price : 0.0);

                    $costPrice = isset($itemData['cost_price']) && $itemData['cost_price'] !== null && $itemData['cost_price'] !== ''
                        ? max(0, (float) $itemData['cost_price'])
                        : (float) ($variant?->cost_price ?? 0);

                    $quantity = max(1, (int) ($itemData['quantity'] ?? 1));
                    $lineGross = $price * $quantity;
                    $itemDiscount = max(0, min($lineGross, (float) ($itemData['discount_amount'] ?? 0)));
                    $lineSubtotal = max(0, $lineGross - $itemDiscount);

                    $subtotal += $lineGross;
                    $totalItemDiscounts += $itemDiscount;

                    $notes = $itemData['notes'] ?? null;
                    if ($itemDiscount > 0) {
                        $discountNote = 'Diskon: -Rp '.number_format($itemDiscount, 0, ',', '.');
                        $notes = $notes ? "{$notes} ({$discountNote})" : $discountNote;
                    }

                    $isConsignment = (bool) ($product?->is_consignment ?? false);
                    $consignorId = $isConsignment ? $product?->consignor_id : null;
                    $vendorPayout = null;
                    $storeCommission = null;

                    if ($isConsignment && $product) {
                        $split = $product->calculateConsignmentSplit($price, $variant);
                        $vendorPayout = $split['vendor_payout'];
                        $storeCommission = $split['store_commission'];
                    }

                    $orderLines[] = [
                        'product_id' => $product?->id,
                        'product_variant_id' => $variant?->id,
                        'product_name' => $product?->name ?? ($itemData['product_name'] ?? 'Item Manual'),
                        'variant_label' => $variant?->label ?? ($itemData['variant_label'] ?? 'Manual'),
                        'grind_option' => null,
                        'cost_price' => $costPrice,
                        'price' => $price,
                        'quantity' => $quantity,
                        'subtotal' => $lineSubtotal,
                        'is_consignment' => $isConsignment,
                        'consignor_id' => $consignorId,
                        'consignment_vendor_payout' => $vendorPayout,
                        'consignment_store_commission' => $storeCommission,
                        'custom_notes' => $notes,
                    ];
                }

                $cartDiscount = max(0, min(max(0, $subtotal - $totalItemDiscounts), (float) ($orderData['discount_amount'] ?? 0)));
                $totalDiscount = $totalItemDiscounts + $cartDiscount;
                $shippingCost = max(0, (float) ($orderData['shipping_cost'] ?? 0));
                $totalAmount = max(0, ($subtotal - $totalDiscount) + $shippingCost);

                $cashTendered = (float) ($orderData['cash_tendered'] ?? 0);
                $offlineSplitDetails = null;
                $offlinePaymentChannel = match ($orderData['payment_method']) {
                    'qris' => 'QRIS Toko Resmi (Offline)',
                    'debit' => 'Mesin EDC (Offline)',
                    'bank_transfer' => 'Transfer Bank (Offline)',
                    default => 'Kasir Tunai (Offline)',
                };

                if ($orderData['payment_method'] === 'split') {
                    $splitCashAmount = max(0, min($totalAmount, (float) ($orderData['split_cash_amount'] ?? 0)));
                    $splitNonCashMethod = (string) ($orderData['split_non_cash_method'] ?? 'qris');
                    if (! in_array($splitNonCashMethod, ['qris', 'debit', 'bank_transfer'], true)) {
                        $splitNonCashMethod = 'qris';
                    }
                    $splitNonCashAmount = max(0, $totalAmount - $splitCashAmount);
                    $effectiveCashTendered = $cashTendered >= $splitCashAmount ? $cashTendered : $splitCashAmount;
                    $cashChange = max(0, $effectiveCashTendered - $splitCashAmount);
                    $cashTendered = $effectiveCashTendered;
                    $ncLabel = match ($splitNonCashMethod) {
                        'qris' => 'QRIS',
                        'debit' => 'Debit EDC',
                        'bank_transfer' => 'Transfer Bank',
                    };
                    $offlinePaymentChannel = "Tunai + {$ncLabel} (Offline)";
                    $offlineSplitDetails = [
                        'cash_amount' => $splitCashAmount,
                        'cash_tendered' => $effectiveCashTendered,
                        'cash_change' => $cashChange,
                        'non_cash_method' => $splitNonCashMethod,
                        'non_cash_amount' => $splitNonCashAmount,
                    ];
                } else {
                    $cashChange = ($orderData['payment_method'] === 'cash')
                        ? max(0, $cashTendered - $totalAmount)
                        : 0;
                }

                $orderNumber = Order::generatePosOrderNumber();
                $createdAt = ! empty($orderData['created_at'])
                    ? Carbon::parse($orderData['created_at'])
                    : now();

                $isShipping = $shippingCost > 0 || ! empty($orderData['customer_address']) || ! empty($orderData['shipping_courier']);
                $customerAddress = ! empty($orderData['customer_address'])
                    ? trim($orderData['customer_address'])
                    : ($isShipping ? 'Alamat Pengiriman' : 'Toko Fisik / POS Kasir');
                $shippingCourier = ! empty($orderData['shipping_courier'])
                    ? trim($orderData['shipping_courier'])
                    : ($shippingCost > 0 ? 'Kurir Ekspedisi' : 'POS Kasir (Retail Langsung)');
                $shippingService = ! empty($orderData['shipping_service'])
                    ? trim($orderData['shipping_service'])
                    : ($shippingCost > 0 ? 'Pengiriman' : 'Langsung Diterima (Sinkronisasi Offline)');

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => $orderNumber,
                    'customer_name' => ! empty($orderData['customer_name']) ? trim($orderData['customer_name']) : 'Pelanggan Kasir',
                    'customer_phone' => ! empty($orderData['customer_phone']) ? trim($orderData['customer_phone']) : '-',
                    'customer_address' => $customerAddress,
                    'customer_notes' => $orderData['notes'] ?? null,
                    'shipping_courier' => $shippingCourier,
                    'shipping_service' => $shippingService,
                    'shipping_cost' => $shippingCost,
                    'total_weight_grams' => 0,
                    'payment_method' => $orderData['payment_method'],
                    'payment_channel' => $offlinePaymentChannel,
                    'payment_status' => 'paid',
                    'status' => 'completed',
                    'subtotal' => $subtotal,
                    'unique_code' => 0,
                    'total_amount' => $totalAmount,
                    'paid_at' => $createdAt,
                    'created_at' => $createdAt,
                    'updated_at' => now(),
                    'payment_details' => [
                        'source' => 'pos_offline_sync',
                        'offline_id' => $offlineId,
                        'cashier_id' => auth()->id(),
                        'cashier_name' => auth()->user()?->name ?? 'Kasir',
                        'cash_tendered' => $cashTendered,
                        'split_payment' => $offlineSplitDetails,
                        'cash_change' => $cashChange,
                        'item_discounts' => $totalItemDiscounts,
                        'cart_discount' => $cartDiscount,
                        'discount_amount' => $totalDiscount,
                        'shipping_cost' => $shippingCost,
                        'shipping_courier' => $shippingCourier,
                        'customer_address' => $customerAddress,
                        'notes' => $orderData['notes'] ?? null,
                    ],
                ]);

                foreach ($orderLines as $line) {
                    $order->items()->create($line);
                }

                $order->deductStockIfNeeded();

                $syncedOrders[] = [
                    'offline_id' => $offlineId,
                    'order_number' => $order->order_number,
                    'total_amount' => (float) $order->total_amount,
                    'status' => 'synced',
                ];
            }
        });

        return response()->json([
            'success' => true,
            'message' => count($syncedOrders).' transaksi offline berhasil disinkronkan ke database server.',
            'synced_count' => count($syncedOrders),
            'synced_orders' => $syncedOrders,
        ]);
    }

    /**
     * Import offline sales orders from uploaded JSON file or raw payload.
     */
    public function importOrders(Request $request): JsonResponse
    {
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => 'required|file|mimes:json,txt|max:10240',
            ]);

            $content = file_get_contents($request->file('file')->getRealPath());
            $json = json_decode($content, true);

            if (! is_array($json)) {
                Cache::forget('pos_products_catalog_v1');

            return response()->json([
                    'success' => false,
                    'message' => 'Format file JSON tidak valid.',
                ], 422);
            }

            $orders = $json['orders'] ?? (isset($json[0]) ? $json : [$json]);
            $request->merge(['orders' => $orders]);
        }

        return $this->syncOfflineOrders($request);
    }

    /**
     * List all staff members with POS access (Owner only).
     */
    public function listStaff(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang memiliki akses ke menu kelola staf POS.',
            ], 403);
        }

        $staff = User::query()
            ->where(function ($q) {
                $q->whereIn('pos_role', ['owner', 'admin', 'kasir'])
                    ->orWhere(function ($q2) {
                        $q2->whereNull('pos_role')
                            ->whereIn('role', ['owner', 'admin', 'kasir']);
                    });
            })
            ->orWhere('id', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'pos_role', 'phone', 'created_at']);

        return response()->json([
            'success' => true,
            'staff' => $staff,
        ]);
    }

    /**
     * Store a new staff member created by Owner through POS.
     */
    public function storeStaff(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang dapat menambahkan staf baru lewat POS.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|max:100',
            'role' => 'required|string|in:kasir,admin,owner',
            'phone' => 'nullable|string|max:30',
        ], [
            'name.required' => 'Nama lengkap staf wajib diisi.',
            'email.required' => 'Email login staf wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar sebagai akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Pilihan peran / role wajib dipilih.',
            'role.in' => 'Role staf harus berupa Kasir, Admin, atau Owner.',
        ]);

        $staff = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] === 'owner' ? 'owner' : ($validated['role'] === 'admin' ? 'admin' : 'none'),
            'pos_role' => $validated['role'],
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Staf baru \"{$staff->name}\" ({$staff->role}) berhasil ditambahkan dan dapat langsung login ke POS.",
            'staff' => [
                'id' => $staff->id,
                'name' => $staff->name,
                'email' => $staff->email,
                'role' => $staff->role,
                'phone' => $staff->phone,
                'created_at' => $staff->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * Remove / revoke staff access (Owner only).
     */
    public function destroyStaff(int $id, Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang dapat menghapus staf.',
            ], 403);
        }

        if ($id === $user->id) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 422);
        }

        if ($id === 1) {
            Cache::forget('pos_products_catalog_v1');

            return response()->json([
                'success' => false,
                'message' => 'Akun Super Admin utama (ID 1) tidak dapat dihapus.',
            ], 422);
        }

        $staff = User::findOrFail($id);
        $staffName = $staff->name;
        $staff->delete();

        return response()->json([
            'success' => true,
            'message' => "Akses staf \"{$staffName}\" berhasil dihapus dari sistem POS.",
        ]);
    }

    /**
     * Get normalized POS products dataset for both Inertia index and offline API catalog.
     */
    protected function getPosProducts(bool $forceFresh = false)
    {
        if ($forceFresh) {
            Cache::forget('pos_products_catalog_v1');
        }

        return Cache::remember('pos_products_catalog_v1', 120, function () {
            $products = Product::active()
                ->forPos()
                ->with(['primaryImage', 'variants', 'categories:id,slug,parent_id,name'])
                ->orderBy('name')
                ->get()
                ->map(function (Product $product) {
                    $minPrice = (float) ($product->min_price > 0 ? $product->min_price : ($product->variants->min('price') ?? 0));
                    $maxPrice = (float) ($product->max_price > 0 ? $product->max_price : ($product->variants->max('price') ?? $minPrice));

                    $imageUrl = $product->primaryImage?->url;

                    if (! $imageUrl && ! empty($product->all_images)) {
                        $firstImg = $product->all_images[0]['path'] ?? null;
                        if ($firstImg) {
                            $imageUrl = (str_starts_with($firstImg, '/') || str_starts_with($firstImg, 'http'))
                                ? $firstImg
                                : Storage::url($firstImg);
                        }
                    }

                    $isCybrProduct = $product->slug === 'byob'
                        || $product->series === 'cybr'
                        || $product->series === 'custom-blend'
                        || str_contains(strtolower((string) $product->name), 'c.y.b.r');

                    if ($isCybrProduct) {
                        $imageUrl = '/brand/cybr-custom-blend.jpg';
                    } elseif (! $imageUrl) {
                        $imageUrl = '/brand/logo-circle.png';
                    }

                    $isPreorder = (bool) ($product->is_preorder ?? false);
                    $totalStock = (int) ($product->variants->isNotEmpty()
                        ? $product->variants->sum('stock')
                        : ($product->stock ?? 0));
                    $isPreorderOut = $isPreorder && $product->stock_status === 'out_of_stock';

                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'series' => $product->series,
                        'series_label' => $product->series_label,
                        'series_badge_color' => Product::getSeriesBadgeColor($product->series),
                        'category_id' => $product->categories->first()?->id,
                        'category_name' => $product->categories->first()?->name,
                        'category_slug' => $product->categories->first()?->slug,
                        'category_ids' => $product->categories->pluck('id')->toArray(),
                        'image' => $imageUrl,
                        'price' => $minPrice,
                        'min_price' => $minPrice,
                        'max_price' => $maxPrice,
                        'is_preorder' => $isPreorder,
                        'warranty' => $product->warranty,
                        'has_warranty' => ! empty($product->warranty) && strtolower(trim((string) $product->warranty)) !== 'tidak ada',
                        'stock' => $totalStock,
                        'stock_status' => $isPreorder ? ($isPreorderOut ? 'out_of_stock' : 'pre_order') : ($totalStock > 0 ? 'in_stock' : 'out_of_stock'),
                        'is_out_of_stock' => $isPreorder ? $isPreorderOut : ($totalStock <= 0),
                        'variants' => $product->variants->map(function (ProductVariant $v) use ($isPreorder) {
                            $vStock = (int) ($v->stock ?? 0);

                            return [
                                'id' => $v->id,
                                'label' => $v->label,
                                'price' => (float) $v->price,
                                'original_price' => $v->original_price ? (float) $v->original_price : null,
                                'cost_price' => $v->cost_price !== null ? (float) $v->cost_price : 0.0,
                                'weight_grams' => (int) $v->weight_grams,
                                'sku' => $v->sku,
                                'stock' => $vStock,
                                'stock_status' => $isPreorder ? ($v->stock_status === 'out_of_stock' ? 'out_of_stock' : 'pre_order') : ($vStock > 0 ? 'in_stock' : 'out_of_stock'),
                            ];
                        })->values(),
                    ];
                });

            $fixedBundles = FixedBundle::active()
                ->forPos()
                ->with(['items.product.primaryImage', 'items.variant'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (FixedBundle $bundle) => $bundle->toPosArray());

            return $products->concat($fixedBundles)->values();
        });
    }

    /**
     * Get normalized POS main/parent categories only.
     */
    protected function getPosCategories(bool $forceFresh = false)
    {
        if ($forceFresh) {
            Cache::forget('pos_categories_v1');
        }

        return Cache::remember('pos_categories_v1', 300, function () {
            $categories = Category::query()
                ->whereNull('parent_id')
                ->with('children:id,parent_id')
                ->orderBy('sort_order')
                ->get();

            return $categories->map(fn (Category $c) => [
                'id' => $c->id,
                'name' => $c->getTranslation('name', 'id') ?? $c->slug,
                'slug' => $c->slug,
                'icon' => $c->icon,
                'parent_id' => $c->parent_id,
                'child_ids' => $c->children->pluck('id')->values()->all(),
            ])->values()->all();
        });
    }

    /**
     * Render Customer Facing Display (Dual Monitor) for POS.
     */
    public function customerDisplay(): Response
    {
        $settings = Setting::query()->pluck('value', 'key')->all();

        $qrisImage = $settings['payment_qris_image'] ?? null;
        $qrisImageUrl = ! empty($qrisImage)
            ? (str_starts_with($qrisImage, 'http') ? $qrisImage : '/storage/'.ltrim($qrisImage, '/'))
            : null;

        $printerSettings = $settings['pos_printer_settings'] ?? [];
        if (is_string($printerSettings)) {
            $printerSettings = json_decode($printerSettings, true) ?: [];
        }

        $paymentSettings = $settings['pos_payment_settings'] ?? [];
        if (is_string($paymentSettings)) {
            $paymentSettings = json_decode($paymentSettings, true) ?: [];
        }

        $rawSlides = array_key_exists('pos_customer_display_slides', $settings)
            ? ($settings['pos_customer_display_slides'] ?? [])
            : ($settings['home_hero_slides'] ?? []);
        if (is_string($rawSlides)) {
            $rawSlides = json_decode($rawSlides, true) ?: [];
        }

        $promoSlides = collect(is_array($rawSlides) ? $rawSlides : [])
            ->filter(fn ($s) => is_array($s) && ($s['is_active'] ?? true))
            ->map(function (array $s) {
                $img = ! empty($s['image'])
                    ? $s['image']
                    : ($s['image_url'] ?? null);
                if (! empty($img) && ! str_starts_with($img, 'http') && ! str_starts_with($img, '/')) {
                    $img = '/storage/'.ltrim($img, '/');
                }
                if (! empty($img) && str_starts_with($img, '/storage/')) {
                    $webpImg = preg_replace('/\.(jpe?g|png)$/i', '.webp', $img);
                    if ($webpImg !== $img && file_exists(public_path(ltrim($webpImg, '/')))) {
                        $img = $webpImg;
                    }
                }

                return [
                    'title' => (string) (is_array($s['title'] ?? null) ? ($s['title']['id'] ?? '') : ($s['title'] ?? '')),
                    'subtitle' => (string) (is_array($s['subtitle'] ?? null) ? ($s['subtitle']['id'] ?? '') : ($s['subtitle'] ?? '')),
                    'image_url' => $img,
                ];
            })
            ->filter(fn ($s) => ! empty($s['image_url']) || ! empty($s['title']))
            ->values()
            ->all();

        return Inertia::render('pos/display', [
            'store' => [
                'name' => $printerSettings['store_name'] ?? 'Alat Kopi Malang',
                'tagline' => (string) ($printerSettings['tagline'] ?? ''),
                'address' => $printerSettings['address'] ?? 'Ruko Tlogomas Square Kav.34 Lowokwaru Kota Malang',
                'phone' => $printerSettings['phone'] ?? '0821-3209-5241',
                'instagram' => $printerSettings['instagram'] ?? '@alat_kopi_malang',
            ],
            'qris' => [
                'enabled' => (bool) ($settings['payment_qris_enabled'] ?? ($paymentSettings['enable_qris'] ?? true)),
                'merchant_name' => (string) ($settings['payment_qris_merchant_name'] ?? 'ALAT KOPI MALANG'),
                'nmid' => (string) ($settings['payment_qris_nmid'] ?? 'ID1020038829102'),
                'image_url' => $qrisImageUrl,
                'instructions' => (string) ($paymentSettings['qris_instructions'] ?? 'Scan kode QRIS menggunakan aplikasi e-wallet atau mobile banking Anda.'),
            ],
            'promo_slides' => $promoSlides,
        ]);
    }

    /**
     * Get latest POS Customer Facing Display state (allows cross-window / Electron wrapper sync).
     */
    public function getDisplayState(): JsonResponse
    {
        $printerSettings = Setting::get('pos_printer_settings', []);
        if (is_string($printerSettings)) {
            $printerSettings = json_decode($printerSettings, true) ?: [];
        }

        return response()->json([
            'state' => Cache::get('akm_pos_display_state'),
            'store' => [
                'name' => $printerSettings['store_name'] ?? 'Alat Kopi Malang',
                'tagline' => (string) ($printerSettings['tagline'] ?? ''),
                'address' => $printerSettings['address'] ?? 'Ruko Tlogomas Square Kav.34 Lowokwaru Kota Malang',
            ],
        ]);
    }

    /**
     * Update POS Customer Facing Display state from authenticated POS cashier.
     */
    public function updateDisplayState(Request $request): JsonResponse
    {
        $payload = $request->only([
            'mode',
            'cart',
            'subtotal',
            'discountAmount',
            'shippingCost',
            'totalAmount',
            'paymentMethod',
            'cashTendered',
            'cashChange',
            'customerName',
            'store',
            'completedReceipt',
            'updatedAt',
        ]);

        Cache::put('akm_pos_display_state', $payload, now()->addMinutes(15));

        return response()->json(['success' => true]);
    }

    /**
     * List & search product serials with warranty status and claims for POS.
     */
    public function warranties(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $query = \App\Models\ProductSerial::query()
            ->with(['order:id,order_number', 'claims' => fn ($q) => $q->latest('reported_at')]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('serial_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$search}%"));
            });
        }

        if ($statusFilter === 'active') {
            $query->where('status', '!=', 'void')->where('warranty_expires_at', '>', now());
        } elseif ($statusFilter === 'expired') {
            $query->where('warranty_expires_at', '<=', now());
        } elseif ($statusFilter === 'in_service') {
            $query->where('status', 'in_service');
        }

        $serials = $query->latest('id')
            ->take(100)
            ->get()
            ->map(fn (\App\Models\ProductSerial $s) => [
                'id' => $s->id,
                'serial_number' => $s->serial_number,
                'product_name' => $s->product_name,
                'variant_label' => $s->variant_label,
                'customer_name' => $s->customer_name,
                'customer_phone' => $s->customer_phone,
                'order_number' => $s->order?->order_number,
                'source' => $s->source,
                'source_label' => \App\Models\ProductSerial::SOURCES[$s->source] ?? $s->source,
                'status' => $s->status,
                'status_label' => \App\Models\ProductSerial::STATUSES[$s->status] ?? $s->status,
                'warranty_label' => $s->warranty_label ?: 'Tidak ada',
                'warranty_status' => $s->warranty_status,
                'is_warranty_active' => $s->is_warranty_active,
                'remaining_days' => $s->remaining_days,
                'warranty_started_at' => $s->warranty_started_at?->format('d M Y'),
                'warranty_expires_at' => $s->warranty_expires_at?->format('d M Y'),
                'print_url' => route('admin.serials.print-label', ['ids' => $s->id]),
                'claims' => $s->claims->map(fn (\App\Models\WarrantyClaim $c) => [
                    'id' => $c->id,
                    'claim_number' => $c->claim_number,
                    'reported_at' => $c->reported_at?->format('d M Y H:i'),
                    'completed_at' => $c->completed_at?->format('d M Y H:i'),
                    'status' => $c->status,
                    'status_label' => \App\Models\WarrantyClaim::STATUSES[$c->status] ?? $c->status,
                    'issue_description' => $c->issue_description,
                    'diagnosis' => $c->diagnosis,
                    'resolution' => $c->resolution,
                    'customer_name' => $c->customer_name,
                    'customer_phone' => $c->customer_phone,
                ])->values()->all(),
            ]);

        $summary = [
            'total' => \App\Models\ProductSerial::count(),
            'active' => \App\Models\ProductSerial::where('status', '!=', 'void')->where('warranty_expires_at', '>', now())->count(),
            'expired' => \App\Models\ProductSerial::where('warranty_expires_at', '<=', now())->count(),
            'in_service' => \App\Models\ProductSerial::where('status', 'in_service')->count(),
        ];

        return response()->json([
            'success' => true,
            'serials' => $serials,
            'summary' => $summary,
        ]);
    }

    /**
     * Store a new warranty service claim from POS.
     */
    public function storeWarrantyClaim(Request $request, \App\Models\ProductSerial $serial): JsonResponse
    {
        $validated = $request->validate([
            'issue_description' => 'required|string|max:1000',
            'diagnosis' => 'nullable|string|max:1000',
            'customer_name' => 'nullable|string|max:150',
            'customer_phone' => 'nullable|string|max:40',
            'status' => 'nullable|string|in:received,diagnosing,repairing',
        ]);

        $claim = $serial->claims()->create([
            'customer_name' => $validated['customer_name'] ?? $serial->customer_name,
            'customer_phone' => $validated['customer_phone'] ?? $serial->customer_phone,
            'issue_description' => trim($validated['issue_description']),
            'diagnosis' => isset($validated['diagnosis']) ? trim($validated['diagnosis']) : null,
            'status' => $validated['status'] ?? 'received',
            'reported_at' => now(),
            'handled_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Klaim servis {$claim->claim_number} berhasil dicatat.",
            'claim' => $claim,
        ]);
    }

    /**
     * Update an existing warranty claim status/resolution from POS.
     */
    public function updateWarrantyClaim(Request $request, \App\Models\WarrantyClaim $claim): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:received,diagnosing,repairing,completed,rejected',
            'diagnosis' => 'nullable|string|max:1000',
            'resolution' => 'nullable|string|max:1000',
        ]);

        $isClosing = in_array($validated['status'], ['completed', 'rejected'], true);

        $claim->update([
            'status' => $validated['status'],
            'diagnosis' => array_key_exists('diagnosis', $validated) ? $validated['diagnosis'] : $claim->diagnosis,
            'resolution' => array_key_exists('resolution', $validated) ? $validated['resolution'] : $claim->resolution,
            'completed_at' => $isClosing ? ($claim->completed_at ?: now()) : null,
            'handled_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Status klaim {$claim->claim_number} diperbarui.",
            'claim' => $claim->fresh(),
        ]);
    }

    /**
     * List active customers for POS (with optional search query).
     */
    public function customers(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->limit(250)
            ->get(['id', 'name', 'phone', 'email', 'city', 'address', 'notes', 'created_at']);

        return response()->json([
            'customers' => $customers,
        ]);
    }

    /**
     * Create a new customer record from POS.
     */
    public function storeCustomer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer = Customer::create([
            'name' => trim($validated['name']),
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'city' => ! empty($validated['city']) ? trim($validated['city']) : null,
            'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pelanggan \"{$customer->name}\" berhasil ditambahkan.",
            'customer' => $customer,
        ]);
    }

    /**
     * Update an existing customer record from POS.
     */
    public function updateCustomer(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer->update([
            'name' => trim($validated['name']),
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'city' => ! empty($validated['city']) ? trim($validated['city']) : null,
            'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Data pelanggan \"{$customer->name}\" berhasil diperbarui.",
            'customer' => $customer->fresh(),
        ]);
    }

    /**
     * Delete a customer record from POS.
     */
    public function destroyCustomer(Customer $customer): JsonResponse
    {
        $name = $customer->name;
        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => "Pelanggan \"{$name}\" berhasil dihapus.",
        ]);
    }

    /**
     * List active suppliers for POS (with optional search query).
     */
    public function suppliers(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $suppliers = Supplier::query()
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('contact_person', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->limit(250)
            ->get(['id', 'name', 'contact_person', 'phone', 'email', 'city', 'address', 'notes', 'created_at']);

        return response()->json([
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Create a new supplier record from POS.
     */
    public function storeSupplier(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $supplier = Supplier::create([
            'name' => trim($validated['name']),
            'contact_person' => ! empty($validated['contact_person']) ? trim($validated['contact_person']) : null,
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'city' => ! empty($validated['city']) ? trim($validated['city']) : null,
            'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Suplier \"{$supplier->name}\" berhasil ditambahkan.",
            'supplier' => $supplier,
        ]);
    }

    /**
     * Update an existing supplier record from POS.
     */
    public function updateSupplier(Request $request, Supplier $supplier): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'city' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $supplier->update([
            'name' => trim($validated['name']),
            'contact_person' => ! empty($validated['contact_person']) ? trim($validated['contact_person']) : null,
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'city' => ! empty($validated['city']) ? trim($validated['city']) : null,
            'address' => ! empty($validated['address']) ? trim($validated['address']) : null,
            'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Data suplier \"{$supplier->name}\" berhasil diperbarui.",
            'supplier' => $supplier->fresh(),
        ]);
    }

    /**
     * Delete a supplier record from POS.
     */
    public function destroySupplier(Supplier $supplier): JsonResponse
    {
        $name = $supplier->name;
        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => "Suplier \"{$name}\" berhasil dihapus.",
        ]);
    }

    /**
     * Build daily store closing recap from POS orders, cash flows, and partial withdrawals.
     *
     * @return array<string, mixed>
     */
    protected function buildStoreClosingRecap(string $dateStr, ?User $user): array
    {
        $ordersQuery = Order::where(function ($q) {
            $q->where('order_number', 'like', 'POS-%')->orWhere('payment_details->source', 'pos');
        })
            ->where('payment_status', 'paid')
            ->whereDate('created_at', $dateStr)
            ->with('items');

        if ($user) {
            $ordersQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('payment_details->cashier_id', $user->id);
            });
        }

        $orders = $ordersQuery->get();
        $totalTransactions = $orders->count();
        $itemsSold = (int) $orders->sum(fn (Order $o) => $o->items->sum('quantity'));
        $netSales = (float) $orders->sum('total_amount');
        $totalDiscount = (float) $orders->sum('discount_amount');
        $grossSales = $netSales + $totalDiscount;

        $paymentLabels = [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'debit' => 'Kartu Debit/EDC',
        ];

        $paymentBreakdownMap = [];
        $cashSales = 0.0;
        $nonCashSales = 0.0;

        foreach ($orders as $order) {
            $split = $order->getCashAndNonCashAmounts();
            if ($split['cash'] > 0) {
                $cashSales += $split['cash'];
                if (! isset($paymentBreakdownMap['cash'])) {
                    $paymentBreakdownMap['cash'] = [
                        'method' => 'cash',
                        'label' => $paymentLabels['cash'],
                        'count' => 0,
                        'total' => 0.0,
                    ];
                }
                $paymentBreakdownMap['cash']['count']++;
                $paymentBreakdownMap['cash']['total'] += $split['cash'];
            }
            if ($split['non_cash'] > 0) {
                $ncKey = (string) ($split['non_cash_method'] ?: 'qris');
                $nonCashSales += $split['non_cash'];
                if (! isset($paymentBreakdownMap[$ncKey])) {
                    $paymentBreakdownMap[$ncKey] = [
                        'method' => $ncKey,
                        'label' => $paymentLabels[$ncKey] ?? ucfirst(str_replace('_', ' ', $ncKey)),
                        'count' => 0,
                        'total' => 0.0,
                    ];
                }
                $paymentBreakdownMap[$ncKey]['count']++;
                $paymentBreakdownMap[$ncKey]['total'] += $split['non_cash'];
            }
        }

        $paymentBreakdown = array_values($paymentBreakdownMap);

        $cashInQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'in')->where('payment_method', PosCashFlow::PAYMENT_TUNAI);
        $cashOutQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', '!=', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $nonCashOutQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_REKENING);
        $cashTakenQuery = PosCashFlow::posOnly()->whereDate('recorded_at', $dateStr)->where('type', 'out')->where('payment_method', PosCashFlow::PAYMENT_TUNAI)->where('category', PosCashFlow::CATEGORY_CASH_WITHDRAWAL);
        $exchangeQuery = PosMoneyExchange::whereDate('exchanged_at', $dateStr);

        if ($user) {
            $cashInQuery->where('user_id', $user->id);
            $cashOutQuery->where('user_id', $user->id);
            $nonCashOutQuery->where('user_id', $user->id);
            $cashTakenQuery->where('user_id', $user->id);
            $exchangeQuery->where('user_id', $user->id);
        }

        $cashIn = (float) $cashInQuery->sum('amount');
        $cashOut = (float) $cashOutQuery->sum('amount');
        $nonCashOut = (float) $nonCashOutQuery->sum('amount');
        $cashTaken = (float) $cashTakenQuery->sum('amount');
        $exchangeNet = (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_QRIS_TO_TUNAI)->sum('amount')
            - (float) (clone $exchangeQuery)->where('direction', PosMoneyExchange::DIRECTION_TUNAI_TO_QRIS)->sum('amount');

        $expectedCash = $cashSales + $cashIn - $cashOut - $cashTaken + $exchangeNet;
        $expectedNonCash = max(0.0, $nonCashSales - $exchangeNet + $cashTaken);

        return [
            'closing_date' => $dateStr,
            'date_label' => Carbon::parse($dateStr)->translatedFormat('d F Y'),
            'total_transactions' => $totalTransactions,
            'items_sold' => $itemsSold,
            'gross_sales' => $grossSales,
            'total_discount' => $totalDiscount,
            'net_sales' => $netSales,
            'system_cash_sales' => $cashSales,
            'system_non_cash_sales' => $nonCashSales,
            'system_cash_in' => $cashIn,
            'system_cash_out' => $cashOut,
            'system_non_cash_out' => $nonCashOut,
            'system_cash_taken' => $cashTaken,
            'exchange_net' => $exchangeNet,
            'system_expected_cash' => $expectedCash,
            'system_expected_non_cash' => $expectedNonCash,
            'payment_breakdown' => $paymentBreakdown,
        ];
    }

    /**
     * Get daily store closing recap & history.
     */
    public function getStoreClosingSummary(Request $request): JsonResponse
    {
        $dateStr = $request->input('date') ?: now()->format('Y-m-d');
        try {
            $dateStr = Carbon::parse($dateStr)->format('Y-m-d');
        } catch (\Exception $e) {
            $dateStr = now()->format('Y-m-d');
        }

        $user = auth()->user();
        $recap = $this->buildStoreClosingRecap($dateStr, $user);

        $closingsQuery = PosStoreClosing::with('user')->latest('closed_at')->latest('id');
        if ($user) {
            $closingsQuery->where('user_id', $user->id);
        }

        $history = $closingsQuery->take(20)->get()->map(fn (PosStoreClosing $c) => [
            'id' => $c->id,
            'closing_date' => $c->closing_date->format('Y-m-d'),
            'closing_date_label' => $c->closing_date->translatedFormat('d M Y'),
            'closed_at' => $c->closed_at?->format('d/m/Y H:i') ?? $c->created_at->format('d/m/Y H:i'),
            'user_name' => $c->user?->name ?? 'Kasir',
            'total_transactions' => (int) $c->total_transactions,
            'items_sold' => (int) $c->items_sold,
            'net_sales' => (float) $c->net_sales,
            'system_cash_sales' => (float) $c->system_cash_sales,
            'system_non_cash_sales' => (float) $c->system_non_cash_sales,
            'system_cash_out' => (float) $c->system_cash_out,
            'system_non_cash_out' => (float) $c->system_non_cash_out,
            'system_cash_taken' => (float) $c->system_cash_taken,
            'system_expected_cash' => (float) $c->system_expected_cash,
            'system_expected_non_cash' => (float) $c->system_expected_non_cash,
            'actual_cash' => (float) $c->actual_cash,
            'actual_non_cash' => (float) $c->actual_non_cash,
            'cash_difference' => (float) $c->cash_difference,
            'non_cash_difference' => (float) $c->non_cash_difference,
            'payment_breakdown' => $c->payment_breakdown ?? [],
            'notes' => $c->notes,
        ])->values();

        return response()->json([
            'success' => true,
            'recap' => $recap,
            'history' => $history,
        ]);
    }

    /**
     * Save daily store closing recap with cash & non-cash reconciliation.
     */
    public function storeStoreClosing(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'closing_date' => 'nullable|date',
            'actual_cash' => 'required|numeric|min:0',
            'actual_non_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $dateStr = ! empty($validated['closing_date'])
            ? Carbon::parse($validated['closing_date'])->format('Y-m-d')
            : now()->format('Y-m-d');

        $user = auth()->user();
        $recap = $this->buildStoreClosingRecap($dateStr, $user);

        $actualCash = (float) $validated['actual_cash'];
        $actualNonCash = (float) $validated['actual_non_cash'];
        $cashDiff = $actualCash - (float) $recap['system_expected_cash'];
        $nonCashDiff = $actualNonCash - (float) $recap['system_expected_non_cash'];

        $closing = PosStoreClosing::create([
            'user_id' => auth()->id(),
            'closing_date' => $dateStr,
            'total_transactions' => $recap['total_transactions'],
            'items_sold' => $recap['items_sold'],
            'gross_sales' => $recap['gross_sales'],
            'total_discount' => $recap['total_discount'],
            'net_sales' => $recap['net_sales'],
            'system_cash_sales' => $recap['system_cash_sales'],
            'system_non_cash_sales' => $recap['system_non_cash_sales'],
            'system_cash_out' => $recap['system_cash_out'],
            'system_non_cash_out' => $recap['system_non_cash_out'],
            'system_cash_taken' => $recap['system_cash_taken'],
            'system_expected_cash' => $recap['system_expected_cash'],
            'system_expected_non_cash' => $recap['system_expected_non_cash'],
            'actual_cash' => $actualCash,
            'actual_non_cash' => $actualNonCash,
            'cash_difference' => $cashDiff,
            'non_cash_difference' => $nonCashDiff,
            'payment_breakdown' => $recap['payment_breakdown'],
            'notes' => ! empty($validated['notes']) ? trim($validated['notes']) : null,
            'closed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekap Tutup Toko berhasil disimpan.',
            'closing' => [
                'id' => $closing->id,
                'closing_date' => $closing->closing_date->format('Y-m-d'),
                'closing_date_label' => $closing->closing_date->translatedFormat('d M Y'),
                'closed_at' => $closing->closed_at?->format('d/m/Y H:i'),
                'user_name' => $user?->name ?? 'Kasir',
                'total_transactions' => (int) $closing->total_transactions,
                'items_sold' => (int) $closing->items_sold,
                'net_sales' => (float) $closing->net_sales,
                'system_cash_sales' => (float) $closing->system_cash_sales,
                'system_non_cash_sales' => (float) $closing->system_non_cash_sales,
                'system_cash_out' => (float) $closing->system_cash_out,
                'system_non_cash_out' => (float) $closing->system_non_cash_out,
                'system_cash_taken' => (float) $closing->system_cash_taken,
                'system_expected_cash' => (float) $closing->system_expected_cash,
                'system_expected_non_cash' => (float) $closing->system_expected_non_cash,
                'actual_cash' => (float) $closing->actual_cash,
                'actual_non_cash' => (float) $closing->actual_non_cash,
                'cash_difference' => (float) $closing->cash_difference,
                'non_cash_difference' => (float) $closing->non_cash_difference,
                'payment_breakdown' => $closing->payment_breakdown ?? [],
                'notes' => $closing->notes,
            ],
        ]);
    }

    /**
     * Delete a store closing record (Khusus Owner).
     */
    public function destroyStoreClosing(int $id, Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isOwner()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Owner yang dapat menghapus riwayat Tutup Toko.',
            ], 403);
        }

        PosStoreClosing::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat Tutup Toko berhasil dihapus.',
        ]);
    }
}
