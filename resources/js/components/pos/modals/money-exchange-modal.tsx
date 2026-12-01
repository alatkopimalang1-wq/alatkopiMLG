import React, { useState } from 'react';
import { ArrowLeftRight, RefreshCw, Trash2, X } from 'lucide-react';

export interface PosMoneyExchangeItem {
    id: number;
    direction: 'tunai_to_qris' | 'qris_to_tunai';
    direction_label: string;
    amount: number;
    notes: string | null;
    user_name: string;
    exchanged_at: string;
}

interface MoneyExchangeModalProps {
    isOpen: boolean;
    onClose: () => void;
    exchanges: PosMoneyExchangeItem[];
    isLoading?: boolean;
    isSaving?: boolean;
    defaultDate: string;
    estimatedDrawerCash?: number;
    onSubmit: (payload: {
        direction: 'tunai_to_qris' | 'qris_to_tunai';
        amount: number;
        notes: string;
        date: string;
    }) => Promise<void> | void;
    onDelete?: (id: number) => Promise<void> | void;
    isOwner?: boolean;
    formatRp: (val: number) => string;
}

export const MoneyExchangeModal: React.FC<MoneyExchangeModalProps> = ({
    isOpen,
    onClose,
    exchanges,
    isLoading = false,
    isSaving = false,
    defaultDate,
    estimatedDrawerCash = 0,
    onSubmit,
    onDelete,
    isOwner = false,
    formatRp,
}) => {
    const [direction, setDirection] = useState<'tunai_to_qris' | 'qris_to_tunai'>(
        'tunai_to_qris',
    );
    const [amount, setAmount] = useState<number | ''>('');
    const [notes, setNotes] = useState('');
    const [date, setDate] = useState(defaultDate);

    if (!isOpen) return null;

    const isInsufficientDrawerCash =
        direction === 'tunai_to_qris' &&
        amount !== '' &&
        Number(amount) > estimatedDrawerCash;

    const handleFormSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        const amt = Number(amount) || 0;
        if (amt <= 0) {
            alert('Nominal tukar uang harus lebih dari 0');
            return;
        }
        if (direction === 'tunai_to_qris' && amt > estimatedDrawerCash) {
            alert(
                `Estimasi Kas di Laci (Rp ${formatRp(Math.max(0, estimatedDrawerCash))}) kurang dari nominal yang ditukar.`,
            );
            return;
        }
        await onSubmit({
            direction,
            amount: amt,
            notes: notes.trim(),
            date: date || defaultDate,
        });
        setAmount('');
        setNotes('');
    };

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
            <div className="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-stone-200 bg-white p-5 shadow-2xl dark:border-stone-800 dark:bg-stone-900">
                <div className="flex items-center justify-between border-b border-stone-100 pb-3 dark:border-stone-800">
                    <div className="flex items-center gap-2">
                        <div className="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                            <ArrowLeftRight className="h-4 w-4" />
                        </div>
                        <div>
                            <h3 className="text-sm font-bold text-stone-900 dark:text-white">
                                Tukar Uang (Tunai ↔ QRIS)
                            </h3>
                            <p className="text-[11px] text-stone-500 dark:text-stone-400">
                                Mengubah rincian Tunai &amp; QRIS di laporan metode pembayaran harian
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="cursor-pointer rounded-lg p-1.5 text-stone-400 hover:bg-stone-100 hover:text-stone-700 dark:hover:bg-stone-800 dark:hover:text-stone-200"
                    >
                        <X className="h-4 w-4" />
                    </button>
                </div>

                <form onSubmit={handleFormSubmit} className="mt-4 space-y-3.5 text-xs">
                    <div>
                        <label className="text-[11px] font-medium text-stone-500 dark:text-stone-300">
                            Arah Penukaran:
                        </label>
                        <div className="mt-1 grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                onClick={() => setDirection('tunai_to_qris')}
                                className={`flex cursor-pointer flex-col items-center justify-center rounded-xl border p-2.5 text-center transition ${
                                    direction === 'tunai_to_qris'
                                        ? 'border-blue-600 bg-blue-600 text-white shadow-xs'
                                        : 'border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200'
                                }`}
                            >
                                <span className="font-bold">Tunai (-) → QRIS (+)</span>
                                <span className={`mt-0.5 text-[10px] ${direction === 'tunai_to_qris' ? 'text-blue-100' : 'text-stone-500 dark:text-stone-400'}`}>
                                    Scan QRIS, ambil tunai laci
                                </span>
                            </button>
                            <button
                                type="button"
                                onClick={() => setDirection('qris_to_tunai')}
                                className={`flex cursor-pointer flex-col items-center justify-center rounded-xl border p-2.5 text-center transition ${
                                    direction === 'qris_to_tunai'
                                        ? 'border-emerald-600 bg-emerald-600 text-white shadow-xs'
                                        : 'border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200'
                                }`}
                            >
                                <span className="font-bold">QRIS (-) → Tunai (+)</span>
                                <span className={`mt-0.5 text-[10px] ${direction === 'qris_to_tunai' ? 'text-emerald-100' : 'text-stone-500 dark:text-stone-400'}`}>
                                    Masuk tunai laci, keluar QRIS
                                </span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <div className="flex items-center justify-between">
                            <label className="text-[11px] font-medium text-stone-500 dark:text-stone-300">
                                Nominal (Rp):
                            </label>
                            {amount !== '' && (
                                <span className="text-[11px] font-bold text-brand-700 dark:text-emerald-400">
                                    Rp {formatRp(Number(amount) || 0)}
                                </span>
                            )}
                        </div>
                        <input
                            type="number"
                            value={amount === '' ? '' : amount}
                            onChange={(e) =>
                                setAmount(
                                    e.target.value === '' ? '' : parseFloat(e.target.value),
                                )
                            }
                            placeholder="Contoh: 100000"
                            className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-sm font-bold text-stone-900 outline-none focus:border-brand-600 focus:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            required
                        />
                        <div className="mt-2 flex flex-wrap gap-1.5">
                            {[50000, 100000, 200000, 500000].map((preset) => (
                                <button
                                    key={preset}
                                    type="button"
                                    onClick={() => setAmount(preset)}
                                    className={`cursor-pointer rounded-lg border px-2.5 py-1 text-[10px] font-semibold transition ${
                                        amount === preset
                                            ? 'border-brand-700 bg-brand-700 text-white'
                                            : 'border-stone-200 bg-stone-50 text-stone-600 hover:border-brand-400 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300'
                                    }`}
                                >
                                    {formatRp(preset)}
                                </button>
                            ))}
                        </div>
                        {direction === 'tunai_to_qris' && (
                            <div className="mt-2 flex items-center justify-between rounded-lg bg-stone-100 px-2.5 py-1.5 text-[11px] dark:bg-stone-800">
                                <span className="text-stone-600 dark:text-stone-300">
                                    Estimasi Kas di Laci:
                                </span>
                                <span className="font-bold text-emerald-700 dark:text-emerald-400">
                                    Rp {formatRp(Math.max(0, estimatedDrawerCash))}
                                </span>
                            </div>
                        )}
                        {isInsufficientDrawerCash && (
                            <p className="mt-1.5 text-[11px] font-semibold text-rose-600 dark:text-rose-400">
                                Estimasi Kas di Laci kurang dari nominal yang ditukar.
                            </p>
                        )}
                    </div>

                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label className="text-[11px] font-medium text-stone-500 dark:text-stone-300">
                                Tanggal:
                            </label>
                            <input
                                type="date"
                                value={date}
                                onChange={(e) => setDate(e.target.value)}
                                className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2 text-xs font-medium text-stone-900 outline-none focus:border-brand-600 focus:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                                required
                            />
                        </div>
                        <div>
                            <label className="text-[11px] font-medium text-stone-500 dark:text-stone-300">
                                Catatan (Opsional):
                            </label>
                            <input
                                type="text"
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                placeholder="Misal: Pelanggan tukar uang"
                                className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2 text-xs text-stone-900 outline-none focus:border-brand-600 focus:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                            />
                        </div>
                    </div>

                    <button
                        type="submit"
                        disabled={isSaving || isInsufficientDrawerCash}
                        className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-700 py-2.5 font-bold text-white shadow-sm transition hover:bg-brand-800 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {isSaving ? (
                            <>
                                <RefreshCw className="h-4 w-4 animate-spin" />
                                <span>Menyimpan Tukar Uang...</span>
                            </>
                        ) : (
                            <span>+ Simpan Tukar Uang</span>
                        )}
                    </button>
                </form>

                {/* Riwayat Tukar Uang */}
                <div className="mt-5 border-t border-stone-100 pt-4 dark:border-stone-800">
                    <h4 className="mb-2 text-xs font-bold text-stone-800 dark:text-stone-200">
                        Riwayat Tukar Uang ({exchanges.length})
                    </h4>
                    {isLoading ? (
                        <p className="py-4 text-center text-xs text-stone-400">
                            Memuat...
                        </p>
                    ) : exchanges.length === 0 ? (
                        <p className="py-4 text-center text-xs text-stone-400">
                            Belum ada catatan tukar uang pada periode ini.
                        </p>
                    ) : (
                        <div className="max-h-52 space-y-2 overflow-y-auto">
                            {exchanges.map((ex) => (
                                <div
                                    key={ex.id}
                                    className="flex items-center justify-between rounded-xl border border-stone-200/80 bg-stone-50 p-2.5 text-xs dark:border-stone-700 dark:bg-stone-800"
                                >
                                    <div>
                                        <div className="flex items-center gap-1.5 font-bold text-stone-900 dark:text-white">
                                            <span
                                                className={`rounded-full px-2 py-0.5 text-[10px] font-bold ${
                                                    ex.direction === 'tunai_to_qris'
                                                        ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300'
                                                        : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                }`}
                                            >
                                                {ex.direction_label}
                                            </span>
                                        </div>
                                        <div className="mt-1 text-[10px] text-stone-500 dark:text-stone-300">
                                            {ex.notes ? `${ex.notes} · ` : ''}
                                            {ex.exchanged_at} · {ex.user_name}
                                        </div>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <span className="font-black text-stone-900 dark:text-white">
                                            Rp {formatRp(ex.amount)}
                                        </span>
                                        {isOwner && onDelete && (
                                            <button
                                                type="button"
                                                onClick={() => onDelete(ex.id)}
                                                className="cursor-pointer rounded-lg p-1 text-stone-400 hover:text-rose-600 dark:hover:text-rose-400"
                                                title="Hapus (Khusus Owner)"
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
        </div>
    );
};
