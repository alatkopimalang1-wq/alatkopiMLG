import React, { useState, useRef, useEffect } from 'react';
import { Barcode, ChevronDown, Check, AlertCircle, X, Volume2, VolumeX } from 'lucide-react';
import { Product, ProductVariant } from '@/types/pos';

interface BarcodeScannerWidgetProps {
    isOpen: boolean;
    onClose: () => void;
    products: Product[];
    onAddToCart: (product: Product, variant: ProductVariant, quantity: number) => void;
    showToast: (msg: string) => void;
}

export const BarcodeScannerWidget: React.FC<BarcodeScannerWidgetProps> = ({
    isOpen,
    onClose,
    products,
    onAddToCart,
    showToast,
}) => {
    const [barcode, setBarcode] = useState('');
    const [quantity, setQuantity] = useState<number>(1);
    const [isQtyDropdownOpen, setIsQtyDropdownOpen] = useState(false);
    const [soundEnabled, setSoundEnabled] = useState(true);
    const [lastScanResult, setLastScanResult] = useState<{
        success: boolean;
        message: string;
        timestamp: number;
    } | null>(null);

    const barcodeInputRef = useRef<HTMLInputElement>(null);
    const qtyDropdownRef = useRef<HTMLDivElement>(null);

    // Audio beep synthesis using Web Audio API
    const playBeep = (isSuccess: boolean) => {
        if (!soundEnabled) return;
        try {
            const AudioContext = window.AudioContext || (window as any).webkitAudioContext;
            if (!AudioContext) return;
            const ctx = new AudioContext();

            if (isSuccess) {
                // High pleasant scan beep
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(1760, ctx.currentTime);
                gain.gain.setValueAtTime(0.2, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.12);
            } else {
                // Two quick low buzzes for not found
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(240, ctx.currentTime);
                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.22);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.22);
            }
        } catch {
            // Ignore audio context errors if browser blocks autoplay before first interaction
        }
    };

    // Auto-focus barcode input when widget opens or clicked
    useEffect(() => {
        if (isOpen) {
            const timer = setTimeout(() => {
                barcodeInputRef.current?.focus();
            }, 50);
            return () => clearTimeout(timer);
        }
    }, [isOpen]);

    // Close quantity dropdown when clicking outside
    useEffect(() => {
        const handleClickOutside = (e: MouseEvent) => {
            if (qtyDropdownRef.current && !qtyDropdownRef.current.contains(e.target as Node)) {
                setIsQtyDropdownOpen(false);
            }
        };
        if (isQtyDropdownOpen) {
            document.addEventListener('mousedown', handleClickOutside);
            return () => document.removeEventListener('mousedown', handleClickOutside);
        }
    }, [isQtyDropdownOpen]);

    // Auto-clear last scan feedback after 4 seconds
    useEffect(() => {
        if (!lastScanResult) return;
        const timer = setTimeout(() => {
            setLastScanResult(null);
        }, 4000);
        return () => clearTimeout(timer);
    }, [lastScanResult]);

    const handleScan = (codeToScan?: string) => {
        const raw = (codeToScan !== undefined ? codeToScan : barcode).trim();
        if (!raw) {
            barcodeInputRef.current?.focus();
            return;
        }

        const qty = Math.max(1, quantity || 1);

        // Find matching product and variant
        let foundProduct: Product | null = null;
        let foundVariant: ProductVariant | null = null;

        // 1. Format: AKM-{productId}-{variantId}
        const akmMatch = raw.match(/^AKM-(\d+)-(\d+)$/i);
        if (akmMatch) {
            const pId = parseInt(akmMatch[1], 10);
            const vId = parseInt(akmMatch[2], 10);
            const p = products.find((prod) => prod.id === pId);
            if (p) {
                const v = p.variants?.find((varItem) => varItem.id === vId);
                if (v) {
                    foundProduct = p;
                    foundVariant = v;
                }
            }
        }

        // 2. Exact match on variant.sku (case-insensitive)
        if (!foundVariant) {
            for (const p of products) {
                const v = p.variants?.find(
                    (varItem) => varItem.sku && varItem.sku.trim().toLowerCase() === raw.toLowerCase(),
                );
                if (v) {
                    foundProduct = p;
                    foundVariant = v;
                    break;
                }
            }
        }

        // 3. Match on product.slug or product.sku (if single variant)
        if (!foundVariant) {
            for (const p of products) {
                if (
                    ((p as any).sku && (p as any).sku.trim().toLowerCase() === raw.toLowerCase()) ||
                    (p.slug && p.slug.trim().toLowerCase() === raw.toLowerCase())
                ) {
                    foundProduct = p;
                    foundVariant = p.variants?.[0] || null;
                    break;
                }
            }
        }

        // 4. Numeric barcode matching variant.id
        if (!foundVariant && /^\d+$/.test(raw)) {
            const numId = parseInt(raw, 10);
            for (const p of products) {
                const v = p.variants?.find((varItem) => varItem.id === numId);
                if (v) {
                    foundProduct = p;
                    foundVariant = v;
                    break;
                }
            }
            if (!foundVariant) {
                const p = products.find((prod) => prod.id === numId);
                if (p && p.variants?.length === 1) {
                    foundProduct = p;
                    foundVariant = p.variants[0];
                }
            }
        }

        if (foundProduct && foundVariant) {
            onAddToCart(foundProduct, foundVariant, qty);
            playBeep(true);

            const vLabel = foundVariant.label ? ` (${foundVariant.label})` : '';
            const msg = `${foundProduct.name}${vLabel} x${qty} masuk keranjang`;
            setLastScanResult({
                success: true,
                message: msg,
                timestamp: Date.now(),
            });

            // Clear input and keep focused for next consecutive scan
            setBarcode('');
            setTimeout(() => {
                barcodeInputRef.current?.focus();
            }, 10);
        } else {
            playBeep(false);
            const errMsg = `Barcode "${raw}" tidak ditemukan!`;
            setLastScanResult({
                success: false,
                message: errMsg,
                timestamp: Date.now(),
            });
            showToast(errMsg);
            barcodeInputRef.current?.select();
        }
    };

    const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            handleScan();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            onClose();
        }
    };

    if (!isOpen) return null;

    const quickQtyOptions = [1, 2, 3, 4, 5, 6, 10, 12, 20];

    return (
        <div
            className="animate-in fade-in zoom-in-95 relative w-72 rounded-2xl border border-stone-200/90 bg-white p-4 shadow-2xl duration-150 sm:w-80 dark:border-stone-800 dark:bg-stone-900"
            onClick={() => barcodeInputRef.current?.focus()}
        >
            {/* Top Bar / Header with Close & Sound buttons */}
            <div className="mb-3 flex items-center justify-between border-b border-stone-100 pb-2 dark:border-stone-800">
                <div className="flex items-center gap-1.5">
                    <span className="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse" />
                    <span className="text-xs font-bold tracking-tight text-stone-800 dark:text-stone-200">
                        Scan Barcode Otomatis
                    </span>
                </div>
                <div className="flex items-center gap-1" onClick={(e) => e.stopPropagation()}>
                    <button
                        type="button"
                        onClick={() => setSoundEnabled((prev) => !prev)}
                        className="rounded-lg p-1 text-stone-400 transition hover:bg-stone-100 hover:text-stone-700 dark:hover:bg-stone-800 dark:hover:text-stone-200"
                        title={soundEnabled ? 'Bunyi scan aktif (klik untuk membisukan)' : 'Bunyi scan nonaktif'}
                    >
                        {soundEnabled ? <Volume2 className="h-3.5 w-3.5 text-blue-600 dark:text-blue-400" /> : <VolumeX className="h-3.5 w-3.5 text-stone-400" />}
                    </button>
                    <button
                        type="button"
                        onClick={onClose}
                        className="rounded-lg p-1 text-stone-400 transition hover:bg-stone-100 hover:text-stone-700 dark:hover:bg-stone-800 dark:hover:text-stone-200"
                        title="Tutup (ESC)"
                    >
                        <X className="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div className="space-y-4">
                {/* --- ROW 1: QUANTITY SELECTOR (123 + QTY DROPDOWN) --- */}
                <div className="relative flex items-center gap-3" ref={qtyDropdownRef} onClick={(e) => e.stopPropagation()}>
                    {/* Icon 123 matching user design */}
                    <div className="flex h-7 w-7 shrink-0 items-center justify-center font-mono text-xs font-black tracking-tighter text-stone-800 select-none dark:text-stone-200">
                        123
                    </div>

                    {/* Quantity Input with Underline & Dropdown Arrow */}
                    <div className="relative flex-1">
                        <div
                            onClick={() => setIsQtyDropdownOpen((prev) => !prev)}
                            className="flex cursor-pointer items-center justify-between border-b border-stone-300 pb-1 text-base font-bold text-stone-900 transition hover:border-blue-500 dark:border-stone-700 dark:text-stone-100"
                        >
                            <input
                                type="number"
                                min={1}
                                max={999}
                                value={quantity}
                                onChange={(e) => {
                                    const val = parseInt(e.target.value, 10);
                                    setQuantity(isNaN(val) ? 1 : Math.max(1, val));
                                }}
                                onClick={(e) => e.stopPropagation()}
                                className="w-full bg-transparent font-bold text-stone-900 focus:outline-none dark:text-stone-100"
                            />
                            <ChevronDown className={`h-4 w-4 shrink-0 text-stone-500 transition-transform ${isQtyDropdownOpen ? 'rotate-180' : ''}`} />
                        </div>

                        {/* Quick Quantity Dropdown Menu */}
                        {isQtyDropdownOpen && (
                            <div className="animate-in fade-in absolute top-full left-0 z-30 mt-1 max-h-48 w-full overflow-y-auto rounded-xl border border-stone-200 bg-white py-1 shadow-xl dark:border-stone-700 dark:bg-stone-800">
                                <div className="px-3 py-1 text-[10px] font-semibold text-stone-400 uppercase">
                                    Pilih Jumlah (Qty)
                                </div>
                                <div className="grid grid-cols-3 gap-1 p-1">
                                    {quickQtyOptions.map((opt) => (
                                        <button
                                            key={opt}
                                            type="button"
                                            onClick={() => {
                                                setQuantity(opt);
                                                setIsQtyDropdownOpen(false);
                                                barcodeInputRef.current?.focus();
                                            }}
                                            className={`rounded-lg py-1.5 text-center text-xs font-bold transition ${
                                                quantity === opt
                                                    ? 'bg-blue-600 text-white'
                                                    : 'bg-stone-50 text-stone-700 hover:bg-stone-100 dark:bg-stone-700/60 dark:text-stone-200 dark:hover:bg-stone-700'
                                            }`}
                                        >
                                            {opt}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>

                {/* --- ROW 2: BARCODE INPUT WITH BLUE UNDERLINE --- */}
                <div className="flex items-center gap-3">
                    {/* Barcode Icon matching user design */}
                    <div className="flex h-7 w-7 shrink-0 items-center justify-center text-stone-800 select-none dark:text-stone-200">
                        <Barcode className="h-6 w-6 stroke-[1.8]" />
                    </div>

                    {/* Barcode Input with active blue underline */}
                    <div className="relative flex-1">
                        <input
                            ref={barcodeInputRef}
                            type="text"
                            value={barcode}
                            onChange={(e) => setBarcode(e.target.value)}
                            onKeyDown={handleKeyDown}
                            placeholder="Barcode"
                            autoComplete="off"
                            autoFocus
                            className="w-full border-b-2 border-blue-600 bg-transparent pb-1 text-sm font-medium text-stone-900 placeholder-stone-400 focus:border-blue-700 focus:outline-none dark:text-stone-100 dark:placeholder-stone-500"
                        />
                    </div>
                </div>
            </div>

            {/* Hint / Scan Status Feedback */}
            <div className="mt-3.5 pt-2 border-t border-stone-100 text-[11px] text-stone-500 dark:border-stone-800 dark:text-stone-400">
                {lastScanResult ? (
                    <div
                        className={`flex items-start gap-1.5 rounded-lg px-2 py-1.5 text-xs font-medium ${
                            lastScanResult.success
                                ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300'
                                : 'bg-rose-50 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300'
                        }`}
                    >
                        {lastScanResult.success ? (
                            <Check className="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600 dark:text-emerald-400" />
                        ) : (
                            <AlertCircle className="mt-0.5 h-3.5 w-3.5 shrink-0 text-rose-600 dark:text-rose-400" />
                        )}
                        <span className="line-clamp-2 leading-tight">{lastScanResult.message}</span>
                    </div>
                ) : (
                    <div className="flex items-center justify-between text-[11px] text-stone-400">
                        <span>Arahkan scanner atau ketik barcode</span>
                        <span className="font-mono text-[10px] text-stone-400">Enter</span>
                    </div>
                )}
            </div>
        </div>
    );
};
