<section id="aktivitas" class="border-b coastal-hairline bg-warm-white py-14 dark:bg-[#10171a] sm:py-20 lg:py-28">
    <div class="coastal-container">
        <div class="grid grid-cols-12 gap-8 sm:gap-10 lg:gap-14">
            <div class="col-span-12 lg:col-span-5 lg:sticky lg:top-24 lg:self-start" data-reveal>
                <p class="text-[11px] font-semibold tracking-[0.24em] uppercase text-muted-green dark:text-turquoise-bright">
                    {{ $settings['section_activities_eyebrow'] ?? 'RAGAM KEGIATAN' }}
                </p>
                <h2 class="mt-2 font-editorial text-2xl font-medium tracking-tight text-ocean-deep dark:text-warm-white sm:mt-2.5 sm:text-4xl lg:text-[2.65rem]">
                    {{ $settings['section_activities_title'] ?? 'Aktivitas Wisata Sepanjang Hari' }}
                </h2>
                <p class="mt-3.5 max-w-[46ch] text-sm leading-relaxed text-charcoal-soft dark:text-[#c0c8c9] sm:mt-4 sm:text-[15px]">
                    {{ $settings['section_activities_subtitle'] ?? '' }}
                </p>

                @if($activities->isNotEmpty() && $activities->first()->image_url)
                    <figure class="mt-8 hidden border coastal-hairline bg-sand/50 p-2 dark:bg-[#162024] lg:block">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img
                                src="{{ $activities->first()->image_url }}"
                                alt="{{ $activities->first()->image_alt ?: $activities->first()->title }}"
                                style="object-position: {{ $activities->first()->focal_point_style }};"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="mt-2.5 px-1 text-xs text-charcoal-soft dark:text-white/65">
                            {{ $activities->first()->title }}
                        </figcaption>
                    </figure>
                @endif
            </div>

            <div class="col-span-12 lg:col-span-7">
                <div class="divide-y coastal-hairline border-y coastal-hairline">
                    @foreach($activities as $idx => $activity)
                        <article class="grid grid-cols-12 items-start gap-4 py-6 first:pt-5 last:pb-5 sm:gap-5 sm:py-8 sm:first:pt-6 sm:last:pb-6" data-reveal>
                            <div class="col-span-12 sm:col-span-4">
                                @if($activity->image_url)
                                    <div class="aspect-[16/10] overflow-hidden border coastal-hairline bg-sand dark:bg-[#162024] sm:aspect-[4/3]">
                                        <img
                                            src="{{ $activity->image_url }}"
                                            alt="{{ $activity->image_alt ?: $activity->title }}"
                                            style="object-position: {{ $activity->focal_point_style }};"
                                            class="h-full w-full object-cover transition-transform duration-500 hover:scale-[1.03]"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="flex aspect-[16/10] items-center justify-center border coastal-hairline bg-sand/60 dark:bg-[#162024] sm:aspect-[4/3]">
                                        <i data-lucide="waves" class="h-6 w-6 text-ocean/50 dark:text-turquoise-bright/60"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="col-span-12 min-w-0 sm:col-span-8">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold tracking-[0.18em] uppercase text-turquoise dark:text-turquoise-bright">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} / {{ $activity->category }}
                                    </span>
                                    @if($activity->best_time)
                                        <span class="inline-flex items-center gap-1.5 text-xs text-charcoal-soft dark:text-white/65">
                                            <i data-lucide="clock" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                                            <span>{{ $activity->best_time }}</span>
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-2 font-editorial text-xl font-medium text-ocean-deep dark:text-warm-white sm:text-2xl">
                                    {{ $activity->title }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-charcoal-soft dark:text-[#c0c8c9] sm:mt-2.5">
                                    {{ $activity->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
