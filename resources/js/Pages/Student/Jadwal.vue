<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import JadwalView from '@/Pages/Views/JadwalView.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    studyPlans: { type: Array, default: () => [] },
    classes: { type: Array, default: () => [] },
    lecturers: { type: Array, default: () => [] },
    courses: { type: Array, default: () => [] },
    assistantAssignments: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ academic_year: '2025/2026', semester: 'Genap' }) },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const activeRole = computed(() => authUser.value?.role || 'mahasiswa');

const pageTitle = computed(() => {
    if (activeRole.value === 'dosen') return 'Jadwal Mengajar Dosen';
    if (activeRole.value === 'asisten_dosen') return 'Jadwal Praktikum & Asistensi';
    if (['akademik', 'admin_siakad', 'admin', 'superadmin'].includes(activeRole.value)) return 'Master Jadwal Kuliah & Ruangan';
    return 'Jadwal Perkuliahan Mahasiswa';
});

const canEditSchedule = computed(() => ['akademik', 'admin_siakad', 'admin', 'superadmin'].includes(activeRole.value));

const editingClass = ref(null);
const scheduleForm = ref({
    schedule_day: 'Senin',
    schedule_time: '',
    room: '',
    class_code: '',
    lecturer_id: '',
});
const isSavingSchedule = ref(false);

const openEditScheduleModal = (cls) => {
    editingClass.value = cls;
    scheduleForm.value = {
        schedule_day: cls.schedule_day || 'Senin',
        schedule_time: cls.schedule_time || '',
        room: cls.room || '',
        class_code: cls.class_code || '',
        lecturer_id: cls.lecturer_id || cls.lecturer?.id || '',
    };
};

const submitScheduleUpdate = () => {
    if (!editingClass.value) return;
    isSavingSchedule.value = true;
    router.post(route('siakad.jadwal.update', editingClass.value.id), scheduleForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            editingClass.value = null;
        },
        onFinish: () => {
            isSavingSchedule.value = false;
        },
    });
};

const roleClasses = computed(() => {
    if (activeRole.value === 'asisten_dosen') {
        const assignedIds = props.assistantAssignments
            .filter(a => a.user_id === authUser.value?.id && a.status === 'active')
            .map(a => a.course_class_id);
        return props.classes.filter(c => assignedIds.includes(c.id));
    }
    return props.classes;
});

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
            active-menu="jadwal"
            :menu-title="pageTitle"
            :student-profile="studentProfile"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <!-- Tampilan Khusus Dosen / Asisten Dosen / Admin Akademik / Admin SIAKAD / Superadmin -->
            <div v-if="['dosen', 'asisten_dosen', 'akademik', 'admin_siakad', 'admin', 'superadmin'].includes(activeRole)" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-black text-slate-900">{{ pageTitle }}</h2>
                        <p class="text-xs text-slate-500">
                            {{ activeRole === 'asisten_dosen' ? 'Menampilkan hanya kelas pada penugasan aktif Anda.' : 'Daftar kelas aktif semester berjalan beserta ruangan dan peserta.' }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-slate-100 text-xs font-black text-slate-700">{{ roleClasses.length }} Kelas</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Kode &amp; Mata Kuliah</th>
                                <th class="px-5 py-3">Hari &amp; Jam</th>
                                <th class="px-5 py-3">Ruangan</th>
                                <th class="px-5 py-3">Pengampu</th>
                                <th class="px-5 py-3 text-right">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="cls in roleClasses" :key="cls.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ cls.course?.name }}</div>
                                    <div class="text-[11px] font-mono text-red-700 font-bold">{{ cls.siakad_class_id }} &bull; {{ cls.class_code }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-slate-700">{{ cls.schedule_day }}, {{ cls.schedule_time }}</td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ cls.room }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ cls.lecturer?.name }}</td>
                                <td class="px-5 py-3.5 text-right space-x-2">
                                    <button
                                        v-if="canEditSchedule"
                                        type="button"
                                        @click="openEditScheduleModal(cls)"
                                        class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold cursor-pointer"
                                    >
                                        Ubah Jadwal
                                    </button>
                                    <button type="button" @click="handleNavigate('kehadiran')" class="px-3 py-1 rounded-lg bg-red-700 hover:bg-red-800 text-white text-[11px] font-bold cursor-pointer">
                                        Presensi Kelas
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tampilan Mahasiswa -->
            <JadwalView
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

        <!-- Modal Ubah Jadwal Kelas -->
        <div v-if="editingClass" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Ubah Jadwal Perkuliahan</h3>
                        <p class="text-[11px] text-slate-500">{{ editingClass.course?.name }} ({{ editingClass.siakad_class_id }})</p>
                    </div>
                    <button type="button" @click="editingClass = null" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form @submit.prevent="submitScheduleUpdate" class="p-5 space-y-3.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Hari Perkuliahan</label>
                        <select v-model="scheduleForm.schedule_day" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jam Perkuliahan</label>
                        <input v-model="scheduleForm.schedule_time" type="text" required placeholder="Contoh: 08:00 - 10:30 WIB" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Ruangan</label>
                            <input v-model="scheduleForm.room" type="text" required placeholder="Contoh: Lab 302" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Kode Kelas</label>
                            <input v-model="scheduleForm.class_code" type="text" required placeholder="Contoh: IF-22-A" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Dosen Pengampu</label>
                        <select v-model="scheduleForm.lecturer_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            <option v-for="lec in lecturers" :key="lec.id" :value="lec.id">{{ lec.name }}</option>
                        </select>
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="editingClass = null" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                        <button type="submit" :disabled="isSavingSchedule" class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold cursor-pointer disabled:opacity-50">
                            {{ isSavingSchedule ? 'Menyimpan...' : 'Simpan Jadwal' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
