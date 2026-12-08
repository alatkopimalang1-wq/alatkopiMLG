import React, { useCallback, useEffect, useState } from 'react';
import {
    AlertCircle,
    CheckCircle2,
    Printer,
    RefreshCw,
    Search,
    ShieldAlert,
    ShieldCheck,
    ShieldX,
    Wrench,
    X,
} from 'lucide-react';

interface WarrantyClaimItem {
    id: number;
    claim_number: string;
    reported_at: string | null;
    completed_at: string | null;
    status: 'received' | 'diagnosing' | 'repairing' | 'completed' | 'rejected';
    status_label: string;
    issue_description: string;
    diagnosis: string | null;
    resolution: string | null;
    customer_name: string | null;
    customer_phone: string | null;
}

interface PosWarrantySerial {
    id: number;
    serial_number: string;
    product_name: string;
    variant_label: string | null;
    customer_name: string | null;
    customer_phone: string | null;
    order_number: string | null;
    source: string;
    source_label: string;
    status: string;
    status_label: string;
    warranty_label: string;
    warranty_status: 'active' | 'expired' | 'no_warranty' | 'void';
    is_warranty_active: boolean;
    remaining_days: number;
    warranty_started_at: string | null;
    warranty_expires_at: string | null;
    print_url: string;
    claims: WarrantyClaimItem[];
}

interface WarrantyTabProps {
    isActive: boolean;
    showToast?: (msg: string) => void;
}

