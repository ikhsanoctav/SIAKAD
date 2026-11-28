<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import AppNotifications from '@/Components/AppNotifications.vue';

const props = defineProps({
    activeMenu: {
        type: String,
        default: 'dashboard',
    },
    menuTitle: {
        type: String,
        default: 'SIAKAD UKRI',
    },
    isSidebarCollapsed: {
        type: Boolean,
        default: false,
    },
    studentProfile: {
        type: Object,
        default: () => ({
            npm: '-',
            name: 'Pengguna SIAKAD',
            faculty: 'UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA',
            major: '-',
        }),
    },
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

const emit = defineEmits(['toggleSidebar', 'toggleMobileSidebar', 'selectMenu', 'openAccount']);

const page = usePage();
const showProfileDropdown = ref(false);

const authUser = computed(() => page.props.auth?.user);
const roleLabel = computed(() => authUser.value?.role_label || 'Mahasiswa');
const roleAccentBg = computed(() => {
    switch (authUser.value?.role) {
        case 'superadmin': return 'bg-purple-700';
        case 'akademik': return 'bg-sky-700';
        case 'admin_siakad':
        case 'admin': return 'bg-rose-700';
        case 'tu': return 'bg-teal-700';
        case 'keuangan': return 'bg-amber-700';
        case 'admin_wr2': return 'bg-orange-700';
        case 'admin_wr3': return 'bg-emerald-700';
        case 'dosen': return 'bg-red-700';
        case 'asisten_dosen': return 'bg-cyan-700';
        default: return 'bg-red-600';
    }
});

const handleMenuSelect = (menuKey) => {
    showProfileDropdown.value = false;
    emit('selectMenu', menuKey);
    const routeMap = {
        dashboard: 'siakad.dashboard',
        biodata: 'siakad.biodata',
        dhs: 'siakad.dhs',
        history_pembayaran: 'siakad.history-pembayaran',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        kartu_ujian: 'siakad.kartu-ujian',
        kehadiran: 'siakad.kehadiran',
        khs: 'siakad.khs',
        krs: 'siakad.krs',
        pengajuan_cuti: 'siakad.pengajuan-cuti',
        perjanjian_pembayaran: 'siakad.perjanjian-pembayaran',
        perwalian: 'siakad.perwalian',
        api: 'siakad.api-gateway',
        superadmin_users: 'siakad.superadmin.users',
        audit_logs: 'siakad.superadmin.audit-logs',
        periode_nilai: 'siakad.akademik.periode-nilai',
        koreksi_presensi: 'siakad.akademik.koreksi-presensi',
        helpdesk: 'siakad.admin.helpdesk',
        layanan_surat: 'siakad.tu.layanan-surat',
        tu_nilai: 'siakad.tu.nilai',
        keuangan_tagihan: 'siakad.keuangan.tagihan',
        keuangan_dispensasi: 'siakad.keuangan.dispensasi',
        wr2_tunggakan: 'siakad.wr2.tunggakan',
        wr2_dispensasi: 'siakad.wr2.dispensasi',
        wr3_cari: 'siakad.wr3.cari-mahasiswa',
        dosen_penilaian: 'siakad.dosen.penilaian',
        dosen_asdos: 'siakad.dosen.asisten-dosen',
        asdos_nilai_draft: 'siakad.asdos.nilai-draft',
    };
    if (routeMap[menuKey] && typeof route === 'function') {
        router.visit(route(routeMap[menuKey]));
    }
};

const handleOpenAccount = () => {
    showProfileDropdown.value = false;
    emit('openAccount');
};

const handleSwitchRole = (roleKey) => {
    showProfileDropdown.value = false;
    router.post(route('siakad.role.switch'), { role: roleKey });
};
</script>

<template>
    <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-red-100 bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:px-8 shadow-sm shadow-red-500/5 shrink-0">
        <!-- Left Side: Sidebar Toggle Button & Campus Badge / Breadcrumb -->
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Sidebar Toggle Button Desktop -->
            <button
                type="button"
                @click="$emit('toggleSidebar')"
                class="hidden md:inline-flex rounded-xl border border-slate-200 p-2.5 text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-600 transition focus:outline-none shadow-sm cursor-pointer"
                :title="isSidebarCollapsed ? 'Buka Sidebar' : 'Tutup / Ciutkan Sidebar'"
            >
                <svg v-if="!isSidebarCollapsed" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
                <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Mobile Hamburger -->
            <button
                type="button"
                @click="$emit('toggleMobileSidebar')"
                class="md:hidden rounded-xl border border-slate-200 p-2 text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-600 transition focus:outline-none shadow-sm cursor-pointer"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Campus & System Badge -->
            <div class="flex items-center gap-2.5">
                <span class="rounded-lg bg-red-50 border border-red-200 px-3 py-1 text-xs font-black text-red-700">
                    SIAKAD UKRI
                </span>
                <div class="hidden sm:flex flex-col">
                    <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-400">
                        <span>Portal {{ roleLabel }}</span>
                        <span>/</span>
                        <span class="text-red-700 font-black uppercase">{{ menuTitle || activeMenu }}</span>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">
                        Sistem Informasi Akademik & Perwalian Terintegrasi
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Side: Status, Notifikasi & User Dropdown -->
        <div class="flex items-center gap-2.5 sm:gap-4">
            <!-- Active Semester Badge -->
            <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50/80">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <div class="flex flex-col text-left">
                    <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 leading-none">Semester Aktif</span>
                    <span class="text-xs font-black text-slate-800 leading-tight">T.A. {{ stats.academic_year || '2025/2026' }} {{ stats.semester || 'Genap' }}</span>
                </div>
            </div>

            <!-- Interactive Notification Center -->
            <AppNotifications @navigate="$emit('selectMenu', $event)" />

            <!-- User Profile Dropdown Menu (LMS UKRI style) -->
            <div v-if="page.props.auth?.user" class="relative">
                <button
                    type="button"
                    @click="showProfileDropdown = !showProfileDropdown"
                    class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white p-1.5 sm:px-3 sm:py-2 text-sm font-bold text-slate-800 hover:border-red-300 hover:bg-red-50/50 transition focus:outline-none cursor-pointer"
                >
                    <div :class="['flex h-8 w-8 items-center justify-center rounded-lg text-xs font-black text-white shadow-sm overflow-hidden', roleAccentBg]">
                        <img
                            v-if="studentProfile.avatar"
                            :src="studentProfile.avatar"
                            :alt="studentProfile.name"
                            class="h-full w-full object-cover"
                        />
                        <span v-else>{{ page.props.auth.user.name.charAt(0) }}</span>
                    </div>
                    <span class="hidden md:inline-block max-w-[130px] truncate text-xs font-bold text-slate-800">
                        {{ page.props.auth.user.name }}
                    </span>
                    <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': showProfileDropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Backdrop Popover -->
                <div
                    v-if="showProfileDropdown"
                    class="fixed inset-0 z-40 bg-transparent"
                    @click="showProfileDropdown = false"
                ></div>

                <!-- Dropdown Menu Content -->
                <div
                    v-if="showProfileDropdown"
                    class="absolute right-0 mt-2 w-72 rounded-2xl bg-white border border-slate-200 shadow-2xl py-2 z-50 animate-in fade-in slide-in-from-top-1 duration-150"
                >
                    <div class="border-b border-slate-100 bg-slate-50/90 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Masuk sebagai {{ roleLabel }}</p>
                        <p class="truncate text-xs font-black text-slate-900 mt-0.5">{{ page.props.auth.user.name }}</p>
                        <p class="truncate text-[11px] font-mono text-slate-500 font-bold">User: {{ page.props.auth.user.username }}</p>
                        <div class="mt-2 flex items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold border bg-red-100 text-red-800 border-red-200">
                                {{ roleLabel }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200">
                                ✓ Aktif
                            </span>
                        </div>
                    </div>

                    <div class="p-1 space-y-0.5 text-xs text-slate-700">
                        <!-- Multi-Role Switcher (PRD 6.4 & 6.5) -->
                        <div v-if="(authUser?.available_roles || []).length > 1" class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1.5">
                                Ganti Peran Aktif ({{ authUser.available_roles.length }} Peran)
                            </p>
                            <div class="flex flex-wrap gap-1">
                                <button
                                    v-for="r in authUser.available_roles"
                                    :key="r.key"
                                    type="button"
                                    @click="handleSwitchRole(r.key)"
                                    :class="[
                                        authUser.role === r.key
                                            ? 'bg-red-700 text-white border-red-700'
                                            : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-red-50 hover:text-red-700',
                                        'px-2 py-1 rounded-lg text-[10px] font-bold border transition cursor-pointer'
                                    ]"
                                >
                                    {{ r.label }}
                                </button>
                            </div>
                        </div>

                        <!-- Quick Links Spesifik Role -->
                        <template v-if="authUser?.role === 'superadmin'">
                            <button type="button" @click="handleMenuSelect('superadmin_users')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-purple-50 hover:text-purple-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>👥</span><span>Manajemen User &amp; Role</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('audit_logs')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-purple-50 hover:text-purple-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📜</span><span>Audit Log &amp; Override</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'akademik'">
                            <button type="button" @click="handleMenuSelect('periode_nilai')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-sky-50 hover:text-sky-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>🔒</span><span>Periode &amp; Kunci Nilai</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('koreksi_presensi')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-sky-50 hover:text-sky-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📋</span><span>Koreksi Presensi</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'admin_siakad' || authUser?.role === 'admin'">
                            <button type="button" @click="handleMenuSelect('helpdesk')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-rose-50 hover:text-rose-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>🎫</span><span>Helpdesk &amp; Tiket</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('api')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-rose-50 hover:text-rose-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>⚡</span><span>REST API Gateway</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'tu'">
                            <button type="button" @click="handleMenuSelect('layanan_surat')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-teal-50 hover:text-teal-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>🖨️</span><span>Layanan Surat &amp; QR</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('tu_nilai')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-teal-50 hover:text-teal-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📊</span><span>Nilai &amp; Ekspor (TU)</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'keuangan'">
                            <button type="button" @click="handleMenuSelect('keuangan_tagihan')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-amber-50 hover:text-amber-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>💰</span><span>Tagihan &amp; Kuitansi</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('keuangan_dispensasi')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-amber-50 hover:text-amber-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>✅</span><span>Validasi Dispensasi</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'admin_wr2'">
                            <button type="button" @click="handleMenuSelect('wr2_tunggakan')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-orange-50 hover:text-orange-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>💸</span><span>Pemantauan Tunggakan</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('wr2_dispensasi')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-orange-50 hover:text-orange-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📝</span><span>Dispensasi WR II</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'admin_wr3'">
                            <button type="button" @click="handleMenuSelect('wr3_cari')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-emerald-50 hover:text-emerald-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>🔍</span><span>Cari Mahasiswa (NPM)</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'dosen'">
                            <button type="button" @click="handleMenuSelect('perwalian')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>👥</span><span>Perwalian &amp; ACC KRS</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('dosen_penilaian')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📝</span><span>Penilaian &amp; Finalisasi</span>
                            </button>
                        </template>
                        <template v-else-if="authUser?.role === 'asisten_dosen'">
                            <button type="button" @click="handleMenuSelect('kehadiran')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-cyan-50 hover:text-cyan-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>📋</span><span>Presensi Kelas</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('asdos_nilai_draft')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-cyan-50 hover:text-cyan-800 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span>✏️</span><span>Input Nilai Draft</span>
                            </button>
                        </template>
                        <template v-else>
                            <button type="button" @click="handleMenuSelect('biodata')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span class="text-slate-400">👤</span><span>Biodata Mahasiswa</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('history_pembayaran')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span class="text-slate-400">💳</span><span>Riwayat Pembayaran</span>
                            </button>
                            <button type="button" @click="handleMenuSelect('dhs')" class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer">
                                <span class="text-slate-400">📊</span><span>Data Hasil Studi (DHS)</span>
                            </button>
                        </template>
                        <button
                            type="button"
                            @click="handleOpenAccount"
                            class="w-full rounded-xl px-3 py-2 text-left hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 font-bold transition cursor-pointer"
                        >
                            <span class="text-slate-400">⚙️</span>
                            <span>Pengaturan Akun</span>
                        </button>
                    </div>

                    <div class="p-1 border-t border-slate-100 mt-1">
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="w-full rounded-xl px-3 py-2 text-left text-xs font-bold text-red-600 hover:bg-red-50 hover:text-red-700 flex items-center gap-2.5 transition cursor-pointer"
                        >
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar Sistem</span>
                        </Link>
                    </div>
                </div>
            </div>
            <div v-else class="pl-2 border-l border-slate-200">
                <Link
                    :href="route('login')"
                    class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-xs shadow-sm transition"
                >
                    <span>Masuk</span>
                    <span>&rarr;</span>
                </Link>
            </div>
        </div>
    </header>
</template>
