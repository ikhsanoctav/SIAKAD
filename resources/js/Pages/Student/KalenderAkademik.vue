<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import KalenderAkademikView from '@/Pages/Views/KalenderAkademikView.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';
import CalendarEventModal from '@/Components/Modals/CalendarEventModal.vue';

const props = defineProps({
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
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const studentProfile = computed(() => ({
    npm: page.props.auth?.profile?.npm || page.props.auth?.user?.username || '-',
    name: page.props.auth?.profile?.name || page.props.auth?.user?.name || 'Pengguna SIAKAD',
    faculty: page.props.auth?.profile?.faculty || 'UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA',
    major: page.props.auth?.profile?.major || page.props.auth?.user?.role_label || 'Mahasiswa',
    semester: page.props.auth?.profile?.semester || 'Aktif',
    group: page.props.auth?.profile?.group || 'UKRI',
    dosen_wali: page.props.auth?.profile?.dosen_wali || '-',
    academic_year: props.stats?.academic_year || '2025/2026',
    photo: page.props.auth?.profile?.photo || '/storage/student-profile.jpg',
}));

const handleNavigate = (menuKey) => {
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
    };
    if (routeMap[menuKey]) {
        router.visit(route(routeMap[menuKey]));
    }
};

const showCalendarEventModal = ref(false);
const selectedCalendarEvent = ref(null);
const handleOpenCalendarEvent = (event) => {
    selectedCalendarEvent.value = event;
    showCalendarEventModal.value = true;
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="kalender_akademik"
            menu-title="Kalender Akademik Universitas"
            :student-profile="studentProfile"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <KalenderAkademikView
                :student-profile="studentProfile"
                :stats="stats"
                :study-plans="studyPlans"
                :classes="classes"
                @navigate="handleNavigate"
                @open-event="handleOpenCalendarEvent"
            />
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" :student-profile="studentProfile" :auth-user="authUser" @close="showAccountModal = false" />
        <CalendarEventModal :show="showCalendarEventModal" :event="selectedCalendarEvent" @close="showCalendarEventModal = false" />
    </div>
</template>
