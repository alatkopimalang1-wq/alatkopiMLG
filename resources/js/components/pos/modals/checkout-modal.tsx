import React from 'react';
import {
    Receipt,
    X,
    Banknote,
    QrCode,
    CreditCard,
    Building2,
    Truck,
    CheckCircle2,
    ShieldCheck,
    Sparkles,
    Split,
} from 'lucide-react';
import { PaymentSettings } from '@/types/pos';
import { CustomerSearchSelect } from '@/components/pos/customer-search-select';

export interface CheckoutSerialCartItem {
    id: string;
    product_name: string;
    variant_label: string;
    quantity: number;
    warranty?: string | null;
    has_warranty?: boolean;
    serial_numbers?: string[];
}

interface CheckoutModalProps {
    isOpen: boolean;
    onClose: () => void;
    totalAmount: number;
    discountAmount: number;
    numericShippingCost: number;
    paymentForm: PaymentSettings;
    paymentMethod: string;
    setPaymentMethod: (val: 'cash' | 'qris' | 'debit' | 'bank_transfer' | 'split') => void;
    cashTendered: number | '';
    setCashTendered: (val: number | '') => void;
    splitCashAmount: number | '';
    setSplitCashAmount: (val: number | '') => void;
    splitNonCashMethod: 'qris' | 'debit' | 'bank_transfer';
    setSplitNonCashMethod: (val: 'qris' | 'debit' | 'bank_transfer') => void;
    quickCashOptions: number[];
    cashChange: number;
    customerName: string;
    setCustomerName: (val: string) => void;
    customerPhone: string;
    setCustomerPhone: (val: string) => void;
    isDeliveryOrder: boolean;
    setIsDeliveryOrder: (val: boolean) => void;
    shippingCost: number | '';
    setShippingCost: (val: number | '') => void;
    shippingCourier: string;
    setShippingCourier: (val: string) => void;
    customerAddress: string;
    setCustomerAddress: (val: string) => void;
    isSubmitting: boolean;
    handleProcessCheckout: () => void;
    formatRp: (val: number) => string;
    cartItems?: CheckoutSerialCartItem[];
    onUpdateItemSerials?: (itemId: string, serials: string[]) => void;
}

