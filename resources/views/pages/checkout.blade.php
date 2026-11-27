<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data="checkoutPage()">
        {{-- Success state --}}
        <div x-show="done" x-cloak class="mx-auto max-w-lg">
            <div class="surface-card rounded-2xl border p-8 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-50 text-success-500 dark:bg-success-500/15">
                    <x-icon name="check-circle" :size="32" />
                </span>
                <h1 class="mt-5 text-2xl font-bold text-heading" x-text="$t('checkout.done.title')"></h1>
                <p class="mt-2 text-sm text-muted" x-text="$t('checkout.done.subtitle')"></p>
                <div class="mt-5 rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
                    <p class="text-xs text-muted" x-text="$t('checkout.done.code')"></p>
                    <p class="mt-1 font-mono text-lg font-bold text-heading" x-text="orderCode"></p>
                </div>
                <a href="{{ route('tickets') }}" class="mt-6 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                    <x-icon name="ticket" :size="18" /> <span x-text="$t('checkout.done.viewTickets')"></span>
                </a>
            </div>
        </div>

        {{-- Empty cart guard --}}
        <div x-show="!done && $store.cart.items.length === 0" x-cloak class="surface-card flex flex-col items-center gap-3 rounded-2xl border py-16 text-center">
            <p class="text-base font-semibold text-heading" x-text="$t('cart.empty')"></p>
            <a href="{{ route('events') }}" class="mt-2 flex h-11 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white" x-text="$t('cart.explore')"></a>
        </div>

        {{-- Form --}}
        <div x-show="!done && $store.cart.items.length > 0" class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <form @submit.prevent="placeOrder()" class="space-y-6 lg:col-span-2">
                <h1 class="text-3xl font-bold text-heading" x-text="$t('checkout.title')"></h1>

                {{-- Buyer --}}
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('checkout.buyer')"></h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.name')"></span>
                            <input x-model="form.buyerName" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.email')"></span>
                            <input type="email" x-model="form.buyerEmail" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.phone')"></span>
                            <input x-model="form.phone" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.cpf')"></span>
                            <input x-model="form.cpf" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                    </div>
                </div>

                {{-- Payment --}}
                <div class="surface-card rounded-2xl border p-5">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('checkout.payment')"></h2>
                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @foreach (['card' => 'credit-card', 'pix' => 'qr-code', 'boleto' => 'file-text'] as $pm => $icon)
                            <button type="button" @click="form.payment = '{{ $pm }}'"
                                class="flex flex-col items-center gap-2 rounded-xl border p-4 text-sm font-medium transition"
                                :class="form.payment === '{{ $pm }}' ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                                <x-icon name="{{ $icon }}" :size="20" /> <span x-text="$t('checkout.{{ $pm }}')"></span>
                            </button>
                        @endforeach
                    </div>

                    {{-- Card fields --}}
                    <div x-show="form.payment === 'card'" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.cardNumber')"></span>
                            <input x-model="form.cardNumber" placeholder="0000 0000 0000 0000" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.cardName')"></span>
                            <input x-model="form.cardName" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.cardExpiry')"></span>
                            <input x-model="form.cardExpiry" placeholder="MM/AA" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('checkout.cardCvv')"></span>
                            <input x-model="form.cardCvv" placeholder="000" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                        </label>
                    </div>
                    <p x-show="form.payment === 'pix'" class="mt-4 rounded-lg bg-brand-50 p-3 text-sm text-brand-700 dark:bg-brand-500/10 dark:text-brand-400" x-text="$t('checkout.pixInfo')"></p>
                    <p x-show="form.payment === 'boleto'" class="mt-4 rounded-lg bg-warning-50 p-3 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-500" x-text="$t('checkout.boletoInfo')"></p>
                </div>
            </form>

            {{-- Summary --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="surface-card rounded-2xl border p-5">
                    <h3 class="text-lg font-bold text-heading" x-text="$t('checkout.summary')"></h3>
                    <ul class="mt-4 space-y-3">
                        <template x-for="item in $store.cart.items" :key="item.id">
                            <li class="flex justify-between gap-3 text-sm">
                                <span class="text-body">
                                    <span class="font-medium" x-text="item.qty + 'x ' + item.tierName"></span>
                                    <span class="block text-xs text-muted" x-text="item.eventTitle"></span>
                                </span>
                                <span class="font-medium text-heading" x-text="$currency(item.price * item.qty)"></span>
                            </li>
                        </template>
                    </ul>
                    <dl class="mt-4 space-y-2 border-t border-themed pt-4 text-sm">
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
                    <button type="button" @click="placeOrder()"
                        class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="check" :size="18" /> <span x-text="$t('checkout.placeOrder')"></span>
                    </button>
                </div>
            </aside>
        </div>
    </section>

    @push('scripts')
        <script>
            function checkoutPage() {
                return {
                    done: false,
                    orderCode: '',
                    form: { buyerName: '', buyerEmail: '', phone: '', cpf: '', payment: 'card',
                        cardNumber: '', cardName: '', cardExpiry: '', cardCvv: '' },
                    init() {
                        const u = $store.auth.user;
                        if (u) { this.form.buyerName = u.name || ''; this.form.buyerEmail = u.email || ''; }
                    },
                    placeOrder() {
                        if ($store.cart.items.length === 0) return;
                        if (!this.form.buyerName.trim() || !this.form.buyerEmail.trim()) {
                            $store.ui.notifyError($t('checkout.validation.required'));
                            return;
                        }
                        const result = $store.events.checkout({
                            buyerName: this.form.buyerName,
                            buyerEmail: this.form.buyerEmail,
                            payment: this.form.payment,
                            items: JSON.parse(JSON.stringify($store.cart.items)),
                        });
                        this.orderCode = result.order.code;
                        $store.cart.clear();
                        this.done = true;
                        $store.ui.notifySuccess($t('checkout.success'));
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
