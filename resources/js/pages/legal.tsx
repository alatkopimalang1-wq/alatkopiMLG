import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import { PublicLayout } from '@/layouts/public-layout';

interface LegalPageProps {
    type: 'privacy' | 'terms' | 'refund';
    title: string;
}

export default function LegalPage({ type = 'privacy', title }: LegalPageProps) {
    return (
        <PublicLayout title={title}>
            <div className="space-y-2 border-b border-brand-900 bg-brand-950 px-4 py-12 text-center text-white sm:px-6 lg:px-8">
                <span className="text-xs font-bold tracking-widest text-accent-copper uppercase">
                    Informasi Legal & Kebijakan
                </span>
                <h1 className="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    {title}
                </h1>
            </div>

            <div className="mx-auto max-w-4xl space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                {/* Navigation Pills */}
                <div className="flex items-center justify-center gap-2 border-b border-sand-200 pb-4">
                    <Link
                        href="/legal/privacy"
                        className={`rounded-full px-4 py-2 text-xs font-bold transition-all ${
                            type === 'privacy'
                                ? 'bg-brand-700 text-white'
                                : 'border border-sand-200 bg-white text-brand-700 hover:bg-cream-100'
                        }`}
                    >
                        Kebijakan Privasi
                    </Link>
                    <Link
                        href="/legal/terms"
                        className={`rounded-full px-4 py-2 text-xs font-bold transition-all ${
                            type === 'terms'
                                ? 'bg-brand-700 text-white'
                                : 'border border-sand-200 bg-white text-brand-700 hover:bg-cream-100'
                        }`}
                    >
                        Syarat & Ketentuan
                    </Link>
                    <Link
                        href="/legal/refund"
                        className={`rounded-full px-4 py-2 text-xs font-bold transition-all ${
                            type === 'refund'
                                ? 'bg-brand-700 text-white'
                                : 'border border-sand-200 bg-white text-brand-700 hover:bg-cream-100'
                        }`}
                    >
                        Garansi &amp; Pengembalian
                    </Link>
                </div>

                {/* Policy Body */}
                <div className="space-y-6 rounded-3xl border border-sand-200 bg-white p-8 text-xs leading-relaxed text-brand-800 shadow-xs sm:p-12 sm:text-sm">
                    {type === 'privacy' && (
                        <>
                            <h2 className="text-base font-bold text-brand-950">
                                1. Pengumpulan Informasi Pribadi
                            </h2>
                            <p>
                                Alat Kopi Malang hanya mengumpulkan data yang
                                diberikan secara sukarela saat Anda melakukan
                                konfirmasi pemesanan produk melalui website,
                                seperti Nama Lengkap, Nomor WhatsApp, dan Alamat
                                Pengiriman untuk keperluan pemenuhan kurir dan
                                komunikasi transaksi.
                            </p>

                            <h2 className="text-base font-bold text-brand-950">
                                2. Keamanan & Kerahasiaan Data
                            </h2>
                            <p>
                                Kami tidak menjual, meminjamkan, atau
                                mendistribusikan data kontak dan alamat
                                pelanggan kepada pihak ketiga manapun selain
                                ekspedisi logistik resmi yang mengantarkan paket
                                pesanan Anda.
                            </p>

                            <h2 className="text-base font-bold text-brand-950">
                                3. Komunikasi Transaksi
                            </h2>
                            <p>
                                Komunikasi resmi transaksi dilakukan hanya
                                melalui nomor WhatsApp resmi Alat Kopi Malang
                                di <strong>+62 821-3209-5241</strong>. Pastikan
                                tidak melakukan transfer ke rekening selain
                                rekening resmi yang diinstruksikan oleh admin
                                kami.
                            </p>
                        </>
                    )}

                    {type === 'terms' && (
                        <>
                            <h2 className="text-base font-bold text-brand-950">
                                1. Pemesanan &amp; Pembayaran
                            </h2>
                            <p>
                                Seluruh pemesanan peralatan kopi dan bahan-bahan
                                cafe di website{' '}
                                <strong>alatkopimalang.co.id</strong> dapat
                                diproses melalui checkout website maupun
                                verifikasi WhatsApp resmi Alat Kopi Malang.
                                Harga yang tertera adalah harga resmi dan belum
                                termasuk ongkos kirim.
                            </p>

                            <h2 className="text-base font-bold text-brand-950">
                                2. Ketersediaan Produk, Pre-Order &amp; Garansi
                            </h2>
                            <p>
                                Kami menyediakan beragam peralatan kopi (mesin
                                espresso, grinder, alat manual brew, bar tools)
                                serta bahan-bahan cafe (powder minuman, sirup,
                                dan perlengkapan operasional kedai). Produk
                                bergaransi dilengkapi kartu/nomor seri garansi
                                resmi sesuai deskripsi masing-masing produk.
                            </p>

                            <h2 className="text-base font-bold text-brand-950">
                                3. Jadwal Pengiriman
                            </h2>
                            <p>
                                Pesanan yang dikonfirmasi sebelum pukul 15.00
                                WIB akan dikirim pada hari yang sama. Pengiriman
                                beroperasi setiap hari Senin hingga Minggu
                                melalui ekspedisi reguler, kargo (grosir/mesin),
                                dan kurir instan di wilayah Malang Raya.
                            </p>
                        </>
                    )}

                    {type === 'refund' && (
                        <>
                            <h2 className="text-base font-bold text-brand-950">
                                1. Jaminan Produk Original &amp; Garansi Mesin
                            </h2>
                            <p>
                                Alat Kopi Malang menjamin seluruh peralatan kopi
                                dan bahan-bahan cafe yang dikirimkan dalam
                                kondisi baru, tersegel, dan original. Untuk
                                mesin espresso dan grinder bergaransi, masa
                                garansi serta riwayat servis dapat dicek
                                langsung melalui halaman Cek Garansi menggunakan
                                nomor seri produk.
                            </p>

                            <h2 className="text-base font-bold text-brand-950">
                                2. Penggantian Produk Cacat / Rusak
                            </h2>
                            <p>
                                Apabila paket peralatan kopi atau bahan cafe
                                mengalami kerusakan selama pengiriman, cacat
                                produksi, atau tidak sesuai dengan pesanan,
                                silakan kirimkan video unboxing ke WhatsApp
                                admin dalam waktu 2x24 jam sejak paket diterima
                                untuk proses penukaran atau klaim garansi.
                            </p>
                        </>
                    )}
                </div>
            </div>
        </PublicLayout>
    );
}
