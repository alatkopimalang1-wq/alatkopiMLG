import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { formatVariantLabel } from '@/lib/variant-utils';
import {
    AlertCircle,
    ArrowLeft,
    Calendar,
    CheckCircle2,
    FileText,
    MessageCircle,
    Package,
    Search,
    ShieldAlert,
    ShieldCheck,
    ShieldX,
    Wrench,
} from 'lucide-react';
import { PublicLayout } from '@/layouts/public-layout';

interface ClaimItem {
    claim_number: string;
    reported_at: string | null;
    completed_at: string | null;
    status: string;
    status_label: string;
    issue_description: string;
    resolution: string | null;
}

interface WarrantyResult {
    serial_number: string;
    product_name: string;
    product_slug?: string | null;
    variant_label?: string | null;
    status: string;
    status_label: string;
    warranty_label: string;
    warranty_status: 'active' | 'expired' | 'no_warranty' | 'void';
    is_warranty_active: boolean;
    remaining_days: number;
    warranty_started_at: string | null;
    warranty_expires_at: string | null;
    order_number: string | null;
    customer_name_masked: string | null;
    source_label: string;
    claims: ClaimItem[];
}

interface WarrantyCheckProps {
    initialSerial?: string;
    initialResult?: WarrantyResult | null;
    initialError?: string | null;
}

