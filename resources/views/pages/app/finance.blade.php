<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="financePage()">
        <x-app.page-header title="finance.title" subtitle="finance.subtitle" />

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="finance.kpis.gross" value="$currency(totals.gross)" icon="dollar" accent="brand" />
            <x-ui.stats-card titleKey="finance.kpis.fees" value="$currency(totals.fees)" icon="tag" accent="warning" />
            <x-ui.stats-card titleKey="finance.kpis.net" value="$currency(totals.net)" icon="trending-up" accent="success" />
            <x-ui.stats-card titleKey="finance.kpis.pending" value="$currency(totals.pending)" icon="clock" accent="info" />
        </div>

        <div class="mt-6 surface-card overflow-hidden rounded-2xl border">
            <div class="border-b border-themed px-5 py-4">
                <h3 class="text-base font-semibold text-heading" x-text="$t('finance.byEventTitle')"></h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.event')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.sold')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.gross')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.fee')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('finance.columns.net')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in rows" :key="row.eventId">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3 font-medium text-heading" x-text="row.title"></td>
                                <td class="px-5 py-3 text-muted" x-text="row.sold"></td>
                                <td class="px-5 py-3 text-muted" x-text="$currency(row.gross)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$currency(row.fee)"></td>
                                <td class="px-5 py-3 text-right font-semibold text-heading" x-text="$currency(row.net)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p class="border-t border-themed px-5 py-3 text-xs text-muted" x-text="$t('finance.payoutNote')"></p>
        </div>
    </div>

    @push('scripts')
        <script>
            function financePage() {
                return {
                    get paidOrders() { return $store.events.orders.filter(o => o.status === 'paid'); },
                    get rows() {
                        const byEvent = {};
                        $store.events.orders.forEach(o => {
                            o.lines.forEach(l => {
                                if (!byEvent[l.eventId]) byEvent[l.eventId] = { eventId: l.eventId, title: l.eventTitle, sold: 0, gross: 0 };
                                byEvent[l.eventId].sold += l.qty;
                                if (o.status === 'paid') byEvent[l.eventId].gross += l.unitPrice * l.qty;
                            });
                        });
                        return Object.values(byEvent).map(r => {
                            const fee = Math.round(r.gross * window.evHelpers.FEE_RATE * 100) / 100;
                            return { ...r, fee, net: r.gross - fee };
                        }).sort((a, b) => b.gross - a.gross);
                    },
                    get totals() {
                        const paid = this.paidOrders;
                        const gross = paid.reduce((s, o) => s + o.subtotal, 0);
                        const fees = paid.reduce((s, o) => s + o.fee, 0);
                        const pending = $store.events.orders.filter(o => o.status === 'pending').reduce((s, o) => s + o.total, 0);
                        return { gross, fees, net: gross - fees, pending };
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
