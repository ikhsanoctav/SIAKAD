<script setup>
import { ref, computed } from 'vue';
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
    academicPeriod: {
        type: Object,
        default: null,
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const togglePeriodField = (field) => {
    if (!props.academicPeriod?.id) return;
    router.post(route('siakad.akademik.periods.toggle', props.academicPeriod.id), { field }, { preserveScroll: true });
};

const handleLockClassGrades = (courseClassId) => {
    router.post(route('siakad.akademik.grades.lock', courseClassId), {}, { preserveScroll: true });
};

const pendingLeaveRequests = ref([
    { id: 1, npm: '2210631170008', name: 'Hendra Setiawan', prodi: 'Teknik Informatika', semester: 'Semester 4', reason: 'Alasan Kesehatan / Rawat Inap', date: '21 Nov 2026', status: 'Menunggu Validasi BAAK' },
    { id: 2, npm: '2210631170007', name: 'Gita Gutawa Putri', prodi: 'Teknik Informatika', semester: 'Semester 4', reason: 'Pertukaran Mahasiswa Merdeka (PMM)', date: '19 Nov 2026', status: 'Menunggu Validasi BAAK' },
]);

const handleApproveLeave = (id) => {
    pendingLeaveRequests.value = pendingLeaveRequests.value.filter(req => req.id !== id);
    alert('Pengajuan cuti akademik mahasiswa berhasil diverifikasi dan disetujui BAAK!');
};

const pendingReplacementMeetings = computed(() => {
    const list = [];
    for (const c of props.classes || []) {
        for (const m of c.meetings || []) {
            if (m.is_replacement && m.replacement_status === 'pending') {
                list.push({ ...m, courseClass: c });
            }
        }
    }
    return list;
});

const decideReplacement = (meetingId, decision) => {
    router.post(route('siakad.akademik.replacement.decide', meetingId), { decision }, { preserveScroll: true });
};

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        kartu_ujian: 'siakad.kartu-ujian',
        kehadiran: 'siakad.kehadiran',
        krs: 'siakad.krs',
        pengajuan_cuti: 'siakad.pengajuan-cuti',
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
            menu-title="Dashboard Admin Akademik (BAAK)"
            header-badge="ADMIN AKADEMIK (BAAK) • SIAKAD UKRI"
            header-subtitle="Biro Administrasi Akademik & Kemahasiswaan • Pengelolaan Kurikulum, Jadwal & Kelayakan Kuliah"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-amber-900 via-amber-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                BAAK Control Center
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-400/20 text-amber-300 border border-amber-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                Periode: T.A. 2025/2026 Genap
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Biro Administrasi Akademik &amp; Kemahasiswaan
                        </h2>
                        <p class="text-xs sm:text-sm text-amber-100 leading-relaxed">
                            Kelola jadwal perkuliahan, penawaran mata kuliah semester genap, pengawasan persetujuan KRS oleh dosen wali, serta verifikasi surat pengajuan cuti dan kelayakan ujian mahasiswa.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Mata Kuliah Ditawarkan</span>
                            <span class="text-xl">📚</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ stats.total_courses || courses.length || 8 }}</span>
                            <span class="text-xs font-bold text-slate-500">MK Aktif</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Kurikulum Terakreditasi UKRI
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Kelas Perkuliahan</span>
                            <span class="text-xl">🏛️</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ stats.total_classes || classes.length || 8 }}</span>
                            <span class="text-xs font-bold text-slate-500">Roster Kelas</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Tersebar di Gedung Kuliah A & B
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">KRS Disetujui Dosen Wali</span>
                            <span class="text-xl">✅</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">{{ stats.approved_krs || 9 }}</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            {{ stats.pending_krs || 0 }} KRS menunggu ACC
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Pengajuan Cuti Kuliah</span>
                            <span class="text-xl">📝</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-amber-600">{{ pendingLeaveRequests.length }}</span>
                            <span class="text-xs font-bold text-slate-500">Menunggu ACC</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Perlu validasi berkas BAAK
                        </p>
                    </div>
                </div>

                <!-- Kontrol Periode KRS / Penilaian & Penguncian Nilai (PRD 8.2) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-base font-black text-slate-900">Kontrol Periode Akademik &amp; Penguncian Nilai</h3>
                            <p class="text-xs text-slate-500">Buka/tutup masa pengisian KRS, perubahan KRS, dan validasi kunci nilai akhir kelas.</p>
                        </div>
                        <div v-if="academicPeriod" class="flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="togglePeriodField('is_krs_open')"
                                :class="academicPeriod.is_krs_open ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'"
                                class="px-3 py-1.5 rounded-xl text-xs font-black cursor-pointer"
                            >
                                {{ academicPeriod.is_krs_open ? '✓ KRS Dibuka' : '✕ KRS Ditutup' }}
                            </button>
                            <button
                                type="button"
                                @click="togglePeriodField('is_grading_open')"
                                :class="academicPeriod.is_grading_open ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'"
                                class="px-3 py-1.5 rounded-xl text-xs font-black cursor-pointer"
                            >
                                {{ academicPeriod.is_grading_open ? '✓ Input Nilai Dibuka' : '✕ Input Nilai Ditutup' }}
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        <div v-for="cls in classes.slice(0, 4)" :key="cls.id" class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-col justify-between gap-2">
                            <div>
                                <div class="font-mono font-black text-red-700 text-[11px]">{{ cls.siakad_class_id }}</div>
                                <div class="font-bold text-slate-900 truncate">{{ cls.course?.name }}</div>
                                <div class="text-[11px] text-slate-500">{{ cls.lecturer?.name }}</div>
                            </div>
                            <button
                                type="button"
                                @click="handleLockClassGrades(cls.id)"
                                class="w-full py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-[11px] cursor-pointer"
                            >
                                🔒 Validasi &amp; Kunci Nilai
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Pending Leave Verification Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Verifikasi Berkas Pengajuan Cuti Akademik
                            </h3>
                            <p class="text-xs text-slate-500">
                                Berkas permohonan istirahat kuliah sementara semester Genap 2025/2026.
                            </p>
                        </div>
                        <span class="text-xs font-bold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-xl">
                            {{ pendingLeaveRequests.length }} Pengajuan Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Program Studi</th>
                                    <th class="px-5 py-3">Alasan Cuti</th>
                                    <th class="px-5 py-3">Tanggal Pengajuan</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi BAAK</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="item in pendingLeaveRequests" :key="item.id" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ item.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500 font-semibold">{{ item.npm }} &bull; {{ item.semester }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-700 font-medium">{{ item.prodi }}</td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ item.reason }}</td>
                                    <td class="px-5 py-3.5 font-mono text-slate-500">{{ item.date }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                            {{ item.status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right space-x-2">
                                        <button
                                            type="button"
                                            @click="handleApproveLeave(item.id)"
                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                        >
                                            ✓ Setujui Cuti
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="pendingLeaveRequests.length === 0">
                                    <td colspan="6" class="px-5 py-8 text-center text-slate-400 font-bold">
                                        Tidak ada pengajuan cuti yang memerlukan verifikasi saat ini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pengajuan Kelas Pengganti Dosen -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-black text-slate-900">📅 Persetujuan Kelas Pengganti (Dosen)</h3>
                            <p class="text-xs text-slate-500">Buka akses presensi untuk pertemuan pengganti di luar jadwal reguler.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">
                            {{ pendingReplacementMeetings.length }} Menunggu
                        </span>
                    </div>
                    <div class="divide-y divide-slate-100 text-xs">
                        <div
                            v-for="rm in pendingReplacementMeetings"
                            :key="rm.id"
                            class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        >
                            <div>
                                <div class="font-black text-slate-900">
                                    {{ rm.courseClass?.course?.code }} - {{ rm.courseClass?.course?.name }} (Pertemuan {{ rm.meeting_number }})
                                </div>
                                <div class="text-slate-600 mt-0.5">
                                    Jadwal Pengganti: <span class="font-mono font-bold">{{ rm.replacement_date }} {{ rm.replacement_start_time }} - {{ rm.replacement_end_time }}</span>
                                    &bull; Alasan: {{ rm.replacement_reason }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click="decideReplacement(rm.id, 'approved')"
                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold cursor-pointer"
                                >
                                    ✓ Setujui
                                </button>
                                <button
                                    type="button"
                                    @click="decideReplacement(rm.id, 'rejected')"
                                    class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold cursor-pointer"
                                >
                                    ✕ Tolak
                                </button>
                            </div>
                        </div>
                        <div v-if="pendingReplacementMeetings.length === 0" class="p-6 text-center text-slate-400 font-bold">
                            Tidak ada pengajuan kelas pengganti yang menunggu persetujuan.
                        </div>
                    </div>
                </div>

                <!-- Academic Calendar Quick Highlights -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-black text-slate-900 tracking-tight">
                            Agenda &amp; Batas Waktu Akademik Mendatang
                        </h3>
                        <Link :href="route('siakad.kalender-akademik')" class="text-xs font-bold text-red-700 hover:underline">
                            Lihat Kalender Lengkap &rarr;
                        </Link>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-1">
                            <span class="text-[10px] font-black uppercase text-red-700">Masa Perkuliahan</span>
                            <div class="font-bold text-slate-900">Perkuliahan Semester Genap 2025/2026</div>
                            <div class="text-[11px] text-slate-500 font-mono">1 November 2026 - 15 Januari 2027</div>
                        </div>
                        <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/50 space-y-1">
                            <span class="text-[10px] font-black uppercase text-amber-700">Ujian Tengah Semester</span>
                            <div class="font-bold text-slate-900">Pelaksanaan UTS Semester Genap</div>
                            <div class="text-[11px] text-slate-500 font-mono">9 - 21 November 2026</div>
                        </div>
                        <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 space-y-1">
                            <span class="text-[10px] font-black uppercase text-emerald-700">Batas Input Nilai</span>
                            <div class="font-bold text-slate-900">Finalisasi Nilai &amp; Sync ke LMS UKRI</div>
                            <div class="text-[11px] text-slate-500 font-mono">25 Januari 2027</div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
