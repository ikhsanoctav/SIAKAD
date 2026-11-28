<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import StudentDashboard from '@/Pages/Student/Dashboard.vue';
import SuperAdminDashboard from '@/Pages/SuperAdmin/Dashboard.vue';
import AkademikDashboard from '@/Pages/Akademik/Dashboard.vue';
import AdminDashboard from '@/Pages/Admin/Dashboard.vue';
import TuDashboard from '@/Pages/Tu/Dashboard.vue';
import KeuanganDashboard from '@/Pages/Keuangan/Dashboard.vue';
import Wr2Dashboard from '@/Pages/Wr2/Dashboard.vue';
import Wr3Dashboard from '@/Pages/Wr3/Dashboard.vue';
import LecturerDashboard from '@/Pages/Lecturer/Dashboard.vue';
import AsdosDashboard from '@/Pages/Asdos/Dashboard.vue';

defineOptions({ inheritAttrs: false });

const props = defineProps({
    studyPlans: { type: Array, default: () => [] },
    classes: { type: Array, default: () => [] },
    lecturers: { type: Array, default: () => [] },
    courses: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ academic_year: '2025/2026', semester: 'Genap' }) },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

const currentDashboardComponent = computed(() => {
    const role = authUser.value?.role;
    switch (role) {
        case 'superadmin':
            return SuperAdminDashboard;
        case 'akademik':
        case 'admin_akademik':
            return AkademikDashboard;
        case 'admin_siakad':
        case 'admin':
            return AdminDashboard;
        case 'tu':
        case 'tata_usaha':
            return TuDashboard;
        case 'keuangan':
            return KeuanganDashboard;
        case 'admin_wr2':
        case 'wr2':
        case 'wr_2':
            return Wr2Dashboard;
        case 'admin_wr3':
        case 'wr3':
        case 'wr_3':
            return Wr3Dashboard;
        case 'dosen':
        case 'lecturer':
            return LecturerDashboard;
        case 'asisten_dosen':
        case 'asdos':
            return AsdosDashboard;
        case 'mahasiswa':
        default:
            return StudentDashboard;
    }
});
</script>

<template>
    <component
        :is="currentDashboardComponent"
        v-bind="$attrs"
        :study-plans="studyPlans"
        :classes="classes"
        :lecturers="lecturers"
        :courses="courses"
        :stats="stats"
    />
</template>
