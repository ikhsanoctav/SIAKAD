<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import LecturerAttendancePanel from '@/Components/Attendance/LecturerAttendancePanel.vue';
import StudentAttendancePanel from '@/Components/Attendance/StudentAttendancePanel.vue';

const props = defineProps({
    classes: {
        type: Array,
        default: () => [],
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    studentProfile: {
        type: Object,
        default: () => ({}),
    },
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

defineEmits(['navigate']);

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

// Default tab: Dosen / Asdos / Admin langsung buka panel Dosen; Mahasiswa buka rekap Mahasiswa
const isTeachingStaff = computed(() => {
    const role = authUser.value?.role;
    return ['dosen', 'asisten_dosen', 'asdos', 'superadmin', 'admin_siakad', 'admin', 'akademik', 'tu'].includes(role);
});

const activeTab = ref(isTeachingStaff.value ? 'lecturer' : 'student');
</script>

<template>
    <div class="space-y-6">
        <!-- Top Tab Switcher: Mode Dosen vs Mode Mahasiswa -->
        <div class="bg-white rounded-2xl border border-slate-200 p-2 shadow-2xs flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl">
                <button
                    type="button"
                    @click="activeTab = 'lecturer'"
                    :class="[
                        activeTab === 'lecturer'
                            ? 'bg-white text-red-700 shadow-xs font-black'
                            : 'text-slate-600 hover:text-slate-900 font-bold',
                        'flex items-center gap-2 px-4 py-2 rounded-lg text-xs transition cursor-pointer'
                    ]"
                >
                    <span>👨‍🏫</span>
                    <span>Panel Presensi Dosen (Barcode QR &amp; Dropdown)</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'student'"
                    :class="[
                        activeTab === 'student'
                            ? 'bg-white text-red-700 shadow-xs font-black'
                            : 'text-slate-600 hover:text-slate-900 font-bold',
                        'flex items-center gap-2 px-4 py-2 rounded-lg text-xs transition cursor-pointer'
                    ]"
                >
                    <span>🎓</span>
                    <span>Presensi Mandiri &amp; Rekap Mahasiswa</span>
                </button>
            </div>

            <!-- Role Indicator Pill -->
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 text-xs text-slate-500 font-bold">
                <span>Role Login:</span>
                <span class="px-2 py-0.5 rounded font-black text-[11px] bg-red-100 text-red-800 border border-red-200">
                    {{ authUser?.role_label || 'Dosen Pengampu' }}
                </span>
            </div>
        </div>

        <!-- 1. Panel Presensi Dosen: Barcode & Manual Dropdown -->
        <div v-if="activeTab === 'lecturer'">
            <LecturerAttendancePanel :classes="classes" />
        </div>

        <!-- 2. Portal Presensi Mahasiswa Mandiri & Rekap -->
        <div v-else>
            <StudentAttendancePanel :classes="classes" :study-plans="studyPlans" />
        </div>
    </div>
</template>
