<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="checkinPage()">
        <x-app.page-header title="checkin.title" subtitle="checkin.subtitle" />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Scanner --}}
            <div class="surface-card rounded-2xl border p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="scan" :size="22" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-heading" x-text="$t('checkin.scannerTitle')"></h2>
                        <p class="text-sm text-muted" x-text="$t('checkin.scannerDesc')"></p>
                    </div>
                </div>

                <form @submit.prevent="validate()" class="mt-5 flex gap-2">
                    <input x-model="code" x-ref="input" :placeholder="$t('checkin.placeholder')"
                        class="h-12 flex-1 rounded-lg border border-themed bg-transparent px-4 font-mono text-sm text-body focus-ring" />
                    <button type="submit" class="flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="check" :size="18" /> <span x-text="$t('checkin.validate')"></span>
                    </button>
                </form>

                {{-- Result --}}
                <template x-if="result">
                    <div class="mt-5 rounded-xl border p-4"
                        :class="{
                            'border-success-200 bg-success-50 dark:border-success-500/30 dark:bg-success-500/10': result.kind === 'ok',
                            'border-warning-200 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/10': result.kind === 'already',
                            'border-error-200 bg-error-50 dark:border-error-500/30 dark:bg-error-500/10': result.kind === 'notfound',
                        }">
                        <p class="flex items-center gap-2 text-sm font-semibold"
                            :class="{ 'text-success-700 dark:text-success-500': result.kind === 'ok', 'text-warning-700 dark:text-warning-500': result.kind === 'already', 'text-error-600 dark:text-error-500': result.kind === 'notfound' }">
                            <x-icon name="check-circle" :size="18" x-show="result.kind === 'ok'" />
                            <x-icon name="info" :size="18" x-show="result.kind !== 'ok'" />
                            <span x-text="result.message"></span>
                        </p>
                        <template x-if="result.ticket">
                            <div class="mt-2 text-sm text-body">
                                <p class="font-medium text-heading" x-text="result.ticket.attendeeName"></p>
                                <p class="text-muted" x-text="result.ticket.eventTitle + ' · ' + result.ticket.tierName"></p>
                            </div>
                        </template>
                    </div>
                </template>

                <p class="mt-4 text-xs text-muted" x-text="$t('checkin.tryCode')"></p>
            </div>

            {{-- Recent check-ins --}}
            <div class="surface-card rounded-2xl border p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('checkin.recentTitle')"></h2>
                <ul class="mt-4 divide-y divide-themed">
                    <template x-for="t in recent" :key="t.id">
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-500 dark:bg-success-500/15">
                                <x-icon name="check" :size="16" />
                            </span>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-heading" x-text="t.attendeeName"></p>
                                <p class="text-xs text-muted" x-text="t.eventTitle + ' · ' + t.tierName"></p>
                            </div>
                            <span class="font-mono text-xs text-muted" x-text="t.code"></span>
                        </li>
                    </template>
                    <template x-if="recent.length === 0">
                        <li class="py-8 text-center text-sm text-muted" x-text="$t('common.noResults')"></li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function checkinPage() {
                return {
                    code: '',
                    result: null,
                    get recent() {
                        return $store.events.tickets.filter(t => t.checkedIn).slice(0, 8);
                    },
                    validate() {
                        const input = this.code.trim();
                        if (!input) return;
                        const r = $store.events.checkInTicket(input);
                        if (r.ok) {
                            this.result = { kind: 'ok', message: $t('checkin.validated'), ticket: r.ticket };
                            $store.ui.notifySuccess($t('checkin.success'));
                        } else if (r.reason === 'already') {
                            this.result = { kind: 'already', message: $t('checkin.already'), ticket: r.ticket };
                            $store.ui.notifyWarning($t('checkin.alreadyToast'));
                        } else {
                            this.result = { kind: 'notfound', message: $t('checkin.notfound'), ticket: null };
                            $store.ui.notifyError($t('checkin.notfoundToast'));
                        }
                        this.code = '';
                        this.$refs.input.focus();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
