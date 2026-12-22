import React from 'react';
import {
    Banknote,
    Calendar,
    CheckCircle2,
    ClipboardCheck,
    CreditCard,
    Lock,
    Printer,
    RefreshCw,
    Trash2,
} from 'lucide-react';
import { PosStoreClosingRecord, StoreClosingRecap } from '@/types/pos';

interface StoreClosingTabProps {
    isActive: boolean;
    closingDate: string;
    setClosingDate: (date: string) => void;
    recap: StoreClosingRecap | null;
    history: PosStoreClosingRecord[];
    isLoading: boolean;
    isSaving: boolean;
    actualCash: string;
    setActualCash: (val: string) => void;
    actualNonCash: string;
    setActualNonCash: (val: string) => void;
    closingNotes: string;
    setClosingNotes: (val: string) => void;
    onRefresh: (date?: string) => void;
    onSubmitClosing: (e: React.FormEvent) => void;
    onDeleteClosing: (id: number) => void;
    onPrintClosing: (record: {
        closing_date_label: string;
        closed_at: string;
        user_name: string;
        total_transactions: number;
        items_sold: number;
        net_sales: number;
        system_cash_sales: number;
        system_non_cash_sales: number;
        system_cash_out: number;
        system_non_cash_out: number;
        system_cash_taken: number;
        system_expected_cash: number;
        system_expected_non_cash: number;
        actual_cash: number;
        actual_non_cash: number;
        cash_difference: number;
        non_cash_difference: number;
        notes?: string | null;
    }) => void;
    onOpenCashWithdrawal: () => void;
    formatRp: (val: number) => string;
    isOwner?: boolean;
}

