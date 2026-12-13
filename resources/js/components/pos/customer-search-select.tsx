import React, { useEffect, useState } from 'react';
import { ChevronDown, Search, X } from 'lucide-react';
import type { PosCustomer } from '@/components/pos/tabs/customers-tab';

interface CustomerSearchSelectProps {
    isOpen: boolean;
    onSelect: (customer: PosCustomer) => void;
    label?: string;
}

let cachedCustomers: PosCustomer[] | null = null;
let cachedCustomersAt = 0;
let inflightCustomerFetch: Promise<PosCustomer[] | null> | null = null;

export const prefetchPosCustomers = (): Promise<PosCustomer[] | null> => {
    const now = Date.now();
    if (cachedCustomers && now - cachedCustomersAt < 60_000) {
        return Promise.resolve(cachedCustomers);
    }
    if (inflightCustomerFetch) {
        return inflightCustomerFetch;
    }
    inflightCustomerFetch = fetch('/pos/customers', {
        headers: { Accept: 'application/json' },
    })
        .then((res) => (res.ok ? res.json() : null))
        .then((data) => {
            if (data && Array.isArray(data.customers)) {
                cachedCustomers = data.customers;
                cachedCustomersAt = Date.now();
                return data.customers as PosCustomer[];
            }
            return null;
        })
        .catch(() => null)
        .finally(() => {
            inflightCustomerFetch = null;
        });
    return inflightCustomerFetch;
};

export const CustomerSearchSelect: React.FC<CustomerSearchSelectProps> = ({
    isOpen,
    onSelect,
    label = 'Pilih Pelanggan Tersimpan:',
}) => {
    const [savedCustomers, setSavedCustomers] = useState<PosCustomer[]>(
        () => cachedCustomers ?? [],
    );
    const [customerSearch, setCustomerSearch] = useState('');
    const [showDropdown, setShowDropdown] = useState(false);

    useEffect(() => {
        if (!isOpen) {
            setCustomerSearch('');
            setShowDropdown(false);
            return;
        }
        const now = Date.now();
        if (cachedCustomers && now - cachedCustomersAt < 60_000) {
            if (savedCustomers.length === 0 && cachedCustomers.length > 0) {
                setSavedCustomers(cachedCustomers);
            }
            return;
        }
        let cancelled = false;
        prefetchPosCustomers().then((list) => {
            if (!cancelled && list) {
                setSavedCustomers(list);
            }
        });
        return () => {
            cancelled = true;
        };
    }, [isOpen]);

    if (savedCustomers.length === 0) return null;

    const q = customerSearch.trim().toLowerCase();
    const filtered = q
        ? savedCustomers.filter(
              (c) =>
                  c.name.toLowerCase().includes(q) ||
                  (c.phone || '').toLowerCase().includes(q) ||
                  (c.city || '').toLowerCase().includes(q) ||
                  (c.address || '').toLowerCase().includes(q),
          )
        : savedCustomers;

    return (
        <div className="relative">
            <label className="text-[11px] font-medium text-stone-600 dark:text-stone-300">
                {label}
            </label>
            <div className="relative mt-1">
                <Search className="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-stone-400" />
                <input
                    type="text"
                    value={customerSearch}
                    onFocus={() => setShowDropdown(true)}
                    onBlur={() => {
                        setTimeout(() => setShowDropdown(false), 150);
                    }}
                    onChange={(e) => {
                        setCustomerSearch(e.target.value);
                        setShowDropdown(true);
                    }}
                    placeholder="Ketik untuk mencari nama, no. HP, atau kota pelanggan..."
                    className="w-full rounded-lg border border-stone-200 bg-stone-50 py-1.5 pr-8 pl-8.5 text-xs text-stone-900 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-white dark:focus:border-emerald-500 dark:focus:bg-stone-900"
                />
                {customerSearch ? (
                    <button
                        type="button"
                        onMouseDown={(e) => e.preventDefault()}
                        onClick={() => {
                            setCustomerSearch('');
                            setShowDropdown(true);
                        }}
                        className="absolute top-1/2 right-2.5 -translate-y-1/2 cursor-pointer text-stone-400 hover:text-stone-600"
                    >
                        <X className="h-3.5 w-3.5" />
                    </button>
                ) : (
                    <ChevronDown className="pointer-events-none absolute top-1/2 right-2.5 h-3.5 w-3.5 -translate-y-1/2 text-stone-400" />
                )}
            </div>

            {showDropdown && (
                <div className="absolute right-0 left-0 z-30 mt-1 max-h-48 overflow-y-auto rounded-xl border border-stone-200 bg-white py-1 shadow-lg dark:border-stone-700 dark:bg-stone-900">
                    {filtered.length === 0 ? (
                        <div className="px-3 py-2 text-xs text-stone-400">
                            Pelanggan tidak ditemukan. Ketik manual di bawah.
                        </div>
                    ) : (
                        filtered.map((c) => (
                            <button
                                key={c.id}
                                type="button"
                                onMouseDown={(e) => e.preventDefault()}
                                onClick={() => {
                                    onSelect(c);
                                    setCustomerSearch(c.name || '');
                                    setShowDropdown(false);
                                }}
                                className="flex w-full cursor-pointer items-center justify-between gap-2 px-3 py-2 text-left text-xs transition hover:bg-stone-100 dark:hover:bg-stone-800"
                            >
                                <div>
                                    <div className="font-semibold text-stone-900 dark:text-stone-100">
                                        {c.name}
                                    </div>
                                    {(c.city || c.address) && (
                                        <div className="line-clamp-1 text-[10px] text-stone-500 dark:text-stone-400">
                                            {[c.city, c.address]
                                                .filter(Boolean)
                                                .join(' • ')}
                                        </div>
                                    )}
                                </div>
                                {c.phone && (
                                    <span className="shrink-0 text-[11px] font-medium text-emerald-700 dark:text-emerald-400">
                                        {c.phone}
                                    </span>
                                )}
                            </button>
                        ))
                    )}
                </div>
            )}
        </div>
    );
};
