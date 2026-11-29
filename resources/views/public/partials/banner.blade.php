@php
    $bannerImg = \App\Models\SiteSetting::imageUrlFor($settings['promo_banner_image'] ?? null);
    $bannerQuote = $settings['promo_banner_quote'] ?? '';
@endphp

@if($bannerImg || $bannerQuote)
    <section class="relative overflow-hidden border-b coastal-hairline bg-ocean-deep py-14 text-warm-white sm:py-20 lg:py-28">
        @if($bannerImg)
            <img
                src="{{ $bannerImg }}"
                alt="Suasana pesisir Pantai Selat Baru"
                class="absolute inset-0 h-full w-full object-cover object-center opacity-45"
                loading="lazy"
            >
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#09242f]/90 via-[#09242f]/75 to-[#09242f]/65" aria-hidden="true"></div>

        <div class="coastal-container relative z-10 max-w-5xl" data-reveal>
            <p class="text-[11px] font-semibold tracking-[0.26em] uppercase text-turquoise-bright">
                {{ $settings['promo_banner_eyebrow'] ?? 'CATATAN PESISIR' }}
            </p>
            <blockquote class="mt-3.5 font-editorial text-xl leading-[1.4] font-normal text-warm-white sm:mt-4 sm:text-3xl lg:text-4xl">
                "{{ $bannerQuote }}"
            </blockquote>
        </div>
    </section>
@endif
