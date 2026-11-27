<x-layout.public :pageTitle="$pageTitle ?? null">
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ sent: false, form: { name: '', email: '', subject: '', message: '' },
        submit() {
            if (!this.form.name.trim() || !this.form.email.trim() || !this.form.message.trim()) {
                $store.ui.notifyError($t('contact.validation.required'));
                return;
            }
            this.sent = true;
            $store.ui.notifySuccess($t('contact.success'));
            this.form = { name: '', email: '', subject: '', message: '' };
        } }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mx-auto mt-10 grid max-w-5xl grid-cols-1 gap-8 lg:grid-cols-3">
            <form @submit.prevent="submit()" class="surface-card space-y-4 rounded-2xl border p-6 lg:col-span-2">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('contact.name')"></span>
                        <input x-model="form.name" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('contact.email')"></span>
                        <input type="email" x-model="form.email" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                </div>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('contact.subject')"></span>
                    <input x-model="form.subject" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('contact.message')"></span>
                    <textarea x-model="form.message" rows="5" required class="w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body focus-ring"></textarea>
                </label>
                <button type="submit" class="flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="18" /> <span x-text="$t('contact.send')"></span>
                </button>
            </form>

            <aside class="surface-card rounded-2xl border p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                <ul class="mt-4 space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="mail" :size="16" /></span>
                        <div><p class="font-medium text-heading" x-text="$t('contact.email')"></p><p class="text-muted">contato@eventix.com</p></div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="phone" :size="16" /></span>
                        <div><p class="font-medium text-heading" x-text="$t('contact.phone')"></p><p class="text-muted">+55 11 4000-2026</p></div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="map-pin" :size="16" /></span>
                        <div><p class="font-medium text-heading" x-text="$t('contact.address')"></p><p class="text-muted">Av. Paulista, 1000 — São Paulo</p></div>
                    </li>
                </ul>
            </aside>
        </div>
    </section>
</x-layout.public>
