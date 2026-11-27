<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{ get tickets() { return $store.events.tickets.slice(0, 12); },
                  eventById(id) { return $store.events.events.find(e => e.id === id); },
                  catIcon(id) { const e = this.eventById(id); return e ? (window.evHelpers.categoryMeta[e.category]?.icon || 'ticket') : 'ticket'; } }">

        {{-- Empty --}}
        <div x-show="tickets.length === 0" x-cloak class="flex flex-col items-center gap-3 py-20 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                <x-icon name="ticket" :size="26" />
            </span>
            <p class="text-base font-semibold text-heading" x-text="$t('tickets.empty')"></p>
            <p class="max-w-sm text-sm text-muted" x-text="$t('tickets.emptyDesc')"></p>
            <a href="{{ route('events') }}" class="mt-2 flex h-11 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('tickets.explore')"></a>
        </div>

        <div x-show="tickets.length > 0">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('tickets.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('tickets.subtitle')"></p>

            <div class="mt-4 flex items-start gap-3 rounded-xl border border-dashed border-themed bg-gray-50/60 p-4 text-sm dark:bg-gray-900/40">
                <x-icon name="info" :size="18" class="mt-0.5 text-brand-500" />
                <div>
                    <p class="font-medium text-body" x-text="$t('tickets.demoTitle')"></p>
                    <p class="text-muted" x-text="$t('tickets.demoDesc')"></p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <template x-for="ticket in tickets" :key="ticket.id">
                    <div class="surface-card flex flex-col overflow-hidden rounded-2xl border sm:flex-row">
                        <div class="flex-1 p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-muted">
                                    <x-icon name="ticket" :size="14" />
                                    <span x-text="ticket.tierName"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="ticket.checkedIn ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="ticket.checkedIn ? 'bg-success-500' : 'bg-gray-400'"></span>
                                    <span x-text="ticket.checkedIn ? $t('checkin.done') : $t('checkin.pending')"></span>
                                </span>
                            </div>
                            <h3 class="mt-2 text-lg font-semibold text-heading" x-text="ticket.eventTitle"></h3>
                            <template x-if="eventById(ticket.eventId)">
                                <div class="mt-3 space-y-1.5 text-sm text-muted">
                                    <p class="flex items-center gap-1.5">
                                        <x-icon name="calendar" :size="15" />
                                        <span x-text="$date(eventById(ticket.eventId).date) + ' · ' + $time(eventById(ticket.eventId).date)"></span>
                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <x-icon name="map-pin" :size="15" />
                                        <span x-text="eventById(ticket.eventId).venue + ', ' + eventById(ticket.eventId).city"></span>
                                    </p>
                                    <p class="flex items-center gap-1.5">
                                        <x-icon name="user" :size="15" />
                                        <span x-text="ticket.attendeeName"></span>
                                    </p>
                                </div>
                            </template>
                        </div>
                        <div class="flex flex-col items-center justify-center gap-2 border-t border-dashed border-themed bg-gray-50 p-5 dark:bg-gray-900/40 sm:border-l sm:border-t-0">
                            <div class="rounded-lg bg-white p-2 shadow-theme-xs" x-html="window.evHelpers.qrSvg(ticket.code, 120)"></div>
                            <p class="font-mono text-xs font-medium text-heading" x-text="ticket.code"></p>
                            <p class="text-[11px] text-muted" x-text="$t('tickets.scanHint')"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</x-layout.public>
