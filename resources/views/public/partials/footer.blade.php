@php
    $siteName = $settings['site_name'] ?? 'Pantai Selat Baru';
    $footerBg = \App\Models\SiteSetting::imageUrlFor($settings['footer_background_image'] ?? null);
@endphp

<footer class="relative overflow-hidden border-t border-white/10 bg-ocean-deep text-warm-white">
    @if($footerBg)
        <div
            class="pointer-events-none absolute inset-0 bg-cover bg-center opacity-15"
            style="background-image: url('{{ $footerBg }}');"
            aria-hidden="true"
        ></div>
    @endif

    <div class="coastal-container relative z-10 py-12 sm:py-16">
        <div class="grid grid-cols-1 gap-8 border-b border-white/15 pb-10 sm:grid-cols-2 sm:gap-10 sm:pb-12 lg:grid-cols-12">
            <div class="sm:col-span-2 lg:col-span-5">
                <p class="font-editorial text-2xl font-medium text-warm-white sm:text-3xl">{{ $siteName }}</p>
                <p class="mt-1 text-[11px] tracking-[0.22em] uppercase text-turquoise-bright">
                    {{ $settings['site_tagline'] ?? 'Kabupaten Bengkalis, Riau' }}
                </p>
                <p class="mt-4 max-w-[44ch] text-sm leading-relaxed text-white/75">
                    {{ $settings['footer_description'] ?? '' }}
                </p>
            </div>

            <div class="sm:col-span-1 lg:col-span-2">
                <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/55">Navigasi</p>
                <ul class="mt-3.5 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-white/80 sm:mt-4 sm:grid-cols-1">
                    <li><a href="#beranda" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">Beranda</a></li>
                    <li><a href="#tentang" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">Tentang</a></li>
                    <li><a href="#destinasi" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">Destinasi</a></li>
                    <li><a href="#aktivitas" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">Aktivitas</a></li>
                    <li><a href="#umkm" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">UMKM Lokal</a></li>
                    <li><a href="#galeri" class="inline-block py-0.5 transition-colors hover:text-turquoise-bright">Galeri</a></li>
                </ul>
            </div>

            <div class="sm:col-span-1 lg:col-span-3">
                <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/55">Lokasi & Kontak</p>
                <ul class="mt-3.5 space-y-2.5 text-sm text-white/80 sm:mt-4">
                    @foreach($contacts->take(3) as $contact)
                        <li>
                            <span class="block text-[11px] uppercase tracking-wider text-white/50">{{ $contact->label }}</span>
                            <span class="block text-xs leading-relaxed break-words text-white/85">{{ $contact->value }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="sm:col-span-2 lg:col-span-2">
                <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-white/55">Tautan & Pengelola</p>
                <ul class="mt-3.5 space-y-2.5 text-sm text-white/80 sm:mt-4">
                    @forelse($socialLinks as $social)
                        <li>
                            <a
                                href="{{ $social->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 py-0.5 transition-colors hover:text-turquoise-bright"
                            >
                                <x-social-icon :name="$social->icon ?: $social->platform" class="h-4 w-4 shrink-0" />
                                <span class="truncate">{{ $social->platform }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="text-xs text-white/55">Saluran resmi dapat ditambahkan melalui panel admin.</li>
                    @endforelse
                    <li class="pt-2">
                        <a
                            href="{{ route('admin.login') }}"
                            class="inline-flex min-h-9 items-center gap-1.5 border border-white/25 px-3.5 py-2 text-xs font-medium text-white/90 transition-colors hover:border-turquoise-bright hover:text-turquoise-bright"
                        >
                            <span>Portal Admin</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-2 text-xs text-white/60 sm:flex-row sm:items-center sm:gap-4">
            <p>&copy; {{ date('Y') }} {{ $settings['footer_copyright'] ?? 'Pantai Selat Baru, Kabupaten Bengkalis.' }}</p>
            <p>Desa Selat Baru, Kecamatan Bantan, Kabupaten Bengkalis, Riau</p>
        </div>
    </div>
</footer>
