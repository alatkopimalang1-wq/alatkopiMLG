import React, { useCallback, useEffect, useState } from 'react';
import {
    CheckCircle2,
    MapPin,
    Pencil,
    Phone,
    Plus,
    RefreshCw,
    Search,
    Trash2,
    UserPlus,
    Users,
    X,
} from 'lucide-react';

export interface PosCustomer {
    id: number;
    name: string;
    phone?: string | null;
    email?: string | null;
    city?: string | null;
    address?: string | null;
    notes?: string | null;
    created_at?: string | null;
}

interface CustomersTabProps {
    isActive: boolean;
    showToast: (msg: string) => void;
    onSelectCustomer: (customer: PosCustomer) => void;
}

const getCsrfToken = () =>
    (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
        ?.content || '';

export const CustomersTab: React.FC<CustomersTabProps> = ({
    isActive,
    showToast,
    onSelectCustomer,
}) => {
    const [customers, setCustomers] = useState<PosCustomer[]>([]);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(false);

    // Add / Edit customer modal state
    const [showAddModal, setShowAddModal] = useState(false);
    const [editingCustomer, setEditingCustomer] = useState<PosCustomer | null>(null);
    const [deletingId, setDeletingId] = useState<number | null>(null);
    const [saving, setSaving] = useState(false);
    const [formName, setFormName] = useState('');
    const [formPhone, setFormPhone] = useState('');
    const [formEmail, setFormEmail] = useState('');
    const [formCity, setFormCity] = useState('');
    const [formAddress, setFormAddress] = useState('');
    const [formNotes, setFormNotes] = useState('');

    const fetchCustomers = useCallback(async (q: string) => {
        setLoading(true);
        try {
            const url = `/pos/customers${q.trim() ? `?q=${encodeURIComponent(q.trim())}` : ''}`;
            const res = await fetch(url, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Gagal memuat data pelanggan');
            const data = await res.json();
            setCustomers(Array.isArray(data.customers) ? data.customers : []);
        } catch (err) {
            console.error(err);
            showToast('Gagal memuat daftar pelanggan.');
        } finally {
            setLoading(false);
        }
    }, [showToast]);

    useEffect(() => {
        if (!isActive) return;
        const timer = setTimeout(() => {
            fetchCustomers(search);
        }, 200);
        return () => clearTimeout(timer);
    }, [isActive, search, fetchCustomers]);

    const openAddModal = () => {
        setEditingCustomer(null);
        setFormName('');
        setFormPhone('');
        setFormEmail('');
        setFormCity('');
        setFormAddress('');
        setFormNotes('');
        setShowAddModal(true);
    };

    const openEditModal = (customer: PosCustomer) => {
        setEditingCustomer(customer);
        setFormName(customer.name || '');
        setFormPhone(customer.phone || '');
        setFormEmail(customer.email || '');
        setFormCity(customer.city || '');
        setFormAddress(customer.address || '');
        setFormNotes(customer.notes || '');
        setShowAddModal(true);
    };

    const handleSaveCustomer = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!formName.trim()) {
            showToast('Nama pelanggan wajib diisi.');
            return;
        }
        setSaving(true);
        try {
            const url = editingCustomer
                ? `/pos/customers/${editingCustomer.id}`
                : '/pos/customers';
            const method = editingCustomer ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    name: formName.trim(),
                    phone: formPhone.trim() || null,
                    email: formEmail.trim() || null,
                    city: formCity.trim() || null,
                    address: formAddress.trim() || null,
                    notes: formNotes.trim() || null,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                showToast(data?.message || 'Gagal menyimpan pelanggan.');
                return;
            }
            showToast(
                data?.message ||
                    (editingCustomer
                        ? 'Data pelanggan berhasil diperbarui.'
                        : 'Pelanggan berhasil ditambahkan.'),
            );
            setShowAddModal(false);
            setEditingCustomer(null);
            setFormName('');
            setFormPhone('');
            setFormEmail('');
            setFormCity('');
            setFormAddress('');
            setFormNotes('');
            fetchCustomers(search);
        } catch (err) {
            console.error(err);
            showToast('Terjadi kesalahan saat menyimpan pelanggan.');
        } finally {
            setSaving(false);
        }
    };

    const handleDeleteCustomer = async (customer: PosCustomer) => {
        if (!window.confirm(`Hapus pelanggan "${customer.name}"?`)) {
            return;
        }
        setDeletingId(customer.id);
        try {
            const res = await fetch(`/pos/customers/${customer.id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
            });
            const data = await res.json();
            if (!res.ok) {
                showToast(data?.message || 'Gagal menghapus pelanggan.');
                return;
            }
            showToast(data?.message || 'Pelanggan berhasil dihapus.');
            fetchCustomers(search);
        } catch (err) {
            console.error(err);
            showToast('Terjadi kesalahan saat menghapus pelanggan.');
        } finally {
            setDeletingId(null);
        }
    };

    if (!isActive) return null;

    return (
        <div className="flex h-full flex-1 flex-col overflow-hidden bg-stone-50 dark:bg-stone-950">
            {/* Header */}
            <div className="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 bg-white px-4 py-3.5 sm:px-6 dark:border-stone-800 dark:bg-stone-900">
                <div className="flex items-center gap-3">
                    <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-700 dark:bg-brand-950/60 dark:text-brand-300">
                        <Users className="h-5 w-5" />
                    </div>
                    <div>
                        <h2 className="text-base font-bold text-stone-900 sm:text-lg dark:text-stone-100">
                            Daftar Pelanggan
                        </h2>
                        <p className="text-xs text-stone-500 dark:text-stone-400">
                            Lihat data pelanggan atau pilih untuk transaksi kasir ({customers.length} data)
                        </p>
                    </div>
                </div>

                <div className="flex items-center gap-2">
                    <button
                        type="button"
                        onClick={() => fetchCustomers(search)}
                        disabled={loading}
                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 transition hover:bg-stone-50 disabled:opacity-50 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-200"
                    >
                        <RefreshCw
                            className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`}
                        />
                        <span>Refresh</span>
                    </button>
                    <button
                        type="button"
                        onClick={openAddModal}
                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-brand-700 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-brand-800"
                    >
                        <Plus className="h-4 w-4" />
                        <span>Tambah Pelanggan</span>
                    </button>
                </div>
            </div>

            {/* Search bar */}
            <div className="border-b border-stone-200 bg-white px-4 py-3 sm:px-6 dark:border-stone-800 dark:bg-stone-900">
                <div className="relative max-w-md">
                    <Search className="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400" />
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama, no. HP / WhatsApp, kota, atau alamat..."
                        className="w-full rounded-xl border border-stone-200 bg-stone-50 py-2 pr-9 pl-10 text-sm text-stone-900 placeholder:text-stone-400 focus:border-brand-600 focus:bg-white focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                    />
                    {search && (
                        <button
                            type="button"
                            onClick={() => setSearch('')}
                            className="absolute top-1/2 right-2.5 -translate-y-1/2 cursor-pointer rounded-full p-1 text-stone-400 hover:bg-stone-200 hover:text-stone-600 dark:hover:bg-stone-700"
                        >
                            <X className="h-3.5 w-3.5" />
                        </button>
                    )}
                </div>
            </div>

            {/* Content */}
            <div className="flex-1 overflow-y-auto p-4 sm:p-6">
                {loading && customers.length === 0 ? (
                    <div className="flex h-48 items-center justify-center text-sm text-stone-500">
                        Memuat daftar pelanggan...
                    </div>
                ) : customers.length === 0 ? (
                    <div className="flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 bg-white py-14 text-center dark:border-stone-700 dark:bg-stone-900">
                        <Users className="mb-3 h-10 w-10 text-stone-300 dark:text-stone-600" />
                        <p className="text-sm font-semibold text-stone-700 dark:text-stone-200">
                            Belum ada data pelanggan
                        </p>
                        <p className="mt-1 text-xs text-stone-500 dark:text-stone-400">
                            Tambahkan pelanggan baru atau lakukan transaksi dengan nama pelanggan.
                        </p>
                    </div>
                ) : (
                    <div className="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xs dark:border-stone-800 dark:bg-stone-900">
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="border-b border-stone-200 bg-stone-50/80 text-xs font-bold tracking-wider text-stone-500 uppercase dark:border-stone-800 dark:bg-stone-800/50 dark:text-stone-400">
                                    <tr>
                                        <th className="px-4 py-3">Pelanggan</th>
                                        <th className="px-4 py-3">No. HP / WA</th>
                                        <th className="hidden px-4 py-3 md:table-cell">
                                            Kota &amp; Alamat
                                        </th>
                                        <th className="hidden px-4 py-3 lg:table-cell">
                                            Catatan
                                        </th>
                                        <th className="px-4 py-3 text-right">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-stone-100 dark:divide-stone-800">
                                    {customers.map((c) => (
                                        <tr
                                            key={c.id}
                                            className="transition hover:bg-stone-50/80 dark:hover:bg-stone-800/40"
                                        >
                                            <td className="px-4 py-3">
                                                <div className="font-bold text-stone-900 dark:text-stone-100">
                                                    {c.name}
                                                </div>
                                                {c.email && (
                                                    <div className="text-xs text-stone-500 dark:text-stone-400">
                                                        {c.email}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                {c.phone ? (
                                                    <span className="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 dark:text-stone-300">
                                                        <Phone className="h-3.5 w-3.5 text-emerald-600" />
                                                        {c.phone}
                                                    </span>
                                                ) : (
                                                    <span className="text-xs text-stone-400">
                                                        -
                                                    </span>
                                                )}
                                            </td>
                                            <td className="hidden max-w-xs px-4 py-3 md:table-cell">
                                                {c.city || c.address ? (
                                                    <div className="flex items-start gap-1.5 text-xs text-stone-600 dark:text-stone-300">
                                                        <MapPin className="mt-0.5 h-3.5 w-3.5 shrink-0 text-stone-400" />
                                                        <span className="line-clamp-2">
                                                            {[c.address, c.city]
                                                                .filter(Boolean)
                                                                .join(', ')}
                                                        </span>
                                                    </div>
                                                ) : (
                                                    <span className="text-xs text-stone-400">
                                                        -
                                                    </span>
                                                )}
                                            </td>
                                            <td className="hidden max-w-[180px] px-4 py-3 lg:table-cell">
                                                <span className="line-clamp-2 text-xs text-stone-500 dark:text-stone-400">
                                                    {c.notes || '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3 text-right whitespace-nowrap">
                                                <div className="inline-flex items-center justify-end gap-1.5">
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            onSelectCustomer(c)
                                                        }
                                                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-brand-700 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-brand-800"
                                                    >
                                                        <CheckCircle2 className="h-3.5 w-3.5" />
                                                        <span>
                                                            Pilih ke Kasir
                                                        </span>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            openEditModal(c)
                                                        }
                                                        title="Edit pelanggan"
                                                        className="inline-flex cursor-pointer items-center justify-center rounded-lg border border-stone-200 bg-white p-1.5 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300"
                                                    >
                                                        <Pencil className="h-3.5 w-3.5" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            handleDeleteCustomer(
                                                                c,
                                                            )
                                                        }
                                                        disabled={
                                                            deletingId === c.id
                                                        }
                                                        title="Hapus pelanggan"
                                                        className="inline-flex cursor-pointer items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 transition hover:bg-red-50 disabled:opacity-50 dark:border-red-900/50 dark:bg-stone-800 dark:text-red-400"
                                                    >
                                                        <Trash2 className="h-3.5 w-3.5" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </div>

            {/* Add Customer Modal */}
            {showAddModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
                    <div className="w-full max-w-md rounded-2xl border border-stone-200 bg-white shadow-2xl dark:border-stone-800 dark:bg-stone-900">
                        <div className="flex items-center justify-between border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                            <div className="flex items-center gap-2.5">
                                <UserPlus className="h-5 w-5 text-brand-700" />
                                <h3 className="text-base font-bold text-stone-900 dark:text-stone-100">
                                    {editingCustomer
                                        ? 'Edit Data Pelanggan'
                                        : 'Tambah Pelanggan Baru'}
                                </h3>
                            </div>
                            <button
                                type="button"
                                onClick={() => setShowAddModal(false)}
                                className="cursor-pointer rounded-lg p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-600 dark:hover:bg-stone-800"
                            >
                                <X className="h-5 w-5" />
                            </button>
                        </div>

                        <form
                            onSubmit={handleSaveCustomer}
                            className="space-y-3.5 p-5"
                        >
                            <div>
                                <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                    Nama Pelanggan *
                                </label>
                                <input
                                    type="text"
                                    required
                                    value={formName}
                                    onChange={(e) =>
                                        setFormName(e.target.value)
                                    }
                                    placeholder="Nama lengkap / nama kedai"
                                    className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                        No. HP / WhatsApp
                                    </label>
                                    <input
                                        type="text"
                                        value={formPhone}
                                        onChange={(e) =>
                                            setFormPhone(e.target.value)
                                        }
                                        placeholder="0812xxxxxxxx"
                                        className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                    />
                                </div>
                                <div>
                                    <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                        Kota
                                    </label>
                                    <input
                                        type="text"
                                        value={formCity}
                                        onChange={(e) =>
                                            setFormCity(e.target.value)
                                        }
                                        placeholder="Kota Malang"
                                        className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    value={formEmail}
                                    onChange={(e) =>
                                        setFormEmail(e.target.value)
                                    }
                                    placeholder="email@contoh.com"
                                    className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                />
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                    Alamat
                                </label>
                                <textarea
                                    rows={2}
                                    value={formAddress}
                                    onChange={(e) =>
                                        setFormAddress(e.target.value)
                                    }
                                    placeholder="Alamat lengkap pelanggan"
                                    className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                />
                            </div>
                            <div>
                                <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                    Catatan
                                </label>
                                <input
                                    type="text"
                                    value={formNotes}
                                    onChange={(e) =>
                                        setFormNotes(e.target.value)
                                    }
                                    placeholder="Catatan opsional"
                                    className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                />
                            </div>

                            <div className="flex justify-end gap-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setShowAddModal(false)}
                                    className="cursor-pointer rounded-xl border border-stone-200 px-4 py-2 text-xs font-bold text-stone-700 hover:bg-stone-50 dark:border-stone-700 dark:text-stone-300"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    disabled={saving}
                                    className="cursor-pointer rounded-xl bg-brand-700 px-4 py-2 text-xs font-bold text-white hover:bg-brand-800 disabled:opacity-50"
                                >
                                    {saving ? 'Menyimpan...' : 'Simpan'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};
