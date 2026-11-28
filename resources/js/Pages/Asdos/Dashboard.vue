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

const labClasses = ref([
    { id: 1, code: 'IF1502', name: 'Praktikum Pemrograman Modern (Python)', class_name: 'Kelas Praktikum A', room: 'LAB KOMPUTER 1', day: 'Selasa', time: '10:25 - 12:10 WIB', students: 38, lecturer: 'Popon Dauni, S.T., M.Kom.' },
    { id: 2, code: 'IF302P', name: 'Praktikum Jaringan Komputer & Cloud', class_name: 'Kelas Praktikum B', room: 'LAB JARINGAN & CISCO', day: 'Kamis', time: '13:00 - 15:30 WIB', students: 35, lecturer: 'Dr. Ir. Budi Raharjo, M.T.' },
    { id: 3, code: 'SI204P', name: 'Praktikum Rekayasa Basis Data Terdistribusi', class_name: 'Kelas Praktikum C', room: 'LAB KOMPUTER 2', day: 'Jumat', time: '08:00 - 10:30 WIB', students: 40, lecturer: 'Sri Erina Damayanti, S.T., M.Kom.' },
]);

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        kehadiran: 'siakad.kehadiran',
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
            menu-title="Dashboard Asisten Dosen (Asdos)"
            header-badge="ASISTEN DOSEN & LAB • SIAKAD UKRI"
            header-subtitle="Laboratorium Komputer & Sistem Informasi • Asistensi Praktikum & Pencatatan Kehadiran Lab"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-cyan-900 via-cyan-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Laboratorium &amp; Asistensi
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-cyan-400/20 text-cyan-200 border border-cyan-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                                Lab Komputer Terbuka
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Panel Asisten Dosen &amp; Praktikum Lab
                        </h2>
                        <p class="text-xs sm:text-sm text-cyan-100 leading-relaxed">
                            Kelola absensi kehadiran praktikan di laboratorium komputer, koordinasikan modul praktikum mingguan bersama dosen pengampu matakuliah, dan evaluasi penyelesaian tugas coding/lab mahasiswa.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Praktikum Lab Diampu</span>
                            <span class="text-xl">💻</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ labClasses.length }}</span>
                            <span class="text-xs font-bold text-slate-500">Kelas Lab</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Python, Jaringan, Basis Data
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Total Praktikan</span>
                            <span class="text-xl">👥</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-cyan-700">113</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Terbagi dalam 3 kelompok lab
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Modul Praktikum Berjalan</span>
                            <span class="text-xl">📑</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">Modul 5</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            T.A. 2025/2026 Semester Genap
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Presensi Praktikan</span>
                            <span class="text-xl">📊</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">96.8%</span>
                            <span class="text-xs font-bold text-slate-500">Kehadiran</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Tercatat di sistem SIAKAD
                        </p>
                    </div>
                </div>

                <!-- Lab Schedule & Management Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Jadwal Asistensi Praktikum Laboratorium Komputer
                            </h3>
                            <p class="text-xs text-slate-500">
                                Sesi laboratorium komputer aktif semester Genap 2025/2026.
                            </p>
                        </div>
                        <span class="text-xs font-bold text-cyan-800 bg-cyan-50 border border-cyan-200 px-3 py-1 rounded-xl">
                            Ruang Lab Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Mata Kuliah Praktikum</th>
                                    <th class="px-5 py-3">Dosen Penanggung Jawab</th>
                                    <th class="px-5 py-3">Jadwal Praktikum</th>
                                    <th class="px-5 py-3">Ruangan Lab</th>
                                    <th class="px-5 py-3">Praktikan</th>
                                    <th class="px-5 py-3 text-right">Presensi Lab</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="lab in labClasses" :key="lab.id" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ lab.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500 font-semibold">{{ lab.code }} &bull; {{ lab.class_name }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-700 font-medium">{{ lab.lecturer }}</td>
                                    <td class="px-5 py-3.5 font-mono text-slate-600">
                                        <span class="font-bold text-slate-900">{{ lab.day }}</span>, {{ lab.time }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] bg-slate-100 text-slate-700">
                                            {{ lab.room }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono font-bold text-slate-800">{{ lab.students }} Mhs</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            type="button"
                                            @click="alert(`Presensi untuk ${lab.name} siap dicatat!`)"
                                            class="px-3 py-1.5 rounded-lg bg-cyan-700 hover:bg-cyan-800 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                        >
                                            📝 Input Absensi
                                        </button>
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
