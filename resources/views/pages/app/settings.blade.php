<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="mb-6 flex gap-1 border-b border-themed">
            @foreach (['profile', 'organization', 'notifications'] as $t)
                <button type="button" @click="tab = '{{ $t }}'"
                    class="border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === '{{ $t }}' ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'"
                    x-text="$t('settings.tabs.{{ $t }}')"></button>
            @endforeach
        </div>

        {{-- Profile --}}
        <div x-show="tab === 'profile'" class="surface-card max-w-2xl rounded-2xl border p-6">
            <form @submit.prevent="saveProfile()" class="space-y-4">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.name')"></span>
                    <input x-model="profile.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.email')"></span>
                    <input type="email" x-model="profile.email" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.profile.role')"></span>
                    <input x-model="profile.role" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>
        </div>

        {{-- Organization --}}
        <div x-show="tab === 'organization'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <form @submit.prevent="saveOrg()" class="space-y-4">
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.organization.name')"></span>
                    <input x-model="org.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.organization.document')"></span>
                    <input x-model="org.document" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-sm font-medium text-body" x-text="$t('settings.organization.site')"></span>
                    <input x-model="org.site" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </label>
                <button type="submit" class="h-11 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('settings.organization.save')"></button>
            </form>
        </div>

        {{-- Notifications --}}
        <div x-show="tab === 'notifications'" x-cloak class="surface-card max-w-2xl rounded-2xl border p-6">
            <ul class="divide-y divide-themed">
                @foreach (['sales', 'checkin', 'weekly', 'marketing'] as $n)
                    <li class="flex items-center justify-between py-3">
                        <span class="text-sm text-body" x-text="$t('settings.notifications.{{ $n }}')"></span>
                        <button type="button" @click="notif.{{ $n }} = !notif.{{ $n }}; persist()"
                            class="relative h-6 w-11 rounded-full transition" :class="notif.{{ $n }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="notif.{{ $n }} ? 'translate-x-5' : ''"></span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 'profile',
                    profile: { name: '', email: '', role: '' },
                    org: { name: '', document: '', site: '' },
                    notif: { sales: true, checkin: true, weekly: false, marketing: false },
                    init() {
                        const u = $store.auth.user || {};
                        this.profile = { name: u.name || '', email: u.email || '', role: u.role || 'Organizadora' };
                        this.org.name = u.organization || '';
                    },
                    saveProfile() {
                        $store.auth.updateProfile({ name: this.profile.name, email: this.profile.email, role: this.profile.role });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                    saveOrg() {
                        $store.auth.updateProfile({ organization: this.org.name });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                    persist() { $store.ui.notifySuccess($t('settings.saved')); },
                };
            }
        </script>
    @endpush
</x-layout.app>
