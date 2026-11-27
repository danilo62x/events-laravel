<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="manageEvents()">
        <x-app.page-header title="manage.title" subtitle="manage.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" /> <span x-text="$t('manage.newEvent')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed bg-gray-50 text-muted dark:bg-gray-900/40">
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.event')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.date')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.city')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.sold')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('manage.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="ev in events" :key="ev.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                            <img :src="ev.cover" :alt="ev.title" class="h-full w-full object-cover" />
                                        </div>
                                        <span class="font-medium text-heading" x-text="ev.title"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$date(ev.date)"></td>
                                <td class="px-5 py-3 text-muted" x-text="ev.city"></td>
                                <td class="px-5 py-3"><x-events.status-pill status="ev.status" kind="event" /></td>
                                <td class="px-5 py-3 text-muted" x-text="soldFor(ev.id)"></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a :href="`/app/eventos/${ev.id}`" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800" :title="$t('manage.manageSales')">
                                            <x-icon name="bar-chart" :size="16" />
                                        </a>
                                        <button type="button" @click="openEdit(ev)" class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800" :title="$t('common.edit')">
                                            <x-icon name="edit" :size="16" />
                                        </button>
                                        <button type="button" x-show="ev.status !== 'published'" @click="publish(ev.id)" class="flex h-8 items-center gap-1 rounded-lg px-2 text-xs font-medium text-success-600 hover:bg-success-50 dark:hover:bg-success-500/10" x-text="$t('manage.publish')"></button>
                                        <button type="button" x-show="ev.status === 'published'" @click="end(ev.id)" class="flex h-8 items-center gap-1 rounded-lg px-2 text-xs font-medium text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10" x-text="$t('manage.unpublish')"></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="background-color: rgba(0,0,0,0.5)" @click.self="modalOpen = false">
            <div class="surface-card max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-heading" x-text="editing ? $t('manage.editTitle') : $t('manage.createTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.title')"></span>
                        <input x-model="form.title" required class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.category')"></span>
                        <select x-model="form.category" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                            <template x-for="c in window.evHelpers.categories()" :key="c">
                                <option :value="c" x-text="$t('categories.' + c)"></option>
                            </template>
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.date')"></span>
                        <input type="datetime-local" x-model="form.date" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.venue')"></span>
                        <input x-model="form.venue" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.city')"></span>
                        <input x-model="form.city" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.address')"></span>
                        <input x-model="form.address" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.organizer')"></span>
                        <input x-model="form.organizer" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </label>
                    <label class="block sm:col-span-2">
                        <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('manage.form.description')"></span>
                        <textarea x-model="form.description" rows="3" class="w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body focus-ring"></textarea>
                    </label>
                    <div class="flex justify-end gap-2 sm:col-span-2">
                        <button type="button" @click="modalOpen = false" class="h-11 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function manageEvents() {
                return {
                    modalOpen: false,
                    editing: null,
                    form: {},
                    get events() { return $store.events.events; },
                    soldFor(eventId) {
                        return $store.events.tiers.filter(t => t.eventId === eventId).reduce((s, t) => s + t.sold, 0);
                    },
                    openCreate() {
                        this.editing = null;
                        this.form = { title: '', category: 'show', date: '', venue: '', city: '', address: '', organizer: '', description: '' };
                        this.modalOpen = true;
                    },
                    openEdit(ev) {
                        this.editing = ev.id;
                        this.form = { title: ev.title, category: ev.category, date: (ev.date || '').slice(0, 16), venue: ev.venue, city: ev.city, address: ev.address, organizer: ev.organizer, description: ev.description };
                        this.modalOpen = true;
                    },
                    save() {
                        if (!this.form.title.trim()) { $store.ui.notifyError($t('manage.validation.required')); return; }
                        const data = { ...this.form, date: this.form.date ? new Date(this.form.date).toISOString() : undefined };
                        if (this.editing) {
                            $store.events.updateEvent(this.editing, data);
                            $store.ui.notifySuccess($t('manage.updated'));
                        } else {
                            $store.events.createEvent(data);
                            $store.ui.notifySuccess($t('manage.created'));
                        }
                        this.modalOpen = false;
                    },
                    publish(id) { $store.events.publishEvent(id); $store.ui.notifySuccess($t('manage.published')); },
                    end(id) { $store.events.endEvent(id); $store.ui.notifyWarning($t('manage.ended')); },
                };
            }
        </script>
    @endpush
</x-layout.app>
