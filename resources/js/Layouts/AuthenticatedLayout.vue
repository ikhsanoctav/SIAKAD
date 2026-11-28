<script setup>
import { ref, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';
import AppTopbar from '@/Components/AppTopbar.vue';

const props = defineProps({
    activeMenu: {
        type: String,
        default: 'dashboard',
    },
    menuTitle: {
        type: String,
        default: 'Portal Mahasiswa',
    },
    studentProfile: {
        type: Object,
        default: () => ({
            npm: '-',
            name: 'Pengguna SIAKAD',
            faculty: 'UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA',
            major: '-',
            semester: 'Aktif',
            group: 'UKRI',
            dosen_wali: '-',
        }),
    },
    headerBadge: {
        type: String,
        default: '',
    },
    headerSubtitle: {
        type: String,
        default: '',
    },
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

const emit = defineEmits(['update:activeMenu', 'openHotline', 'openAccount']);

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

const isSidebarCollapsed = ref(false);
const isMobileSidebarOpen = ref(false);

const handleMenuSelect = (menuKey) => {
    isMobileSidebarOpen.value = false;
    emit('update:activeMenu', menuKey);
};

const computedBadge = computed(() => {
    if (props.headerBadge) return props.headerBadge;
    if (authUser.value?.role_label) return `${authUser.value.role_label.toUpperCase()} • SIAKAD`;
    return 'PORTAL MAHASISWA • SIAKAD';
});

const roleBadgeTheme = computed(() => {
    switch (authUser.value?.role) {
        case 'superadmin': return 'bg-purple-900 text-white';
        case 'akademik': return 'bg-sky-900 text-white';
        case 'admin_siakad':
        case 'admin': return 'bg-rose-900 text-white';
        case 'tu': return 'bg-teal-900 text-white';
        case 'keuangan': return 'bg-amber-800 text-white';
        case 'admin_wr2': return 'bg-orange-800 text-white';
        case 'admin_wr3': return 'bg-emerald-900 text-white';
        case 'dosen': return 'bg-red-800 text-white';
        case 'asisten_dosen': return 'bg-cyan-800 text-white';
        default: return 'bg-slate-900 text-white';
    }
});

const computedSubtitle = computed(() => {
    if (props.headerSubtitle) return props.headerSubtitle;
    if (authUser.value) {
        if (authUser.value.role === 'mahasiswa') {
            return `NPM: ${props.studentProfile?.npm || authUser.value.username} • Universitas Kebangsaan Republik Indonesia • Fakultas Ilmu Komputer dan Sistem Informasi`;
        }
        if (['dosen', 'asisten_dosen', 'asdos'].includes(authUser.value.role)) {
            return `NIDN/NIP: ${authUser.value.username} • Dosen / Tenaga Pengajar • Universitas Kebangsaan Republik Indonesia`;
        }
        return `Universitas Kebangsaan Republik Indonesia • Sistem Informasi Akademik & Perwalian Terpadu`;
    }
    const profile = page.props.auth?.profile;
    return `NPM: ${props.studentProfile?.npm || profile?.npm || '-'} • Universitas Kebangsaan Republik Indonesia • ${props.studentProfile?.faculty || profile?.faculty || 'Fakultas Ilmu Komputer dan Sistem Informasi'}`;
});
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-slate-50 text-slate-800 font-sans antialiased selection:bg-red-800 selection:text-white">
        <Head :title="`${menuTitle} - SIAKAD UKRI`" />

        <!-- Backdrop untuk Mobile Sidebar -->
        <div
            v-if="isMobileSidebarOpen"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 md:hidden"
            @click="isMobileSidebarOpen = false"
        ></div>

        <!-- Sidebar Komponen (Tampilan Desktop Sticky & Mobile Drawer) -->
        <div
            :class="[
                isMobileSidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0',
                'fixed md:static inset-y-0 left-0 z-50 transition-transform duration-200 ease-in-out md:flex md:h-screen shrink-0'
            ]"
        >
            <Sidebar
                :model-value="activeMenu"
                :collapsed="isSidebarCollapsed"
                @update:model-value="handleMenuSelect"
                @update:collapsed="isSidebarCollapsed = $event"
                @close-mobile="isMobileSidebarOpen = false"
                @open-hotline="$emit('openHotline')"
                @open-account="$emit('openAccount')"
            />
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex flex-1 flex-col min-w-0 overflow-hidden">
            <!-- Topbar (LMS-UKRI Solid Surface + Military Crimson) -->
            <AppTopbar
                :active-menu="activeMenu"
                :menu-title="menuTitle"
                :is-sidebar-collapsed="isSidebarCollapsed"
                :student-profile="studentProfile"
                :stats="stats"
                @toggle-sidebar="isSidebarCollapsed = !isSidebarCollapsed"
                @toggle-mobile-sidebar="isMobileSidebarOpen = !isMobileSidebarOpen"
                @select-menu="handleMenuSelect"
                @open-account="$emit('openAccount')"
            />

            <!-- Main Content Scroll Area -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-[1600px] space-y-6">
                    <!-- Standard LMS-UKRI Page Header Banner -->
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-slate-200 pb-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span :class="['inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-black tracking-wide', roleBadgeTheme]">
                                    {{ computedBadge }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                    SIAKAD UKRI Aktif
                                </span>
                                <span class="text-xs font-semibold text-slate-500">
                                    Semester Genap 2025/2026
                                </span>
                            </div>

                            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                                {{ menuTitle }}
                            </h1>
                            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                                {{ computedSubtitle }}
                            </p>
                        </div>

                        <!-- Right Header Action Badges (Role-Aware) -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span v-if="authUser?.scope_level && authUser.scope_level !== 'global'" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-xs font-black text-teal-900 shadow-xs">
                                <span>🏢</span>
                                <span>{{ authUser.scope_label }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-xs">
                                <span class="text-red-700">🏛️</span>
                                <span>Kampus UKRI Bandung</span>
                            </span>
                            <button
                                v-if="authUser?.role === 'mahasiswa'"
                                type="button"
                                @click="$emit('openHotline')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold transition shadow-xs cursor-pointer"
                            >
                                <span>💬</span>
                                <span>Hotline SIAKAD</span>
                            </button>
                        </div>
                    </div>

                    <!-- Impersonation Banner (PRD 8.1 Superadmin Override) -->
                    <div
                        v-if="$page.props.auth?.user?.is_impersonating"
                        class="p-3.5 rounded-2xl bg-amber-950 text-amber-100 border border-amber-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm"
                    >
                        <div class="flex items-center gap-2.5 text-xs font-bold">
                            <span class="text-lg">🕵️</span>
                            <span>
                                Mode Impersonate Aktif: Anda sedang melihat sistem sebagai
                                <strong class="text-white underline">{{ $page.props.auth.user.name }}</strong>
                                ({{ $page.props.auth.user.role_label }}). Seluruh aksi tercatat di Audit Log.
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="$inertia.post(route('siakad.superadmin.stop-impersonate'))"
                            class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition shrink-0 cursor-pointer"
                        >
                            Kembali ke Superadmin
                        </button>
                    </div>

                    <!-- Flash Notification -->
                    <div
                        v-if="$page.props.flash?.success"
                        class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-between shadow-2xs"
                    >
                        <div class="flex items-center gap-2 text-xs font-bold">
                            <span class="text-lg">✅</span>
                            <span>{{ $page.props.flash.success }}</span>
                        </div>
                        <span class="text-[11px] font-mono text-emerald-700">Tersinkronisasi ke API Gateway</span>
                    </div>

                    <!-- Page View Slot -->
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>
