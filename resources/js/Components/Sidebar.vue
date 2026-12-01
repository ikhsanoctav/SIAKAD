<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const props = defineProps({
    modelValue: {
        type: String,
        default: 'dashboard',
    },
    collapsed: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'update:collapsed', 'closeMobile', 'openHotline', 'openAccount']);

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

// NPM / Username to display
const displayNpm = computed(() => {
    return authUser.value?.username || page.props.auth?.profile?.npm || '-';
});

// Dropdown state for User Profile in Sidebar
const userMenuOpen = ref(true);

const toggleCollapse = () => {
    emit('update:collapsed', !props.collapsed);
};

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

const selectMenu = (menuKey) => {
    if (menuKey === 'hotline') {
        emit('openHotline');
        return;
    }
    emit('update:modelValue', menuKey);
    if (routeMap[menuKey] && typeof route === 'function') {
        router.visit(route(routeMap[menuKey]));
    }
};

// Role badge configuration matching all 8 SIAKAD roles
const roleBadge = computed(() => {
    switch (authUser.value?.role) {
        case 'superadmin':
            return {
                label: 'Super Admin',
                short: 'SUPER',
                class: 'bg-purple-100 text-purple-900 border-purple-300',
                subBrand: 'Panel Super Admin • SIAKAD'
            };
        case 'akademik':
        case 'admin_akademik':
            return {
                label: 'Akademik (BAAK)',
                short: 'BAAK',
                class: 'bg-sky-100 text-sky-900 border-sky-300',
                subBrand: 'Biro Administrasi Akademik • BAAK'
            };
        case 'admin_siakad':
        case 'admin':
            return {
                label: 'Admin SIAKAD',
                short: 'PUSKOM',
                class: 'bg-rose-100 text-rose-900 border-rose-300',
                subBrand: 'Pusat Komputer & SI • SIAKAD'
            };
        case 'tu':
        case 'tata_usaha':
            return {
                label: 'Tata Usaha (TU)',
                short: 'TU',
                class: 'bg-teal-100 text-teal-900 border-teal-300',
                subBrand: 'Tata Usaha Fakultas • TU'
            };
        case 'keuangan':
            return {
                label: 'Bagian Keuangan',
                short: 'KEU',
                class: 'bg-amber-100 text-amber-900 border-amber-300',
                subBrand: 'Biro Keuangan & BPP • UKRI'
            };
        case 'admin_wr2':
        case 'wr2':
        case 'wr_2':
            return {
                label: 'Admin WR II',
                short: 'WR II',
                class: 'bg-orange-100 text-orange-900 border-orange-300',
                subBrand: 'Wakil Rektor II • Keuangan & Umum'
            };
        case 'admin_wr3':
        case 'wr3':
        case 'wr_3':
            return {
                label: 'Admin WR III',
                short: 'WR III',
                class: 'bg-emerald-100 text-emerald-900 border-emerald-300',
                subBrand: 'Wakil Rektor III • Kemahasiswaan'
            };
        case 'dosen':
        case 'lecturer':
            return {
                label: 'Dosen Pengampu',
                short: 'DOSEN',
                class: 'bg-red-100 text-red-900 border-red-300',
                subBrand: 'Portal Dosen & Wali • SIAKAD'
            };
        case 'asisten_dosen':
        case 'asdos':
            return {
                label: 'Asisten Dosen',
                short: 'ASDOS',
                class: 'bg-cyan-100 text-cyan-900 border-cyan-300',
                subBrand: 'Asisten Praktikum & Lab • SIAKAD'
            };
        case 'mahasiswa':
        default:
            return {
                label: 'Mahasiswa',
                short: 'MHS',
                class: 'bg-indigo-100 text-indigo-900 border-indigo-300',
                subBrand: 'Portal Mahasiswa • SIAKAD'
            };
    }
});

