<x-layout.public :pageTitle="$pageTitle ?? null">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="absolute -top-24 right-0 -z-10 h-80 w-80 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="mx-auto max-w-3xl text-center" x-data="{ query: '' }">
                <span class="inline-flex items-center gap-2 rounded-full border border-themed bg-card-bg px-3 py-1 text-xs font-medium text-brand-600 dark:text-brand-400">
                    <x-icon name="zap" :size="14" /> <span x-text="$t('home.heroBadge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-black tracking-tight text-heading sm:text-5xl lg:text-6xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-muted" x-text="$t('home.heroSubtitle')"></p>

                <form @submit.prevent="window.location.href = '/eventos' + (query.trim() ? ('?q=' + encodeURIComponent(query.trim())) : '')"
                    class="mx-auto mt-8 flex max-w-xl gap-2">
                    <div class="relative flex-1">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <x-icon name="search" :size="20" />
                        </span>
                        <input x-model="query" :placeholder="$t('home.heroSearch')"
                            class="surface-card h-12 w-full rounded-xl border pl-12 pr-4 text-sm text-body shadow-theme-sm focus-ring" />
                    </div>
                    <button type="submit" class="flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600" x-text="$t('home.heroCta')"></button>
                </form>

                <div class="mt-12 grid grid-cols-2 gap-6 sm:grid-cols-4">
                    @foreach ([['12k+', 'events'], ['480k', 'tickets'], ['90+', 'cities'], ['2.3k', 'organizers']] as $stat)
                        <div>
                            <p class="text-3xl font-black text-heading">{{ $stat[0] }}</p>
                            <p class="mt-1 text-sm text-muted" x-text="$t('home.stats.{{ $stat[1] }}')"></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-heading" x-text="$t('home.categoriesTitle')"></h2>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach (['show' => 'music', 'teatro' => 'theater-masks', 'curso' => 'file-text', 'esporte' => 'trophy', 'festa' => 'party'] as $cat => $icon)
                <a href="{{ route('events') }}?cat={{ $cat }}"
                    class="surface-card group flex flex-col items-center gap-3 rounded-2xl border p-6 text-center transition hover:-translate-y-0.5 hover:shadow-theme-md">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 transition group-hover:scale-105 dark:bg-brand-500/15">
                        <x-icon name="{{ $icon }}" :size="26" />
                    </span>
                    <span class="font-semibold text-heading" x-text="$t('categories.{{ $cat }}')"></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{ get featured() { return window.evHelpers.featuredEvents($store.events.events).slice(0, 6); } }">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.featuredTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('home.featuredSubtitle')"></p>
            </div>
            <a href="{{ route('events') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="ev in featured" :key="ev.id">
                <x-events.event-card event="ev" />
            </template>
        </div>
    </section>

    {{-- Upcoming --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{ get upcoming() { return window.evHelpers.upcomingEvents($store.events.events, 6); } }">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.upcomingTitle')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('home.upcomingSubtitle')"></p>
            </div>
        </div>
        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <template x-for="ev in upcoming" :key="ev.id">
                <x-events.event-card event="ev" />
            </template>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center text-white">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
            <h2 class="text-3xl font-bold" x-text="$t('home.ctaTitle')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-brand-50" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('login') }}" class="mt-7 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <span x-text="$t('home.ctaButton')"></span>
                <x-icon name="arrow-right" :size="18" />
            </a>
        </div>
    </section>
</x-layout.public>
