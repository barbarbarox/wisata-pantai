@php
    $siteName = $settings['site_name'] ?? 'Pantai Selat Baru';
    $siteLogo = \App\Models\SiteSetting::imageUrlFor($settings['site_logo'] ?? null);
    $navLinks = [
        ['label' => 'Home', 'href' => '#beranda'],
        ['label' => 'Tentang', 'href' => '#tentang'],
        ['label' => 'Destinasi', 'href' => '#destinasi'],
        ['label' => 'Aktivitas', 'href' => '#aktivitas'],
        ['label' => 'UMKM', 'href' => '#umkm'],
        ['label' => 'Galeri', 'href' => '#galeri'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];
@endphp

<header
    data-site-header
    class="fixed inset-x-0 top-0 z-40 border-b border-white/15 bg-gradient-to-b from-[#081c24]/75 to-transparent text-white transition-all duration-300 [&.is-scrolled]:border-charcoal/12 [&.is-scrolled]:bg-warm-white/95 [&.is-scrolled]:bg-none [&.is-scrolled]:text-charcoal [&.is-scrolled]:backdrop-blur-md dark:[&.is-scrolled]:border-white/12 dark:[&.is-scrolled]:bg-[#10171a]/95 dark:[&.is-scrolled]:text-[#f0ece3]"
>
    <div class="coastal-container flex h-16 items-center justify-between gap-3 sm:h-18">
        <a href="#beranda" class="group flex min-w-0 items-center gap-2.5 focus:outline-none sm:gap-3">
            @if($siteLogo)
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-9 w-9 shrink-0 object-contain">
            @else
                <span class="flex h-9 w-9 shrink-0 items-center justify-center border border-current/25 transition-colors group-hover:border-turquoise-bright">
                    <svg viewBox="0 0 28 28" fill="none" class="h-5 w-5" aria-hidden="true">
                        <path d="M3 16c3.5-2.5 6.5-2.5 10 0s6.5 2.5 12 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                        <path d="M5 20.5c3-1.8 5.5-1.8 8.5 0s5.5 1.8 9.5 0" stroke="currentColor" stroke-width="1.3" opacity="0.7" stroke-linecap="square"/>
                        <circle cx="19" cy="8.5" r="2.2" stroke="currentColor" stroke-width="1.4"/>
                    </svg>
                </span>
            @endif
            <div class="min-w-0 leading-tight">
                <span class="block truncate font-editorial text-base font-medium tracking-tight sm:text-xl">{{ $siteName }}</span>
                <span class="block truncate text-[10px] font-medium tracking-[0.2em] uppercase opacity-75">Bengkalis, Riau</span>
            </div>
        </a>

        <nav class="hidden items-center gap-6 lg:flex xl:gap-8" aria-label="Navigasi Utama">
            @foreach($navLinks as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="relative py-1 text-[13px] font-medium tracking-wide opacity-85 transition-opacity hover:opacity-100 after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-current after:transition-transform after:duration-300 hover:after:scale-x-100"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <button
                type="button"
                data-theme-toggle
                aria-label="Ganti Tema Terang atau Gelap"
                aria-pressed="false"
                class="inline-flex h-10 w-10 items-center justify-center border border-current/25 transition-colors hover:bg-current/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-turquoise"
            >
                <i data-lucide="moon" class="h-4 w-4 dark:hidden" aria-hidden="true"></i>
                <i data-lucide="sun" class="hidden h-4 w-4 dark:block" aria-hidden="true"></i>
            </button>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka Menu Navigasi"
                class="inline-flex h-10 w-10 items-center justify-center border border-current/25 transition-colors hover:bg-current/10 lg:hidden"
            >
                <i data-lucide="menu" class="h-4 w-4" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<div
    id="mobile-nav-drawer"
    data-mobile-menu
    class="fixed inset-0 z-50 hidden bg-charcoal/60 opacity-0 backdrop-blur-xs transition-opacity duration-300 lg:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="Menu Navigasi Mobile"
>
    <div class="absolute inset-0" data-mobile-menu-close></div>
    <div
        data-mobile-menu-panel
        class="relative ml-auto flex h-full w-[min(86vw,20rem)] translate-x-full flex-col justify-between overflow-y-auto overscroll-contain border-l border-charcoal/15 bg-warm-white p-5 text-charcoal transition-transform duration-300 dark:border-white/15 dark:bg-[#121a1e] dark:text-[#f0ece3] sm:p-7"
    >
        <div>
            <div class="flex items-center justify-between gap-3 border-b coastal-hairline pb-4">
                <div class="min-w-0">
                    <p class="truncate font-editorial text-lg font-medium sm:text-xl">{{ $siteName }}</p>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-charcoal-soft dark:text-white/60">Navigasi</p>
                </div>
                <button
                    type="button"
                    data-mobile-menu-close
                    aria-label="Tutup Menu"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center border coastal-hairline hover:bg-sand dark:hover:bg-white/10"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <nav class="mt-4 flex flex-col divide-y coastal-hairline" aria-label="Menu Mobile">
                @foreach($navLinks as $idx => $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="flex min-h-11 items-center justify-between py-3 text-sm font-medium tracking-wide transition-colors hover:text-ocean dark:hover:text-turquoise-bright"
                    >
                        <span>{{ $link['label'] }}</span>
                        <span class="font-mono text-xs opacity-45">0{{ $idx + 1 }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="mt-6 border-t coastal-hairline pt-4 text-xs text-charcoal-soft dark:text-white/65">
            <p class="font-medium text-charcoal dark:text-white">Desa Selat Baru, Kec. Bantan</p>
            <p class="mt-1">Kabupaten Bengkalis, Provinsi Riau</p>
        </div>
    </div>
</div>
