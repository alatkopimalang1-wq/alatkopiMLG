import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import { ArrowRight, MessageCircle, Wrench } from 'lucide-react';
import { PublicLayout } from '@/layouts/public-layout';

const resolveImageUrl = (img?: string | null, fallback = '') => {
    if (!img) return fallback;
    if (
        img.startsWith('http://') ||
        img.startsWith('https://') ||
        img.startsWith('blob:')
    ) {
        return img;
    }
    const clean = img.startsWith('/') ? img : `/${img}`;
    if (clean.startsWith('/storage/')) return clean;
    return `/storage${clean}`;
};

const getDesktopGridClass = (cols: string | number) => {
    switch (String(cols)) {
        case '1':
            return 'lg:grid-cols-1';
        case '2':
            return 'lg:grid-cols-2';
        case '4':
            return 'lg:grid-cols-4';
        case '5':
            return 'lg:grid-cols-5';
        case '6':
            return 'lg:grid-cols-6';
        case '3':
        default:
            return 'lg:grid-cols-3';
    }
};

const getTabletGridClass = (cols: string | number) => {
    switch (String(cols)) {
        case '1':
            return 'md:grid-cols-1';
        case '3':
            return 'md:grid-cols-3';
        case '4':
            return 'md:grid-cols-4';
        case '2':
        default:
            return 'md:grid-cols-2';
    }
};

const getMobileGridClass = (cols: string | number) => {
    switch (String(cols)) {
        case '2':
            return 'grid-cols-2';
        case '1':
        default:
            return 'grid-cols-1';
    }
};

const getAspectClass = (aspect?: string) => {
    switch (aspect) {
        case 'aspect-16/9':
            return 'aspect-16/9';
        case 'aspect-square':
            return 'aspect-square';
        case 'aspect-auto':
            return 'aspect-auto';
        case 'aspect-4/3':
        default:
            return 'aspect-4/3';
    }
};

interface MachineServicePageProps {
    page?: {
        hero_badge?: string;
        hero_title?: string;
        hero_description?: string;
        hero_image?: string;
        gallery_title?: string;
        gallery_subtitle?: string;
        grid_desktop?: number | string;
        grid_tablet?: number | string;
        grid_mobile?: number | string;
        image_aspect?: string;
        gallery_images?: Array<{ image: string; caption?: string }>;
        whatsapp_number?: string;
        form_title?: string;
        form_subtitle?: string;
    };
}

