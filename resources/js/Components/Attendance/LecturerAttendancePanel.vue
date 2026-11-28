<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import QRCode from 'qrcode';

const props = defineProps({
    classes: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();

// 1. Pemilihan Kelas Perkuliahan
const selectedClassId = ref(props.classes[0]?.id || null);
const selectedClass = computed(() => {
    return props.classes.find(c => c.id === selectedClassId.value) || props.classes[0] || null;
});

// 2. Pemilihan Pertemuan (1 s/d 16)
const selectedMeetingNumber = ref(5);

const currentMeeting = computed(() => {
    if (!selectedClass.value || !selectedClass.value.meetings) return null;
    return selectedClass.value.meetings.find(m => m.meeting_number === selectedMeetingNumber.value) || null;
});

// Daftar mahasiswa terdaftar di kelas (active roster)
const classStudents = computed(() => {
    if (!selectedClass.value) return [];
    if (selectedClass.value.study_plan_items) {
        return selectedClass.value.study_plan_items
            .filter(item => item.status === 'active' && item.study_plan?.student)
            .map(item => item.study_plan.student);
    }
    return [];
});

// Mode Presensi: 'qr' (Barcode / QR Code) atau 'manual' (Dropdown Mahasiswa)
const attendanceMode = ref('qr');

// Status kehadiran manual per mahasiswa: { [student_id]: 'hadir' | 'sakit' | 'izin' | 'alpa' }
const manualAttendanceMap = ref({});
const manualNotesMap = ref({});

// Inisialisasi status manual dari data meeting yang ada
const initManualAttendance = () => {
    const map = {};
    const notes = {};

    classStudents.value.forEach(student => {
        // Cek apakah sudah ada data di attendances
        const existing = currentMeeting.value?.attendances?.find(a => a.student_id === student.id);
        map[student.id] = existing?.status || 'hadir';
        notes[student.id] = existing?.notes || '';
    });

    manualAttendanceMap.value = map;
    manualNotesMap.value = notes;
};

watch([selectedClassId, selectedMeetingNumber, currentMeeting], () => {
    initManualAttendance();
}, { immediate: true });

// Hitung rekap kehadiran meeting saat ini
const statsMeeting = computed(() => {
    const attendances = currentMeeting.value?.attendances || [];
    const hadir = attendances.filter(a => a.status === 'hadir').length;
    const sakit = attendances.filter(a => a.status === 'sakit').length;
    const izin = attendances.filter(a => a.status === 'izin').length;
    const alpa = attendances.filter(a => a.status === 'alpa').length;
    const total = classStudents.value.length || 1;
    const percentage = Math.round((hadir / total) * 100);

    return { hadir, sakit, izin, alpa, total, percentage };
});

// Aksi Dosen: Buka Sesi QR Code
const scheduleError = computed(() => page.props.errors?.schedule || '');
const showReplacementModal = ref(false);
const isSubmittingReplacement = ref(false);
const replacementForm = ref({
    replacement_date: new Date().toISOString().slice(0, 10),
    replacement_start_time: '13:00',
    replacement_end_time: '15:00',
    topic: '',
    replacement_reason: '',
});

const handleOpenQrSession = () => {
    if (!currentMeeting.value) return;
    router.post(route('siakad.attendance.open-qr', currentMeeting.value.id), {}, {
        preserveScroll: true,
    });
};

const submitReplacementRequest = () => {
    if (!selectedClass.value) return;
    isSubmittingReplacement.value = true;
    router.post(route('siakad.attendance.replacement.request', selectedClass.value.id), replacementForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            showReplacementModal.value = false;
            replacementForm.value.topic = '';
            replacementForm.value.replacement_reason = '';
        },
        onFinish: () => {
            isSubmittingReplacement.value = false;
        },
    });
};

// Aksi Dosen: Tutup Sesi QR Code
const handleCloseQrSession = () => {
    if (!currentMeeting.value) return;
    router.post(route('siakad.attendance.close-qr', currentMeeting.value.id), {}, {
        preserveScroll: true,
    });
};

// Aksi Dosen: Quick Fill Semua Hadir
const setAllHadir = () => {
    const updated = {};
    classStudents.value.forEach(s => {
        updated[s.id] = 'hadir';
    });
    manualAttendanceMap.value = updated;
};