export const CheckoutModal: React.FC<CheckoutModalProps> = ({
    isOpen,
    onClose,
    totalAmount,
    discountAmount,
    numericShippingCost,
    paymentForm,
    paymentMethod,
    setPaymentMethod,
    cashTendered,
    setCashTendered,
    splitCashAmount,
    setSplitCashAmount,
    splitNonCashMethod,
    setSplitNonCashMethod,
    quickCashOptions,
    cashChange,
    customerName,
    setCustomerName,
    customerPhone,
    setCustomerPhone,
    isDeliveryOrder,
    setIsDeliveryOrder,
    shippingCost,
    setShippingCost,
    shippingCourier,
    setShippingCourier,
    customerAddress,
    setCustomerAddress,
    isSubmitting,
    handleProcessCheckout,
    formatRp,
    cartItems = [],
    onUpdateItemSerials,
}) => {
    if (!isOpen) return null;

    const warrantyItems = cartItems.filter(
        (item) => item.has_warranty || (item.warranty && item.warranty.trim() !== '' && item.warranty.toLowerCase() !== 'tidak ada'),
    );

    const generateLocalSerial = () => {
        const now = new Date();
        const ymd = `${String(now.getFullYear()).slice(-2)}${String(now.getMonth() + 1).padStart(2, '0')}${String(now.getDate()).padStart(2, '0')}`;
        const rand = Math.random().toString(36).substring(2, 7).toUpperCase();
        return `AKM-${ymd}-${rand}`;
    };

    const allMethods = [
        {
            id: 'cash' as const,
            label: 'Tunai (Cash)',
            icon: Banknote,
            enabled: paymentForm?.enable_cash ?? true,
        },
        {
            id: 'qris' as const,
            label: 'QRIS',
            icon: QrCode,
            enabled: paymentForm?.enable_qris ?? true,
        },
        {
            id: 'debit' as const,
            label: 'Debit / EDC',
            icon: CreditCard,
            enabled: paymentForm?.enable_debit ?? true,
        },
        {
            id: 'bank_transfer' as const,
            label: 'Transfer',
            icon: Building2,
            enabled: paymentForm?.enable_bank_transfer ?? true,
        },
        {
            id: 'split' as const,
            label: 'Split Bayar',
            icon: Split,
            enabled: true,
        },
    ];
    const available = allMethods.filter((m) => m.enabled);
    const toDisplay = available.length > 0 ? available : allMethods;

    const splitCashNum =
        typeof splitCashAmount === 'number' && !Number.isNaN(splitCashAmount)
            ? Math.max(0, splitCashAmount)
            : 0;
    const splitNonCashAmount = Math.max(0, totalAmount - splitCashNum);
    const splitNonCashOptions = [
        {
            id: 'qris' as const,
            label: 'QRIS',
            icon: QrCode,
            enabled: paymentForm?.enable_qris ?? true,
        },
        {
            id: 'debit' as const,
            label: 'Debit / EDC',
            icon: CreditCard,
            enabled: paymentForm?.enable_debit ?? true,
        },
        {
            id: 'bank_transfer' as const,
            label: 'Transfer Bank',
            icon: Building2,
            enabled: paymentForm?.enable_bank_transfer ?? true,
        },
    ];

    return (
        <div className="pos-modal-overlay fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-3">
            <div className="pos-gpu-layer flex max-h-[85vh] w-full max-w-lg flex-col overflow-hidden rounded-xl border border-stone-200 bg-white text-stone-900 shadow-2xl dark:border-stone-800 dark:bg-stone-900 dark:text-stone-100">
                <div className="flex shrink-0 items-center justify-between border-b border-stone-100 px-3.5 py-2 dark:border-stone-800">
                    <div className="flex items-center gap-1.5">
                        <Receipt className="h-4 w-4 text-brand-700 dark:text-amber-400" />
                        <h3 className="text-xs font-bold text-brand-950 dark:text-white">
                            Pembayaran Kasir
                        </h3>
                    </div>
                    <button
                        onClick={onClose}
                        className="cursor-pointer rounded-md p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-700 dark:hover:bg-stone-800 dark:hover:text-stone-200"
                    >
                        <X className="h-4 w-4" />
                    </button>
                </div>

                <div className="flex-1 space-y-2 overflow-y-auto px-3.5 py-2.5">
                <div className="flex items-center justify-between rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 dark:border-stone-700 dark:bg-stone-800/90">
                    <div>
                        <span className="block text-[10px] font-semibold text-brand-800 dark:text-amber-300">
                            Total Tagihan
                        </span>
                        {(discountAmount > 0 || numericShippingCost > 0) && (
                            <div className="flex flex-wrap items-center gap-2 text-[10px]">
                                {discountAmount > 0 && (
                                    <span className="font-semibold text-emerald-700 dark:text-emerald-400">
                                        Diskon: -Rp {formatRp(discountAmount)}
                                    </span>
                                )}
                                {numericShippingCost > 0 && (
                                    <span className="font-semibold text-blue-700 dark:text-blue-400">
                                        Ongkir: +Rp {formatRp(numericShippingCost)}
                                    </span>
                                )}
                            </div>
                        )}
                    </div>
                    <div className="text-lg font-black text-brand-950 dark:text-emerald-400">
                        Rp {formatRp(totalAmount)}
                    </div>
                </div>

                <div className="space-y-1.5">
                    <label className="text-[11px] font-semibold text-stone-700 dark:text-stone-200">
                        Metode Pembayaran:
                    </label>
                    <div className="grid grid-cols-3 gap-1.5 sm:grid-cols-5">
                        {toDisplay.map((m) => {
                            const Icon = m.icon;
                            const isSelected = paymentMethod === m.id;
                            return (
                                <button
                                    key={m.id}
                                    type="button"
                                    onClick={() => setPaymentMethod(m.id)}
                                    className={`flex cursor-pointer flex-col items-center gap-1 rounded-lg border p-2 text-[11px] font-semibold transition ${
                                        isSelected
                                            ? 'border-brand-700 bg-brand-700 text-white shadow-xs dark:border-emerald-600 dark:bg-emerald-600'
                                            : 'border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100 hover:text-brand-950 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700 dark:hover:text-white'
                                    }`}
                                >
                                    <Icon className="h-3.5 w-3.5" />
                                    <span className="truncate">{m.label}</span>
                                </button>
                            );
                        })}
                    </div>
                </div>

                {paymentMethod === 'cash' && (
                    <div className="space-y-2 rounded-xl border border-stone-200 bg-stone-50 p-2.5 dark:border-stone-700 dark:bg-stone-800/70">
                        <div>
                            <label className="text-[11px] font-semibold text-stone-700 dark:text-stone-200">
                                Uang Tunai Diterima:
                            </label>
                            <div className="relative mt-1">
                                <span className="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-stone-400 dark:text-stone-400">
                                    Rp
                                </span>
                                <input
                                    type="number"
                                    value={cashTendered === '' ? '' : cashTendered}
                                    onChange={(e) => {
                                        const val =
                                            e.target.value === ''
                                                ? ''
                                                : parseFloat(e.target.value);
                                        setCashTendered(val);
                                    }}
                                    className="w-full rounded-lg border border-stone-300 bg-white py-1.5 pr-3 pl-9 text-base font-bold text-stone-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                    placeholder="0"
                                    autoFocus={
                                        typeof window !== 'undefined' &&
                                        window.innerWidth >= 768 &&
                                        !('ontouchstart' in window)
                                    }
                                />
                            </div>
                        </div>

                        <div className="flex flex-wrap gap-1">
                            {(quickCashOptions || []).map((opt) => (
                                <button
                                    key={opt}
                                    type="button"
                                    onClick={() => setCashTendered(opt)}
                                    className="cursor-pointer rounded-md border border-stone-200 bg-white px-2 py-1 text-[10.5px] font-semibold text-stone-700 shadow-2xs transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-950 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700 dark:hover:text-white"
                                >
                                    {opt === totalAmount ? 'Uang Pas' : `Rp ${formatRp(opt)}`}
                                </button>
                            ))}
                        </div>

                        <div className="flex items-center justify-between border-t border-stone-200 pt-1.5 text-xs dark:border-stone-700">
                            <span className="font-semibold text-stone-600 dark:text-stone-300">
                                Kembalian:
                            </span>
                            <span
                                className={`text-sm font-black ${
                                    (cashChange || 0) > 0
                                        ? 'text-emerald-700 dark:text-emerald-400'
                                        : 'text-stone-800 dark:text-stone-300'
                                }`}
                            >
                                Rp {formatRp(cashChange || 0)}
                            </span>
                        </div>
                    </div>
                )}

                {paymentMethod === 'qris' && (
                    <div className="space-y-1.5 rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-center dark:border-stone-700 dark:bg-stone-800/70">
                        {paymentForm?.qris_image_url ? (
                            <img
                                src={paymentForm.qris_image_url}
                                alt="QRIS Pembayaran"
                                className="mx-auto h-32 w-32 rounded-lg border border-stone-200 bg-white object-contain p-1"
                            />
                        ) : (
                            <QrCode className="mx-auto h-7 w-7 text-brand-700 dark:text-emerald-400" />
                        )}
                        <p className="text-[11px] font-semibold text-stone-900 dark:text-stone-100">
                            {paymentForm?.qris_instructions ||
                                'Tampilkan QRIS Alat Kopi Malang kepada Pelanggan'}
                        </p>
                        <p className="text-[10.5px] text-stone-500 dark:text-stone-300">
                            Total bayar:{' '}
                            <b className="text-brand-950 dark:text-emerald-400">
                                Rp {formatRp(totalAmount)}
                            </b>
                            .
                        </p>
                    </div>
                )}

                {paymentMethod === 'debit' && (
                    <div className="space-y-1 rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-center dark:border-stone-700 dark:bg-stone-800/70">
                        <CreditCard className="mx-auto h-7 w-7 text-brand-700 dark:text-emerald-400" />
                        <p className="text-[11px] font-semibold text-stone-900 dark:text-stone-100">
                            Gesek / Tap Kartu pada Mesin EDC Kasir
                        </p>
                        <p className="text-[10.5px] text-stone-500 dark:text-stone-300">
                            Total bayar:{' '}
                            <b className="text-brand-950 dark:text-emerald-400">
                                Rp {formatRp(totalAmount)}
                            </b>
                            . Pastikan transaksi mesin EDC berhasil.
                        </p>
                    </div>
                )}

                {paymentMethod === 'bank_transfer' && (
                    <div className="space-y-1 rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-center dark:border-stone-700 dark:bg-stone-800/70">
                        <Building2 className="mx-auto h-7 w-7 text-brand-700 dark:text-emerald-400" />
                        <p className="text-[11px] font-semibold text-stone-900 dark:text-stone-100">
                            Rekening Transfer:{' '}
                            {paymentForm?.bank_info || '-'}
                        </p>
                        <p className="text-[10.5px] text-stone-500 dark:text-stone-300">
                            Nominal pas:{' '}
                            <b className="text-brand-950 dark:text-emerald-400">
                                Rp {formatRp(totalAmount)}
                            </b>
                            .
                        </p>
                    </div>
                )}

                {paymentMethod === 'split' && (
                    <div className="space-y-2.5 rounded-xl border border-brand-200 bg-brand-50/40 p-2.5 dark:border-emerald-800/60 dark:bg-stone-800/80">
                        <div className="flex items-center justify-between">
                            <span className="text-[11px] font-bold text-brand-900 dark:text-emerald-300">
                                Pembayaran Split (Tunai + Non-Tunai)
                            </span>
                            <span className="rounded bg-white px-1.5 py-0.5 text-[10px] font-semibold text-stone-600 shadow-2xs dark:bg-stone-900 dark:text-stone-300">
                                Total: Rp {formatRp(totalAmount)}
                            </span>
                        </div>

                        <div>
                            <label className="text-[11px] font-semibold text-stone-700 dark:text-stone-200">
                                Nominal Tunai (Cash):
                            </label>
                            <div className="relative mt-1">
                                <span className="absolute top-1/2 left-3 -translate-y-1/2 text-xs font-bold text-stone-400">
                                    Rp
                                </span>
                                <input
                                    type="number"
                                    min="0"
                                    max={totalAmount}
                                    value={splitCashAmount === '' ? '' : splitCashAmount}
                                    onChange={(e) => {
                                        const val =
                                            e.target.value === ''
                                                ? ''
                                                : Math.max(0, parseFloat(e.target.value) || 0);
                                        setSplitCashAmount(val);
                                    }}
                                    placeholder="Masukkan nominal tunai..."
                                    className="w-full rounded-lg border border-stone-300 bg-white py-1.5 pr-3 pl-9 text-sm font-bold text-stone-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                />
                            </div>
                            <div className="mt-1.5 flex flex-wrap gap-1">
                                {[
                                    Math.round(totalAmount / 2 / 1000) * 1000,
                                    50000,
                                    100000,
                                    200000,
                                ]
                                    .filter((v, idx, arr) => v > 0 && v < totalAmount && arr.indexOf(v) === idx)
                                    .map((preset) => (
                                        <button
                                            key={preset}
                                            type="button"
                                            onClick={() => setSplitCashAmount(preset)}
                                            className="cursor-pointer rounded-md border border-stone-200 bg-white px-2 py-0.5 text-[10px] font-semibold text-stone-700 transition hover:border-brand-300 hover:bg-brand-50 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-700"
                                        >
                                            Rp {formatRp(preset)}
                                        </button>
                                    ))}
                            </div>
                        </div>

                        <div>
                            <label className="text-[11px] font-semibold text-stone-700 dark:text-stone-200">
                                Metode Non-Tunai (Sisa Tagihan):
                            </label>
                            <div className="mt-1 grid grid-cols-3 gap-1.5">
                                {splitNonCashOptions.map((opt) => {
                                    const Icon = opt.icon;
                                    const active = splitNonCashMethod === opt.id;
                                    return (
                                        <button
                                            key={opt.id}
                                            type="button"
                                            onClick={() => setSplitNonCashMethod(opt.id)}
                                            className={`flex cursor-pointer items-center justify-center gap-1 rounded-lg border px-2 py-1.5 text-[11px] font-semibold transition ${
                                                active
                                                    ? 'border-brand-700 bg-brand-700 text-white shadow-xs dark:border-emerald-600 dark:bg-emerald-600'
                                                    : 'border-stone-200 bg-white text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-700'
                                            }`}
                                        >
                                            <Icon className="h-3.5 w-3.5" />
                                            <span>{opt.label}</span>
                                        </button>
                                    );
                                })}
                            </div>
                        </div>

                        <div className="flex items-center justify-between border-t border-brand-200/70 pt-2 text-xs dark:border-stone-700">
                            <span className="font-semibold text-stone-600 dark:text-stone-300">
                                Sisa Non-Tunai (
                                {splitNonCashMethod === 'qris'
                                    ? 'QRIS'
                                    : splitNonCashMethod === 'debit'
                                      ? 'Debit/EDC'
                                      : 'Transfer'}
                                ):
                            </span>
                            <span className="text-sm font-black text-brand-900 dark:text-emerald-400">
                                Rp {formatRp(splitNonCashAmount)}
                            </span>
                        </div>

                        {splitNonCashMethod === 'qris' && paymentForm?.qris_image_url && (
                            <div className="border-t border-brand-200/70 pt-2 text-center dark:border-stone-700">
                                <img
                                    src={paymentForm.qris_image_url}
                                    alt="QRIS Split Pembayaran"
                                    className="mx-auto h-28 w-28 rounded-lg border border-stone-200 bg-white object-contain p-1"
                                />
                            </div>
                        )}
                        {splitNonCashMethod === 'bank_transfer' && paymentForm?.bank_info && (
                            <p className="border-t border-brand-200/70 pt-1.5 text-center text-[10.5px] font-medium text-stone-600 dark:border-stone-700 dark:text-stone-300">
                                Rekening: <b>{paymentForm.bank_info}</b>
                            </p>
                        )}
                    </div>
                )}

                <CustomerSearchSelect
                    isOpen={isOpen}
                    onSelect={(c) => {
                        setCustomerName(c.name || '');
                        setCustomerPhone(c.phone || '');
                        if (c.address) {
                            setCustomerAddress(c.address);
                        }
                    }}
                />

                <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <div>
                        <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                            Nama Pelanggan (Opsional):
                        </label>
                        <input
                            type="text"
                            value={customerName}
                            onChange={(e) => setCustomerName(e.target.value)}
                            placeholder="Contoh: Kak Dika"
                            className="mt-1 w-full rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1.5 text-xs text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white dark:focus:border-emerald-500 dark:focus:bg-stone-900"
                        />
                    </div>
                    <div>
                        <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                            No. WhatsApp (Struk e-Receipt):
                        </label>
                        <input
                            type="tel"
                            value={customerPhone}
                            onChange={(e) => setCustomerPhone(e.target.value)}
                            placeholder="0812xxxx"
                            className="mt-1 w-full rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1.5 text-xs text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white dark:focus:border-emerald-500 dark:focus:bg-stone-900"
                        />
                    </div>
                </div>

                {/* Pengiriman / Ongkir Option in Checkout Modal */}
                <div className="space-y-2 rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 dark:border-stone-700 dark:bg-stone-800/60">
                    <div className="flex items-center justify-between">
                        <label className="flex cursor-pointer items-center gap-2 text-xs font-bold text-stone-800 select-none dark:text-stone-200">
                            <input
                                type="checkbox"
                                checked={isDeliveryOrder}
                                onChange={(e) => setIsDeliveryOrder(e.target.checked)}
                                className="h-4 w-4 cursor-pointer rounded text-brand-700 focus:ring-brand-500 dark:text-emerald-500"
                            />
                            <Truck className="h-4 w-4 text-brand-700 dark:text-amber-400" />
                            <span>Pesanan Butuh Pengiriman (Ongkir)</span>
                        </label>
                        {isDeliveryOrder && (
                            <span className="rounded border border-blue-200 bg-blue-50 px-1.5 py-0.5 text-[10px] font-bold text-blue-700 dark:border-blue-800 dark:bg-blue-950/60 dark:text-blue-300">
                                Rp {formatRp(numericShippingCost)}
                            </span>
                        )}
                    </div>

                    {isDeliveryOrder && (
                        <div className="animate-in space-y-2 border-t border-stone-200 pt-2 fade-in dark:border-stone-700">
                            <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <div>
                                    <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                                        Nominal Ongkir (Rp):
                                    </label>
                                    <div className="relative mt-1">
                                        <span className="absolute top-1/2 left-2.5 -translate-y-1/2 text-xs font-bold text-stone-400">
                                            Rp
                                        </span>
                                        <input
                                            type="number"
                                            min="0"
                                            value={shippingCost === '' ? '' : shippingCost}
                                            onChange={(e) => {
                                                const val =
                                                    e.target.value === ''
                                                        ? ''
                                                        : Math.max(
                                                              0,
                                                              parseFloat(e.target.value) || 0,
                                                          );
                                                setShippingCost(val);
                                            }}
                                            placeholder="0"
                                            className="w-full rounded-xl border border-stone-200 bg-white py-2 pr-3 pl-8 text-xs font-bold text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                                        Kurir / Ekspedisi (Opsional):
                                    </label>
                                    <input
                                        type="text"
                                        value={shippingCourier}
                                        onChange={(e) => setShippingCourier(e.target.value)}
                                        placeholder="J&T / JNE / SiCepat / Lalamove / Grab..."
                                        className="mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                                    Alamat Pengiriman Lengkap:
                                </label>
                                <textarea
                                    rows={2}
                                    value={customerAddress}
                                    onChange={(e) => setCustomerAddress(e.target.value)}
                                    placeholder="Contoh: Jl. Sukarno Hatta No. 45, Lowokwaru, Kota Malang..."
                                    className="mt-1 w-full resize-none rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white dark:focus:border-emerald-500"
                                />
                            </div>
                        </div>
                    )}
                </div>

                {warrantyItems.length > 0 && onUpdateItemSerials && (
                    <div className="space-y-2.5 rounded-xl border border-amber-200/80 bg-amber-50/50 p-3 dark:border-amber-800/60 dark:bg-amber-950/20">
                        <div className="flex items-center justify-between gap-2">
                            <div className="flex items-center gap-1.5 text-xs font-bold text-amber-900 dark:text-amber-200">
                                <ShieldCheck className="h-4 w-4 text-amber-600 dark:text-amber-400" />
                                <span>Nomor Seri Garansi (Opsional / Scan Barcode)</span>
                            </div>
                        </div>
                        <div className="max-h-44 space-y-2 overflow-y-auto pr-1">
                            {warrantyItems.map((item) => {
                                const serials = item.serial_numbers || [];
                                const qty = Math.max(1, item.quantity || 1);
                                return (
                                    <div
                                        key={item.id}
                                        className="space-y-1.5 rounded-lg border border-amber-200/70 bg-white p-2 dark:border-amber-900/50 dark:bg-stone-900"
                                    >
                                        <div className="flex items-center justify-between gap-2 text-[11px]">
                                            <span className="font-semibold text-stone-800 dark:text-stone-100">
                                                {item.product_name}
                                                {item.variant_label && !/^(standard|standar)$/i.test(item.variant_label)
                                                    ? ` (${item.variant_label})`
                                                    : ''}
                                            </span>
                                            <span className="shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-900/50 dark:text-amber-300">
                                                Garansi {item.warranty}
                                            </span>
                                        </div>
                                        <div className="space-y-1">
                                            {Array.from({ length: qty }).map((_, unitIdx) => {
                                                const val = serials[unitIdx] || '';
                                                return (
                                                    <div key={unitIdx} className="flex items-center gap-1.5">
                                                        <input
                                                            type="text"
                                                            value={val}
                                                            onChange={(e) => {
                                                                const next = [...serials];
                                                                next[unitIdx] = e.target.value;
                                                                onUpdateItemSerials(item.id, next);
                                                            }}
                                                            placeholder={
                                                                qty > 1
                                                                    ? `Scan / ketik S/N unit #${unitIdx + 1}`
                                                                    : 'Scan / ketik Nomor Seri (S/N)'
                                                            }
                                                            className="w-full rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1.5 font-mono text-[11px] text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                                                        />
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                const next = [...serials];
                                                                next[unitIdx] = generateLocalSerial();
                                                                onUpdateItemSerials(item.id, next);
                                                            }}
                                                            title="Generate Nomor Seri Otomatis"
                                                            className="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-lg border border-stone-200 bg-stone-100 px-2 py-1.5 text-[10px] font-bold text-stone-700 transition hover:bg-stone-200 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700"
                                                        >
                                                            <Sparkles className="h-3 w-3" />
                                                            <span>Auto</span>
                                                        </button>
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                )}

                </div>

                <div className="flex shrink-0 items-center gap-2 border-t border-stone-100 bg-stone-50/70 px-4 py-2.5 dark:border-stone-800 dark:bg-stone-900">
                    <button
                        type="button"
                        onClick={onClose}
                        className="flex-1 cursor-pointer rounded-lg bg-stone-200/80 px-3 py-2.5 text-xs font-bold text-stone-700 transition hover:bg-stone-200 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        disabled={isSubmitting}
                        onClick={handleProcessCheckout}
                        className="flex flex-2 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-brand-700 px-3 py-2.5 text-xs font-black text-white shadow-md transition hover:bg-brand-800 active:scale-95 disabled:opacity-50 dark:bg-emerald-600 dark:hover:bg-emerald-500"
                    >
                        {isSubmitting ? (
                            <span>Memproses...</span>
                        ) : (
                            <>
                                <CheckCircle2 className="h-4 w-4" />
                                <span>SELESAIKAN TRANSAKSI</span>
                            </>
                        )}
                    </button>
                </div>
            </div>
        </div>
    );
};
