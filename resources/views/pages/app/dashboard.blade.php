<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($salesSeries = \App\Support\EvData::salesSeries())
    @php($categoryData = \App\Support\EvData::categoryData())

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.sales" value="metrics.totalSales" icon="shopping-cart" accent="brand" trend="up" trendValue="8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.ticketsSold" value="metrics.ticketsSold" icon="ticket" accent="info" trend="up" trendValue="12%" />
            <x-ui.stats-card titleKey="dashboard.kpis.revenue" value="$currency(metrics.revenue)" icon="dollar" accent="success" trend="up" trendValue="6%" />
            <x-ui.stats-card titleKey="dashboard.kpis.checkInRate" value="metrics.checkInRate + '%'" icon="scan" accent="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.salesTitle')"></h3>
                <div class="mt-4" x-data="salesChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.categoryTitle')"></h3>
                <div class="mt-4" x-data="categoryChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Upcoming + recent sales --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcomingTitle')"></h3>
                    <a href="{{ route('app.events') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="upcoming.length === 0">
                    <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noUpcoming')"></p>
                </template>
                <ul class="mt-4 divide-y divide-themed" x-show="upcoming.length > 0">
                    <template x-for="ev in upcoming" :key="ev.id">
                        <li class="flex items-center gap-3 py-3">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                <img :src="ev.cover" :alt="ev.title" class="h-full w-full object-cover" />
                            </div>
                            <div class="flex-1">
                                <a :href="`/app/eventos/${ev.id}`" class="text-sm font-medium text-heading hover:text-brand-600" x-text="ev.title"></a>
                                <p class="text-xs text-muted" x-text="$date(ev.date) + ' · ' + ev.city"></p>
                            </div>
                            <a :href="`/app/eventos/${ev.id}`" class="text-xs font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.manage')"></a>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentSales')"></h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('sales.orderColumns.code')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('sales.orderColumns.buyer')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('sales.orderColumns.status')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('sales.orderColumns.total')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="o in recentOrders" :key="o.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-mono text-xs font-medium text-heading" x-text="o.code"></td>
                                    <td class="py-3 pr-4 text-body" x-text="o.buyerName"></td>
                                    <td class="py-3 pr-4"><x-events.status-pill status="o.status" kind="order" /></td>
                                    <td class="py-3 text-right font-semibold text-heading" x-text="$currency(o.total)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const EV_SALES = @json($salesSeries);
            const EV_CATEGORY = @json($categoryData);

            function dashboardPage() {
                return {
                    get metrics() {
                        const orders = $store.events.orders;
                        const tickets = $store.events.tickets;
                        const paid = orders.filter(o => o.status === 'paid');
                        const ticketsSold = paid.reduce((s, o) => s + o.lines.reduce((ls, l) => ls + l.qty, 0), 0);
                        const revenue = paid.reduce((s, o) => s + o.total, 0);
                        const checkedIn = tickets.filter(t => t.checkedIn).length;
                        return {
                            totalSales: paid.length,
                            ticketsSold,
                            revenue,
                            checkInRate: tickets.length === 0 ? 0 : Math.round((checkedIn / tickets.length) * 100),
                        };
                    },
                    get upcoming() {
                        return window.evHelpers.upcomingEvents($store.events.events, 5);
                    },
                    get recentOrders() {
                        return [...$store.events.orders]
                            .sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt))
                            .slice(0, 6);
                    },
                };
            }

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function salesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 320 },
                            colors: ['#465fff', '#12b76a'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: EV_SALES.categories },
                            yaxis: [
                                { labels: { formatter: (v) => window.evHelpers.formatCompact(v) } },
                                { opposite: true, labels: { formatter: (v) => window.evHelpers.formatCompact(v) } },
                            ],
                            series: [
                                { name: $t('dashboard.salesLegend.tickets'), data: EV_SALES.sales },
                                { name: $t('dashboard.salesLegend.revenue'), data: EV_SALES.revenue },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function categoryChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            colors: ['#465fff', '#9b8afb', '#f79009', '#f04438', '#12b76a'],
                            labels: EV_CATEGORY.map(c => $t('categories.' + c.category)),
                            legend: { ...base.legend, show: true, position: 'bottom' },
                            series: EV_CATEGORY.map(c => c.revenue),
                            plotOptions: { pie: { donut: { size: '62%' } } },
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
