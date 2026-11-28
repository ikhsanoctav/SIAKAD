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
    letterRequests: {
        type: Array,
        default: () => [],
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const handleProcessLetter = (id) => {
    router.post(route('siakad.tu.letters.issue', id), {}, {
        preserveScroll: true,
    });
};

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        kartu_ujian: 'siakad.kartu-ujian',
        kehadiran: 'siakad.kehadiran',
        pengajuan_cuti: 'siakad.pengajuan-cuti',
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
            menu-title="Dashboard Tata Usaha (TU)"
            header-badge="TATA USAHA (TU) • SIAKAD UKRI"
            header-subtitle="Pelayanan Administrasi Persuratan, Verifikasi Presensi & Cetak Dokumen Ujian Mahasiswa"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Pelayanan Persuratan &amp; Dokumen
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-blue-400/20 text-blue-200 border border-blue-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                Loket Pelayanan Terbuka
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Panel Tata Usaha (TU Fakultas / BAAK)
                        </h2>
                        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
                            Kelola penerbitan surat keterangan aktif kuliah, verifikasi kelayakan cetak kartu ujian mahasiswa (UTS &amp; UAS), dan rekapitulasi presensi perkuliahan harian.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Antrean Surat Mahasiswa</span>
                            <span class="text-xl">📄</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ letterRequests.filter(r => r.status !== 'issued').length }}</span>
                            <span class="text-xs font-bold text-slate-500">Berkas Diproses</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Surat Aktif Kuliah & Pengantar Magang
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Kelayakan Kartu Ujian</span>
                            <span class="text-xl">🪪</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">100%</span>
                            <span class="text-xs font-bold text-slate-500">Valid</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Terhubung ke validasi lunas keuangan
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Rata-rata Presensi Kuliah</span>
                            <span class="text-xl">📋</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-blue-700">93.4%</span>
                            <span class="text-xs font-bold text-slate-500">Kehadiran</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Ambang batas ujian minimal 75%
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Jam Pelayanan Loket</span>
                            <span class="text-xl">⏰</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-lg font-black text-slate-800">08:00 - 16:00</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Senin - Jumat di Gedung Rektorat
                        </p>
                    </div>
                </div>

                <!-- Letter Requests Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Antrean Permohonan Surat Administrasi Mahasiswa
                            </h3>
                            <p class="text-xs text-slate-500">
                                Berkas surat keterangan resmi bertanda tangan pimpinan fakultas/BAAK.
                            </p>
                        </div>
                        <span class="text-xs font-bold text-blue-800 bg-blue-50 border border-blue-200 px-3 py-1 rounded-xl">
                            Loket Pelayanan Online
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Nama Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Jenis Permohonan Surat</th>
                                    <th class="px-5 py-3">Tujuan / Keperluan</th>
                                    <th class="px-5 py-3">Tanggal Masuk</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Tindakan TU</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="letter in letterRequests" :key="letter.id" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ letter.student?.name || 'Mahasiswa UKRI' }}</div>
                                        <div class="text-[11px] font-mono text-slate-500 font-semibold">{{ letter.student?.npm || '-' }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-slate-800">{{ letter.letter_type }}</td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ letter.purpose }}</td>
                                    <td class="px-5 py-3.5 font-mono text-slate-500">{{ letter.letter_number || 'Belum Terbit' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            :class="[
                                                letter.status === 'issued'
                                                    ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                                                    : 'bg-blue-100 text-blue-800 border-blue-300',
                                                'px-2.5 py-1 rounded-full text-[10px] font-bold border'
                                            ]"
                                        >
                                            {{ letter.status === 'issued' ? '✓ Terbit (' + (letter.qr_verification_code || 'QR') + ')' : 'Menunggu Verifikasi TU' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            v-if="letter.status !== 'issued'"
                                            type="button"
                                            @click="handleProcessLetter(letter.id)"
                                            class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                        >
                                            🖨️ Terbitkan &amp; Nomor Otomatis
                                        </button>
                                        <span v-else class="text-xs text-emerald-700 font-bold font-mono">
                                            ✓ {{ letter.letter_number }}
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
