<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="eventSales({{ $eventId }})">
        <x-app.page-header
            title="sales.title"
            :crumbs="[
                ['key' => 'appNav.events', 'href' => route('app.events')],
                ['key' => 'sales.title'],
            ]" />

        <template x-if="event">
            <div>
                <div class="mb-6 flex items-center gap-4">
                    <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
                        <img :src="event.cover" :alt="event.title" class="h-full w-full object-cover" />
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-heading" x-text="event.title"></h2>
                        <p class="text-sm text-muted" x-text="$date(event.date) + ' · ' + event.venue + ', ' + event.city"></p>
                    </div>
                </div>

                {{-- KPIs --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <x-ui.stats-card titleKey="sales.kpis.sold" value="kpis.sold" icon="ticket" accent="brand" />
                    <x-ui.stats-card titleKey="sales.kpis.revenue" value="$currency(kpis.revenue)" icon="dollar" accent="success" />
                    <x-ui.stats-card titleKey="sales.kpis.remaining" value="kpis.remaining" icon="layers" accent="info" />
                </div>

                {{-- Tabs --}}
                <div class="mt-6 flex gap-1 border-b border-themed">
                    <button type="button" @click="tab = 'tiers'" class="border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'tiers' ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'" x-text="$t('sales.tabs.tiers')"></button>
                    <button type="button" @click="tab = 'orders'" class="border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'orders' ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'" x-text="$t('sales.tabs.orders')"></button>
                </div>

                {{-- Tiers tab --}}
                <div x-show="tab === 'tiers'" class="mt-5">
                    <div class="mb-3 flex justify-end">
                        <button type="button" @click="openTier()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="plus" :size="16" /> <span x-text="$t('sales.addTier')"></span>
                        </button>
                    </div>
                    <div class="surface-card overflow-hidden rounded-2xl border">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.tierColumns.tier')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.tierColumns.price')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.tierColumns.sold')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.tierColumns.total')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.tierColumns.status')"></th>
                                        <th class="px-5 py-3 text-right font-medium" x-text="$t('sales.tierColumns.actions')"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="t in tiers" :key="t.id">
                                        <tr class="border-b border-themed last:border-0">
                                            <td class="px-5 py-3 font-medium text-heading" x-text="t.name"></td>
                                            <td class="px-5 py-3 text-muted" x-text="$currency(t.price)"></td>
                                            <td class="px-5 py-3 text-muted" x-text="t.sold"></td>
                                            <td class="px-5 py-3 text-muted" x-text="t.total"></td>
                                            <td class="px-5 py-3">
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                                    :class="t.active ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                                                    x-text="t.active ? $t('sales.active') : $t('sales.closed')"></span>
                                            </td>
                                            <td class="px-5 py-3">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" @click="openTier(t)" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                                    <button type="button" @click="$store.events.removeTier(t.id)" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-error-500 dark:hover:bg-gray-800"><x-icon name="trash" :size="16" /></button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Orders tab --}}
                <div x-show="tab === 'orders'" class="mt-5">
                    <template x-if="orders.length === 0">
                        <p class="surface-card rounded-2xl border py-12 text-center text-sm text-muted" x-text="$t('sales.noOrders')"></p>
                    </template>
                    <div x-show="orders.length > 0" class="surface-card overflow-hidden rounded-2xl border">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.orderColumns.code')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.orderColumns.buyer')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.orderColumns.qty')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.orderColumns.status')"></th>
                                        <th class="px-5 py-3 font-medium" x-text="$t('sales.orderColumns.date')"></th>
                                        <th class="px-5 py-3 text-right font-medium" x-text="$t('sales.orderColumns.total')"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="o in orders" :key="o.id">
                                        <tr class="border-b border-themed last:border-0">
                                            <td class="px-5 py-3 font-mono text-xs font-medium text-heading" x-text="o.code"></td>
                                            <td class="px-5 py-3 text-body" x-text="o.buyerName"></td>
                                            <td class="px-5 py-3 text-muted" x-text="o.lines.reduce((s, l) => s + l.qty, 0)"></td>
                                            <td class="px-5 py-3"><x-events.status-pill status="o.status" kind="order" /></td>
                                            <td class="px-5 py-3 text-muted" x-text="$date(o.createdAt)"></td>
                                            <td class="px-5 py-3 text-right font-semibold text-heading" x-text="$currency(o.total)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Tier modal --}}
                <div x-show="tierModal" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="background-color: rgba(0,0,0,0.5)" @click.self="tierModal = false">
                    <div class="surface-card w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-heading" x-text="tierEditing ? $t('sales.editTier') : $t('sales.addTier')"></h3>
                            <button type="button" @click="tierModal = false" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="20" /></button>
                        </div>
                        <form @submit.prevent="saveTier()" class="space-y-4">
                            <label class="block">
                                <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('sales.tierName')"></span>
                                <input x-model="tierForm.name" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('sales.tierPrice')"></span>
                                    <input type="number" min="0" x-model.number="tierForm.price" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('sales.tierTotal')"></span>
                                    <input type="number" min="0" x-model.number="tierForm.total" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                                </label>
                            </div>
                            <label class="flex items-center gap-2 text-sm text-body">
                                <input type="checkbox" x-model="tierForm.active" class="h-4 w-4 rounded border-themed accent-brand-500" />
                                <span x-text="$t('sales.tierActive')"></span>
                            </label>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="tierModal = false" class="h-11 rounded-lg border border-themed px-4 text-sm font-medium text-body" x-text="$t('common.cancel')"></button>
                                <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('common.save')"></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function eventSales(eventId) {
                return {
                    eventId,
                    tab: 'tiers',
                    tierModal: false,
                    tierEditing: null,
                    tierForm: {},
                    get event() { return $store.events.eventById(this.eventId); },
                    get tiers() { return $store.events.tiersForEvent(this.eventId); },
                    get orders() { return $store.events.orders.filter(o => o.lines.some(l => l.eventId === this.eventId)); },
                    get kpis() {
                        const tiers = this.tiers;
                        const sold = tiers.reduce((s, t) => s + t.sold, 0);
                        const revenue = tiers.reduce((s, t) => s + t.sold * t.price, 0);
                        const remaining = tiers.reduce((s, t) => s + window.evHelpers.tierRemaining(t), 0);
                        return { sold, revenue, remaining };
                    },
                    openTier(t) {
                        this.tierEditing = t ? t.id : null;
                        this.tierForm = t ? { name: t.name, price: t.price, total: t.total, active: t.active } : { name: '', price: 0, total: 100, active: true };
                        this.tierModal = true;
                    },
                    saveTier() {
                        if (!this.tierForm.name.trim()) return;
                        if (this.tierEditing) {
                            $store.events.updateTier(this.tierEditing, { ...this.tierForm });
                        } else {
                            $store.events.addTier(this.eventId, { ...this.tierForm });
                        }
                        $store.ui.notifySuccess($t('sales.tierSaved'));
                        this.tierModal = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
