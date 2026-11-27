<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="eventsPage(@js($initialQuery), @js($initialCategory))">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('events.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('events.subtitle', { count: filtered.length })"></p>
        </div>

        {{-- Filter bar --}}
        <div class="surface-card mb-8 grid grid-cols-1 gap-3 rounded-2xl border p-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative sm:col-span-2 lg:col-span-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-icon name="search" :size="18" />
                </span>
                <input x-model="filters.query" :placeholder="$t('events.searchPlaceholder')"
                    class="h-11 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body focus-ring" />
            </div>
            <select x-model="filters.category" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('events.allCategories')"></option>
                <template x-for="c in window.evHelpers.categories()" :key="c">
                    <option :value="c" x-text="$t('categories.' + c)"></option>
                </template>
            </select>
            <select x-model="filters.city" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('events.allCities')"></option>
                <template x-for="city in window.evHelpers.cities()" :key="city">
                    <option :value="city" x-text="city"></option>
                </template>
            </select>
            <input type="date" x-model="filters.fromDate"
                class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3" x-show="filtered.length > 0">
            <template x-for="ev in filtered" :key="ev.id">
                <x-events.event-card event="ev" />
            </template>
        </div>

        {{-- Empty --}}
        <div x-show="filtered.length === 0" class="surface-card flex flex-col items-center gap-3 rounded-2xl border py-16 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                <x-icon name="calendar" :size="26" />
            </span>
            <p class="text-base font-semibold text-heading" x-text="$t('events.empty')"></p>
            <p class="max-w-sm text-sm text-muted" x-text="$t('events.emptyDesc')"></p>
        </div>
    </section>

    @push('scripts')
        <script>
            function eventsPage(initialQuery, initialCategory) {
                return {
                    filters: { query: initialQuery || '', category: initialCategory || '', city: '', fromDate: '' },
                    get filtered() {
                        const published = window.evHelpers.publishedEvents($store.events.events);
                        return window.evHelpers.filterEvents(published, {
                            query: this.filters.query,
                            category: this.filters.category,
                            city: this.filters.city,
                            fromDate: this.filters.fromDate || undefined,
                        });
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