export default function WarrantyCheckPage({
    initialSerial = '',
    initialResult = null,
    initialError = null,
}: WarrantyCheckProps) {
    const [serialNumber, setSerialNumber] = useState(initialSerial);
    const [loading, setLoading] = useState(false);
    const [result, setResult] = useState<WarrantyResult | null>(initialResult);
    const [errorMessage, setErrorMessage] = useState<string | null>(initialError);

    const handleSearch = async (e: React.FormEvent) => {
        e.preventDefault();
        const trimmed = serialNumber.trim();
        if (!trimmed) return;

        setLoading(true);
        setErrorMessage(null);
        setResult(null);

        try {
            const csrfToken =
                (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
                    ?.content || '';
            const res = await fetch('/api/warranty-check', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ serial_number: trimmed }),
            });

            const json = await res.json();
            if (!res.ok || !json.success) {
                setErrorMessage(
                    json.message ||
                        'Nomor seri tidak ditemukan dalam sistem garansi kami.',
                );
            } else {
                setResult(json.data);
                const nextUrl = `${window.location.pathname}?serial=${encodeURIComponent(json.data.serial_number)}`;
                window.history.replaceState({}, '', nextUrl);
            }
        } catch {
            setErrorMessage('Terjadi kesalahan jaringan. Silakan coba lagi.');
        } finally {
            setLoading(false);
        }
    };

    const statusBadge = (wStatus: WarrantyResult['warranty_status']) => {
        switch (wStatus) {
            case 'active':
                return {
                    label: 'Garansi Aktif',
                    classes:
                        'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300',
                    icon: ShieldCheck,
                };
            case 'expired':
                return {
                    label: 'Masa Garansi Berakhir',
                    classes:
                        'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300',
                    icon: ShieldX,
                };
            case 'void':
                return {
                    label: 'Garansi Void / Batal',
                    classes:
                        'border-stone-300 bg-stone-100 text-stone-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300',
                    icon: ShieldAlert,
                };
            default:
                return {
                    label: 'Tanpa Garansi',
                    classes:
                        'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/40 dark:text-amber-300',
                    icon: AlertCircle,
                };
        }
    };

    return (
        <PublicLayout>
            <Head title="Cek Garansi Produk" />

            <div className="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:py-14">
                <div className="mb-6">
                    <Link
                        href="/"
                        className="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 transition hover:text-brand-700 dark:text-stone-400 dark:hover:text-emerald-400"
                    >
                        <ArrowLeft className="h-3.5 w-3.5" />
                        <span>Kembali ke Beranda</span>
                    </Link>
                </div>

                <div className="rounded-3xl border border-stone-200/90 bg-white p-6 shadow-sm sm:p-8 dark:border-stone-800 dark:bg-stone-900">
                    <div className="flex items-start gap-3.5">
                        <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-700 text-white shadow-sm dark:bg-emerald-600">
                            <ShieldCheck className="h-6 w-6" />
                        </div>
                        <div>
                            <h1 className="text-xl font-extrabold tracking-tight text-stone-900 sm:text-2xl dark:text-white">
                                Cek Garansi Produk
                            </h1>
                            <p className="mt-1 text-sm text-stone-600 dark:text-stone-400">
                                Masukkan Nomor Seri (S/N) yang tertera pada produk atau struk pembelian Alat Kopi Malang untuk melihat status dan masa berlaku garansi.
                            </p>
                        </div>
                    </div>

                    <form onSubmit={handleSearch} className="mt-6 flex flex-col gap-2.5 sm:flex-row">
                        <div className="relative flex-1">
                            <Search className="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400" />
                            <input
                                type="text"
                                value={serialNumber}
                                onChange={(e) => setSerialNumber(e.target.value)}
                                placeholder="Contoh: AKM-261208-X9K2P atau S/N pabrik..."
                                className="w-full rounded-xl border border-stone-200 bg-stone-50 py-3 pr-4 pl-10 font-mono text-sm text-stone-900 uppercase transition focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            />
                        </div>
                        <button
                            type="submit"
                            disabled={loading || !serialNumber.trim()}
                            className="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-emerald-600 dark:hover:bg-emerald-500"
                        >
                            <Search className="h-4 w-4" />
                            <span>{loading ? 'Mencari...' : 'Cek Garansi'}</span>
                        </button>
                    </form>

                    {errorMessage && (
                        <div className="mt-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-900/50 dark:bg-rose-950/30 dark:text-rose-200">
                            <AlertCircle className="mt-0.5 h-5 w-5 shrink-0 text-rose-600 dark:text-rose-400" />
                            <div>
                                <p className="font-bold">Nomor Seri Tidak Ditemukan</p>
                                <p className="mt-0.5 text-xs leading-relaxed opacity-90">
                                    {errorMessage}
                                </p>
                            </div>
                        </div>
                    )}

                    {result && (
                        <div className="mt-7 space-y-5">
                            {(() => {
                                const badge = statusBadge(result.warranty_status);
                                const BadgeIcon = badge.icon;
                                return (
                                    <div
                                        className={`flex flex-wrap items-center justify-between gap-3 rounded-2xl border p-4 ${badge.classes}`}
                                    >
                                        <div className="flex items-center gap-2.5">
                                            <BadgeIcon className="h-5 w-5 shrink-0" />
                                            <div>
                                                <div className="text-sm font-extrabold">
                                                    {badge.label}
                                                </div>
                                                <div className="text-xs opacity-85">
                                                    S/N: <span className="font-mono font-bold">{result.serial_number}</span>
                                                </div>
                                            </div>
                                        </div>
                                        {result.is_warranty_active && (
                                            <span className="rounded-full bg-white/80 px-3 py-1 text-xs font-extrabold text-emerald-800 shadow-2xs dark:bg-stone-900/80 dark:text-emerald-300">
                                                Sisa {result.remaining_days} hari
                                            </span>
                                        )}
                                    </div>
                                );
                            })()}

                            <div className="grid gap-3 rounded-2xl border border-stone-200 bg-stone-50/70 p-4 sm:grid-cols-2 dark:border-stone-800 dark:bg-stone-800/40">
                                <div className="flex items-start gap-2.5">
                                    <Package className="mt-0.5 h-4 w-4 shrink-0 text-stone-400" />
                                    <div>
                                        <div className="text-[11px] font-semibold text-stone-500 uppercase">
                                            Produk & Varian
                                        </div>
                                        <div className="text-sm font-bold text-stone-900 dark:text-white">
                                            {result.product_name}
                                        </div>
                                        {formatVariantLabel(result.variant_label) && (
                                            <div className="text-xs text-stone-600 dark:text-stone-400">
                                                Varian: {formatVariantLabel(result.variant_label)}
                                            </div>
                                        )}
                                    </div>
                                </div>

                                <div className="flex items-start gap-2.5">
                                    <ShieldCheck className="mt-0.5 h-4 w-4 shrink-0 text-stone-400" />
                                    <div>
                                        <div className="text-[11px] font-semibold text-stone-500 uppercase">
                                            Durasi Garansi
                                        </div>
                                        <div className="text-sm font-bold text-stone-900 dark:text-white">
                                            {result.warranty_label}
                                        </div>
                                        <div className="text-xs text-stone-600 dark:text-stone-400">
                                            Status Unit: {result.status_label}
                                        </div>
                                    </div>
                                </div>

                                <div className="flex items-start gap-2.5">
                                    <Calendar className="mt-0.5 h-4 w-4 shrink-0 text-stone-400" />
                                    <div>
                                        <div className="text-[11px] font-semibold text-stone-500 uppercase">
                                            Periode Garansi
                                        </div>
                                        <div className="text-sm font-semibold text-stone-900 dark:text-white">
                                            {result.warranty_started_at || '-'} s/d{' '}
                                            {result.warranty_expires_at || '-'}
                                        </div>
                                    </div>
                                </div>

                                <div className="flex items-start gap-2.5">
                                    <FileText className="mt-0.5 h-4 w-4 shrink-0 text-stone-400" />
                                    <div>
                                        <div className="text-[11px] font-semibold text-stone-500 uppercase">
                                            Referensi Pembelian
                                        </div>
                                        <div className="text-sm font-semibold text-stone-900 dark:text-white">
                                            {result.order_number ? `#${result.order_number}` : result.source_label}
                                        </div>
                                        {result.customer_name_masked && (
                                            <div className="text-xs text-stone-600 dark:text-stone-400">
                                                Pemilik: {result.customer_name_masked}
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>

                            <div className="space-y-3">
                                <div className="flex items-center gap-2 text-sm font-bold text-stone-900 dark:text-white">
                                    <Wrench className="h-4 w-4 text-brand-700 dark:text-emerald-400" />
                                    <span>Riwayat Klaim & Servis ({result.claims.length})</span>
                                </div>

                                {result.claims.length === 0 ? (
                                    <div className="rounded-xl border border-dashed border-stone-200 p-4 text-center text-xs text-stone-500 dark:border-stone-700 dark:text-stone-400">
                                        Belum ada riwayat klaim atau servis untuk nomor seri ini.
                                    </div>
                                ) : (
                                    <div className="space-y-2.5">
                                        {result.claims.map((claim) => (
                                            <div
                                                key={claim.claim_number}
                                                className="rounded-xl border border-stone-200 bg-white p-3.5 text-xs dark:border-stone-800 dark:bg-stone-950/40"
                                            >
                                                <div className="flex flex-wrap items-center justify-between gap-2">
                                                    <span className="font-mono font-bold text-stone-900 dark:text-white">
                                                        {claim.claim_number}
                                                    </span>
                                                    <span className="inline-flex items-center gap-1 rounded-full bg-stone-100 px-2.5 py-0.5 font-semibold text-stone-700 dark:bg-stone-800 dark:text-stone-300">
                                                        <CheckCircle2 className="h-3 w-3" />
                                                        {claim.status_label}
                                                    </span>
                                                </div>
                                                <p className="mt-1.5 text-stone-700 dark:text-stone-300">
                                                    <span className="font-semibold">Keluhan:</span>{' '}
                                                    {claim.issue_description}
                                                </p>
                                                {claim.resolution && (
                                                    <p className="mt-1 text-emerald-700 dark:text-emerald-300">
                                                        <span className="font-semibold">Tindakan:</span>{' '}
                                                        {claim.resolution}
                                                    </p>
                                                )}
                                                <div className="mt-1.5 text-[11px] text-stone-500">
                                                    Masuk: {claim.reported_at || '-'}
                                                    {claim.completed_at
                                                        ? ` • Selesai: ${claim.completed_at}`
                                                        : ''}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>

                            <div className="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 dark:border-stone-800 dark:bg-stone-800/40">
                                <p className="text-xs text-stone-600 dark:text-stone-300">
                                    Butuh bantuan klaim garansi atau servis mesin? Hubungi tim teknisi kami melalui WhatsApp.
                                </p>
                                <a
                                    href={`https://wa.me/6282132095241?text=${encodeURIComponent(
                                        `Halo Alat Kopi Malang, saya ingin konsultasi/klaim garansi untuk S/N: ${result.serial_number} (${result.product_name})`,
                                    )}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-700"
                                >
                                    <MessageCircle className="h-4 w-4" />
                                    <span>Hubungi WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </PublicLayout>
    );
}
