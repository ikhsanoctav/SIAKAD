<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PengajuanCutiView from '@/Pages/Views/PengajuanCutiView.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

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
const isStaffVerifier = computed(() => ['akademik', 'tu', 'admin_siakad', 'admin', 'superadmin'].includes(authUser.value?.role));

const leaveQueue = ref([
    { id: 1, npm: '2210631170007', name: 'Gita Gutawa Putri', prodi: 'Teknik Informatika', reason: 'Pertukaran Mahasiswa Merdeka', status: 'Menunggu Verifikasi' },
    { id: 2, npm: '2210631170008', name: 'Hendra Setiawan', prodi: 'Sistem Informasi', reason: 'Pemulihan Kesehatan', status: 'Menunggu Verifikasi' },
]);

const approveLeave = (id) => {
    leaveQueue.value = leaveQueue.value.map(l => l.id === id ? { ...l, status: 'Disetujui (Cuti Aktif)' } : l);
};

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
    photo: page.props.auth?.profile?.photo || '/images/default-avatar.svg',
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


</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="pengajuan_cuti"
            :menu-title="isStaffVerifier ? 'Verifikasi Pengajuan Cuti Mahasiswa' : 'Pengajuan Cuti Akademik'"
            :student-profile="studentProfile"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <!-- Tampilan Verifikasi Cuti untuk BAAK / TU -->
            <div v-if="isStaffVerifier" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Antrean Verifikasi Cuti Akademik</h2>
                    <p class="text-xs text-slate-500">Persetujuan mengubah status aktif mahasiswa menjadi cuti pada semester berjalan.</p>
                </div>
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                            <th class="px-5 py-3">Mahasiswa / NPM</th>
                            <th class="px-5 py-3">Prodi</th>
                            <th class="px-5 py-3">Alasan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="l in leaveQueue" :key="l.id">
                            <td class="px-5 py-3.5"><strong class="block text-slate-900">{{ l.name }}</strong><span class="font-mono text-[11px] text-slate-500">{{ l.npm }}</span></td>
                            <td class="px-5 py-3.5">{{ l.prodi }}</td>
                            <td class="px-5 py-3.5">{{ l.reason }}</td>
                            <td class="px-5 py-3.5 font-bold">{{ l.status }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <button v-if="l.status === 'Menunggu Verifikasi'" type="button" @click="approveLeave(l.id)" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs cursor-pointer">✓ Setujui Cuti</button>
                                <span v-else class="text-emerald-700 font-bold">✓ Selesai</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Pengajuan Cuti Mahasiswa -->
            <PengajuanCutiView
                v-else
                :student-profile="studentProfile"
                :stats="stats"
                :study-plans="studyPlans"
                :classes="classes"
                @navigate="handleNavigate"
            />
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" :student-profile="studentProfile" :auth-user="authUser" @close="showAccountModal = false" />
    </div>
</template>
