<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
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
const classSearch = ref('');
const isClassDropdownOpen = ref(false);

const selectedClass = computed(() => props.classes.find(c => c.id === selectedClassId.value) || props.classes[0]);
const currentMeeting = computed(() => selectedClass.value?.meetings?.find(m => m.meeting_number === selectedMeetingNumber.value) || selectedClass.value?.meetings?.[0]);

const filteredClasses = computed(() => {
    const q = classSearch.value.trim().toLowerCase();
    if (!q) return props.classes;
    return props.classes.filter(c =>
        (c.siakad_class_id || '').toLowerCase().includes(q)
        || (c.class_code || '').toLowerCase().includes(q)
        || (c.course?.code || '').toLowerCase().includes(q)
        || (c.course?.name || '').toLowerCase().includes(q)
        || (c.lecturer?.name || '').toLowerCase().includes(q)
    );
});

const selectClass = (cls) => {
    selectedClassId.value = cls.id;
    classSearch.value = '';
    isClassDropdownOpen.value = false;
};

const closeClassDropdownDelayed = () => {
    setTimeout(() => {
        isClassDropdownOpen.value = false;
    }, 150);
};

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

// Modal Pindah Kelas / Pertemuan (jika tercatat di kelas yang keliru)
const movingAttendance = ref(null);
const moveForm = ref({
    target_class_id: null,
    target_meeting_id: null,
    status: 'hadir',
    reason: '',
});

const targetMoveClass = computed(() => props.classes.find(c => c.id === moveForm.value.target_class_id) || props.classes[0]);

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
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                    <div class="relative">
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Kelas Perkuliahan</label>
                        <div class="relative">
                            <input
                                v-model="classSearch"
                                type="text"
                                @focus="isClassDropdownOpen = true"
                                @blur="closeClassDropdownDelayed"
                                :placeholder="selectedClass ? `${selectedClass.siakad_class_id} - ${selectedClass.course?.name}` : 'Cari kode / mata kuliah / dosen...'"
                                class="w-full rounded-xl border-slate-300 text-xs font-bold pr-8 placeholder:text-slate-700 focus:placeholder:text-slate-400"
                            />
                            <button
                                type="button"
                                @mousedown.prevent="isClassDropdownOpen = !isClassDropdownOpen"
                                class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                            >
                                &#9662;
                            </button>
                        </div>
                        <div
                            v-if="isClassDropdownOpen"
                            class="absolute z-30 mt-1 w-full max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg divide-y divide-slate-100"
                        >
                            <div v-if="filteredClasses.length === 0" class="px-3 py-2.5 text-slate-400 text-xs">
                                Kelas tidak ditemukan.
                            </div>
                            <button
                                v-for="c in filteredClasses"
                                :key="c.id"
                                type="button"
                                @mousedown.prevent="selectClass(c)"
                                class="w-full text-left px-3 py-2 hover:bg-red-50 transition cursor-pointer"
                                :class="c.id === selectedClassId ? 'bg-red-50/80 text-red-800 font-bold' : 'text-slate-700'"
                            >
                                <div class="text-xs font-bold">{{ c.siakad_class_id }} - {{ c.course?.name }}</div>
                                <div class="text-[10px] text-slate-500">{{ c.class_code }} &bull; {{ c.lecturer?.name || '-' }}</div>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Pertemuan</label>
                        <select v-model="selectedMeetingNumber" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option v-for="m in (selectedClass?.meetings || [])" :key="m.id" :value="m.meeting_number">Pertemuan {{ m.meeting_number }} ({{ m.meeting_date }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Cari Mahasiswa / NPM</label>
                        <input v-model="studentSearch" type="text" placeholder="Ketik nama atau NPM..." class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Alasan Wajib Koreksi</label>
                        <input v-model="correctionReason" type="text" placeholder="Contoh: Salah kelas / revisi dosen..." class="w-full rounded-xl border-slate-300 text-xs" />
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
                                    <td class="px-5 py-3 text-right space-x-1 whitespace-nowrap">
                                        <button type="button" @click="handleCorrect(att, 'hadir')" class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-[11px] cursor-pointer">Hadir</button>
                                        <button type="button" @click="handleCorrect(att, 'izin')" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-bold text-[11px] cursor-pointer">Izin</button>
                                        <button type="button" @click="handleCorrect(att, 'sakit')" class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 font-bold text-[11px] cursor-pointer">Sakit</button>
                                        <button type="button" @click="handleCorrect(att, 'alpa')" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 font-bold text-[11px] cursor-pointer">Alpa</button>
                                        <button type="button" @click="openMoveModal(att)" class="px-2.5 py-1 rounded-lg bg-slate-800 text-white font-bold text-[11px] cursor-pointer">Pindah Kelas</button>
                                        <button type="button" @click="handleDelete(att)" class="px-2.5 py-1 rounded-lg bg-red-600 text-white font-bold text-[11px] cursor-pointer">Hapus</button>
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
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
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
                        <select v-model="moveForm.target_class_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.siakad_class_id }} - {{ c.course?.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pertemuan Tujuan</label>
                        <select v-model="moveForm.target_meeting_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option v-for="m in (targetMoveClass?.meetings || [])" :key="m.id" :value="m.id">Pertemuan {{ m.meeting_number }} ({{ m.meeting_date }})</option>
                        </select>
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
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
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
                        <select v-model="addForm.student_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            <option v-for="st in students" :key="st.id" :value="st.id">{{ st.npm }} - {{ st.name }}</option>
                        </select>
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
