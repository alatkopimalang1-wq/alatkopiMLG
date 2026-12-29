import React, { useEffect, useState } from 'react';
import { Head } from '@inertiajs/react';
import { formatVariantLabel } from '@/lib/variant-utils';
import {
    CheckCircle2,
    Coffee,
    Maximize2,
    Minimize2,
    Monitor,
    QrCode,
    ShieldCheck,
    ShoppingBag,
    Sparkles,
} from 'lucide-react';

export const POS_DISPLAY_CHANNEL = 'sanubari_pos_display';
export const POS_DISPLAY_STORAGE_KEY = 'sanubari_pos_display_state';

export interface DisplayCartItem {
    id: string;
    product_name: string;
    variant_label: string;
    price: number;
    quantity: number;
    image?: string;
    discount_amount?: number;
    notes?: string;
}

export interface PosDisplayState {
    mode: 'idle' | 'cart' | 'qris' | 'checkout' | 'success';
    cart: DisplayCartItem[];
    subtotal: number;
    discountAmount: number;
    shippingCost: number;
    totalAmount: number;
    paymentMethod: 'cash' | 'qris' | 'debit' | 'bank_transfer';
    cashTendered: number;
    cashChange: number;
    customerName?: string;
    completedReceipt?: {
        order_number: string;
        total_amount: number;
        payment_method_label?: string;
        cash_change?: number;
    } | null;
    updatedAt: number;
}

interface PromoSlide {
    title: string;
    subtitle: string;
    image_url: string | null;
}

interface DisplayProps {
    store: {
        name: string;
        tagline: string;
        address: string;
        phone: string;
        instagram: string;
    };
    qris: {
        enabled: boolean;
        merchant_name: string;
        nmid: string;
        image_url: string | null;
        instructions: string;
    };
    promo_slides: PromoSlide[];
}

const defaultDisplayState: PosDisplayState = {
    mode: 'idle',
    cart: [],
    subtotal: 0,
    discountAmount: 0,
    shippingCost: 0,
    totalAmount: 0,
    paymentMethod: 'cash',
    cashTendered: 0,
    cashChange: 0,
    completedReceipt: null,
    updatedAt: 0,
};

