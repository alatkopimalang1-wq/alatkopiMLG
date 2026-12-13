import React, { useCallback, useEffect, useState } from 'react';
import {
    MapPin,
    Pencil,
    Phone,
    Plus,
    RefreshCw,
    Search,
    Trash2,
    Truck,
    User,
    X,
} from 'lucide-react';

export interface PosSupplier {
    id: number;
    name: string;
    contact_person?: string | null;
    phone?: string | null;
    email?: string | null;
    city?: string | null;
    address?: string | null;
    notes?: string | null;
    created_at?: string | null;
}

interface SuppliersTabProps {
    isActive: boolean;
    showToast: (msg: string) => void;
}

const getCsrfToken = () =>
    (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
        ?.content || '';

export const SuppliersTab: React.FC<SuppliersTabProps> = ({
    isActive,
    showToast,
}) => {
    const [suppliers, setSuppliers] = useState<PosSupplier[]>([]);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(false);

    // Add / Edit supplier modal state
    const [showAddModal, setShowAddModal] = useState(false);
    const [editingSupplier, setEditingSupplier] = useState<PosSupplier | null>(null);
    const [deletingId, setDeletingId] = useState<number | null>(null);
    const [saving, setSaving] = useState(false);
    const [formName, setFormName] = useState('');
    const [formContactPerson, setFormContactPerson] = useState('');
    const [formPhone, setFormPhone] = useState('');
    const [formEmail, setFormEmail] = useState('');
    const [formCity, setFormCity] = useState('');
    const [formAddress, setFormAddress] = useState('');
    const [formNotes, setFormNotes] = useState('');

    const fetchSuppliers = useCallback(
        async (q: string) => {
            setLoading(true);
            try {
                const url = `/pos/suppliers${q.trim() ? `?q=${encodeURIComponent(q.trim())}` : ''}`;
                const res = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error('Gagal memuat data suplier');
                const data = await res.json();
                setSuppliers(
                    Array.isArray(data.suppliers) ? data.suppliers : [],
                );
            } catch (err) {
                console.error(err);
                showToast('Gagal memuat daftar suplier.');
            } finally {
                setLoading(false);
            }
        },
        [showToast],
    );

    useEffect(() => {
        if (!isActive) return;
        const timer = setTimeout(() => {
            fetchSuppliers(search);
        }, 200);
        return () => clearTimeout(timer);
    }, [isActive, search, fetchSuppliers]);

    const openAddModal = () => {
        setEditingSupplier(null);
        setFormName('');
        setFormContactPerson('');
        setFormPhone('');
        setFormEmail('');
        setFormCity('');
        setFormAddress('');
        setFormNotes('');
        setShowAddModal(true);
    };

    const openEditModal = (supplier: PosSupplier) => {
        setEditingSupplier(supplier);
        setFormName(supplier.name || '');
        setFormContactPerson(supplier.contact_person || '');
        setFormPhone(supplier.phone || '');
        setFormEmail(supplier.email || '');
        setFormCity(supplier.city || '');
        setFormAddress(supplier.address || '');
        setFormNotes(supplier.notes || '');
        setShowAddModal(true);
    };

    const handleSaveSupplier = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!formName.trim()) {
            showToast('Nama suplier wajib diisi.');
            return;
        }
        setSaving(true);
        try {
            const url = editingSupplier
                ? `/pos/suppliers/${editingSupplier.id}`
                : '/pos/suppliers';
            const method = editingSupplier ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify({
                    name: formName.trim(),
                    contact_person: formContactPerson.trim() || null,
                    phone: formPhone.trim() || null,
                    email: formEmail.trim() || null,
                    city: formCity.trim() || null,
                    address: formAddress.trim() || null,
                    notes: formNotes.trim() || null,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                showToast(data?.message || 'Gagal menyimpan suplier.');
                return;
            }
            showToast(
                data?.message ||
                    (editingSupplier
                        ? 'Data suplier berhasil diperbarui.'
                        : 'Suplier berhasil ditambahkan.'),
            );
            setShowAddModal(false);
            setEditingSupplier(null);
            setFormName('');
            setFormContactPerson('');
            setFormPhone('');
            setFormEmail('');
            setFormCity('');
            setFormAddress('');
            setFormNotes('');
            fetchSuppliers(search);
        } catch (err) {
            console.error(err);
            showToast('Terjadi kesalahan saat menyimpan suplier.');
        } finally {
            setSaving(false);
        }
    };

    const handleDeleteSupplier = async (supplier: PosSupplier) => {
        if (!window.confirm(`Hapus suplier "${supplier.name}"?`)) {
            return;
        }
        setDeletingId(supplier.id);
        try {
            const res = await fetch(`/pos/suppliers/${supplier.id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
            });
            const data = await res.json();
            if (!res.ok) {
                showToast(data?.message || 'Gagal menghapus suplier.');
                return;
            }
            showToast(data?.message || 'Suplier berhasil dihapus.');
            fetchSuppliers(search);
        } catch (err) {
            console.error(err);
            showToast('Terjadi kesalahan saat menghapus suplier.');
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
                        <Truck className="h-5 w-5" />
                    </div>
                    <div>
                        <h2 className="text-base font-bold text-stone-900 sm:text-lg dark:text-stone-100">
                            Daftar Suplier
                        </h2>
                        <p className="text-xs text-stone-500 dark:text-stone-400">
                            Informasi kontak dan alamat suplier toko ({suppliers.length} data)
                        </p>
                    </div>
                </div>

                <div className="flex items-center gap-2">
                    <button
                        type="button"
                        onClick={() => fetchSuppliers(search)}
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
                        <span>Tambah Suplier</span>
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
                        placeholder="Cari nama suplier, PIC, no. HP / WA, kota, atau alamat..."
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
                {loading && suppliers.length === 0 ? (
                    <div className="flex h-48 items-center justify-center text-sm text-stone-500">
                        Memuat daftar suplier...
                    </div>
                ) : suppliers.length === 0 ? (
                    <div className="flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-300 bg-white py-14 text-center dark:border-stone-700 dark:bg-stone-900">
                        <Truck className="mb-3 h-10 w-10 text-stone-300 dark:text-stone-600" />
                        <p className="text-sm font-semibold text-stone-700 dark:text-stone-200">
                            Belum ada data suplier
                        </p>
                        <p className="mt-1 text-xs text-stone-500 dark:text-stone-400">
                            Tambahkan suplier baru melalui tombol di atas atau dari Dashboard Admin.
                        </p>
                    </div>
                ) : (
                    <div className="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xs dark:border-stone-800 dark:bg-stone-900">
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="border-b border-stone-200 bg-stone-50/80 text-xs font-bold tracking-wider text-stone-500 uppercase dark:border-stone-800 dark:bg-stone-800/50 dark:text-stone-400">
                                    <tr>
                                        <th className="px-4 py-3">Suplier</th>
                                        <th className="px-4 py-3">PIC / Sales</th>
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
                                    {suppliers.map((s) => (
                                        <tr
                                            key={s.id}
                                            className="transition hover:bg-stone-50/80 dark:hover:bg-stone-800/40"
                                        >
                                            <td className="px-4 py-3">
                                                <div className="font-bold text-stone-900 dark:text-stone-100">
                                                    {s.name}
                                                </div>
                                                {s.email && (
                                                    <div className="text-xs text-stone-500 dark:text-stone-400">
                                                        {s.email}
                                                    </div>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                {s.contact_person ? (
                                                    <span className="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 dark:text-stone-300">
                                                        <User className="h-3.5 w-3.5 text-stone-400" />
                                                        {s.contact_person}
                                                    </span>
                                                ) : (
                                                    <span className="text-xs text-stone-400">
                                                        -
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 whitespace-nowrap">
                                                {s.phone ? (
                                                    <span className="inline-flex items-center gap-1.5 text-xs font-medium text-stone-700 dark:text-stone-300">
                                                        <Phone className="h-3.5 w-3.5 text-emerald-600" />
                                                        {s.phone}
                                                    </span>
                                                ) : (
                                                    <span className="text-xs text-stone-400">
                                                        -
                                                    </span>
                                                )}
                                            </td>
                                            <td className="hidden max-w-xs px-4 py-3 md:table-cell">
                                                {s.city || s.address ? (
                                                    <div className="flex items-start gap-1.5 text-xs text-stone-600 dark:text-stone-300">
                                                        <MapPin className="mt-0.5 h-3.5 w-3.5 shrink-0 text-stone-400" />
                                                        <span className="line-clamp-2">
                                                            {[s.address, s.city]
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
                                            <td className="hidden max-w-[200px] px-4 py-3 lg:table-cell">
                                                <span className="line-clamp-2 text-xs text-stone-500 dark:text-stone-400">
                                                    {s.notes || '-'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3 text-right whitespace-nowrap">
                                                <div className="inline-flex items-center justify-end gap-1.5">
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            openEditModal(s)
                                                        }
                                                        title="Edit suplier"
                                                        className="inline-flex cursor-pointer items-center justify-center rounded-lg border border-stone-200 bg-white p-1.5 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300"
                                                    >
                                                        <Pencil className="h-3.5 w-3.5" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            handleDeleteSupplier(
                                                                s,
                                                            )
                                                        }
                                                        disabled={
                                                            deletingId === s.id
                                                        }
                                                        title="Hapus suplier"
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

            {/* Add Supplier Modal */}
            {showAddModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
                    <div className="w-full max-w-md rounded-2xl border border-stone-200 bg-white shadow-2xl dark:border-stone-800 dark:bg-stone-900">
                        <div className="flex items-center justify-between border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                            <div className="flex items-center gap-2.5">
                                <Truck className="h-5 w-5 text-brand-700" />
                                <h3 className="text-base font-bold text-stone-900 dark:text-stone-100">
                                    {editingSupplier
                                        ? 'Edit Data Suplier'
                                        : 'Tambah Suplier Baru'}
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
                            onSubmit={handleSaveSupplier}
                            className="space-y-3.5 p-5"
                        >
                            <div>
                                <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                    Nama Suplier / Perusahaan *
                                </label>
                                <input
                                    type="text"
                                    required
                                    value={formName}
                                    onChange={(e) =>
                                        setFormName(e.target.value)
                                    }
                                    placeholder="PT / CV / Distributor"
                                    className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label className="mb-1 block text-xs font-bold text-stone-700 dark:text-stone-300">
                                        PIC / Sales
                                    </label>
                                    <input
                                        type="text"
                                        value={formContactPerson}
                                        onChange={(e) =>
                                            setFormContactPerson(e.target.value)
                                        }
                                        placeholder="Nama kontak"
                                        className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                    />
                                </div>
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
                            </div>
                            <div className="grid grid-cols-2 gap-3">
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
                                        placeholder="sales@suplier.com"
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
                                        placeholder="Surabaya"
                                        className="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100"
                                    />
                                </div>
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
                                    placeholder="Alamat kantor atau gudang"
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
                                    placeholder="Rekening / syarat pembayaran"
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