// Aksi Dosen: Simpan Presensi Manual Dropdown
const isSavingManual = ref(false);
const handleSaveManualAttendance = () => {
    if (!currentMeeting.value) return;
    isSavingManual.value = true;

    const payload = classStudents.value.map(s => ({
        student_id: s.id,
        status: manualAttendanceMap.value[s.id] || 'hadir',
        notes: manualNotesMap.value[s.id] || null,
    }));

    router.post(route('siakad.attendance.save-manual', currentMeeting.value.id), {
        attendances: payload,
    }, {
        preserveScroll: true,
        onFinish: () => {
            isSavingManual.value = false;
        },
    });
};

// Real scannable Vector SVG QR Code + PNG download URL
const qrSvg = ref('');
const qrDataUrl = ref('');
const isFullscreenQr = ref(false);
const activeQrToken = computed(() => {
    return currentMeeting.value?.qr_code_token || `QR-ATT-${selectedClass.value?.siakad_class_id || 'SKD'}-P${String(selectedMeetingNumber.value).padStart(2, '0')}`;
});

watch(activeQrToken, async (token) => {
    try {
        qrSvg.value = await QRCode.toString(token, {
            type: 'svg',
            margin: 2,
            color: { dark: '#0f172a', light: '#ffffff' },
            errorCorrectionLevel: 'H',
        });
        qrDataUrl.value = await QRCode.toDataURL(token, {
            width: 600,
            margin: 2,
            color: { dark: '#0f172a', light: '#ffffff' },
            errorCorrectionLevel: 'H',
        });
    } catch {
        qrSvg.value = '';
        qrDataUrl.value = '';
    }
}, { immediate: true });

// Helper copy token
const copyTokenSuccess = ref(false);
const handleCopyToken = (token) => {
    if (navigator?.clipboard?.writeText) {
        navigator.clipboard.writeText(token);
        copyTokenSuccess.value = true;
        setTimeout(() => { copyTokenSuccess.value = false; }, 2000);
    }
};
</script>

