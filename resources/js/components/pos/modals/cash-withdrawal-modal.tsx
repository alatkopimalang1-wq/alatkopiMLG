import React, { useEffect, useState } from 'react';
import { Banknote, RefreshCw, Trash2, Wallet, X } from 'lucide-react';
import { PosCashFlowItem } from '@/types/pos';

interface CashWithdrawalModalProps {
    isOpen: boolean;
    onClose: () => void;
    currentDrawerCash: number;
    totalTaken: number;
    defaultDate: string;
    withdrawals: PosCashFlowItem[];
    isSaving: boolean;
    isOwner?: boolean;
    onSubmit: (payload: {
        amount: number;
        description: string;
        date: string;
    }) => Promise<void>;
    onDelete?: (id: number) => void;
    formatRp: (val: number) => string;
}

export const CashWithdrawalModal: React.FC<CashWithdrawalModalProps> = ({
    isOpen,
    onClose,
    currentDrawerCash,
    totalTaken,
    defaultDate,
    withdrawals,
    isSaving,
    isOwner = false,
    onSubmit,
    onDelete,
    formatRp,
}) => {
    const [amount, setAmount] = useState<string>('');
    const [description, setDescription] = useState<string>(
        'Setor tunai sebagian dari laci ke rekening',
    );
    const [date, setDate] = useState<string>(defaultDate);

    useEffect(() => {
        if (isOpen) {
            setAmount('');
            setDescription('Setor tunai sebagian dari laci ke rekening');
            setDate(defaultDate);
        }
    }, [isOpen, defaultDate]);

    if (!isOpen) return null;

    const numericAmount = Math.max(0, Number(amount) || 0);
    const remainingAfter = currentDrawerCash - numericAmount;

    const handleFormSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        if (numericAmount <= 0 || !description.trim()) return;
        await onSubmit({
            amount: numericAmount,
            description: description.trim(),
            date,
        });
        setAmount('');
    };

    const setPercentage = (pct: number) => {
        if (currentDrawerCash <= 0) return;
        const val = Math.round((currentDrawerCash * pct) / 1000) * 1000;
        setAmount(String(Math.max(1000, Math.min(currentDrawerCash, val))));
    };

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
            <div className="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl dark:border-stone-800 dark:bg-stone-900">
                {/* Header */}
                <div className="flex items-center justify-between border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                    <div className="flex items-center gap-2.5">
                        <div className="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
                            <Banknote className="h-5 w-5" />
                        </div>
                        <div>
                            <h3 className="text-sm font-bold text-stone-900 dark:text-white">
                                Transfer Tunai Laci ke Rekening Non-Tunai
                            </h3>
                            <p className="text-[11px] text-stone-500 dark:text-stone-400">
                                Bukan pengeluaran: dana dipindah dari laci tunai
                                ke kas rekening non-tunai
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="cursor-pointer rounded-lg p-1.5 text-stone-400 hover:bg-stone-100 hover:text-stone-700 dark:hover:bg-stone-800 dark:hover:text-white"
                    >
                        <X className="h-4 w-4" />
                    </button>
                </div>

                {/* Body */}
                <div className="flex-1 space-y-4 overflow-y-auto p-5 text-xs">
                    {/* Summary Box */}
                    <div className="grid grid-cols-2 gap-3">
                        <div className="rounded-xl border border-stone-200 bg-stone-50 p-3 dark:border-stone-700 dark:bg-stone-800">
                            <span className="text-[11px] font-medium text-stone-500 dark:text-stone-400">
                                Saldo Laci Saat Ini
                            </span>
                            <div className="mt-0.5 text-base font-black text-stone-900 dark:text-white">
                                Rp {formatRp(currentDrawerCash)}
                            </div>
                        </div>
                        <div className="rounded-xl border border-indigo-200 bg-indigo-50 p-3 dark:border-indigo-900/60 dark:bg-indigo-950/30">
                            <span className="text-[11px] font-medium text-indigo-700 dark:text-indigo-300">
                                Ditransfer ke Rekening
                            </span>
                            <div className="mt-0.5 text-base font-black text-indigo-700 dark:text-indigo-300">
                                Rp {formatRp(totalTaken)}
                            </div>
                        </div>
                    </div>

                    <form onSubmit={handleFormSubmit} className="space-y-3.5">
                        <div>
                            <div className="flex items-center justify-between">
                                <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                    Nominal yang Diambil (Rp):
                                </label>
                                {numericAmount > 0 && (
                                    <span className="text-[11px] font-bold text-indigo-700 dark:text-indigo-400">
                                        Rp {formatRp(numericAmount)}
                                    </span>
                                )}
                            </div>
                            <input
                                type="number"
                                min={1}
                                value={amount}
                                onChange={(e) => setAmount(e.target.value)}
                                placeholder="Masukkan nominal yang diambil..."
                                className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2.5 text-sm font-bold text-stone-900 outline-none focus:border-indigo-600 focus:bg-white dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                                required
                            />
                            {/* Quick Percent & Nominal Buttons */}
                            <div className="mt-2 flex flex-wrap gap-1.5">
                                {currentDrawerCash > 0 && (
                                    <>
                                        <button
                                            type="button"
                                            onClick={() => setPercentage(0.25)}
                                            className="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] font-bold text-indigo-700 hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300"
                                        >
                                            25%
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setPercentage(0.5)}
                                            className="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] font-bold text-indigo-700 hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300"
                                        >
                                            50%
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() => setPercentage(0.75)}
                                            className="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] font-bold text-indigo-700 hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300"
                                        >
                                            75%
                                        </button>
                                        <button
                                            type="button"
                                            onClick={() =>
                                                setAmount(
                                                    String(
                                                        Math.floor(
                                                            currentDrawerCash,
                                                        ),
                                                    ),
                                                )
                                            }
                                            className="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-2 py-1 text-[10px] font-bold text-indigo-700 hover:bg-indigo-100 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300"
                                        >
                                            Semua
                                        </button>
                                    </>
                                )}
                                {[100000, 200000, 500000, 1000000].map(
                                    (preset) => (
                                        <button
                                            key={preset}
                                            type="button"
                                            onClick={() =>
                                                setAmount(String(preset))
                                            }
                                            className="cursor-pointer rounded-lg border border-stone-200 bg-stone-50 px-2 py-1 text-[10px] font-semibold text-stone-600 hover:border-indigo-400 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300"
                                        >
                                            {formatRp(preset)}
                                        </button>
                                    ),
                                )}
                            </div>
                        </div>

                        {/* Remaining Preview */}
                        <div
                            className={`flex items-center justify-between rounded-xl border p-3 ${
                                remainingAfter < 0
                                    ? 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300'
                                    : 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300'
                            }`}
                        >
                            <span className="flex items-center gap-1.5 font-semibold">
                                <Wallet className="h-4 w-4" />
                                <span>Sisa Saldo Laci Setelah Diambil:</span>
                            </span>
                            <span className="text-sm font-black">
                                Rp {formatRp(remainingAfter)}
                            </span>
                        </div>

                        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                    Tanggal:
                                </label>
                                <input
                                    type="date"
                                    value={date}
                                    onChange={(e) => setDate(e.target.value)}
                                    className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2 font-medium text-stone-900 outline-none focus:border-indigo-600 dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                                    required
                                />
                            </div>
                            <div>
                                <label className="text-[11px] font-semibold text-stone-600 dark:text-stone-300">
                                    Keterangan:
                                </label>
                                <input
                                    type="text"
                                    value={description}
                                    onChange={(e) =>
                                        setDescription(e.target.value)
                                    }
                                    placeholder="Setor brankas / ambil owner"
                                    className="mt-1 w-full rounded-xl border border-stone-200 bg-stone-50 p-2 font-medium text-stone-900 outline-none focus:border-indigo-600 dark:border-stone-700 dark:bg-stone-800 dark:text-white"
                                    required
                                />
                            </div>
                        </div>

                        <button
                            type="submit"
                            disabled={isSaving || numericAmount <= 0}
                            className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-600 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {isSaving ? (
                                <>
                                    <RefreshCw className="h-4 w-4 animate-spin" />
                                    <span>Memproses Transfer...</span>
                                </>
                            ) : (
                                <span>Transfer ke Rekening Non-Tunai</span>
                            )}
                        </button>
                    </form>

                    {/* Recent Withdrawals List */}
                    <div className="border-t border-stone-200 pt-3 dark:border-stone-800">
                        <h4 className="mb-2 text-xs font-bold text-stone-800 dark:text-stone-200">
                            Riwayat Transfer ke Rekening ({withdrawals.length})
                        </h4>
                        {withdrawals.length === 0 ? (
                            <p className="py-3 text-center text-[11px] text-stone-400">
                                Belum ada transfer tunai ke rekening pada
                                periode ini.
                            </p>
                        ) : (
                            <div className="max-h-40 space-y-1.5 overflow-y-auto">
                                {withdrawals.map((w) => (
                                    <div
                                        key={w.id}
                                        className="flex items-center justify-between rounded-xl border border-stone-200 bg-stone-50 px-3 py-2 dark:border-stone-700 dark:bg-stone-800"
                                    >
                                        <div>
                                            <div className="font-bold text-stone-900 dark:text-white">
                                                {w.description}
                                            </div>
                                            <div className="text-[10px] text-stone-500 dark:text-stone-400">
                                                Jam {w.recorded_at} · Oleh{' '}
                                                {w.user_name}
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-2">
                                            <span className="font-black text-indigo-700 dark:text-indigo-300">
                                                Laci &rarr; Rekening Rp{' '}
                                                {formatRp(w.amount)}
                                            </span>
                                            {isOwner && onDelete && (
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        onDelete(w.id)
                                                    }
                                                    className="cursor-pointer rounded p-1 text-stone-400 hover:text-rose-600"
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
        </div>
    );
};
