@props([
    'event' => 'event',
])
{{-- Renders an event card from an Alpine-scoped event object expression ($event default).
     Mirrors events/react components/events/EventCard.tsx. --}}
<a :href="`/eventos/${{{ $event }}.slug}`"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:-translate-y-0.5 hover:shadow-theme-md"
    x-data="{ ev: {{ $event }} }">
    <div class="relative aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img :src="ev.cover" :alt="ev.title" loading="lazy"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
        <div class="absolute left-3 top-3">
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold text-white"
                :class="{
                    'bg-brand-500': window.evHelpers.categoryMeta[ev.category]?.color === 'brand',
                    'bg-error-500': window.evHelpers.categoryMeta[ev.category]?.color === 'error',
                    'bg-success-500': window.evHelpers.categoryMeta[ev.category]?.color === 'success',
                    'bg-warning-500': window.evHelpers.categoryMeta[ev.category]?.color === 'warning',
                    'bg-gray-600': window.evHelpers.categoryMeta[ev.category]?.color === 'gray',
                }"
                x-text="$t('categories.' + ev.category)"></span>
        </div>
        <div class="absolute right-3 top-3 rounded-lg bg-gray-900/70 px-2.5 py-1 text-center text-white backdrop-blur">
            <p class="text-xs font-bold leading-none" x-text="String(new Date(ev.date).getDate()).padStart(2,'0')"></p>
            <p class="text-[10px] uppercase" x-text="new Intl.DateTimeFormat($lang, { month: 'short' }).format(new Date(ev.date))"></p>
        </div>
    </div>

    <div class="flex flex-1 flex-col p-4">
        <h3 class="line-clamp-1 text-base font-semibold text-heading" x-text="ev.title"></h3>
        <div class="mt-2 space-y-1.5 text-sm text-muted">
            <p class="flex items-center gap-1.5">
                <x-icon name="calendar" :size="15" />
                <span x-text="$date(ev.date) + ' · ' + $time(ev.date)"></span>
            </p>
            <p class="flex items-center gap-1.5">
                <x-icon name="map-pin" :size="15" />
                <span class="line-clamp-1" x-text="ev.venue + ', ' + ev.city"></span>
            </p>
        </div>

        <div class="mt-4 flex items-end justify-between border-t border-themed pt-3">
            <div>
                <p class="text-xs text-muted" x-text="$t('event.from')"></p>
                <p class="text-lg font-bold text-heading"
                    x-text="window.evHelpers.eventPriceFrom(ev.id) > 0 ? $currency(window.evHelpers.eventPriceFrom(ev.id)) : $t('event.soldOut')"></p>
            </div>
            <span class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 dark:text-brand-400">
                <span x-text="$t('event.buy')"></span>
                <x-icon name="arrow-right" :size="15" />
            </span>
        </div>
    </div>
</a>
