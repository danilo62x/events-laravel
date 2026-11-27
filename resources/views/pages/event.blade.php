<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($mapUrl = "https://staticmap.openstreetmap.de/staticmap.php?center={$event['lat']},{$event['lng']}&zoom=14&size=640x280&markers={$event['lat']},{$event['lng']},red-pushpin")
    <div x-data="eventDetail(@js($event), @js($tiers))">
        {{-- Cover --}}
        <section class="relative">
            <div class="h-64 w-full overflow-hidden bg-gray-100 dark:bg-gray-800 sm:h-80 lg:h-96">
                <img src="{{ $event['cover'] }}" alt="{{ $event['title'] }}" class="h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            </div>
            <div class="absolute inset-x-0 bottom-0">
                <div class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-brand-600 backdrop-blur dark:bg-gray-dark/90"
                        x-text="$t('categories.' + ev.category)"></span>
                    <h1 class="mt-3 text-3xl font-black text-white drop-shadow sm:text-4xl">{{ $event['title'] }}</h1>
                    <p class="mt-1 flex items-center gap-2 text-sm text-white/90">
                        <x-icon name="calendar" :size="16" /> <span x-text="$datetime(ev.date)"></span>
                    </p>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
            {{-- Left: details --}}
            <div class="space-y-8 lg:col-span-2">
                <div>
                    <h2 class="text-xl font-bold text-heading" x-text="$t('event.about')"></h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $event['description'] }}</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="surface-card rounded-2xl border p-5">
                        <p class="flex items-center gap-2 text-sm font-semibold text-heading">
                            <x-icon name="calendar" :size="18" class="text-brand-500" /> <span x-text="$t('event.when')"></span>
                        </p>
                        <p class="mt-2 text-sm text-muted" x-text="$datetime(ev.date)"></p>
                    </div>
                    <div class="surface-card rounded-2xl border p-5">
                        <p class="flex items-center gap-2 text-sm font-semibold text-heading">
                            <x-icon name="map-pin" :size="18" class="text-brand-500" /> <span x-text="$t('event.where')"></span>
                        </p>
                        <p class="mt-2 text-sm font-medium text-heading">{{ $event['venue'] }}</p>
                        <p class="text-sm text-muted">{{ $event['address'] }} — {{ $event['city'] }}</p>
                    </div>
                </div>

                {{-- Static map --}}
                <div class="overflow-hidden rounded-2xl border border-themed">
                    <img src="{{ $mapUrl }}" alt="{{ $event['venue'] }}" loading="lazy"
                        class="h-64 w-full bg-gray-100 object-cover dark:bg-gray-800"
                        onerror="this.style.display='none'" />
                </div>

                <div class="surface-card rounded-2xl border p-5">
                    <p class="text-xs text-muted" x-text="$t('event.organizer')"></p>
                    <p class="mt-1 text-base font-semibold text-heading">{{ $event['organizer'] }}</p>
                </div>
            </div>

            {{-- Right: ticket selector --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                    <h3 class="text-lg font-bold text-heading" x-text="$t('event.selectTickets')"></h3>
                    <div class="mt-4 space-y-3">
                        <template x-for="tier in tiers" :key="tier.id">
                            <div class="rounded-xl border border-themed p-4"
                                :class="(!tier.active || window.evHelpers.tierRemaining(tier) === 0) ? 'opacity-60' : ''">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-heading" x-text="tier.name"></p>
                                        <p class="mt-0.5 text-sm text-brand-600 dark:text-brand-400" x-text="$currency(tier.price)"></p>
                                        <p class="mt-0.5 text-xs text-muted"
                                            x-text="(tier.active && window.evHelpers.tierRemaining(tier) > 0) ? $t('event.remaining', { count: window.evHelpers.tierRemaining(tier) }) : $t('event.soldOut')"></p>
                                    </div>
                                    <div x-show="tier.active && window.evHelpers.tierRemaining(tier) > 0">
                                        <x-events.quantity-stepper
                                            value="(qty[tier.id] || 0)"
                                            dec="setQty(tier.id, (qty[tier.id] || 0) - 1)"
                                            inc="setQty(tier.id, (qty[tier.id] || 0) + 1)"
                                            max="window.evHelpers.tierRemaining(tier)" />
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-themed pt-4">
                        <span class="text-sm text-muted" x-text="$t('event.total')"></span>
                        <span class="text-lg font-bold text-heading" x-text="$currency(total)"></span>
                    </div>
                    <button type="button" @click="addToCart()"
                        class="mt-4 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="shopping-cart" :size="18" /> <span x-text="$t('event.addToCart')"></span>
                    </button>
                </div>
            </aside>
        </section>
    </div>

    @push('scripts')
        <script>
            function eventDetail(event, serverTiers) {
                return {
                    ev: event,
                    qty: {},
                    get tiers() {
                        // Live tiers from the store (reflects organizer edits), fallback to server.
                        const live = $store.events.tiersForEvent(this.ev.id);
                        return live.length ? live : serverTiers;
                    },
                    get total() {
                        return this.tiers.reduce((s, t) => s + t.price * (this.qty[t.id] || 0), 0);
                    },
                    setQty(tierId, value) {
                        const tier = this.tiers.find((t) => t.id === tierId);
                        const max = tier ? window.evHelpers.tierRemaining(tier) : 0;
                        this.qty[tierId] = Math.max(0, Math.min(max, value));
                    },
                    addToCart() {
                        const chosen = this.tiers.filter((t) => (this.qty[t.id] || 0) > 0);
                        if (chosen.length === 0) {
                            $store.ui.notifyWarning($t('event.selectAtLeastOne'));
                            return;
                        }
                        chosen.forEach((t) => {
                            $store.cart.add({
                                eventId: this.ev.id,
                                eventSlug: this.ev.slug,
                                eventTitle: this.ev.title,
                                cover: this.ev.cover,
                                tierId: t.id,
                                tierName: t.name,
                                price: t.price,
                                remaining: window.evHelpers.tierRemaining(t),
                            }, this.qty[t.id]);
                        });
                        this.qty = {};
                        $store.ui.notifySuccess($t('event.addedToCart'));
                        window.location.href = '/carrinho';
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
