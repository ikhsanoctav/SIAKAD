<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    classes: { type: Array, default: () => [] },
    students: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const selectedClassId = ref(props.classes[0]?.id || null);
const selectedMeetingNumber = ref(props.classes[0]?.meetings?.[0]?.meeting_number || 1);
const correctionReason = ref('');
const studentSearch = ref('');

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    return String(dateStr).slice(0, 10);
};

const selectedClass = computed(() => props.classes.find(c => c.id === selectedClassId.value) || props.classes[0]);
const currentMeeting = computed(() => selectedClass.value?.meetings?.find(m => m.meeting_number === selectedMeetingNumber.value) || selectedClass.value?.meetings?.[0]);

const classOptions = computed(() =>
    props.classes.map(c => ({
        value: c.id,
        label: `${c.siakad_class_id} - ${c.course?.name || '-'}`,
        sublabel: `${c.class_code || '-'} • ${c.lecturer?.name || '-'}`,
    }))
);

const meetingOptions = computed(() =>
    (selectedClass.value?.meetings || []).map(m => ({
        value: m.meeting_number,
        label: `Pertemuan ${m.meeting_number} (${formatDate(m.meeting_date)})`,
        sublabel: m.topic || null,
    }))
);

const studentOptions = computed(() =>
    props.students.map(st => ({
        value: st.id,
        label: `${st.npm} - ${st.name}`,
        sublabel: st.department || null,
    }))
);

watch(selectedClassId, () => {
    const meetings = selectedClass.value?.meetings || [];
    if (meetings.length && !meetings.some(m => m.meeting_number === selectedMeetingNumber.value)) {
        selectedMeetingNumber.value = meetings[0].meeting_number;
    }
});

const filteredAttendances = computed(() => {
    const list = currentMeeting.value?.attendances || [];
    const q = studentSearch.value.trim().toLowerCase();
    if (!q) return list;
    return list.filter(att =>
        (att.student?.name || '').toLowerCase().includes(q)
        || (att.student?.npm || '').toLowerCase().includes(q)
    );
});

const resolveReason = (fallbackPrompt) => {
    const reason = correctionReason.value.trim() || prompt(fallbackPrompt);
    if (!reason || reason.trim().length < 5) {
        alert('Alasan wajib diisi minimal 5 karakter.');
        return null;
    }
    return reason.trim();
};

const handleCorrect = (attendance, newStatus) => {
    const reason = resolveReason('Alasan wajib koreksi presensi (tercatat di Audit Log):');
    if (!reason) return;
    router.post(route('siakad.akademik.attendance.correct', attendance.id), {
        status: newStatus,
        reason,
    }, { preserveScroll: true });
};

const handleDelete = (attendance) => {
    const reason = resolveReason(`Alasan menghapus absensi keliru milik ${attendance.student?.name || 'mahasiswa'}:`);
    if (!reason) return;
    router.delete(route('siakad.akademik.attendance.delete', attendance.id), {
        data: { reason },
        preserveScroll: true,
    });
};

const handleRowAction = (attendance, event) => {
    const action = event.target.value;
    event.target.value = '';
    if (!action) return;

    if (['hadir', 'izin', 'sakit', 'alpa'].includes(action)) {
        handleCorrect(attendance, action);
    } else if (action === 'delete') {
        handleDelete(attendance);
    }
};

// Modal Pindah Kelas / Pertemuan (jika tercatat di kelas yang keliru)
const movingAttendance = ref(null);
const moveForm = ref({
    target_class_id: null,
    target_meeting_id: null,
    status: 'hadir',
    reason: '',
});

const targetMoveClass = computed(() => props.classes.find(c => c.id === moveForm.value.target_class_id) || props.classes[0]);

const targetMeetingOptions = computed(() =>
    (targetMoveClass.value?.meetings || []).map(m => ({
        value: m.id,
        label: `Pertemuan ${m.meeting_number} (${formatDate(m.meeting_date)})`,
        sublabel: m.topic || null,
    }))
);

