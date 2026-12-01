<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import KartuUjianView from '@/Pages/Views/KartuUjianView.vue';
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
    studentBills: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const isStaffRole = computed(() => ['tu', 'akademik', 'admin_siakad', 'admin', 'superadmin'].includes(authUser.value?.role));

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
            active-menu="kartu_ujian"
            :menu-title="isStaffRole ? 'Verifikasi Kelayakan & Cetak Kartu Ujian' : 'Kartu Peserta Ujian'"
            :student-profile="studentProfile"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <!-- Tampilan TU / Akademik: Kelayakan Cetak Kartu Ujian Mahasiswa -->
            <div v-if="isStaffRole" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Verifikasi Syarat Cetak Kartu Ujian Mahasiswa</h2>
                    <p class="text-xs text-slate-500">Kartu ujian otomatis terbuka bila status tagihan Lunas atau Dispensasi WR II telah divalidasi Keuangan.</p>
                </div>
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                            <th class="px-5 py-3">Mahasiswa / NPM</th>
                            <th class="px-5 py-3">Prodi</th>
                            <th class="px-5 py-3">Status Keuangan</th>
                            <th class="px-5 py-3 text-right">Status Kartu Ujian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="b in studentBills" :key="b.id">
                            <td class="px-5 py-3.5"><strong class="block text-slate-900">{{ b.student?.name }}</strong><span class="font-mono text-[11px] text-slate-500">{{ b.student?.npm }}</span></td>
                            <td class="px-5 py-3.5">{{ b.student?.department }}</td>
                            <td class="px-5 py-3.5 font-mono uppercase font-bold">{{ b.status }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <span v-if="['paid', 'dispensation'].includes(b.status)" class="px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">✓ Boleh Cetak</span>
                                <span v-else class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">🔒 Tertahan Tunggakan</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mahasiswa -->
            <KartuUjianView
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
