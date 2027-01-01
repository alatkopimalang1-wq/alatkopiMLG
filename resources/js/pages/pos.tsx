import React, { useState, useMemo, useEffect, useRef, useDeferredValue } from 'react';
import { Head, Link } from '@inertiajs/react';
import { formatVariantLabel } from '@/lib/variant-utils';
import {
    Search,
    ShoppingCart,
    Truck,
    MapPin,
    Plus,
    Minus,
    Trash2,
    Printer,
    Smartphone,
    CreditCard,
    QrCode,
    Banknote,
    Building2,
    RotateCcw,
    RefreshCw,
    X,
    Check,
    ChevronLeft,
    ChevronRight,
    ArrowLeft,
    Clock,
    Percent,
    SlidersHorizontal,
    Tag,
    Share2,
    Receipt,
    ShieldCheck,
    CheckCircle2,
    Coffee,
    Store,
    User,
    Calendar,
    TrendingUp,
    TrendingDown,
    DollarSign,
    Save,
    Settings,
    FileText,
    Wallet,
    ArrowUpRight,
    ArrowDownLeft,
    AlertCircle,
    BarChart3,
    ChevronDown,
    Eye,
    Menu,
    Package,
    LogOut,
    Sparkles,
    Copy,
    ExternalLink,
    Download,
    Sun,
    Moon,
    Monitor,
    Wifi,
    WifiOff,
    Upload,
    Database,
    Cloud,
    CloudOff,
    FileSpreadsheet,
    HardDrive,
    Users,
    UserPlus,
    Shield,
    MoreVertical,
    PieChart,
    Calculator,
    PlusCircle,
    Pencil,
    LayoutGrid,
    Columns,
    Lock,
    Barcode,
} from 'lucide-react';
import { useAppearance } from '@/hooks/use-appearance';
import { useIsMobile } from '@/hooks/use-mobile';
import {
    ReceiptData,
    PaperWidth,
    SalesReportData,
    ProfitLossReportData,
    PreBillData,
    BluetoothPrinterDevice,
    UsbPrinterDevice,
    WindowsPrinterItem,
    formatRp,
    printThermalWeb,
    printThermalBluetooth,
    printThermalUsbDirect,
    printSalesReportThermalWeb,
    printProfitLossThermalWeb,
    generateWhatsAppReceiptUrl,
    generatePreBillWhatsAppText,
    generatePreBillWhatsAppUrl,
    printPreBillThermalWeb,
    printA4InvoiceWeb,
    isAndroidNativeBluetoothAvailable,
    isWebBluetoothAvailable,
    isElectronDesktop,
    isWebUsbAvailable,
    getSavedBluetoothPrinter,
    getSavedUsbPrinter,
    scanAndConnectUsbPrinter,
    reconnectSavedUsbPrinter,
    disconnectUsbPrinter,
    getAvailableWindowsPrinters,
    getAndroidBluetoothDevices,
    startAndroidBluetoothScan,
    stopAndroidBluetoothScan,
    connectAndroidBluetoothPrinter,
    disconnectBluetoothPrinter,
    openAndroidBluetoothSettings,
    scanAndConnectWebBluetoothPrinter,
    generateRawBtPrintUrl,
} from '@/lib/thermal-printer';
import { ThermalReceiptPreview } from '@/components/pos/thermal-receipt-preview';
import { ProductCard } from '@/components/pos/product-card';
import { VariantPickerModal } from '@/components/pos/modals/variant-picker-modal';
import { HoldOrderModal } from '@/components/pos/modals/hold-order-modal';
import { SharePreBillModal } from '@/components/pos/modals/share-pre-bill-modal';
import { prefetchPosCustomers } from '@/components/pos/customer-search-select';
import { CartDiscountModal } from '@/components/pos/modals/cart-discount-modal';
import { ItemDiscountModal } from '@/components/pos/modals/item-discount-modal';
import { TempPriceModal } from '@/components/pos/modals/temp-price-modal';
import { OfflineSyncModal } from '@/components/pos/modals/offline-sync-modal';
import { PrinterModal } from '@/components/pos/modals/printer-modal';
import { ManualOrderModal } from '@/components/pos/modals/manual-order-modal';
import { BluetoothScannerModal } from '@/components/pos/modals/bluetooth-scanner-modal';
import { RefundModal } from '@/components/pos/modals/refund-modal';
import {
    MoneyExchangeModal,
    PosMoneyExchangeItem,
} from '@/components/pos/modals/money-exchange-modal';
import { ReceiptModal } from '@/components/pos/modals/receipt-modal';
import { CheckoutModal } from '@/components/pos/modals/checkout-modal';
import { CybrModal } from '@/components/pos/modals/cybr-modal';
import { MobileCartDrawer } from '@/components/pos/modals/mobile-cart-drawer';
import { BarcodeScannerWidget } from '@/components/pos/barcode-scanner-widget';
import { QueueTab } from '@/components/pos/tabs/queue-tab';
import { TransactionsTab } from '@/components/pos/tabs/transactions-tab';
import { InventoryTab } from '@/components/pos/tabs/inventory-tab';
import { WarrantyTab } from '@/components/pos/tabs/warranty-tab';
import { CustomersTab } from '@/components/pos/tabs/customers-tab';
import { SuppliersTab } from '@/components/pos/tabs/suppliers-tab';
import { CashFlowTab } from '@/components/pos/tabs/cash-flow-tab';
import { StoreClosingTab } from '@/components/pos/tabs/store-closing-tab';
import { ReportsTab } from '@/components/pos/tabs/reports-tab';
import { CashWithdrawalModal } from '@/components/pos/modals/cash-withdrawal-modal';
import { ProfitLossTab } from '@/components/pos/tabs/profit-loss-tab';
import { SettingsTab } from '@/components/pos/tabs/settings-tab';

interface ProductVariant {
    id: number;
    label: string;
    price: number;
    original_price: number | null;
    cost_price?: number | null;
    weight_grams: number;
    sku: string | null;
    stock_status: string;
}

interface Product {
    id: number;
    name: string;
    slug: string;
    series: string | null;
    series_label?: string | null;
    series_badge_color?: string | null;
    category_ids: number[];
    image: string;
    min_price: number;
    max_price: number;
    stock?: number;
    stock_status: string;
    is_preorder?: boolean;
    warranty?: string | null;
    has_warranty?: boolean;
    is_out_of_stock: boolean;
    variants: ProductVariant[];
}

interface Category {
    id: number;
    name: string;
    slug: string;
    icon: string | null;
    parent_id?: number | null;
    child_ids?: number[];
}

interface PosRecentOrder {
    id: number;
    order_number: string;
    customer_name: string;
    customer_phone?: string;
    customer_address?: string;
    shipping_cost?: number;
    shipping_courier?: string;
    shipping_service?: string;
    total_amount: number;
    subtotal: number;
    payment_method: string;
    payment_method_label: string;
    payment_status?: string;
    payment_status_label?: string;
    status?: string;
    status_label?: string;
    refunded_at?: string;
    refund_reason?: string;
    refunded_by_name?: string;
    refund_amount?: number;
    created_at: string;
    items_count: number;
    items: Array<{
        product_name: string;
        variant_label: string;
        price: number;
        quantity: number;
        subtotal: number;
    }>;
    payment_details?: any;
}

interface PrinterSettings {
    paper_width: PaperWidth;
    store_name: string;
    tagline?: string;
    address?: string;
    phone?: string;
    instagram?: string;
    receipt_footer?: string;
    auto_print: boolean;
    printer_name?: string;
    printer_driver?: string;
    receipt_columns?: number;
    receipt_columns_58mm?: number;
    receipt_columns_80mm?: number;
    custom_paper_width_mm?: number;
    custom_printable_width_mm?: number;
    custom_receipt_columns?: number;
    max_item_name_length?: number;
    margin_horizontal?: string;
    margin_feed_lines?: number;
    copies?: number;
    show_logo?: boolean;
    formatting?: string;
    open_cash_drawer?: boolean;
    line_display?: string;
    is_cashier_printer?: boolean;
    font_family?: 'monospace' | 'courier' | 'sans-serif' | 'consolas' | 'roboto-mono';
    font_size?: 'compact' | 'normal' | 'large';
    font_weight?: 'normal' | 'bold';
    usb_printer_name?: string;
    usb_device_name?: string;
    usb_vendor_id?: number;
    usb_product_id?: number;
    usb_serial_number?: string;
    connection_type?: 'usb' | 'bluetooth' | 'system' | 'usb_direct';
}

interface PosLayoutSettings {
    grid_density?: 'compact' | 'normal' | 'comfortable';
    grid_columns?: 'auto' | 2 | 3 | 4 | 5 | 6;
}

interface PaymentSettings {
    enable_cash: boolean;
    enable_qris: boolean;
    enable_debit: boolean;
    enable_bank_transfer: boolean;
    qris_instructions?: string;
    qris_image_url?: string | null;
    bank_info?: string;
}

interface PosCashFlowItem {
    id: number;
    type: 'in' | 'out';
    category: string;
    category_label: string;
    amount: number;
    description: string;
    user_name: string;
    recorded_at: string;
    date: string;
}

const defaultPrinterSettings: PrinterSettings = {
    paper_width: '80mm',
    store_name: 'Alat Kopi Malang',
    tagline: 'Menyentuh Hati, Merangkai Cerita',
    address: 'Ruko Tlogomas Square Kav.34 Lowokwaru Kota Malang',
    phone: '0821-3209-5241',
    instagram: '@alat_kopi_malang',
    receipt_footer:
        'Terima kasih atas kunjungan Anda!\nFreshly Roasted with Heart.',
    auto_print: false,
    printer_name: 'POS80 Printer',
    printer_driver: 'POS80 Printer | WINDOWS',
    receipt_columns: 46,
    receipt_columns_58mm: 32,
    receipt_columns_80mm: 46,
    custom_paper_width_mm: 80,
    custom_printable_width_mm: 72,
    custom_receipt_columns: 46,
    max_item_name_length: 40,
    margin_horizontal: '0mm',
    margin_feed_lines: 4,
    font_size: 'normal',
    copies: 1,
    show_logo: true,
    formatting: 'formatted',
    open_cash_drawer: true,
    line_display: 'none',
    is_cashier_printer: true,
    font_family: 'sans-serif',
    font_size: 'normal',
    font_weight: 'bold',
    connection_type: 'usb',
    usb_printer_name: 'POS80 Printer',
};

const defaultLayoutSettings: PosLayoutSettings = {
    grid_density: 'normal',
    grid_columns: 'auto',
};

const defaultPaymentSettings: PaymentSettings = {
    enable_cash: true,
    enable_qris: true,
    enable_debit: true,
    enable_bank_transfer: true,
    qris_instructions: '',
    qris_image_url: null,
    bank_info: '',
};

interface CashDrawerState {
    cash_sales: number;
    total_in: number;
    total_out: number;
    net_cash: number;
    period_title?: string;
}

const defaultCashDrawer: CashDrawerState = {
    cash_sales: 0,
    total_in: 0,
    total_out: 0,
    net_cash: 0,
};

interface PosHeldOrderItem {
    id: number;
    queue_number?: string;
    customer_name: string;
    customer_phone?: string;
    customer_address?: string;
    shipping_cost?: number;
    shipping_courier?: string;
    notes?: string;
    items: Array<{
        product_id: number;
        product_name: string;
        variant_id: number;
        variant_label: string;
        price: number;
        quantity: number;
        image?: string;
        discount_type?: 'percent' | 'fixed';
        discount_value?: number;
        discount_amount?: number;
    }>;
    items_count: number;
    subtotal: number;
    discount_amount: number;
    total_amount: number;
    held_at: string;
    cashier_name?: string;
}

export interface PosStaffMember {
    id: number;
    name: string;
    email: string;
    role: string;
    phone?: string | null;
    created_at?: string;
}

interface PosProps {
    products?: Product[];
    categories?: Category[];
    recentOrders?: PosRecentOrder[];
    heldOrders?: PosHeldOrderItem[];
    queueOrders?: PosHeldOrderItem[];
    cashier?: {
        id: number;
        name: string;
        email: string;
        role?: string;
        is_owner?: boolean;
        is_admin?: boolean;
        is_staff_restricted?: boolean;
        can_view_profit_loss?: boolean;
    };
    staffList?: PosStaffMember[];
    settings?: {
        printer?: PrinterSettings;
        payments?: PaymentSettings;
        layout?: PosLayoutSettings;
    };
    todayCashDrawer?: {
        cash_sales: number;
        total_in: number;
        total_out: number;
        net_cash: number;
    };
    printerSettings?: PrinterSettings;
    paymentSettings?: PaymentSettings;
    layoutSettings?: PosLayoutSettings;
    byobSettings?: ByobSettings;
    cashDrawerToday?: {
        cash_sales: number;
        total_in: number;
        total_out: number;
        net_cash: number;
    };
}

export interface ByobBean {
    product_id?: number | null;
    name: string;
    origin?: string;
    process?: string;
    price_per_10g: number;
    cost_price_per_10g?: number | null;
    tasting_notes?: string;
    is_active?: boolean;
}

export interface ByobVariant {
    id?: number;
    label: string;
    weight_grams: number;
    price?: number;
    discount_type?: 'percentage' | 'fixed';
    discount_value?: number;
    is_default?: boolean;
}

export interface ByobSettings {
    hero_title?: string;
    studio_title?: string;
    default_ratio?: number;
    byob_beans?: ByobBean[];
    byob_variants?: ByobVariant[];
}

interface CartItem {
    id: string; // unique item id: productId-variantId or manual-timestamp
    product_id: number;
    product_name: string;
    variant_id: number;
    variant_label: string;
    price: number;
    original_price?: number;
    quantity: number;
    image: string;
    cost_price?: number;
    notes?: string;
    is_manual?: boolean;
    is_dp?: boolean;
    dp_type?: 'percent' | 'nominal';
    dp_value?: number;
    warranty?: string | null;
    has_warranty?: boolean;
    serial_numbers?: string[];
    dp_percent?: number;
    dp_total_order?: number;
    dp_remaining?: number;
    dp_unit_price?: number;
    dp_unit_cost?: number;
    dp_qty?: number;
    dp_base_variant?: string;
    discount_type?: 'fixed' | 'percent';
    discount_value?: number;
    discount_amount?: number;
}

type PosActiveTab =
    | 'cashier'
    | 'transactions'
    | 'queue'
    | 'inventory'
    | 'warranty'
    | 'customers'
    | 'suppliers'
    | 'cash_flow'
    | 'reports'
    | 'profit_loss'
    | 'settings';

/**
 * Return date string in YYYY-MM-DD according to local client timezone (e.g. Asia/Jakarta).
 * Avoids the UTC offset bug where toISOString() yields yesterday's date during early morning hours (00:00 - 06:59 WIB).
 */
function getLocalDateString(date: Date = new Date()): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Return month string in YYYY-MM according to local client timezone.
 */
function getLocalMonthString(date: Date = new Date()): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    return `${year}-${month}`;
}

// Storage keys to persist cart state across page reload
const POS_CART_STORAGE_KEY = 'sanubari_pos_cart';
const POS_DISCOUNT_TYPE_STORAGE_KEY = 'sanubari_pos_cart_discount_type';
const POS_DISCOUNT_VALUE_STORAGE_KEY = 'sanubari_pos_cart_discount_value';
const POS_CUSTOMER_NAME_STORAGE_KEY = 'sanubari_pos_customer_name';
const POS_CUSTOMER_PHONE_STORAGE_KEY = 'sanubari_pos_customer_phone';
const POS_IS_DELIVERY_STORAGE_KEY = 'sanubari_pos_is_delivery';
const POS_SHIPPING_COST_STORAGE_KEY = 'sanubari_pos_shipping_cost';
const POS_SHIPPING_COURIER_STORAGE_KEY = 'sanubari_pos_shipping_courier';
const POS_CUSTOMER_ADDRESS_STORAGE_KEY = 'sanubari_pos_customer_address';
const POS_OFFLINE_ORDERS_STORAGE_KEY = 'sanubari_pos_offline_orders';
const POS_MANUAL_OFFLINE_STORAGE_KEY = 'sanubari_pos_manual_offline';
const POS_CACHED_CATALOG_STORAGE_KEY = 'sanubari_pos_cached_catalog_v9';
const POS_DEVICE_PRINTER_STORAGE_KEY = 'sanubari_pos_device_printer_v1';

export const normalizePosProduct = (p: any): Product => {
    const isPreorder = Boolean(p.is_preorder || p.stock_status === 'pre_order');
    const isPreorderOut = isPreorder && p.stock_status === 'out_of_stock';

    const variants = Array.isArray(p.variants)
        ? p.variants.map((v: any) => {
              const vStock = Number(v.stock ?? 0);
              return {
                  ...v,
                  price: Number(v.price) || 0,
                  cost_price:
                      v.cost_price !== null && v.cost_price !== undefined
                          ? Number(v.cost_price) || 0
                          : 0,
                  stock: vStock,
                  stock_status: isPreorder
                      ? v.stock_status === 'out_of_stock'
                          ? 'out_of_stock'
                          : 'pre_order'
                      : vStock > 0
                        ? 'in_stock'
                        : 'out_of_stock',
              };
          })
        : [];
    const minPrice =
        Number(p.min_price) > 0
            ? Number(p.min_price)
            : variants.length > 0
              ? Math.min(...variants.map((v: any) => Number(v.price) || 0))
              : Number(p.price) || 0;

    const maxPrice =
        Number(p.max_price) > 0
            ? Number(p.max_price)
            : variants.length > 0
              ? Math.max(...variants.map((v: any) => Number(v.price) || 0))
              : minPrice;

    const totalStock =
        variants.length > 0
            ? variants.reduce((acc: number, v: any) => acc + (Number(v.stock) || 0), 0)
            : Number(p.stock ?? 0);

    const isCybr =
        p.slug === 'byob' ||
        p.series === 'cybr' ||
        p.series === 'custom-blend' ||
        (typeof p.name === 'string' && p.name.toLowerCase().includes('c.y.b.r'));

    let img = isCybr ? '/brand/cybr-custom-blend.jpg' : p.image;
    if (!img || img === '/images/products/packaging-standing-pouch.png') {
        img = '/brand/logo-circle.png';
    }

    return {
        ...p,
        min_price: minPrice,
        max_price: maxPrice,
        is_preorder: isPreorder,
        stock: totalStock,
        stock_status: isPreorder
            ? isPreorderOut
                ? 'out_of_stock'
                : 'pre_order'
            : totalStock > 0
              ? 'in_stock'
              : 'out_of_stock',
        is_out_of_stock: isPreorder ? isPreorderOut : totalStock <= 0,
        image: img,
        category_ids: Array.isArray(p.category_ids)
            ? p.category_ids
            : p.category_id
              ? [p.category_id]
              : [],
        variants,
    };
};

/**
 * Pre-cache product images into Service Worker / Browser Cache API
 * so that they load instantaneously without downloading again on app restart.
 */
let isPrecachingImages = false;
const precachedImageUrls = new Set<string>();

export const precacheProductImages = async (productList: Product[]) => {
    if (typeof window === 'undefined' || !('caches' in window) || isPrecachingImages) return;
    isPrecachingImages = true;

    const run = async () => {
        try {
            const cache = await caches.open('sanubari-pos-images-v1');
            const cachedKeys = await cache.keys();
            const cachedPathSet = new Set(
                cachedKeys.map((req) => {
                    try {
                        return new URL(req.url).pathname;
                    } catch {
                        return req.url;
                    }
                }),
            );

            const urls: string[] = [];
            for (const p of productList) {
                if (
                    p.image &&
                    !p.image.endsWith('/brand/logo-circle.png') &&
                    (p.image.startsWith('/storage/') || p.image.startsWith('/')) &&
                    !precachedImageUrls.has(p.image)
                ) {
                    precachedImageUrls.add(p.image);
                    if (!cachedPathSet.has(p.image)) {
                        urls.push(p.image);
                    }
                }
            }

            if (urls.length === 0) {
                return;
            }

            // Batch in small chunks of 4 so we never starve UI rendering or network
            const batchSize = 4;
            for (let i = 0; i < urls.length; i += batchSize) {
                const batch = urls.slice(i, i + batchSize);
                await Promise.all(
                    batch.map(async (url) => {
                        try {
                            const res = await fetch(url);
                            if (res && res.status === 200) {
                                await cache.put(url, res);
                            }
                        } catch {
                            // Ignore individual image fetch failure
                        }
                    }),
                );
                await new Promise((r) => setTimeout(r, 80));
            }
        } catch {
            // Silently continue if cache API is restricted
        } finally {
            isPrecachingImages = false;
        }
    };

    const ric = (window as any).requestIdleCallback;
    if (typeof ric === 'function') {
        ric(() => {
            void run();
        }, { timeout: 2500 });
    } else {
        setTimeout(() => {
            void run();
        }, 1200);
    }
};

export interface OfflineOrderItem {
    product_id: number;
    variant_id: number;
    product_name: string;
    variant_label: string;
    quantity: number;
    price: number;
    discount_type?: 'fixed' | 'percent';
    discount_value?: number;
    discount_amount?: number;
}

export interface OfflineOrder {
    offline_id: string;
    created_at: string;
    customer_name: string;
    customer_phone: string | null;
    customer_address?: string | null;
    shipping_cost?: number;
    shipping_courier?: string | null;
    items: OfflineOrderItem[];
    payment_method: 'cash' | 'qris' | 'debit' | 'bank_transfer' | 'split';
    cash_tendered: number | null;
    cash_change?: number;
    split_cash_amount?: number;
    split_non_cash_method?: 'qris' | 'debit' | 'bank_transfer';
    discount_amount: number;
    cart_discount_type?: 'fixed' | 'percent';
    cart_discount_value?: number;
    subtotal: number;
    total_amount: number;
    notes?: string;
}

