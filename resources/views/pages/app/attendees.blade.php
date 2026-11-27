<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="attendeesPage()">
        <x-app.page-header title="attendees.title" subtitle="attendees.subtitle" />

        <div class="surface-card mb-5 flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
                <input x-model="query" :placeholder="$t('common.search')" class="h-11 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body focus-ring" />
            </div>
            <select x-model="eventFilter" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring sm:w-64">
                <option value="" x-text="$t('attendees.allEvents')"></option>
                <template x-for="ev in $store.events.events" :key="ev.id">
                    <option :value="ev.id" x-text="ev.title"></option>
                </template>
            </select>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('attendees.columns.attendee')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('attendees.columns.tier')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('attendees.columns.code')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('attendees.columns.purchased')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('attendees.columns.status')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="a in paged" :key="a.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-bold text-white"
                                            x-text="a.name.split(' ').slice(0,2).map(w => (w[0]||'').toUpperCase()).join('')"></span>
                                        <div>
                                            <p class="font-medium text-heading" x-text="a.name"></p>
                                            <p class="text-xs text-muted" x-text="a.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="a.tierName"></td>
                                <td class="px-5 py-3">
                                    <button type="button" @click="copy(a.ticketCode)" class="inline-flex items-center gap-1.5 font-mono text-xs text-body hover:text-brand-600">
                                        <span x-text="a.ticketCode"></span> <x-icon name="copy" :size="13" />
                                    </button>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$date(a.purchasedAt)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="a.checkedIn ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="a.checkedIn ? 'bg-success-500' : 'bg-gray-400'"></span>
                                        <span x-text="a.checkedIn ? $t('checkin.done') : $t('checkin.pending')"></span>
                                    </span>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div x-show="totalPages > 1" class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.next')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function attendeesPage() {
                return {
                    query: '',
                    eventFilter: '',
                    page: 1,
                    perPage: 12,
                    get filtered() {
                        let list = $store.events.attendees;
                        if (this.eventFilter) list = list.filter(a => a.eventId === Number(this.eventFilter));
                        const q = this.query.trim().toLowerCase();
                        if (q) list = list.filter(a => a.name.toLowerCase().includes(q) || a.email.toLowerCase().includes(q) || a.ticketCode.toLowerCase().includes(q));
                        return list;
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return this.filtered.slice((p - 1) * this.perPage, p * this.perPage);
                    },
                    copy(code) {
                        navigator.clipboard?.writeText(code);
                        $store.ui.notifySuccess($t('attendees.copyCode'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