function formatRp(num: number): string {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

export default function PosCustomerDisplay({
    store,
    qris,
    promo_slides,
}: DisplayProps) {
    const [state, setState] = useState<PosDisplayState>(() => {
        try {
            const raw = localStorage.getItem(POS_DISPLAY_STORAGE_KEY);
            if (raw) {
                return { ...defaultDisplayState, ...JSON.parse(raw) };
            }
        } catch {
            // ignore storage errors
        }
        return defaultDisplayState;
    });

    const [slideIndex, setSlideIndex] = useState(0);
    const [now, setNow] = useState(() => new Date());
    const [isFullscreen, setIsFullscreen] = useState(false);
    const [storeInfo, setStoreInfo] = useState(() => ({
        name: store.name,
        tagline: store.tagline,
        address: store.address,
    }));

    const slides: PromoSlide[] =
        promo_slides.length > 0
            ? promo_slides
            : [
                  {
                      title: store.name,
                      subtitle: store.tagline,
                      image_url: null,
                  },
              ];

    // Listen to BroadcastChannel + localStorage events from POS tab
    useEffect(() => {
        let channel: BroadcastChannel | null = null;
        if (typeof BroadcastChannel !== 'undefined') {
            channel = new BroadcastChannel(POS_DISPLAY_CHANNEL);
            channel.onmessage = (event) => {
                if (event.data && typeof event.data === 'object') {
                    setState({ ...defaultDisplayState, ...event.data });
                }
            };
        }

        const onStorage = (e: StorageEvent) => {
            if (e.key === POS_DISPLAY_STORAGE_KEY && e.newValue) {
                try {
                    setState({
                        ...defaultDisplayState,
                        ...JSON.parse(e.newValue),
                    });
                } catch {
                    // ignore
                }
            }
        };

        window.addEventListener('storage', onStorage);

        let lastServerUpdatedAt = 0;
        let isDisposed = false;

        const pollServerState = async () => {
            try {
                const res = await fetch('/pos/display-state', {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                if (!res.ok || isDisposed) return;
                const json = await res.json();
                const remote = json?.state;
                const activeStore =
                    remote?.store && typeof remote.store === 'object'
                        ? remote.store
                        : json?.store;
                if (activeStore && typeof activeStore === 'object') {
                    setStoreInfo((prev) => {
                        const nextName = activeStore.name || prev.name;
                        const nextTagline =
                            typeof activeStore.tagline === 'string'
                                ? activeStore.tagline
                                : prev.tagline;
                        const nextAddress = activeStore.address || prev.address;
                        if (
                            prev.name === nextName &&
                            prev.tagline === nextTagline &&
                            prev.address === nextAddress
                        ) {
                            return prev;
                        }
                        return {
                            name: nextName,
                            tagline: nextTagline,
                            address: nextAddress,
                        };
                    });
                }
                if (
                    remote &&
                    typeof remote === 'object' &&
                    typeof remote.updatedAt === 'number' &&
                    remote.updatedAt > lastServerUpdatedAt
                ) {
                    lastServerUpdatedAt = remote.updatedAt;
                    setState({ ...defaultDisplayState, ...remote });
                }
            } catch {
                // ignore network polling errors
            }
        };

        pollServerState();
        const pollTimer = window.setInterval(pollServerState, 1500);

        return () => {
            isDisposed = true;
            window.clearInterval(pollTimer);
            if (channel) channel.close();
            window.removeEventListener('storage', onStorage);
        };
    }, []);

    // Auto-rotate promo slides every 6 seconds
    useEffect(() => {
        if (slides.length <= 1) return;
        const timer = setInterval(() => {
            setSlideIndex((prev) => (prev + 1) % slides.length);
        }, 6000);
        return () => clearInterval(timer);
    }, [slides.length]);

    // Live clock
    useEffect(() => {
        const timer = setInterval(() => setNow(new Date()), 1000);
        return () => clearInterval(timer);
    }, []);

    // Track fullscreen changes
    useEffect(() => {
        const onFs = () => setIsFullscreen(Boolean(document.fullscreenElement));
        document.addEventListener('fullscreenchange', onFs);
        return () => document.removeEventListener('fullscreenchange', onFs);
    }, []);

    const toggleFullscreen = () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.().catch(() => {});
        } else {
            document.exitFullscreen?.().catch(() => {});
        }
    };

    const hasCart = state.cart.length > 0;
    const totalItemsCount = state.cart.reduce((s, i) => s + i.quantity, 0);
    const activeMode =
        state.mode === 'success'
            ? 'success'
            : hasCart
              ? state.mode
              : 'idle';

    return (
        <div className="flex h-screen w-screen flex-col overflow-hidden bg-slate-50 font-sans text-slate-900 select-none">
            <Head title={`Layar Pelanggan — ${store.name}`} />

            {/* Top Store Bar (Light Theme, Sanubari Layout) */}
            <header className="flex shrink-0 items-center justify-between border-b border-slate-200 bg-white px-5 py-3 shadow-2xs sm:px-6">
                <div className="flex min-w-0 items-center gap-3">
                    <img
                        src="/brand/logo-circle.png?v=20261126"
                        alt={storeInfo.name}
                        className="h-10 w-10 shrink-0 rounded-xl border border-slate-200 bg-slate-50 object-contain p-0.5"
                    />
                    <div className="min-w-0">
                        <h1 className="truncate text-base font-extrabold tracking-tight text-slate-900 sm:text-lg">
                            {storeInfo.name}
                        </h1>
                        {storeInfo.tagline && (
                            <p className="truncate text-xs font-medium text-amber-600">
                                {storeInfo.tagline}
                            </p>
                        )}
                    </div>
                </div>

                <div className="flex shrink-0 items-center gap-3 sm:gap-4">
                    <div className="hidden items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 sm:flex">
                        <span className="h-2 w-2 rounded-full bg-emerald-500" />
                        <span>Terhubung ke Kasir</span>
                    </div>

                    <div className="text-right">
                        <div className="font-mono text-base font-extrabold text-slate-900 tabular-nums sm:text-lg">
                            {now.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit',
                            })}
                        </div>
                        <div className="text-[11px] font-medium text-slate-500">
                            {now.toLocaleDateString('id-ID', {
                                weekday: 'long',
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric',
                            })}
                        </div>
                    </div>

                    <button
                        type="button"
                        onClick={toggleFullscreen}
                        title={isFullscreen ? 'Keluar Layar Penuh' : 'Layar Penuh'}
                        className="flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-200"
                    >
                        {isFullscreen ? (
                            <Minimize2 className="h-3.5 w-3.5" />
                        ) : (
                            <Maximize2 className="h-3.5 w-3.5" />
                        )}
                        <span className="hidden md:inline">
                            {isFullscreen ? 'Keluar' : 'Layar Penuh'}
                        </span>
                    </button>
                </div>
            </header>

            {/* Main Display Area */}
            <main className="relative flex flex-1 flex-col overflow-hidden bg-slate-50">
                {activeMode === 'success' && state.completedReceipt ? (
                    <div className="flex flex-1 flex-col items-center justify-center p-6 text-center sm:p-8">
                        <div className="mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50">
                            <CheckCircle2 className="h-11 w-11" />
                        </div>
                        <span className="mb-2 inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-extrabold tracking-wider text-emerald-700 uppercase">
                            Pembayaran Berhasil
                        </span>
                        <h2 className="mb-2 text-3xl font-black text-slate-900 sm:text-4xl">
                            Terima Kasih Atas Kunjungan Anda!
                        </h2>
                        <p className="mb-6 text-sm font-medium text-slate-500 sm:text-base">
                            No. Pesanan:{' '}
                            <span className="font-mono font-bold text-slate-900">
                                {state.completedReceipt.order_number}
                            </span>
                        </p>

                        <div className="w-full max-w-md space-y-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="flex items-center justify-between text-sm text-slate-500">
                                <span>Total Pembayaran</span>
                                <span className="text-2xl font-black text-slate-900 tabular-nums">
                                    {formatRp(state.completedReceipt.total_amount)}
                                </span>
                            </div>
                            {state.completedReceipt.payment_method_label && (
                                <div className="flex items-center justify-between text-sm text-slate-500">
                                    <span>Metode Pembayaran</span>
                                    <span className="font-bold text-slate-800">
                                        {state.completedReceipt.payment_method_label}
                                    </span>
                                </div>
                            )}
                            {(state.completedReceipt.cash_change ?? 0) > 0 && (
                                <div className="flex items-center justify-between border-t border-slate-100 pt-3 text-base font-bold text-emerald-700">
                                    <span>Kembalian</span>
                                    <span className="text-xl font-black tabular-nums">
                                        {formatRp(state.completedReceipt.cash_change ?? 0)}
                                    </span>
                                </div>
                            )}
                        </div>
                    </div>
                ) : activeMode === 'idle' ? (
                    /* Idle Welcome Screen (Sanubari Layout in Light Theme) */
                    <div className="flex flex-1 flex-col items-center justify-center overflow-y-auto px-6 py-8">
                        <div className="mx-auto flex w-full max-w-4xl flex-col items-center text-center">
                            <div className="relative mb-6">
                                <div className="flex h-24 w-24 items-center justify-center rounded-3xl border border-slate-200 bg-white p-2.5 shadow-md sm:h-28 sm:w-28">
                                    <img
                                        src="/brand/logo-circle.png?v=20261126"
                                        alt={store.name}
                                        className="h-full w-full rounded-2xl object-contain"
                                    />
                                </div>
                                <span className="absolute -right-2 -bottom-2 flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-amber-500 text-white shadow-sm">
                                    <Coffee className="h-4 w-4" />
                                </span>
                            </div>

                            <span className="mb-3 inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3.5 py-1 text-[11px] font-extrabold tracking-widest text-amber-700 uppercase">
                                <Sparkles className="h-3.5 w-3.5" />
                                Selamat Datang
                            </span>

                            <h2 className="mb-3 text-3xl font-black tracking-tight text-slate-900 sm:text-5xl">
                                {storeInfo.name}
                            </h2>
                            <p className="mb-8 max-w-2xl text-sm leading-relaxed text-slate-500 sm:text-base">
                                {storeInfo.tagline ? `${storeInfo.tagline}. ` : ''}Silakan lihat rincian pesanan dan total pembayaran Anda di layar ini saat kasir memproses transaksi.
                            </p>

                            <div className="grid w-full grid-cols-1 gap-4 text-left sm:grid-cols-3">
                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                                    <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                        <Coffee className="h-5 w-5" />
                                    </div>
                                    <h3 className="mb-1 text-sm font-extrabold text-slate-900">
                                        Peralatan Kopi Lengkap
                                    </h3>
                                    <p className="text-xs leading-relaxed text-slate-500">
                                        Mesin espresso, grinder, manual brew, &amp; aksesoris barista berkualitas pilihan.
                                    </p>
                                </div>

                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                                    <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                        <ShieldCheck className="h-5 w-5" />
                                    </div>
                                    <h3 className="mb-1 text-sm font-extrabold text-slate-900">
                                        Garansi &amp; Layanan Servis
                                    </h3>
                                    <p className="text-xs leading-relaxed text-slate-500">
                                        Didukung garansi resmi serta teknisi berpengalaman untuk perawatan mesin kopi Anda.
                                    </p>
                                </div>

                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                                    <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                        <Monitor className="h-5 w-5" />
                                    </div>
                                    <h3 className="mb-1 text-sm font-extrabold text-slate-900">
                                        Pembayaran Fleksibel
                                    </h3>
                                    <p className="text-xs leading-relaxed text-slate-500">
                                        Mendukung Tunai, QRIS, Kartu Debit/EDC, dan Transfer Bank.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                ) : (
                    /* Active Cart / Checkout / QRIS View (Sanubari Layout in Light Theme) */
                    <div className="flex flex-1 flex-col gap-4 overflow-hidden p-4 sm:p-6">
                        <div className={`grid min-h-0 flex-1 gap-4 overflow-hidden ${activeMode === 'qris' ? 'grid-cols-1 lg:grid-cols-12' : 'grid-cols-1'}`}>
                            {/* QRIS Payment Card when QRIS checkout is active */}
                            {activeMode === 'qris' && (
                                <div className="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm lg:col-span-5">
                                    <div className="mb-1 flex items-center gap-2 text-base font-black tracking-wide text-slate-900 uppercase">
                                        <QrCode className="h-5 w-5 text-amber-600" />
                                        <span>Pembayaran QRIS</span>
                                    </div>
                                    <p className="mb-3 text-xs font-semibold text-slate-500">
                                        {qris.merchant_name} • NMID: {qris.nmid}
                                    </p>

                                    {qris.image_url ? (
                                        <div className="mb-3 flex items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-2xs">
                                            <img
                                                src={qris.image_url}
                                                alt="QRIS"
                                                className="h-60 w-60 max-h-[38vh] max-w-full object-contain lg:h-72 lg:w-72"
                                            />
                                        </div>
                                    ) : (
                                        <div className="mb-3 flex h-60 w-60 flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-slate-500">
                                            <QrCode className="mb-2 h-24 w-24 text-slate-400" />
                                            <span className="text-xs font-bold text-slate-600">
                                                Scan QRIS di Meja Kasir
                                            </span>
                                        </div>
                                    )}

                                    <p className="max-w-xs text-xs leading-relaxed text-slate-500">
                                        {qris.instructions}
                                    </p>
                                </div>
                            )}

                            {/* Rincian Pesanan Anda Card */}
                            <div className={`flex min-h-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ${activeMode === 'qris' ? 'lg:col-span-7' : ''}`}>
                                <div className="flex shrink-0 items-center justify-between border-b border-slate-100 px-5 py-3.5 sm:px-6">
                                    <div className="flex items-center gap-2.5">
                                        <ShoppingBag className="h-5 w-5 text-amber-600" />
                                        <h2 className="text-base font-extrabold text-slate-900 sm:text-lg">
                                            Rincian Pesanan Anda
                                        </h2>
                                        {state.customerName && (
                                            <span className="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700">
                                                {state.customerName}
                                            </span>
                                        )}
                                    </div>
                                    <span className="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-extrabold text-amber-700">
                                        {totalItemsCount} item
                                    </span>
                                </div>

                                {/* Itemized Cart List */}
                                <div className="flex-1 divide-y divide-slate-100 overflow-y-auto px-5 sm:px-6">
                                    {state.cart.map((item) => {
                                        const lineGross = item.price * item.quantity;
                                        const lineNet = Math.max(
                                            0,
                                            lineGross - (item.discount_amount || 0),
                                        );
                                        const variantLabel = formatVariantLabel(item.variant_label);

                                        return (
                                            <div
                                                key={item.id}
                                                className="flex items-center justify-between gap-4 py-3.5"
                                            >
                                                <div className="flex min-w-0 flex-1 items-center gap-3.5">
                                                    {item.image ? (
                                                        <img
                                                            src={item.image}
                                                            alt={item.product_name}
                                                            className="h-11 w-11 shrink-0 rounded-xl border border-slate-200 bg-slate-50 object-cover"
                                                        />
                                                    ) : (
                                                        <div className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-100 text-slate-400">
                                                            <Coffee className="h-5 w-5" />
                                                        </div>
                                                    )}

                                                    <div className="min-w-0 flex-1">
                                                        <div className="truncate text-sm font-bold text-slate-900 sm:text-base">
                                                            {item.product_name}
                                                        </div>
                                                        <div className="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                                            {variantLabel && (
                                                                <span className="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                                                    {variantLabel}
                                                                </span>
                                                            )}
                                                            <span className="tabular-nums">
                                                                {item.quantity} × {formatRp(item.price)}
                                                            </span>
                                                            {(item.discount_amount || 0) > 0 && (
                                                                <span className="rounded bg-rose-50 px-1.5 py-0.5 font-semibold text-rose-600">
                                                                    Diskon -{formatRp(item.discount_amount || 0)}
                                                                </span>
                                                            )}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div className="shrink-0 text-right text-sm font-extrabold text-slate-900 tabular-nums sm:text-base">
                                                    {formatRp(lineNet)}
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </div>

                        {/* Totals Summary Card (Matches Sanubari Bottom Card in Light Theme) */}
                        <div className="shrink-0 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm sm:px-6 sm:py-5">
                            <div className="space-y-1.5">
                                <div className="flex justify-between text-sm text-slate-500">
                                    <span>Subtotal</span>
                                    <span className="font-bold text-slate-700 tabular-nums">
                                        {formatRp(state.subtotal)}
                                    </span>
                                </div>
                                {state.discountAmount > 0 && (
                                    <div className="flex justify-between text-sm text-rose-600">
                                        <span>Total Diskon</span>
                                        <span className="font-bold tabular-nums">
                                            -{formatRp(state.discountAmount)}
                                        </span>
                                    </div>
                                )}
                                {state.shippingCost > 0 && (
                                    <div className="flex justify-between text-sm text-slate-500">
                                        <span>Ongkos Kirim</span>
                                        <span className="font-bold text-slate-700 tabular-nums">
                                            {formatRp(state.shippingCost)}
                                        </span>
                                    </div>
                                )}
                            </div>

                            <div className="mt-3 border-t border-slate-100 pt-3">
                                <div className="text-[11px] font-extrabold tracking-wider text-amber-600 uppercase">
                                    Total Bayar
                                </div>
                                <div className="mt-0.5 text-3xl font-black tracking-tight text-slate-900 tabular-nums sm:text-4xl">
                                    {formatRp(state.totalAmount)}
                                </div>
                            </div>

                            {activeMode === 'checkout' &&
                                state.paymentMethod === 'cash' &&
                                state.cashTendered > 0 && (
                                    <div className="mt-3 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-800">
                                        <span>
                                            Tunai: {formatRp(state.cashTendered)}
                                        </span>
                                        <span>
                                            Kembalian: {formatRp(state.cashChange)}
                                        </span>
                                    </div>
                                )}
                        </div>

                        <p className="shrink-0 text-center text-xs text-slate-400">
                            Mohon periksa kembali pesanan Anda sebelum pembayaran diproses.
                        </p>
                    </div>
                )}
            </main>
        </div>
    );
}