// Menu sections dynamically adapted for 8 roles
const menuSections = computed(() => {
    const role = authUser.value?.role || 'mahasiswa';
    const isSuper = role === 'superadmin';
    const isAdminSiakad = role === 'admin_siakad' || role === 'admin';
    const isAkademik = role === 'akademik' || role === 'admin_akademik';
    const isTu = role === 'tu' || role === 'tata_usaha';
    const isKeuangan = role === 'keuangan';
    const isWr2 = role === 'admin_wr2' || role === 'wr2' || role === 'wr_2';
    const isWr3 = role === 'admin_wr3' || role === 'wr3' || role === 'wr_3';
    const isDosen = role === 'dosen' || role === 'lecturer';
    const isAsdos = role === 'asisten_dosen' || role === 'asdos';
    const isMhs = role === 'mahasiswa';

    const sections = [];

    // 1. Menu Utama (Dashboard per role)
    sections.push({
        title: 'Utama',
        items: [
            { key: 'dashboard', label: 'DASHBOARD', icon: 'home', badge: null },
            ...(isMhs ? [{ key: 'biodata', label: 'BIODATA', icon: 'biodata', badge: null }] : []),
        ],
    });

    // 2. Menu Spesifik Per Role (Strictly Separated)
    if (isSuper || isAdminSiakad) {
        sections.push({
            title: isAdminSiakad ? 'Super Admin SIAKAD (Kendali Penuh)' : 'Kendali Sistem (UPT IT)',
            items: [
                { key: 'superadmin_users', label: 'MANAJEMEN USER & ROLE', icon: 'advisory', badge: 'Super' },
                { key: 'audit_logs', label: 'AUDIT LOG & OVERRIDE', icon: 'dhs', badge: 'Log' },
                { key: 'helpdesk', label: 'HELPDESK & TIKET', icon: 'leave', badge: null },
                { key: 'api', label: 'REST API GATEWAY', icon: 'api', badge: 'Live' },
            ],
        });
        sections.push({
            title: 'Akademik, Jadwal & Presensi',
            items: [
                { key: 'jadwal', label: 'JADWAL KULIAH', icon: 'schedule', badge: 'Edit' },
                { key: 'kehadiran', label: 'PRESENSI & ABSENSI', icon: 'attendance', badge: 'Edit' },
                { key: 'koreksi_presensi', label: 'KOREKSI PRESENSI', icon: 'attendance', badge: 'Audit' },
                { key: 'periode_nilai', label: 'PERIODE & KUNCI NILAI', icon: 'khs', badge: null },
                { key: 'dosen_penilaian', label: 'INPUT NILAI DOSEN', icon: 'khs', badge: null },
                { key: 'kalender_akademik', label: 'KALENDER AKADEMIK', icon: 'calendar', badge: null },
                { key: 'perwalian', label: 'VALIDASI KRS', icon: 'advisory', badge: null },
                { key: 'pengajuan_cuti', label: 'VERIFIKASI CUTI', icon: 'leave', badge: null },
            ],
        });
        sections.push({
            title: 'Layanan Lintas Unit',
            items: [
                { key: 'keuangan_tagihan', label: 'TAGIHAN & KUITANSI', icon: 'payment_history', badge: null },
                { key: 'wr2_dispensasi', label: 'DISPENSASI WR II', icon: 'agreement', badge: null },
                { key: 'wr3_cari', label: 'CARI MAHASISWA (NPM)', icon: 'biodata', badge: null },
                { key: 'layanan_surat', label: 'LAYANAN SURAT & QR', icon: 'agreement', badge: null },
                { key: 'tu_nilai', label: 'NILAI & EKSPOR (TU)', icon: 'khs', badge: null },
                { key: 'kartu_ujian', label: 'KARTU UJIAN', icon: 'exam_card', badge: null },
            ],
        });
    } else if (isAkademik) {
        sections.push({
            title: 'Kebijakan Akademik (BAAK)',
            items: [
                { key: 'periode_nilai', label: 'PERIODE & KUNCI NILAI', icon: 'khs', badge: null },
                { key: 'koreksi_presensi', label: 'KOREKSI PRESENSI', icon: 'attendance', badge: 'Audit' },
                { key: 'jadwal', label: 'JADWAL KULIAH', icon: 'schedule', badge: null },
                { key: 'kalender_akademik', label: 'KALENDER AKADEMIK', icon: 'calendar', badge: null },
                { key: 'perwalian', label: 'VALIDASI KRS', icon: 'advisory', badge: null },
                { key: 'pengajuan_cuti', label: 'VERIFIKASI CUTI', icon: 'leave', badge: null },
            ],
        });
    } else if (isTu) {
        sections.push({
            title: 'Tata Usaha & Administrasi',
            items: [
                { key: 'layanan_surat', label: 'LAYANAN SURAT & QR', icon: 'agreement', badge: 'TU' },
                { key: 'tu_nilai', label: 'NILAI & EKSPOR (TU)', icon: 'khs', badge: 'Lingkup' },
                { key: 'pengajuan_cuti', label: 'VERIFIKASI CUTI', icon: 'leave', badge: null },
                { key: 'kartu_ujian', label: 'KARTU UJIAN', icon: 'exam_card', badge: null },
            ],
        });
    } else if (isKeuangan) {
        sections.push({
            title: 'Biro Keuangan & BPP',
            items: [
                { key: 'keuangan_tagihan', label: 'TAGIHAN & KUITANSI', icon: 'payment_history', badge: 'KWT' },
                { key: 'keuangan_dispensasi', label: 'VALIDASI DISPENSASI', icon: 'agreement', badge: 'WR II' },
            ],
        });
    } else if (isWr2) {
        sections.push({
            title: 'Wakil Rektor II',
            items: [
                { key: 'wr2_tunggakan', label: 'PEMANTAUAN TUNGGAKAN', icon: 'payment_history', badge: 'Read' },
                { key: 'wr2_dispensasi', label: 'DISPENSASI WR II', icon: 'agreement', badge: 'ACC' },
            ],
        });
    } else if (isWr3) {
        sections.push({
            title: 'Kemahasiswaan (WR III)',
            items: [
                { key: 'wr3_cari', label: 'CARI MAHASISWA (NPM)', icon: 'biodata', badge: 'Audit' },
            ],
        });
    } else if (isDosen) {
        sections.push({
            title: 'Perkuliahan & Perwalian',
            items: [
                { key: 'jadwal', label: 'JADWAL MENGAJAR', icon: 'schedule', badge: null },
                { key: 'kehadiran', label: 'PRESENSI KELAS', icon: 'attendance', badge: 'QR' },
                { key: 'perwalian', label: 'PERWALIAN & ACC', icon: 'advisory', badge: 'ACC' },
                { key: 'dosen_penilaian', label: 'PENILAIAN & FINALISASI', icon: 'khs', badge: null },
                { key: 'dosen_asdos', label: 'KELOLA ASISTEN DOSEN', icon: 'advisory', badge: null },
            ],
        });
    } else if (isAsdos) {
        sections.push({
            title: 'Penugasan Asisten Dosen',
            items: [
                { key: 'jadwal', label: 'JADWAL PRAKTIKUM', icon: 'schedule', badge: null },
                { key: 'kehadiran', label: 'PRESENSI KELAS', icon: 'attendance', badge: 'QR' },
                { key: 'asdos_nilai_draft', label: 'INPUT NILAI DRAFT', icon: 'khs', badge: 'Draft' },
            ],
        });
    } else {
        // Mahasiswa
        sections.push({
            title: 'Akademik',
            items: [
                { key: 'dhs', label: 'DHS', icon: 'dhs', badge: null },
                { key: 'jadwal', label: 'JADWAL KULIAH', icon: 'schedule', badge: null },
                { key: 'kalender_akademik', label: 'KALENDER AKADEMIK', icon: 'calendar', badge: null },
                { key: 'kartu_ujian', label: 'KARTU UJIAN', icon: 'exam_card', badge: null },
                { key: 'kehadiran', label: 'KEHADIRAN', icon: 'attendance', badge: null },
                { key: 'khs', label: 'KHS', icon: 'khs', badge: null },
                { key: 'krs', label: 'KRS', icon: 'krs', badge: 'Aktif' },
                { key: 'perwalian', label: 'PERWALIAN', icon: 'advisory', badge: null },
            ],
        });
        sections.push({
            title: 'Keuangan & Layanan',
            items: [
                { key: 'history_pembayaran', label: 'HISTORY PEMBAYARAN', icon: 'payment_history', badge: null },
                { key: 'perjanjian_pembayaran', label: 'PERJANJIAN PEMBAYARAN', icon: 'agreement', badge: null },
                { key: 'pengajuan_cuti', label: 'PENGAJUAN CUTI', icon: 'leave', badge: null },
                { key: 'hotline', label: 'HOTLINE SIAKAD', icon: 'whatsapp', badge: 'WA' },
            ],
        });
    }

    return sections;
});
</script>

