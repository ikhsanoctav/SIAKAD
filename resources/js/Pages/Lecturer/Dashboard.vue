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
    assistantAssignments: {
        type: Array,
        default: () => [],
    },
    allUsers: {
        type: Array,
        default: () => [],
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const asdosForm = ref({
    user_id: '',
    course_class_id: props.classes[0]?.id || '',
    can_attendance: true,
    can_draft_grade: true,
});

const handleAssignAsdos = () => {
    if (!asdosForm.value.user_id || !asdosForm.value.course_class_id) return;
    router.post(route('siakad.dosen.asdos.assign'), asdosForm.value, { preserveScroll: true });
};

const handleRevokeAsdos = (assignmentId) => {
    router.post(route('siakad.dosen.asdos.revoke', assignmentId), {}, { preserveScroll: true });
};

const localStudyPlans = ref([...props.studyPlans]);

const pendingApprovalCount = computed(() => {
    return localStudyPlans.value.filter(sp => sp.status !== 'approved').length;
});

const approvedCount = computed(() => {
    return localStudyPlans.value.filter(sp => sp.status === 'approved').length;
});

const handleToggleApproval = (planId) => {
    router.post(route('siakad.study-plans.toggle', planId), {}, {
        preserveScroll: true,
        onSuccess: () => {
            localStudyPlans.value = localStudyPlans.value.map(plan => {
                if (plan.id === planId) {
                    return {
                        ...plan,
                        status: plan.status === 'approved' ? 'draft' : 'approved',
                    };
                }
                return plan;
            });
        },
    });
};

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        jadwal: 'siakad.jadwal',
        kalender_akademik: 'siakad.kalender-akademik',
        kehadiran: 'siakad.kehadiran',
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
            menu-title="Dashboard Dosen Pengampu & Wali"
            header-badge="DOSEN PENGAMPU & WALI • SIAKAD UKRI"
            header-subtitle="Fakultas Teknik & Ilmu Komputer • Pengampu Mata Kuliah & Pembimbing Akademik Mahasiswa"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-red-900 via-rose-900 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Portal Dosen &amp; Pembimbing
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-400/20 text-emerald-300 border border-emerald-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Terhubung REST API &amp; LMS UKRI
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Selamat Datang, Bapak/Ibu Dosen
                        </h2>
                        <p class="text-xs sm:text-sm text-rose-100 leading-relaxed">
                            Lakukan persetujuan (ACC) rencana studi mahasiswa bimbingan, pantau jadwal mengajar hari ini, input nilai akhir mahasiswa, serta pantau presensi perkuliahan semester genap.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Mahasiswa Bimbingan</span>
                            <span class="text-xl">👥</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ localStudyPlans.length || 9 }}</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Sebagai Dosen Pembimbing Akademik
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">KRS Perlu ACC</span>
                            <span class="text-xl">⏳</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-amber-600">{{ pendingApprovalCount }}</span>
                            <span class="text-xs font-bold text-slate-500">Menunggu Review</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            {{ approvedCount }} KRS sudah disetujui
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Kelas Mengajar</span>
                            <span class="text-xl">📖</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-slate-900">{{ classes.length || 8 }}</span>
                            <span class="text-xs font-bold text-slate-500">Kelas Aktif</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Semester Genap 2025/2026
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Integrasi LMS UKRI</span>
                            <span class="text-xl">⚡</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">SINKRON</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Nilai otomatis terkirim via API
                        </p>
                    </div>
                </div>

                <!-- Kelola Asisten Dosen Berbasis Penugasan (PRD 8.6 & 8.7) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="text-base font-black text-slate-900">Kelola Penugasan Asisten Dosen (Berbasis Kelas)</h3>
                        <p class="text-xs text-slate-500">Dosen menugaskan mahasiswa/alumni dengan akun yang sama; akses otomatis berakhir saat dicabut.</p>
                    </div>

                    <form @submit.prevent="handleAssignAsdos" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <select v-model="asdosForm.user_id" class="rounded-xl border-slate-300 text-xs font-bold">
                            <option value="">-- Pilih Mahasiswa / Asdos --</option>
                            <option v-for="u in allUsers.filter(u => ['mahasiswa', 'asisten_dosen'].includes(u.role) && !u.deleted_at)" :key="u.id" :value="u.id">
                                {{ u.name }} ({{ u.username }})
                            </option>
                        </select>
                        <select v-model="asdosForm.course_class_id" class="rounded-xl border-slate-300 text-xs font-bold">
                            <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.siakad_class_id }} - {{ c.course?.name }}</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-700 hover:bg-cyan-800 text-white font-black text-xs cursor-pointer">
                            + Tugaskan Asisten Dosen
                        </button>
                    </form>

                    <div class="divide-y divide-slate-100 text-xs">
                        <div v-for="asg in assistantAssignments" :key="asg.id" class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-slate-900">{{ asg.user?.name }} <span class="font-mono text-[11px] text-slate-500">({{ asg.user?.username }})</span></div>
                                <div class="text-[11px] text-slate-500">Kelas: <strong>{{ asg.course_class?.siakad_class_id }}</strong> &bull; Status: <span class="uppercase font-bold">{{ asg.status }}</span></div>
                            </div>
                            <button
                                v-if="asg.status === 'active'"
                                type="button"
                                @click="handleRevokeAsdos(asg.id)"
                                class="px-3 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold text-[11px] cursor-pointer"
                            >
                                Cabut Penugasan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Perwalian Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Daftar Perwalian &amp; Persetujuan KRS Mahasiswa Bimbingan
                            </h3>
                            <p class="text-xs text-slate-500">
                                Mahasiswa yang telah disetujui (ACC) akan otomatis masuk ke roster perkuliahan dan LMS UKRI.
                            </p>
                        </div>
                        <Link
                            :href="route('siakad.perwalian')"
                            class="text-xs font-bold text-red-700 hover:underline"
                        >
                            Buka Halaman Perwalian Lengkap &rarr;
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Beban SKS</th>
                                    <th class="px-5 py-3">Mata Kuliah Diambil</th>
                                    <th class="px-5 py-3">Status Perwalian</th>
                                    <th class="px-5 py-3 text-right">Aksi Dosen Wali</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="plan in localStudyPlans" :key="plan.id" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ plan.student?.name || 'Mahasiswa UKRI' }}</div>
                                        <div class="text-[11px] font-mono text-slate-500 font-semibold">{{ plan.student?.npm || 'NPM UKRI' }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-slate-800">
                                        {{ plan.total_credits || 12 }} SKS
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-wrap gap-1 max-w-sm">
                                            <span
                                                v-for="item in (plan.items || []).slice(0, 3)"
                                                :key="item.id"
                                                class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-red-50 text-red-700 border border-red-200"
                                            >
                                                {{ item.course_class?.course?.code || 'MK' }}
                                            </span>
                                            <span v-if="(plan.items || []).length > 3" class="text-[10px] text-slate-400 font-mono">
                                                +{{ (plan.items || []).length - 3 }} lainnya
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            :class="[
                                                plan.status === 'approved'
                                                    ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                                                    : 'bg-amber-100 text-amber-800 border-amber-300',
                                                'px-2.5 py-1 rounded-full text-[10px] font-bold border flex items-center gap-1 w-max'
                                            ]"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full" :class="plan.status === 'approved' ? 'bg-emerald-600' : 'bg-amber-600'"></span>
                                            {{ plan.status === 'approved' ? 'ACC Dosen Wali' : 'Menunggu ACC' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            type="button"
                                            @click="handleToggleApproval(plan.id)"
                                            :class="[
                                                plan.status === 'approved'
                                                    ? 'border border-slate-300 text-slate-600 hover:bg-slate-100'
                                                    : 'bg-red-700 hover:bg-red-800 text-white shadow-2xs',
                                                'px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer'
                                            ]"
                                        >
                                            {{ plan.status === 'approved' ? 'Setel ke Draft' : '✓ ACC Sekarang' }}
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
