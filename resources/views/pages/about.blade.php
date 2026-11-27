<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:px-8" x-data>
            <h1 class="text-4xl font-black tracking-tight text-heading sm:text-5xl" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg text-muted" x-text="$t('about.subtitle')"></p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="grid grid-cols-2 gap-6 sm:grid-cols-4">
            @foreach ([['480k', 'tickets'], ['12k+', 'events'], ['90+', 'cities'], ['4.8/5', 'rating']] as $stat)
                <div class="surface-card rounded-2xl border p-6 text-center">
                    <p class="text-3xl font-black text-brand-600 dark:text-brand-400">{{ $stat[0] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('about.stats.{{ $stat[1] }}')"></p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-12 text-center sm:px-6 lg:px-8" x-data>
        <h2 class="text-2xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
        <p class="mx-auto mt-3 max-w-2xl text-muted" x-text="$t('about.missionText')"></p>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8" x-data>
        <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.values.title')"></h2>
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-3">
            @foreach (['simple' => 'rocket', 'secure' => 'shield-check', 'scale' => 'trending-up'] as $key => $icon)
                <div class="surface-card rounded-2xl border p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $icon }}" :size="24" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('about.values.{{ $key }}')"></h3>
                    <p class="mt-1.5 text-sm text-muted" x-text="$t('about.values.{{ $key }}Desc')"></p>
                </div>
            @endforeach
        </div>
    </section>
</x-layout.public>
