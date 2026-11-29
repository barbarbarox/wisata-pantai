@php
    $aboutPrimary = \App\Models\SiteSetting::imageUrlFor($settings['about_image'] ?? null);
    $aboutSecondary = \App\Models\SiteSetting::imageUrlFor($settings['about_secondary_image'] ?? null);
    $paragraphs = array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $settings['about_description'] ?? '') ?: []));
@endphp

<section id="tentang" class="border-b coastal-hairline bg-warm-white py-14 dark:bg-[#10171a] sm:py-20 lg:py-28">
    <div class="coastal-container">
        <div class="grid grid-cols-12 items-start gap-8 sm:gap-10 lg:gap-14">
            <div class="col-span-12 lg:col-span-5" data-reveal>
                <p class="text-[11px] font-semibold tracking-[0.24em] uppercase text-muted-green dark:text-turquoise-bright">
                    {{ $settings['about_eyebrow'] ?? 'MENGENAL KAWASAN' }}
                </p>
                <h2 class="mt-2.5 font-editorial text-2xl leading-[1.15] font-medium tracking-tight text-ocean-deep dark:text-warm-white sm:mt-3 sm:text-4xl lg:text-[2.65rem]">
                    {{ $settings['about_title'] ?? 'Pantai Landai di Tepian Selat Malaka' }}
                </h2>

                <div class="mt-5 space-y-4 text-sm leading-[1.75] text-charcoal-soft dark:text-[#c7cfd0] sm:mt-7 sm:text-[15px]">
                    @foreach($paragraphs as $paragraph)
                        <p class="max-w-[60ch]">{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if(!empty($settings['about_note']))
                    <div class="mt-6 border-t border-l-2 border-t-charcoal/12 border-l-turquoise bg-sand/55 p-4 dark:border-t-white/12 dark:bg-[#162024] sm:mt-8 sm:p-5">
                        <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-ocean dark:text-turquoise-bright">Konteks Geografis</p>
                        <p class="mt-2 text-xs leading-relaxed text-charcoal dark:text-[#dce2e3] sm:text-sm">
                            {{ $settings['about_note'] }}
                        </p>
                    </div>
                @endif
            </div>

            <div class="col-span-12 lg:col-span-7" data-reveal>
                <div class="space-y-5 sm:space-y-6">
                    @if($aboutPrimary)
                        <figure class="border coastal-hairline bg-sand p-2 dark:bg-[#162024]">
                            <div class="aspect-[16/10] overflow-hidden">
                                <img
                                    src="{{ $aboutPrimary }}"
                                    alt="Pemandangan pesisir Pantai Selat Baru dari udara"
                                    class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.02]"
                                    loading="lazy"
                                >
                            </div>
                            <figcaption class="mt-2.5 flex flex-wrap items-center justify-between gap-2 px-1 text-xs text-charcoal-soft dark:text-white/60">
                                <span>Lengkung garis pantai utara Pulau Bengkalis</span>
                                <span class="font-mono text-[11px]">Selat Malaka</span>
                            </figcaption>
                        </figure>
                    @endif

                    @if($aboutSecondary)
                        <figure class="border coastal-hairline bg-warm-white p-2 shadow-xs dark:bg-[#162024] sm:ml-auto sm:w-9/12 md:w-8/12">
                            <div class="aspect-[16/10] overflow-hidden">
                                <img
                                    src="{{ $aboutSecondary }}"
                                    alt="Tekstur pasir beriak dan air dangkal Pantai Selat Baru"
                                    class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.02]"
                                    loading="lazy"
                                >
                            </div>
                            <figcaption class="mt-2 px-1 text-xs text-charcoal-soft dark:text-white/65">
                                Hamparan pasir landai dengan pola riak alami saat air surut.
                            </figcaption>
                        </figure>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