export const StoreClosingTab: React.FC<StoreClosingTabProps> = ({
    isActive,
    closingDate,
    setClosingDate,
    recap,
    history,
    isLoading,
    isSaving,
    actualCash,
    setActualCash,
    actualNonCash,
    setActualNonCash,
    closingNotes,
    setClosingNotes,
    onRefresh,
    onSubmitClosing,
    onDeleteClosing,
    onPrintClosing,
    onOpenCashWithdrawal,
    formatRp,
    isOwner = false,
}) => {
    if (!isActive) return null;

    const expectedCash = recap?.system_expected_cash ?? 0;
    const expectedNonCash = recap?.system_expected_non_cash ?? 0;
    const parsedActualCash = actualCash === '' ? expectedCash : Number(actualCash) || 0;
    const parsedActualNonCash =
        actualNonCash === '' ? expectedNonCash : Number(actualNonCash) || 0;
    const cashDiff = parsedActualCash - expectedCash;
    const nonCashDiff = parsedActualNonCash - expectedNonCash;

    const renderDiffBadge = (diff: number) => {
        if (Math.abs(diff) < 1) {
            return (
                <span className="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <CheckCircle2 className="h-3 w-3" />
                    Sesuai (Rp 0)
                </span>
            );
        }
        if (diff > 0) {
            return (
                <span className="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                    Lebih +Rp {formatRp(diff)}
                </span>
            );
        }
        return (
            <span className="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                Kurang -Rp {formatRp(Math.abs(diff))}
            </span>
        );
    };

    return (
        <div className="mx-auto w-full max-w-5xl flex-1 space-y-6 overflow-y-auto bg-[#f4f6f6] p-4 sm:p-6 dark:bg-stone-950">
            {/* Header */}
            <div className="flex flex-col justify-between gap-4 border-b border-stone-200 pb-4 sm:flex-row sm:items-center dark:border-stone-800">
                <div>
                    <h2 className="flex items-center gap-2 text-lg font-bold text-brand-950 dark:text-white">
                        <Lock className="h-5 w-5 text-brand-700 dark:text-emerald-400" />
                        <span>Tutup Toko &amp; Rekap Penjualan Harian</span>
                    </h2>
                    <p className="mt-0.5 text-xs text-stone-500 dark:text-stone-300">
                        Rekap penjualan harian, pengambilan tunai sebagian, dan
                        penyesuaian total tunai serta non-tunai
                    </p>
                </div>

                <div className="flex flex-wrap items-center gap-2 text-xs">
                    <button
                        type="button"
                        onClick={onOpenCashWithdrawal}
                        className="flex cursor-pointer items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-1.5 font-bold text-indigo-800 shadow-2xs transition hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300"
                    >
                        <Banknote className="h-3.5 w-3.5" />
                        <span>Ambil Tunai</span>
                    </button>
                    <div className="flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-2.5 py-1.5 shadow-2xs dark:border-stone-700 dark:bg-stone-800">
                        <Calendar className="h-3.5 w-3.5 text-stone-500" />
                        <input
                            type="date"
                            value={closingDate}
                            onChange={(e) => {
                                setClosingDate(e.target.value);
                                onRefresh(e.target.value);
                            }}
                            className="bg-transparent font-semibold text-stone-900 outline-none dark:text-white"
                        />
                    </div>
                    <button
                        type="button"
                        onClick={() => onRefresh(closingDate)}
                        disabled={isLoading}
                        className="flex cursor-pointer items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-1.5 font-bold text-stone-700 shadow-2xs hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200"
                    >
                        <RefreshCw
                            className={`h-3.5 w-3.5 ${isLoading ? 'animate-spin' : ''}`}
                        />
                        <span>Muat Ulang</span>
                    </button>
                </div>
            </div>

            {/* Top Summary Cards */}
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div className="rounded-2xl border border-stone-200 bg-white p-3.5 shadow-xs dark:border-stone-800 dark:bg-stone-900">
                    <span className="text-[11px] font-medium text-stone-500 dark:text-stone-300">
                        Penjualan Bersih ({recap?.total_transactions ?? 0} Trx)
                    </span>
                    <div className="mt-1 text-lg font-black text-stone-900 sm:text-xl dark:text-white">
                        Rp {formatRp(recap?.net_sales ?? 0)}
                    </div>
                </div>

                <div className="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-3.5 shadow-xs dark:border-emerald-900/60 dark:bg-stone-900">
                    <span className="text-[11px] font-bold text-emerald-700 dark:text-emerald-400">
                        Sisa Tunai Laci (Sistem)
                    </span>
                    <div className="mt-1 text-lg font-black text-emerald-800 sm:text-xl dark:text-emerald-300">
                        Rp {formatRp(expectedCash)}
                    </div>
                </div>

                <div className="rounded-2xl border border-blue-200 bg-blue-50/70 p-3.5 shadow-xs dark:border-blue-900/60 dark:bg-stone-900">
                    <span className="text-[11px] font-bold text-blue-700 dark:text-blue-400">
                        Total Non-Tunai / Rekening (Sistem)
                    </span>
                    <div className="mt-1 text-lg font-black text-blue-800 sm:text-xl dark:text-blue-300">
                        Rp {formatRp(expectedNonCash)}
                    </div>
                    {(recap?.system_cash_taken ?? 0) > 0 && (
                        <p className="mt-0.5 text-[10px] font-medium text-blue-700 dark:text-blue-300">
                            Termasuk setor tunai laci +Rp{' '}
                            {formatRp(recap?.system_cash_taken ?? 0)}
                        </p>
                    )}
                </div>

                <div className="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-3.5 shadow-xs dark:border-indigo-900/60 dark:bg-stone-900">
                    <span className="text-[11px] font-bold text-indigo-700 dark:text-indigo-400">
                        Sudah Diambil dari Laci
                    </span>
                    <div className="mt-1 text-lg font-black text-indigo-800 sm:text-xl dark:text-indigo-300">
                        Rp {formatRp(recap?.system_cash_taken ?? 0)}
                    </div>
                </div>
            </div>

            {/* Two Columns: System Breakdown + Reconciliation Form */}
            <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
                {/* Left: Daily Recap Breakdown */}
                <div className="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-xs dark:border-stone-800 dark:bg-stone-900">
                    <h3 className="flex items-center gap-2 text-sm font-bold text-brand-950 dark:text-white">
                        <ClipboardCheck className="h-4 w-4 text-brand-700 dark:text-emerald-400" />
                        <span>
                            Rincian Sistem — {recap?.date_label ?? closingDate}
                        </span>
                    </h3>

                    <div className="space-y-2 rounded-xl border border-stone-200 bg-stone-50 p-3.5 text-xs dark:border-stone-700 dark:bg-stone-800">
                        <div className="flex justify-between">
                            <span className="text-stone-600 dark:text-stone-300">
                                Total Item Terjual
                            </span>
                            <span className="font-bold text-stone-900 dark:text-white">
                                {recap?.items_sold ?? 0} pcs
                            </span>
                        </div>
                        <div className="flex justify-between">
                            <span className="text-stone-600 dark:text-stone-300">
                                Penjualan Tunai (+)
                            </span>
                            <span className="font-bold text-stone-900 dark:text-white">
                                Rp {formatRp(recap?.system_cash_sales ?? 0)}
                            </span>
                        </div>
                        <div className="flex justify-between">
                            <span className="text-stone-600 dark:text-stone-300">
                                Kas Keluar Tunai (-)
                            </span>
                            <span className="font-bold text-rose-600 dark:text-rose-400">
                                -Rp {formatRp(recap?.system_cash_out ?? 0)}
                            </span>
                        </div>
                        <div className="flex justify-between">
                            <span className="text-stone-600 dark:text-stone-300">
                                Pengambilan Tunai ke Rekening (-)
                            </span>
                            <span className="font-bold text-indigo-600 dark:text-indigo-400">
                                -Rp {formatRp(recap?.system_cash_taken ?? 0)}
                            </span>
                        </div>
                        {(recap?.exchange_net ?? 0) !== 0 && (
                            <div className="flex justify-between">
                                <span className="text-stone-600 dark:text-stone-300">
                                    Penukaran Uang (Net)
                                </span>
                                <span className="font-bold text-amber-700 dark:text-amber-300">
                                    {(recap?.exchange_net ?? 0) > 0 ? '+' : ''}
                                    Rp {formatRp(recap?.exchange_net ?? 0)}
                                </span>
                            </div>
                        )}
                        <div className="flex justify-between border-t border-stone-200 pt-2 font-black text-emerald-700 dark:border-stone-700 dark:text-emerald-400">
                            <span>Sisa Saldo Tunai Seharusnya</span>
                            <span>Rp {formatRp(expectedCash)}</span>
                        </div>
                    </div>

                    <div className="space-y-2">
                        <div className="flex items-center gap-1.5 text-xs font-bold text-stone-700 dark:text-stone-200">
                            <CreditCard className="h-3.5 w-3.5 text-blue-600" />
                            <span>Rincian Metode Pembayaran &amp; Kas Rekening</span>
                        </div>
                        {(recap?.system_cash_taken ?? 0) > 0 && (
                            <div className="flex items-center justify-between rounded-xl border border-indigo-200 bg-indigo-50/70 px-3 py-2 text-xs dark:border-indigo-900/60 dark:bg-indigo-950/30">
                                <span className="font-bold text-indigo-800 dark:text-indigo-300">
                                    Setor dari Tunai Laci ke Rekening (+)
                                </span>
                                <span className="font-bold text-indigo-800 dark:text-indigo-300">
                                    +Rp {formatRp(recap?.system_cash_taken ?? 0)}
                                </span>
                            </div>
                        )}
                        {(recap?.payment_breakdown ?? []).length === 0 ? (
                            <p className="rounded-xl border border-dashed border-stone-200 py-4 text-center text-xs text-stone-400 dark:border-stone-700">
                                Belum ada transaksi lunas pada tanggal ini.
                            </p>
                        ) : (
                            <div className="space-y-1.5">
                                {(recap?.payment_breakdown ?? []).map((pb) => (
                                    <div
                                        key={pb.method}
                                        className="flex items-center justify-between rounded-xl border border-stone-200/80 bg-stone-50 px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-800"
                                    >
                                        <div>
                                            <span className="font-bold text-stone-900 dark:text-white">
                                                {pb.label}
                                            </span>
                                            <span className="ml-2 text-[10px] text-stone-500">
                                                ({pb.count} trx)
                                            </span>
                                        </div>
                                        <span className="font-bold text-stone-900 dark:text-white">
                                            Rp {formatRp(pb.total)}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                {/* Right: Reconciliation Form */}
                <div className="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-xs dark:border-stone-800 dark:bg-stone-900">
                    <h3 className="text-sm font-bold text-brand-950 dark:text-white">
                        Penyesuaian Total Tunai &amp; Non-Tunai
                    </h3>

                    <form
                        onSubmit={onSubmitClosing}
                        className="space-y-4 text-xs"
                    >
                        {/* Tunai Aktual */}
                        <div className="space-y-1.5 rounded-xl border border-stone-200 bg-stone-50/70 p-3.5 dark:border-stone-700 dark:bg-stone-800/60">
                            <div className="flex items-center justify-between">
                                <label className="font-bold text-stone-800 dark:text-stone-200">
                                    Total Tunai Fisik Aktual (Laci)
                                </label>
                                <button
                                    type="button"
                                    onClick={() =>
                                        setActualCash(String(expectedCash))
                                    }
                                    className="cursor-pointer rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300"
                                >
                                    Sesuai Sistem (Rp {formatRp(expectedCash)})
                                </button>
                            </div>
                            <input
                                type="number"
                                min={0}
                                value={actualCash}
                                onChange={(e) => setActualCash(e.target.value)}
                                placeholder={String(expectedCash)}
                                className="w-full rounded-xl border border-stone-200 bg-white p-2.5 text-sm font-bold text-stone-900 outline-none focus:border-brand-600 dark:border-stone-700 dark:bg-stone-900 dark:text-white"
                                required
                            />
                            <div className="flex items-center justify-between pt-0.5">
                                <span className="text-[11px] text-stone-500 dark:text-stone-400">
                                    Selisih Tunai:
                                </span>
                                {renderDiffBadge(cashDiff)}
                            </div>
                        </div>

                        {/* Non-Tunai Aktual */}
                        <div className="space-y-1.5 rounded-xl border border-stone-200 bg-stone-50/70 p-3.5 dark:border-stone-700 dark:bg-stone-800/60">
                            <div className="flex items-center justify-between">
                                <label className="font-bold text-stone-800 dark:text-stone-200">
                                    Total Non-Tunai Aktual (QRIS / Transfer / EDC)
                                </label>
                                <button
                                    type="button"
                                    onClick={() =>
                                        setActualNonCash(
                                            String(expectedNonCash),
                                        )
                                    }
                                    className="cursor-pointer rounded-lg border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 hover:bg-blue-100 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-300"
                                >
                                    Sesuai Sistem (Rp {formatRp(expectedNonCash)})
                                </button>
                            </div>
                            <input
                                type="number"
                                min={0}
                                value={actualNonCash}
                                onChange={(e) =>
                                    setActualNonCash(e.target.value)
                                }
                                placeholder={String(expectedNonCash)}
                                className="w-full rounded-xl border border-stone-200 bg-white p-2.5 text-sm font-bold text-stone-900 outline-none focus:border-brand-600 dark:border-stone-700 dark:bg-stone-900 dark:text-white"
                                required
                            />
                            <div className="flex items-center justify-between pt-0.5">
                                <span className="text-[11px] text-stone-500 dark:text-stone-400">
                                    Selisih Non-Tunai:
                                </span>
                                {renderDiffBadge(nonCashDiff)}
                            </div>
                        </div>

                        <div>
                            <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                Catatan Penyesuaian / Tutup Toko (Opsional):
                            </label>
                            <textarea
                                rows={2}
                                value={closingNotes}
                                onChange={(e) =>
                                    setClosingNotes(e.target.value)
                                }
                                placeholder="Contoh: Uang laci pas, setor brankas Rp 500.000, QRIS sesuai mutasi."
                                className="mt-1 w-full resize-none rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-stone-900 outline-none focus:border-brand-600 focus:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            />
                        </div>

                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <button
                                type="submit"
                                disabled={isSaving || isLoading}
                                className="flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-700 py-2.5 font-bold text-white shadow-sm transition hover:bg-brand-800 disabled:opacity-50"
                            >
                                {isSaving ? (
                                    <>
                                        <RefreshCw className="h-4 w-4 animate-spin" />
                                        <span>Menyimpan...</span>
                                    </>
                                ) : (
                                    <>
                                        <Lock className="h-4 w-4" />
                                        <span>Simpan Tutup Toko</span>
                                    </>
                                )}
                            </button>

                            <button
                                type="button"
                                onClick={() =>
                                    onPrintClosing({
                                        closing_date_label:
                                            recap?.date_label ?? closingDate,
                                        closed_at: new Date().toLocaleString(
                                            'id-ID',
                                        ),
                                        user_name: 'Kasir',
                                        total_transactions:
                                            recap?.total_transactions ?? 0,
                                        items_sold: recap?.items_sold ?? 0,
                                        net_sales: recap?.net_sales ?? 0,
                                        system_cash_sales:
                                            recap?.system_cash_sales ?? 0,
                                        system_non_cash_sales:
                                            recap?.system_non_cash_sales ?? 0,
                                        system_cash_out:
                                            recap?.system_cash_out ?? 0,
                                        system_non_cash_out:
                                            recap?.system_non_cash_out ?? 0,
                                        system_cash_taken:
                                            recap?.system_cash_taken ?? 0,
                                        system_expected_cash: expectedCash,
                                        system_expected_non_cash:
                                            expectedNonCash,
                                        actual_cash: parsedActualCash,
                                        actual_non_cash: parsedActualNonCash,
                                        cash_difference: cashDiff,
                                        non_cash_difference: nonCashDiff,
                                        notes: closingNotes || null,
                                    })
                                }
                                className="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-stone-300 bg-white py-2.5 font-bold text-stone-800 shadow-2xs transition hover:bg-stone-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                            >
                                <Printer className="h-4 w-4" />
                                <span>Cetak Rekap Harian</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {/* Closing History */}
            <div className="space-y-3 rounded-2xl border border-stone-200 bg-white p-5 shadow-xs dark:border-stone-800 dark:bg-stone-900">
                <h3 className="text-sm font-bold text-brand-950 dark:text-white">
                    Riwayat Tutup Toko ({history.length})
                </h3>
                {history.length === 0 ? (
                    <p className="py-6 text-center text-xs text-stone-400">
                        Belum ada riwayat Tutup Toko tersimpan.
                    </p>
                ) : (
                    <div className="space-y-2">
                        {history.map((h) => (
                            <div
                                key={h.id}
                                className="flex flex-col justify-between gap-3 rounded-xl border border-stone-200 bg-stone-50 p-3.5 text-xs sm:flex-row sm:items-center dark:border-stone-700 dark:bg-stone-800"
                            >
                                <div className="space-y-1">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <span className="font-black text-stone-900 dark:text-white">
                                            {h.closing_date_label}
                                        </span>
                                        <span className="rounded-full bg-stone-200 px-2 py-0.5 text-[10px] font-bold text-stone-700 dark:bg-stone-700 dark:text-stone-200">
                                            {h.total_transactions} Trx ·{' '}
                                            {h.items_sold} pcs
                                        </span>
                                        <span className="text-[11px] text-stone-500 dark:text-stone-400">
                                            Ditutup {h.closed_at} oleh{' '}
                                            {h.user_name}
                                        </span>
                                    </div>
                                    <div className="flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-stone-600 dark:text-stone-300">
                                        <span>
                                            Omzet:{' '}
                                            <b>Rp {formatRp(h.net_sales)}</b>
                                        </span>
                                        <span>
                                            Tunai Aktual:{' '}
                                            <b>Rp {formatRp(h.actual_cash)}</b>
                                        </span>
                                        <span>
                                            Non-Tunai Aktual:{' '}
                                            <b>
                                                Rp {formatRp(h.actual_non_cash)}
                                            </b>
                                        </span>
                                        <span>
                                            Diambil:{' '}
                                            <b>
                                                Rp{' '}
                                                {formatRp(h.system_cash_taken)}
                                            </b>
                                        </span>
                                    </div>
                                    {h.notes && (
                                        <p className="text-[11px] italic text-stone-500 dark:text-stone-400">
                                            Catatan: {h.notes}
                                        </p>
                                    )}
                                </div>

                                <div className="flex flex-wrap items-center gap-2">
                                    <div className="flex flex-col items-end gap-1">
                                        <div className="flex items-center gap-1.5">
                                            <span className="text-[10px] text-stone-500">
                                                Tunai:
                                            </span>
                                            {renderDiffBadge(h.cash_difference)}
                                        </div>
                                        <div className="flex items-center gap-1.5">
                                            <span className="text-[10px] text-stone-500">
                                                Non-Tunai:
                                            </span>
                                            {renderDiffBadge(
                                                h.non_cash_difference,
                                            )}
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        onClick={() => onPrintClosing(h)}
                                        className="cursor-pointer rounded-lg border border-stone-200 bg-white p-2 text-stone-700 hover:bg-stone-100 dark:border-stone-600 dark:bg-stone-700 dark:text-stone-200"
                                        title="Cetak Rekap Tutup Toko"
                                    >
                                        <Printer className="h-3.5 w-3.5" />
                                    </button>
                                    {isOwner && (
                                        <button
                                            type="button"
                                            onClick={() =>
                                                onDeleteClosing(h.id)
                                            }
                                            className="cursor-pointer rounded-lg p-2 text-stone-400 hover:text-rose-600"
                                            title="Hapus Riwayat (Khusus Owner)"
                                        >
                                            <Trash2 className="h-3.5 w-3.5" />
                                        </button>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
};