<template>
    <aside
        :class="[
            collapsed ? 'w-20' : 'w-64 sm:w-72',
            'bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 transition-all duration-300 ease-in-out select-none min-h-screen relative z-30 font-sans shadow-sm'
        ]"
    >
        <!-- Top Section: Header Brand SIAKAD UKRI (Matching LMS AppSidebar h-20) -->
        <div class="flex flex-col min-w-0">
            <!-- Brand Header -->
            <div
                :class="[
                    'h-20 border-b border-slate-200 bg-white flex items-center transition-all duration-300',
                    collapsed ? 'justify-center px-2' : 'justify-between px-5'
                ]"
            >
                <div class="flex items-center gap-3 min-w-0">
                    <img
                        src="/images/ukri-logo.png"
                        alt="Logo UKRI"
                        class="h-10 w-10 shrink-0 object-contain drop-shadow-xs"
                    />
                    <div v-if="!collapsed" class="flex flex-col min-w-0 transition-opacity duration-200">
                        <span class="text-lg font-black tracking-tight text-slate-900 truncate">
                            SIAKAD <span class="text-red-700">UKRI</span>
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 truncate">
                            {{ roleBadge.subBrand }}
                        </span>
                    </div>
                </div>

                <!-- Mobile Close button (Desktop toggle diatur terpusat di Topbar) -->
                <button
                    type="button"
                    @click="$emit('closeMobile')"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-red-700 md:hidden cursor-pointer"
                    aria-label="Tutup Menu"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Semester & User Role Sub-header (Identik dengan LMS AppSidebar) -->
            <div
                :class="[
                    'shrink-0 border-b border-slate-200 bg-slate-50 transition-all duration-300',
                    collapsed ? 'py-2 px-2 text-center' : 'px-4 py-2.5'
                ]"
            >
                <div v-if="!collapsed" class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-700">T.A. 2025/2026 Genap</span>
                    </div>
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-black border', roleBadge.class]">
                        {{ roleBadge.label }}
                    </span>
                </div>
                <div v-else class="flex justify-center" :title="`T.A. 2025/2026 Genap • ${roleBadge.label}`">
                    <span :class="['px-1.5 py-0.5 rounded text-[9px] font-black border', roleBadge.class]">
                        {{ roleBadge.short }}
                    </span>
                </div>
            </div>

            <!-- List Menu Navigasi Dikelompokkan (Identik LMS) -->
            <nav class="overflow-y-auto max-h-[calc(100vh-14rem)] p-2 sm:p-3 space-y-4 scrollbar-thin scrollbar-thumb-slate-200">
                <div
                    v-for="(section, sIdx) in menuSections"
                    :key="`sec-${sIdx}`"
                    class="space-y-1"
                >
                    <!-- Section Title -->
                    <div
                        v-if="!collapsed"
                        class="px-3 mb-1.5 text-[10px] font-black uppercase tracking-wider text-slate-400"
                    >
                        {{ section.title }}
                    </div>
                    <div v-else class="my-1 border-t border-slate-100"></div>

                    <!-- Items in Section -->
                    <button
                        v-for="item in section.items"
                        :key="item.key"
                        type="button"
                        @click="selectMenu(item.key)"
                        :title="collapsed ? item.label : undefined"
                        :class="[
                            modelValue === item.key
                                ? 'bg-red-50 text-red-700 font-black border-l-4 border-red-700 shadow-2xs'
                                : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 font-bold border-l-4 border-transparent',
                            collapsed ? 'justify-center p-3' : 'justify-between px-3.5 py-2.5',
                            'w-full flex items-center rounded-xl text-xs transition-all relative group'
                        ]"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- 1. DASHBOARD Icon -->
                            <span
                                v-if="item.icon === 'home'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                            </span>

                            <!-- 2. BIODATA Icon -->
                            <span
                                v-else-if="item.icon === 'biodata'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>

                            <!-- 3. DHS Icon -->
                            <span
                                v-else-if="item.icon === 'dhs'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>

                            <!-- 4. HISTORY PEMBAYARAN Icon -->
                            <span
                                v-else-if="item.icon === 'payment_history'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </span>

                            <!-- 5. JADWAL Icon -->
                            <span
                                v-else-if="item.icon === 'schedule'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>

                            <!-- 6. KALENDER AKADEMIK Icon -->
                            <span
                                v-else-if="item.icon === 'calendar'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>

                            <!-- 7. KARTU UJIAN Icon -->
                            <span
                                v-else-if="item.icon === 'exam_card'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                            </span>

                            <!-- 8. KEHADIRAN Icon -->
                            <span
                                v-else-if="item.icon === 'attendance'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </span>

                            <!-- 9. KHS Icon -->
                            <span
                                v-else-if="item.icon === 'khs'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>

                            <!-- 10. KRS Icon -->
                            <span
                                v-else-if="item.icon === 'krs'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                </svg>
                            </span>

                            <!-- 11. PENGAJUAN CUTI Icon -->
                            <span
                                v-else-if="item.icon === 'leave'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>

                            <!-- 12. PERJANJIAN PEMBAYARAN Icon -->
                            <span
                                v-else-if="item.icon === 'agreement'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>

                            <!-- 13. PERWALIAN Icon -->
                            <span
                                v-else-if="item.icon === 'advisory'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </span>

                            <!-- 14. HOTLINE Icon -->
                            <span
                                v-else-if="item.icon === 'whatsapp'"
                                class="shrink-0 text-emerald-600"
                            >
                                <svg class="w-4 h-4 fill-current text-[#25D366]" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                                </svg>
                            </span>

                            <!-- 15. REST API GATEWAY Icon -->
                            <span
                                v-else-if="item.icon === 'api'"
                                :class="modelValue === item.key ? 'text-red-700' : 'text-slate-500 group-hover:text-slate-900'"
                                class="shrink-0"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </span>

                            <!-- Label Teks Menu -->
                            <span v-if="!collapsed" class="truncate text-left tracking-wide">
                                {{ item.label }}
                            </span>
                        </div>

                        <!-- Badge Status Samping (Pill Modern Sesuai LMS) -->
                        <span
                            v-if="!collapsed && item.badge"
                            class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider"
                            :class="{
                                'bg-emerald-100 text-emerald-800 border border-emerald-300': ['Aktif', 'ACC'].includes(item.badge),
                                'bg-[#25D366]/10 text-emerald-700 border border-[#25D366]/30': item.badge === 'WA',
                                'bg-slate-100 text-slate-700': !['Aktif', 'ACC', 'WA'].includes(item.badge),
                            }"
                        >
                            {{ item.badge }}
                        </span>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Bottom Section: Profil User & Submenu (Identik LMS Dropdown Tree & Collapse Handle) -->
        <div class="border-t border-slate-200 bg-white shrink-0">
            <!-- Induk Akun: NPM / Username -->
            <div
                @click="userMenuOpen = !userMenuOpen"
                class="px-4 py-3 flex items-center justify-between cursor-pointer border-l-4 border-red-700 bg-red-50/60 hover:bg-red-50 text-red-800 transition"
                :title="collapsed ? displayNpm : undefined"
            >
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <!-- Icon User Silhouette -->
                    <div class="h-6 w-6 rounded-lg bg-red-700 text-white flex items-center justify-center font-black text-[10px] shrink-0">
                        {{ authUser?.name ? authUser.name.charAt(0) : 'M' }}
                    </div>

                    <!-- Teks NPM & Role Bold -->
                    <div v-if="!collapsed" class="flex flex-col min-w-0 text-left">
                        <span class="text-xs font-black tracking-wider text-red-800 truncate font-mono">
                            {{ displayNpm }}
                        </span>
                        <span class="text-[9px] font-bold text-slate-500 truncate">
                            {{ authUser?.role_label || roleBadge.label }}
                        </span>
                    </div>
                </div>

                <!-- Segitiga Dropdown Kecil -->
                <svg
                    v-if="!collapsed"
                    class="w-3.5 h-3.5 text-red-800 transition-transform duration-200"
                    :class="{ 'rotate-180': !userMenuOpen }"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </div>

            <!-- Submenu Bertingkat Pohon (Garis Titik-Titik Biru/Abu Sesuai Gambar) -->
            <div v-if="userMenuOpen && !collapsed" class="relative pl-6 pr-3 py-1.5 space-y-0.5 text-xs bg-slate-50/40">
                <!-- Garis Vertikal Dotted Pembimbing -->
                <div class="absolute left-6 top-0 bottom-4 w-px border-l border-dotted border-sky-400"></div>

                <!-- 1. Menu Account -->
                <button
                    type="button"
                    @click="emit('openAccount')"
                    class="w-full relative flex items-center gap-2 pl-3 py-1.5 text-slate-600 hover:text-red-700 hover:bg-slate-100/70 rounded-lg transition text-left group"
                >
                    <span class="absolute -left-3 w-2.5 border-b border-dotted border-sky-400"></span>
                    <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-red-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium text-slate-700 group-hover:text-red-700">Account</span>
                </button>

                <!-- 2. Menu Logout -->
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full relative flex items-center gap-2 pl-3 py-1.5 text-slate-600 hover:text-red-700 hover:bg-red-50/60 rounded-lg transition text-left group"
                >
                    <span class="absolute -left-3 w-2.5 border-b border-dotted border-sky-400"></span>
                    <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-red-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="font-medium text-slate-700 group-hover:text-red-700">Logout</span>
                </Link>
            </div>

            <!-- Tombol Pengatur Lebar / Kolaps di Bagian Paling Bawah ('//' handle) -->
            <div class="p-2 border-t border-slate-100 flex items-center justify-center bg-slate-50">
                <button
                    type="button"
                    @click="toggleCollapse"
                    class="h-5 w-16 rounded-full border border-slate-300 bg-white hover:bg-slate-100 flex items-center justify-center gap-1 shadow-2xs transition group"
                    :title="collapsed ? 'Perluas Sidebar' : 'Ciutkan Sidebar'"
                >
                    <span class="h-2.5 w-0.5 bg-slate-400 group-hover:bg-red-700 rounded-full rotate-20 transform transition-colors"></span>
                    <span class="h-2.5 w-0.5 bg-slate-400 group-hover:bg-red-700 rounded-full rotate-20 transform transition-colors"></span>
                </button>
            </div>
        </div>
    </aside>
</template>