<template>
    <div class="space-y-6">
        <!-- Control Header: Pilih Kelas & Pertemuan Kuliah -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-red-100 text-red-800 border border-red-200">
                            PRESENSI PERKULIAHAN DOSEN
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700">
                            T.A. 2025/2026 Genap
                        </span>
                    </div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tight">
                        Panel Presensi Kelas: Mode Barcode QR &amp; Manual Dropdown
                    </h2>
                    <p class="text-xs text-slate-500">
                        Pilih kelas dan nomor pertemuan. Dosen dapat menampilkan Barcode / QR Code di layar proyektor untuk di-scan mahasiswa, atau melakukan presensi manual melalui dropdown.
                    </p>
                </div>

                <!-- Toggle Mode Presensi (Barcode QR vs Manual Dropdown) -->
                <div class="inline-flex rounded-xl p-1 bg-slate-100 border border-slate-200 shrink-0 self-start lg:self-auto">
                    <button
                        type="button"
                        @click="attendanceMode = 'qr'"
                        :class="[
                            attendanceMode === 'qr'
                                ? 'bg-white text-red-700 shadow-xs font-black'
                                : 'text-slate-600 hover:text-slate-900 font-bold',
                            'flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs transition cursor-pointer'
                        ]"
                    >
                        <span>📱</span>
                        <span>Mode Barcode &amp; QR</span>
                    </button>
                    <button
                        type="button"
                        @click="attendanceMode = 'manual'"
                        :class="[
                            attendanceMode === 'manual'
                                ? 'bg-white text-red-700 shadow-xs font-black'
                                : 'text-slate-600 hover:text-slate-900 font-bold',
                            'flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs transition cursor-pointer'
                        ]"
                    >
                        <span>📋</span>
                        <span>Mode Manual Dropdown</span>
                    </button>
                </div>
            </div>

            <!-- Filters Grid: Kelas, Pertemuan, Waktu & Jadwal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Dropdown Kelas Kuliah -->
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1.5">
                        Pilih Kelas Perkuliahan
                    </label>
                    <select
                        v-model="selectedClassId"
                        class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 focus:border-red-600 focus:bg-white focus:outline-none transition cursor-pointer"
                    >
                        <option v-for="cls in classes" :key="cls.id" :value="cls.id">
                            {{ cls.course?.code || 'MK' }} - {{ cls.course?.name }} ({{ cls.class_code }})
                        </option>
                    </select>
                </div>

                <!-- 2. Dropdown Pertemuan (1 s/d 16) -->
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1.5">
                        Pilih Pertemuan Ke- (1 - 16)
                    </label>
                    <select
                        v-model="selectedMeetingNumber"
                        class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 focus:border-red-600 focus:bg-white focus:outline-none transition cursor-pointer"
                    >
                        <option v-for="num in 16" :key="num" :value="num">
                            Pertemuan {{ num }} {{ num === 5 ? '(Hari Ini - Aktif)' : (num > 5 ? '(Akan Datang)' : '(Sudah Selesai)') }}
                        </option>
                    </select>
                </div>

                <!-- 3. Jadwal & Ruangan Info -->
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1.5">
                        Jadwal &amp; Ruangan
                    </label>
                    <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <span class="font-bold text-slate-800 block">{{ selectedClass?.schedule_day || 'Senin' }}, {{ selectedClass?.schedule_time || '08:00 - 10:30 WIB' }}</span>
                        <span class="text-[10px] text-slate-500 font-mono font-semibold">{{ selectedClass?.room || 'Ruang Kuliah UKRI' }}</span>
                    </div>
                </div>

                <!-- 4. Dosen Pengampu Info -->
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1.5">
                        Dosen Pengampu
                    </label>
                    <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <span class="font-bold text-slate-800 block truncate">{{ selectedClass?.lecturer?.name || 'Dosen UKRI' }}</span>
                        <span class="text-[10px] text-slate-500 font-mono font-semibold">NIDN: {{ selectedClass?.lecturer?.nidn || '0401018801' }}</span>
                    </div>
                </div>
            </div>

            <!-- Topik Pertemuan Kuliah -->
            <div class="bg-red-50/60 border border-red-200 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="font-black text-red-900 uppercase tracking-wide">Materi Pertemuan {{ selectedMeetingNumber }}:</span>
                    <span class="font-bold text-red-800">{{ currentMeeting?.topic || 'Pembahasan Materi Silabus Perkuliahan & Praktik Terbimbing' }}</span>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-mono text-slate-600">
                    <span>Hadir: <strong class="text-emerald-700">{{ statsMeeting.hadir }}</strong></span>
                    <span>Sakit/Izin: <strong class="text-amber-700">{{ statsMeeting.sakit + statsMeeting.izin }}</strong></span>
                    <span>Alpa: <strong class="text-rose-700">{{ statsMeeting.alpa }}</strong></span>
                    <span>Tingkat Kehadiran: <strong class="text-slate-900">{{ statsMeeting.percentage }}%</strong></span>
                </div>
            </div>
        </div>

        <!-- MODE 1: BARCODE & QR CODE PRESENSI (UNTUK PROYEKTOR KELAS) -->
        <div v-if="attendanceMode === 'qr'" class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Left Column: Crisp Modern QR Code Card (Layar Proyektor) -->
                    <div class="lg:col-span-5 flex flex-col items-center text-center p-6 rounded-2xl bg-slate-50 border border-slate-200 shadow-xs relative">
                        <!-- Top status pill -->
                        <div class="w-full flex items-center justify-between gap-2 mb-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                                SIAKAD UKRI &bull; P{{ selectedMeetingNumber }}
                            </span>
                            <span
                                :class="[
                                    currentMeeting?.is_qr_active
                                        ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                                        : 'bg-rose-100 text-rose-800 border-rose-300',
                                    'px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border flex items-center gap-1.5'
                                ]"
                            >
                                <span class="h-1.5 w-1.5 rounded-full" :class="currentMeeting?.is_qr_active ? 'bg-emerald-600 animate-ping' : 'bg-rose-500'"></span>
                                {{ currentMeeting?.is_qr_active ? 'Sesi Aktif' : 'Sesi Ditutup' }}
                            </span>
                        </div>

                        <!-- Vector-Sharp Scannable QR Code with UKRI Center Badge -->
                        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 relative">
                            <div
                                v-if="qrSvg"
                                v-html="qrSvg"
                                :class="[
                                    !currentMeeting?.is_qr_active ? 'opacity-25 grayscale' : '',
                                    'w-52 h-52 sm:w-60 sm:h-60 [&>svg]:w-full [&>svg]:h-full transition'
                                ]"
                            ></div>
                            <!-- UKRI Center Monogram (safe with Error Correction H) -->
                            <div
                                v-if="currentMeeting?.is_qr_active"
                                class="pointer-events-none absolute inset-0 flex items-center justify-center"
                            >
                                <div class="h-11 w-11 rounded-xl bg-white p-1 shadow-md border border-slate-200 flex items-center justify-center">
                                    <div class="h-full w-full rounded-lg bg-[#8B1419] text-white flex items-center justify-center font-black text-[10px] tracking-tighter">
                                        UKRI
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="!currentMeeting?.is_qr_active"
                                class="absolute inset-0 flex items-center justify-center p-4"
                            >
                                <span class="px-3.5 py-1.5 rounded-xl bg-slate-900/90 text-white text-xs font-black uppercase tracking-wider shadow-lg">
                                    Sesi QR Ditutup
                                </span>
                            </div>
                        </div>

                        <!-- Token Pill + Clean Action Buttons -->
                        <div class="w-full mt-4 space-y-2.5">
                            <div class="flex items-center justify-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2 shadow-2xs">
                                <span class="text-xs font-mono font-black text-slate-800 select-all truncate">
                                    {{ activeQrToken }}
                                </span>
                                <button
                                    type="button"
                                    @click="handleCopyToken(activeQrToken)"
                                    class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition cursor-pointer shrink-0"
                                >
                                    {{ copyTokenSuccess ? '✓ Tersalin' : 'Salin' }}
                                </button>
                            </div>

                            <div class="flex items-center justify-center gap-2">
                                <button
                                    type="button"
                                    @click="isFullscreenQr = true"
                                    class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold transition cursor-pointer"
                                >
                                    🖥️ Layar Proyektor
                                </button>
                                <a
                                    v-if="qrDataUrl"
                                    :href="qrDataUrl"
                                    :download="`${activeQrToken}.png`"
                                    class="flex-1 py-2 px-3 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-bold transition text-center"
                                >
                                    ⬇️ Unduh PNG
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Instruksi Dosen & Kontrol Sesi -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="space-y-2">
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                Pengaturan Presensi Barcode / QR Code Proyektor
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tampilkan layar ini pada proyektor kelas perkuliahan. Mahasiswa di ruangan dapat memindai barcode menggunakan kamera ponsel atau memasukkan token unik melalui portal SIAKAD masing-masing.
                            </p>
                        </div>

                        <!-- Peringatan Jadwal / Status Kelas Pengganti -->
                        <div
                            v-if="scheduleError"
                            class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold"
                        >
                            ⚠️ {{ scheduleError }}
                        </div>
                        <div
                            v-if="currentMeeting?.is_replacement"
                            class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold"
                        >
                            📅 Pertemuan Pengganti ({{ currentMeeting.replacement_date }} • {{ currentMeeting.replacement_start_time }} - {{ currentMeeting.replacement_end_time }}) —
                            Status: <span class="font-black uppercase">{{ currentMeeting.replacement_status }}</span>
                        </div>

                        <!-- Action Buttons: Buka / Tutup Sesi + Ajukan Kelas Pengganti -->
                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                v-if="!currentMeeting?.is_qr_active"
                                type="button"
                                @click="handleOpenQrSession"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-wider transition shadow-sm cursor-pointer"
                            >
                                <span>▶️ Buka Sesi Barcode / QR (45 Menit)</span>
                            </button>
                            <button
                                v-else
                                type="button"
                                @click="handleCloseQrSession"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs uppercase tracking-wider transition shadow-sm cursor-pointer"
                            >
                                <span>⏹️ Tutup Sesi Presensi QR Sekarang</span>
                            </button>
                            <button
                                type="button"
                                @click="showReplacementModal = true"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 font-black text-xs transition cursor-pointer"
                            >
                                <span>📅 Ajukan Kelas Pengganti</span>
                            </button>
                        </div>

                        <!-- Modal Pengajuan Kelas Pengganti -->
                        <div
                            v-if="showReplacementModal"
                            class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
                            @click.self="showReplacementModal = false"
                        >
                            <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 space-y-4 shadow-2xl">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <h3 class="text-sm font-black text-slate-900">📅 Ajukan Pertemuan / Kelas Pengganti</h3>
                                    <button type="button" @click="showReplacementModal = false" class="text-slate-400 hover:text-slate-700 font-bold cursor-pointer">✕</button>
                                </div>
                                <div class="space-y-3 text-xs">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Pengganti</label>
                                        <input v-model="replacementForm.replacement_date" type="date" class="w-full rounded-xl border-slate-300 text-xs" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Jam Mulai</label>
                                            <input v-model="replacementForm.replacement_start_time" type="time" class="w-full rounded-xl border-slate-300 text-xs" />
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Jam Selesai</label>
                                            <input v-model="replacementForm.replacement_end_time" type="time" class="w-full rounded-xl border-slate-300 text-xs" />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Topik / Materi Pertemuan</label>
                                        <input v-model="replacementForm.topic" type="text" placeholder="Contoh: Pengganti Pertemuan Libur Nasional" class="w-full rounded-xl border-slate-300 text-xs" />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Alasan Pengajuan</label>
                                        <textarea v-model="replacementForm.replacement_reason" rows="2" placeholder="Alasan kelas pengganti..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                                    <button type="button" @click="showReplacementModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Batal</button>
                                    <button
                                        type="button"
                                        :disabled="isSubmittingReplacement"
                                        @click="submitReplacementRequest"
                                        class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-black cursor-pointer disabled:opacity-60"
                                    >
                                        {{ isSubmittingReplacement ? 'Mengirim...' : 'Kirim Pengajuan' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar & Live Counter -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-slate-700">Mahasiswa yang Sudah Scan / Terabsen:</span>
                                <span class="text-emerald-700 font-black font-mono">
                                    {{ statsMeeting.hadir }} / {{ statsMeeting.total }} Mahasiswa ({{ statsMeeting.percentage }}%)
                                </span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-slate-200 overflow-hidden">
                                <div
                                    class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                                    :style="{ width: `${statsMeeting.percentage}%` }"
                                ></div>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Sesi QR akan otomatis kadaluwarsa saat waktu perkuliahan selesai untuk menjaga keabsahan presensi fisik.
                            </p>
                        </div>

                        <!-- Info Petunjuk Operasional -->
                        <div class="border-t border-slate-100 pt-4 space-y-2">
                            <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider">
                                Tips Operasional Dosen:
                            </h4>
                            <ul class="text-xs text-slate-600 space-y-1.5 list-disc list-inside">
                                <li>Jika ada mahasiswa yang memiliki kendala kamera/koneksi, berikan kode token teks untuk diinput mandiri.</li>
                                <li>Anda juga dapat langsung beralih ke <strong>"Mode Manual Dropdown"</strong> di atas untuk menandai mahasiswa yang sakit, izin, atau terlambat.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODE 2: PRESENSI MANUAL DROPDOWN (TABEL MAHASISWA & DROPDOWN) -->
        <div v-else class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <!-- Header Aksi Cepat Manual -->
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-black text-slate-900 tracking-tight">
                            Presensi Manual Mahasiswa Pertemuan {{ selectedMeetingNumber }}
                        </h3>
                        <p class="text-xs text-slate-500">
                            Atur kehadiran masing-masing mahasiswa secara manual menggunakan dropdown status.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <button
                            type="button"
                            @click="setAllHadir"
                            class="px-3.5 py-2 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-black transition cursor-pointer"
                        >
                            ✓ Setel Semua Hadir
                        </button>
                        <button
                            type="button"
                            @click="handleSaveManualAttendance"
                            :disabled="isSavingManual"
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black shadow-2xs transition cursor-pointer disabled:opacity-50"
                        >
                            <span v-if="isSavingManual">Menyimpan...</span>
                            <span v-else>💾 Simpan Presensi Pertemuan</span>
                        </button>
                    </div>
                </div>

                <!-- Tabel Mahasiswa dengan Dropdown Presensi -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                <th class="px-5 py-3.5">No</th>
                                <th class="px-5 py-3.5">NPM / Nama Mahasiswa</th>
                                <th class="px-5 py-3.5">Program Studi</th>
                                <th class="px-5 py-3.5">Status Presensi (Dropdown Dosen)</th>
                                <th class="px-5 py-3.5">Keterangan / Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="(student, idx) in classStudents"
                                :key="student.id"
                                :class="[
                                    manualAttendanceMap[student.id] === 'hadir' ? 'hover:bg-emerald-50/30' :
                                    manualAttendanceMap[student.id] === 'sakit' ? 'hover:bg-blue-50/30' :
                                    manualAttendanceMap[student.id] === 'izin' ? 'hover:bg-amber-50/30' : 'hover:bg-rose-50/30',
                                    'transition'
                                ]"
                            >
                                <td class="px-5 py-3.5 font-bold text-slate-500">{{ idx + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ student.name }}</div>
                                    <div class="text-[11px] font-mono font-semibold text-slate-500">{{ student.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 font-medium">
                                    {{ student.department || 'Teknik Informatika' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <!-- DROPDOWN STATUS PRESENSI -->
                                    <div class="flex items-center gap-2">
                                        <select
                                            v-model="manualAttendanceMap[student.id]"
                                            :class="[
                                                manualAttendanceMap[student.id] === 'hadir' ? 'bg-emerald-50 text-emerald-900 border-emerald-300 font-black' :
                                                manualAttendanceMap[student.id] === 'sakit' ? 'bg-blue-50 text-blue-900 border-blue-300 font-black' :
                                                manualAttendanceMap[student.id] === 'izin' ? 'bg-amber-50 text-amber-900 border-amber-300 font-black' :
                                                'bg-rose-50 text-rose-900 border-rose-300 font-black',
                                                'text-xs rounded-xl px-3 py-1.5 border focus:outline-none transition cursor-pointer'
                                            ]"
                                        >
                                            <option value="hadir">🟢 Hadir (H)</option>
                                            <option value="sakit">🔵 Sakit (S)</option>
                                            <option value="izin">🟡 Izin (I)</option>
                                            <option value="alpa">🔴 Alpa (A)</option>
                                        </select>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <input
                                        type="text"
                                        v-model="manualNotesMap[student.id]"
                                        placeholder="Catatan (opsional)..."
                                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-red-400 transition"
                                    />
                                </td>
                            </tr>
                            <tr v-if="classStudents.length === 0">
                                <td colspan="5" class="px-5 py-8 text-center text-slate-400 font-bold">
                                    Tidak ada mahasiswa terdaftar di kelas perkuliahan ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Summary -->
                <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <span class="text-slate-500">
                        Total Mahasiswa: <strong class="text-slate-800">{{ classStudents.length }}</strong>
                    </span>
                    <button
                        type="button"
                        @click="handleSaveManualAttendance"
                        :disabled="isSavingManual"
                        class="px-5 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-black transition cursor-pointer disabled:opacity-50"
                    >
                        💾 Simpan Presensi Pertemuan {{ selectedMeetingNumber }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Fullscreen Projector QR Modal -->
        <div
            v-if="isFullscreenQr"
            class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-sm flex items-center justify-center p-4"
            @click.self="isFullscreenQr = false"
        >
            <div class="bg-white rounded-3xl p-8 max-w-md w-full text-center space-y-5 shadow-2xl">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-red-700">
                        {{ selectedClass?.course?.code }} &bull; Pertemuan {{ selectedMeetingNumber }}
                    </span>
                    <button
                        type="button"
                        @click="isFullscreenQr = false"
                        class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
                <h3 class="text-lg font-black text-slate-900">{{ selectedClass?.course?.name }}</h3>
                <div class="mx-auto w-72 h-72 p-3 rounded-2xl border border-slate-200 bg-white relative">
                    <div v-if="qrSvg" v-html="qrSvg" class="w-full h-full [&>svg]:w-full [&>svg]:h-full"></div>
                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                        <div class="h-12 w-12 rounded-xl bg-white p-1 shadow-md border border-slate-200 flex items-center justify-center">
                            <div class="h-full w-full rounded-lg bg-[#8B1419] text-white flex items-center justify-center font-black text-xs">
                                UKRI
                            </div>
                        </div>
                    </div>
                </div>
                <div class="font-mono text-sm font-black text-slate-800 bg-slate-100 py-2 px-4 rounded-xl select-all">
                    {{ activeQrToken }}
                </div>
            </div>
        </div>
    </div>
</template>