export default function MachineServicePage({ page }: MachineServicePageProps) {
    const heroBadge =
        page?.hero_badge || 'Teknisi Mesin Kopi & Grinder Profesional';
    const heroTitle =
        page?.hero_title || 'Jasa Servis Mesin Espresso & Kalibrasi Grinder';
    const heroDesc =
        page?.hero_description ||
        'Jaga performa mesin espresso dan grinder kedai maupun rumahan Anda tetap prima. Ditangani teknisi berpengalaman dengan diagnosa transparan, suku cadang terjamin, dan layanan antar-jemput area Malang.';
    const heroImage = page?.hero_image
        ? resolveImageUrl(page.hero_image)
        : 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1200&q=80';

    const galleryTitle =
        page?.gallery_title || 'Galeri Workshop & Pengerjaan Teknisi';
    const gallerySubtitle =
        page?.gallery_subtitle ||
        'Dokumentasi perawatan mesin espresso, penggantian sparepart, dan kalibrasi grinder di workshop kami.';
    const gridDesktop = page?.grid_desktop ?? '3';
    const gridTablet = page?.grid_tablet ?? '2';
    const gridMobile = page?.grid_mobile ?? '1';
    const imageAspect = page?.image_aspect || 'aspect-4/3';
    const galleryImages =
        page?.gallery_images && page.gallery_images.length > 0
            ? page.gallery_images
            : [
                  {
                      image: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80',
                      caption:
                          'Kalibrasi Tekanan & Ekstraksi Mesin Espresso di Workshop Alat Kopi Malang',
                  },
                  {
                      image: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80',
                      caption:
                          'Pembersihan Mendalam Burr & Alignment Grinder Komersial',
                  },
                  {
                      image: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80',
                      caption:
                          'Pengujian Kualitas Seduh & Steam Setelah Perawatan Mesin',
                  },
              ];

    const whatsappNumber = page?.whatsapp_number || '6282132095241';
    const formTitle =
        page?.form_title || 'Formulir Booking Servis Mesin & Grinder';
    const formSubtitle =
        page?.form_subtitle ||
        'Tuliskan merek mesin/grinder dan keluhan Anda agar tim teknisi kami segera menyiapkan estimasi waktu dan biaya.';

    const [clientName, setClientName] = useState('');
    const [cafeName, setCafeName] = useState('');
    const [contactPhone, setContactPhone] = useState('');
    const [deviceType, setDeviceType] = useState('Mesin Espresso');
    const [deviceModel, setDeviceModel] = useState('');
    const [serviceType, setServiceType] = useState(
        'Servis Rutin & Descaling',
    );
    const [notes, setNotes] = useState('');

    const handleWhatsAppSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        const cleanPhone = whatsappNumber.replace(/\D/g, '');
        const msg = [
            'Halo Tim Teknisi Alat Kopi Malang, saya ingin booking / konsultasi *Jasa Servis Mesin & Grinder*:',
            '',
            `• *Nama*: ${clientName}`,
            cafeName ? `• *Kedai / Brand*: ${cafeName}` : null,
            `• *No. WhatsApp*: ${contactPhone}`,
            `• *Jenis Perangkat*: ${deviceType}`,
            deviceModel ? `• *Merek & Tipe*: ${deviceModel}` : null,
            `• *Layanan Dibutuhkan*: ${serviceType}`,
            notes ? `• *Keluhan / Catatan*: ${notes}` : null,
            '',
            'Mohon info jadwal pengerjaan dan estimasi biayanya. Terima kasih!',
        ]
            .filter(Boolean)
            .join('\n');

        window.open(
            `https://wa.me/${cleanPhone}?text=${encodeURIComponent(msg)}`,
            '_blank',
            'noopener,noreferrer',
        );
    };

    return (
        <PublicLayout title={heroTitle}>
            <Head title={`${heroTitle} — Alat Kopi Malang`} />

            <div className="mx-auto max-w-7xl space-y-12 px-4 py-8 sm:space-y-20 sm:px-6 sm:py-16 lg:px-8">
                {/* Hero Section */}
                <div className="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                    <div className="space-y-4 lg:col-span-6 lg:space-y-6">
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-bold tracking-wider text-brand-700 uppercase">
                            <Wrench className="h-3.5 w-3.5" />
                            <span>{heroBadge}</span>
                        </span>
                        <h1 className="text-2xl leading-tight font-extrabold tracking-tight text-brand-950 sm:text-4xl lg:text-5xl">
                            {heroTitle}
                        </h1>
                        <p className="text-sm leading-relaxed text-brand-600 sm:text-base">
                            {heroDesc}
                        </p>
                        <div className="flex flex-wrap gap-3 pt-2">
                            <a
                                href="#booking-servis"
                                className="inline-flex items-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-xs font-bold text-white shadow-md transition hover:bg-brand-800 sm:text-sm"
                            >
                                <span>Booking Jadwal Servis</span>
                                <ArrowRight className="h-4 w-4" />
                            </a>
                        </div>
                    </div>

                    <div className="lg:col-span-6">
                        <div className="aspect-4/3 overflow-hidden rounded-3xl border border-sand-200 bg-sand-100 shadow-lg">
                            <img
                                src={heroImage}
                                alt={heroTitle}
                                className="h-full w-full object-cover"
                            />
                        </div>
                    </div>
                </div>

                {/* Section: Galeri Workshop */}
                {galleryImages.length > 0 && (
                    <div className="space-y-6">
                        <div className="mx-auto max-w-2xl space-y-1.5 text-center">
                            <h2 className="text-xl font-extrabold text-brand-950 sm:text-3xl">
                                {galleryTitle}
                            </h2>
                            {gallerySubtitle && (
                                <p className="text-xs text-brand-600 sm:text-sm">
                                    {gallerySubtitle}
                                </p>
                            )}
                        </div>

                        <div
                            className={`grid gap-4 sm:gap-6 ${getMobileGridClass(gridMobile)} ${getTabletGridClass(gridTablet)} ${getDesktopGridClass(gridDesktop)}`}
                        >
                            {galleryImages.map((item, idx) => (
                                <div
                                    key={idx}
                                    className="group overflow-hidden rounded-2xl border border-sand-200 bg-white shadow-xs"
                                >
                                    <div
                                        className={`${getAspectClass(imageAspect)} overflow-hidden bg-sand-100`}
                                    >
                                        <img
                                            src={resolveImageUrl(item.image)}
                                            alt={
                                                item.caption ||
                                                `Workshop Servis ${idx + 1}`
                                            }
                                            className="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        />
                                    </div>
                                    {item.caption && (
                                        <div className="p-3.5 text-xs font-medium text-brand-800">
                                            {item.caption}
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Section: Form Booking & Konsultasi Servis */}
                <div
                    id="booking-servis"
                    className="mx-auto max-w-2xl scroll-mt-20 space-y-3.5 rounded-xl border border-brand-100/60 bg-sand-200/30 p-3.5 sm:space-y-6 sm:rounded-3xl sm:p-8"
                >
                    <div className="space-y-1 text-center">
                        <h3 className="flex items-center justify-center gap-1.5 text-base font-extrabold text-brand-950 sm:gap-2 sm:text-2xl">
                            <MessageCircle className="h-4 w-4 text-[#128C7E] sm:h-6 sm:w-6" />
                            <span>{formTitle}</span>
                        </h3>
                        <p className="text-[11px] text-brand-600 sm:text-xs">
                            {formSubtitle}
                        </p>
                    </div>

                    <form
                        onSubmit={handleWhatsAppSubmit}
                        className="space-y-2.5 sm:space-y-4"
                    >
                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-4">
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Nama Lengkap / PIC *
                                </label>
                                <input
                                    type="text"
                                    required
                                    value={clientName}
                                    onChange={(e) =>
                                        setClientName(e.target.value)
                                    }
                                    placeholder="Contoh: Dimas Aditya"
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                />
                            </div>
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Nama Kedai / Usaha (Opsional)
                                </label>
                                <input
                                    type="text"
                                    value={cafeName}
                                    onChange={(e) =>
                                        setCafeName(e.target.value)
                                    }
                                    placeholder="Contoh: Titik Koma Kopi"
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-4">
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Nomor WhatsApp Aktif *
                                </label>
                                <input
                                    type="tel"
                                    required
                                    value={contactPhone}
                                    onChange={(e) =>
                                        setContactPhone(e.target.value)
                                    }
                                    placeholder="Contoh: 08123456789"
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                />
                            </div>
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Jenis Perangkat *
                                </label>
                                <select
                                    value={deviceType}
                                    onChange={(e) =>
                                        setDeviceType(e.target.value)
                                    }
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                >
                                    <option value="Mesin Espresso">
                                        Mesin Espresso
                                    </option>
                                    <option value="Grinder Kopi">
                                        Grinder Kopi
                                    </option>
                                    <option value="Mesin Espresso & Grinder">
                                        Mesin Espresso &amp; Grinder
                                    </option>
                                    <option value="Peralatan Kopi Lainnya">
                                        Peralatan Kopi Lainnya
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-4">
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Merek &amp; Tipe Mesin / Grinder
                                </label>
                                <input
                                    type="text"
                                    value={deviceModel}
                                    onChange={(e) =>
                                        setDeviceModel(e.target.value)
                                    }
                                    placeholder="Contoh: Nuova Simonelli Appia / Mazzer"
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                />
                            </div>
                            <div className="space-y-0.5 sm:space-y-1">
                                <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                    Layanan yang Dibutuhkan
                                </label>
                                <input
                                    type="text"
                                    value={serviceType}
                                    onChange={(e) =>
                                        setServiceType(e.target.value)
                                    }
                                    placeholder="Servis Rutin / Kalibrasi / Perbaikan"
                                    className="h-8.5 w-full rounded-lg border border-brand-200 bg-white px-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:h-10 sm:rounded-xl sm:px-3 sm:text-sm"
                                />
                            </div>
                        </div>

                        <div className="space-y-0.5 sm:space-y-1">
                            <label className="block text-[11px] font-semibold text-brand-900 sm:text-xs">
                                Keluhan / Catatan Jadwal Kunjungan
                            </label>
                            <textarea
                                rows={3}
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                placeholder="Jelaskan kendala (misal: tekanan turun, boiler bocor, burr macet) serta rencana waktu antar atau kunjungan teknisi."
                                className="w-full resize-none rounded-lg border border-brand-200 bg-white p-2.5 text-xs text-brand-950 outline-none focus:border-brand-800 sm:rounded-xl sm:text-sm"
                            />
                        </div>

                        <button
                            type="submit"
                            className="flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-xl bg-[#128C7E] px-5 py-3.5 text-sm font-extrabold text-white shadow-md transition-all hover:bg-[#0e7467] hover:shadow-lg active:scale-[0.99] sm:rounded-2xl sm:py-4 sm:text-base"
                        >
                            <MessageCircle className="h-5 w-5 shrink-0 sm:h-6 sm:w-6" />
                            <span>Kirim Booking via WhatsApp</span>
                        </button>
                    </form>
                </div>
            </div>
        </PublicLayout>
    );
}
