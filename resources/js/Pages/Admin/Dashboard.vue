<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    classes: {
        type: Array,
        default: () => [],
    },
    lecturers: {
        type: Array,
        default: () => [],
    },
    courses: {
        type: Array,
        default: () => [],
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const apiEndpoints = [
    { method: 'GET', path: '/api/v1/health', name: 'Health Check Service', auth: 'Public', status: '200 OK' },
    { method: 'GET', path: '/api/v1/classes', name: 'Master Kelas & Jadwal', auth: 'X-API-KEY', status: '200 OK' },
    { method: 'GET', path: '/api/v1/classes/{class_id}/roster', name: 'Roster Mahasiswa Ter-ACC', auth: 'X-API-KEY', status: '200 OK' },
    { method: 'GET', path: '/api/v1/students/{npm}/krs', name: 'KRS Mahasiswa Terverifikasi', auth: 'X-API-KEY', status: '200 OK' },
    { method: 'POST', path: '/api/v1/grades/sync', name: 'Sinkronisasi Nilai Akhir LMS', auth: 'X-API-KEY', status: '200 OK' },
];

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        api: 'siakad.api-gateway',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        perwalian: 'siakad.perwalian',
    };
    if (routeMap[menuKey] && typeof route === 'function') {
        router.visit(route(routeMap[menuKey]));
    }
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="dashboard"
            menu-title="Dashboard Admin SIAKAD (Puskom)"
            header-badge="ADMIN SIAKAD (PUSKOM) • UKRI"
            header-subtitle="Pusat Komputer & Integrasi Data Master • Manajemen REST API Gateway & Sistem Transmisi LMS UKRI"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Puskom &amp; System Integration
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-400/20 text-emerald-300 border border-emerald-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                REST API Gateway Aktif
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Pusat Integrasi &amp; Data Master SIAKAD
                        </h2>
                        <p class="text-xs sm:text-sm text-purple-100 leading-relaxed">
                            Monitor antrean pengiriman nilai dari LMS UKRI, integritas token X-API-KEY, serta sinkronisasi roster kelas dan data master mahasiswa UKRI.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">REST Endpoints</span>
                            <span class="text-xl">⚡</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">5</span>
                            <span class="text-xs font-bold text-slate-500">Endpoints Siap</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Versi API: v1 RESTful JSON
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">LMS UKRI Sinkron</span>
                            <span class="text-xl">🔄</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">8 / 8</span>
                            <span class="text-xs font-bold text-slate-500">Kelas Aktif</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Roster mahasiswa ter-sync
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Token Keamanan</span>
                            <span class="text-xl">🔑</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-sm font-mono font-black text-purple-700 truncate">siakad_ukri_secret...</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Header: X-API-KEY Protected
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Tingkat Keberhasilan</span>
                            <span class="text-xl">📊</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">100%</span>
                            <span class="text-xs font-bold text-slate-500">Audit Transmisi</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            0 HTTP 500 error tercatat
                        </p>
                    </div>
                </div>

                <!-- API Endpoints Monitor Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Katalog REST API Gateway &amp; Live Status
                            </h3>
                            <p class="text-xs text-slate-500">
                                Antarmuka pertukaran data resmi SIAKAD UKRI dan LMS UKRI.
                            </p>
                        </div>
                        <Link
                            :href="route('siakad.api-gateway')"
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs transition shadow-2xs"
                        >
                            <span>⚡</span>
                            <span>Buka Live Tester Gateway</span>
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Metode</th>
                                    <th class="px-5 py-3">Endpoint Path</th>
                                    <th class="px-5 py-3">Deskripsi Layanan</th>
                                    <th class="px-5 py-3">Autentikasi</th>
                                    <th class="px-5 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="(ep, idx) in apiEndpoints" :key="idx" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <span
                                            :class="[
                                                ep.method === 'POST' ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-emerald-100 text-emerald-900 border-emerald-300',
                                                'px-2 py-0.5 rounded text-[10px] font-black font-mono border'
                                            ]"
                                        >
                                            {{ ep.method }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono font-bold text-slate-800">{{ ep.path }}</td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ ep.name }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-bold">
                                            {{ ep.auth }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            {{ ep.status }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
