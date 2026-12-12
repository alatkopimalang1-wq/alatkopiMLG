import React, { useRef, useState } from 'react';
import { Head } from '@inertiajs/react';
import { Play, Pause, Volume2, VolumeX } from 'lucide-react';
import { PublicLayout } from '@/layouts/public-layout';
import { SectionHeading } from '@/components/ui/section-heading';

const resolveImageUrl = (img?: string | null, fallback = '') => {
    if (!img) return fallback;
    if (
        img.startsWith('http://') ||
        img.startsWith('https://') ||
        img.startsWith('blob:')
    )
        return img;
    const clean = img.startsWith('/') ? img : `/${img}`;
    if (clean.startsWith('/storage/')) return clean;
    return `/storage${clean}`;
};

function getEmbedUrl(url: string): string | null {
    if (!url) return null;
    const ytMatch = url.match(
        /(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([\w-]{11})/,
    );
    if (ytMatch) {
        return `https://www.youtube.com/embed/${ytMatch[1]}?autoplay=0&rel=0`;
    }
    const vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
    if (vimeoMatch) {
        return `https://player.vimeo.com/video/${vimeoMatch[1]}`;
    }
    return null;
}

interface AboutPageProps {
    page?: {
        hero_badge?: string;
        hero_title?: string;
        hero_description?: string;
        story_title?: string;
        story_subtitle?: string;
        story_p1?: string;
        story_p2?: string;
        story_image?: string;
        video_upload?: string;
        video_url?: string;
        video_title?: string;
        video_subtitle?: string;
        video_poster?: string;
        video_position?: 'section' | 'story' | 'both';
        values_title?: string;
        values_subtitle?: string;
        pillars?: Array<{ title: string; description: string }>;
    };
}

export default function AboutPage({ page }: AboutPageProps) {
    const videoRef = useRef<HTMLVideoElement>(null);
    const [isVideoPlaying, setIsVideoPlaying] = useState<boolean>(true);
    const [isVideoMuted, setIsVideoMuted] = useState<boolean>(true);

    const toggleVideoPlay = () => {
        if (!videoRef.current) return;
        if (videoRef.current.paused) {
            videoRef.current.play();
            setIsVideoPlaying(true);
        } else {
            videoRef.current.pause();
            setIsVideoPlaying(false);
        }
    };

    const toggleVideoMute = () => {
        if (!videoRef.current) return;
        videoRef.current.muted = !videoRef.current.muted;
        setIsVideoMuted(videoRef.current.muted);
    };

    const heroBadge = page?.hero_badge || 'Berdiri Sejak Tahun 2017 · Malang';
    const heroTitle =
        page?.hero_title || 'All Your Brewing Essentials in One Place';
    const heroDesc =
        page?.hero_description ||
        'Alat Kopi Malang adalah suplier peralatan kopi dan bahan baku cafe terlengkap dan terpercaya yang berdiri sejak tahun 2017.';

    const storyTitle = page?.story_title || 'Tentang Alat Kopi Malang';
    const storySubtitle =
        page?.story_subtitle ||
        'All Your Brewing Essentials in One Place — Mitra terpercaya kedai kopi, cafe, dan home brewer sejak 2017.';
    const storyP1 =
        page?.story_p1 ||
        'Berdiri sejak tahun 2017 di Kota Malang, Alat Kopi Malang hadir sebagai suplier peralatan kopi dan bahan baku cafe terlengkap dan terpercaya. Mulai dari mesin espresso komersial, grinder, peralatan manual brew, hingga bar tools berkualitas, kami menyediakan solusi menyeluruh untuk kebutuhan seduh profesional maupun rumahan.';
    const storyP2 =
        page?.story_p2 ||
        'Selain perlengkapan seduh, kami juga memasok bahan baku minuman cafe seperti bubuk minuman (powder), sirup rasa premium, serta layanan servis, kalibrasi, dan garansi resmi. Dengan semangat "All Your Brewing Essentials in One Place", kami berkomitmen menjaga kualitas produk dan pelayanan terbaik bagi setiap mitra dan pelanggan.';
    const storyImage =
        page?.story_image ||
        'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1200&q=80';

    const videoSource = page?.video_upload
        ? resolveImageUrl(page.video_upload)
        : page?.video_url
          ? resolveImageUrl(page.video_url)
          : '';
    const hasVideo = Boolean(videoSource);
    const videoPoster = page?.video_poster
        ? resolveImageUrl(page.video_poster)
        : '';
    const videoTitle =
        page?.video_title || 'Showroom & Aktivitas Alat Kopi Malang';
    const videoSubtitle =
        page?.video_subtitle ||
        'Mengenal lebih dekat koleksi peralatan kopi, bahan baku cafe, dan layanan teknis kami.';
    const videoPosition = page?.video_position || 'section';
    const embedUrl = getEmbedUrl(videoSource);

    const valuesTitle =
        page?.values_title || 'Tiga Pilar Utama Alat Kopi Malang';
    const valuesSubtitle =
        page?.values_subtitle ||
        'Nilai yang kami pegang sejak tahun 2017 sebagai suplier peralatan kopi dan bahan baku cafe terlengkap.';
    const pillars =
        page?.pillars && page.pillars.length > 0
            ? page.pillars
            : [
                  {
                      title: 'Peralatan Kopi Terlengkap',
                      description:
                          'Menyediakan mesin espresso, grinder, alat manual brew, dan aksesoris barista dari berbagai brand terpercaya untuk kebutuhan cafe hingga home brewer.',
                  },
                  {
                      title: 'Bahan Baku Cafe Berkualitas',
                      description:
                          'Pasokan lengkap bahan baku minuman seperti powder dan sirup dengan stok terjaga dan harga kompetitif untuk operasional kedai Anda.',
                  },
                  {
                      title: 'Terpercaya Sejak 2017',
                      description:
                          'Didukung layanan purna jual, garansi resmi, servis mesin, serta konsultasi setup bar kopi oleh tim berpengalaman.',
                  },
              ];

    return (
        <PublicLayout title="Tentang Alat Kopi Malang">
            {/* Hero Header */}
            <div className="relative overflow-hidden bg-brand-950 px-4 py-12 text-white sm:px-6 sm:py-24 lg:px-8">
                <div className="relative z-10 mx-auto max-w-4xl space-y-3 text-center sm:space-y-4">
                    <span className="inline-block text-xs font-semibold tracking-wider text-accent-copper uppercase sm:text-sm">
                        {heroBadge}
                    </span>
                    <h1 className="mx-auto max-w-3xl text-2xl leading-tight font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                        {heroTitle}
                    </h1>
                    <p className="mx-auto max-w-2xl text-sm leading-relaxed text-brand-200/90 sm:text-base">
                        {heroDesc}
                    </p>
                </div>
            </div>

            <div className="mx-auto max-w-7xl space-y-12 px-4 py-10 sm:space-y-20 sm:px-6 sm:py-16 lg:px-8">
                {/* 1. Philosophy & Origin */}
                <div className="grid grid-cols-1 items-center gap-8 sm:gap-12 lg:grid-cols-2">
                    <div className="space-y-4 sm:space-y-6">
                        <SectionHeading
                            title={storyTitle}
                            subtitle={storySubtitle}
                        />
                        <p className="text-sm leading-relaxed text-brand-700 sm:text-base">
                            {storyP1}
                        </p>
                        <p className="text-sm leading-relaxed text-brand-700 sm:text-base">
                            {storyP2}
                        </p>
                    </div>

                    <div className="relative aspect-4/3 overflow-hidden rounded-2xl bg-brand-900 shadow-md">
                        {hasVideo &&
                        (videoPosition === 'story' ||
                            videoPosition === 'both') ? (
                            embedUrl ? (
                                <iframe
                                    src={embedUrl}
                                    title={videoTitle}
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowFullScreen
                                    className="h-full w-full border-0"
                                />
                            ) : (
                                <video
                                    poster={videoPoster || storyImage}
                                    controls
                                    playsInline
                                    className="h-full w-full object-cover"
                                >
                                    <source
                                        src={videoSource}
                                        type="video/mp4"
                                    />
                                    Browser Anda tidak mendukung pemutaran
                                    video.
                                </video>
                            )
                        ) : (
                            <img
                                src={storyImage}
                                alt="Proses Sangrai Biji Kopi di Alat Kopi Malang"
                                className="h-full w-full object-cover"
                            />
                        )}
                    </div>
                </div>

                {/* 1.5. Dedicated Cinematic Video Showcase */}
                {hasVideo &&
                    (videoPosition === 'section' ||
                        videoPosition === 'both') && (
                        <div className="space-y-4 sm:space-y-6">
                            <SectionHeading
                                align="center"
                                title={videoTitle}
                                subtitle={videoSubtitle}
                            />
                            <div className="group relative aspect-16/9 overflow-hidden rounded-2xl border border-brand-900/60 bg-brand-950 shadow-xl sm:aspect-21/9 sm:rounded-3xl">
                                {embedUrl ? (
                                    <iframe
                                        src={embedUrl}
                                        title={videoTitle}
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowFullScreen
                                        className="h-full w-full border-0"
                                    />
                                ) : (
                                    <>
                                        <video
                                            ref={videoRef}
                                            autoPlay
                                            loop
                                            muted={isVideoMuted}
                                            playsInline
                                            poster={videoPoster || undefined}
                                            className="h-full w-full object-cover"
                                            onPlay={() =>
                                                setIsVideoPlaying(true)
                                            }
                                            onPause={() =>
                                                setIsVideoPlaying(false)
                                            }
                                        >
                                            <source
                                                src={videoSource}
                                                type="video/mp4"
                                            />
                                            Browser Anda tidak mendukung
                                            pemutaran video.
                                        </video>
                                        <div className="pointer-events-none absolute inset-0 bg-gradient-to-t from-brand-950/70 via-transparent to-transparent" />
                                        <div className="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-end p-4 sm:p-6">
                                            <div className="pointer-events-auto flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    onClick={toggleVideoPlay}
                                                    aria-label={
                                                        isVideoPlaying
                                                            ? 'Jeda video'
                                                            : 'Putar video'
                                                    }
                                                    className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-brand-950/80 text-white shadow-md backdrop-blur-md transition-transform hover:bg-brand-900 active:scale-90 sm:h-10 sm:w-10"
                                                >
                                                    {isVideoPlaying ? (
                                                        <Pause className="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                                                    ) : (
                                                        <Play className="ml-0.5 h-3.5 w-3.5 sm:h-4 sm:w-4" />
                                                    )}
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={toggleVideoMute}
                                                    aria-label={
                                                        isVideoMuted
                                                            ? 'Bunyikan suara'
                                                            : 'Bisukan suara'
                                                    }
                                                    className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-brand-950/80 text-white shadow-md backdrop-blur-md transition-transform hover:bg-brand-900 active:scale-90 sm:h-10 sm:w-10"
                                                >
                                                    {isVideoMuted ? (
                                                        <VolumeX className="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                                                    ) : (
                                                        <Volume2 className="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                                                    )}
                                                </button>
                                            </div>
                                        </div>
                                    </>
                                )}
                            </div>
                        </div>
                    )}

                {/* 2. Values Grid */}
                <div className="space-y-6 sm:space-y-8">
                    <SectionHeading
                        align="center"
                        title={valuesTitle}
                        subtitle={valuesSubtitle}
                    />

                    <div className="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-3">
                        {pillars.map((pillar, idx) => (
                            <div
                                key={idx}
                                className="space-y-2 rounded-xl bg-sand-200/40 p-5 sm:space-y-3 sm:rounded-2xl sm:p-8"
                            >
                                <h3 className="text-base font-bold text-brand-950 sm:text-xl">
                                    {pillar.title}
                                </h3>
                                <p className="text-sm leading-relaxed text-brand-700 sm:text-base">
                                    {pillar.description}
                                </p>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
