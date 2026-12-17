@extends('layouts.app')

@section('title', ($settings->company_name ?? 'CV. HD Mitra Jaya Abadi') . ' - Mitra Pengadaan & Solusi Kampus')
@section('description', $settings->tagline ?? 'Melayani kebutuhan percetakan, konveksi, pengadaan barang/jasa, dan sistem informasi bagi perguruan tinggi maupun instansi.')

@section('content')

@php
    $heroSection = $sections->get('hero');
    $aboutSection = $sections->get('about_intro');
    $servicesSection = $sections->get('services_intro');
    $portfolioSection = $sections->get('portfolio_intro');
    $partnersSection = $sections->get('partners_intro');
    $ctaSection = $sections->get('cta');
@endphp

{{-- ==========================================
     1. HERO SECTION (#beranda)
     (Balanced 50:50 Symmetry, Harmonious Proportions & Controlled Whitespace)
     ========================================== --}}
<section id="beranda" class="relative bg-white pt-6 sm:pt-8 lg:pt-10 pb-8 sm:pb-10 lg:pb-12">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 items-center">

            <!-- Left: Hero Headline & Action (6 cols - Balanced 50:50 Symmetry) -->
            @php
                $heroTitle = $heroSection?->title ?: 'Solusi Terpadu untuk Berbagai Kebutuhan';
                $heroSubtitle = $heroSection?->subtitle ?: 'Bervariasi, Berkualitas, Terpercaya, dan Amanah.';
                $heroDescription = $heroSection?->description ?: 'Dari pengembangan sistem informasi, konveksi, percetakan, serta pengadaan barang dan jasa lainnya, HD Mitra Jaya Abadi hadir sebagai mitra terpercaya untuk mendukung kebutuhan Anda, khususnya di lingkungan perguruan tinggi.';
                $heroDescriptionHtml = str_replace(
                    'HD Mitra Jaya Abadi',
                    '<strong class="text-[#0F172A] font-semibold">HD&nbsp;Mitra&nbsp;Jaya&nbsp;Abadi</strong>',
                    e($heroDescription)
                );
            @endphp
            <div class="lg:col-span-6">
                <h1 class="text-3xl sm:text-4xl lg:text-[2.65rem] xl:text-[2.9rem] 2xl:text-[3.15rem] font-bold text-[#0F172A] leading-[1.18] tracking-tight">
                    @if($heroTitle === 'Solusi Terpadu untuk Berbagai Kebutuhan')
                        <span class="relative inline-block text-[#2B3990] font-normal">
                            Solusi Terpadu
                            <!-- Hand-drawn style decorative SVG curved underline in Brand Crimson Red -->
                            <svg class="absolute -bottom-1.5 left-0 w-full h-2.5 text-[#E30613]" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none">
                                <path d="M3 9C60 2 140 2 197 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="text-[#0F172A] font-extrabold"> untuk</span><br>
                        <span class="text-[#0F172A] font-extrabold">Berbagai Kebutuhan</span>
                    @elseif(str_starts_with($heroTitle, 'Solusi Terpadu'))
                        <span class="relative inline-block text-[#2B3990] font-normal">
                            Solusi Terpadu
                            <svg class="absolute -bottom-1.5 left-0 w-full h-2.5 text-[#E30613]" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none">
                                <path d="M3 9C60 2 140 2 197 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="text-[#0F172A] font-extrabold">{{ substr($heroTitle, strlen('Solusi Terpadu')) }}</span>
                    @else
                        <span class="text-[#0F172A] font-extrabold">{{ $heroTitle }}</span>
                    @endif
                </h1>

                <p class="mt-3.5 sm:mt-4 text-xl sm:text-2xl lg:text-[1.45rem] xl:text-[1.65rem] font-bold text-[#0F172A] leading-snug tracking-tight">
                    {{ $heroSubtitle }}
                </p>

                <p class="mt-2.5 text-sm sm:text-base lg:text-[15.5px] text-slate-700 font-normal leading-relaxed max-w-xl">
                    {!! $heroDescriptionHtml !!}
                </p>

                <!-- Action Button: Soft Light Gray Pill with 4-square Grid Icon (Unified Slate Style) -->
                <div class="mt-6 sm:mt-7">
                    <a href="{{ $heroSection?->button_url ?: '#layanan' }}" class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-[#0F172A] hover:text-[#2B3990] font-medium text-xs sm:text-sm transition-all shadow-2xs group border border-slate-200/60">
                        <svg class="w-4 h-4 text-slate-600 group-hover:text-[#2B3990] transition-colors" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>{{ $heroSection?->button_label ?: 'Lihat Layanan Kami' }}</span>
                    </a>
                </div>
            </div>

            <!-- Right: 3-Slice Triptych Visual (6 cols - Balanced 50:50 Symmetry) -->
            <div class="lg:col-span-6">
                @if(! empty($heroSection?->image))
                    <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200/80 bg-slate-100 h-[290px] sm:h-[320px] lg:h-[340px] xl:h-[360px]">
                        <img src="{{ Storage::url($heroSection->image) }}" 
                             alt="{{ $heroTitle }}" 
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3.5 h-[290px] sm:h-[320px] lg:h-[340px] xl:h-[360px]">
                        <!-- Slice 1: Left 1/3 (Map Ijazah & Percetakan) -->
                        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200/80 bg-slate-100 group">
                            <img src="{{ asset('images/hero-4services.jpg') }}" 
                                 alt="Dokumentasi Layanan CV. HD Mitra Jaya Abadi - Bagian 1" 
                                 class="absolute inset-0 w-[300%] max-w-none h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 style="left: 0%;">
                        </div>

                        <!-- Slice 2: Middle 1/3 (Toga Wisuda & Cinderamata Plakat) -->
                        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200/80 bg-slate-100 group sm:-translate-y-2 transition-transform duration-300">
                            <img src="{{ asset('images/hero-4services.jpg') }}" 
                                 alt="Dokumentasi Layanan CV. HD Mitra Jaya Abadi - Bagian 2" 
                                 class="absolute inset-0 w-[300%] max-w-none h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 style="left: -100%;">
                        </div>

                        <!-- Slice 3: Right 1/3 (Tumbler & Laptop SIAKAD) -->
                        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200/80 bg-slate-100 group">
                            <img src="{{ asset('images/hero-4services.jpg') }}" 
                                 alt="Dokumentasi Layanan CV. HD Mitra Jaya Abadi - Bagian 3" 
                                 class="absolute inset-0 w-[300%] max-w-none h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 style="left: -200%;">
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- ==========================================
     2. TENTANG KAMI SECTION (#tentang-kami)
     (Flush Bounding Box, Matched Grid Gaps & Symmetric Cadence)
     ========================================== --}}
<section id="tentang-kami" class="pt-4 sm:pt-6 lg:pt-8 pb-14 lg:pb-16 bg-white">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">
        
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-12 items-center">

            <!-- Left: Asymmetric Photo Collage (Flush Bounding Box 340-360px matching Hero) -->
            <div class="hidden lg:block lg:col-span-6">
                @if(! empty($aboutSection?->image))
                    <div class="h-[290px] sm:h-[320px] lg:h-[340px] xl:h-[360px] rounded-2xl overflow-hidden shadow-xs border border-slate-200/80 bg-slate-100">
                        <img src="{{ Storage::url($aboutSection->image) }}" 
                             alt="{{ $aboutSection->title ?? 'Tentang CV. HD Mitra Jaya Abadi' }}" 
                             loading="lazy" 
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="h-[290px] sm:h-[320px] lg:h-[340px] xl:h-[360px] grid grid-cols-12 gap-2.5 sm:gap-3">
                        
                        <!-- Sub-col 1: Top Wide SIAKAD + Bottom 3 Micro-Thumbnails (7 cols) -->
                        <div class="col-span-7 flex flex-col gap-2.5 sm:gap-3 h-full">
                            <!-- Top wide photo: fills remaining height -->
                            <div class="flex-1 w-full rounded-2xl overflow-hidden shadow-xs border border-slate-200/80 bg-slate-900 group">
                                <img src="{{ asset('images/system-siakad.jpg') }}" 
                                     alt="Sistem Informasi Akademik (SIAKAD) &amp; Repository Kampus" 
                                     loading="lazy" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>

                            <!-- Bottom row: 3 micro-photos (fixed compact height) -->
                            <div class="grid grid-cols-3 gap-2 sm:gap-2.5 h-[70px] sm:h-[80px] lg:h-[85px] shrink-0">
                                <div class="h-full rounded-xl overflow-hidden shadow-2xs border border-slate-200/80 bg-slate-100">
                                    <img src="{{ asset('images/product-3-map.jpg') }}" 
                                         alt="Map Ijazah Foil Emas" 
                                         loading="lazy" 
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="h-full rounded-xl overflow-hidden shadow-2xs border border-slate-200/80 bg-slate-100">
                                    <img src="{{ asset('images/product-1-trophy.jpg') }}" 
                                         alt="Plakat Wisudawan" 
                                         loading="lazy" 
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="h-full rounded-xl overflow-hidden shadow-2xs border border-slate-200/80 bg-slate-100">
                                    <img src="{{ asset('images/product-4-tumbler.jpg') }}" 
                                         alt="Tumbler Custom" 
                                         loading="lazy" 
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            </div>
                        </div>

                        <!-- Sub-col 2: Tall Vertical Toga Wisuda (5 cols, 100% full height) -->
                        <div class="col-span-5 h-full">
                            <div class="h-full w-full rounded-2xl overflow-hidden shadow-xs border border-slate-200/80 bg-slate-100 group">
                                <img src="{{ asset('images/product-2-toga.jpg') }}" 
                                     alt="Konveksi Toga Wisuda &amp; Jas Almamater" 
                                     loading="lazy" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        </div>

                    </div>
                @endif
            </div>

            <!-- Right: Balanced Editorial Narrative (6 cols) -->
            @php
                $aboutTitle = $aboutSection?->title ?: 'Jasa Pengadaan di Perguruan Tinggi Yang Berkualitas di Kota Bandung.';
                $aboutRawDesc = $aboutSection?->description ?: "CV. HD MITRA JAYA ABADI merupakan perusahaan penyedia barang, jasa, dan solusi digital yang berfokus pada pemenuhan berbagai kebutuhan perguruan tinggi.\n\nBerbasis di Kota Bandung dan beroperasi sejak tahun 2021 dengan legalitas NIB 2008210031124, kami menghadirkan layanan pengembangan sistem informasi, konveksi, percetakan, serta pengadaan berbagai perlengkapan akademik dan operasional perguruan tinggi.\n\nKami berkomitmen memberikan produk berkualitas, pelayanan profesional, harga kompetitif, serta proses pengadaan yang transparan dan akuntabel, didukung kelengkapan administrasi dan dokumen perpajakan sesuai ketentuan.";
                $aboutParagraphs = array_values(array_filter(preg_split('/\R{2,}/', trim($aboutRawDesc)) ?: []));
                $nibValue = $settings->nib ?? '2008210031124';
            @endphp
            <div class="lg:col-span-6 flex flex-col justify-center">
                <h2 class="text-xl sm:text-2xl lg:text-[1.85rem] xl:text-[2rem] font-bold text-[#0F172A] leading-snug mb-3.5 tracking-tight">
                    {{ $aboutTitle }}
                </h2>

                <div class="space-y-3 text-xs sm:text-sm lg:text-[14px] xl:text-[15px] text-slate-700 leading-relaxed font-normal">
                    @foreach($aboutParagraphs as $paragraph)
                        @php
                            $formattedParagraph = str_replace(
                                ['CV. HD MITRA JAYA ABADI', '2008210031124'],
                                [
                                    '<strong class="text-[#0F172A] font-semibold">CV. HD MITRA JAYA ABADI</strong>',
                                    '<span class="font-medium text-[#0F172A]">' . e($nibValue) . '</span>',
                                ],
                                e($paragraph)
                            );
                        @endphp
                        <p>{!! $formattedParagraph !!}</p>
                    @endforeach
                </div>

                <!-- Action CTA: Profil Perusahaan PDF Link -->
                <div class="mt-5">
                    <a href="{{ $aboutSection?->button_url ?: 'https://hd-mjabadi.com/file/eprofil.pdf' }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2.5 px-5 py-2.5 sm:py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-[#0F172A] hover:text-[#2B3990] font-medium text-xs sm:text-sm transition-all shadow-2xs group border border-slate-200/70">
                        <svg class="w-4 h-4 text-[#E30613]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $aboutSection?->button_label ?: 'Unduh Profil Perusahaan' }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#2B3990] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- ==========================================
     3. LAYANAN KAMI (#layanan)
     (4 Columns Visual Grid - Driven by Admin Layanan)
     ========================================== --}}
<section id="layanan" class="py-12 sm:py-14 lg:py-16 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-[2.65rem] font-extrabold text-[#0F172A] tracking-tight leading-tight">
                {{ $servicesSection?->title ?: 'Layanan Kami' }}
            </h2>
            <p class="mt-2 sm:mt-2.5 text-sm sm:text-base lg:text-lg text-slate-700 font-medium leading-relaxed max-w-2xl mx-auto">
                {{ $servicesSection?->description ?: 'Solusi Terintegrasi untuk Mendukung Kebutuhan Akademik, Operasional, dan Transformasi Digital Perguruan Tinggi.' }}
            </p>
        </div>

        <!-- Services Visual Grid (Mobile-only horizontal carousel, Grid on sm/lg+) -->
        <div id="services-carousel"
             class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-1 pb-2 -mx-6 px-6 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden sm:mx-0 sm:px-0 sm:pt-0 sm:pb-0 sm:overflow-visible sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 lg:gap-6 items-stretch">
            @foreach($services as $service)
                <a href="{{ route('service.detail', $service->slug) }}"
                   class="service-carousel-card shrink-0 w-[84%] snap-start scroll-ml-6 sm:w-auto sm:shrink bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-[#2B3990] shadow-2xs hover:shadow-xl hover:shadow-[#2B3990]/5 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Photo Header -->
                        <div class="aspect-[16/10] {{ $service->slug === 'sistem-informasi' ? 'bg-slate-900' : 'bg-slate-100' }} overflow-hidden relative">
                            <img src="{{ $service->getCardThumbnailUrl() }}" 
                                 alt="{{ $service->name }}" 
                                 loading="lazy" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>

                        <!-- Card Body -->
                        <div class="p-5">
                            <h3 class="text-base sm:text-lg font-bold text-[#0F172A] group-hover:text-[#2B3990] transition-colors leading-snug">
                                {{ $service->name }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed mt-2 font-normal">
                                {{ $service->short_description }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#2B3990]">
                        <span>{{ $servicesSection?->button_label ?: 'Lihat Detail Layanan' }}</span>
                        <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($services->count() > 1)
            <!-- Mobile-Only Carousel Controls (Dots + Prev/Next) -->
            <div id="services-carousel-controls" class="mt-4 flex items-center justify-between gap-4 sm:hidden">
                <div id="services-carousel-dots" class="flex items-center gap-1.5" aria-label="Indikator Layanan">
                    @foreach($services as $index => $service)
                        <button type="button"
                                data-service-index="{{ $index }}"
                                aria-label="Layanan {{ $index + 1 }}: {{ $service->name }}"
                                class="service-carousel-dot transition-all duration-300 h-2 rounded-full {{ $index === 0 ? 'w-7 bg-[#2B3990]' : 'w-2 bg-slate-300' }}">
                        </button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            id="services-prev-btn"
                            class="w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#2B3990] hover:text-[#2B3990] flex items-center justify-center transition-all shadow-2xs disabled:opacity-35 disabled:cursor-not-allowed"
                            aria-label="Layanan Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button"
                            id="services-next-btn"
                            class="w-9 h-9 rounded-full border border-slate-200 bg-white text-slate-700 hover:border-[#2B3990] hover:text-[#2B3990] flex items-center justify-center transition-all shadow-2xs disabled:opacity-35 disabled:cursor-not-allowed"
                            aria-label="Layanan Berikutnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        @endif

    </div>
</section>

{{-- ==========================================
     4. PORTOFOLIO PROYEK (#portofolio)
     (Integrated Single-Page Filterable Gallery)
     ========================================== --}}
<section id="portofolio" class="py-16 lg:py-20 bg-white border-b border-[#E2E8F0]">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">

        <!-- Section Header with Integrated Top-Right Carousel Controls -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-12">
            <div>
                <h2 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-[#0F172A] tracking-tight leading-tight">
                    {{ $portfolioSection?->title ?: 'Portofolio Perusahaan' }}
                </h2>
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed mt-2.5 max-w-xl font-normal">
                    {{ $portfolioSection?->description ?: 'Bukti nyata pengalaman dan komitmen kami dalam menghadirkan produk, layanan, dan solusi terintegrasi untuk mendukung kebutuhan perguruan tinggi dan berbagai institusi.' }}
                </p>
            </div>
            @if($allPortfolios->isNotEmpty())
                <div class="flex items-center gap-3 shrink-0 self-start md:self-end">
                    <a href="{{ $portfolioSection?->button_url ?: route('portfolio') }}" class="btn-outline text-xs sm:text-sm px-4 sm:px-5 py-2.5 shrink-0">
                        <span>{{ $portfolioSection?->button_label ?: 'Lihat Seluruh Arsip' }} ({{ $allPortfolios->count() }} Proyek)</span>
                        <span>→</span>
                    </a>

                    <!-- Carousel Controls (Arrows + Counter, Tablet/Desktop only) -->
                    <div id="portfolio-carousel-controls" class="hidden sm:flex items-center gap-2 pl-3 border-l border-slate-200">
                        <button type="button" 
                                id="portfolio-prev-btn" 
                                class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#2B3990] text-slate-700 hover:text-[#2B3990] flex items-center justify-center transition-all shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
                                aria-label="Halaman Portofolio Sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <span id="portfolio-page-counter" class="text-xs font-semibold text-slate-600 font-mono min-w-[3.5rem] text-center">01 / 04</span>
                        <button type="button" 
                                id="portfolio-next-btn" 
                                class="w-10 h-10 rounded-full border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#2B3990] text-slate-700 hover:text-[#2B3990] flex items-center justify-center transition-all shadow-2xs disabled:opacity-30 disabled:cursor-not-allowed"
                                aria-label="Halaman Portofolio Berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        @if($allPortfolios->isEmpty())
            <div class="text-center py-12 sm:py-16 bg-[#F8FAFC] rounded-2xl border border-[#E2E8F0] px-6 max-w-xl mx-auto">
                <div class="w-12 h-12 rounded-full bg-white shadow-2xs flex items-center justify-center text-[#2B3990] mx-auto mb-3.5 border border-[#E2E8F0]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">Dokumentasi Portofolio Segera Hadir</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                    Saat ini kami sedang menyiapkan dokumentasi proyek terbaru untuk ditampilkan di halaman ini.
                </p>
            </div>
        @else
            <!-- Filter Buttons (Vanilla JS Filter - Driven by Admin Layanan) -->
            <div class="flex flex-wrap items-center gap-2 mb-10 pb-4 border-b border-[#E2E8F0]" role="tablist">
                <button type="button" 
                        data-filter="all" 
                        class="portfolio-filter-btn px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200 bg-[#2B3990] text-white shadow-2xs">
                    Semua Kategori ({{ $allPortfolios->count() }})
                </button>
                @foreach($services as $service)
                    <button type="button" 
                            data-filter="{{ $service->slug }}" 
                            class="portfolio-filter-btn px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200 bg-white text-[#334155] border border-slate-200 hover:border-[#2B3990] hover:text-[#2B3990]">
                        {{ $service->name }}
                    </button>
                @endforeach
            </div>

            <!-- Portfolio Cards Grid (Tablet/Desktop) -->
            <div id="portfolio-grid" class="hidden sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($allPortfolios as $item)
                @php
                    $categorySlug = $item->service?->slug ?? 'umum';
                    $fallbackImage = match($categorySlug) {
                        'percetakan' => asset('images/product-3-map.jpg'),
                        'konveksi' => asset('images/product-2-toga.jpg'),
                        'pengadaan-barang-jasa-lainnya' => asset('images/product-1-trophy.jpg'),
                        'sistem-informasi' => asset('images/2_pro.jpg'),
                        default => asset('images/product-1-trophy.jpg')
                    };
                    $imageUrl = $item->cover_image ? Storage::url($item->cover_image) : $fallbackImage;
                @endphp

                <div class="portfolio-item-card shrink-0 w-[84%] snap-start scroll-ml-6 sm:w-auto sm:shrink bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] hover:border-[#2B3990] transition-all duration-200 shadow-2xs hover:shadow-md flex flex-col group"
                     data-category="{{ $categorySlug }}">
                    
                    <!-- Cover Image -->
                    <div class="aspect-[16/10] bg-[#F8FAFC] overflow-hidden relative border-b border-[#E2E8F0]">
                        <img src="{{ $imageUrl }}" 
                             alt="{{ $item->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        @if($item->service)
                            <span class="absolute top-3.5 left-3.5 bg-white/95 backdrop-blur-xs px-2.5 py-1 rounded-md text-xs font-bold text-[#2B3990] border border-[#E2E8F0] shadow-2xs">
                                {{ $item->service->name }}
                            </span>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            @if($item->client_name)
                                <div class="text-xs font-semibold text-[#475569] mb-2 flex items-center gap-1.5 uppercase tracking-wider">
                                    <svg class="w-3.5 h-3.5 text-[#2B3990] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span class="truncate">{{ $item->client_name }}</span>
                                </div>
                            @endif

                            <h3 class="font-bold text-[#0F172A] text-base sm:text-lg group-hover:text-[#2B3990] transition-colors leading-snug">
                                {{ $item->title }}
                            </h3>

                            @if($item->excerpt)
                                <p class="text-xs sm:text-sm text-[#334155] mt-2 line-clamp-2 leading-relaxed">
                                    {{ $item->excerpt }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 pt-4 border-t border-[#F8FAFC] flex items-center justify-between text-xs font-semibold text-[#2B3990]">
                            <a href="{{ route('portfolio.detail', $item->slug) }}" class="inline-flex items-center gap-1 hover:underline">
                                <span>Lihat Rincian Dokumentasi</span>
                                <span class="group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                            @if($item->project_date)
                                <span class="text-slate-400 font-mono text-[11px]">{{ date('Y', strtotime($item->project_date)) }}</span>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Mobile-Only 2-Row Portfolio Carousels -->
        <div id="portfolio-mobile-carousels" class="space-y-6 sm:hidden">
            <div id="portfolio-mobile-track-1"
                 class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-1 pb-2 -mx-6 px-6 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden items-stretch"></div>

            <div id="portfolio-mobile-track-2"
                 class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-1 pb-2 -mx-6 px-6 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden items-stretch"></div>
        </div>

            <!-- Bottom Pagination Dots Indicator (Tablet/Desktop only) -->
            <div id="portfolio-pagination" class="mt-10 hidden sm:flex items-center justify-center gap-2"></div>
        @endif

    </div>
</section>

{{-- ==========================================
     5. MITRA & REKANAN KAMPUS (#mitra)
     ========================================== --}}
<section id="mitra" class="py-12 sm:py-14 bg-white border-b border-[#E2E8F0]">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">
        
        <div class="text-center max-w-3xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight">
                {{ $partnersSection?->title ?: 'Klien & Mitra Kami' }}
            </h2>
            <p class="text-xs sm:text-sm lg:text-[15px] text-[#334155] mt-3 leading-relaxed font-normal">
                {{ $partnersSection?->description ?: 'Dipercaya oleh berbagai perguruan tinggi dan institusi dalam memenuhi kebutuhan akademik dan operasional. Kami berkomitmen membangun hubungan profesional yang berlandaskan kualitas, kepercayaan, dan kepuasan pelanggan.' }}
            </p>
        </div>

        @if($partners->isEmpty())
            <div class="text-center py-12 sm:py-16 bg-[#F8FAFC] rounded-2xl border border-[#E2E8F0] px-6 max-w-xl mx-auto">
                <div class="w-12 h-12 rounded-full bg-white shadow-2xs flex items-center justify-center text-[#2B3990] mx-auto mb-3.5 border border-[#E2E8F0]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">Daftar Klien &amp; Mitra Segera Hadir</h3>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                    Saat ini kami sedang memperbarui daftar institusi dan mitra kerja sama yang akan ditampilkan di halaman ini.
                </p>
            </div>
        @else
            @php
                $visiblePartners = $partners->take(18);
                $mobilePartnerLayoutClass = $visiblePartners->count() > 4
                    ? 'grid grid-flow-col grid-rows-2 auto-cols-[46%] overflow-x-auto snap-x snap-mandatory gap-3.5 pt-2 pb-3 -mx-6 px-6 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden'
                    : 'grid grid-cols-2 gap-3.5 pt-1 pb-2';
            @endphp
            <div id="partners-carousel"
                 class="{{ $mobilePartnerLayoutClass }} sm:mx-0 sm:px-0 sm:pt-1 sm:pb-2 sm:overflow-visible sm:flex sm:flex-wrap sm:justify-center sm:gap-4">
                @foreach($visiblePartners as $partner)
                    <div class="snap-start scroll-ml-6 sm:w-[calc((100%-2rem)/3)] lg:w-[calc((100%-5rem)/6)] bg-white rounded-2xl p-3 sm:p-4 flex flex-col items-center justify-between text-center transition-transform duration-300 hover:scale-[1.04] hover:-translate-y-0.5">
                        @if($partner->logo)
                            <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3">
                                <img src="{{ Storage::url($partner->logo) }}"
                                     alt="{{ $partner->name }}"
                                     loading="lazy"
                                     class="max-h-full max-w-[85%] w-auto h-full object-contain">
                            </div>
                        @else
                            <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#EBF3FE] text-[#2B3990] font-bold flex items-center justify-center text-base sm:text-lg">
                                    {{ strtoupper(substr($partner->name, 0, 2)) }}
                                </div>
                            </div>
                        @endif
                        <span class="text-xs font-semibold text-[#0F172A] leading-snug line-clamp-2 min-h-[2rem] flex items-center justify-center">{{ $partner->name }}</span>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

{{-- ==========================================
     6. HUBUNGI KAMI (#kontak)
     ========================================== --}}
<section id="kontak" class="py-14 sm:py-16 lg:py-20 bg-[#F8FAFC] border-b border-[#E2E8F0]">
    <div class="max-w-7xl 2xl:max-w-[1380px] mx-auto px-6 sm:px-8 lg:px-10 xl:px-12">

        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0F172A] tracking-tight leading-tight">
                {{ $ctaSection?->title ?: 'Wujudkan Kebutuhan Institusi Anda Bersama Kami' }}
            </h2>
            <p class="text-xs sm:text-sm lg:text-base text-slate-700 mt-3 font-normal leading-relaxed max-w-2xl mx-auto">
                {{ $ctaSection?->description ?: 'Konsultasikan kebutuhan percetakan, konveksi, pengadaan barang dan jasa, serta pengembangan sistem informasi bersama tim kami. Kami siap memberikan solusi yang tepat, berkualitas, dan sesuai dengan kebutuhan institusi Anda.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            
            {{-- Left: Informasi & Kontak Perusahaan (6 cols) --}}
            <div class="lg:col-span-6 flex flex-col">
                <div class="bg-white border border-slate-200/90 rounded-2xl sm:rounded-3xl shadow-2xs h-full flex flex-col justify-between overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="border-b border-slate-100 pb-4 mb-5">
                            <h3 class="text-lg sm:text-xl font-bold text-[#0F172A]">
                                {{ $ctaSection?->subtitle ?: 'Informasi & Kontak Perusahaan' }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-slate-700 mt-1">
                                Pusat Layanan, Konsultasi, Administrasi, dan Operasional {{ strtoupper($settings->company_name ?? 'CV. HD MITRA JAYA ABADI') }}
                            </p>
                        </div>

                        <div class="space-y-4">
                            <!-- Alamat -->
                            <div class="flex items-start gap-3.5">
                                <div class="w-9 h-9 rounded-xl bg-[#2B3990]/5 text-[#2B3990] border border-[#2B3990]/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider">Alamat Kantor &amp; Workshop</span>
                                    <p class="text-xs sm:text-sm text-slate-700 mt-0.5 leading-relaxed">
                                        {{ $settings->address ?? 'Jl. Kadipaten I No. 1B, Antapani Kidul, Kec. Antapani, Kota Bandung, Jawa Barat 40291' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Legalitas -->
                            <div class="flex items-start gap-3.5 pt-3.5 border-t border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-[#2B3990]/5 text-[#2B3990] border border-[#2B3990]/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider">Legalitas Perusahaan</span>
                                    <p class="text-xs sm:text-sm text-slate-700 mt-0.5 leading-relaxed">
                                        NIB: <span class="font-mono font-semibold text-slate-800">{{ $settings->nib ?? '2008210031124' }}</span> · {{ $settings->notary_deed ?? 'Akta Notaris Tina Martina, S.H., M.Kn.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-start gap-3.5 pt-3.5 border-t border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-[#2B3990]/5 text-[#2B3990] border border-[#2B3990]/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider">Email Resmi</span>
                                    <a href="mailto:{{ $settings->email ?? 'hdmjabadi@gmail.com' }}" class="text-xs sm:text-sm text-[#2B3990] hover:underline font-medium mt-0.5 block">
                                        {{ $settings->email ?? 'hdmjabadi@gmail.com' }}
                                    </a>
                                </div>
                            </div>

                            <!-- Jam Operasional -->
                            <div class="flex items-start gap-3.5 pt-3.5 border-t border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-[#2B3990]/5 text-[#2B3990] border border-[#2B3990]/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider">Jam Operasional Layanan</span>
                                    <p class="text-xs sm:text-sm text-slate-700 mt-0.5">Senin – Sabtu: 08.00 – 17.00 WIB</p>
                                </div>
                            </div>

                            <!-- Telepon & WhatsApp -->
                            <div class="flex items-start gap-3.5 pt-3.5 border-t border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-[#2B3990]/5 text-[#2B3990] border border-[#2B3990]/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-bold text-[#0F172A] uppercase tracking-wider">Telepon &amp; WhatsApp</span>
                                    <p class="text-xs sm:text-sm text-slate-800 font-medium mt-0.5">{{ $settings->whatsapp ?? '081220005260' }}</p>
                                </div>
                            </div>

                            <!-- CTA Konsultasi via WhatsApp -->
                            <div class="pt-4 border-t border-slate-100">
                                @php
                                    $contactWa = $settings->whatsapp ?? '081220005260';
                                    $contactWaClean = preg_replace('/[^0-9]/', '', $contactWa);
                                    if (str_starts_with($contactWaClean, '0')) {
                                        $contactWaClean = '62' . substr($contactWaClean, 1);
                                    }
                                    $contactWaUrl = "https://wa.me/{$contactWaClean}?text=" . urlencode("Halo CV. HD Mitra Jaya Abadi, saya ingin berkonsultasi terkait kebutuhan institusi kami.");
                                @endphp
                                <a href="{{ $contactWaUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-xl bg-[#2B3990] hover:bg-[#1E2870] text-white font-semibold text-xs sm:text-sm shadow-xs hover:shadow transition-all duration-200 group">
                                    <svg class="w-5 h-5 text-[#25D366] shrink-0 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.453 3.484 1.328 5l-1.39 5.078 5.203-1.359c1.469.797 3.125 1.219 4.828 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.453 1.344-2 1.422-.516.078-1.156.109-1.859-.109-.438-.141-.984-.328-1.703-.641-3-1.297-4.953-4.328-5.109-4.531-.156-.203-1.219-1.625-1.219-3.094 0-1.469.766-2.188 1.047-2.484.266-.297.594-.375.797-.375.203 0 .391 0 .563.016.188.016.438-.078.688.531.266.641.891 2.172.969 2.328.078.156.125.344.016.547-.109.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.328.328-.141.656.188.328.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.625 1.609.328.156.516.141.703-.078.188-.219.813-.953 1.031-1.281.219-.328.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.359.078.125.078.734-.172 1.438z"/>
                                    </svg>
                                    <span>{{ $ctaSection?->button_label ?: 'Konsultasi via WhatsApp' }}</span>
                                    <span class="text-white/80 group-hover:translate-x-1 transition-transform">→</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Left Card Footer Status -->
                    <div class="px-6 py-4 sm:p-5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-between text-xs text-slate-600 shrink-0">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                            <span class="font-medium text-slate-700">Layanan Aktif Hari Kerja</span>
                        </span>
                        <span class="font-medium text-slate-600">Bandung, Jawa Barat</span>
                    </div>
                </div>
            </div>

            {{-- Right: Google Maps Card (6 cols) --}}
            <div class="lg:col-span-6 flex flex-col">
                <div class="bg-white border border-slate-200/90 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xs h-full flex flex-col justify-between">
                    @if(!empty($settings->google_maps_url))
                        <div class="flex-1 min-h-[320px] sm:min-h-[360px] w-full">
                            <iframe src="{{ $settings->google_maps_url }}" 
                                    class="w-full h-full border-0 min-h-[320px] sm:min-h-[360px]" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="Peta Lokasi Kantor CV. HD Mitra Jaya Abadi"></iframe>
                        </div>
                    @endif
                    <div class="p-4 sm:p-5 text-center bg-white border-t border-slate-100 shrink-0">
                        <a href="https://maps.google.com/?q={{ urlencode($settings->address ?? 'Jl. Kadipaten 1 No. 1B Bandung') }}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="text-xs sm:text-sm font-semibold text-[#2B3990] hover:underline inline-flex items-center gap-1.5 transition-colors">
                            <span>Buka di Aplikasi Google Maps</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

{{-- ==========================================
     Vanilla JS: Carousels & Dynamic Category Filtering
     ========================================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const MOBILE_BREAKPOINT = 640;

        function createSnapCarousel({ track, dotsContainer, prevBtn, nextBtn, controlsContainer = null, dotLabelPrefix = 'Slide' }) {
            if (!track) {
                return null;
            }

            let cards = [];
            let dots = [];
            let activeIndex = 0;
            let scrollTicking = false;

            function getActiveDotWidthClass() {
                return cards.length > 6 ? 'w-5' : 'w-7';
            }

            function getInactiveDotWidthClass() {
                return cards.length > 6 ? 'w-1.5' : 'w-2';
            }

            function updateControls(index) {
                activeIndex = Math.max(0, Math.min(Math.max(0, cards.length - 1), index));
                const activeWidth = getActiveDotWidthClass();
                const inactiveWidth = getInactiveDotWidthClass();

                dots.forEach((dot, i) => {
                    const isActive = i === activeIndex;
                    dot.classList.remove('w-7', 'w-5', 'w-2', 'w-1.5', 'bg-[#2B3990]', 'bg-slate-300');
                    dot.classList.add(isActive ? activeWidth : inactiveWidth, isActive ? 'bg-[#2B3990]' : 'bg-slate-300');
                });

                if (prevBtn) {
                    prevBtn.disabled = activeIndex === 0 || cards.length <= 1;
                }
                if (nextBtn) {
                    nextBtn.disabled = activeIndex >= cards.length - 1 || cards.length <= 1;
                }
                if (controlsContainer) {
                    controlsContainer.style.display = cards.length > 1 ? 'flex' : 'none';
                }
            }

            function scrollToIndex(index) {
                const targetIndex = Math.max(0, Math.min(cards.length - 1, index));
                const targetCard = cards[targetIndex];
                if (!targetCard) {
                    return;
                }

                const trackPaddingLeft = parseFloat(getComputedStyle(track).paddingLeft) || 0;
                track.scrollTo({
                    left: Math.max(0, targetCard.offsetLeft - track.offsetLeft - trackPaddingLeft),
                    behavior: 'smooth',
                });
                updateControls(targetIndex);
            }

            function syncDots(newCards) {
                cards = newCards;
                if (!dotsContainer) {
                    updateControls(0);
                    return;
                }

                const existingDots = Array.from(dotsContainer.children);
                if (existingDots.length !== cards.length) {
                    dotsContainer.innerHTML = '';
                    const inactiveWidth = getInactiveDotWidthClass();
                    cards.forEach((_, i) => {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.setAttribute('aria-label', `${dotLabelPrefix} ${i + 1}`);
                        dot.className = `transition-all duration-300 h-2 rounded-full ${inactiveWidth} bg-slate-300`;
                        dotsContainer.appendChild(dot);
                    });
                }

                dots = Array.from(dotsContainer.children);
                dots.forEach((dot, i) => {
                    dot.onclick = () => scrollToIndex(i);
                });

                updateControls(0);
            }

            track.addEventListener('scroll', function() {
                if (scrollTicking || cards.length <= 1) {
                    return;
                }
                scrollTicking = true;
                window.requestAnimationFrame(() => {
                    const trackPaddingLeft = parseFloat(getComputedStyle(track).paddingLeft) || 0;
                    const currentLeft = track.scrollLeft + track.offsetLeft + trackPaddingLeft;
                    let nearestIndex = 0;
                    let smallestDiff = Infinity;

                    cards.forEach((card, i) => {
                        const diff = Math.abs(card.offsetLeft - currentLeft);
                        if (diff < smallestDiff) {
                            smallestDiff = diff;
                            nearestIndex = i;
                        }
                    });

                    updateControls(nearestIndex);
                    scrollTicking = false;
                });
            }, { passive: true });

            if (prevBtn) {
                prevBtn.addEventListener('click', () => scrollToIndex(activeIndex - 1));
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', () => scrollToIndex(activeIndex + 1));
            }

            return {
                setCards(newCards, resetScroll = false) {
                    if (resetScroll) {
                        track.scrollLeft = 0;
                    }
                    syncDots(newCards);
                },
            };
        }

        const filterBtns = document.querySelectorAll('.portfolio-filter-btn');
        const portfolioGrid = document.getElementById('portfolio-grid');
        const allCards = Array.from(document.querySelectorAll('.portfolio-item-card'));
        allCards.forEach((card, index) => {
            card.dataset.originalIndex = String(index);
        });

        const prevBtn = document.getElementById('portfolio-prev-btn');
        const nextBtn = document.getElementById('portfolio-next-btn');
        const paginationContainer = document.getElementById('portfolio-pagination');
        const pageCounter = document.getElementById('portfolio-page-counter');
        const carouselControls = document.getElementById('portfolio-carousel-controls');

        const mobileTrack1 = document.getElementById('portfolio-mobile-track-1');
        const mobileTrack2 = document.getElementById('portfolio-mobile-track-2');

        const ITEMS_PER_PAGE = 6;
        let currentFilter = 'all';
        let currentPage = 0;
        let lastIsMobile = null;

        function getFilteredCards() {
            if (currentFilter === 'all') {
                return allCards;
            }
            return allCards.filter(card => card.getAttribute('data-category') === currentFilter);
        }

        function renderMobileCarousels(filtered) {
            if (!mobileTrack1 || !mobileTrack2) {
                return;
            }

            allCards.forEach(card => {
                card.style.display = 'none';
                if (portfolioGrid && card.parentElement !== portfolioGrid) {
                    portfolioGrid.appendChild(card);
                }
            });

            let row1Count = 0;
            let row2Count = 0;

            filtered.forEach((card, index) => {
                card.style.display = 'flex';
                if (index % 2 === 0) {
                    row1Count++;
                    mobileTrack1.appendChild(card);
                } else {
                    row2Count++;
                    mobileTrack2.appendChild(card);
                }
            });

            mobileTrack1.style.display = row1Count > 0 ? 'flex' : 'none';
            mobileTrack2.style.display = row2Count > 0 ? 'flex' : 'none';
            mobileTrack1.scrollLeft = 0;
            mobileTrack2.scrollLeft = 0;
        }

        function renderDesktopGrid(filtered) {
            if (portfolioGrid) {
                allCards.forEach(card => {
                    if (card.parentElement !== portfolioGrid) {
                        portfolioGrid.appendChild(card);
                    }
                });
            }

            const totalPages = Math.ceil(filtered.length / ITEMS_PER_PAGE) || 1;

            if (currentPage >= totalPages) {
                currentPage = Math.max(0, totalPages - 1);
            }

            const startIndex = currentPage * ITEMS_PER_PAGE;
            const endIndex = startIndex + ITEMS_PER_PAGE;

            allCards.forEach(card => {
                card.style.display = 'none';
            });

            filtered.slice(startIndex, endIndex).forEach(card => {
                card.style.display = 'flex';
            });

            if (prevBtn && nextBtn) {
                prevBtn.disabled = (currentPage === 0);
                nextBtn.disabled = (currentPage >= totalPages - 1);

                if (carouselControls) {
                    carouselControls.classList.toggle('sm:hidden', totalPages <= 1);
                    carouselControls.classList.toggle('sm:flex', totalPages > 1);
                }
            }

            if (pageCounter) {
                pageCounter.textContent = `${String(currentPage + 1).padStart(2, '0')} / ${String(totalPages).padStart(2, '0')}`;
            }

            if (paginationContainer) {
                if (totalPages <= 1) {
                    paginationContainer.innerHTML = '';
                } else {
                    let dotsHtml = '';
                    for (let i = 0; i < totalPages; i++) {
                        const isActive = (i === currentPage);
                        dotsHtml += `
                            <button type="button" 
                                    data-page="${i}" 
                                    aria-label="Halaman Portofolio ${i + 1}"
                                    class="portfolio-dot transition-all duration-300 h-2.5 rounded-full ${isActive ? 'w-8 bg-[#2B3990]' : 'w-2.5 bg-slate-200 hover:bg-slate-300'}">
                            </button>
                        `;
                    }
                    paginationContainer.innerHTML = dotsHtml;

                    paginationContainer.querySelectorAll('.portfolio-dot').forEach(dot => {
                        dot.addEventListener('click', function() {
                            const targetPage = parseInt(this.getAttribute('data-page'), 10);
                            if (targetPage !== currentPage) {
                                currentPage = targetPage;
                                renderPage();
                                scrollToGrid();
                            }
                        });
                    });
                }
            }
        }

        function renderPage() {
            const filtered = getFilteredCards();
            const isMobile = window.innerWidth < MOBILE_BREAKPOINT;
            lastIsMobile = isMobile;

            if (isMobile) {
                renderMobileCarousels(filtered);
            } else {
                renderDesktopGrid(filtered);
            }
        }

        function scrollToGrid() {
            if (portfolioGrid) {
                const rect = portfolioGrid.getBoundingClientRect();
                if (rect.top < 0) {
                    portfolioGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                if (currentPage > 0) {
                    currentPage--;
                    renderPage();
                    scrollToGrid();
                }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                const filtered = getFilteredCards();
                const totalPages = Math.ceil(filtered.length / ITEMS_PER_PAGE);
                if (currentPage < totalPages - 1) {
                    currentPage++;
                    renderPage();
                    scrollToGrid();
                }
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                currentFilter = this.getAttribute('data-filter');
                currentPage = 0;

                filterBtns.forEach(b => {
                    b.classList.remove('bg-[#2B3990]', 'text-white');
                    b.classList.add('bg-white', 'text-[#334155]', 'border-slate-200');
                });
                this.classList.add('bg-[#2B3990]', 'text-white');
                this.classList.remove('bg-white', 'text-[#334155]', 'border-slate-200');

                renderPage();
            });
        });

        window.addEventListener('resize', function() {
            const isMobile = window.innerWidth < MOBILE_BREAKPOINT;
            if (isMobile !== lastIsMobile) {
                renderPage();
            }
        });

        renderPage();

        // Mobile-only Services Carousel controls & active dot sync
        const servicesCarousel = createSnapCarousel({
            track: document.getElementById('services-carousel'),
            dotsContainer: document.getElementById('services-carousel-dots'),
            prevBtn: document.getElementById('services-prev-btn'),
            nextBtn: document.getElementById('services-next-btn'),
            controlsContainer: document.getElementById('services-carousel-controls'),
            dotLabelPrefix: 'Layanan',
        });
        servicesCarousel?.setCards(Array.from(document.querySelectorAll('.service-carousel-card')));
    });
</script>

@endsection