function PosContent({
    products: initialProducts = [],
    categories: initialCategories = [],
    recentOrders: initialRecentOrders = [],
    heldOrders: initialHeldOrders = [],
    queueOrders: initialQueueOrders = [],
    cashier = { id: 0, name: 'Kasir Alat Kopi Malang', email: '', role: 'kasir' },
    staffList: initialStaffList = [],
    settings: initialSettings,
    todayCashDrawer,
    printerSettings: initialPrinterSettings,
    paymentSettings: initialPaymentSettings,
    layoutSettings: initialLayoutSettings,
    cashDrawerToday: initialCashDrawerToday,
    byobSettings: initialByobSettings,
}: PosProps) {
    const resolvedPrinter: PrinterSettings = (() => {
        const baseSettings: PrinterSettings = {
            ...defaultPrinterSettings,
            ...(initialPrinterSettings || initialSettings?.printer),
        };
        try {
            if (typeof window !== 'undefined' && window.localStorage) {
                const saved = window.localStorage.getItem(POS_DEVICE_PRINTER_STORAGE_KEY);
                if (saved) {
                    const parsed = JSON.parse(saved);
                    if (parsed && typeof parsed === 'object') {
                        return {
                            ...baseSettings,
                            ...parsed,
                        };
                    }
                }
            }
        } catch (e) {
            console.error('Gagal membaca pengaturan printer perangkat:', e);
        }
        return baseSettings;
    })();
    const resolvedPayment =
        initialPaymentSettings ||
        initialSettings?.payments ||
        defaultPaymentSettings;
    const resolvedDrawer: CashDrawerState = (initialCashDrawerToday ||
        todayCashDrawer ||
        defaultCashDrawer) as CashDrawerState;

    // --- DETEKSI PERANGKAT MOBILE POS (APK / SMARTPHONE / TABLET) ---
    const isMobileViewport = useIsMobile();
    const [isMobileDevice, setIsMobileDevice] = useState(false);

    useEffect(() => {
        const checkIsMobile = () => {
            const isTouchOrMobileUa =
                typeof navigator !== 'undefined' &&
                /Android|iPhone|iPad|iPod|Mobile|webOS|BlackBerry|IEMobile|Opera Mini|wv|SanubariPOS-Android/i.test(
                    navigator.userAgent || '',
                );
            const isMobileScreen = window.innerWidth < 1024;
            setIsMobileDevice(
                !isElectronDesktop() &&
                    (isTouchOrMobileUa ||
                        isMobileScreen ||
                        isAndroidNativeBluetoothAvailable()),
            );
        };
        checkIsMobile();
        window.addEventListener('resize', checkIsMobile);
        return () => window.removeEventListener('resize', checkIsMobile);
    }, []);

    const isMobilePos = isMobileViewport || isMobileDevice;

    // --- MODAL MENGATUR PRINTER & MARGIN STRUK ---
    const [isPrinterModalOpen, setIsPrinterModalOpen] = useState(false);

    // --- OWNER & PERMISSION CHECKS (HANYA MUNCUL PADA AKUN OWNER / ADMIN) ---
    const isOwner = Boolean(cashier.is_owner || cashier.role === 'owner');
    const isAdmin = Boolean(
        cashier.is_admin || cashier.role === 'admin' || cashier.id === 1,
    );
    const isStaffRestricted = Boolean(
        cashier.is_staff_restricted ?? !isOwner,
    );
    const canAccessProfitLoss = Boolean(
        cashier.can_view_profit_loss ?? isOwner,
    );

    // --- STAFF MANAGEMENT STATE (OWNER & ADMIN ONLY) ---
    const [staff, setStaff] = useState<PosStaffMember[]>(
        initialStaffList || [],
    );
    const [staffName, setStaffName] = useState('');
    const [staffEmail, setStaffEmail] = useState('');
    const [staffPassword, setStaffPassword] = useState('');
    const [staffPasswordConfirm, setStaffPasswordConfirm] = useState('');
    const [staffRole, setStaffRole] = useState<'kasir' | 'admin' | 'owner'>(
        'kasir',
    );
    const [staffPhone, setStaffPhone] = useState('');
    const [isAddingStaff, setIsAddingStaff] = useState(false);
    const [staffFormError, setStaffFormError] = useState<string | null>(null);
    const [staffSearchQuery, setStaffSearchQuery] = useState('');
    const [deletingStaffId, setDeletingStaffId] = useState<number | null>(null);

    // --- CATALOG (AUTO-CACHED FOR INSTANT OFFLINE & ONLINE LOAD) ---
    const [products, setProducts] = useState<Product[]>(() => {
        if (typeof window !== 'undefined') {
            try {
                // Clear any legacy broken cache keys
                localStorage.removeItem('sanubari_pos_cached_catalog_v1');
                localStorage.removeItem('sanubari_pos_cached_catalog_v2');
                localStorage.removeItem('sanubari_pos_cached_catalog_v3');
                localStorage.removeItem('sanubari_pos_cached_catalog_v4');
                localStorage.removeItem('sanubari_pos_cached_catalog_v5');
                localStorage.removeItem('sanubari_pos_cached_catalog_v6');
                localStorage.removeItem('sanubari_pos_cached_catalog_v7');
                localStorage.removeItem('sanubari_pos_cached_catalog_v8');

                // 1. FASTEST PATH: Read from persistent local cache for instant 0ms load
                const cached = localStorage.getItem(
                    POS_CACHED_CATALOG_STORAGE_KEY,
                );
                if (cached) {
                    const parsed = JSON.parse(cached);
                    if (
                        Array.isArray(parsed?.products) &&
                        parsed.products.length > 0
                    ) {
                        return parsed.products.map(normalizePosProduct);
                    }
                }

                // 2. Fallback: Server props on fresh installs
                if (Array.isArray(initialProducts) && initialProducts.length > 0) {
                    return initialProducts.map(normalizePosProduct);
                }
            } catch (e) {
                console.error('Failed reading cached catalog:', e);
            }
        }
        return Array.isArray(initialProducts) ? initialProducts.map(normalizePosProduct) : [];
    });

    const [categories, setCategories] = useState<Category[]>(() => {
        if (typeof window !== 'undefined') {
            try {
                const cached = localStorage.getItem(
                    POS_CACHED_CATALOG_STORAGE_KEY,
                );
                if (cached) {
                    const parsed = JSON.parse(cached);
                    if (
                        Array.isArray(parsed?.categories) &&
                        parsed.categories.length > 0
                    ) {
                        return parsed.categories;
                    }
                }

                if (Array.isArray(initialCategories) && initialCategories.length > 0) {
                    return initialCategories;
                }
            } catch (e) {
                console.error('Failed reading cached categories:', e);
            }
        }
        return Array.isArray(initialCategories)
            ? initialCategories
            : (initialCategories && typeof initialCategories === 'object'
                ? Object.values(initialCategories)
                : []);
    });

    // Background sync from server props: only update if data actually changed
    useEffect(() => {
        if (Array.isArray(initialProducts) && initialProducts.length > 0) {
            const normalized = initialProducts.map(normalizePosProduct);
            setProducts((prev) => {
                if (JSON.stringify(prev) === JSON.stringify(normalized)) {
                    return prev;
                }
                return normalized;
            });
            precacheProductImages(normalized);
        }
    }, [initialProducts]);

    useEffect(() => {
        if (Array.isArray(initialCategories) && initialCategories.length > 0) {
            setCategories((prev) => {
                if (JSON.stringify(prev) === JSON.stringify(initialCategories)) {
                    return prev;
                }
                return initialCategories;
            });
        }
    }, [initialCategories]);

    // Pre-cache images & customer list on initial mount so first modal open has zero layout jump
    useEffect(() => {
        if (products.length > 0) {
            precacheProductImages(products);
        }
        const t = setTimeout(() => {
            void prefetchPosCustomers();
        }, 800);
        return () => clearTimeout(t);
    }, []);

    // Auto-cache catalog when updated or loaded (deferred so it never blocks UI clicks/scroll)
    useEffect(() => {
        if (typeof window === 'undefined') return;
        if (products.length > 0 || categories.length > 0) {
            const writeCache = () => {
                try {
                    localStorage.setItem(
                        POS_CACHED_CATALOG_STORAGE_KEY,
                        JSON.stringify({
                            products,
                            categories,
                            updated_at: new Date().toISOString(),
                        }),
                    );
                } catch (e) {
                    console.error('Failed to cache catalog:', e);
                }
            };
            const ric = (window as any).requestIdleCallback;
            if (typeof ric === 'function') {
                const id = ric(writeCache, { timeout: 1500 });
                return () => (window as any).cancelIdleCallback?.(id);
            }
            const t = setTimeout(writeCache, 150);
            return () => clearTimeout(t);
        }
    }, [products, categories]);

    // Silent background revalidation from /pos/catalog (Stale-While-Revalidate)
    useEffect(() => {
        if (typeof window === 'undefined') return;
        let isMounted = true;
        const revalidateCatalog = async () => {
            try {
                const res = await fetch('/pos/catalog', {
                    headers: { Accept: 'application/json' },
                });
                if (res.ok) {
                    const data = await res.json();
                    if (
                        isMounted &&
                        Array.isArray(data.products) &&
                        data.products.length > 0
                    ) {
                        const normalized = data.products.map(normalizePosProduct);
                        setProducts((prev) => {
                            if (JSON.stringify(prev) === JSON.stringify(normalized)) {
                                return prev;
                            }
                            return normalized;
                        });
                        if (
                            Array.isArray(data.categories) &&
                            data.categories.length > 0
                        ) {
                            setCategories((prev) => {
                                if (JSON.stringify(prev) === JSON.stringify(data.categories)) {
                                    return prev;
                                }
                                return data.categories;
                            });
                        }
                        precacheProductImages(normalized);
                    }
                }
            } catch {
                // Offline or background network issue, keep cached data
            }
        };

        const hasInitial = Array.isArray(initialProducts) && initialProducts.length > 0;
        const timer = !hasInitial ? setTimeout(revalidateCatalog, 1500) : null;
        const interval = setInterval(revalidateCatalog, 60000);
        return () => {
            isMounted = false;
            if (timer !== null) clearTimeout(timer);
            clearInterval(interval);
        };
    }, []);

    // --- MODE OFFLINE & AUTO-SYNC STATE ---
    const [isOnline, setIsOnline] = useState<boolean>(() => {
        if (typeof navigator !== 'undefined') {
            return navigator.onLine;
        }
        return true;
    });
    const [manualOffline, setManualOffline] = useState<boolean>(() => {
        if (typeof window === 'undefined') return false;
        try {
            return (
                localStorage.getItem(POS_MANUAL_OFFLINE_STORAGE_KEY) === 'true'
            );
        } catch {
            return false;
        }
    });
    const [offlineOrders, setOfflineOrders] = useState<OfflineOrder[]>(() => {
        if (typeof window === 'undefined') return [];
        try {
            const saved = localStorage.getItem(POS_OFFLINE_ORDERS_STORAGE_KEY);
            if (saved) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) {
            console.error('Gagal membaca transaksi offline:', e);
        }
        return [];
    });
    const [isOfflineModalOpen, setIsOfflineModalOpen] = useState(false);
    const [isSyncing, setIsSyncing] = useState(false);
    const [syncStatusMessage, setSyncStatusMessage] = useState<string>('');
    const [isDownloadingCatalog, setIsDownloadingCatalog] = useState(false);
    const [lastCatalogSync, setLastCatalogSync] = useState<string>(() => {
        if (typeof window === 'undefined') return '';
        try {
            const cached = localStorage.getItem(POS_CACHED_CATALOG_STORAGE_KEY);
            if (cached) {
                const parsed = JSON.parse(cached);
                return parsed.updated_at || '';
            }
        } catch {}
        return '';
    });

    const isEffectiveOffline = !isOnline || manualOffline;

    // Listen to network changes
    useEffect(() => {
        const handleOnline = () => {
            setIsOnline(true);
            showToast('Koneksi internet terhubung kembali (Online)');
        };
        const handleOffline = () => {
            setIsOnline(false);
            showToast('Koneksi terputus. Mode Offline aktif.');
        };

        window.addEventListener('online', handleOnline);
        window.addEventListener('offline', handleOffline);

        return () => {
            window.removeEventListener('online', handleOnline);
            window.removeEventListener('offline', handleOffline);
        };
    }, []);

    // Save offline orders to localStorage
    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (offlineOrders.length > 0) {
                localStorage.setItem(
                    POS_OFFLINE_ORDERS_STORAGE_KEY,
                    JSON.stringify(offlineOrders),
                );
            } else {
                localStorage.removeItem(POS_OFFLINE_ORDERS_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan offlineOrders ke storage:', e);
        }
    }, [offlineOrders]);

    // Save manualOffline setting to localStorage
    const toggleManualOffline = (val: boolean) => {
        setManualOffline(val);
        try {
            localStorage.setItem(
                POS_MANUAL_OFFLINE_STORAGE_KEY,
                val ? 'true' : 'false',
            );
        } catch {}
        if (val) {
            showToast('Mode Offline diaktifkan secara manual.');
        } else {
            showToast('Kembali ke Mode Online.');
        }
    };

    // --- THEME & APPEARANCE (MODE GELAP / TERANG) ---
    const { appearance, resolvedAppearance, updateAppearance } =
        useAppearance();
    const isDark = resolvedAppearance === 'dark';

    // --- TOP TABS & NAVIGATION ---
    const [activeTab, setActiveTab] = useState<PosActiveTab>(() => {
        if (typeof window !== 'undefined') {
            const params = new URLSearchParams(window.location.search);
            const tabParam = params.get('tab') as PosActiveTab;
            const validTabs: PosActiveTab[] = [
                'cashier',
                'queue',
                'transactions',
                'inventory',
                'warranty',
                'customers',
                'suppliers',
                'cash_flow',
                'reports',
                'profit_loss',
                'settings',
            ];
            if (tabParam && validTabs.includes(tabParam)) {
                if (tabParam === 'profit_loss' && !canAccessProfitLoss) {
                    return 'cashier';
                }
                return tabParam;
            }
        }
        return 'cashier';
    });

    // Sinkronisasi activeTab ke URL browser query parameter & dukung tombol Back/Forward browser
    useEffect(() => {
        if (typeof window === 'undefined') return;
        const url = new URL(window.location.href);
        const currentParam = url.searchParams.get('tab');
        const targetParam = activeTab === 'cashier' ? null : activeTab;

        if (currentParam !== targetParam) {
            if (targetParam === null) {
                url.searchParams.delete('tab');
            } else {
                url.searchParams.set('tab', targetParam);
            }
            window.history.pushState({ tab: activeTab }, '', url.toString());
        }
    }, [activeTab]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        const handlePopState = () => {
            const params = new URLSearchParams(window.location.search);
            const tabParam = (params.get('tab') as PosActiveTab) || 'cashier';
            const validTabs: PosActiveTab[] = [
                'cashier',
                'queue',
                'transactions',
                'inventory',
                'warranty',
                'customers',
                'suppliers',
                'cash_flow',
                'reports',
                'profit_loss',
                'settings',
            ];
            if (validTabs.includes(tabParam)) {
                if (tabParam === 'profit_loss' && !canAccessProfitLoss) {
                    setActiveTab('cashier');
                } else {
                    setActiveTab(tabParam);
                }
            }
        };

        window.addEventListener('popstate', handlePopState);
        return () => window.removeEventListener('popstate', handlePopState);
    }, [canAccessProfitLoss]);
    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [isMoreMenuOpen, setIsMoreMenuOpen] = useState(false);
    const [isReloadingApp, setIsReloadingApp] = useState(false);
    const moreMenuRef = useRef<HTMLDivElement>(null);

    // Close 3-dots more menu when clicking outside
    useEffect(() => {
        const handleClickOutside = (event: MouseEvent | TouchEvent) => {
            if (
                moreMenuRef.current &&
                !moreMenuRef.current.contains(event.target as Node)
            ) {
                setIsMoreMenuOpen(false);
            }
        };

        if (isMoreMenuOpen) {
            document.addEventListener('mousedown', handleClickOutside);
            document.addEventListener('touchstart', handleClickOutside);
        }
        return () => {
            document.removeEventListener('mousedown', handleClickOutside);
            document.removeEventListener('touchstart', handleClickOutside);
        };
    }, [isMoreMenuOpen]);

    // --- POS BILLING & CART STATE (PERSISTED IN LOCALSTORAGE) ---
    const [cart, setCart] = useState<CartItem[]>(() => {
        if (typeof window === 'undefined') return [];
        try {
            const saved = localStorage.getItem(POS_CART_STORAGE_KEY);
            if (saved) {
                const parsed = JSON.parse(saved);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) {
            console.error(
                'Gagal membaca keranjang kasir dari localStorage:',
                e,
            );
        }
        return [];
    });
    const [searchQuery, setSearchQuery] = useState('');
    const [selectedCategoryId, setSelectedCategoryId] = useState<
        number | 'all'
    >('all');
    const [variantPickerProduct, setVariantPickerProduct] =
        useState<Product | null>(null);

    // --- C.Y.B.R / STUDIO RACIK MODAL STATE (Custom Blend Kasir) ---
    const [isCybrModalOpen, setIsCybrModalOpen] = useState(false);
    const [cybrProduct, setCybrProduct] = useState<Product | null>(null);
    const [cybrBeanA, setCybrBeanA] = useState<ByobBean | null>(null);
    const [cybrBeanB, setCybrBeanB] = useState<ByobBean | null>(null);
    const [cybrRatioA, setCybrRatioA] = useState<number>(70);
    const [cybrSelectedVariant, setCybrSelectedVariant] = useState<ProductVariant | null>(null);
    const [cybrCustomName, setCybrCustomName] = useState<string>('');

    // Active beans available for C.Y.B.R blending in POS
    const availableCybrBeans: ByobBean[] = useMemo(() => {
        if (
            initialByobSettings?.byob_beans &&
            Array.isArray(initialByobSettings.byob_beans) &&
            initialByobSettings.byob_beans.length > 0
        ) {
            return initialByobSettings.byob_beans.filter((b) => b.is_active !== false);
        }

        // Fallback to active catalog coffee products if byobSettings is not yet loaded
        return (products || [])
            .filter((p) => p.slug !== 'byob')
            .map((p) => ({
                product_id: p.id,
                name: p.name,
                origin: p.origin || 'Kawi, Malang',
                process: p.process || 'Artisan Roast',
                price_per_10g: p.price_per_10g || 3500,
                cost_price_per_10g: p.cost_price_per_10g || null,
                is_active: true,
            }));
    }, [initialByobSettings, products]);

    // Available packaging variants for C.Y.B.R in POS
    const availableCybrVariants = useMemo(() => {
        if (cybrProduct?.variants && cybrProduct.variants.length > 0) {
            return cybrProduct.variants;
        }
        return [
            { id: 181, label: '200g', weight_grams: 200, price: 65000 },
            { id: 182, label: '500g', weight_grams: 500, price: 150000 },
            { id: 183, label: '1 kg', weight_grams: 1000, price: 275000 },
        ];
    }, [cybrProduct]);

    // Real-time calculation of dynamic price, HPP modal, and margin % for C.Y.B.R custom blend
    const { cybrCalculatedPrice, cybrCalculatedCostPrice, cybrMarginPct } = useMemo(() => {
        if (!cybrBeanA || !cybrBeanB || !cybrSelectedVariant) {
            return { cybrCalculatedPrice: 0, cybrCalculatedCostPrice: 0, cybrMarginPct: '0' };
        }

        const totalGrams = cybrSelectedVariant.weight_grams || 200;
        const gramA = (cybrRatioA / 100) * totalGrams;
        const gramB = ((100 - cybrRatioA) / 100) * totalGrams;

        const rateA = Number(cybrBeanA.price_per_10g || 3500) / 10;
        const rateB = Number(cybrBeanB.price_per_10g || 3500) / 10;
        const basePrice = (gramA * rateA) + (gramB * rateB);

        // Package discount from initialByobSettings if configured
        const variantSetting = initialByobSettings?.byob_variants?.find(
            (v) => Number(v.weight_grams) === Number(totalGrams)
        );
        let discount = 0;
        if (variantSetting?.discount_value && Number(variantSetting.discount_value) > 0) {
            if (variantSetting.discount_type === 'percentage') {
                discount = (basePrice * Number(variantSetting.discount_value)) / 100;
            } else {
                discount = Number(variantSetting.discount_value);
            }
        }
        const finalPrice = Math.max(0, Math.round(basePrice - discount));

        const costRateA = Number(cybrBeanA.cost_price_per_10g || 0) / 10;
        const costRateB = Number(cybrBeanB.cost_price_per_10g || 0) / 10;
        const finalCost = Math.round((gramA * costRateA) + (gramB * costRateB));

        const profit = finalPrice - finalCost;
        const margin = finalPrice > 0 ? ((profit / finalPrice) * 100).toFixed(1) : '0';

        return {
            cybrCalculatedPrice: finalPrice,
            cybrCalculatedCostPrice: finalCost,
            cybrMarginPct: margin,
        };
    }, [cybrBeanA, cybrBeanB, cybrRatioA, cybrSelectedVariant, initialByobSettings]);

    const isSameCybrBean = Boolean(
        cybrBeanA && cybrBeanB && cybrBeanA.name.toLowerCase() === cybrBeanB.name.toLowerCase()
    );

    const openCybrStudioModal = (product: Product) => {
        setCybrProduct(product);
        const vars = Array.isArray(product.variants) && product.variants.length > 0
            ? product.variants
            : [
                { id: 181, label: '200g', weight_grams: 200, price: 65000 },
                { id: 182, label: '500g', weight_grams: 500, price: 150000 },
                { id: 183, label: '1 kg', weight_grams: 1000, price: 275000 },
            ];
        setCybrSelectedVariant(vars[0]);
        setCybrCustomName('');
        setCybrRatioA(initialByobSettings?.default_ratio || 70);

        if (availableCybrBeans.length >= 2) {
            setCybrBeanA(availableCybrBeans[0]);
            setCybrBeanB(availableCybrBeans[1]);
        } else if (availableCybrBeans.length === 1) {
            setCybrBeanA(availableCybrBeans[0]);
            setCybrBeanB(availableCybrBeans[0]);
        }
        setIsCybrModalOpen(true);
    };

    const handleAddCybrToCart = () => {
        if (!cybrProduct || !cybrBeanA || !cybrBeanB || !cybrSelectedVariant) return;
        if (isSameCybrBean) {
            showToast('Komponen A dan B harus berbeda varietas biji kopi');
            return;
        }

        const ratioB = 100 - cybrRatioA;
        const recipeString = `${cybrRatioA}% ${cybrBeanA.name} + ${ratioB}% ${cybrBeanB.name}`;
        const itemLabel = `${cybrSelectedVariant.label} (${recipeString})`;
        const itemName = cybrCustomName.trim()
            ? `C.Y.B.R: "${cybrCustomName.trim()}"`
            : `C.Y.B.R Custom Blend`;
        const cartItemId = `cybr-${Date.now()}`;

        setCart((prev) => [
            ...prev,
            {
                id: cartItemId,
                product_id: cybrProduct.id,
                product_name: itemName,
                variant_id: cybrSelectedVariant.id,
                variant_label: itemLabel,
                price: cybrCalculatedPrice,
                cost_price: cybrCalculatedCostPrice > 0 ? cybrCalculatedCostPrice : undefined,
                quantity: 1,
                image: cybrProduct.image || '/brand/logo-circle.png',
                notes: `Rasio: ${recipeString}`,
            },
        ]);

        showToast(`${itemName} (${cybrSelectedVariant.label}) ditambahkan ke keranjang`);
        setIsCybrModalOpen(false);
    };

    // --- CHECKOUT & PAYMENT MODAL STATE ---
    const [isCheckoutModalOpen, setIsCheckoutModalOpen] = useState(false);
    const [paymentMethod, setPaymentMethod] = useState<
        'cash' | 'qris' | 'debit' | 'bank_transfer' | 'split'
    >(() => {
        if (resolvedPayment.enable_cash) return 'cash';
        if (resolvedPayment.enable_qris) return 'qris';
        if (resolvedPayment.enable_debit) return 'debit';
        return 'cash';
    });
    const [cashTendered, setCashTendered] = useState<number | ''>('');
    const [splitCashAmount, setSplitCashAmount] = useState<number | ''>('');
    const [splitNonCashMethod, setSplitNonCashMethod] = useState<
        'qris' | 'debit' | 'bank_transfer'
    >('qris');
    const [customerName, setCustomerName] = useState<string>(() => {
        if (typeof window === 'undefined') return '';
        try {
            return localStorage.getItem(POS_CUSTOMER_NAME_STORAGE_KEY) || '';
        } catch {
            return '';
        }
    });
    const [customerPhone, setCustomerPhone] = useState<string>(() => {
        if (typeof window === 'undefined') return '';
        try {
            return localStorage.getItem(POS_CUSTOMER_PHONE_STORAGE_KEY) || '';
        } catch {
            return '';
        }
    });
    const [isDeliveryOrder, setIsDeliveryOrder] = useState<boolean>(() => {
        if (typeof window === 'undefined') return false;
        try {
            return localStorage.getItem(POS_IS_DELIVERY_STORAGE_KEY) === 'true';
        } catch {
            return false;
        }
    });
    const [shippingCost, setShippingCost] = useState<number | ''>(() => {
        if (typeof window === 'undefined') return '';
        try {
            const val = localStorage.getItem(POS_SHIPPING_COST_STORAGE_KEY);
            return val ? parseFloat(val) || '' : '';
        } catch {
            return '';
        }
    });
    const [shippingCourier, setShippingCourier] = useState<string>(() => {
        if (typeof window === 'undefined') return '';
        try {
            return localStorage.getItem(POS_SHIPPING_COURIER_STORAGE_KEY) || '';
        } catch {
            return '';
        }
    });
    const [customerAddress, setCustomerAddress] = useState<string>(() => {
        if (typeof window === 'undefined') return '';
        try {
            return localStorage.getItem(POS_CUSTOMER_ADDRESS_STORAGE_KEY) || '';
        } catch {
            return '';
        }
    });

    // --- DISCOUNT MANAGEMENT (NOMINAL / PERSENTASE & DISKON PER-ITEM) ---
    const [cartDiscountType, setCartDiscountType] = useState<
        'fixed' | 'percent'
    >(() => {
        if (typeof window === 'undefined') return 'fixed';
        try {
            const saved = localStorage.getItem(POS_DISCOUNT_TYPE_STORAGE_KEY);
            return saved === 'percent' || saved === 'fixed' ? saved : 'fixed';
        } catch {
            return 'fixed';
        }
    });
    const [cartDiscountValue, setCartDiscountValue] = useState<number>(() => {
        if (typeof window === 'undefined') return 0;
        try {
            const saved = localStorage.getItem(POS_DISCOUNT_VALUE_STORAGE_KEY);
            return saved ? parseFloat(saved) || 0 : 0;
        } catch {
            return 0;
        }
    });
    const [isCartDiscountModalOpen, setIsCartDiscountModalOpen] =
        useState(false);
    const [tempDiscountType, setTempDiscountType] = useState<
        'fixed' | 'percent'
    >('fixed');
    const [tempDiscountValue, setTempDiscountValue] = useState<string>('');

    // Item-level Discount Modal State
    const [editingDiscountItem, setEditingDiscountItem] =
        useState<CartItem | null>(null);
    const [itemDiscountType, setItemDiscountType] = useState<
        'fixed' | 'percent'
    >('percent');
    const [itemDiscountValue, setItemDiscountValue] = useState<string>('');
    const [isSubmitting, setIsSubmitting] = useState(false);

    // --- RECEIPT & PRINTING MODAL STATE ---
    const [completedReceipt, setCompletedReceipt] =
        useState<ReceiptData | null>(null);
    const [isReceiptModalOpen, setIsReceiptModalOpen] = useState(false);
    const [recentOrders, setRecentOrders] = useState<PosRecentOrder[]>(
        initialRecentOrders || [],
    );

    // --- TRANSACTIONS HISTORY FILTER STATE ---
    const [historyFilter, setHistoryFilter] = useState<
        'today' | 'yesterday' | 'custom'
    >('today');
    const [historyStartDate, setHistoryStartDate] = useState<string>(() => {
        const d = new Date();
        d.setDate(d.getDate() - 7);
        return getLocalDateString(d);
    });
    const [historyEndDate, setHistoryEndDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [historySearch, setHistorySearch] = useState('');
    const [historyStatusFilter, setHistoryStatusFilter] = useState<'all' | 'paid' | 'refunded'>('all');
    const [isLoadingHistory, setIsLoadingHistory] = useState(false);

    // --- REFUND MODAL STATE ---
    const [selectedOrderForRefund, setSelectedOrderForRefund] = useState<PosRecentOrder | null>(null);
    const [isRefundModalOpen, setIsRefundModalOpen] = useState(false);
    const [refundReason, setRefundReason] = useState('');
    const [refundAmount, setRefundAmount] = useState<number | ''>('');
    const [isProcessingRefund, setIsProcessingRefund] = useState(false);

    // --- SETTINGS STATE (Printer, Payments, Appearance & Staff) ---
    const [settingsSubTab, setSettingsSubTab] = useState<
        'printer' | 'payment' | 'appearance' | 'staff'
    >('printer');
    const [printerForm, setPrinterForm] =
        useState<PrinterSettings>(resolvedPrinter);
    const [paymentForm, setPaymentForm] =
        useState<PaymentSettings>(resolvedPayment);
    const [isSavingSettings, setIsSavingSettings] = useState(false);
    const [feedbackMessage, setFeedbackMessage] = useState<string | null>(null);

    // --- GRID DENSITY & COLUMNS STATE ---
    const [gridDensity, setGridDensity] = useState<'compact' | 'normal' | 'comfortable'>(() => {
        try {
            const saved = localStorage.getItem('sanubari_pos_grid_density');
            if (saved === 'compact' || saved === 'normal' || saved === 'comfortable') return saved;
        } catch {}
        return (initialSettings?.layout?.grid_density) || (initialLayoutSettings?.grid_density) || 'normal';
    });

    const [gridColumns, setGridColumns] = useState<'auto' | 2 | 3 | 4 | 5 | 6>(() => {
        try {
            const saved = localStorage.getItem('sanubari_pos_grid_columns');
            if (saved && (saved === 'auto' || ['2', '3', '4', '5', '6'].includes(saved))) {
                return saved === 'auto' ? 'auto' : (Number(saved) as 2 | 3 | 4 | 5 | 6);
            }
        } catch {}
        return (initialSettings?.layout?.grid_columns) || (initialLayoutSettings?.grid_columns) || 'auto';
    });

    const [isLayoutPopoverOpen, setIsLayoutPopoverOpen] = useState(false);

    const updateGridDensity = (density: 'compact' | 'normal' | 'comfortable') => {
        setGridDensity(density);
        try {
            localStorage.setItem('sanubari_pos_grid_density', density);
        } catch {}
    };

    const updateGridColumns = (cols: 'auto' | 2 | 3 | 4 | 5 | 6) => {
        setGridColumns(cols);
        try {
            localStorage.setItem('sanubari_pos_grid_columns', String(cols));
        } catch {}
    };

    const handleSaveLayoutSettings = async () => {
        setIsSavingSettings(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'layout',
                    settings: {
                        grid_density: gridDensity,
                        grid_columns: gridColumns,
                    },
                }),
            });
            const data = await res.json();
            if (!res.ok)
                throw new Error(
                    data.message || 'Gagal menyimpan preferensi tampilan',
                );
            showToast('✓ Pengaturan kepadatan & kolom katalog berhasil disimpan!');
        } catch (err: any) {
            alert('Gagal: ' + (err.message || 'Terjadi kesalahan sistem'));
        } finally {
            setIsSavingSettings(false);
        }
    };

    const getCatalogGridClasses = (
        density: 'compact' | 'normal' | 'comfortable',
        columns: 'auto' | 2 | 3 | 4 | 5 | 6,
    ) => {
        const gap =
            density === 'compact'
                ? 'gap-1.5 sm:gap-2'
                : density === 'comfortable'
                ? 'gap-3 sm:gap-4'
                : 'gap-2 sm:gap-2.5';

        if (columns === 2) return `grid touch-pan-y grid-cols-2 ${gap}`;
        if (columns === 3) return `grid touch-pan-y grid-cols-2 sm:grid-cols-3 ${gap}`;
        if (columns === 4) return `grid touch-pan-y grid-cols-2 sm:grid-cols-3 md:grid-cols-4 ${gap}`;
        if (columns === 5) return `grid touch-pan-y grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 ${gap}`;
        if (columns === 6) return `grid touch-pan-y grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 ${gap}`;

        // Auto responsive mode:
        if (density === 'compact') {
            return `grid touch-pan-y grid-cols-2 xs:grid-cols-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 2xl:grid-cols-7 ${gap}`;
        }
        if (density === 'comfortable') {
            return `grid touch-pan-y grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 ${gap}`;
        }
        return `grid touch-pan-y grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 ${gap}`;
    };

    // --- CASH FLOW STATE (Kas Masuk-Keluar) ---
    const [cashFlowPeriod, setCashFlowPeriod] = useState<
        'daily' | 'this_month' | 'custom_month'
    >('daily');
    const [cashFlowDate, setCashFlowDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [cashFlowMonth, setCashFlowMonth] = useState<string>(() =>
        getLocalMonthString(),
    );
    const [flowTransactionDate, setFlowTransactionDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [cashFlowsList, setCashFlowsList] = useState<PosCashFlowItem[]>([]);
    const [cashWithdrawalsList, setCashWithdrawalsList] = useState<
        PosCashFlowItem[]
    >([]);
    const [cashDrawer, setCashDrawer] = useState(resolvedDrawer);
    const [isLoadingCashFlow, setIsLoadingCashFlow] = useState(false);
    const [isSavingCashFlow, setIsSavingCashFlow] = useState(false);
    const [flowType, setFlowType] = useState<'in' | 'out'>('out');
    const [flowPaymentMethod, setFlowPaymentMethod] = useState<
        'tunai' | 'rekening'
    >('tunai');
    const [flowCategory, setFlowCategory] = useState<string>('operasional');
    const [flowAmount, setFlowAmount] = useState<number | ''>('');
    const [flowDescription, setFlowDescription] = useState<string>('');
    const [isMoneyExchangeOpen, setIsMoneyExchangeOpen] = useState(false);
    const [moneyExchangesList, setMoneyExchangesList] = useState<
        PosMoneyExchangeItem[]
    >([]);
    const [isLoadingMoneyExchanges, setIsLoadingMoneyExchanges] =
        useState(false);
    const [isSavingMoneyExchange, setIsSavingMoneyExchange] = useState(false);

    // --- PARTIAL CASH WITHDRAWAL & STORE CLOSING STATE ---
    const [isCashWithdrawalOpen, setIsCashWithdrawalOpen] = useState(false);
    const [isSavingCashWithdrawal, setIsSavingCashWithdrawal] = useState(false);
    const [storeClosingDate, setStoreClosingDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [storeClosingRecap, setStoreClosingRecap] =
        useState<any>(null);
    const [storeClosingHistory, setStoreClosingHistory] = useState<any[]>([]);
    const [isLoadingStoreClosing, setIsLoadingStoreClosing] = useState(false);
    const [isSavingStoreClosing, setIsSavingStoreClosing] = useState(false);
    const [closingActualCash, setClosingActualCash] = useState<string>('');
    const [closingActualNonCash, setClosingActualNonCash] =
        useState<string>('');
    const [closingNotes, setClosingNotes] = useState<string>('');

    // --- REPORTS STATE ---
    const [reportStaffId, setReportStaffId] = useState<string>(
        isStaffRestricted ? String(cashier.id) : 'all',
    );
    const [reportPeriod, setReportPeriod] = useState<
        'daily' | 'monthly' | 'custom'
    >('daily');
    const [reportDate, setReportDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [reportMonth, setReportMonth] = useState<string>(() =>
        getLocalMonthString(),
    );
    const [reportStartDate, setReportStartDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [reportEndDate, setReportEndDate] = useState<string>(() =>
        getLocalDateString(),
    );
    const [reportData, setReportData] = useState<any>(null);
    const [isLoadingReport, setIsLoadingReport] = useState(false);

    // --- PROFIT & LOSS REPORT STATE (LABA RUGI) ---
    const [plPeriod, setPlPeriod] = useState<
        'today' | 'yesterday' | 'this_month' | 'last_month' | 'custom_month'
    >('today');
    const [plDate, setPlDate] = useState<string>(() => getLocalDateString());
    const [plMonth, setPlMonth] = useState<string>(() => getLocalMonthString());
    const [profitLossData, setProfitLossData] = useState<any>(null);
    const [isLoadingProfitLoss, setIsLoadingProfitLoss] = useState(false);
    const [expandedPlOrderId, setExpandedPlOrderId] = useState<number | null>(
        null,
    );
    const [selectedPlExpenseCategory, setSelectedPlExpenseCategory] =
        useState<string>('all');
    const [isExportingPlExcel, setIsExportingPlExcel] = useState(false);

    // --- INVENTORY VIEW STATE ---
    const [inventorySearch, setInventorySearch] = useState('');
    const [inventoryFilter, setInventoryFilter] = useState<
        'all' | 'in_stock' | 'low_stock' | 'out_of_stock'
    >('all');

    // --- MOBILE DRAWER CART STATE ---
    const [isMobileCartOpen, setIsMobileCartOpen] = useState(false);

    // --- QUEUE / HOLD ORDERS STATE ---
    const [heldOrdersList, setHeldOrdersList] = useState<PosHeldOrderItem[]>(
        initialHeldOrders || initialQueueOrders || [],
    );
    const [isHoldModalOpen, setIsHoldModalOpen] = useState(false);
    const [holdCustomerName, setHoldCustomerName] = useState('');
    const [holdCustomerPhone, setHoldCustomerPhone] = useState('');
    const [holdNotes, setHoldNotes] = useState('');
    const [holdStock, setHoldStock] = useState(false);
    const [isHoldingSubmit, setIsHoldingSubmit] = useState(false);

    // --- SHARE PRE-BILL RECEIPT (SEBELUM BAYAR) STATE ---
    const [isSharePreBillModalOpen, setIsSharePreBillModalOpen] =
        useState(false);
    const [sharePreBillCustomerName, setSharePreBillCustomerName] =
        useState('');
    const [sharePreBillCustomerPhone, setSharePreBillCustomerPhone] =
        useState('');
    const [sharePreBillIncludeBank, setSharePreBillIncludeBank] =
        useState(true);
    const [sharePreBillNotes, setSharePreBillNotes] = useState('');
    const [isPreBillCopied, setIsPreBillCopied] = useState(false);

    // --- MANUAL / CUSTOM ORDER STATE ---
    const [isManualOrderModalOpen, setIsManualOrderModalOpen] = useState(false);
    const [isBarcodeMenuOpen, setIsBarcodeMenuOpen] = useState(false);
    const [manualProductName, setManualProductName] = useState('');
    const [manualCostPrice, setManualCostPrice] = useState<string | number>('');
    const [manualPrice, setManualPrice] = useState<string | number>('');
    const [manualQuantity, setManualQuantity] = useState(1);
    const [manualVariantLabel, setManualVariantLabel] = useState('Manual');
    const [manualNotes, setManualNotes] = useState('');
    const [manualDpEnabled, setManualDpEnabled] = useState(false);
    const [manualDpType, setManualDpType] = useState<'percent' | 'nominal'>('percent');
    const [manualDpValue, setManualDpValue] = useState<string | number>('');
    const [editingManualCartItemId, setEditingManualCartItemId] = useState<
        string | null
    >(null);
    const [editingTempPriceItem, setEditingTempPriceItem] =
        useState<CartItem | null>(null);
    const [tempPriceValue, setTempPriceValue] = useState<string>('');

    // Search Input Auto-focus ref
    const searchInputRef = useRef<HTMLInputElement>(null);
    const categoryScrollRef = useRef<HTMLDivElement>(null);
    const categoryDragRef = useRef<{ isDown: boolean; startX: number; scrollLeft: number; dragged: boolean }>({
        isDown: false,
        startX: 0,
        scrollLeft: 0,
        dragged: false,
    });

    const handleCategoryMouseDown = (e: React.MouseEvent<HTMLDivElement>) => {
        const el = categoryScrollRef.current;
        if (!el) return;
        categoryDragRef.current = {
            isDown: true,
            startX: e.pageX - el.offsetLeft,
            scrollLeft: el.scrollLeft,
            dragged: false,
        };
    };

    const handleCategoryMouseMove = (e: React.MouseEvent<HTMLDivElement>) => {
        const el = categoryScrollRef.current;
        if (!el || !categoryDragRef.current.isDown) return;
        const x = e.pageX - el.offsetLeft;
        const walk = x - categoryDragRef.current.startX;
        if (Math.abs(walk) > 5) {
            categoryDragRef.current.dragged = true;
            e.preventDefault();
            el.scrollLeft = categoryDragRef.current.scrollLeft - walk;
        }
    };

    const handleCategoryMouseUpOrLeave = () => {
        categoryDragRef.current.isDown = false;
        setTimeout(() => {
            categoryDragRef.current.dragged = false;
        }, 0);
    };

    const handleCategoryWheel = (e: React.WheelEvent<HTMLDivElement>) => {
        const el = categoryScrollRef.current;
        if (!el) return;
        if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            el.scrollLeft += e.deltaY;
        }
    };

    const scrollCategoriesBy = (delta: number) => {
        categoryScrollRef.current?.scrollBy({ left: delta, behavior: 'smooth' });
    };

    // Main / parent categories only on POS
    const posCategories = useMemo(() => {
        if (!Array.isArray(categories)) {
            return [];
        }
        return categories.filter((c) => c.parent_id === null || c.parent_id === undefined);
    }, [categories]);

    const productMatchesCategory = (product: Product, cat: Category): boolean => {
        const matchIds = new Set<number>([cat.id, ...(Array.isArray(cat.child_ids) ? cat.child_ids : [])]);
        if (Array.isArray(product.category_ids)) {
            return product.category_ids.some((cid) => matchIds.has(cid));
        }
        const singleId = (product as any)?.category_id;
        return typeof singleId === 'number' && matchIds.has(singleId);
    };

    // Filtered Products for Cashier View
    const deferredSearchQuery = useDeferredValue(searchQuery);
    const deferredInventorySearch = useDeferredValue(inventorySearch);
    const [visibleProductLimit, setVisibleProductLimit] = useState(48);
    const loadMoreTriggerRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        setVisibleProductLimit(48);
    }, [selectedCategoryId, deferredSearchQuery]);

    const filteredProducts = useMemo(() => {
        let list = Array.isArray(products) ? products : [];
        if (selectedCategoryId !== 'all') {
            const activeCat = posCategories.find((c) => c.id === selectedCategoryId);
            if (activeCat) {
                list = list.filter((p) => productMatchesCategory(p, activeCat));
            } else {
                list = list.filter((p) =>
                    Array.isArray(p.category_ids)
                        ? p.category_ids.includes(selectedCategoryId)
                        : ((p as any)?.category_id === selectedCategoryId),
                );
            }
        }
        if (deferredSearchQuery.trim()) {
            const q = deferredSearchQuery.toLowerCase();
            list = list.filter(
                (p) =>
                    (p.name && p.name.toLowerCase().includes(q)) ||
                    (p.series && p.series.toLowerCase().includes(q)) ||
                    (Array.isArray(p.variants) &&
                        p.variants.some(
                            (v) =>
                                (v.label && v.label.toLowerCase().includes(q)) ||
                                (v.sku && v.sku.toLowerCase().includes(q)),
                        )),
            );
        }
        // Ensure bundling products always appear at the bottom
        const nonBundles: Product[] = [];
        const bundles: Product[] = [];
        for (const p of list) {
            if (p.is_fixed_bundle) {
                bundles.push(p);
            } else {
                nonBundles.push(p);
            }
        }
        return [...nonBundles, ...bundles];
    }, [products, posCategories, selectedCategoryId, deferredSearchQuery]);

    const visibleProducts = useMemo(
        () => filteredProducts.slice(0, visibleProductLimit),
        [filteredProducts, visibleProductLimit],
    );

    useEffect(() => {
        const el = loadMoreTriggerRef.current;
        if (!el || visibleProductLimit >= filteredProducts.length) return;
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries[0]?.isIntersecting) {
                    setVisibleProductLimit((prev) =>
                        Math.min(prev + 48, filteredProducts.length),
                    );
                }
            },
            { rootMargin: '250px' },
        );
        observer.observe(el);
        return () => observer.disconnect();
    }, [visibleProductLimit, filteredProducts.length]);

    // Filtered Inventory
    const filteredInventory = useMemo(() => {
        let list = Array.isArray(products) ? products : [];
        if (inventoryFilter === 'in_stock') {
            list = list.filter((p) => (Number(p.stock) || 0) > 10 && !p.is_out_of_stock);
        } else if (inventoryFilter === 'low_stock') {
            list = list.filter((p) => (Number(p.stock) || 0) > 0 && (Number(p.stock) || 0) <= 10 && !p.is_out_of_stock);
        } else if (inventoryFilter === 'out_of_stock') {
            list = list.filter((p) => (Number(p.stock) || 0) <= 0 || p.is_out_of_stock);
        }
        if (deferredInventorySearch.trim()) {
            const q = deferredInventorySearch.toLowerCase();
            list = list.filter(
                (p) =>
                    (p.name && p.name.toLowerCase().includes(q)) ||
                    (Array.isArray(p.variants) &&
                        p.variants.some(
                            (v) =>
                                (v.label && v.label.toLowerCase().includes(q)) ||
                                (v.sku && v.sku.toLowerCase().includes(q)),
                        )),
            );
        }
        return list;
    }, [products, inventoryFilter, deferredInventorySearch]);

    // Calculations (Diskon Per-Item & Diskon Transaksi)
    const grossSubtotal = useMemo(() => {
        return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    }, [cart]);

    const totalItemDiscounts = useMemo(() => {
        return cart.reduce((sum, item) => sum + (item.discount_amount || 0), 0);
    }, [cart]);

    const netAfterItemDiscounts = useMemo(() => {
        return Math.max(0, grossSubtotal - totalItemDiscounts);
    }, [grossSubtotal, totalItemDiscounts]);

    const cartDiscountAmount = useMemo(() => {
        if (cartDiscountValue <= 0) return 0;
        if (cartDiscountType === 'percent') {
            const pct = Math.min(100, Math.max(0, cartDiscountValue));
            return Math.round((netAfterItemDiscounts * pct) / 100);
        }
        return Math.min(netAfterItemDiscounts, Math.max(0, cartDiscountValue));
    }, [netAfterItemDiscounts, cartDiscountType, cartDiscountValue]);

    const discountAmount = useMemo(() => {
        return totalItemDiscounts + cartDiscountAmount;
    }, [totalItemDiscounts, cartDiscountAmount]);

    const subtotal = grossSubtotal;

    const numericShippingCost = useMemo(() => {
        if (!isDeliveryOrder) return 0;
        const val =
            typeof shippingCost === 'number'
                ? shippingCost
                : parseFloat(String(shippingCost)) || 0;
        return Math.max(0, val);
    }, [isDeliveryOrder, shippingCost]);

    const totalAmount = useMemo(() => {
        return (
            Math.max(0, grossSubtotal - discountAmount) + numericShippingCost
        );
    }, [grossSubtotal, discountAmount, numericShippingCost]);

    const totalItemsCount = useMemo(() => {
        return cart.reduce((sum, item) => sum + item.quantity, 0);
    }, [cart]);

    const cashChange = useMemo(() => {
        if (paymentMethod !== 'cash') return 0;
        const tendered = typeof cashTendered === 'number' ? cashTendered : 0;
        return Math.max(0, tendered - totalAmount);
    }, [paymentMethod, cashTendered, totalAmount]);

    // --- SYNC STATE TO CUSTOMER FACING DISPLAY (DUAL MONITOR) ---
    useEffect(() => {
        const mode =
            isReceiptModalOpen && completedReceipt
                ? 'success'
                : isCheckoutModalOpen && paymentMethod === 'qris'
                  ? 'qris'
                  : isCheckoutModalOpen
                    ? 'checkout'
                    : cart.length > 0
                      ? 'cart'
                      : 'idle';

        const payload = {
            mode,
            cart: cart.map((i) => ({
                id: i.id,
                product_name: i.product_name,
                variant_label: i.variant_label,
                price: i.price,
                quantity: i.quantity,
                image: i.image,
                discount_amount: i.discount_amount || 0,
                notes: i.notes,
            })),
            subtotal,
            discountAmount,
            shippingCost: numericShippingCost,
            totalAmount,
            paymentMethod,
            cashTendered: typeof cashTendered === 'number' ? cashTendered : 0,
            cashChange,
            customerName: customerName || undefined,
            store: {
                name: printerForm.store_name,
                tagline: printerForm.tagline,
                address: printerForm.address,
            },
            completedReceipt: completedReceipt
                ? {
                      order_number: completedReceipt.order_number,
                      total_amount: completedReceipt.total_amount,
                      payment_method_label: completedReceipt.payment_method_label,
                      cash_change: completedReceipt.cash_change,
                  }
                : null,
            updatedAt: Date.now(),
        };

        try {
            localStorage.setItem(
                'sanubari_pos_display_state',
                JSON.stringify(payload),
            );
            if (typeof BroadcastChannel !== 'undefined') {
                const ch = new BroadcastChannel('sanubari_pos_display');
                ch.postMessage(payload);
                ch.close();
            }
        } catch {
            // ignore storage/channel errors
        }

        const timer = window.setTimeout(() => {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            fetch('/pos/display-state', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            }).catch(() => {});
        }, 150);

        return () => window.clearTimeout(timer);
    }, [
        cart,
        subtotal,
        discountAmount,
        numericShippingCost,
        totalAmount,
        paymentMethod,
        cashTendered,
        cashChange,
        customerName,
        isCheckoutModalOpen,
        isReceiptModalOpen,
        completedReceipt,
        printerForm.store_name,
        printerForm.tagline,
        printerForm.address,
    ]);

    // Quick cash suggestion buttons
    const quickCashOptions = useMemo(() => {
        if (totalAmount <= 0) return [];
        const base = totalAmount;
        const opts = new Set<number>();
        opts.add(base); // Uang pas

        // Round up to nearest 10k, 20k, 50k, 100k
        const roundTo = (num: number, to: number) => Math.ceil(num / to) * to;
        if (base < 50000) opts.add(50000);
        if (base < 100000) opts.add(100000);
        if (base < 200000) opts.add(200000);
        opts.add(roundTo(base, 10000));
        opts.add(roundTo(base, 50000));

        return Array.from(opts)
            .filter((v) => v >= base)
            .sort((a, b) => a - b)
            .slice(0, 4);
    }, [totalAmount]);

    // --- PERSIST ACTIVE CART & TRANSACTION INFO TO LOCALSTORAGE (PREVENT RELOAD RESET) ---
    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (cart.length > 0) {
                localStorage.setItem(
                    POS_CART_STORAGE_KEY,
                    JSON.stringify(cart),
                );
            } else {
                localStorage.removeItem(POS_CART_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan keranjang ke localStorage:', e);
        }
    }, [cart]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (cartDiscountValue > 0) {
                localStorage.setItem(
                    POS_DISCOUNT_TYPE_STORAGE_KEY,
                    cartDiscountType,
                );
                localStorage.setItem(
                    POS_DISCOUNT_VALUE_STORAGE_KEY,
                    String(cartDiscountValue),
                );
            } else {
                localStorage.removeItem(POS_DISCOUNT_TYPE_STORAGE_KEY);
                localStorage.removeItem(POS_DISCOUNT_VALUE_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan diskon ke localStorage:', e);
        }
    }, [cartDiscountType, cartDiscountValue]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (customerName) {
                localStorage.setItem(
                    POS_CUSTOMER_NAME_STORAGE_KEY,
                    customerName,
                );
            } else {
                localStorage.removeItem(POS_CUSTOMER_NAME_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan customerName ke localStorage:', e);
        }
    }, [customerName]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (customerPhone) {
                localStorage.setItem(
                    POS_CUSTOMER_PHONE_STORAGE_KEY,
                    customerPhone,
                );
            } else {
                localStorage.removeItem(POS_CUSTOMER_PHONE_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan customerPhone ke localStorage:', e);
        }
    }, [customerPhone]);

    useEffect(() => {
        if (typeof window === 'undefined') return;
        try {
            if (isDeliveryOrder) {
                localStorage.setItem(POS_IS_DELIVERY_STORAGE_KEY, 'true');
            } else {
                localStorage.removeItem(POS_IS_DELIVERY_STORAGE_KEY);
            }
            if (shippingCost !== '') {
                localStorage.setItem(
                    POS_SHIPPING_COST_STORAGE_KEY,
                    String(shippingCost),
                );
            } else {
                localStorage.removeItem(POS_SHIPPING_COST_STORAGE_KEY);
            }
            if (shippingCourier) {
                localStorage.setItem(
                    POS_SHIPPING_COURIER_STORAGE_KEY,
                    shippingCourier,
                );
            } else {
                localStorage.removeItem(POS_SHIPPING_COURIER_STORAGE_KEY);
            }
            if (customerAddress) {
                localStorage.setItem(
                    POS_CUSTOMER_ADDRESS_STORAGE_KEY,
                    customerAddress,
                );
            } else {
                localStorage.removeItem(POS_CUSTOMER_ADDRESS_STORAGE_KEY);
            }
        } catch (e) {
            console.error('Gagal menyimpan shipping ke localStorage:', e);
        }
    }, [isDeliveryOrder, shippingCost, shippingCourier, customerAddress]);

    const clearCartStorage = () => {
        if (typeof window === 'undefined') return;
        try {
            localStorage.removeItem(POS_CART_STORAGE_KEY);
            localStorage.removeItem(POS_DISCOUNT_TYPE_STORAGE_KEY);
            localStorage.removeItem(POS_DISCOUNT_VALUE_STORAGE_KEY);
            localStorage.removeItem(POS_CUSTOMER_NAME_STORAGE_KEY);
            localStorage.removeItem(POS_CUSTOMER_PHONE_STORAGE_KEY);
            localStorage.removeItem(POS_IS_DELIVERY_STORAGE_KEY);
            localStorage.removeItem(POS_SHIPPING_COST_STORAGE_KEY);
            localStorage.removeItem(POS_SHIPPING_COURIER_STORAGE_KEY);
            localStorage.removeItem(POS_CUSTOMER_ADDRESS_STORAGE_KEY);
        } catch (e) {
            console.error('Gagal membersihkan keranjang localStorage:', e);
        }
    };

    // Keyboard Shortcuts (F2: Search, F4: Bayar, ESC: Cancel/Close)
    useEffect(() => {
        const handleKeyDown = (e: KeyboardEvent) => {
            if (e.key === 'F2') {
                e.preventDefault();
                setActiveTab('cashier');
                searchInputRef.current?.focus();
            } else if (e.key === 'F3') {
                e.preventDefault();
                setActiveTab('cashier');
                openManualOrderModal();
            } else if (e.key === 'F9') {
                e.preventDefault();
                setActiveTab('cashier');
                setIsBarcodeMenuOpen((prev) => !prev);
            } else if (e.key === 'F4') {
                if (cart.length > 0 && !isCheckoutModalOpen) {
                    e.preventDefault();
                    openCheckout();
                }
            } else if (e.key === 'F6') {
                if (
                    cart.length > 0 &&
                    !isSharePreBillModalOpen &&
                    !isCheckoutModalOpen
                ) {
                    e.preventDefault();
                    openSharePreBillModal();
                }
            } else if (e.key === 'F7') {
                if (
                    cart.length > 0 &&
                    !isHoldModalOpen &&
                    !isCheckoutModalOpen
                ) {
                    e.preventDefault();
                    openHoldModal();
                }
            } else if (e.key === 'Escape') {
                if (isSidebarOpen) {
                    setIsSidebarOpen(false);
                } else if (isSharePreBillModalOpen) {
                    setIsSharePreBillModalOpen(false);
                } else if (isHoldModalOpen) {
                    setIsHoldModalOpen(false);
                } else if (isCheckoutModalOpen) {
                    setIsCheckoutModalOpen(false);
                } else if (variantPickerProduct) {
                    setVariantPickerProduct(null);
                } else if (isRefundModalOpen) {
                    setIsRefundModalOpen(false);
                } else if (isReceiptModalOpen) {
                    setIsReceiptModalOpen(false);
                } else if (isOfflineModalOpen) {
                    setIsOfflineModalOpen(false);
                } else if (isManualOrderModalOpen) {
                    setIsManualOrderModalOpen(false);
                } else if (isBarcodeMenuOpen) {
                    setIsBarcodeMenuOpen(false);
                }
            }
        };

        window.addEventListener('keydown', handleKeyDown);
        return () => window.removeEventListener('keydown', handleKeyDown);
    }, [
        cart,
        isCheckoutModalOpen,
        isSharePreBillModalOpen,
        isHoldModalOpen,
        isManualOrderModalOpen,
        variantPickerProduct,
        isReceiptModalOpen,
        isRefundModalOpen,
        isSidebarOpen,
        isOfflineModalOpen,
    ]);

    // Fetch Cash Flows when period, date, or month changes
    const fetchCashFlows = async (
        period = cashFlowPeriod,
        dateStr = cashFlowDate,
        monthStr = cashFlowMonth,
    ) => {
        setIsLoadingCashFlow(true);
        try {
            const params = new URLSearchParams();
            params.set('period', period);
            if (period === 'daily') {
                params.set('date', dateStr);
            } else if (period === 'custom_month') {
                params.set('month', monthStr);
            }
            const res = await fetch(`/pos/cash-flows?${params.toString()}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();
            const list = data.cash_flows || data.flows || [];
            setCashFlowsList(list);
            setCashWithdrawalsList(
                Array.isArray(data.withdrawals) ? data.withdrawals : [],
            );
            const drawer = data.cash_drawer || data.summary;
            if (drawer) {
                setCashDrawer(drawer);
            }
        } catch (err) {
            console.error('Failed to fetch cash flows:', err);
        } finally {
            setIsLoadingCashFlow(false);
        }
    };

    useEffect(() => {
        if (activeTab === 'cash_flow') {
            fetchCashFlows(cashFlowPeriod, cashFlowDate, cashFlowMonth);
        }
    }, [activeTab, cashFlowPeriod, cashFlowDate, cashFlowMonth]);

    // Prevent Android APK SwipeRefreshLayout & browser pull-to-refresh from hijacking
    // vertical scroll gestures and accidentally reloading the POS app.
    // Keeping window.scrollY >= 2 ensures webView.canScrollVertically(-1) is always true.
    useEffect(() => {
        const html = document.documentElement;
        const body = document.body;
        const prevHtmlOverscroll = html.style.overscrollBehaviorY;
        const prevBodyOverscroll = body.style.overscrollBehaviorY;
        const prevBodyMinHeight = body.style.minHeight;

        html.style.overscrollBehaviorY = 'none';
        body.style.overscrollBehaviorY = 'none';
        body.style.minHeight = 'calc(100dvh + 8px)';

        const ensureScrollOffset = () => {
            if (window.scrollY < 2) {
                window.scrollTo(0, 2);
            }
        };

        ensureScrollOffset();
        const rafId = requestAnimationFrame(ensureScrollOffset);
        const timerId = window.setTimeout(ensureScrollOffset, 120);

        window.addEventListener('touchstart', ensureScrollOffset, { passive: true });
        window.addEventListener('touchend', ensureScrollOffset, { passive: true });

        return () => {
            cancelAnimationFrame(rafId);
            window.clearTimeout(timerId);
            window.removeEventListener('touchstart', ensureScrollOffset);
            window.removeEventListener('touchend', ensureScrollOffset);
            html.style.overscrollBehaviorY = prevHtmlOverscroll;
            body.style.overscrollBehaviorY = prevBodyOverscroll;
            body.style.minHeight = prevBodyMinHeight;
        };
    }, []);

    // Reset product catalog scroll to top (offset 2px) when switching category, search, or tab
    useEffect(() => {
        window.scrollTo(0, 2);
    }, [activeTab, selectedCategoryId, searchQuery]);

    // Fetch Sales Reports when period, date, or staff filter changes
    const fetchSalesReport = async (staffId = reportStaffId) => {
        setIsLoadingReport(true);
        try {
            const params = new URLSearchParams();
            params.set('period', reportPeriod);
            if (reportPeriod === 'daily') params.set('date', reportDate);
            if (reportPeriod === 'monthly') params.set('month', reportMonth);
            if (reportPeriod === 'custom') {
                params.set('start_date', reportStartDate);
                params.set('end_date', reportEndDate);
            }
            if (!isStaffRestricted && staffId && staffId !== 'all') {
                params.set('staff_id', staffId);
            }
            const res = await fetch(`/pos/reports?${params.toString()}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();
            const rep = data.report || data;
            setReportData(rep);
        } catch (err) {
            console.error('Failed to load reports:', err);
            showToast('Gagal memuat data laporan');
        } finally {
            setIsLoadingReport(false);
        }
    };

    useEffect(() => {
        if (activeTab === 'reports') {
            fetchSalesReport(reportStaffId);
        }
    }, [
        activeTab,
        reportPeriod,
        reportDate,
        reportMonth,
        reportStartDate,
        reportEndDate,
        reportStaffId,
    ]);

    // Fetch Profit & Loss Report
    const fetchProfitLossReport = async (
        period = plPeriod,
        date = plDate,
        month = plMonth,
    ) => {
        setIsLoadingProfitLoss(true);
        try {
            const params = new URLSearchParams();
            params.set('period', period);
            if (period === 'today') params.set('date', date);
            if (period === 'custom_month') params.set('month', month);

            const res = await fetch(`/pos/profit-loss?${params.toString()}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();
            const pl = data.profit_loss || data;
            setProfitLossData(pl);
        } catch (err) {
            console.error('Failed to load profit loss report:', err);
            showToast('Gagal memuat laporan laba rugi');
        } finally {
            setIsLoadingProfitLoss(false);
        }
    };

    useEffect(() => {
        if (activeTab === 'profit_loss') {
            if (!canAccessProfitLoss) {
                setActiveTab('cashier');
                return;
            }
            fetchProfitLossReport(plPeriod, plDate, plMonth);
        }
    }, [activeTab, plPeriod, plDate, plMonth, canAccessProfitLoss]);

    const handleExportProfitLossExcel = () => {
        setIsExportingPlExcel(true);
        try {
            const params = new URLSearchParams();
            params.set('period', plPeriod);
            if (plPeriod === 'today') params.set('date', plDate);
            if (plPeriod === 'custom_month') params.set('month', plMonth);

            const exportUrl = `/pos/profit-loss/export-excel?${params.toString()}`;

            const link = document.createElement('a');
            link.href = exportUrl;
            link.setAttribute('download', '');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            showToast('Laporan Laba Rugi Excel sedang diunduh...');
        } catch (err) {
            console.error('Failed to export profit loss excel:', err);
            showToast('Gagal mengekspor laporan Excel');
        } finally {
            setTimeout(() => setIsExportingPlExcel(false), 1200);
        }
    };

    const handlePrintProfitLossReport = () => {
        if (!profitLossData) {
            showToast('Data laba rugi belum siap dicetak.');
            return;
        }
        const reportData: ProfitLossReportData = {
            store_name: 'Alat Kopi Malang',
            period_title: profitLossData.period_title,
            printed_at: new Date().toLocaleString('id-ID', {
                dateStyle: 'medium',
                timeStyle: 'short',
            }),
            cashier_name: cashier.name,
            gross_sales: profitLossData.summary.gross_sales,
            total_discounts: profitLossData.summary.total_discounts,
            net_sales: profitLossData.summary.net_sales,
            total_cogs: profitLossData.summary.total_cogs,
            gross_profit: profitLossData.summary.gross_profit,
            gross_margin_pct: profitLossData.summary.gross_margin_pct,
            total_expenses: profitLossData.summary.total_expenses,
            other_income: profitLossData.summary.other_income,
            net_profit: profitLossData.summary.net_profit,
            net_margin_pct: profitLossData.summary.net_margin_pct,
            total_transactions: profitLossData.summary.total_transactions,
            items_sold: profitLossData.summary.items_sold,
            expense_breakdown: profitLossData.expense_breakdown?.map(
                (e: any) => ({
                    category: e.category,
                    label: e.label,
                    count: e.count,
                    total: e.total,
                }),
            ),
            top_margin_products: profitLossData.top_margin_products
                ?.slice(0, 10)
                .map((p: any) => ({
                    product_name: p.product_name,
                    variant_label: p.variant_label,
                    quantity: p.quantity,
                    gross_profit: p.gross_profit,
                })),
        };
        printProfitLossThermalWeb(
            reportData,
            printerForm.paper_width,
            printerForm,
        );
    };

    // Fetch Transaction History with Filters (Hari Ini, Kemarin, Custom Tanggal)
    const fetchHistoryOrders = async (
        filterType = historyFilter,
        startDate = historyStartDate,
        endDate = historyEndDate,
        searchQuery = historySearch,
    ) => {
        setIsLoadingHistory(true);
        try {
            const params = new URLSearchParams();
            params.set('filter', filterType);
            if (filterType === 'custom') {
                if (startDate) params.set('start_date', startDate);
                if (endDate) params.set('end_date', endDate);
            }
            if (searchQuery.trim()) {
                params.set('search', searchQuery.trim());
            }
            const res = await fetch(`/pos/orders?${params.toString()}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();
            if (data.orders) {
                setRecentOrders(data.orders);
            }
        } catch (err) {
            console.error('Failed to load transaction history:', err);
            showToast('Gagal memuat riwayat transaksi');
        } finally {
            setIsLoadingHistory(false);
        }
    };

    useEffect(() => {
        if (activeTab === 'transactions') {
            fetchHistoryOrders(
                historyFilter,
                historyStartDate,
                historyEndDate,
                historySearch,
            );
        }
    }, [activeTab, historyFilter]);

    // Client-side search and summary calculation with Status Filter (All, Paid, Refunded)
    const filteredOrders = useMemo(() => {
        let list = Array.isArray(recentOrders) ? recentOrders : [];
        if (historyStatusFilter === 'paid') {
            list = list.filter((ord) => ord?.payment_status !== 'refunded');
        } else if (historyStatusFilter === 'refunded') {
            list = list.filter((ord) => ord?.payment_status === 'refunded');
        }

        if (!historySearch.trim()) return list;
        const q = historySearch.toLowerCase();
        return list.filter(
            (ord) =>
                (ord?.order_number && ord.order_number.toLowerCase().includes(q)) ||
                (ord?.customer_name && ord.customer_name.toLowerCase().includes(q)) ||
                (ord?.customer_phone && ord.customer_phone.includes(q)) ||
                (ord?.refund_reason && ord.refund_reason.toLowerCase().includes(q)),
        );
    }, [recentOrders, historyStatusFilter, historySearch]);

    const historyTotalAmount = useMemo(() => {
        return filteredOrders
            .filter((ord) => ord?.payment_status !== 'refunded')
            .reduce((sum, ord) => sum + (ord?.total_amount || 0), 0);
    }, [filteredOrders]);

    const historyTotalRefunds = useMemo(() => {
        const list = Array.isArray(recentOrders) ? recentOrders : [];
        return list
            .filter((ord) => ord?.payment_status === 'refunded')
            .reduce((sum, ord) => sum + (ord?.refund_amount || ord?.total_amount || 0), 0);
    }, [recentOrders]);

    // --- REFUND HANDLER FUNCTIONS ---
    const handleOpenRefundModal = (order: PosRecentOrder) => {
        if (order.payment_status === 'refunded') {
            showToast('Transaksi ini sudah di-refund sebelumnya.');
            return;
        }
        setSelectedOrderForRefund(order);
        setRefundAmount(order.total_amount);
        setRefundReason('');
        setIsRefundModalOpen(true);
    };

    const handleConfirmRefund = async () => {
        if (!selectedOrderForRefund) return;
        const reason = refundReason.trim();
        if (!reason) {
            alert('Mohon pilih atau masukkan alasan refund / retur transaksi.');
            return;
        }

        const amt = typeof refundAmount === 'number' && refundAmount > 0
            ? refundAmount
            : selectedOrderForRefund.total_amount;

        setIsProcessingRefund(true);
        try {
            // Check if online or offline
            if (!isOnline || manualOffline) {
                // Offline Refund handling
                const updatedOrders = recentOrders.map((ord) => {
                    if (ord.id === selectedOrderForRefund.id || ord.order_number === selectedOrderForRefund.order_number) {
                        return {
                            ...ord,
                            payment_status: 'refunded',
                            payment_status_label: 'Dana Dikembalikan (Refund)',
                            status: 'refunded',
                            status_label: 'Transaksi Di-refund',
                            refund_reason: reason,
                            refund_amount: amt,
                            refunded_at: new Date().toLocaleString('id-ID'),
                            refunded_by_name: cashier.name,
                            payment_details: {
                                ...(ord.payment_details || {}),
                                refunded_at: new Date().toLocaleString('id-ID'),
                                refunded_by_name: cashier.name,
                                refund_reason: reason,
                                refund_amount: amt,
                            },
                        };
                    }
                    return ord;
                });
                setRecentOrders(updatedOrders);
                showToast(`[MODE OFFLINE] Transaksi #${selectedOrderForRefund.order_number} berhasil di-refund.`);
                setIsRefundModalOpen(false);

                // Prepare Receipt for Printing
                const refundReceipt: ReceiptData = {
                    store_name: printerForm.store_name,
                    tagline: printerForm.tagline,
                    address: printerForm.address,
                    phone: printerForm.phone,
                    instagram: printerForm.instagram,
                    order_number: selectedOrderForRefund.order_number,
                    date: new Date().toLocaleString('id-ID'),
                    cashier_name: cashier.name,
                    customer_name: selectedOrderForRefund.customer_name,
                    customer_phone: selectedOrderForRefund.customer_phone,
                    customer_address: selectedOrderForRefund.customer_address,
                    shipping_cost: selectedOrderForRefund.shipping_cost,
                    shipping_courier: selectedOrderForRefund.shipping_courier,
                    items: selectedOrderForRefund.items,
                    subtotal: selectedOrderForRefund.subtotal,
                    discount_amount: selectedOrderForRefund.payment_details?.discount_amount || 0,
                    total_amount: selectedOrderForRefund.total_amount,
                    payment_method_label: selectedOrderForRefund.payment_method_label,
                    footer_note: printerForm.receipt_footer,
                    is_refund: true,
                    refund_reason: reason,
                    refund_amount: amt,
                    refunded_at: new Date().toLocaleString('id-ID'),
                    refunded_by_name: cashier.name,
                };
                setCompletedReceipt(refundReceipt);
                setIsReceiptModalOpen(true);
                return;
            }

            const csrfToken = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '';
            const res = await fetch(`/pos/orders/${selectedOrderForRefund.id}/refund`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    reason: reason,
                    refund_amount: amt,
                }),
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal memproses refund transaksi.');
            }

            // Update recent orders state
            setRecentOrders((prev) =>
                prev.map((ord) =>
                    ord.id === selectedOrderForRefund.id
                        ? {
                              ...ord,
                              ...data.order,
                          }
                        : ord,
                ),
            );

            if (data.cash_drawer) {
                setCashDrawer((prev) => ({
                    ...prev,
                    ...data.cash_drawer,
                }));
            }

            showToast(data.message || 'Refund transaksi berhasil diproses.');
            setIsRefundModalOpen(false);

            // Automatically open Receipt Modal configured for Refund
            const refundReceipt: ReceiptData = {
                store_name: printerForm.store_name,
                tagline: printerForm.tagline,
                address: printerForm.address,
                phone: printerForm.phone,
                instagram: printerForm.instagram,
                order_number: data.order?.order_number || selectedOrderForRefund.order_number,
                date: data.order?.refunded_at || new Date().toLocaleString('id-ID'),
                cashier_name: cashier.name,
                customer_name: selectedOrderForRefund.customer_name,
                customer_phone: selectedOrderForRefund.customer_phone,
                customer_address: selectedOrderForRefund.customer_address,
                shipping_cost: selectedOrderForRefund.shipping_cost,
                shipping_courier: selectedOrderForRefund.shipping_courier,
                items: selectedOrderForRefund.items,
                subtotal: selectedOrderForRefund.subtotal,
                discount_amount: selectedOrderForRefund.payment_details?.discount_amount || 0,
                total_amount: selectedOrderForRefund.total_amount,
                payment_method_label: selectedOrderForRefund.payment_method_label,
                footer_note: printerForm.receipt_footer,
                is_refund: true,
                refund_reason: reason,
                refund_amount: amt,
                refunded_at: data.order?.refunded_at || new Date().toLocaleString('id-ID'),
                refunded_by_name: cashier.name,
            };
            setCompletedReceipt(refundReceipt);
            setIsReceiptModalOpen(true);
        } catch (err: any) {
            alert('Gagal memproses refund: ' + (err.message || 'Terjadi kesalahan sistem'));
        } finally {
            setIsProcessingRefund(false);
        }
    };

    // Add to Cart Logic
    const addToCart = (product: Product, variant: ProductVariant, quantityToAdd: number = 1) => {
        const isPre = Boolean(product.is_preorder || product.stock_status === 'pre_order');
        const vStock = (variant as any).stock !== undefined ? Number((variant as any).stock) : null;

        if (
            !isPre &&
            (product.is_out_of_stock ||
                variant.stock_status === 'out_of_stock' ||
                (vStock !== null && vStock <= 0))
        ) {
            showToast('Produk atau varian ini sedang habis');
            return;
        }

        const cartItemId = `${product.id}-${variant.id}`;
        const existingItem = cart.find((item) => item.id === cartItemId);
        const vLabel = formatVariantLabel(variant.label);
        const vSuffix = vLabel ? ` (${vLabel})` : '';
        const currentQty = existingItem ? existingItem.quantity : 0;
        if (!isPre && vStock !== null && (currentQty + quantityToAdd) > vStock) {
            showToast(`Stok maksimal ${product.name}${vSuffix} hanya ${vStock} pcs`);
            return;
        }

        setCart((prev) => {
            const existing = prev.find((item) => item.id === cartItemId);
            if (existing) {
                return prev.map((item) => {
                    if (item.id === cartItemId) {
                        const newQty = item.quantity + quantityToAdd;
                        const newDisc = recalculateItemDiscount(item, newQty);
                        return {
                            ...item,
                            quantity: newQty,
                            discount_amount: newDisc > 0 ? newDisc : undefined,
                        };
                    }
                    return item;
                });
            }
            return [
                ...prev,
                {
                    id: cartItemId,
                    product_id: product.id,
                    product_name: product.name,
                    variant_id: variant.id,
                    variant_label: variant.label,
                    price: variant.price,
                    quantity: quantityToAdd,
                    image: product.image,
                    warranty: product.warranty ?? null,
                    has_warranty: !!product.has_warranty,
                },
            ];
        });

        const qtySuffix = quantityToAdd > 1 ? ` x${quantityToAdd}` : '';
        showToast(`${product.name}${vSuffix}${qtySuffix} ditambahkan`);
    };

    // Recalculate discount amount when item quantity changes
    const recalculateItemDiscount = (
        item: CartItem,
        newQty: number,
    ): number => {
        if (!item.discount_type || !item.discount_value) return 0;
        const lineGross = item.price * newQty;
        if (item.discount_type === 'percent') {
            const pct = Math.min(100, Math.max(0, item.discount_value));
            return Math.round((lineGross * pct) / 100);
        }
        return Math.min(lineGross, item.discount_value);
    };

    // Click on Product card
    const handleProductClick = (product: Product) => {
        if (product.is_out_of_stock) return;

        if (product.is_fixed_bundle && Array.isArray(product.fixed_bundle_items)) {
            const discountPct = Number(product.discount_percent ?? 0);
            for (const bItem of product.fixed_bundle_items) {
                if (!bItem.is_preorder) {
                    const existingQtyForVariant = cart
                        .filter((c) => c.product_id === bItem.product_id && c.variant_id === bItem.variant_id)
                        .reduce((sum, c) => sum + c.quantity, 0);
                    if (existingQtyForVariant + bItem.quantity > bItem.stock) {
                        const bv = formatVariantLabel(bItem.variant_label);
                        showToast(
                            `Stok ${bItem.product_name}${bv ? ` (${bv})` : ''} tidak mencukupi (tersisa ${bItem.stock} pcs)`,
                        );
                        return;
                    }
                }
            }

            setCart((prev) => {
                const next = [...prev];
                for (const bItem of product.fixed_bundle_items || []) {
                    const cartItemId = `bundle-${product.id}-${bItem.product_id}-${bItem.variant_id}`;
                    const existingIdx = next.findIndex((c) => c.id === cartItemId);
                    if (existingIdx >= 0) {
                        const existing = next[existingIdx];
                        const newQty = existing.quantity + bItem.quantity;
                        const newDisc = recalculateItemDiscount(existing, newQty);
                        next[existingIdx] = {
                            ...existing,
                            quantity: newQty,
                            discount_amount: newDisc > 0 ? newDisc : undefined,
                        };
                    } else {
                        const baseItem: CartItem = {
                            id: cartItemId,
                            product_id: bItem.product_id,
                            product_name: bItem.product_name,
                            variant_id: bItem.variant_id,
                            variant_label: bItem.variant_label,
                            price: bItem.price,
                            quantity: bItem.quantity,
                            image: bItem.image || product.image,
                            cost_price: bItem.cost_price,
                            notes: `Bundling: ${product.name}`,
                            bundle_id: product.id,
                            bundle_name: product.name,
                            bundle_image: product.image,
                            bundle_unit_qty: bItem.quantity,
                            ...(discountPct > 0
                                ? {
                                      discount_type: 'percent' as const,
                                      discount_value: discountPct,
                                  }
                                : {}),
                        };
                        const disc = recalculateItemDiscount(baseItem, bItem.quantity);
                        if (disc > 0) {
                            baseItem.discount_amount = disc;
                        }
                        next.push(baseItem);
                    }
                }
                return next;
            });

            showToast(`Paket ${product.name} ditambahkan`);
            return;
        }

        // Check if C.Y.B.R / BYOB custom blend product
        if (
            product.slug === 'byob' ||
            product.series === 'cybr' ||
            product.series === 'custom-blend' ||
            product.name.toLowerCase().includes('c.y.b.r')
        ) {
            openCybrStudioModal(product);
            return;
        }

        const vars = Array.isArray(product.variants) ? product.variants : [];
        if (vars.length === 1) {
            addToCart(product, vars[0]);
        } else if (vars.length > 1) {
            // Open variant selection modal
            setVariantPickerProduct(product);
        }
    };

    const updateQuantity = (cartItemId: string, delta: number) => {
        setCart((prev) => {
            return prev
                .map((item) => {
                    if (item.id === cartItemId) {
                        let newQty = item.quantity + delta;
                        if (newQty <= 0) return null;
                        if (delta > 0 && item.product_id && item.variant_id) {
                            const prod = products.find((p) => p.id === item.product_id);
                            const isPre = Boolean(prod?.is_preorder || prod?.stock_status === 'pre_order');
                            const vari = prod?.variants?.find((v) => v.id === item.variant_id) as any;
                            if (!isPre && vari && vari.stock !== undefined && newQty > Number(vari.stock)) {
                                const iv = formatVariantLabel(item.variant_label);
                                showToast(`Stok maksimal ${item.product_name}${iv ? ` (${iv})` : ''} hanya ${vari.stock} pcs`);
                                newQty = Math.max(1, Number(vari.stock));
                            }
                        }
                        const newDisc = recalculateItemDiscount(item, newQty);
                        return {
                            ...item,
                            quantity: newQty,
                            discount_amount: newDisc > 0 ? newDisc : undefined,
                        };
                    }
                    return item;
                })
                .filter(Boolean) as CartItem[];
        });
    };

    const updateBundleQuantity = (bundleId: number, delta: number) => {
        const bundleItems = cart.filter((c) => c.bundle_id === bundleId);
        if (bundleItems.length === 0) return;

        if (delta > 0) {
            const bundleProd = products.find((p) => p.id === bundleId);
            for (const bItem of bundleItems) {
                const unitQty = bItem.bundle_unit_qty || 1;
                const prod = products.find((p) => p.id === bItem.product_id);
                const isPre = Boolean(prod?.is_preorder || prod?.stock_status === 'pre_order');
                const vari = prod?.variants?.find((v) => v.id === bItem.variant_id) as any;
                const maxStock = vari && vari.stock !== undefined ? Number(vari.stock) : null;
                if (!isPre && maxStock !== null) {
                    const totalInCartForVariant = cart
                        .filter((c) => c.product_id === bItem.product_id && c.variant_id === bItem.variant_id)
                        .reduce((sum, c) => sum + c.quantity, 0);
                    if (totalInCartForVariant + delta * unitQty > maxStock) {
                        const bv = formatVariantLabel(bItem.variant_label);
                        showToast(
                            `Stok ${bItem.product_name}${bv ? ` (${bv})` : ''} tidak mencukupi (tersisa ${maxStock} pcs)`,
                        );
                        return;
                    }
                }
            }
            if (bundleProd?.stock !== undefined) {
                const firstItem = bundleItems[0];
                const currentPkgQty = Math.max(1, Math.round(firstItem.quantity / (firstItem.bundle_unit_qty || 1)));
                if (currentPkgQty + delta > bundleProd.stock) {
                    showToast(`Stok paket ${bundleProd.name} maksimal ${bundleProd.stock} paket`);
                    return;
                }
            }
        }

        setCart((prev) =>
            prev
                .map((item) => {
                    if (item.bundle_id !== bundleId) return item;
                    const unitQty = item.bundle_unit_qty || 1;
                    const newQty = item.quantity + delta * unitQty;
                    if (newQty <= 0) return null;
                    const newDisc = recalculateItemDiscount(item, newQty);
                    return {
                        ...item,
                        quantity: newQty,
                        discount_amount: newDisc > 0 ? newDisc : undefined,
                    };
                })
                .filter(Boolean) as CartItem[],
        );
    };

    const removeBundle = (bundleId: number) => {
        setCart((prev) => prev.filter((item) => item.bundle_id !== bundleId));
    };

    const clearCart = () => {
        if (cart.length === 0) return;
        if (confirm('Yakin ingin mengosongkan keranjang kasir?')) {
            setCart([]);
            setCartDiscountValue(0);
            setCustomerName('');
            setCustomerPhone('');
            setIsDeliveryOrder(false);
            setShippingCost('');
            setShippingCourier('');
            setCustomerAddress('');
            clearCartStorage();
        }
    };

    // --- DISCOUNT MODAL HANDLERS ---
    const openCartDiscountModal = () => {
        setTempDiscountType(cartDiscountType);
        setTempDiscountValue(
            cartDiscountValue > 0 ? String(cartDiscountValue) : '',
        );
        setIsCartDiscountModalOpen(true);
    };

    const applyCartDiscount = () => {
        const val = parseFloat(tempDiscountValue) || 0;
        setCartDiscountType(tempDiscountType);
        setCartDiscountValue(Math.max(0, val));
        setIsCartDiscountModalOpen(false);
        showToast(
            val > 0
                ? 'Diskon transaksi berhasil diterapkan'
                : 'Diskon transaksi dihapus',
        );
    };

    const clearCartDiscount = () => {
        setCartDiscountValue(0);
        setTempDiscountValue('');
        setIsCartDiscountModalOpen(false);
        showToast('Diskon transaksi dihapus');
    };

    const openItemDiscountModal = (item: CartItem) => {
        setEditingDiscountItem(item);
        setItemDiscountType(item.discount_type || 'percent');
        setItemDiscountValue(
            item.discount_value ? String(item.discount_value) : '',
        );
    };

    const saveItemDiscount = () => {
        if (!editingDiscountItem) return;
        const val = parseFloat(itemDiscountValue) || 0;
        const lineGross =
            editingDiscountItem.price * editingDiscountItem.quantity;

        let calculatedAmount = 0;
        if (val > 0) {
            if (itemDiscountType === 'percent') {
                const pct = Math.min(100, Math.max(0, val));
                calculatedAmount = Math.round((lineGross * pct) / 100);
            } else {
                calculatedAmount = Math.min(lineGross, Math.max(0, val));
            }
        }

        setCart((prev) =>
            prev.map((it) => {
                if (it.id === editingDiscountItem.id) {
                    if (val <= 0 || calculatedAmount <= 0) {
                        const copy = { ...it };
                        delete copy.discount_type;
                        delete copy.discount_value;
                        delete copy.discount_amount;
                        return copy;
                    }
                    return {
                        ...it,
                        discount_type: itemDiscountType,
                        discount_value: val,
                        discount_amount: calculatedAmount,
                    };
                }
                return it;
            }),
        );

        setEditingDiscountItem(null);
        showToast(
            val > 0
                ? `Diskon produk "${editingDiscountItem.product_name}" disimpan (-Rp ${formatRp(calculatedAmount)})`
                : `Diskon produk "${editingDiscountItem.product_name}" dihapus`,
        );
    };

    const removeItemDiscount = (itemId: string) => {
        setCart((prev) =>
            prev.map((it) => {
                if (it.id === itemId) {
                    const copy = { ...it };
                    delete copy.discount_type;
                    delete copy.discount_value;
                    delete copy.discount_amount;
                    return copy;
                }
                return it;
            }),
        );
        showToast('Diskon produk dihapus');
    };

    const openTempPriceModal = (item: CartItem) => {
        setEditingTempPriceItem(item);
        setTempPriceValue(String(item.price));
    };

    const saveTempPrice = () => {
        if (!editingTempPriceItem) return;
        const newPrice = Math.max(0, Number(tempPriceValue) || 0);
        setCart((prev) =>
            prev.map((c) => {
                if (c.id !== editingTempPriceItem.id) return c;
                const orig = c.original_price ?? c.price;
                const newGross = newPrice * c.quantity;
                let updatedDiscountAmount = c.discount_amount || 0;
                if (c.discount_type === 'percent' && c.discount_value) {
                    updatedDiscountAmount = Math.round(
                        (newGross * Math.min(100, Math.max(0, c.discount_value))) / 100,
                    );
                } else if (updatedDiscountAmount > newGross) {
                    updatedDiscountAmount = newGross;
                }
                return {
                    ...c,
                    original_price: orig,
                    price: newPrice,
                    discount_amount: updatedDiscountAmount,
                };
            }),
        );
        showToast(
            `Harga sementara "${editingTempPriceItem.product_name}" diubah menjadi Rp ${formatRp(newPrice)}`,
        );
        setEditingTempPriceItem(null);
    };

    const resetTempPrice = () => {
        if (!editingTempPriceItem) return;
        const orig = editingTempPriceItem.original_price ?? editingTempPriceItem.price;
        setCart((prev) =>
            prev.map((c) => {
                if (c.id !== editingTempPriceItem.id) return c;
                const newGross = orig * c.quantity;
                let updatedDiscountAmount = c.discount_amount || 0;
                if (c.discount_type === 'percent' && c.discount_value) {
                    updatedDiscountAmount = Math.round(
                        (newGross * Math.min(100, Math.max(0, c.discount_value))) / 100,
                    );
                } else if (updatedDiscountAmount > newGross) {
                    updatedDiscountAmount = newGross;
                }
                return {
                    ...c,
                    price: orig,
                    original_price: undefined,
                    discount_amount: updatedDiscountAmount,
                };
            }),
        );
        showToast(`Harga "${editingTempPriceItem.product_name}" dikembalikan ke harga asli`);
        setEditingTempPriceItem(null);
    };

    const showToast = (msg: string) => {
        setFeedbackMessage(msg);
        setTimeout(() => setFeedbackMessage(null), 3000);
    };

    // Open Checkout Modal
    const openCheckout = () => {
        if (cart.length === 0) return;
        setCashTendered(totalAmount);
        setSplitCashAmount('');
        if (paymentMethod === 'cash' && !paymentForm?.enable_cash) {
            if (paymentForm?.enable_qris) setPaymentMethod('qris');
            else if (paymentForm?.enable_debit) setPaymentMethod('debit');
            else if (paymentForm?.enable_bank_transfer)
                setPaymentMethod('bank_transfer');
        }
        setIsCheckoutModalOpen(true);
    };

    // Save transaction in local storage (Offline Mode)
    const saveOfflineTransaction = (payload: any) => {
        const offlineId = `POS-OFF-${Date.now().toString().slice(-6)}-${Math.floor(100 + Math.random() * 900)}`;
        const nowIso = new Date().toISOString();
        const splitCashNum =
            typeof splitCashAmount === 'number' ? Math.max(0, splitCashAmount) : 0;
        const splitNonCashNum = Math.max(0, totalAmount - splitCashNum);
        const splitNonCashLabel =
            splitNonCashMethod === 'qris'
                ? 'QRIS'
                : splitNonCashMethod === 'debit'
                  ? 'Debit EDC'
                  : 'Transfer';
        const paymentLabel =
            paymentMethod === 'cash'
                ? 'Tunai (Offline)'
                : paymentMethod === 'qris'
                  ? 'QRIS (Offline)'
                  : paymentMethod === 'debit'
                    ? 'Debit EDC (Offline)'
                    : paymentMethod === 'split'
                      ? `Split Tunai + ${splitNonCashLabel} (Offline)`
                      : 'Transfer Bank (Offline)';

        const newOfflineOrder: OfflineOrder = {
            offline_id: offlineId,
            created_at: nowIso,
            customer_name: customerName.trim() || 'Pelanggan Kasir',
            customer_phone: customerPhone.trim() || null,
            customer_address: isDeliveryOrder ? customerAddress.trim() : null,
            shipping_cost: numericShippingCost,
            shipping_courier:
                isDeliveryOrder && shippingCourier.trim()
                    ? shippingCourier.trim()
                    : null,
            items: cart.map((i) => ({
                product_id: i.product_id,
                variant_id: i.variant_id,
                product_name: i.product_name,
                variant_label: i.variant_label,
                notes: i.notes || null,
                cost_price: i.cost_price ?? null,
                quantity: i.quantity,
                price: i.price,
                discount_type: i.discount_type,
                discount_value: i.discount_value,
                discount_amount: i.discount_amount || 0,
            })),
            payment_method: paymentMethod,
            cash_tendered:
                paymentMethod === 'cash' ? Number(cashTendered) : null,
            cash_change: paymentMethod === 'cash' ? cashChange : undefined,
            split_cash_amount:
                paymentMethod === 'split' ? splitCashNum : undefined,
            split_non_cash_method:
                paymentMethod === 'split' ? splitNonCashMethod : undefined,
            discount_amount: discountAmount,
            cart_discount_type: cartDiscountType,
            cart_discount_value: cartDiscountValue,
            subtotal: subtotal,
            total_amount: totalAmount,
            notes: 'Transaksi Offline POS',
        };

        const updated = [newOfflineOrder, ...offlineOrders];
        setOfflineOrders(updated);
        try {
            localStorage.setItem(
                POS_OFFLINE_ORDERS_STORAGE_KEY,
                JSON.stringify(updated),
            );
        } catch (e) {
            console.error('Gagal simpan offline order:', e);
        }

        const receipt: ReceiptData = {
            store_name: printerForm.store_name,
            tagline: printerForm.tagline,
            address: printerForm.address,
            phone: printerForm.phone,
            instagram: printerForm.instagram,
            order_number: offlineId,
            date: new Date().toLocaleString('id-ID'),
            cashier_name: cashier.name,
            customer_name: newOfflineOrder.customer_name,
            customer_phone: newOfflineOrder.customer_phone || '-',
            customer_address: newOfflineOrder.customer_address || undefined,
            shipping_cost: numericShippingCost,
            shipping_courier: newOfflineOrder.shipping_courier || undefined,
            items: cart.map((i) => ({
                product_name: i.product_name,
                variant_label: i.variant_label,
                image: i.image,
                price: i.price,
                quantity: i.quantity,
                subtotal: i.price * i.quantity - (i.discount_amount || 0),
                discount_amount: i.discount_amount,
                custom_notes: i.notes || null,
                bundle_id: i.bundle_id,
                bundle_name: i.bundle_name,
                bundle_unit_qty: i.bundle_unit_qty,
            })),
            subtotal: subtotal,
            discount_amount: discountAmount,
            total_amount: totalAmount,
            payment_method_label: paymentLabel,
            cash_tendered:
                paymentMethod === 'cash' ? Number(cashTendered) : undefined,
            cash_change: paymentMethod === 'cash' ? cashChange : undefined,
            split_payment:
                paymentMethod === 'split'
                    ? {
                          cash_amount: splitCashNum,
                          non_cash_method: splitNonCashMethod,
                          non_cash_amount: splitNonCashNum,
                      }
                    : undefined,
            footer_note:
                (printerForm.receipt_footer || '') +
                '\n* [MODE OFFLINE - TERSIMPAN DI KASIR] *',
        };

        setCompletedReceipt(receipt);
        setIsCheckoutModalOpen(false);
        setIsReceiptModalOpen(true);

        setRecentOrders((prev) => [
            {
                id: Date.now(),
                order_number: offlineId,
                customer_name: newOfflineOrder.customer_name,
                customer_phone: newOfflineOrder.customer_phone || undefined,
                customer_address: newOfflineOrder.customer_address || undefined,
                shipping_cost: numericShippingCost,
                shipping_courier: newOfflineOrder.shipping_courier || undefined,
                total_amount: totalAmount,
                subtotal: subtotal,
                payment_method: paymentMethod,
                payment_method_label: paymentLabel,
                created_at: 'Offline (Pending Sync)',
                items_count: totalItemsCount,
                items: receipt.items,
            },
            ...prev,
        ]);

        if (paymentMethod === 'cash') {
            setCashDrawer((prev) => ({
                ...prev,
                cash_sales: prev.cash_sales + totalAmount,
                net_cash: prev.net_cash + totalAmount,
            }));
        } else if (paymentMethod === 'split') {
            setCashDrawer((prev) => ({
                ...prev,
                cash_sales: prev.cash_sales + splitCashNum,
                net_cash: prev.net_cash + splitCashNum,
            }));
        }

        setCart([]);
        setCartDiscountValue(0);
        setCustomerName('');
        setCustomerPhone('');
        setIsDeliveryOrder(false);
        setShippingCost('');
        setShippingCourier('');
        setCustomerAddress('');
        clearCartStorage();

        if (printerForm.auto_print) {
            requestAnimationFrame(() => {
                if (connectedBtPrinter || getSavedBluetoothPrinter()) {
                    handleBluetoothPrint(receipt);
                } else {
                    printThermalWeb(receipt, printerForm);
                }
            });
        }

        showToast('Transaksi disimpan di memori kasir (Mode Offline).');
    };

    // Process POS Checkout
    const handleProcessCheckout = async () => {
        if (cart.length === 0 || isSubmitting) return;

        if (paymentMethod === 'cash') {
            const tendered =
                typeof cashTendered === 'number' ? cashTendered : 0;
            if (tendered < totalAmount) {
                alert('Uang tunai yang diterima kurang dari total tagihan!');
                return;
            }
        } else if (paymentMethod === 'split') {
            const splitCashNum =
                typeof splitCashAmount === 'number' ? splitCashAmount : 0;
            if (splitCashNum <= 0 || splitCashNum >= totalAmount) {
                alert(
                    'Untuk pembayaran split, nominal tunai harus lebih dari Rp 0 dan kurang dari total tagihan!',
                );
                return;
            }
        }

        setIsSubmitting(true);
        try {
            const payload = {
                items: cart.map((i) => ({
                    product_id: i.product_id,
                    variant_id: i.variant_id,
                    product_name: i.product_name,
                    variant_label: i.variant_label,
                    cost_price: i.cost_price ?? null,
                    notes: i.notes || null,
                    is_manual: !!i.is_manual,
                    quantity: i.quantity,
                    price: i.price,
                    discount_type: i.discount_type,
                    discount_value: i.discount_value,
                    discount_amount: i.discount_amount || 0,
                    serial_numbers: (i.serial_numbers || []).map((s) => s.trim()).filter(Boolean),
                })),
                payment_method: paymentMethod,
                cash_tendered: paymentMethod === 'cash' ? cashTendered : null,
                split_cash_amount:
                    paymentMethod === 'split'
                        ? Number(splitCashAmount || 0)
                        : null,
                split_non_cash_method:
                    paymentMethod === 'split' ? splitNonCashMethod : null,
                discount_amount: cartDiscountAmount,
                cart_discount_type: cartDiscountType,
                cart_discount_value: cartDiscountValue,
                customer_name: customerName.trim() || 'Pelanggan Kasir',
                customer_phone: customerPhone.trim() || null,
                customer_address: isDeliveryOrder
                    ? customerAddress.trim()
                    : null,
                shipping_cost: numericShippingCost,
                shipping_courier:
                    isDeliveryOrder && shippingCourier.trim()
                        ? shippingCourier.trim()
                        : null,
                hold_stock: holdStock,
            };

            if (isEffectiveOffline) {
                saveOfflineTransaction(payload);
                return;
            }

            try {
                const csrfToken =
                    (
                        document.querySelector(
                            'meta[name="csrf-token"]',
                        ) as HTMLMetaElement
                    )?.content || '';
                const res = await fetch('/pos/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(
                        data.message || 'Gagal memproses transaksi kasir',
                    );
                }

                // Success! Build receipt
                const receipt: ReceiptData = {
                    store_name: printerForm.store_name,
                    tagline: printerForm.tagline,
                    address: printerForm.address,
                    phone: printerForm.phone,
                    instagram: printerForm.instagram,
                    order_number: data.order.order_number,
                    date: data.order.created_at,
                    cashier_name: cashier.name,
                    customer_name: data.order.customer_name,
                    customer_phone: data.order.customer_phone,
                    customer_address:
                        data.order.customer_address ||
                        (isDeliveryOrder ? customerAddress : undefined),
                    shipping_cost:
                        data.order.shipping_cost ?? numericShippingCost,
                    shipping_courier:
                        data.order.shipping_courier ||
                        (isDeliveryOrder ? shippingCourier : undefined),
                    items: cart.map((i, idx) => ({
                        product_name: i.product_name,
                        variant_label: i.variant_label,
                        image: i.image,
                        price: i.price,
                        quantity: i.quantity,
                        subtotal:
                            i.price * i.quantity - (i.discount_amount || 0),
                        discount_amount: i.discount_amount,
                        custom_notes: i.notes || null,
                        serial_numbers:
                            data.order?.items?.[idx]?.serial_numbers ??
                            (i.serial_numbers || []).map((s) => s.trim()).filter(Boolean),
                        bundle_id: i.bundle_id,
                        bundle_name: i.bundle_name,
                        bundle_unit_qty: i.bundle_unit_qty,
                    })),
                    subtotal: subtotal,
                    discount_amount: discountAmount,
                    total_amount: totalAmount,
                    payment_method_label: data.order.payment_method_label,
                    cash_tendered:
                        paymentMethod === 'cash'
                            ? Number(cashTendered)
                            : undefined,
                    cash_change:
                        paymentMethod === 'cash' ? cashChange : undefined,
                    split_payment: data.order.split_payment ?? undefined,
                    footer_note: printerForm.receipt_footer,
                };

                setCompletedReceipt(receipt);
                setIsCheckoutModalOpen(false);
                setIsReceiptModalOpen(true);

                // Add to recent orders in UI
                setRecentOrders((prev) => [
                    {
                        id: data.order.id,
                        order_number: data.order.order_number,
                        customer_name: data.order.customer_name,
                        customer_phone: data.order.customer_phone,
                        customer_address: data.order.customer_address,
                        shipping_cost: data.order.shipping_cost,
                        shipping_courier: data.order.shipping_courier,
                        total_amount: totalAmount,
                        subtotal: subtotal,
                        payment_method: paymentMethod,
                        payment_method_label: data.order.payment_method_label,
                        created_at: 'Baru Saja',
                        items_count: totalItemsCount,
                        items: receipt.items,
                    },
                    ...prev,
                ]);

                // Update cash drawer state if cash or split
                if (paymentMethod === 'cash') {
                    setCashDrawer((prev) => ({
                        ...prev,
                        cash_sales: prev.cash_sales + totalAmount,
                        net_cash: prev.net_cash + totalAmount,
                    }));
                } else if (paymentMethod === 'split') {
                    const splitCashPortion =
                        Number(data.order?.split_payment?.cash_amount ?? splitCashAmount) || 0;
                    setCashDrawer((prev) => ({
                        ...prev,
                        cash_sales: prev.cash_sales + splitCashPortion,
                        net_cash: prev.net_cash + splitCashPortion,
                    }));
                }

                // Clear Cart & Discounts
                setCart([]);
                setCartDiscountValue(0);
                setCustomerName('');
                setCustomerPhone('');
                setIsDeliveryOrder(false);
                setShippingCost('');
                setShippingCourier('');
                setCustomerAddress('');
                clearCartStorage();

                // Deduct local product stock immediately in POS state
                setProducts((prev) => {
                    const updated = prev.map((prod) => {
                        const itemsForProd = cart.filter((c) => c.product_id === prod.id);
                        if (itemsForProd.length === 0) return prod;

                        const isPreProd = Boolean(prod.is_preorder || prod.stock_status === 'pre_order');
                        const updatedVars = (prod.variants || []).map((v) => {
                            const cItem = itemsForProd.find((c) => c.variant_id === v.id);
                            if (!cItem) return v;
                            const newVStock = Math.max(0, (v.stock ?? 0) - cItem.quantity);
                            return {
                                ...v,
                                stock: newVStock,
                                stock_status: isPreProd
                                    ? v.stock_status === 'out_of_stock'
                                        ? 'out_of_stock'
                                        : 'pre_order'
                                    : newVStock > 0
                                      ? 'in_stock'
                                      : 'out_of_stock',
                            };
                        });

                        const newPStock = updatedVars.length > 0
                            ? updatedVars.reduce((acc, v) => acc + (v.stock ?? 0), 0)
                            : Math.max(0, (prod.stock ?? 0) - itemsForProd.reduce((acc, c) => acc + c.quantity, 0));

                        return {
                            ...prod,
                            stock: newPStock,
                            stock_status: isPreProd
                                ? prod.stock_status === 'out_of_stock'
                                    ? 'out_of_stock'
                                    : 'pre_order'
                                : newPStock > 0
                                  ? 'in_stock'
                                  : 'out_of_stock',
                            is_out_of_stock: isPreProd ? prod.stock_status === 'out_of_stock' : newPStock <= 0,
                            variants: updatedVars,
                        };
                    });

                    window.setTimeout(() => {
                        try {
                            localStorage.setItem(
                                POS_CACHED_CATALOG_STORAGE_KEY,
                                JSON.stringify({
                                    products: updated,
                                    categories,
                                    updated_at: new Date().toISOString(),
                                }),
                            );
                        } catch (e) {}
                    }, 500);

                    return updated;
                });

                // Auto-print if enabled (run on next animation frame so modal transition doesn't contend)
                if (printerForm.auto_print) {
                    requestAnimationFrame(() => {
                        if (connectedBtPrinter || getSavedBluetoothPrinter()) {
                            handleBluetoothPrint(receipt);
                        } else {
                            printThermalWeb(receipt, printerForm);
                        }
                    });
                }
            } catch (netErr: any) {
                // If offline / network error, fallback automatically to offline mode
                if (
                    !navigator.onLine ||
                    !isOnline ||
                    netErr.message?.includes('fetch') ||
                    netErr.message?.includes('Failed to fetch') ||
                    netErr.message?.includes('NetworkError')
                ) {
                    console.warn(
                        'Network issue during checkout, falling back to offline storage:',
                        netErr,
                    );
                    saveOfflineTransaction(payload);
                    return;
                }
                throw netErr;
            }
        } catch (err: any) {
            alert('Terjadi kesalahan: ' + err.message);
        } finally {
            setIsSubmitting(false);
        }
    };

    // Synchronize offline orders batch to server (Auto-Sync & Manual Upload)
    const syncOfflineOrdersToServer = async (manualTrigger = false) => {
        if (offlineOrders.length === 0) {
            if (manualTrigger)
                showToast('Semua transaksi offline sudah tersinkronkan.');
            return;
        }
        if (!navigator.onLine && !manualTrigger) return;

        setIsSyncing(true);
        setSyncStatusMessage(
            `Mengunggah ${offlineOrders.length} transaksi offline ke server...`,
        );
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/sync-offline-orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    orders: offlineOrders,
                }),
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(
                    data.message || 'Gagal menyinkronkan transaksi offline',
                );
            }

            const count = offlineOrders.length;
            setOfflineOrders([]);
            localStorage.removeItem(POS_OFFLINE_ORDERS_STORAGE_KEY);
            setSyncStatusMessage(
                `Berhasil menyinkronkan ${count} transaksi ke database server.`,
            );
            showToast(
                `Berhasil! ${count} transaksi offline telah disinkronkan ke database server.`,
            );
        } catch (err: any) {
            console.error('Sync offline orders error:', err);
            setSyncStatusMessage('Gagal sinkronisasi: ' + err.message);
            if (manualTrigger) {
                alert('Gagal menyinkronkan data ke server: ' + err.message);
            }
        } finally {
            setIsSyncing(false);
        }
    };

    // Auto-sync when online and there are offline orders
    useEffect(() => {
        if (
            isOnline &&
            !manualOffline &&
            offlineOrders.length > 0 &&
            !isSyncing
        ) {
            const timer = setTimeout(() => {
                syncOfflineOrdersToServer();
            }, 1200);
            return () => clearTimeout(timer);
        }
    }, [isOnline, manualOffline, offlineOrders.length, isSyncing]);

    // Periodic auto-sync check every 25 seconds when online
    useEffect(() => {
        if (typeof window === 'undefined') return;
        const interval = setInterval(() => {
            if (
                navigator.onLine &&
                !manualOffline &&
                offlineOrders.length > 0 &&
                !isSyncing
            ) {
                syncOfflineOrdersToServer();
            }
        }, 25000);
        return () => clearInterval(interval);
    }, [manualOffline, offlineOrders.length, isSyncing]);

    // Pull catalog data from server (Tombol Download Data)
    const pullLatestCatalogData = async (downloadFile = false) => {
        setIsDownloadingCatalog(true);
        try {
            if (downloadFile) {
                window.location.href = '/pos/catalog?download=1';
                showToast('Mengunduh berkas backup katalog JSON...');
                return;
            }

            const res = await fetch('/pos/catalog');
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menarik katalog');
            }

            const normalizedProducts = Array.isArray(data.products)
                ? data.products.map(normalizePosProduct)
                : [];
            if (normalizedProducts.length > 0) {
                setProducts(normalizedProducts);
            }
            if (Array.isArray(data.categories) && data.categories.length > 0) {
                setCategories(data.categories);
            }

            const nowIso = new Date().toISOString();
            setLastCatalogSync(nowIso);
            localStorage.setItem(
                POS_CACHED_CATALOG_STORAGE_KEY,
                JSON.stringify({
                    products: normalizedProducts,
                    categories: data.categories,
                    updated_at: nowIso,
                }),
            );

            precacheProductImages(normalizedProducts);

            showToast(
                `Berhasil menarik ${data.products?.length || 0} produk dari database dan menyimpan gambar ke cache offline.`,
            );
        } catch (err: any) {
            console.error('Gagal menarik katalog:', err);
            alert('Gagal menarik data dari server: ' + err.message);
        } finally {
            setIsDownloadingCatalog(false);
        }
    };

    // Auto-refresh catalog when navigating to inventory tab
    useEffect(() => {
        if (activeTab === 'inventory') {
            pullLatestCatalogData(false);
        }
    }, [activeTab]);

    // Export offline orders to JSON file
    const exportOfflineOrdersToFile = () => {
        if (offlineOrders.length === 0) {
            alert('Belum ada transaksi offline yang tersimpan.');
            return;
        }
        const filename = `sanubari_pos_penjualan_offline_${new Date().toISOString().replace(/[:.]/g, '-')}.json`;
        const jsonStr = JSON.stringify(
            {
                exported_at: new Date().toISOString(),
                source: 'sanubari_pos_offline',
                cashier: cashier.name,
                orders_count: offlineOrders.length,
                orders: offlineOrders,
            },
            null,
            2,
        );
        const blob = new Blob([jsonStr], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast(
            `File backup penjualan (${offlineOrders.length} transaksi) berhasil diunduh.`,
        );
    };

    // Upload & import JSON file to server (Tombol Import Penjualan)
    const handleImportOrdersFile = async (
        e: React.ChangeEvent<HTMLInputElement>,
    ) => {
        const file = e.target.files?.[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('file', file);

        setIsSyncing(true);
        setSyncStatusMessage(
            'Sedang mengimpor berkas penjualan ke database...',
        );
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/import-orders', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(
                    data.message || 'Gagal mengimpor file penjualan.',
                );
            }

            showToast(
                data.message || 'Data penjualan berhasil diimpor ke database!',
            );
            setSyncStatusMessage(data.message);
        } catch (err: any) {
            console.error('Import error:', err);
            alert('Gagal mengimpor file penjualan: ' + err.message);
        } finally {
            setIsSyncing(false);
            e.target.value = '';
        }
    };

    // Sinkronisasi data & Reload aplikasi POS
    const handleSyncAndReload = async () => {
        setIsReloadingApp(true);
        showToast('Menyinkronkan data & memuat ulang aplikasi...');
        try {
            if (navigator.onLine && offlineOrders.length > 0) {
                await syncOfflineOrdersToServer(false);
            }
        } catch (err) {
            console.error('Sinkronisasi sebelum reload gagal:', err);
        }
        setTimeout(() => {
            window.location.reload();
        }, 350);
    };

    // =========================================================================
    // USB & WINDOWS POS PRINTER MANAGER (WINDOWS DESKTOP & WEBUSB)
    // =========================================================================
    const [connectedUsbPrinter, setConnectedUsbPrinter] = useState<UsbPrinterDevice | null>(() => getSavedUsbPrinter());
    const [availableWindowsPrinters, setAvailableWindowsPrinters] = useState<WindowsPrinterItem[]>([]);
    const [isLoadingWindowsPrinters, setIsLoadingWindowsPrinters] = useState(false);
    const [isUsbConnecting, setIsUsbConnecting] = useState(false);
    const [isUsbTesting, setIsUsbTesting] = useState(false);

    const refreshWindowsPrinters = async () => {
        setIsLoadingWindowsPrinters(true);
        try {
            const list = await getAvailableWindowsPrinters();
            setAvailableWindowsPrinters(list);
            if (list.length > 0) {
                setPrinterForm((prev) => {
                    if (prev.printer_name && list.some((p) => p.name.toLowerCase() === prev.printer_name?.toLowerCase())) {
                        return prev;
                    }
                    const def = list.find((p) => p.isDefault) || list[0];
                    return {
                        ...prev,
                        printer_name: def?.name || prev.printer_name,
                        usb_printer_name: def?.name || prev.usb_printer_name,
                    };
                });
            }
        } catch (err) {
            console.warn('Gagal memuat printer Windows:', err);
        } finally {
            setIsLoadingWindowsPrinters(false);
        }
    };

    useEffect(() => {
        if (isElectronDesktop()) {
            refreshWindowsPrinters();
        }
        reconnectSavedUsbPrinter().then((ok) => {
            if (ok) {
                setConnectedUsbPrinter(getSavedUsbPrinter());
            }
        });
    }, []);

    const handleConnectUsbPrinter = async () => {
        setIsUsbConnecting(true);
        try {
            const device = await scanAndConnectUsbPrinter();
            if (device) {
                setConnectedUsbPrinter(device);
                setPrinterForm((prev) => ({
                    ...prev,
                    connection_type: 'usb_direct',
                    usb_device_name: device.name,
                    usb_vendor_id: device.vendorId,
                    usb_product_id: device.productId,
                    usb_serial_number: device.serialNumber,
                    printer_name: device.name,
                }));
                showToast(`✓ Printer USB terhubung: ${device.name}`);
            }
        } catch (err: any) {
            showToast(`Gagal menyambungkan USB: ${err.message || 'Dibatalkan'}`);
        } finally {
            setIsUsbConnecting(false);
        }
    };

    const handleDisconnectUsbPrinter = () => {
        disconnectUsbPrinter();
        setConnectedUsbPrinter(null);
        setPrinterForm((prev) => ({
            ...prev,
            connection_type: 'system',
            usb_device_name: '',
        }));
        showToast('Koneksi printer USB diputuskan.');
    };

    // =========================================================================
    // BLUETOOTH PRINTER SCANNER & CONNECTION MANAGER (ANDROID APK & WEB BT)
    // =========================================================================
    const [isBtScannerModalOpen, setIsBtScannerModalOpen] = useState(false);
    const [btDevices, setBtDevices] = useState<BluetoothPrinterDevice[]>([]);
    const [connectedBtPrinter, setConnectedBtPrinter] =
        useState<BluetoothPrinterDevice | null>(() => getSavedBluetoothPrinter());
    const [isBtScanning, setIsBtScanning] = useState(false);
    const [connectingBtAddress, setConnectingBtAddress] = useState<string | null>(null);
    const [isBtPrinting, setIsBtPrinting] = useState(false);
    const [pendingBtReceipt, setPendingBtReceipt] = useState<ReceiptData | null>(null);
    const [btStatusMessage, setBtStatusMessage] = useState<string | null>(null);

    const refreshNativeBtDevices = () => {
        if (!isAndroidNativeBluetoothAvailable()) return;
        const list = getAndroidBluetoothDevices();
        setBtDevices(list);
        const saved = getSavedBluetoothPrinter();
        if (saved) {
            setConnectedBtPrinter(saved);
        }
    };

    useEffect(() => {
        const saved = getSavedBluetoothPrinter();
        if (saved) {
            setConnectedBtPrinter(saved);
        }

        const onDeviceFound = (e: Event) => {
            const detail = (e as CustomEvent).detail as BluetoothPrinterDevice;
            if (!detail || !detail.address) return;
            setBtDevices((prev) => {
                const existsIdx = prev.findIndex(
                    (d) => d.address.toLowerCase() === detail.address.toLowerCase(),
                );
                let next: BluetoothPrinterDevice[];
                if (existsIdx >= 0) {
                    next = [...prev];
                    next[existsIdx] = { ...next[existsIdx], ...detail };
                } else {
                    next = [...prev, detail];
                }
                return next.sort((a, b) => {
                    if (a.connected && !b.connected) return -1;
                    if (!a.connected && b.connected) return 1;
                    if (a.isPrinter && !b.isPrinter) return -1;
                    if (!a.isPrinter && b.isPrinter) return 1;
                    if (a.bonded && !b.bonded) return -1;
                    if (!a.bonded && b.bonded) return 1;
                    return (a.name || '').localeCompare(b.name || '');
                });
            });
        };

        const onDiscoveryState = (e: Event) => {
            const detail = (e as CustomEvent).detail;
            setIsBtScanning(Boolean(detail?.discovering));
        };

        const onBondChanged = () => {
            refreshNativeBtDevices();
        };

        const onPermissionChanged = (e: Event) => {
            const detail = (e as CustomEvent).detail;
            if (detail?.granted) {
                refreshNativeBtDevices();
                startAndroidBluetoothScan();
            }
        };

        window.addEventListener('sanubari-bt-device-found', onDeviceFound);
        window.addEventListener('sanubari-bt-discovery-state', onDiscoveryState);
        window.addEventListener('sanubari-bt-bond-changed', onBondChanged);
        window.addEventListener('sanubari-bt-permission-changed', onPermissionChanged);

        return () => {
            window.removeEventListener('sanubari-bt-device-found', onDeviceFound);
            window.removeEventListener('sanubari-bt-discovery-state', onDiscoveryState);
            window.removeEventListener('sanubari-bt-bond-changed', onBondChanged);
            window.removeEventListener('sanubari-bt-permission-changed', onPermissionChanged);
        };
    }, []);

    const openBluetoothScannerModal = (receiptToPrint?: ReceiptData | null) => {
        setPendingBtReceipt(receiptToPrint || null);
        setBtStatusMessage(null);
        setIsBtScannerModalOpen(true);

        if (isAndroidNativeBluetoothAvailable()) {
            refreshNativeBtDevices();
            setIsBtScanning(true);
            startAndroidBluetoothScan();
        }
    };

    const closeBluetoothScannerModal = () => {
        if (isAndroidNativeBluetoothAvailable()) {
            stopAndroidBluetoothScan();
        }
        setIsBtScanning(false);
        setIsBtScannerModalOpen(false);
    };

    const handleStartBtScan = async () => {
        setBtStatusMessage(null);
        if (isAndroidNativeBluetoothAvailable()) {
            refreshNativeBtDevices();
            setIsBtScanning(true);
            startAndroidBluetoothScan();
            return;
        }

        if (isWebBluetoothAvailable()) {
            try {
                setIsBtScanning(true);
                setBtStatusMessage('Membuka pemindai Bluetooth browser...');
                const dev = await scanAndConnectWebBluetoothPrinter();
                setIsBtScanning(false);
                if (dev) {
                    setConnectedBtPrinter(dev);
                    setBtDevices((prev) => {
                        const filtered = prev.filter((d) => d.address !== dev.address);
                        return [dev, ...filtered];
                    });
                    setBtStatusMessage(`✓ Terhubung ke ${dev.name}`);
                    showToast(`✓ Printer Bluetooth terhubung: ${dev.name}`);
                    if (pendingBtReceipt) {
                        const receipt = pendingBtReceipt;
                        setPendingBtReceipt(null);
                        await executeDirectBtPrint(receipt, dev.address);
                        setIsBtScannerModalOpen(false);
                    }
                } else {
                    setBtStatusMessage('Pemindaian dibatalkan.');
                }
            } catch (err: any) {
                setIsBtScanning(false);
                setBtStatusMessage('Gagal menghubungkan Bluetooth: ' + (err?.message || 'Error'));
            }
        }
    };

    const executeDirectBtPrint = async (receipt: ReceiptData, targetAddr?: string) => {
        setIsBtPrinting(true);
        try {
            showToast('Mencetak struk ke printer Bluetooth...');
            const success = await printThermalBluetooth(receipt, printerForm, targetAddr);
            if (success) {
                showToast('✓ Struk berhasil dicetak ke printer Bluetooth!');
                return true;
            }
            return false;
        } finally {
            setIsBtPrinting(false);
        }
    };

    const handleConnectAndroidBtDevice = async (device: BluetoothPrinterDevice) => {
        setConnectingBtAddress(device.address);
        setBtStatusMessage(`Menghubungkan ke ${device.name}...`);
        try {
            const res = await connectAndroidBluetoothPrinter(device.address);
            setConnectingBtAddress(null);
            if (res.success) {
                const connectedDev: BluetoothPrinterDevice = {
                    ...device,
                    name: res.name || device.name,
                    address: res.address || device.address,
                    bonded: true,
                    connected: true,
                    source: 'android-native',
                };
                setConnectedBtPrinter(connectedDev);
                setBtDevices((prev) =>
                    prev.map((d) => ({
                        ...d,
                        connected: d.address.toLowerCase() === connectedDev.address.toLowerCase(),
                        bonded:
                            d.address.toLowerCase() === connectedDev.address.toLowerCase()
                                ? true
                                : d.bonded,
                    })),
                );
                setBtStatusMessage(`✓ Terhubung ke ${connectedDev.name}`);
                showToast(`✓ Terhubung ke printer ${connectedDev.name}`);

                if (pendingBtReceipt) {
                    const receipt = pendingBtReceipt;
                    setPendingBtReceipt(null);
                    try {
                        await executeDirectBtPrint(receipt, connectedDev.address);
                        closeBluetoothScannerModal();
                    } catch (printErr: any) {
                        setBtStatusMessage('Terhubung, namun gagal mencetak: ' + printErr.message);
                    }
                }
            } else {
                setBtStatusMessage(res.message);
            }
        } catch (err: any) {
            setConnectingBtAddress(null);
            setBtStatusMessage(err?.message || 'Gagal menghubungkan ke perangkat Bluetooth.');
        }
    };

    const handleDisconnectBtPrinter = () => {
        disconnectBluetoothPrinter();
        setConnectedBtPrinter(null);
        setBtDevices((prev) => prev.map((d) => ({ ...d, connected: false })));
        setBtStatusMessage('Koneksi printer Bluetooth telah diputuskan.');
        showToast('Koneksi printer Bluetooth diputuskan.');
    };

    // Bluetooth ESC/POS print handler
    const handleBluetoothPrint = async (receipt: ReceiptData) => {
        // 1. Native Android POS APK Mode
        if (isAndroidNativeBluetoothAvailable()) {
            const saved = connectedBtPrinter || getSavedBluetoothPrinter();
            if (!saved || !saved.address) {
                openBluetoothScannerModal(receipt);
                return;
            }

            try {
                await executeDirectBtPrint(receipt, saved.address);
            } catch (err: any) {
                setBtStatusMessage(err?.message || 'Koneksi printer terputus. Silakan pilih/hubungkan ulang printer.');
                openBluetoothScannerModal(receipt);
            }
            return;
        }

        // 2. Web Bluetooth Mode (Chrome Android / Desktop)
        if (isWebBluetoothAvailable()) {
            if (connectedBtPrinter && connectedBtPrinter.source === 'web-bluetooth') {
                try {
                    const ok = await executeDirectBtPrint(receipt);
                    if (ok) return;
                } catch {
                    // Fall back to opening modal
                }
            }
            openBluetoothScannerModal(receipt);
            return;
        }

        // 3. Fallback Mode (WebView without native bridge yet): open in-app Bluetooth manager modal
        openBluetoothScannerModal(receipt);
    };

    // Buat data sampel struk untuk pratinjau live di aplikasi POS
    const getSampleTestReceipt = (): ReceiptData => {
        return {
            store_name: printerForm.store_name || 'Alat Kopi Malang',
            tagline: printerForm.tagline || 'Close to Your Every Brew',
            address:
                printerForm.address ||
                'Ruko Tlogomas Square Kav 34, Jl. Raya Tlogomas, Lowokwaru, Malang',
            phone: printerForm.phone || '+6282132095241',
            instagram: printerForm.instagram || '@alat_kopi_malang',
            order_number:
                'TEST-' + (printerForm.paper_width === '80mm' ? '80' : '58'),
            date:
                new Date().toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                }) +
                ' ' +
                new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                }),
            cashier_name: cashier.name,
            customer_name: 'Pelanggan Kasir',
            items: [
                {
                    product_name: 'Flores Bajawa Washed Medium Dark',
                    variant_label: '200g - Biji Kopi',
                    price: 75000,
                    quantity: 1,
                    subtotal: 75000,
                },
                {
                    product_name: 'Drip Bag Coffee Blend Series',
                    variant_label: 'Box isi 5',
                    price: 45000,
                    quantity: 2,
                    subtotal: 90000,
                },
            ],
            subtotal: 165000,
            discount_amount: 15000,
            total_amount: 150000,
            payment_method_label: 'QRIS Kasir',
            cash_tendered: 0,
            cash_change: 0,
            footer_note:
                printerForm.receipt_footer ||
                'Terima kasih atas kunjungannya!\nFreshly Roasted with Heart.',
        };
    };

    // Buka Pratinjau Struk langsung di aplikasi POS (Bukan dari Chrome)
    const handlePreviewReceipt = (receiptToPreview?: ReceiptData) => {
        setCompletedReceipt(receiptToPreview || getSampleTestReceipt());
        setIsReceiptModalOpen(true);
    };

    // Jalankan Test Print thermal printer ke hardware fisik
    const handleRunTestPrint = async (method: 'web' | 'bluetooth' | 'usb_direct' = 'web') => {
        const testReceipt = getSampleTestReceipt();

        if (method === 'usb_direct') {
            setIsUsbTesting(true);
            try {
                const ok = await printThermalUsbDirect(testReceipt, printerForm);
                if (ok) {
                    showToast('✓ Tes cetak berhasil dikirim langsung ke printer USB!');
                }
            } catch (err: any) {
                showToast(`Gagal tes cetak USB: ${err.message || 'Error'}`);
            } finally {
                setIsUsbTesting(false);
            }
        } else if (method === 'web') {
            printThermalWeb(testReceipt, printerForm);
            showToast(`Mengirim tes cetak ke printer Windows: ${printerForm.printer_name || 'Default'}`);
        } else {
            handleBluetoothPrint(testReceipt);
        }
    };

    // Reset pengaturan printer ke default perangkat ini
    const handleResetPrinterDefaults = () => {
        if (
            confirm(
                'Kembalikan konfigurasi printer dan margin struk pada perangkat ini ke pengaturan standar (default)?',
            )
        ) {
            try {
                if (typeof window !== 'undefined' && window.localStorage) {
                    window.localStorage.removeItem(POS_DEVICE_PRINTER_STORAGE_KEY);
                }
            } catch (e) {}

            const baseSettings: PrinterSettings = {
                ...defaultPrinterSettings,
                ...(initialPrinterSettings || initialSettings?.printer),
            };
            setPrinterForm(baseSettings);
            showToast('Pengaturan printer pada perangkat ini dikembalikan ke default.');
        }
    };

    // Save Printer Settings (Disimpan khusus pada device/browser staf ini agar tidak saling menimpa antar kasir)
    const handleSavePrinterSettings = async () => {
        setIsSavingSettings(true);
        try {
            // 1. Simpan langsung ke localStorage device staf ini
            if (typeof window !== 'undefined' && window.localStorage) {
                window.localStorage.setItem(
                    POS_DEVICE_PRINTER_STORAGE_KEY,
                    JSON.stringify(printerForm),
                );
            }
            // 2. Sinkronkan info toko & slogan struk ke server agar Customer Display ikut terupdate
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            await fetch('/pos/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'printer',
                    settings: printerForm,
                }),
            }).catch(() => {});
            showToast('Pengaturan printer & struk berhasil disimpan.');
        } catch (err: any) {
            alert('Error menyimpan pengaturan printer: ' + err.message);
        } finally {
            setIsSavingSettings(false);
        }
    };

    // Save Payment Settings
    const handleSavePaymentSettings = async () => {
        setIsSavingSettings(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'payment',
                    settings: paymentForm,
                }),
            });
            const data = await res.json();
            if (!res.ok)
                throw new Error(
                    data.message || 'Gagal menyimpan pengaturan pembayaran',
                );
            showToast('Pengaturan pembayaran berhasil disimpan');
        } catch (err: any) {
            alert('Error: ' + err.message);
        } finally {
            setIsSavingSettings(false);
        }
    };

    // Add new staff member (Owner / Admin only)
    const handleCreateStaff = async (e: React.FormEvent) => {
        e.preventDefault();
        setStaffFormError(null);

        if (!staffName.trim()) {
            setStaffFormError('Nama lengkap staf wajib diisi.');
            return;
        }
        if (!staffEmail.trim()) {
            setStaffFormError('Email login staf wajib diisi.');
            return;
        }
        if (!staffPassword || staffPassword.length < 6) {
            setStaffFormError('Password minimal 6 karakter.');
            return;
        }
        if (staffPassword !== staffPasswordConfirm) {
            setStaffFormError('Konfirmasi password tidak cocok.');
            return;
        }

        setIsAddingStaff(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/staff', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    name: staffName.trim(),
                    email: staffEmail.trim(),
                    password: staffPassword,
                    role: staffRole,
                    phone: staffPhone.trim() || null,
                }),
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menambahkan staf');
            }

            // Successfully added
            setStaff((prev) => [data.staff, ...prev]);
            setStaffName('');
            setStaffEmail('');
            setStaffPassword('');
            setStaffPasswordConfirm('');
            setStaffPhone('');
            setStaffRole('kasir');
            showToast(
                `Staf baru "${data.staff.name}" (${data.staff.role}) berhasil ditambahkan!`,
            );
        } catch (err: any) {
            setStaffFormError(
                err.message || 'Terjadi kesalahan saat menambahkan staf',
            );
        } finally {
            setIsAddingStaff(false);
        }
    };

    // Remove staff member (Owner / Admin only)
    const handleDeleteStaff = async (member: PosStaffMember) => {
        if (member.id === cashier.id) {
            alert('Anda tidak dapat menghapus akun Anda sendiri.');
            return;
        }
        if (member.id === 1) {
            alert('Akun Super Admin utama tidak dapat dihapus.');
            return;
        }
        if (
            !confirm(
                `Hapus akses staf "${member.name}" (${member.email})? Akun ini tidak akan dapat login ke POS lagi.`,
            )
        ) {
            return;
        }

        setDeletingStaffId(member.id);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch(`/pos/staff/${member.id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menghapus staf');
            }

            setStaff((prev) => prev.filter((s) => s.id !== member.id));
            showToast(`Akses staf "${member.name}" berhasil dihapus.`);
        } catch (err: any) {
            alert('Gagal menghapus staf: ' + err.message);
        } finally {
            setDeletingStaffId(null);
        }
    };

    // Submit Cash Flow Record
    const handleAddCashFlow = async (e: React.FormEvent) => {
        e.preventDefault();
        const amt = Number(flowAmount) || 0;
        if (amt <= 0 || !flowDescription.trim()) {
            alert('Mohon isi nominal dan keterangan dengan benar');
            return;
        }

        setIsSavingCashFlow(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/cash-flows', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                type: 'out',
                payment_method: flowPaymentMethod,
                category: flowCategory,
                amount: amt,
                description: flowDescription.trim(),
                date: flowTransactionDate,
            }),
            });
            const data = await res.json();
            if (!res.ok || !data.success)
                throw new Error(data.message || 'Gagal mencatat arus kas');

            showToast('Catatan arus kas berhasil disimpan!');
            setFlowAmount('');
            setFlowDescription('');

            if (data.cash_drawer || data.summary) {
                setCashDrawer(data.cash_drawer || data.summary);
            }

            fetchCashFlows(cashFlowPeriod, cashFlowDate, cashFlowMonth);
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        } finally {
            setIsSavingCashFlow(false);
        }
    };

    // Delete Cash Flow Record
    const handleDeleteCashFlow = async (id: number) => {
        if (!confirm('Hapus catatan arus kas ini?')) return;
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch(`/pos/cash-flows/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();
            if (!res.ok || !data.success)
                throw new Error(data.message || 'Gagal menghapus catatan');
            showToast('Catatan berhasil dihapus');
            if (data.cash_drawer || data.summary) {
                setCashDrawer(data.cash_drawer || data.summary);
            }
            fetchCashFlows(cashFlowPeriod, cashFlowDate);
        } catch (err: any) {
            alert('Gagal menghapus: ' + err.message);
        }
    };

    const handleStoreCashWithdrawal = async (payload: {
        amount: number;
        description: string;
        date: string;
    }) => {
        setIsSavingCashWithdrawal(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/cash-flows', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'out',
                    payment_method: 'tunai',
                    category: 'pengambilan_tunai',
                    amount: payload.amount,
                    description: payload.description,
                    date: payload.date,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(
                    data.message || 'Gagal mencatat pengambilan tunai',
                );
            }
            showToast('Pengambilan tunai berhasil dicatat & saldo laci disesuaikan!');
            if (data.cash_drawer || data.summary) {
                setCashDrawer(data.cash_drawer || data.summary);
            }
            fetchCashFlows(cashFlowPeriod, cashFlowDate, cashFlowMonth);
            if (activeTab === 'store_closing') {
                fetchStoreClosingSummary(storeClosingDate);
            }
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        } finally {
            setIsSavingCashWithdrawal(false);
        }
    };

    const fetchStoreClosingSummary = async (targetDate?: string) => {
        const d = targetDate || storeClosingDate;
        setIsLoadingStoreClosing(true);
        try {
            const res = await fetch(
                `/pos/store-closing?date=${encodeURIComponent(d)}`,
                { headers: { Accept: 'application/json' } },
            );
            const data = await res.json();
            if (data.success) {
                setStoreClosingRecap(data.recap);
                setStoreClosingHistory(data.history || []);
                setClosingActualCash(
                    String(data.recap?.system_expected_cash ?? 0),
                );
                setClosingActualNonCash(
                    String(data.recap?.system_expected_non_cash ?? 0),
                );
            }
        } catch {
            // ignore network error
        } finally {
            setIsLoadingStoreClosing(false);
        }
    };

    const handleSubmitStoreClosing = async (e: React.FormEvent) => {
        e.preventDefault();
        setIsSavingStoreClosing(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const actualCashNum =
                closingActualCash === ''
                    ? Number(storeClosingRecap?.system_expected_cash ?? 0)
                    : Number(closingActualCash) || 0;
            const actualNonCashNum =
                closingActualNonCash === ''
                    ? Number(storeClosingRecap?.system_expected_non_cash ?? 0)
                    : Number(closingActualNonCash) || 0;
            const res = await fetch('/pos/store-closing', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    closing_date: storeClosingDate,
                    actual_cash: actualCashNum,
                    actual_non_cash: actualNonCashNum,
                    notes: closingNotes.trim() || null,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menyimpan tutup toko');
            }
            showToast('Rekap Tutup Toko berhasil disimpan!');
            setClosingNotes('');
            fetchStoreClosingSummary(storeClosingDate);
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        } finally {
            setIsSavingStoreClosing(false);
        }
    };

    const handleDeleteStoreClosing = async (id: number) => {
        if (!confirm('Hapus riwayat Tutup Toko ini?')) return;
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch(`/pos/store-closing/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menghapus riwayat');
            }
            showToast('Riwayat Tutup Toko dihapus');
            fetchStoreClosingSummary(storeClosingDate);
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        }
    };

    const handlePrintStoreClosing = (rec: any) => {
        const w = window.open('', '_blank', 'width=420,height=720');
        if (!w) return;
        const fmt = (n: number) => formatRp(n || 0);
        const diffLabel = (d: number) =>
            Math.abs(d) < 1
                ? 'Sesuai (Rp 0)'
                : d > 0
                  ? `Lebih +Rp ${fmt(d)}`
                  : `Kurang -Rp ${fmt(Math.abs(d))}`;
        w.document.write(`<!DOCTYPE html><html><head><title>Rekap Tutup Toko</title><style>
            body{font-family:monospace;font-size:12px;padding:16px;color:#111;max-width:340px;margin:0 auto;}
            h2,p{margin:2px 0;text-align:center;} .hr{border-top:1px dashed #444;margin:8px 0;}
            .row{display:flex;justify-content:space-between;margin:3px 0;} .bold{font-weight:bold;}
        </style></head><body>
            <h2>ALAT KOPI MALANG</h2>
            <p>REKAP TUTUP TOKO HARIAN</p>
            <p>${rec.closing_date_label || ''} | ${rec.closed_at || ''}</p>
            <p>Kasir: ${rec.user_name || cashier.name}</p>
            <div class="hr"></div>
            <div class="row"><span>Total Transaksi</span><span class="bold">${rec.total_transactions} Trx (${rec.items_sold} pcs)</span></div>
            <div class="row"><span>Omzet Bersih</span><span class="bold">Rp ${fmt(rec.net_sales)}</span></div>
            <div class="hr"></div>
            <div class="row"><span>Penjualan Tunai</span><span>Rp ${fmt(rec.system_cash_sales)}</span></div>
            <div class="row"><span>Kas Keluar Tunai</span><span>-Rp ${fmt(rec.system_cash_out)}</span></div>
            <div class="row"><span>Pengambilan Tunai</span><span>-Rp ${fmt(rec.system_cash_taken)}</span></div>
            <div class="row bold"><span>Sisa Tunai Sistem</span><span>Rp ${fmt(rec.system_expected_cash)}</span></div>
            <div class="row bold"><span>Tunai Aktual (Laci)</span><span>Rp ${fmt(rec.actual_cash)}</span></div>
            <div class="row"><span>Selisih Tunai</span><span>${diffLabel(rec.cash_difference)}</span></div>
            <div class="hr"></div>
            <div class="row"><span>Penjualan Non-Tunai</span><span>Rp ${fmt(rec.system_non_cash_sales)}</span></div>
            ${rec.system_cash_taken > 0 ? `<div class="row"><span>Setor Tunai ke Rekening</span><span>+Rp ${fmt(rec.system_cash_taken)}</span></div>` : ''}
            <div class="row bold"><span>Non-Tunai Sistem</span><span>Rp ${fmt(rec.system_expected_non_cash)}</span></div>
            <div class="row bold"><span>Non-Tunai Aktual</span><span>Rp ${fmt(rec.actual_non_cash)}</span></div>
            <div class="row"><span>Selisih Non-Tunai</span><span>${diffLabel(rec.non_cash_difference)}</span></div>
            ${rec.notes ? `<div class="hr"></div><p style="text-align:left">Catatan: ${rec.notes}</p>` : ''}
            <div class="hr"></div>
            <p>Dicetak dari AKM Pos</p>
            <script>window.onload=function(){window.print();}</script>
        </body></html>`);
        w.document.close();
    };

    // Money Exchange (Tukar Uang Tunai <-> QRIS)
    const fetchMoneyExchanges = async () => {
        setIsLoadingMoneyExchanges(true);
        try {
            const params = new URLSearchParams({
                period: activeTab === 'reports'
                    ? reportPeriod === 'monthly'
                        ? 'custom_month'
                        : 'daily'
                    : cashFlowPeriod,
                date: activeTab === 'reports' ? reportDate : cashFlowDate,
                month: activeTab === 'reports' ? reportMonth : cashFlowMonth,
            });
            const res = await fetch(`/pos/money-exchanges?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();
            if (data.success && Array.isArray(data.exchanges)) {
                setMoneyExchangesList(data.exchanges);
            }
        } catch {
            // Ignore network error
        } finally {
            setIsLoadingMoneyExchanges(false);
        }
    };

    const openMoneyExchangeModal = () => {
        setIsMoneyExchangeOpen(true);
        fetchMoneyExchanges();
    };

    const handleStoreMoneyExchange = async (payload: {
        direction: 'tunai_to_qris' | 'qris_to_tunai';
        amount: number;
        notes: string;
        date: string;
    }) => {
        setIsSavingMoneyExchange(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch('/pos/money-exchanges', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal mencatat tukar uang');
            }
            showToast('Tukar uang berhasil dicatat!');
            await Promise.all([
                fetchMoneyExchanges(),
                fetchCashFlows(cashFlowPeriod, cashFlowDate, cashFlowMonth),
                fetchSalesReport(),
            ]);
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        } finally {
            setIsSavingMoneyExchange(false);
        }
    };

    const handleDeleteMoneyExchange = async (id: number) => {
        if (!confirm('Hapus catatan tukar uang ini?')) return;
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch(`/pos/money-exchanges/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal menghapus catatan');
            }
            showToast('Catatan tukar uang dihapus');
            await Promise.all([
                fetchMoneyExchanges(),
                fetchCashFlows(cashFlowPeriod, cashFlowDate, cashFlowMonth),
                fetchSalesReport(),
            ]);
        } catch (err: any) {
            alert('Gagal menghapus: ' + err.message);
        }
    };

    // Print Sales Report to Thermal Printer
    const handlePrintSalesReport = () => {
        if (!reportData) return;
        const rep: SalesReportData = {
            store_name: printerForm.store_name,
            period_title: reportData.period_title || 'Laporan Penjualan',
            printed_at: new Date().toLocaleString('id-ID'),
            cashier_name: reportData.active_staff_name || cashier.name,
            total_revenue: reportData.total_revenue || 0,
            total_transactions: reportData.total_transactions || 0,
            average_order_value: reportData.average_order_value || 0,
            payment_breakdown: reportData.payment_breakdown || [],
            cash_drawer: reportData.cash_drawer || {
                cash_sales: 0,
                cash_in: 0,
                cash_out: 0,
                net_cash: 0,
            },
            top_products: reportData.top_products || [],
        };
        printSalesReportThermalWeb(rep, printerForm.paper_width);
    };

    // --- MANUAL / CUSTOM ORDER HANDLERS ---
    const openManualOrderModal = (itemToEdit?: CartItem) => {
        if (itemToEdit) {
            setEditingManualCartItemId(itemToEdit.id);
            setManualProductName(itemToEdit.product_name);
            if (itemToEdit.is_dp) {
                setManualCostPrice(itemToEdit.dp_unit_cost ?? itemToEdit.cost_price ?? '');
                setManualPrice(itemToEdit.dp_unit_price ?? itemToEdit.price);
                setManualQuantity(itemToEdit.dp_qty ?? itemToEdit.quantity);
                setManualVariantLabel(itemToEdit.dp_base_variant || 'Manual');
                setManualDpEnabled(true);
                setManualDpType(itemToEdit.dp_type || 'percent');
                setManualDpValue(itemToEdit.dp_value ?? '');
            } else {
                setManualCostPrice(itemToEdit.cost_price ?? '');
                setManualPrice(itemToEdit.price);
                setManualQuantity(itemToEdit.quantity);
                setManualVariantLabel(itemToEdit.variant_label || 'Manual');
                setManualDpEnabled(false);
                setManualDpType('percent');
                setManualDpValue('');
            }
            setManualNotes('');
        } else {
            setEditingManualCartItemId(null);
            setManualProductName('');
            setManualCostPrice('');
            setManualPrice('');
            setManualQuantity(1);
            setManualVariantLabel('Manual');
            setManualNotes('');
            setManualDpEnabled(false);
            setManualDpType('percent');
            setManualDpValue('');
        }
        setIsManualOrderModalOpen(true);
    };

    const handleSaveManualItem = (e?: React.FormEvent, payDirectly = false) => {
        if (e) e.preventDefault();
        const trimmedName = manualProductName.trim();
        if (!trimmedName) {
            alert('Mohon masukkan nama produk');
            return;
        }

        const sellingPrice = Number(manualPrice) || 0;
        const hpp = Number(manualCostPrice) || 0;
        const qty = Math.max(1, Number(manualQuantity) || 1);

        if (sellingPrice < 0) {
            alert('Harga jual produk tidak boleh negatif');
            return;
        }

        const baseVariant = manualVariantLabel.trim() || 'Manual';
        const totalOrder = sellingPrice * qty;
        const totalCost = hpp * qty;

        let finalPrice = sellingPrice;
        let finalCost = hpp;
        let finalQty = qty;
        let finalVariantLabel = baseVariant;
        let finalNotes: string | undefined = undefined;
        let dpFields: Partial<CartItem> = {
            is_dp: false,
            dp_type: undefined,
            dp_value: undefined,
            dp_percent: undefined,
            dp_total_order: undefined,
            dp_remaining: undefined,
            dp_unit_price: undefined,
            dp_unit_cost: undefined,
            dp_qty: undefined,
            dp_base_variant: undefined,
        };

        if (manualDpEnabled) {
            const rawDp = Number(manualDpValue) || 0;
            const dpPercent =
                manualDpType === 'percent'
                    ? Math.max(0, Math.min(100, rawDp))
                    : totalOrder > 0
                      ? Math.max(0, Math.min(100, (rawDp / totalOrder) * 100))
                      : 0;
            const dpAmount =
                manualDpType === 'percent'
                    ? Math.round((totalOrder * dpPercent) / 100)
                    : Math.max(0, Math.min(totalOrder, rawDp));

            if (totalOrder <= 0 || dpAmount <= 0) {
                alert('Mohon masukkan harga jual dan nominal/persentase DP yang valid');
                return;
            }

            const dpRemaining = Math.max(0, totalOrder - dpAmount);
            const dpPercentLabel = Number.isInteger(dpPercent)
                ? String(dpPercent)
                : dpPercent.toFixed(1).replace(/\.0$/, '');

            finalPrice = dpAmount;
            finalCost = totalCost;
            finalQty = 1;
            finalVariantLabel = `${baseVariant} • DP ${dpPercentLabel}%`;
            finalNotes = `Total: Rp ${formatRp(totalOrder)} | DP (${dpPercentLabel}%): Rp ${formatRp(dpAmount)} | Sisa: Rp ${formatRp(dpRemaining)}`;
            dpFields = {
                is_dp: true,
                dp_type: manualDpType,
                dp_value: rawDp,
                dp_percent: dpPercent,
                dp_total_order: totalOrder,
                dp_remaining: dpRemaining,
                dp_unit_price: sellingPrice,
                dp_unit_cost: hpp,
                dp_qty: qty,
                dp_base_variant: baseVariant,
            };
        }

        if (editingManualCartItemId) {
            // Update existing cart item
            setCart((prev) =>
                prev.map((it) => {
                    if (it.id === editingManualCartItemId) {
                        return {
                            ...it,
                            product_name: trimmedName,
                            variant_label: finalVariantLabel,
                            price: finalPrice,
                            cost_price: finalCost,
                            quantity: finalQty,
                            notes: finalNotes,
                            ...dpFields,
                        };
                    }
                    return it;
                }),
            );
            showToast(`Item manual "${trimmedName}" berhasil diperbarui!`);
        } else {
            // Add new cart item
            const newCartItem: CartItem = {
                id: `manual-${Date.now()}-${Math.random().toString(36).substring(2, 6)}`,
                product_id: 0,
                variant_id: 0,
                product_name: trimmedName,
                variant_label: finalVariantLabel,
                price: finalPrice,
                cost_price: finalCost,
                quantity: finalQty,
                image: '/images/products/manual-order.svg',
                is_manual: true,
                notes: finalNotes,
                ...dpFields,
            };

            setCart((prev) => [...prev, newCartItem]);
            showToast(
                `Item manual "${trimmedName}" berhasil dimasukkan ke keranjang!`,
            );
        }

        setIsManualOrderModalOpen(false);

        if (payDirectly) {
            setTimeout(() => {
                openCheckout();
            }, 100);
        }
    };

    // --- HOLD / QUEUE ORDER HANDLERS ---
    const openHoldModal = () => {
        if (cart.length === 0) {
            showToast('Keranjang masih kosong, pilih produk terlebih dahulu');
            return;
        }
        setHoldCustomerName(customerName.trim());
        setHoldCustomerPhone(customerPhone.trim());
        setHoldNotes('');
        setHoldStock(false);
        setIsHoldModalOpen(true);
    };

    const refreshPosCatalogSilently = async () => {
        try {
            const res = await fetch('/pos/catalog', {
                headers: { Accept: 'application/json' },
            });
            if (res.ok) {
                const data = await res.json();
                if (Array.isArray(data.products) && data.products.length > 0) {
                    setProducts(data.products.map(normalizePosProduct));
                }
            }
        } catch {
            // ignore background refresh errors
        }
    };

    const handleConfirmHoldOrder = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!holdCustomerName.trim()) {
            alert('Mohon isi nama pelanggan antrian');
            return;
        }
        setIsHoldingSubmit(true);
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const payload = {
                customer_name: holdCustomerName.trim(),
                customer_phone: holdCustomerPhone.trim() || null,
                notes: holdNotes.trim() || null,
                items: cart.map((i) => ({
                    product_id: i.product_id,
                    product_name: i.product_name,
                    variant_id: i.variant_id,
                    variant_label: i.variant_label,
                    price: i.price,
                    quantity: i.quantity,
                    discount_type: i.discount_type,
                    discount_value: i.discount_value,
                    discount_amount: i.discount_amount || 0,
                    image: i.image,
                })),
                discount_amount: cartDiscountAmount,
                customer_address: isDeliveryOrder
                    ? customerAddress.trim()
                    : null,
                shipping_cost: numericShippingCost,
                shipping_courier:
                    isDeliveryOrder && shippingCourier.trim()
                        ? shippingCourier.trim()
                        : null,
                hold_stock: holdStock,
            };
            const res = await fetch('/pos/queue', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(
                    data.message || 'Gagal menyimpan pesanan ke antrian',
                );
            }
            if (data.held_order) {
                setHeldOrdersList((prev) => [data.held_order, ...prev]);
            }
            // Clear active cart & customer info
            setCart([]);
            setCartDiscountValue(0);
            setCustomerName('');
            setCustomerPhone('');
            setIsDeliveryOrder(false);
            setShippingCost('');
            setShippingCourier('');
            setCustomerAddress('');
            clearCartStorage();
            setIsHoldModalOpen(false);
            if (holdStock) {
                void refreshPosCatalogSilently();
            }
            showToast(
                holdStock
                    ? `Pesanan antrian "${holdCustomerName.trim()}" disimpan & stok di-hold!`
                    : `Pesanan antrian "${holdCustomerName.trim()}" berhasil disimpan!`,
            );
        } catch (err: any) {
            alert('Gagal: ' + err.message);
        } finally {
            setIsHoldingSubmit(false);
        }
    };

    const handleRestoreQueueOrder = (held: PosHeldOrderItem) => {
        if (cart.length > 0) {
            if (
                !confirm(
                    'Keranjang aktif saat ini ada isinya. Ganti isi keranjang kasir dengan pesanan antrian ini?',
                )
            ) {
                return;
            }
        }
        const restoredCart: CartItem[] = (held.items || []).map((it) => ({
            id: `${it.product_id}-${it.variant_id}`,
            product_id: it.product_id,
            product_name: it.product_name,
            variant_id: it.variant_id,
            variant_label: it.variant_label,
            price: it.price,
            quantity: it.quantity,
            discount_type: it.discount_type,
            discount_value: it.discount_value,
            discount_amount: it.discount_amount,
            image: it.image || '/brand/logo-circle.png',
        }));
        setCart(restoredCart);
        setCartDiscountValue(held.discount_amount || 0);
        setCustomerName(held.customer_name);
        setCustomerPhone(held.customer_phone || '');
        if (
            held.shipping_cost ||
            held.customer_address ||
            held.shipping_courier
        ) {
            setIsDeliveryOrder(true);
            setShippingCost(held.shipping_cost || '');
            setShippingCourier(held.shipping_courier || '');
            setCustomerAddress(held.customer_address || '');
        } else {
            setIsDeliveryOrder(false);
            setShippingCost('');
            setShippingCourier('');
            setCustomerAddress('');
        }

        handleDeleteQueueOrder(held.id, false);

        setActiveTab('cashier');
        showToast(
            `Pesanan antrian "${held.customer_name}" telah dimuat ke kasir!`,
        );
    };

    const handleDeleteQueueOrder = async (id: number, confirmPrompt = true) => {
        if (confirmPrompt && !confirm('Hapus pesanan dari antrian ini?'))
            return;
        try {
            const csrfToken =
                (
                    document.querySelector(
                        'meta[name="csrf-token"]',
                    ) as HTMLMetaElement
                )?.content || '';
            const res = await fetch(`/pos/queue/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json().catch(() => ({}));
            setHeldOrdersList((prev) => prev.filter((h) => h.id !== id));
            if (data?.released_stock) {
                void refreshPosCatalogSilently();
            }
            if (confirmPrompt) {
                showToast(
                    data?.released_stock
                        ? 'Antrian dihapus & stok yang di-hold telah dikembalikan'
                        : 'Pesanan di antrian berhasil dihapus',
                );
            }
        } catch (err) {
            console.error('Failed to delete queue order:', err);
        }
    };

    // --- SHARE PRE-BILL HANDLERS ---
    const openSharePreBillModal = () => {
        if (cart.length === 0) {
            showToast('Keranjang masih kosong, pilih produk terlebih dahulu');
            return;
        }
        setSharePreBillCustomerName(customerName || '');
        setSharePreBillCustomerPhone(customerPhone || '');
        setSharePreBillNotes('');
        setIsPreBillCopied(false);
        setIsSharePreBillModalOpen(true);
    };

    const currentPreBillData: PreBillData = useMemo(() => {
        return {
            store_name: printerForm.store_name || 'Alat Kopi Malang',
            tagline: printerForm.tagline,
            address: printerForm.address,
            phone: printerForm.phone,
            instagram: printerForm.instagram,
            cashier_name: cashier.name,
            customer_name:
                sharePreBillCustomerName.trim() ||
                customerName.trim() ||
                undefined,
            customer_phone:
                sharePreBillCustomerPhone.trim() ||
                customerPhone.trim() ||
                undefined,
            customer_address: isDeliveryOrder
                ? customerAddress.trim() || undefined
                : undefined,
            shipping_cost: numericShippingCost,
            shipping_courier:
                isDeliveryOrder && shippingCourier.trim()
                    ? shippingCourier.trim()
                    : undefined,
            date: new Date().toLocaleString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            }),
            items: cart.map((item) => ({
                product_name: item.product_name,
                variant_label: item.variant_label,
                image: item.image,
                price: item.price,
                quantity: item.quantity,
                subtotal:
                    item.price * item.quantity - (item.discount_amount || 0),
                discount_amount: item.discount_amount,
                custom_notes: item.notes || null,
                bundle_id: item.bundle_id,
                bundle_name: item.bundle_name,
                bundle_unit_qty: item.bundle_unit_qty,
            })),
            subtotal: subtotal,
            discount_amount: discountAmount,
            total_amount: totalAmount,
            notes: sharePreBillNotes.trim() || undefined,
            bank_info: sharePreBillIncludeBank
                ? paymentForm.bank_info
                : undefined,
            qris_instructions: undefined,
        };
    }, [
        cart,
        subtotal,
        discountAmount,
        totalAmount,
        printerForm,
        cashier,
        sharePreBillCustomerName,
        customerName,
        sharePreBillCustomerPhone,
        customerPhone,
        sharePreBillNotes,
        sharePreBillIncludeBank,
        paymentForm,
        isDeliveryOrder,
        customerAddress,
        numericShippingCost,
        shippingCourier,
    ]);

    const handleShareWhatsAppPreBill = () => {
        const waUrl = generatePreBillWhatsAppUrl(
            currentPreBillData,
            sharePreBillCustomerPhone,
        );
        window.open(waUrl, '_blank', 'noopener,noreferrer');
        showToast('Membuka WhatsApp untuk mengirim struk...');
    };

    const handleDownloadA4InvoicePdf = () => {
        printA4InvoiceWeb(currentPreBillData);
        showToast('Mengunduh file PDF Invoice A4...');
    };

    const handleCopyPreBill = () => {
        const text = generatePreBillWhatsAppText(currentPreBillData);
        navigator.clipboard.writeText(text);
        setIsPreBillCopied(true);
        showToast('Teks pesan WhatsApp berhasil disalin ke clipboard!');
        setTimeout(() => setIsPreBillCopied(false), 2500);
    };

    const handlePrintPreBill = () => {
        if (
            isAndroidNativeBluetoothAvailable() &&
            !(connectedBtPrinter || getSavedBluetoothPrinter())
        ) {
            openBluetoothScannerModal();
            return;
        }
        printPreBillThermalWeb(currentPreBillData, printerForm.paper_width);
        if (isAndroidNativeBluetoothAvailable() && (connectedBtPrinter || getSavedBluetoothPrinter())) {
            showToast('✓ Mencetak struk estimasi ke printer Bluetooth...');
        }
    };

    // Helper to switch tab from sidebar
    const navigateToTab = (tab: PosActiveTab) => {
        if (tab === 'profit_loss' && !canAccessProfitLoss) {
            setActiveTab('cashier');
            setIsSidebarOpen(false);
            return;
        }
        setActiveTab(tab);
        setIsSidebarOpen(false);
        if (tab === 'store_closing') {
            fetchStoreClosingSummary(storeClosingDate);
        }
    };

    return (
        <div
            className={`${isDark ? 'dark' : ''} flex w-full max-w-full flex-col overflow-x-clip bg-[#f4f6f6] font-sans text-stone-900 antialiased transition-colors select-text dark:bg-stone-950 dark:text-stone-100 ${
                activeTab === 'cashier'
                    ? 'min-h-[calc(100dvh+8px)] md:fixed md:inset-0 md:h-[100dvh] md:max-h-[100dvh] md:overflow-hidden'
                    : 'min-h-[calc(100dvh+8px)]'
            }`}
        >
            <Head title="AKM Pos — Terminal Kasir" />

            {/* ========================================================================= */}
            {/* SLIDE-OUT SIDEBAR DRAWER (BERSIH HIJAU + PUTIH PERSIS REFERENSI USER)       */}
            {/* ========================================================================= */}
            {isSidebarOpen && (
                <div className="pos-modal-overlay fixed inset-0 z-50 flex">
                    {/* Backdrop */}
                    <div
                        className="fixed inset-0 cursor-pointer bg-black/60"
                        onClick={() => setIsSidebarOpen(false)}
                    />

                    {/* Left Slide Panel */}
                    <div className="pos-gpu-layer relative z-10 flex h-full w-72 flex-col border-r border-stone-200 bg-white text-stone-800 shadow-2xl sm:w-80 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-200">
                        {/* Top Back Arrow Button */}
                        <div className="flex justify-end px-3 pt-3 pb-0">
                            <button
                                type="button"
                                onClick={() => setIsSidebarOpen(false)}
                                className="cursor-pointer rounded-xl p-1.5 text-stone-700 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800"
                                title="Tutup Menu"
                                aria-label="Tutup Menu"
                            >
                                <ArrowLeft className="h-6 w-6 stroke-[2.2]" />
                            </button>
                        </div>

                        {/* Centered Avatar & Cashier Name (Compact & Pulled Up) */}
                        <div className="-mt-2 flex flex-col items-center border-b border-stone-100 px-4 pb-3.5 dark:border-stone-800">
                            <div className="mb-2 flex h-16 w-16 items-center justify-center overflow-hidden rounded-full border border-stone-200 bg-stone-100 p-1.5 shadow-2xs dark:border-stone-700 dark:bg-stone-800">
                                <img
                                    src="/brand/logo-circle.png?v=20261127"
                                    alt="Alat Kopi Malang"
                                    className="h-full w-full rounded-full object-contain"
                                />
                            </div>
                            <h2 className="text-center text-sm font-extrabold tracking-wide text-[#0284c7] uppercase dark:text-[#38bdf8]">
                                {cashier.name}
                            </h2>
                        </div>

                        {/* Vertical Menu Items List (Persis Urutan Screenshot Referensi) */}
                        <div className="flex-1 overflow-y-auto py-2">
                            {/* 1. Aplikasi Kasir */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('cashier')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'cashier'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Store className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Aplikasi Kasir</span>
                            </button>

                            {/* Order Manual (HPP + Harga Jual) */}
                            <button
                                type="button"
                                onClick={() => {
                                    setIsSidebarOpen(false);
                                    setActiveTab('cashier');
                                    openManualOrderModal();
                                }}
                                className="flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold text-stone-800 transition hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60"
                            >
                                <PlusCircle className="h-5 w-5 shrink-0 stroke-[2.2] text-amber-600 dark:text-amber-400" />
                                <span>Order Manual</span>
                                <span className="ml-auto rounded-full border border-amber-300 bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold text-amber-800 uppercase dark:border-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    HPP + Jual
                                </span>
                            </button>

                            {/* Antrian Pesanan (Hold Orders) */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('queue')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'queue'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Clock className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Antrian Pesanan</span>
                                {heldOrdersList.length > 0 && (
                                    <span className="ml-auto rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-white">
                                        {heldOrdersList.length}
                                    </span>
                                )}
                            </button>

                            {/* 2. Transaksi */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('transactions')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'transactions'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Calendar className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Transaksi</span>
                                {recentOrders.length > 0 && (
                                    <span className="ml-auto rounded-full bg-stone-200 px-2 py-0.5 text-xs font-bold text-stone-800 dark:bg-stone-700 dark:text-stone-200">
                                        {recentOrders.length}
                                    </span>
                                )}
                            </button>

                            {/* 3. Inventori */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('inventory')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'inventory'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Package className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Inventori</span>
                                <span className="ml-auto text-xs font-medium text-stone-400">
                                    {products.length} item
                                </span>
                            </button>

                            {/* 3b. Garansi & Servis */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('warranty')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'warranty'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <ShieldCheck className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Garansi &amp; Servis</span>
                            </button>

                            {/* 3c. Pelanggan */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('customers')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'customers'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Users className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Pelanggan</span>
                            </button>

                            {/* 3d. Suplier */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('suppliers')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'suppliers'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Truck className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Suplier</span>
                            </button>

                            {/* 4. Kas Keluar */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('cash_flow')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'cash_flow'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Banknote className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Kas Keluar</span>
                            </button>

                            {/* 4B. Tutup Toko */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('store_closing')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'store_closing'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Lock className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Tutup Toko</span>
                            </button>

                            {/* 5. Laporan */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('reports')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'reports'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <TrendingUp className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Laporan Penjualan</span>
                            </button>

                            {/* Laporan Laba Rugi (Hanya Akun Owner & Admin) */}
                            {canAccessProfitLoss && (
                                <button
                                    type="button"
                                    onClick={() => navigateToTab('profit_loss')}
                                    className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                        activeTab === 'profit_loss'
                                            ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                            : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                    }`}
                                >
                                    <PieChart className="h-5 w-5 shrink-0 stroke-[2.2] text-emerald-600 dark:text-emerald-400" />
                                    <span>Laporan Laba Rugi</span>
                                </button>
                            )}

                            {/* 6. Pengaturan */}
                            <button
                                type="button"
                                onClick={() => navigateToTab('settings')}
                                className={`flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold transition ${
                                    activeTab === 'settings'
                                        ? 'bg-[#f0f2f5] font-bold text-stone-900 dark:bg-stone-800 dark:text-stone-100'
                                        : 'text-stone-800 hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60'
                                }`}
                            >
                                <Settings className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Pengaturan</span>
                            </button>

                            {/* 7. Mode Offline & Sinkronisasi Data */}
                            <button
                                type="button"
                                onClick={() => {
                                    setIsSidebarOpen(false);
                                    setIsOfflineModalOpen(true);
                                }}
                                className="flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold text-stone-800 transition hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60"
                            >
                                <Cloud className="h-5 w-5 shrink-0 stroke-[2.2] text-stone-800 dark:text-stone-300" />
                                <span>Mode Offline & Sinkronisasi</span>
                                {offlineOrders.length > 0 ? (
                                    <span className="ml-auto rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-white">
                                        {offlineOrders.length}
                                    </span>
                                ) : (
                                    <span
                                        className={`ml-auto text-[11px] font-bold ${
                                            isEffectiveOffline
                                                ? 'text-amber-600 dark:text-amber-400'
                                                : 'text-emerald-600 dark:text-emerald-400'
                                        }`}
                                    >
                                        {isEffectiveOffline
                                            ? 'Offline'
                                            : 'Online'}
                                    </span>
                                )}
                            </button>

                            {/* 7b. Layar Pelanggan (Dual Monitor) */}
                            <button
                                type="button"
                                onClick={() => {
                                    window.open(
                                        '/pos/display',
                                        'sanubari_customer_display',
                                        'width=1280,height=800,menubar=no,toolbar=no,location=no,status=no',
                                    );
                                    setIsSidebarOpen(false);
                                }}
                                className="flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold text-stone-800 transition hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60"
                            >
                                <Monitor className="h-5 w-5 shrink-0 stroke-[2.2] text-emerald-600 dark:text-emerald-400" />
                                <span>Layar Pelanggan</span>
                                <span className="ml-auto rounded border border-emerald-500/30 bg-emerald-500/15 px-2 py-0.5 text-[10px] font-black text-emerald-700 uppercase dark:text-emerald-300">
                                    Dual
                                </span>
                            </button>

                            {/* 8. Khusus Owner: Kelola Staf POS */}
                            {isOwner && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setActiveTab('settings');
                                        setSettingsSubTab('staff');
                                        setIsSidebarOpen(false);
                                    }}
                                    className="flex w-full cursor-pointer items-center gap-4 px-5 py-3.5 text-left text-sm font-semibold text-stone-800 transition hover:bg-stone-50 dark:text-stone-200 dark:hover:bg-stone-800/60"
                                >
                                    <Users className="h-5 w-5 shrink-0 stroke-[2.2] text-amber-600 dark:text-amber-400" />
                                    <span>Kelola Staf POS</span>
                                    <span className="ml-auto rounded border border-amber-500/30 bg-amber-500/20 px-2 py-0.5 text-[10px] font-black text-amber-700 uppercase dark:text-amber-300">
                                        Owner
                                    </span>
                                </button>
                            )}
                        </div>

                        {/* Theme / Appearance Switcher: Terang / Gelap / Sistem */}
                        <div className="space-y-2 border-t border-stone-200 px-4 py-3 dark:border-stone-800">
                            <div className="flex items-center justify-between text-xs font-bold tracking-wider text-stone-500 uppercase dark:text-stone-400">
                                <span>Pilihan Mode</span>
                                <span className="text-[11px] font-bold text-brand-700 capitalize dark:text-emerald-400">
                                    {appearance === 'dark'
                                        ? 'Mode Gelap'
                                        : appearance === 'light'
                                          ? 'Mode Terang'
                                          : 'Sistem'}
                                </span>
                            </div>
                            <div className="grid grid-cols-3 gap-1 rounded-xl bg-stone-100 p-1 text-xs font-semibold dark:bg-stone-800">
                                <button
                                    type="button"
                                    onClick={() => updateAppearance('light')}
                                    className={`flex cursor-pointer items-center justify-center gap-1.5 rounded-lg py-1.5 transition ${
                                        appearance === 'light'
                                            ? 'bg-white font-bold text-stone-900 shadow-xs dark:bg-stone-700 dark:text-stone-100'
                                            : 'text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100'
                                    }`}
                                >
                                    <Sun className="h-3.5 w-3.5 text-amber-500" />
                                    <span>Terang</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => updateAppearance('dark')}
                                    className={`flex cursor-pointer items-center justify-center gap-1.5 rounded-lg py-1.5 transition ${
                                        appearance === 'dark'
                                            ? 'bg-white font-bold text-stone-900 shadow-xs dark:bg-stone-700 dark:text-stone-100'
                                            : 'text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100'
                                    }`}
                                >
                                    <Moon className="h-3.5 w-3.5 text-indigo-400" />
                                    <span>Gelap</span>
                                </button>
                                <button
                                    type="button"
                                    onClick={() => updateAppearance('system')}
                                    className={`flex cursor-pointer items-center justify-center gap-1.5 rounded-lg py-1.5 transition ${
                                        appearance === 'system'
                                            ? 'bg-white font-bold text-stone-900 shadow-xs dark:bg-stone-700 dark:text-stone-100'
                                            : 'text-stone-600 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100'
                                    }`}
                                >
                                    <Monitor className="h-3.5 w-3.5 text-stone-500 dark:text-stone-400" />
                                    <span>Sistem</span>
                                </button>
                            </div>
                        </div>

                        {/* Bottom Actions: Logout */}
                        <div className="space-y-1 border-t border-stone-200 px-2 py-1.5 dark:border-stone-800">
                            <Link
                                href="/pos/logout"
                                method="post"
                                as="button"
                                className="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40"
                            >
                                <LogOut className="h-4 w-4 shrink-0 text-rose-600 dark:text-rose-400" />
                                <span>Keluar / Ganti Akun</span>
                            </Link>
                        </div>
                    </div>
                </div>
            )}

            {/* --- TOP APP HEADER WITH HAMBURGER MENU BUTTON (DEEP BRAND GREEN) --- */}
            <header className="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-brand-900/60 bg-brand-950 px-3 text-white shadow-xs sm:px-4 md:static">
                <div className="flex items-center gap-3">
                    {/* Hamburger Button to Open Sidebar */}
                    <button
                        type="button"
                        onClick={() => setIsSidebarOpen(true)}
                        className="-ml-1 flex cursor-pointer items-center justify-center rounded-xl border border-brand-800 bg-brand-900 p-2 text-white shadow-xs transition hover:bg-brand-800 active:scale-95"
                        title="Buka Menu Samping POS"
                        aria-label="Buka Menu Samping POS"
                    >
                        <Menu className="h-5 w-5 stroke-[2.3]" />
                    </button>

                    <div className="flex items-center gap-2.5">
                        <div className="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/20 bg-white/10 shadow-2xs">
                            <img
                                src="/brand/logo-circle.png?v=20261127"
                                alt="Alat Kopi Malang"
                                className="h-full w-full object-contain p-0.5"
                            />
                        </div>
                        <div className="hidden sm:block">
                            <h1 className="text-sm font-bold tracking-wide text-white">
                                ALAT KOPI MALANG
                            </h1>
                            <p className="flex max-w-[140px] items-center gap-1.5 truncate text-[11px] text-brand-300 sm:max-w-xs">
                                <span>
                                    Kasir:{' '}
                                    <span className="font-medium text-white">
                                        {cashier.name}
                                    </span>
                                </span>
                                {cashier.role && (
                                    <span className="rounded border border-brand-700/60 bg-brand-800 px-1.5 py-0.5 text-[9px] font-bold tracking-wider text-amber-300 uppercase">
                                        {cashier.role}
                                    </span>
                                )}
                            </p>
                        </div>
                    </div>
                </div>

                {/* Right Quick Controls */}
                <div className="flex items-center gap-2">
                    {/* Status Mode Offline / Online & Quick Sync */}
                    <button
                        type="button"
                        onClick={() => setIsOfflineModalOpen(true)}
                        className={`flex cursor-pointer items-center gap-1.5 rounded-xl px-2.5 py-1.5 text-xs font-bold shadow-xs transition active:scale-95 sm:px-3 ${
                            manualOffline
                                ? 'border border-amber-500/50 bg-amber-500/20 text-amber-300 hover:bg-amber-500/30'
                                : !isOnline
                                  ? 'animate-pulse border border-rose-500/50 bg-rose-500/20 text-rose-300 hover:bg-rose-500/30'
                                  : offlineOrders.length > 0
                                    ? 'border border-amber-500/50 bg-amber-500/20 text-amber-300 hover:bg-amber-500/30'
                                    : 'border border-emerald-500/40 bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30'
                        }`}
                        title="Status Mode Offline / Online — Klik untuk Buka Sinkronisasi Data"
                    >
                        {isSyncing ? (
                            <>
                                <RefreshCw className="h-3.5 w-3.5 animate-spin text-emerald-400" />
                                <span className="hidden md:inline">
                                    Sync...
                                </span>
                            </>
                        ) : manualOffline ? (
                            <>
                                <WifiOff className="h-3.5 w-3.5 text-amber-400" />
                                <span className="hidden md:inline">
                                    Mode Offline
                                </span>
                                {offlineOrders.length > 0 && (
                                    <span className="py-0.2 rounded-full bg-amber-400 px-1.5 text-[10px] font-black text-stone-950">
                                        {offlineOrders.length}
                                    </span>
                                )}
                            </>
                        ) : !isOnline ? (
                            <>
                                <CloudOff className="h-3.5 w-3.5 text-rose-400" />
                                <span className="hidden md:inline">
                                    Offline
                                </span>
                                {offlineOrders.length > 0 && (
                                    <span className="py-0.2 rounded-full bg-rose-400 px-1.5 text-[10px] font-black text-white">
                                        {offlineOrders.length}
                                    </span>
                                )}
                            </>
                        ) : offlineOrders.length > 0 ? (
                            <>
                                <Cloud className="h-3.5 w-3.5 text-amber-400" />
                                <span className="hidden md:inline">
                                    Sync Pending
                                </span>
                                <span className="py-0.2 rounded-full bg-amber-400 px-1.5 text-[10px] font-black text-stone-950">
                                    {offlineOrders.length}
                                </span>
                            </>
                        ) : (
                            <>
                                <Wifi className="h-3.5 w-3.5 text-emerald-400" />
                                <span className="hidden md:inline">Online</span>
                            </>
                        )}
                    </button>

                    {/* Quick Barcode Otomatis Button & Quick Queue Button (Hanya tampil saat berada di menu kasir / produk) */}
                    {activeTab === 'cashier' && (
                        <>
                            <button
                                type="button"
                                onClick={() => setIsBarcodeMenuOpen((prev) => !prev)}
                                className={`flex cursor-pointer items-center gap-1.5 rounded-xl px-2.5 py-1.5 text-xs font-bold shadow-xs transition active:scale-95 sm:px-3 ${
                                    isBarcodeMenuOpen
                                        ? 'border border-blue-400 bg-blue-600 text-white shadow-blue-500/20'
                                        : 'border border-brand-800 bg-brand-900 text-brand-300 hover:bg-brand-800'
                                }`}
                                title="Menu Scan Barcode Otomatis (F9)"
                            >
                                <Barcode className="h-3.5 w-3.5" />
                                <span className="hidden sm:inline">Barcode Otomatis</span>
                                <span className="rounded bg-brand-950/60 px-1 py-0.2 text-[9px] font-mono text-brand-200">
                                    F9
                                </span>
                            </button>

                            <button
                                type="button"
                                onClick={() => setActiveTab('queue')}
                                className={`flex cursor-pointer items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold shadow-xs transition active:scale-95 ${
                                    heldOrdersList.length > 0
                                        ? 'border border-amber-500/50 bg-amber-500/20 text-amber-300 hover:bg-amber-500/30'
                                        : 'border border-brand-800 bg-brand-900 text-brand-300 hover:bg-brand-800'
                                }`}
                                title="Daftar Antrian Pesanan Kasir"
                            >
                                <Clock className="h-3.5 w-3.5" />
                                <span>Antrian</span>
                                {heldOrdersList.length > 0 && (
                                    <span className="py-0.2 rounded-full bg-amber-400 px-1.5 text-[10px] font-black text-stone-950">
                                        {heldOrdersList.length}
                                    </span>
                                )}
                            </button>
                        </>
                    )}

                    {activeTab !== 'cashier' && (
                        <button
                            type="button"
                            onClick={() => setActiveTab('cashier')}
                            className="hidden cursor-pointer items-center gap-1.5 rounded-xl bg-brand-700 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-brand-600 active:scale-95 sm:flex"
                        >
                            <ShoppingCart className="h-3.5 w-3.5" />
                            <span>Ke Kasir</span>
                        </button>
                    )}

                    {/* Menu Lainnya (Titik Tiga) untuk Sinkronisasi / Reload Aplikasi */}
                    <div className="relative" ref={moreMenuRef}>
                        <button
                            type="button"
                            onClick={() => setIsMoreMenuOpen((prev) => !prev)}
                            className="flex cursor-pointer items-center justify-center rounded-xl border border-brand-800 bg-brand-900 p-2 text-white shadow-xs transition hover:bg-brand-800 active:scale-95"
                            title="Menu Opsi POS / Sinkronisasi"
                            aria-label="Menu Opsi POS / Sinkronisasi"
                        >
                            <MoreVertical className="h-4 w-4 stroke-[2.2] sm:h-5 sm:w-5" />
                        </button>

                        {isMoreMenuOpen && (
                            <div className="absolute top-full right-0 z-50 mt-2 w-48 animate-in rounded-xl border border-stone-200 bg-white py-1.5 shadow-xl duration-100 zoom-in-95 fade-in sm:w-52 dark:border-stone-800 dark:bg-stone-900">
                                <button
                                    type="button"
                                    onClick={handleSyncAndReload}
                                    disabled={isReloadingApp}
                                    className="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left text-xs font-semibold text-stone-700 transition hover:bg-stone-100 disabled:opacity-50 sm:text-sm dark:text-stone-200 dark:hover:bg-stone-800"
                                >
                                    <RefreshCw
                                        className={`h-4 w-4 text-stone-600 dark:text-stone-300 ${isReloadingApp ? 'animate-spin' : ''}`}
                                    />
                                    <span>
                                        {isReloadingApp
                                            ? 'Menyinkronkan...'
                                            : 'Sinkronisasi'}
                                    </span>
                                </button>
                            </div>
                        )}
                    </div>
                </div>
            </header>

            {/* ========================================================================= */}
            {/* VIEW 1: APLIKASI KASIR (KATALOG & KERANJANG PENJUALAN RETAIL)               */}
            {/* ========================================================================= */}
            {activeTab === 'cashier' && (
                <div className="relative flex flex-1 md:min-h-0 md:overflow-hidden">
                    {/* === LEFT COLUMN: CATALOG & SEARCH === */}
                    <main className="flex min-w-0 flex-1 flex-col bg-[#f4f6f6] md:min-h-0 md:overflow-hidden dark:bg-stone-950">
                        {/* Search & Category Filter Header */}
                        <div className="sticky top-16 z-20 shrink-0 space-y-3 border-b border-stone-200/80 bg-white p-3 shadow-2xs sm:p-4 md:static dark:border-stone-800 dark:bg-stone-900">
                            {/* Search & Quick Barcode Scanner Row */}
                            <div className="flex items-center gap-2">
                                <div className="relative flex-1">
                                    <Search className="absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400 dark:text-stone-500" />
                                    <input
                                        ref={searchInputRef}
                                        type="text"
                                        value={searchQuery}
                                        onChange={(e) =>
                                            setSearchQuery(e.target.value)
                                        }
                                        placeholder="Cari kopi, SKU, atau kategori... (Tekan F2)"
                                        className="w-full rounded-xl border border-stone-200 bg-stone-50 py-2.5 pr-10 pl-10 text-sm text-stone-900 placeholder-stone-400 transition focus:border-brand-600 focus:bg-white focus:ring-1 focus:ring-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-500 dark:focus:bg-stone-800"
                                    />
                                    {searchQuery && (
                                        <button
                                            onClick={() => setSearchQuery('')}
                                            className="absolute top-1/2 right-3 -translate-y-1/2 text-stone-400 hover:text-stone-700 dark:hover:text-stone-200"
                                        >
                                            <X className="h-4 w-4" />
                                        </button>
                                    )}
                                </div>

                                {/* Barcode Otomatis Button & Popover */}
                                <div className="relative">
                                    <button
                                        type="button"
                                        onClick={() => setIsBarcodeMenuOpen((prev) => !prev)}
                                        className={`flex cursor-pointer items-center gap-1.5 rounded-xl border px-3 py-2.5 text-xs font-bold transition shadow-2xs active:scale-95 ${
                                            isBarcodeMenuOpen
                                                ? 'border-blue-500 bg-blue-600 text-white shadow-blue-500/20'
                                                : 'border-stone-200 bg-stone-50 text-stone-700 hover:border-blue-400 hover:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700'
                                        }`}
                                        title="Scan Barcode Otomatis Masuk Keranjang (F9)"
                                    >
                                        <Barcode className="h-4 w-4" />
                                        <span className="hidden sm:inline">Barcode Otomatis</span>
                                        <span
                                            className={`rounded px-1 py-0.2 text-[9px] font-mono ${
                                                isBarcodeMenuOpen
                                                    ? 'bg-blue-700 text-white'
                                                    : 'bg-stone-200 text-stone-600 dark:bg-stone-700 dark:text-stone-300'
                                            }`}
                                        >
                                            F9
                                        </span>
                                    </button>

                                    {/* Barcode Scanner Floating Card Popover */}
                                    {isBarcodeMenuOpen && (
                                        <div className="absolute top-full right-0 z-40 mt-2">
                                            <BarcodeScannerWidget
                                                isOpen={isBarcodeMenuOpen}
                                                onClose={() => setIsBarcodeMenuOpen(false)}
                                                products={products}
                                                onAddToCart={addToCart}
                                                showToast={showToast}
                                            />
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Category Selector Pills & Quick Layout Controls */}
                            <div className="flex items-center justify-between gap-2">
                                <div className="flex min-w-0 flex-1 items-center gap-1 pb-1">
                                    <button
                                        type="button"
                                        onClick={() => scrollCategoriesBy(-180)}
                                        className="hidden h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-500 transition hover:bg-stone-50 hover:text-stone-900 sm:inline-flex dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700 dark:hover:text-white"
                                        title="Geser kategori ke kiri"
                                    >
                                        <ChevronLeft className="h-3.5 w-3.5" />
                                    </button>
                                    <div
                                        ref={categoryScrollRef}
                                        onMouseDown={handleCategoryMouseDown}
                                        onMouseMove={handleCategoryMouseMove}
                                        onMouseUp={handleCategoryMouseUpOrLeave}
                                        onMouseLeave={handleCategoryMouseUpOrLeave}
                                        onWheel={handleCategoryWheel}
                                        className="flex min-w-0 flex-1 cursor-grab touch-pan-x items-center gap-1.5 overflow-x-auto select-none active:cursor-grabbing text-xs [&::-webkit-scrollbar]:hidden"
                                        style={{ scrollbarWidth: 'none' }}
                                    >
                                        <button
                                            type="button"
                                            onClick={() => {
                                                if (!categoryDragRef.current.dragged) {
                                                    setSelectedCategoryId('all');
                                                }
                                            }}
                                            className={`shrink-0 cursor-pointer rounded-lg px-3 py-1.5 font-medium whitespace-nowrap transition ${
                                                selectedCategoryId === 'all'
                                                    ? 'bg-brand-700 font-bold text-white shadow-xs'
                                                    : 'border border-stone-200 bg-white text-stone-600 hover:bg-stone-50 hover:text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300 dark:hover:bg-stone-700 dark:hover:text-white'
                                            }`}
                                        >
                                            Semua Produk ({products.length})
                                        </button>
                                        {posCategories.map((cat) => {
                                            const count = products.filter((p) =>
                                                productMatchesCategory(p, cat),
                                            ).length;
                                            if (count === 0) return null;
                                            return (
                                                <button
                                                    key={cat.id}
                                                    type="button"
                                                    onClick={() => {
                                                        if (!categoryDragRef.current.dragged) {
                                                            setSelectedCategoryId(cat.id);
                                                        }
                                                    }}
                                                    className={`shrink-0 cursor-pointer rounded-lg px-3 py-1.5 font-medium whitespace-nowrap transition ${
                                                        selectedCategoryId === cat.id
                                                            ? 'bg-brand-700 font-bold text-white shadow-xs'
                                                            : 'border border-stone-200 bg-white text-stone-600 hover:bg-stone-50 hover:text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300 dark:hover:bg-stone-700 dark:hover:text-white'
                                                    }`}
                                                >
                                                    {cat.name} ({count})
                                                </button>
                                            );
                                        })}
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => scrollCategoriesBy(180)}
                                        className="hidden h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-stone-200 bg-white text-stone-500 transition hover:bg-stone-50 hover:text-stone-900 sm:inline-flex dark:border-stone-700 dark:bg-stone-800 dark:text-stone-400 dark:hover:bg-stone-700 dark:hover:text-white"
                                        title="Geser kategori ke kanan"
                                    >
                                        <ChevronRight className="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                {/* Quick Layout Density & Column Toggle */}
                                <div className="relative shrink-0 pb-1">
                                    <button
                                        type="button"
                                        onClick={() => setIsLayoutPopoverOpen(!isLayoutPopoverOpen)}
                                        className={`flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-semibold shadow-2xs transition ${
                                            isLayoutPopoverOpen
                                                ? 'border-brand-600 bg-brand-50 text-brand-900 dark:border-brand-500 dark:bg-stone-800 dark:text-brand-300'
                                                : 'border-stone-200 bg-white text-stone-700 hover:bg-stone-50 hover:text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300 dark:hover:bg-stone-700'
                                        }`}
                                        title="Atur Kepadatan Tampilan & Jumlah Kolom (Grid Density)"
                                    >
                                        <LayoutGrid className="h-3.5 w-3.5 text-stone-500 dark:text-stone-400" />
                                        <span className="hidden sm:inline">
                                            {gridDensity === 'compact'
                                                ? 'Rapat'
                                                : gridDensity === 'comfortable'
                                                ? 'Lega'
                                                : 'Standar'}
                                            {gridColumns !== 'auto' ? ` (${gridColumns} Kolom)` : ''}
                                        </span>
                                        <ChevronDown className="h-3 w-3 opacity-60" />
                                    </button>

                                    {/* Quick Layout Dropdown Popover */}
                                    {isLayoutPopoverOpen && (
                                        <div className="absolute right-0 top-full z-40 mt-1.5 w-64 rounded-2xl border border-stone-200 bg-white p-3.5 text-xs shadow-xl animate-in fade-in zoom-in-95 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
                                            <div className="flex items-center justify-between border-b border-stone-100 pb-2 dark:border-stone-800">
                                                <span className="flex items-center gap-1.5 font-bold text-stone-900 dark:text-white">
                                                    <LayoutGrid className="h-3.5 w-3.5 text-brand-600 dark:text-amber-400" />
                                                    Tampilan & Kolom POS
                                                </span>
                                                <button
                                                    type="button"
                                                    onClick={() => setIsLayoutPopoverOpen(false)}
                                                    className="cursor-pointer rounded p-0.5 text-stone-400 hover:text-stone-600 dark:hover:text-stone-200"
                                                >
                                                    <X className="h-3.5 w-3.5" />
                                                </button>
                                            </div>

                                            {/* Density Selection */}
                                            <div className="mt-2.5">
                                                <div className="mb-1.5 text-[10px] font-bold tracking-wider text-stone-400 uppercase">
                                                    Kepadatan Kartu (Density)
                                                </div>
                                                <div className="grid grid-cols-3 gap-1 rounded-xl bg-stone-100 p-1 dark:bg-stone-800">
                                                    <button
                                                        type="button"
                                                        onClick={() => updateGridDensity('compact')}
                                                        className={`cursor-pointer rounded-lg py-1.5 text-center text-[11px] font-bold transition ${
                                                            gridDensity === 'compact'
                                                                ? 'bg-brand-700 text-white shadow-2xs'
                                                                : 'text-stone-600 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white'
                                                        }`}
                                                    >
                                                        Rapat
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => updateGridDensity('normal')}
                                                        className={`cursor-pointer rounded-lg py-1.5 text-center text-[11px] font-bold transition ${
                                                            gridDensity === 'normal'
                                                                ? 'bg-brand-700 text-white shadow-2xs'
                                                                : 'text-stone-600 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white'
                                                        }`}
                                                    >
                                                        Standar
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => updateGridDensity('comfortable')}
                                                        className={`cursor-pointer rounded-lg py-1.5 text-center text-[11px] font-bold transition ${
                                                            gridDensity === 'comfortable'
                                                                ? 'bg-brand-700 text-white shadow-2xs'
                                                                : 'text-stone-600 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white'
                                                        }`}
                                                    >
                                                        Lega
                                                    </button>
                                                </div>
                                            </div>

                                            {/* Columns Selection */}
                                            <div className="mt-3">
                                                <div className="mb-1.5 text-[10px] font-bold tracking-wider text-stone-400 uppercase">
                                                    Jumlah Kolom Produk
                                                </div>
                                                <div className="grid grid-cols-6 gap-1 rounded-xl bg-stone-100 p-1 text-center dark:bg-stone-800">
                                                    {(['auto', 2, 3, 4, 5, 6] as const).map((c) => (
                                                        <button
                                                            key={c}
                                                            type="button"
                                                            onClick={() => updateGridColumns(c as any)}
                                                            className={`cursor-pointer rounded-lg py-1.5 text-[11px] font-bold transition ${
                                                                gridColumns === c
                                                                    ? 'bg-brand-700 text-white shadow-2xs'
                                                                    : 'text-stone-600 hover:text-stone-900 dark:text-stone-300 dark:hover:text-white'
                                                            }`}
                                                        >
                                                            {c === 'auto' ? 'Auto' : c}
                                                        </button>
                                                    ))}
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Product Cards Grid */}
                        <div className="flex-1 touch-pan-y p-3 pb-28 sm:p-4 md:min-h-0 md:overflow-y-auto md:overscroll-y-contain md:pb-6">
                            {filteredProducts.length === 0 ? (
                                <div className="flex h-full flex-col items-center justify-center p-8 text-center text-stone-500 dark:text-stone-400">
                                    <Coffee className="mb-3 h-12 w-12 stroke-[1.2] text-stone-400 dark:text-stone-500" />
                                    <p className="text-sm font-semibold text-stone-700 dark:text-stone-200">
                                        Tidak ada produk yang cocok
                                    </p>
                                    <p className="mt-1 text-xs text-stone-500 dark:text-stone-400">
                                        Coba kata kunci lain atau pilih kategori
                                        Semua
                                    </p>
                                </div>
                            ) : (
                                <>
                                    <div className={getCatalogGridClasses(gridDensity, gridColumns)}>
                                        {visibleProducts.map((product) => (
                                            <ProductCard
                                                key={product.id}
                                                product={product}
                                                gridDensity={gridDensity}
                                                onClick={handleProductClick}
                                                formatRp={formatRp}
                                            />
                                        ))}
                                    </div>
                                    {visibleProductLimit < filteredProducts.length && (
                                        <div
                                            ref={loadMoreTriggerRef}
                                            className="mt-4 flex justify-center py-2"
                                        >
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setVisibleProductLimit((prev) =>
                                                        Math.min(prev + 48, filteredProducts.length),
                                                    )
                                                }
                                                className="cursor-pointer rounded-xl border border-stone-200 bg-white px-4 py-2 text-xs font-bold text-stone-700 shadow-2xs transition hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200"
                                            >
                                                Tampilkan lebih banyak ({filteredProducts.length - visibleProductLimit} produk tersisa)
                                            </button>
                                        </div>
                                    )}
                                </>
                            )}
                        </div>
                    </main>

                    {/* === RIGHT COLUMN: CASHIER BILLING CART (Desktop & Tablet) === */}
                    <aside className="hidden w-96 shrink-0 flex-col border-l border-stone-200 bg-white shadow-xs md:flex lg:w-[420px] xl:w-[460px] dark:border-stone-800 dark:bg-stone-900">
                        {/* Cart Header */}
                        <div className="flex items-center justify-between border-b border-stone-200 bg-stone-50/70 p-3.5 sm:p-4 dark:border-stone-800 dark:bg-stone-900/90">
                            <div className="flex items-center gap-2">
                                <ShoppingCart className="h-5 w-5 shrink-0 text-stone-800 dark:text-stone-200" />
                                <span className="text-sm font-bold text-stone-900 dark:text-white">
                                    ({totalItemsCount} item)
                                </span>
                            </div>
                            <div className="flex items-center gap-1.5">
                                {cart.length > 0 && (
                                    <>
                                        <button
                                            type="button"
                                            onClick={openSharePreBillModal}
                                            className="flex cursor-pointer items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800 shadow-2xs transition hover:bg-emerald-100 active:scale-95 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 dark:hover:bg-emerald-900"
                                            title="Bagikan struk pesanan ini ke WhatsApp sebelum bayar (F6)"
                                        >
                                            <Share2 className="h-3.5 w-3.5 text-emerald-700 dark:text-emerald-400" />
                                            <span>Share WA</span>
                                        </button>
                                        <button
                                            type="button"
                                            onClick={openHoldModal}
                                            className="flex cursor-pointer items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800 shadow-2xs transition hover:bg-amber-100 active:scale-95 dark:border-amber-800 dark:bg-amber-950/60 dark:text-amber-300 dark:hover:bg-amber-900"
                                            title="Simpan pesanan ini ke antrian (F7)"
                                        >
                                            <Clock className="h-3.5 w-3.5 text-amber-700 dark:text-amber-400" />
                                            <span>Simpan Antrian</span>
                                        </button>
                                    </>
                                )}
                            </div>
                        </div>

                        {/* Cart Items List */}
                        <div className="flex-1 touch-pan-y space-y-2.5 overflow-y-auto overscroll-y-contain bg-stone-50/30 p-3 sm:p-3.5 dark:bg-stone-950/40">
                            {cart.length === 0 ? (
                                <div className="flex h-full flex-col items-center justify-center p-6 text-center text-stone-500 dark:text-stone-400">
                                    <ShoppingCart className="mb-2.5 h-12 w-12 stroke-[1.2] text-stone-400 dark:text-stone-500" />
                                    <p className="text-sm font-bold text-stone-700 dark:text-stone-200">
                                        Keranjang Masih Kosong
                                    </p>
                                    <p className="mt-1 max-w-[220px] text-xs text-stone-500 dark:text-stone-400">
                                        Pilih produk di katalog atau klik tombol{' '}
                                        <strong>+ Manual</strong> untuk order
                                        custom
                                    </p>
                                </div>
                            ) : (
                                (() => {
                                    const renderedBundleIds = new Set<number>();
                                    return cart.map((item) => {
                                        if (item.bundle_id) {
                                            if (renderedBundleIds.has(item.bundle_id)) {
                                                return null;
                                            }
                                            renderedBundleIds.add(item.bundle_id);
                                            const bItems = cart.filter((c) => c.bundle_id === item.bundle_id);
                                            const first = bItems[0];
                                            const pkgQty = Math.max(
                                                1,
                                                Math.round(first.quantity / (first.bundle_unit_qty || 1)),
                                            );
                                            const totalNormal = bItems.reduce(
                                                (sum, bi) => sum + bi.price * bi.quantity,
                                                0,
                                            );
                                            const totalDiscounted = bItems.reduce(
                                                (sum, bi) =>
                                                    sum + Math.max(0, bi.price * bi.quantity - (bi.discount_amount || 0)),
                                                0,
                                            );
                                            const hasDisc = totalNormal > totalDiscounted;

                                            return (
                                                <div
                                                    key={`bundle-group-${item.bundle_id}`}
                                                    className="rounded-2xl border border-stone-200/90 bg-white p-3.5 shadow-2xs transition hover:border-brand-300 dark:border-stone-800 dark:bg-stone-900 dark:hover:border-stone-700"
                                                >
                                                    <div className="flex items-center justify-between gap-3">
                                                        <div className="flex min-w-0 items-center gap-3">
                                                            <img
                                                                src={item.bundle_image || item.image || '/brand/logo-circle.png'}
                                                                alt={item.bundle_name || 'Paket Bundling'}
                                                                onError={(e) => {
                                                                    const target = e.currentTarget;
                                                                    if (!target.src.endsWith('/brand/logo-circle.png')) {
                                                                        target.src = '/brand/logo-circle.png';
                                                                    }
                                                                }}
                                                                className="h-12 w-12 shrink-0 rounded-xl border border-stone-200 bg-stone-100 object-cover dark:border-stone-700 dark:bg-stone-800"
                                                            />
                                                            <h4 className="truncate text-sm font-bold text-stone-900 dark:text-white">
                                                                {item.bundle_name || 'Paket Bundling'}
                                                            </h4>
                                                        </div>
                                                        <button
                                                            type="button"
                                                            onClick={() => removeBundle(item.bundle_id!)}
                                                            className="shrink-0 cursor-pointer rounded-lg p-1.5 text-stone-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/50 dark:hover:text-rose-400"
                                                            title="Hapus paket"
                                                        >
                                                            <Trash2 className="h-4 w-4" />
                                                        </button>
                                                    </div>

                                                    <div className="mt-3 space-y-2.5">
                                                        {bItems.map((bi, idx) => {
                                                            const unitQty = bi.bundle_unit_qty || 1;
                                                            const lineNormal = bi.price * unitQty;
                                                            const perPkgDisc = Math.round(
                                                                (bi.discount_amount || 0) / pkgQty,
                                                            );
                                                            const lineDiscounted = Math.max(0, lineNormal - perPkgDisc);
                                                            const showVariant = Boolean(formatVariantLabel(bi.variant_label));

                                                            return (
                                                                <div
                                                                    key={bi.id}
                                                                    className="flex items-start justify-between gap-2 text-xs"
                                                                >
                                                                    <div className="min-w-0 flex-1">
                                                                        <div className="text-[10px] font-bold tracking-wide text-brand-700 uppercase dark:text-emerald-400">
                                                                            ITEM {idx + 1}
                                                                        </div>
                                                                        <div className="font-semibold text-stone-800 dark:text-stone-200">
                                                                            {bi.product_name}
                                                                            {showVariant ? ` (${bi.variant_label})` : ''}
                                                                        </div>
                                                                    </div>
                                                                    <div className="flex shrink-0 items-center gap-2 text-right">
                                                                        <span className="font-bold text-stone-700 dark:text-stone-300">
                                                                            {unitQty}x
                                                                        </span>
                                                                        <div>
                                                                            {lineNormal > lineDiscounted && (
                                                                                <div className="text-[10px] text-rose-500 line-through">
                                                                                    Rp {formatRp(lineNormal)}
                                                                                </div>
                                                                            )}
                                                                            <div className="font-bold text-stone-900 dark:text-white">
                                                                                Rp {formatRp(lineDiscounted)}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            );
                                                        })}
                                                    </div>

                                                    <div className="mt-3 flex items-center justify-between border-t border-stone-100 pt-2.5 text-xs dark:border-stone-800">
                                                        <span className="font-bold text-stone-900 dark:text-white">
                                                            Total Harga Paket ({pkgQty}x)
                                                        </span>
                                                        <div className="flex items-center gap-2">
                                                            {hasDisc && (
                                                                <s className="text-[11px] text-stone-400">
                                                                    Rp {formatRp(totalNormal)}
                                                                </s>
                                                            )}
                                                            <span className="font-black text-stone-900 dark:text-white">
                                                                Rp {formatRp(totalDiscounted)}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div className="mt-2.5 flex items-center justify-between gap-2">
                                                        <div className="inline-flex items-center rounded-full border border-stone-200 bg-white px-1 py-0.5 shadow-2xs dark:border-stone-700 dark:bg-stone-800">
                                                            <button
                                                                type="button"
                                                                onClick={() => updateBundleQuantity(item.bundle_id!, -1)}
                                                                className="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full text-stone-600 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-700"
                                                            >
                                                                −
                                                            </button>
                                                            <span className="min-w-[24px] text-center text-xs font-bold text-stone-900 dark:text-white">
                                                                {pkgQty}
                                                            </span>
                                                            <button
                                                                type="button"
                                                                onClick={() => updateBundleQuantity(item.bundle_id!, 1)}
                                                                className="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full text-stone-600 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-700"
                                                            >
                                                                +
                                                            </button>
                                                        </div>

                                                        <div className="text-right">
                                                            {hasDisc && (
                                                                <div className="text-[11px] text-rose-500 line-through">
                                                                    Rp {formatRp(totalNormal)}
                                                                </div>
                                                            )}
                                                            <div className="text-sm font-black text-stone-900 dark:text-emerald-400">
                                                                Rp {formatRp(totalDiscounted)}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            );
                                        }

                                        return (
                                    <div
                                        key={item.id}
                                        className="dark:bg-stone-850 flex items-center gap-3 rounded-2xl border border-stone-200/90 bg-white p-3 shadow-2xs transition hover:border-brand-300 sm:p-3.5 dark:border-stone-800 dark:bg-stone-900 dark:hover:border-stone-700"
                                    >
                                        {item.is_manual ? (
                                            <div className="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl border border-amber-300 bg-amber-500/10 text-amber-700 sm:h-16 sm:w-16 dark:border-amber-700/60 dark:bg-amber-400/10 dark:text-amber-400">
                                                <Calculator className="h-5 w-5 stroke-[2]" />
                                                <span className="mt-0.5 text-[9px] font-black tracking-wider uppercase">
                                                    Manual
                                                </span>
                                            </div>
                                        ) : (
                                            <img
                                                src={
                                                    item.image ||
                                                    '/brand/logo-circle.png'
                                                }
                                                alt={item.product_name}
                                                onError={(e) => {
                                                    const target =
                                                        e.currentTarget;
                                                    if (
                                                        !target.src.endsWith(
                                                            '/brand/logo-circle.png',
                                                        )
                                                    ) {
                                                        target.src =
                                                            '/brand/logo-circle.png';
                                                    }
                                                }}
                                                className="h-14 w-14 shrink-0 rounded-xl border border-stone-200 bg-stone-100 object-cover sm:h-16 sm:w-16 dark:border-stone-700 dark:bg-stone-800"
                                            />
                                        )}
                                        <div className="min-w-0 flex-1">
                                            <div className="flex items-start justify-between gap-2">
                                                <div className="flex min-w-0 flex-wrap items-center gap-1.5">
                                                    <h4 className="truncate text-sm leading-snug font-bold text-stone-900 dark:text-white">
                                                        {item.product_name}
                                                    </h4>
                                                    {item.is_manual && (
                                                        <span className="py-0.2 rounded border border-amber-300 bg-amber-100 px-1.5 text-[10px] font-extrabold text-amber-800 dark:border-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                                            Manual
                                                        </span>
                                                    )}
                                                    {item.is_dp && (
                                                        <span className="py-0.2 rounded border border-sky-300 bg-sky-100 px-1.5 text-[10px] font-extrabold text-sky-800 dark:border-sky-700 dark:bg-sky-950/60 dark:text-sky-300">
                                                            DP
                                                        </span>
                                                    )}
                                                    {item.id.startsWith('cybr-') && (
                                                        <span className="py-0.2 rounded border border-emerald-300 bg-emerald-100 px-1.5 text-[10px] font-extrabold text-emerald-800 dark:border-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                            C.Y.B.R Blend
                                                        </span>
                                                    )}
                                                </div>
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        updateQuantity(
                                                            item.id,
                                                            -item.quantity,
                                                        )
                                                    }
                                                    className="shrink-0 cursor-pointer rounded-lg p-1 text-stone-400 transition hover:bg-rose-50 hover:text-rose-600 dark:text-stone-500 dark:hover:bg-rose-950/50 dark:hover:text-rose-400"
                                                    title="Hapus produk ini dari keranjang"
                                                    aria-label="Hapus produk"
                                                >
                                                    <Trash2 className="h-4 w-4" />
                                                </button>
                                            </div>
                                            <div className="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-stone-600 dark:text-stone-300">
                                                {formatVariantLabel(item.variant_label) && (
                                                    <span className="rounded-md border border-brand-200 bg-brand-50 px-1.5 py-0.5 text-[11px] font-bold text-brand-800 dark:border-stone-700 dark:bg-stone-800 dark:text-amber-300">
                                                        {formatVariantLabel(item.variant_label)}
                                                    </span>
                                                )}
                                                <span className="font-medium text-stone-500 dark:text-stone-400">
                                                    @ Rp {formatRp(item.price)}
                                                </span>
                                                {item.is_manual && (
                                                    <>
                                                        <span className="text-[11px] font-semibold text-rose-600 dark:text-rose-400">
                                                            (HPP: Rp{' '}
                                                            {formatRp(
                                                                item.cost_price ||
                                                                    0,
                                                            )}
                                                            )
                                                        </span>
                                                        <button
                                                            type="button"
                                                            onClick={() =>
                                                                openManualOrderModal(
                                                                    item,
                                                                )
                                                            }
                                                            className="ml-1 flex cursor-pointer items-center gap-0.5 text-[11px] font-bold text-brand-700 hover:underline dark:text-amber-400"
                                                        >
                                                            <Pencil className="h-2.5 w-2.5" />
                                                            <span>Edit</span>
                                                        </button>
                                                    </>
                                                )}
                                            </div>

                                            {item.notes && !item.notes.startsWith('Rumus Otomatis') && (
                                                <div className="mt-1 text-[11px] font-medium text-emerald-800 dark:text-emerald-300">
                                                    {item.notes}
                                                </div>
                                            )}

                                            {item.cost_price !== undefined && item.cost_price > 0 && !item.is_manual && (
                                                <div className="mt-0.5 text-[10px] font-mono text-amber-600 dark:text-amber-400">
                                                    HPP: Rp {formatRp(item.cost_price)} | Laba: +Rp {formatRp(item.price - item.cost_price)}
                                                </div>
                                            )}

                                            {item.is_manual && (
                                                <div className="mt-1 flex items-center gap-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-400">
                                                    <span>
                                                        Laba Kotor: +Rp{' '}
                                                        {formatRp(
                                                            (item.price -
                                                                (item.cost_price ||
                                                                    0)) *
                                                                item.quantity,
                                                        )}
                                                    </span>
                                                    {item.price > 0 && (
                                                        <span className="text-[10px] text-stone-400 dark:text-stone-500">
                                                            (
                                                            {(
                                                                ((item.price -
                                                                    (item.cost_price ||
                                                                        0)) /
                                                                    item.price) *
                                                                100
                                                            ).toFixed(0)}
                                                            %)
                                                        </span>
                                                    )}
                                                </div>
                                            )}

                                            {/* Item Pricing & Discount Badge */}
                                            <div className="mt-2 flex flex-wrap items-center gap-1.5">
                                                {item.discount_amount &&
                                                item.discount_amount > 0 ? (
                                                    <>
                                                        <span className="text-sm font-black text-brand-900 dark:text-emerald-400">
                                                            Rp{' '}
                                                            {formatRp(
                                                                item.price *
                                                                    item.quantity -
                                                                    item.discount_amount,
                                                            )}
                                                        </span>
                                                        <s className="text-xs font-normal text-stone-400 dark:text-stone-400">
                                                            Rp{' '}
                                                            {formatRp(
                                                                item.price *
                                                                    item.quantity,
                                                            )}
                                                        </s>
                                                        <button
                                                            type="button"
                                                            onClick={() =>
                                                                openItemDiscountModal(
                                                                    item,
                                                                )
                                                            }
                                                            className="flex cursor-pointer items-center gap-1 rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100 active:scale-95 dark:border-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-200 dark:hover:bg-emerald-900"
                                                            title="Ubah diskon item"
                                                        >
                                                            <span>
                                                                Diskon{' '}
                                                                {item.discount_type ===
                                                                'percent'
                                                                    ? `${item.discount_value}%`
                                                                    : ''}{' '}
                                                                (-Rp{' '}
                                                                {formatRp(
                                                                    item.discount_amount,
                                                                )}
                                                                )
                                                            </span>
                                                            <span className="text-[10px] text-emerald-600 dark:text-emerald-300">
                                                                ✎
                                                            </span>
                                                        </button>
                                                    </>
                                                ) : (
                                                    <>
                                                        <span className="text-sm font-black text-brand-900 dark:text-emerald-400">
                                                            Rp{' '}
                                                            {formatRp(
                                                                item.price *
                                                                    item.quantity,
                                                            )}
                                                        </span>
                                                        <button
                                                            type="button"
                                                            onClick={() =>
                                                                openItemDiscountModal(
                                                                    item,
                                                                )
                                                            }
                                                            className="flex cursor-pointer items-center gap-1 rounded border border-dashed border-stone-300 px-2 py-0.5 text-xs font-semibold text-stone-600 transition hover:bg-stone-100 hover:text-brand-800 dark:border-stone-600 dark:bg-stone-800/80 dark:text-stone-300 dark:hover:bg-stone-800 dark:hover:text-white"
                                                            title="Tambah diskon khusus untuk produk ini"
                                                        >
                                                            <Percent className="h-3 w-3 text-brand-600 dark:text-amber-400" />
                                                            <span>
                                                                + Diskon
                                                            </span>
                                                        </button>
                                                    </>
                                                )}
                                                {!item.is_manual && (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            openTempPriceModal(
                                                                item,
                                                            )
                                                        }
                                                        className={`inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded border border-dashed transition active:scale-95 ${
                                                            item.original_price !==
                                                                undefined &&
                                                            item.original_price !==
                                                                item.price
                                                                ? 'border-amber-400 bg-amber-100 text-amber-800 hover:bg-amber-200 dark:border-amber-600 dark:bg-amber-900/60 dark:text-amber-200'
                                                                : 'border-amber-300 bg-amber-50/70 text-amber-700 hover:bg-amber-100 dark:border-amber-700/70 dark:bg-amber-950/40 dark:text-amber-300 dark:hover:bg-amber-900/50'
                                                        }`}
                                                        title={
                                                            item.original_price !==
                                                                undefined &&
                                                            item.original_price !==
                                                                item.price
                                                                ? 'Harga sementara diubah — klik untuk ubah/reset'
                                                                : 'Ubah harga sementara untuk transaksi ini'
                                                        }
                                                        aria-label="Ubah harga sementara"
                                                    >
                                                        <Pencil className="h-3 w-3" />
                                                    </button>
                                                )}
                                            </div>
                                        </div>

                                        {/* Qty Stepper */}
                                        <div className="flex shrink-0 items-center gap-1 rounded-xl border border-stone-200 bg-stone-100 p-1 dark:border-stone-700 dark:bg-stone-900">
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    updateQuantity(item.id, -1)
                                                }
                                                className="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg text-stone-700 transition hover:bg-stone-200 hover:text-stone-950 active:scale-95 sm:h-8 sm:w-8 dark:text-stone-200 dark:hover:bg-stone-800 dark:hover:text-white"
                                                aria-label="Kurang satu"
                                            >
                                                <Minus className="h-4 w-4" />
                                            </button>
                                            <span className="w-7 text-center text-sm font-black text-stone-900 dark:text-white">
                                                {item.quantity}
                                            </span>
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    updateQuantity(item.id, 1)
                                                }
                                                className="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg text-stone-700 transition hover:bg-stone-200 hover:text-stone-950 active:scale-95 sm:h-8 sm:w-8 dark:text-stone-200 dark:hover:bg-stone-800 dark:hover:text-white"
                                                aria-label="Tambah satu"
                                            >
                                                <Plus className="h-4 w-4" />
                                            </button>
                                        </div>
                                    </div>
                                        );
                                    });
                                })()
                            )}
                        </div>

                        {/* Cart Footer Summary (Sticky Bottom on PC & Tablet - Persis Screenshot Referensi) */}
                        <div className="sticky bottom-0 z-10 shrink-0 space-y-3 border-t border-stone-200 bg-white p-3.5 shadow-[0_-4px_16px_rgba(0,0,0,0.05)] dark:border-stone-800 dark:bg-stone-900">
                            {/* Pengiriman / Ongkos Kirim POS Section */}
                            <div className="space-y-2 rounded-xl border border-stone-200 bg-stone-50 p-2.5 dark:border-stone-700/80 dark:bg-stone-800/60">
                                <div className="flex items-center justify-between">
                                    <label className="flex cursor-pointer items-center gap-2 text-xs font-bold text-stone-800 select-none dark:text-stone-200">
                                        <input
                                            type="checkbox"
                                            checked={isDeliveryOrder}
                                            onChange={(e) =>
                                                setIsDeliveryOrder(
                                                    e.target.checked,
                                                )
                                            }
                                            className="h-4 w-4 cursor-pointer rounded text-brand-700 focus:ring-brand-500 dark:text-emerald-500"
                                        />
                                        <Truck className="h-4 w-4 text-brand-700 dark:text-amber-400" />
                                        <span>Kirim Pesanan (Ongkir)</span>
                                    </label>
                                    {isDeliveryOrder &&
                                        numericShippingCost > 0 && (
                                            <span className="rounded border border-blue-200 bg-blue-50 px-1.5 py-0.5 text-[10px] font-bold text-blue-700 dark:border-blue-800 dark:bg-blue-950/60 dark:text-blue-300">
                                                Rp{' '}
                                                {formatRp(numericShippingCost)}
                                            </span>
                                        )}
                                </div>

                                {isDeliveryOrder && (
                                    <div className="animate-in space-y-2 border-t border-stone-200 pt-1.5 fade-in dark:border-stone-700">
                                        <div>
                                            <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                                Nominal Ongkir (Rp):
                                            </label>
                                            <div className="relative mt-0.5">
                                                <span className="absolute top-1/2 left-2.5 -translate-y-1/2 text-xs font-bold text-stone-400">
                                                    Rp
                                                </span>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    value={
                                                        shippingCost === ''
                                                            ? ''
                                                            : shippingCost
                                                    }
                                                    onChange={(e) => {
                                                        const val =
                                                            e.target.value ===
                                                            ''
                                                                ? ''
                                                                : Math.max(
                                                                      0,
                                                                      parseFloat(
                                                                          e
                                                                              .target
                                                                              .value,
                                                                      ) || 0,
                                                                  );
                                                        setShippingCost(val);
                                                    }}
                                                    placeholder="0"
                                                    className="w-full rounded-lg border border-stone-300 bg-white py-1.5 pr-2.5 pl-8 text-xs font-bold text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                                />
                                            </div>
                                        </div>

                                        <div>
                                            <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                                Alamat Pengiriman:
                                            </label>
                                            <textarea
                                                rows={2}
                                                value={customerAddress}
                                                onChange={(e) =>
                                                    setCustomerAddress(
                                                        e.target.value,
                                                    )
                                                }
                                                placeholder="Alamat lengkap tujuan kirim..."
                                                className="mt-0.5 w-full resize-none rounded-lg border border-stone-300 bg-white px-2.5 py-1.5 text-xs text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                            />
                                        </div>

                                        <div>
                                            <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                                Kurir / Ekspedisi (Opsional):
                                            </label>
                                            <input
                                                type="text"
                                                value={shippingCourier}
                                                onChange={(e) =>
                                                    setShippingCourier(
                                                        e.target.value,
                                                    )
                                                }
                                                placeholder="J&T / JNE / SiCepat / Lalamove / Grab..."
                                                className="mt-0.5 w-full rounded-lg border border-stone-300 bg-white px-2.5 py-1.5 text-xs text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                            />
                                        </div>
                                    </div>
                                )}
                            </div>

                            <div className="space-y-1.5 text-xs sm:text-sm">
                                <div className="flex justify-between text-stone-600 dark:text-stone-300">
                                    <span className="font-medium text-stone-700 dark:text-stone-300">
                                        Subtotal
                                    </span>
                                    <span className="font-bold text-stone-900 dark:text-white">
                                        Rp {formatRp(grossSubtotal)}
                                    </span>
                                </div>

                                <div className="flex items-center justify-between text-stone-600 dark:text-stone-300">
                                    <div className="flex items-center gap-1.5">
                                        <span className="font-medium text-stone-700 dark:text-stone-300">
                                            Diskon
                                        </span>
                                        {cartDiscountValue > 0 &&
                                            cartDiscountType === 'percent' && (
                                                <span className="py-0.2 rounded border border-emerald-200 bg-emerald-50 px-1.5 text-[10px] font-bold text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                    {cartDiscountValue}%
                                                </span>
                                            )}
                                        <button
                                            type="button"
                                            onClick={openCartDiscountModal}
                                            className="cursor-pointer text-xs font-bold text-sky-600 hover:underline dark:text-sky-300"
                                            title="Atur Diskon Transaksi (Nominal / Persentase)"
                                        >
                                            [Ubah]
                                        </button>
                                    </div>
                                    <div className="text-right">
                                        <span className="font-bold text-stone-900 dark:text-stone-200">
                                            -Rp {formatRp(discountAmount)}
                                        </span>
                                        {totalItemDiscounts > 0 &&
                                            cartDiscountAmount > 0 && (
                                                <div className="text-[10px] text-stone-400 dark:text-stone-400">
                                                    Item: -Rp{' '}
                                                    {formatRp(
                                                        totalItemDiscounts,
                                                    )}{' '}
                                                    | Trx: -Rp{' '}
                                                    {formatRp(
                                                        cartDiscountAmount,
                                                    )}
                                                </div>
                                            )}
                                    </div>
                                </div>

                                {isDeliveryOrder && numericShippingCost > 0 && (
                                    <div className="flex items-center justify-between text-stone-600 dark:text-stone-300">
                                        <div className="flex items-center gap-1.5">
                                            <span className="font-medium text-stone-700 dark:text-stone-300">
                                                Ongkos Kirim
                                            </span>
                                            {shippingCourier && (
                                                <span className="py-0.2 rounded border border-blue-200 bg-blue-50 px-1.5 text-[10px] font-bold text-blue-800 dark:border-blue-800 dark:bg-blue-950/60 dark:text-blue-300">
                                                    {shippingCourier}
                                                </span>
                                            )}
                                        </div>
                                        <span className="font-bold text-stone-900 dark:text-stone-200">
                                            Rp {formatRp(numericShippingCost)}
                                        </span>
                                    </div>
                                )}

                                <div className="flex items-baseline justify-between border-t border-stone-200 pt-2 dark:border-stone-800">
                                    <span className="text-sm font-bold tracking-wide text-stone-900 uppercase dark:text-stone-200">
                                        TOTAL
                                    </span>
                                    <span className="text-2xl font-black text-stone-950 dark:text-emerald-400">
                                        Rp {formatRp(totalAmount)}
                                    </span>
                                </div>
                            </div>

                            <button
                                type="button"
                                disabled={cart.length === 0}
                                onClick={openCheckout}
                                className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl bg-[#273a41] px-4 py-3.5 text-sm font-black tracking-wider text-white shadow-md transition-all hover:bg-[#1e2e34] active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-40"
                            >
                                <span>BAYAR (F4)</span>
                                <ChevronRight className="h-5 w-5 stroke-[2.8]" />
                            </button>
                        </div>
                    </aside>
                </div>
            )}

            {/* ========================================================================= */}
            {/* VIEW: ANTRIAN PESANAN (HOLD / QUEUE ORDERS)                               */}
            {/* ========================================================================= */}
            <QueueTab
                isActive={activeTab === 'queue'}
                heldOrdersList={heldOrdersList}
                cashierName={cashier.name}
                onBackToCashier={() => setActiveTab('cashier')}
                handleDeleteQueueOrder={handleDeleteQueueOrder}
                handleRestoreQueueOrder={handleRestoreQueueOrder}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* VIEW 2: TRANSAKSI (RIWAYAT TRANSAKSI POS DENGAN FILTER TANGGAL)            */}
            {/* ========================================================================= */}
            <TransactionsTab
                isActive={activeTab === 'transactions'}
                isStaffRestricted={isStaffRestricted}
                cashierName={cashier.name}
                historyFilter={historyFilter}
                setHistoryFilter={setHistoryFilter}
                historyStatusFilter={historyStatusFilter}
                setHistoryStatusFilter={setHistoryStatusFilter}
                historyStartDate={historyStartDate}
                setHistoryStartDate={setHistoryStartDate}
                historyEndDate={historyEndDate}
                setHistoryEndDate={setHistoryEndDate}
                historySearch={historySearch}
                setHistorySearch={setHistorySearch}
                recentOrders={recentOrders}
                filteredOrders={filteredOrders}
                historyTotalAmount={historyTotalAmount}
                isLoadingHistory={isLoadingHistory}
                fetchHistoryOrders={fetchHistoryOrders}
                printerForm={printerForm}
                setCompletedReceipt={setCompletedReceipt}
                setIsReceiptModalOpen={setIsReceiptModalOpen}
                handleOpenRefundModal={handleOpenRefundModal}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* VIEW 3: INVENTORI (KATALOG & STOK PRODUK RETAIL)                           */}
            {/* ========================================================================= */}
            <InventoryTab
                isActive={activeTab === 'inventory'}
                inventorySearch={inventorySearch}
                setInventorySearch={setInventorySearch}
                inventoryFilter={inventoryFilter}
                setInventoryFilter={setInventoryFilter}
                filteredInventory={filteredInventory}
                allProducts={products}
                formatRp={formatRp}
                onSyncStock={() => pullLatestCatalogData(false)}
                isSyncingStock={isDownloadingCatalog}
                lastStockSync={lastCatalogSync}
            />

            <WarrantyTab
                isActive={activeTab === 'warranty'}
                showToast={showToast}
            />

            <CustomersTab
                isActive={activeTab === 'customers'}
                showToast={showToast}
                onSelectCustomer={(customer) => {
                    setCustomerName(customer.name || '');
                    setCustomerPhone(customer.phone || '');
                    if (customer.address) {
                        setCustomerAddress(customer.address);
                    }
                    setActiveTab('cashier');
                    showToast(`Pelanggan "${customer.name}" dipilih`);
                }}
            />

            <SuppliersTab
                isActive={activeTab === 'suppliers'}
                showToast={showToast}
            />

            {/* ========================================================================= */}
            {/* VIEW 4: KAS MASUK-KELUAR (ARUS KAS LACI)                                  */}
            {/* ========================================================================= */}
            <CashFlowTab
                isActive={activeTab === 'cash_flow'}
                cashFlowPeriod={cashFlowPeriod}
                setCashFlowPeriod={setCashFlowPeriod}
                cashFlowDate={cashFlowDate}
                setCashFlowDate={setCashFlowDate}
                cashFlowMonth={cashFlowMonth}
                setCashFlowMonth={setCashFlowMonth}
                getLocalDateString={getLocalDateString}
                cashDrawer={cashDrawer}
                isLoadingCashFlow={isLoadingCashFlow}
                flowType={flowType}
                setFlowType={setFlowType}
                flowPaymentMethod={flowPaymentMethod}
                setFlowPaymentMethod={setFlowPaymentMethod}
                flowCategory={flowCategory}
                setFlowCategory={setFlowCategory}
                flowAmount={flowAmount}
                setFlowAmount={setFlowAmount}
                flowTransactionDate={flowTransactionDate}
                setFlowTransactionDate={setFlowTransactionDate}
                flowDescription={flowDescription}
                setFlowDescription={setFlowDescription}
                isSavingCashFlow={isSavingCashFlow}
                handleAddCashFlow={handleAddCashFlow}
                cashFlowsList={cashFlowsList}
                handleDeleteCashFlow={handleDeleteCashFlow}
                onOpenMoneyExchange={openMoneyExchangeModal}
                onOpenCashWithdrawal={() => setIsCashWithdrawalOpen(true)}
                onOpenStoreClosing={() => navigateToTab('store_closing')}
                formatRp={formatRp}
                isOwner={isOwner}
            />

            <CashWithdrawalModal
                isOpen={isCashWithdrawalOpen}
                onClose={() => setIsCashWithdrawalOpen(false)}
                currentDrawerCash={Number(cashDrawer?.net_cash ?? 0)}
                totalTaken={Number(cashDrawer?.cash_taken ?? 0)}
                defaultDate={cashFlowDate}
                withdrawals={cashWithdrawalsList}
                isSaving={isSavingCashWithdrawal}
                isOwner={isOwner}
                onSubmit={handleStoreCashWithdrawal}
                onDelete={handleDeleteCashFlow}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* VIEW 4B: TUTUP TOKO & REKAP HARIAN                                        */}
            {/* ========================================================================= */}
            <StoreClosingTab
                isActive={activeTab === 'store_closing'}
                closingDate={storeClosingDate}
                setClosingDate={setStoreClosingDate}
                recap={storeClosingRecap}
                history={storeClosingHistory}
                isLoading={isLoadingStoreClosing}
                isSaving={isSavingStoreClosing}
                actualCash={closingActualCash}
                setActualCash={setClosingActualCash}
                actualNonCash={closingActualNonCash}
                setActualNonCash={setClosingActualNonCash}
                closingNotes={closingNotes}
                setClosingNotes={setClosingNotes}
                onRefresh={fetchStoreClosingSummary}
                onSubmitClosing={handleSubmitStoreClosing}
                onDeleteClosing={handleDeleteStoreClosing}
                onPrintClosing={handlePrintStoreClosing}
                formatRp={formatRp}
                isOwner={isOwner}
            />

            {/* ========================================================================= */}
            {/* VIEW 5: LAPORAN PENJUALAN                                                 */}
            {/* ========================================================================= */}
            <ReportsTab
                isActive={activeTab === 'reports'}
                cashier={cashier}
                canAccessProfitLoss={canAccessProfitLoss}
                isStaffRestricted={isStaffRestricted}
                navigateToTab={navigateToTab}
                reportPeriod={reportPeriod}
                setReportPeriod={setReportPeriod}
                reportDate={reportDate}
                setReportDate={setReportDate}
                reportMonth={reportMonth}
                setReportMonth={setReportMonth}
                reportStartDate={reportStartDate}
                setReportStartDate={setReportStartDate}
                reportEndDate={reportEndDate}
                setReportEndDate={setReportEndDate}
                reportStaffId={reportStaffId}
                setReportStaffId={setReportStaffId}
                staff={staff}
                isLoadingReport={isLoadingReport}
                reportData={reportData}
                fetchSalesReport={fetchSalesReport}
                handlePrintSalesReport={handlePrintSalesReport}
                onOpenMoneyExchange={openMoneyExchangeModal}
                formatRp={formatRp}
            />

            <MoneyExchangeModal
                isOpen={isMoneyExchangeOpen}
                onClose={() => setIsMoneyExchangeOpen(false)}
                exchanges={moneyExchangesList}
                isLoading={isLoadingMoneyExchanges}
                isSaving={isSavingMoneyExchange}
                defaultDate={
                    activeTab === 'reports' ? reportDate : cashFlowDate
                }
                estimatedDrawerCash={
                    activeTab === 'reports' && reportData?.cash_drawer
                        ? Number(reportData.cash_drawer.net_cash ?? 0)
                        : Number(cashDrawer?.net_cash ?? 0)
                }
                onSubmit={handleStoreMoneyExchange}
                onDelete={handleDeleteMoneyExchange}
                isOwner={isOwner}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* VIEW 5B: LAPORAN LABA RUGI (HANYA OWNER & ADMIN)                         */}
            {/* ========================================================================= */}
            <ProfitLossTab
                isActive={activeTab === 'profit_loss'}
                canAccessProfitLoss={canAccessProfitLoss}
                navigateToTab={navigateToTab}
                plPeriod={plPeriod}
                setPlPeriod={setPlPeriod}
                plDate={plDate}
                setPlDate={setPlDate}
                plMonth={plMonth}
                setPlMonth={setPlMonth}
                getLocalDateString={getLocalDateString}
                isLoadingProfitLoss={isLoadingProfitLoss}
                profitLossData={profitLossData}
                fetchProfitLossReport={fetchProfitLossReport}
                handlePrintProfitLossReport={handlePrintProfitLossReport}
                isExportingPlExcel={isExportingPlExcel}
                handleExportProfitLossExcel={handleExportProfitLossExcel}
                selectedPlExpenseCategory={selectedPlExpenseCategory}
                setSelectedPlExpenseCategory={setSelectedPlExpenseCategory}
                expandedPlOrderId={expandedPlOrderId}
                setExpandedPlOrderId={setExpandedPlOrderId}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* VIEW 6: PENGATURAN (PRINTER & STRUK, PEMBAYARAN, TEMA, STAF)             */}
            {/* ========================================================================= */}
            <SettingsTab
                isActive={activeTab === 'settings'}
                cashier={cashier}
                settingsSubTab={settingsSubTab}
                setSettingsSubTab={setSettingsSubTab}
                printerForm={printerForm}
                setPrinterForm={setPrinterForm}
                paymentForm={paymentForm}
                setPaymentForm={setPaymentForm}
                gridDensity={gridDensity}
                updateGridDensity={updateGridDensity}
                gridColumns={gridColumns}
                updateGridColumns={updateGridColumns}
                isMobilePos={isMobilePos}
                connectedUsbPrinter={connectedUsbPrinter}
                connectedBtPrinter={connectedBtPrinter}
                openBluetoothScannerModal={openBluetoothScannerModal}
                handleDisconnectBtPrinter={handleDisconnectBtPrinter}
                availableWindowsPrinters={availableWindowsPrinters}
                isLoadingWindowsPrinters={isLoadingWindowsPrinters}
                refreshWindowsPrinters={refreshWindowsPrinters}
                handleSavePrinterSettings={handleSavePrinterSettings}
                handleSavePaymentSettings={handleSavePaymentSettings}
                handleSaveLayoutSettings={handleSaveLayoutSettings}
                isSavingSettings={isSavingSettings}
                handleRunTestPrint={handleRunTestPrint}
                handleResetPrinterDefaults={handleResetPrinterDefaults}
                getSampleTestReceipt={getSampleTestReceipt}
                handlePreviewReceipt={handlePreviewReceipt}
                isBtPrinting={isBtPrinting}
                isOwner={isOwner}
                staff={staff}
                staffSearchQuery={staffSearchQuery}
                setStaffSearchQuery={setStaffSearchQuery}
                staffName={staffName}
                setStaffName={setStaffName}
                staffEmail={staffEmail}
                setStaffEmail={setStaffEmail}
                staffPhone={staffPhone}
                setStaffPhone={setStaffPhone}
                staffRole={staffRole}
                setStaffRole={setStaffRole}
                staffPassword={staffPassword}
                setStaffPassword={setStaffPassword}
                staffPasswordConfirm={staffPasswordConfirm}
                setStaffPasswordConfirm={setStaffPasswordConfirm}
                isAddingStaff={isAddingStaff}
                handleCreateStaff={handleCreateStaff}
                handleDeleteStaff={handleDeleteStaff}
                deletingStaffId={deletingStaffId}
                staffFormError={staffFormError}
                showToast={showToast}
            />

            {/* === MOBILE STICKY BOTTOM CHECKOUT BUTTON (Halaman Produk: Hanya Tampil Tombol Lihat Keranjang Ringkas) === */}
            {activeTab === 'cashier' && cart.length > 0 && (
                <div className="fixed right-0 bottom-0 left-0 z-30 animate-in border-t border-stone-200 bg-white p-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,0.12)] duration-200 slide-in-from-bottom md:hidden dark:border-stone-800 dark:bg-stone-900">
                    <button
                        type="button"
                        onClick={() => setIsMobileCartOpen(true)}
                        className="flex w-full cursor-pointer items-center justify-between rounded-2xl bg-[#273a41] px-4 py-3 text-sm font-black tracking-wider text-white shadow-md transition-all hover:bg-[#1e2e34] active:scale-[0.99] dark:bg-brand-700 dark:hover:bg-brand-600"
                    >
                        <div className="flex items-center gap-2">
                            <span className="rounded-lg bg-white/20 px-2 py-0.5 text-xs font-bold text-white">
                                {totalItemsCount} item
                            </span>
                            <span className="text-xs font-extrabold sm:text-sm">
                                LIHAT KERANJANG
                            </span>
                        </div>
                        <div className="flex items-center gap-1.5 text-sm font-black sm:text-base">
                            <span>Rp {formatRp(totalAmount)}</span>
                            <ChevronRight className="h-4 w-4 stroke-[2.8]" />
                        </div>
                    </button>
                </div>
            )}

            {/* === MOBILE CART SLIDE-UP DRAWER === */}
            <MobileCartDrawer
                isOpen={isMobileCartOpen}
                onClose={() => setIsMobileCartOpen(false)}
                totalItemsCount={totalItemsCount}
                cart={cart}
                openSharePreBillModal={openSharePreBillModal}
                openHoldModal={openHoldModal}
                openManualOrderModal={openManualOrderModal}
                openItemDiscountModal={openItemDiscountModal}
                openTempPriceModal={openTempPriceModal}
                updateQuantity={updateQuantity}
                discountAmount={discountAmount}
                isDeliveryOrder={isDeliveryOrder}
                setIsDeliveryOrder={setIsDeliveryOrder}
                numericShippingCost={numericShippingCost}
                shippingCost={shippingCost}
                setShippingCost={setShippingCost}
                customerAddress={customerAddress}
                setCustomerAddress={setCustomerAddress}
                shippingCourier={shippingCourier}
                setShippingCourier={setShippingCourier}
                grossSubtotal={grossSubtotal}
                cartDiscountValue={cartDiscountValue}
                cartDiscountType={cartDiscountType}
                openCartDiscountModal={openCartDiscountModal}
                totalItemDiscounts={totalItemDiscounts}
                cartDiscountAmount={cartDiscountAmount}
                totalAmount={totalAmount}
                openCheckout={openCheckout}
                formatRp={formatRp}
            />

            {/* === MODAL 1: VARIANT PICKER MODAL (Coffee Beans & Retail) === */}
            <VariantPickerModal
                product={variantPickerProduct}
                onClose={() => setVariantPickerProduct(null)}
                onSelectVariant={addToCart}
                formatRp={formatRp}
            />

            {/* === MODAL 1B: C.Y.B.R STUDIO RACIK MODAL (KASIR POS) === */}
            <CybrModal
                isOpen={isCybrModalOpen}
                product={cybrProduct}
                onClose={() => setIsCybrModalOpen(false)}
                cybrRatioA={cybrRatioA}
                setCybrRatioA={setCybrRatioA}
                cybrSelectedVariant={cybrSelectedVariant}
                setCybrSelectedVariant={setCybrSelectedVariant}
                availableCybrVariants={availableCybrVariants}
                cybrBeanA={cybrBeanA}
                setCybrBeanA={setCybrBeanA}
                cybrBeanB={cybrBeanB}
                setCybrBeanB={setCybrBeanB}
                availableCybrBeans={availableCybrBeans}
                isSameCybrBean={isSameCybrBean}
                cybrCustomName={cybrCustomName}
                setCybrCustomName={setCybrCustomName}
                cybrCalculatedCostPrice={cybrCalculatedCostPrice}
                cybrCalculatedPrice={cybrCalculatedPrice}
                cybrMarginPct={cybrMarginPct}
                handleAddCybrToCart={handleAddCybrToCart}
                formatRp={formatRp}
            />

            {/* === MODAL 2: CHECKOUT & PAYMENT MODAL === */}
            <CheckoutModal
                isOpen={isCheckoutModalOpen}
                onClose={() => setIsCheckoutModalOpen(false)}
                totalAmount={totalAmount}
                discountAmount={discountAmount}
                numericShippingCost={numericShippingCost}
                paymentForm={paymentForm}
                paymentMethod={paymentMethod}
                setPaymentMethod={setPaymentMethod}
                cashTendered={cashTendered}
                setCashTendered={setCashTendered}
                splitCashAmount={splitCashAmount}
                setSplitCashAmount={setSplitCashAmount}
                splitNonCashMethod={splitNonCashMethod}
                setSplitNonCashMethod={setSplitNonCashMethod}
                quickCashOptions={quickCashOptions}
                cashChange={cashChange}
                customerName={customerName}
                setCustomerName={setCustomerName}
                customerPhone={customerPhone}
                setCustomerPhone={setCustomerPhone}
                isDeliveryOrder={isDeliveryOrder}
                setIsDeliveryOrder={setIsDeliveryOrder}
                shippingCost={shippingCost}
                setShippingCost={setShippingCost}
                shippingCourier={shippingCourier}
                setShippingCourier={setShippingCourier}
                customerAddress={customerAddress}
                setCustomerAddress={setCustomerAddress}
                isSubmitting={isSubmitting}
                handleProcessCheckout={handleProcessCheckout}
                formatRp={formatRp}
                cartItems={cart}
                onUpdateItemSerials={(itemId, serials) => {
                    setCart((prev) =>
                        prev.map((c) =>
                            c.id === itemId ? { ...c, serial_numbers: serials } : c,
                        ),
                    );
                }}
            />

            {/* === MODAL: REFUND TRANSAKSI === */}
            <RefundModal
                isOpen={isRefundModalOpen}
                order={selectedOrderForRefund}
                onClose={() => {
                    setIsRefundModalOpen(false);
                    setSelectedOrderForRefund(null);
                }}
                refundAmount={refundAmount}
                setRefundAmount={setRefundAmount}
                refundReason={refundReason}
                setRefundReason={setRefundReason}
                isProcessingRefund={isProcessingRefund}
                handleConfirmRefund={handleConfirmRefund}
                formatRp={formatRp}
            />

            {/* === MODAL 3: RECEIPT & SUCCESS / PREVIEW MODAL === */}
            <ReceiptModal
                isOpen={isReceiptModalOpen}
                receipt={completedReceipt}
                onClose={() => {
                    setIsReceiptModalOpen(false);
                    setCompletedReceipt(null);
                }}
                printerForm={printerForm}
                isMobilePos={isMobilePos}
                handleBluetoothPrint={handleBluetoothPrint}
                isBtPrinting={isBtPrinting}
                connectedBtPrinter={connectedBtPrinter}
                openBluetoothScannerModal={openBluetoothScannerModal}
                showToast={showToast}
            />

            {/* === MODAL: PENCARIAN & KONEKSI PRINTER BLUETOOTH (ANDROID APK & WEB BT) === */}
            <BluetoothScannerModal
                isOpen={isBtScannerModalOpen}
                onClose={closeBluetoothScannerModal}
                btStatusMessage={btStatusMessage}
                pendingBtReceipt={pendingBtReceipt}
                completedReceipt={completedReceipt}
                connectedBtPrinter={connectedBtPrinter}
                isBtPrinting={isBtPrinting}
                executeDirectBtPrint={executeDirectBtPrint}
                getSampleTestReceipt={getSampleTestReceipt}
                setPendingBtReceipt={setPendingBtReceipt}
                setBtStatusMessage={setBtStatusMessage}
                handleDisconnectBtPrinter={handleDisconnectBtPrinter}
                btDevices={btDevices}
                isBtScanning={isBtScanning}
                handleStartBtScan={handleStartBtScan}
                connectingBtAddress={connectingBtAddress}
                handleConnectAndroidBtDevice={handleConnectAndroidBtDevice}
                printerForm={printerForm}
            />

            {/* === MODAL: ORDERAN MANUAL (NAMA, HPP, HARGA JUAL) === */}
            <ManualOrderModal
                isOpen={isManualOrderModalOpen}
                onClose={() => setIsManualOrderModalOpen(false)}
                editingManualCartItemId={editingManualCartItemId}
                manualProductName={manualProductName}
                setManualProductName={setManualProductName}
                manualVariantLabel={manualVariantLabel}
                setManualVariantLabel={setManualVariantLabel}
                manualCostPrice={manualCostPrice}
                setManualCostPrice={setManualCostPrice}
                manualPrice={manualPrice}
                setManualPrice={setManualPrice}
                manualQuantity={manualQuantity}
                setManualQuantity={setManualQuantity}
                manualDpEnabled={manualDpEnabled}
                setManualDpEnabled={setManualDpEnabled}
                manualDpType={manualDpType}
                setManualDpType={setManualDpType}
                manualDpValue={String(manualDpValue)}
                setManualDpValue={setManualDpValue}
                handleSaveManualItem={handleSaveManualItem}
                formatRp={formatRp}
            />

            {/* === MODAL: SIMPAN PESANAN KE ANTRIAN (HOLD ORDER) === */}
            <HoldOrderModal
                isOpen={isHoldModalOpen}
                onClose={() => setIsHoldModalOpen(false)}
                totalAmount={totalAmount}
                totalItemsCount={totalItemsCount}
                customerName={holdCustomerName}
                setCustomerName={setHoldCustomerName}
                customerPhone={holdCustomerPhone}
                setCustomerPhone={setHoldCustomerPhone}
                notes={holdNotes}
                setNotes={setHoldNotes}
                holdStock={holdStock}
                setHoldStock={setHoldStock}
                onSubmit={handleConfirmHoldOrder}
                isSubmitting={isHoldingSubmit}
                formatRp={formatRp}
            />

            {/* === MODAL: BAGIKAN STRUK PESANAN KE WHATSAPP (INVOICE DIGITAL A4 PDF) === */}
            <SharePreBillModal
                isOpen={isSharePreBillModalOpen}
                onClose={() => setIsSharePreBillModalOpen(false)}
                customerPhone={sharePreBillCustomerPhone}
                setCustomerPhone={setSharePreBillCustomerPhone}
                customerName={sharePreBillCustomerName}
                setCustomerName={setSharePreBillCustomerName}
                includeBank={sharePreBillIncludeBank}
                setIncludeBank={setSharePreBillIncludeBank}
                notes={sharePreBillNotes}
                setNotes={setSharePreBillNotes}
                totalAmount={totalAmount}
                formatRp={formatRp}
                currentPreBillData={currentPreBillData}
                generatePreBillWhatsAppText={generatePreBillWhatsAppText}
                onShareWhatsApp={handleShareWhatsAppPreBill}
                onCopy={handleCopyPreBill}
                isCopied={isPreBillCopied}
                onDownloadPdf={handleDownloadA4InvoicePdf}
                onPrint={handlePrintPreBill}
            />

            {/* --- MODAL PENGATURAN DISKON TRANSAKSI (NOMINAL / PERSENTASE) --- */}
            <CartDiscountModal
                isOpen={isCartDiscountModalOpen}
                onClose={() => setIsCartDiscountModalOpen(false)}
                tempDiscountType={tempDiscountType}
                setTempDiscountType={setTempDiscountType}
                tempDiscountValue={tempDiscountValue}
                setTempDiscountValue={setTempDiscountValue}
                netAfterItemDiscounts={netAfterItemDiscounts}
                cartDiscountValue={cartDiscountValue}
                clearCartDiscount={clearCartDiscount}
                applyCartDiscount={applyCartDiscount}
                formatRp={formatRp}
            />

            {/* --- MODAL PENGATURAN DISKON PER-ITEM (NOMINAL / PERSENTASE) --- */}
            <ItemDiscountModal
                item={editingDiscountItem}
                onClose={() => setEditingDiscountItem(null)}
                itemDiscountType={itemDiscountType}
                setItemDiscountType={setItemDiscountType}
                itemDiscountValue={itemDiscountValue}
                setItemDiscountValue={setItemDiscountValue}
                removeItemDiscount={removeItemDiscount}
                saveItemDiscount={saveItemDiscount}
                formatRp={formatRp}
            />

            {/* === MODAL: UBAH HARGA SEMENTARA ITEM === */}
            <TempPriceModal
                item={editingTempPriceItem}
                onClose={() => setEditingTempPriceItem(null)}
                tempPriceValue={tempPriceValue}
                setTempPriceValue={setTempPriceValue}
                onSave={saveTempPrice}
                onReset={resetTempPrice}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* MODAL: MODE OFFLINE & SINKRONISASI DATA                                     */}
            {/* ========================================================================= */}
            <OfflineSyncModal
                isOpen={isOfflineModalOpen}
                onClose={() => setIsOfflineModalOpen(false)}
                isOnline={isOnline}
                manualOffline={manualOffline}
                toggleManualOffline={toggleManualOffline}
                isEffectiveOffline={isEffectiveOffline}
                syncStatusMessage={syncStatusMessage}
                isSyncing={isSyncing}
                products={products}
                categories={categories}
                lastCatalogSync={lastCatalogSync}
                isDownloadingCatalog={isDownloadingCatalog}
                pullLatestCatalogData={pullLatestCatalogData}
                offlineOrders={offlineOrders}
                syncOfflineOrdersToServer={syncOfflineOrdersToServer}
                exportOfflineOrdersToFile={exportOfflineOrdersToFile}
                handleImportOrdersFile={handleImportOrdersFile}
                formatRp={formatRp}
            />

            {/* ========================================================================= */}
            {/* MODAL DIALOG MENGATUR PRINTER & MARGIN STRUK                                */}
            {/* ========================================================================= */}
            <PrinterModal
                isOpen={isPrinterModalOpen}
                onClose={() => setIsPrinterModalOpen(false)}
                printerForm={printerForm}
                setPrinterForm={setPrinterForm}
                handleResetPrinterDefaults={handleResetPrinterDefaults}
                handleRunTestPrint={handleRunTestPrint}
                handleSavePrinterSettings={handleSavePrinterSettings}
                isSavingSettings={isSavingSettings}
            />

            {/* --- FLOATING TOAST NOTIFICATION --- */}
            {feedbackMessage && (
                <div className="fixed bottom-16 left-1/2 z-50 flex -translate-x-1/2 animate-in items-center gap-2 rounded-full border border-brand-800 bg-brand-950 px-4 py-2 text-xs font-semibold text-white shadow-xl fade-in slide-in-from-bottom-2 md:bottom-6">
                    <CheckCircle2 className="h-4 w-4 shrink-0 text-emerald-400" />
                    <span>{feedbackMessage}</span>
                </div>
            )}
        </div>
    );
}

interface ErrorBoundaryState {
    hasError: boolean;
    error: Error | null;
}

class PosErrorBoundary extends React.Component<
    { children: React.ReactNode },
    ErrorBoundaryState
> {
    constructor(props: { children: React.ReactNode }) {
        super(props);
        this.state = { hasError: false, error: null };
    }

    static getDerivedStateFromError(error: Error): ErrorBoundaryState {
        return { hasError: true, error };
    }

    componentDidCatch(error: Error, errorInfo: React.ErrorInfo) {
        console.error('POS Crash Intercepted by ErrorBoundary:', error, errorInfo);
    }

    handleReset = () => {
        try {
            localStorage.removeItem('sanubari_pos_cached_catalog_v1');
            localStorage.removeItem('pos_cart_items');
            localStorage.removeItem('pos_cart_discount');
            localStorage.removeItem('pos_offline_orders_v1');
            localStorage.removeItem('sanubari_pos_manual_offline_v1');
            if ('caches' in window) {
                caches.keys().then((names) => {
                    names.forEach((name) => caches.delete(name));
                });
            }
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.getRegistrations().then((registrations) => {
                    for (const registration of registrations) {
                        registration.unregister();
                    }
                });
            }
        } catch {}
        window.location.reload();
    };

    render() {
        if (this.state.hasError) {
            return (
                <div className="flex min-h-screen flex-col items-center justify-center bg-stone-950 p-6 text-center text-white">
                    <div className="w-full max-w-md space-y-4 rounded-2xl border border-stone-800 bg-stone-900 p-6 shadow-2xl">
                        <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-500/20 text-rose-400">
                            <RotateCcw className="h-6 w-6" />
                        </div>
                        <h2 className="text-lg font-bold text-stone-100">
                            Terjadi Kesalahan Tampilan POS
                        </h2>
                        <p className="text-xs text-stone-400">
                            Sistem mendeteksi kendala pada data cache terminal kasir. Silakan klik tombol di bawah untuk membersihkan cache dan memuat ulang.
                        </p>
                        {this.state.error && (
                            <pre className="overflow-x-auto rounded-lg bg-stone-950 p-2.5 text-left font-mono text-[10px] text-rose-400/80">
                                {this.state.error.message}
                            </pre>
                        )}
                        <div className="flex gap-2 pt-2">
                            <button
                                type="button"
                                onClick={() => window.location.reload()}
                                className="flex-1 cursor-pointer rounded-xl bg-brand-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-brand-600"
                            >
                                Muat Ulang
                            </button>
                            <button
                                type="button"
                                onClick={this.handleReset}
                                className="flex-1 cursor-pointer rounded-xl border border-stone-700 bg-stone-800 px-4 py-2.5 text-xs font-bold text-stone-200 transition hover:bg-stone-700"
                            >
                                Bersihkan Cache POS
                            </button>
                        </div>
                    </div>
                </div>
            );
        }

        return this.props.children;
    }
}

export default function PosPage(props: PosProps) {
    return (
        <PosErrorBoundary>
            <PosContent {...props} />
        </PosErrorBoundary>
    );
}
