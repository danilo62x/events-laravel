<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data>
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-heading" x-text="$t('cart.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('cart.subtitle')"></p>
        </div>

        {{-- Empty --}}
        <div x-show="$store.cart.items.length === 0" class="surface-card flex flex-col items-center gap-3 rounded-2xl border py-16 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                <x-icon name="shopping-cart" :size="26" />
            </span>
            <p class="text-base font-semibold text-heading" x-text="$t('cart.empty')"></p>
            <p class="max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
            <a href="{{ route('events') }}" class="mt-2 flex h-11 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('cart.explore')"></a>
        </div>

        <div x-show="$store.cart.items.length > 0" class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            {{-- Items --}}
            <div class="space-y-4 lg:col-span-2">
                <template x-for="item in $store.cart.items" :key="item.id">
                    <div class="surface-card flex gap-4 rounded-2xl border p-4">
                        <a :href="`/eventos/${item.eventSlug}`" class="h-24 w-32 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
                            <img :src="item.cover" :alt="item.eventTitle" class="h-full w-full object-cover" />
                        </a>
                        <div class="flex flex-1 flex-col">
                            <a :href="`/eventos/${item.eventSlug}`" class="text-sm font-semibold text-heading hover:text-brand-600" x-text="item.eventTitle"></a>
                            <p class="text-xs text-muted" x-text="item.tierName"></p>
                            <p class="mt-1 text-sm font-medium text-brand-600 dark:text-brand-400" x-text="$currency(item.price)"></p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <x-events.quantity-stepper
                                    value="item.qty"
                                    dec="$store.cart.decrement(item.id)"
                                    inc="$store.cart.increment(item.id)"
                                    min="1" max="item.remaining" />
                                <button type="button" @click="$store.cart.remove(item.id)" class="text-gray-400 transition hover:text-error-500" :aria-label="$t('common.remove')">
                                    <x-icon name="trash" :size="18" />
                                </button>
                            </div>
                        </div>
                        <div class="hidden shrink-0 text-right sm:block">
                            <p class="text-sm font-bold text-heading" x-text="$currency(item.price * item.qty)"></p>
                        </div>
                    </div>
                </template>
                <a href="{{ route('events') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700">
                    <x-icon name="arrow-left" :size="16" /> <span x-text="$t('cart.continue')"></span>
                </a>
            </div>

            {{-- Summary --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="surface-card rounded-2xl border p-5">
                    <h3 class="text-lg font-bold text-heading" x-text="$t('cart.summary')"></h3>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-muted" x-text="$t('cart.subtotal')"></dt>
                            <dd class="font-medium text-heading" x-text="$currency($store.cart.subtotal)"></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted" x-text="$t('cart.fee')"></dt>
                            <dd class="font-medium text-heading" x-text="$currency($store.cart.fee)"></dd>
                        </div>
                        <div class="flex justify-between border-t border-themed pt-2 text-base">
                            <dt class="font-semibold text-heading" x-text="$t('cart.total')"></dt>
                            <dd class="font-bold text-heading" x-text="$currency($store.cart.total)"></dd>
                        </div>
                    </dl>
                    <a href="{{ route('checkout') }}" class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <span x-text="$t('cart.checkout')"></span> <x-icon name="arrow-right" :size="18" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-layout.public>