watch(() => moveForm.value.target_class_id, () => {
    const meetings = targetMoveClass.value?.meetings || [];
    moveForm.value.target_meeting_id = meetings[0]?.id || null;
});

const openMoveModal = (attendance) => {
    movingAttendance.value = attendance;
    const defaultClass = props.classes.find(c => c.id !== selectedClassId.value) || props.classes[0];
    moveForm.value = {
        target_class_id: defaultClass?.id || null,
        target_meeting_id: defaultClass?.meetings?.[0]?.id || null,
        status: attendance.status || 'hadir',
        reason: correctionReason.value.trim() || '',
    };
};

const submitMoveAttendance = () => {
    if (!movingAttendance.value || !moveForm.value.target_meeting_id) return;
    if (!moveForm.value.reason || moveForm.value.reason.trim().length < 5) {
        alert('Alasan pemindahan kelas wajib diisi minimal 5 karakter.');
        return;
    }
    router.post(route('siakad.akademik.attendance.move', movingAttendance.value.id), {
        target_meeting_id: moveForm.value.target_meeting_id,
        status: moveForm.value.status,
        reason: moveForm.value.reason.trim(),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            movingAttendance.value = null;
        },
    });
};

// Modal Tambah / Input Absensi Mahasiswa
const showAddModal = ref(false);
const addForm = ref({
    student_id: '',
    status: 'hadir',
    reason: '',
});

const openAddModal = () => {
    addForm.value = {
        student_id: props.students[0]?.id || '',
        status: 'hadir',
        reason: correctionReason.value.trim() || '',
    };
    showAddModal.value = true;
};