export const WarrantyTab: React.FC<WarrantyTabProps> = ({ isActive, showToast }) => {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState<'all' | 'active' | 'expired' | 'in_service'>('all');
    const [serials, setSerials] = useState<PosWarrantySerial[]>([]);
    const [summary, setSummary] = useState({ total: 0, active: 0, expired: 0, in_service: 0 });
    const [loading, setLoading] = useState(false);
    const [expandedId, setExpandedId] = useState<number | null>(null);

    // Modal state for creating a new claim
    const [claimModalSerial, setClaimModalSerial] = useState<PosWarrantySerial | null>(null);
    const [claimIssue, setClaimIssue] = useState('');
    const [claimDiagnosis, setClaimDiagnosis] = useState('');
    const [claimSubmitting, setClaimSubmitting] = useState(false);

    // Inline claim status update
    const [updatingClaimId, setUpdatingClaimId] = useState<number | null>(null);
    const [resolutionInputs, setResolutionInputs] = useState<Record<number, string>>({});

    const csrfToken = () =>
        (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '';

    const fetchWarranties = useCallback(async () => {
        setLoading(true);
        try {
            const params = new URLSearchParams();
            if (search.trim()) params.set('search', search.trim());
            if (statusFilter !== 'all') params.set('status', statusFilter);
            const res = await fetch(`/pos/warranties?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (res.ok) {
                const data = await res.json();
                setSerials(Array.isArray(data.serials) ? data.serials : []);
                if (data.summary) setSummary(data.summary);
            }
        } catch (err) {
            console.error('Failed to fetch warranties:', err);
        } finally {
            setLoading(false);
        }
    }, [search, statusFilter]);

    useEffect(() => {
        if (!isActive) return;
        const t = setTimeout(fetchWarranties, 200);
        return () => clearTimeout(t);
    }, [isActive, fetchWarranties]);

    const handleSubmitClaim = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!claimModalSerial || !claimIssue.trim()) return;
        setClaimSubmitting(true);
        try {
            const res = await fetch(`/pos/warranties/${claimModalSerial.id}/claims`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({
                    issue_description: claimIssue.trim(),
                    diagnosis: claimDiagnosis.trim() || null,
                    customer_name: claimModalSerial.customer_name,
                    customer_phone: claimModalSerial.customer_phone,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal mencatat klaim servis.');
            }
            showToast?.(data.message || 'Klaim servis dicatat.');
            setExpandedId(claimModalSerial.id);
            setClaimModalSerial(null);
            setClaimIssue('');
            setClaimDiagnosis('');
            await fetchWarranties();
        } catch (err: any) {
            alert(err?.message || 'Gagal mencatat klaim servis.');
        } finally {
            setClaimSubmitting(false);
        }
    };

    const handleUpdateClaimStatus = async (
        claim: WarrantyClaimItem,
        nextStatus: WarrantyClaimItem['status'],
    ) => {
        setUpdatingClaimId(claim.id);
        try {
            const resolutionVal =
                resolutionInputs[claim.id] !== undefined
                    ? resolutionInputs[claim.id]
                    : claim.resolution || '';
            const res = await fetch(`/pos/warranties/claims/${claim.id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({
                    status: nextStatus,
                    resolution: resolutionVal || null,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal memperbarui status klaim.');
            }
            showToast?.(data.message || 'Status klaim diperbarui.');
            await fetchWarranties();
        } catch (err: any) {
            alert(err?.message || 'Gagal memperbarui status klaim.');
        } finally {
            setUpdatingClaimId(null);
        }
    };

    if (!isActive) return null;

    const renderBadge = (s: PosWarrantySerial) => {
        if (s.status === 'in_service') {
            return (
                <span className="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                    <Wrench className="h-3 w-3" />
                    Dalam Servis
                </span>
            );
        }
        if (s.warranty_status === 'active') {
            return (
                <span className="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                    <ShieldCheck className="h-3 w-3" />
                    Aktif ({s.remaining_days} hr)
                </span>
            );
        }
        if (s.warranty_status === 'expired') {
            return (
                <span className="inline-flex items-center gap-1 rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-800 dark:bg-rose-900/40 dark:text-rose-300">
                    <ShieldX className="h-3 w-3" />
                    Berakhir
                </span>
            );
        }
        if (s.warranty_status === 'void') {
            return (
                <span className="inline-flex items-center gap-1 rounded-full bg-stone-200 px-2.5 py-0.5 text-[11px] font-bold text-stone-700 dark:bg-stone-700 dark:text-stone-300">
                    <ShieldAlert className="h-3 w-3" />
                    Void
                </span>
            );
        }
        return (
            <span className="inline-flex items-center gap-1 rounded-full bg-stone-100 px-2.5 py-0.5 text-[11px] font-bold text-stone-600 dark:bg-stone-800 dark:text-stone-300">
                <AlertCircle className="h-3 w-3" />
                Tanpa Garansi
            </span>
        );
    };

    return (
        <main className="mx-auto max-w-6xl space-y-4 p-4 sm:p-6">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 className="flex items-center gap-2 text-lg font-extrabold text-stone-900 dark:text-white">
                        <ShieldCheck className="h-5 w-5 text-brand-700 dark:text-emerald-400" />
                        <span>Cek Garansi, Daftar Serial &amp; Klaim Servis</span>
                    </h2>
                    <p className="text-xs text-stone-500 dark:text-stone-400">
                        Scan barcode S/N atau cari nama/HP pembeli untuk cek garansi, cetak label 50&times;30mm, dan catat klaim servis.
                    </p>
                </div>
                <button
                    type="button"
                    onClick={fetchWarranties}
                    className="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3.5 py-2 text-xs font-bold text-stone-700 shadow-2xs transition hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200"
                >
                    <RefreshCw className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`} />
                    <span>Refresh</span>
                </button>
            </div>

            {/* Summary */}
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div className="rounded-2xl border border-stone-200 bg-white p-3.5 dark:border-stone-800 dark:bg-stone-900">
                    <div className="text-[11px] font-semibold text-stone-500">Total Serial</div>
                    <div className="mt-1 text-xl font-black text-stone-900 dark:text-white">{summary.total}</div>
                </div>
                <div className="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-3.5 dark:border-emerald-900/50 dark:bg-emerald-950/20">
                    <div className="text-[11px] font-semibold text-emerald-700 dark:text-emerald-300">Garansi Aktif</div>
                    <div className="mt-1 text-xl font-black text-emerald-800 dark:text-emerald-200">{summary.active}</div>
                </div>
                <div className="rounded-2xl border border-amber-200 bg-amber-50/60 p-3.5 dark:border-amber-900/50 dark:bg-amber-950/20">
                    <div className="text-[11px] font-semibold text-amber-700 dark:text-amber-300">Dalam Servis</div>
                    <div className="mt-1 text-xl font-black text-amber-800 dark:text-amber-200">{summary.in_service}</div>
                </div>
                <div className="rounded-2xl border border-rose-200 bg-rose-50/60 p-3.5 dark:border-rose-900/50 dark:bg-rose-950/20">
                    <div className="text-[11px] font-semibold text-rose-700 dark:text-rose-300">Garansi Berakhir</div>
                    <div className="mt-1 text-xl font-black text-rose-800 dark:text-rose-200">{summary.expired}</div>
                </div>
            </div>

            {/* Search & Filter */}
            <div className="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div className="relative flex-1">
                    <Search className="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400" />
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Scan / ketik Nomor Seri (S/N), nama produk, pembeli, no. HP, atau #Order..."
                        className="w-full rounded-xl border border-stone-200 bg-white py-2.5 pr-4 pl-10 text-xs text-stone-900 focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white"
                    />
                </div>
                <div className="flex flex-wrap gap-1.5">
                    {(
                        [
                            { id: 'all', label: 'Semua' },
                            { id: 'active', label: 'Aktif' },
                            { id: 'in_service', label: 'Dalam Servis' },
                            { id: 'expired', label: 'Berakhir' },
                        ] as const
                    ).map((f) => (
                        <button
                            key={f.id}
                            type="button"
                            onClick={() => setStatusFilter(f.id)}
                            className={`cursor-pointer rounded-xl px-3 py-2 text-xs font-bold transition ${
                                statusFilter === f.id
                                    ? 'bg-brand-700 text-white dark:bg-emerald-600'
                                    : 'border border-stone-200 bg-white text-stone-700 hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300'
                            }`}
                        >
                            {f.label}
                        </button>
                    ))}
                </div>
            </div>

            {/* Serials List */}
            <div className="space-y-3">
                {loading && serials.length === 0 ? (
                    <div className="rounded-2xl border border-stone-200 bg-white p-8 text-center text-xs text-stone-500 dark:border-stone-800 dark:bg-stone-900">
                        Memuat data serial garansi...
                    </div>
                ) : serials.length === 0 ? (
                    <div className="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-center text-xs text-stone-500 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-400">
                        Tidak ada nomor seri yang cocok.
                    </div>
                ) : (
                    serials.map((s) => {
                        const isExpanded = expandedId === s.id;
                        return (
                            <div
                                key={s.id}
                                className="rounded-2xl border border-stone-200 bg-white p-4 shadow-2xs dark:border-stone-800 dark:bg-stone-900"
                            >
                                <div className="flex flex-wrap items-start justify-between gap-3">
                                    <div className="space-y-1">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <span className="rounded-lg bg-stone-100 px-2.5 py-1 font-mono text-xs font-black text-stone-900 dark:bg-stone-800 dark:text-white">
                                                {s.serial_number}
                                            </span>
                                            {renderBadge(s)}
                                            <span className="rounded-full bg-stone-100 px-2 py-0.5 text-[10px] font-semibold text-stone-600 dark:bg-stone-800 dark:text-stone-400">
                                                {s.source_label}
                                            </span>
                                        </div>
                                        <div className="text-sm font-bold text-stone-900 dark:text-white">
                                            {s.product_name}
                                            {s.variant_label && !/^(standard|standar)$/i.test(s.variant_label)
                                                ? ` (${s.variant_label})`
                                                : ''}
                                        </div>
                                        <div className="flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-stone-600 dark:text-stone-400">
                                            <span>
                                                Pembeli: <strong>{s.customer_name || '-'}</strong>
                                                {s.customer_phone && s.customer_phone !== '-' ? ` (${s.customer_phone})` : ''}
                                            </span>
                                            {s.order_number && <span>Order: #{s.order_number}</span>}
                                            <span>
                                                Garansi: <strong>{s.warranty_label}</strong> ({s.warranty_started_at || '-'} s/d{' '}
                                                {s.warranty_expires_at || '-'})
                                            </span>
                                        </div>
                                    </div>

                                    <div className="flex flex-wrap items-center gap-1.5">
                                        <a
                                            href={s.print_url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="inline-flex items-center gap-1 rounded-xl border border-stone-200 bg-stone-50 px-3 py-1.5 text-xs font-bold text-stone-700 transition hover:bg-stone-100 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200"
                                        >
                                            <Printer className="h-3.5 w-3.5" />
                                            <span>Label 50&times;30</span>
                                        </a>
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setClaimModalSerial(s);
                                                setClaimIssue('');
                                                setClaimDiagnosis('');
                                            }}
                                            className="inline-flex cursor-pointer items-center gap-1 rounded-xl bg-amber-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-amber-700"
                                        >
                                            <Wrench className="h-3.5 w-3.5" />
                                            <span>Catat Klaim</span>
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setExpandedId(isExpanded ? null : s.id)}
                                            className="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-stone-200 bg-white px-3 py-1.5 text-xs font-bold text-stone-700 transition hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200"
                                        >
                                            <span>Riwayat ({s.claims.length})</span>
                                        </button>
                                    </div>
                                </div>

                                {isExpanded && (
                                    <div className="mt-3 space-y-2 border-t border-stone-100 pt-3 dark:border-stone-800">
                                        {s.claims.length === 0 ? (
                                            <p className="text-xs text-stone-500">Belum ada riwayat klaim servis untuk nomor seri ini.</p>
                                        ) : (
                                            s.claims.map((claim) => (
                                                <div
                                                    key={claim.id}
                                                    className="space-y-2 rounded-xl border border-stone-200 bg-stone-50 p-3 text-xs dark:border-stone-700 dark:bg-stone-800/50"
                                                >
                                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                                        <span className="font-mono font-bold text-stone-900 dark:text-white">
                                                            {claim.claim_number} • {claim.reported_at || '-'}
                                                        </span>
                                                        <span className="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-0.5 font-bold text-stone-700 dark:bg-stone-900 dark:text-stone-200">
                                                            <CheckCircle2 className="h-3 w-3" />
                                                            {claim.status_label}
                                                        </span>
                                                    </div>
                                                    <p className="text-stone-700 dark:text-stone-300">
                                                        <strong>Keluhan:</strong> {claim.issue_description}
                                                    </p>
                                                    {claim.diagnosis && (
                                                        <p className="text-stone-600 dark:text-stone-400">
                                                            <strong>Diagnosa:</strong> {claim.diagnosis}
                                                        </p>
                                                    )}
                                                    <div className="flex flex-col gap-2 sm:flex-row sm:items-center">
                                                        <input
                                                            type="text"
                                                            value={
                                                                resolutionInputs[claim.id] !== undefined
                                                                    ? resolutionInputs[claim.id]
                                                                    : claim.resolution || ''
                                                            }
                                                            onChange={(e) =>
                                                                setResolutionInputs((prev) => ({
                                                                    ...prev,
                                                                    [claim.id]: e.target.value,
                                                                }))
                                                            }
                                                            placeholder="Tindakan / hasil servis..."
                                                            className="flex-1 rounded-lg border border-stone-200 bg-white px-2.5 py-1.5 text-xs text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-white"
                                                        />
                                                        <div className="flex flex-wrap gap-1">
                                                            {(
                                                                [
                                                                    { st: 'diagnosing', lbl: 'Dicek' },
                                                                    { st: 'repairing', lbl: 'Servis' },
                                                                    { st: 'completed', lbl: 'Selesai' },
                                                                    { st: 'rejected', lbl: 'Tolak' },
                                                                ] as const
                                                            ).map((btn) => (
                                                                <button
                                                                    key={btn.st}
                                                                    type="button"
                                                                    disabled={updatingClaimId === claim.id}
                                                                    onClick={() => handleUpdateClaimStatus(claim, btn.st)}
                                                                    className={`cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-bold transition disabled:opacity-50 ${
                                                                        claim.status === btn.st
                                                                            ? 'bg-brand-700 text-white dark:bg-emerald-600'
                                                                            : 'border border-stone-200 bg-white text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200'
                                                                    }`}
                                                                >
                                                                    {btn.lbl}
                                                                </button>
                                                            ))}
                                                        </div>
                                                    </div>
                                                </div>
                                            ))
                                        )}
                                    </div>
                                )}
                            </div>
                        );
                    })
                )}
            </div>

            {/* Modal Catat Klaim Servis */}
            {claimModalSerial && (
                <div className="pos-modal-overlay fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                    <form
                        onSubmit={handleSubmitClaim}
                        className="w-full max-w-md space-y-4 rounded-2xl bg-white p-5 shadow-2xl dark:bg-stone-900"
                    >
                        <div className="flex items-center justify-between border-b border-stone-100 pb-3 dark:border-stone-800">
                            <div>
                                <h3 className="text-sm font-extrabold text-stone-900 dark:text-white">
                                    Catat Klaim Servis Garansi
                                </h3>
                                <p className="font-mono text-xs text-stone-500">
                                    {claimModalSerial.serial_number} — {claimModalSerial.product_name}
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setClaimModalSerial(null)}
                                className="cursor-pointer rounded-lg p-1 text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800"
                            >
                                <X className="h-4 w-4" />
                            </button>
                        </div>

                        <div>
                            <label className="text-xs font-bold text-stone-700 dark:text-stone-200">
                                Keluhan / Kerusakan *
                            </label>
                            <textarea
                                required
                                rows={3}
                                value={claimIssue}
                                onChange={(e) => setClaimIssue(e.target.value)}
                                placeholder="Contoh: Motor grinder tidak berputar, steam wand bocor..."
                                className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-xs text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            />
                        </div>

                        <div>
                            <label className="text-xs font-bold text-stone-700 dark:text-stone-200">
                                Catatan Awal Teknisi (Opsional)
                            </label>
                            <textarea
                                rows={2}
                                value={claimDiagnosis}
                                onChange={(e) => setClaimDiagnosis(e.target.value)}
                                placeholder="Kondisi fisik unit saat diterima..."
                                className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-xs text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            />
                        </div>

                        <div className="flex justify-end gap-2 pt-1">
                            <button
                                type="button"
                                onClick={() => setClaimModalSerial(null)}
                                className="cursor-pointer rounded-xl bg-stone-100 px-4 py-2 text-xs font-bold text-stone-700 hover:bg-stone-200 dark:bg-stone-800 dark:text-stone-200"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                disabled={claimSubmitting || !claimIssue.trim()}
                                className="cursor-pointer rounded-xl bg-brand-700 px-4 py-2 text-xs font-bold text-white hover:bg-brand-800 disabled:opacity-50 dark:bg-emerald-600"
                            >
                                {claimSubmitting ? 'Menyimpan...' : 'Simpan Klaim Servis'}
                            </button>
                        </div>
                    </form>
                </div>
            )}
        </main>
    );
};