const submitAddAttendance = () => {
    if (!currentMeeting.value || !addForm.value.student_id) return;
    if (!addForm.value.reason || addForm.value.reason.trim().length < 5) {
        alert('Alasan wajib diisi minimal 5 karakter.');
        return;
    }
    router.post(route('siakad.akademik.attendance.upsert', currentMeeting.value.id), {
        student_id: addForm.value.student_id,
        status: addForm.value.status,
        reason: addForm.value.reason.trim(),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            showAddModal.value = false;
        },
    });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="koreksi_presensi"
            menu-title="Koreksi Presensi & Kelas"
            header-badge="SUPER ADMIN • KOREKSI PRESENSI"
            header-subtitle="Perbaikan absensi mahasiswa yang keliru, pemindahan kelas/pertemuan yang salah, dan pencatatan Audit Log"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Kelas Perkuliahan</label>
                        <SearchableSelect
                            v-model="selectedClassId"
                            :options="classOptions"
                            placeholder="Cari kelas / mata kuliah / dosen..."
                            empty-text="Kelas tidak ditemukan."
                        />
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Pertemuan</label>
                        <SearchableSelect
                            v-model="selectedMeetingNumber"
                            :options="meetingOptions"
                            placeholder="Cari pertemuan / tanggal..."
                            empty-text="Pertemuan tidak ditemukan."
                        />
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Cari Mahasiswa / NPM</label>
                        <input v-model="studentSearch" type="text" placeholder="Ketik nama atau NPM..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-red-600 focus:outline-none" />
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Alasan Wajib Koreksi</label>
                        <input v-model="correctionReason" type="text" placeholder="Contoh: Salah kelas / revisi dosen..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-red-600 focus:outline-none" />
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-black text-slate-900">
                                Daftar Presensi &bull; {{ selectedClass?.course?.name || '-' }} (Pertemuan {{ currentMeeting?.meeting_number || '-' }})
                            </h3>
                            <p class="text-[11px] text-slate-500">Ubah status (Hadir/Izin/Sakit/Alpa), pindahkan ke kelas yang benar, atau hapus catatan yang keliru.</p>
                        </div>
                        <button
                            v-if="currentMeeting"
                            type="button"
                            @click="openAddModal"
                            class="px-3.5 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-bold cursor-pointer"
                        >
                            + Tambah / Input Absensi Mahasiswa
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Status Saat Ini</th>
                                    <th class="px-5 py-3">Keterangan</th>
                                    <th class="px-5 py-3 text-right">Ubah Status / Pindah Kelas / Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-if="filteredAttendances.length === 0">
                                    <td colspan="4" class="px-5 py-8 text-center text-slate-400 font-semibold">
                                        Belum ada data presensi pada pertemuan ini. Klik "+ Tambah / Input Absensi Mahasiswa" untuk menambahkan.
                                    </td>
                                </tr>
                                <tr v-for="att in filteredAttendances" :key="att.id" class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ att.student?.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500">{{ att.student?.npm }}</div>
                                    </td>
                                    <td class="px-5 py-3 font-black uppercase text-slate-800">{{ att.status }}</td>
                                    <td class="px-5 py-3 text-slate-500">{{ att.notes || '-' }}</td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <select
                                                value=""
                                                @change="handleRowAction(att, $event)"
                                                class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 cursor-pointer focus:border-red-600 focus:outline-none"
                                            >
                                                <option value="" disabled>Pilih Aksi...</option>
                                                <option value="hadir">Ubah ke Hadir</option>
                                                <option value="izin">Ubah ke Izin</option>
                                                <option value="sakit">Ubah ke Sakit</option>
                                                <option value="alpa">Ubah ke Alpa</option>
                                                <option value="delete">Hapus Presensi</option>
                                            </select>
                                            <button type="button" @click="openMoveModal(att)" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs cursor-pointer">
                                                Pindah Kelas
                                            </button>
                                        </div>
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

        <!-- Modal Pindah Kelas / Pertemuan -->
        <div v-if="movingAttendance" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-visible">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Pindahkan Presensi ke Kelas yang Benar</h3>
                        <p class="text-[11px] text-slate-500">{{ movingAttendance.student?.name }} ({{ movingAttendance.student?.npm }})</p>
                    </div>
                    <button type="button" @click="movingAttendance = null" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form @submit.prevent="submitMoveAttendance" class="p-5 space-y-3.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kelas Tujuan</label>
                        <SearchableSelect
                            v-model="moveForm.target_class_id"
                            :options="classOptions"
                            placeholder="Cari kelas tujuan..."
                            empty-text="Kelas tidak ditemukan."
                        />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pertemuan Tujuan</label>
                        <SearchableSelect
                            v-model="moveForm.target_meeting_id"
                            :options="targetMeetingOptions"
                            placeholder="Cari pertemuan tujuan..."
                            empty-text="Pertemuan tidak ditemukan."
                        />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status Presensi</label>
                        <select v-model="moveForm.status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpa">Alpa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Alasan Pemindahan (Audit Log)</label>
                        <input v-model="moveForm.reason" type="text" required placeholder="Contoh: Mahasiswa keliru scan QR kelas lain..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="movingAttendance = null" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold cursor-pointer">Pindahkan Presensi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Tambah / Input Absensi Mahasiswa -->
        <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-visible">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Tambah / Input Absensi Mahasiswa</h3>
                        <p class="text-[11px] text-slate-500">{{ selectedClass?.course?.name }} &bull; Pertemuan {{ currentMeeting?.meeting_number }}</p>
                    </div>
                    <button type="button" @click="showAddModal = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>
                <form @submit.prevent="submitAddAttendance" class="p-5 space-y-3.5 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mahasiswa</label>
                        <SearchableSelect
                            v-model="addForm.student_id"
                            :options="studentOptions"
                            placeholder="Cari NPM atau nama mahasiswa..."
                            empty-text="Mahasiswa tidak ditemukan."
                        />
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status Presensi</label>
                        <select v-model="addForm.status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpa">Alpa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Alasan (Audit Log)</label>
                        <input v-model="addForm.reason" type="text" required placeholder="Contoh: Mahasiswa hadir namun terkendala jaringan..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
                    </div>
                    <div class="pt-2 flex justify-end gap-2">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold cursor-pointer">Simpan Absensi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
