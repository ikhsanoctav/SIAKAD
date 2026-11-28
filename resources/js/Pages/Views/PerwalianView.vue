<script setup>
import { computed, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    classes: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({ academic_year: '2025/2026', semester: 'Genap' }),
    },
});

defineEmits(['toggleApproval', 'navigate']);

const page = usePage();
const maxSks = 24;
const showPerwalianPicker = ref(false);
const searchQuery = ref('');
const selectedClassIds = ref([]);
const perwalianNotes = ref('');
const isSubmitting = ref(false);

const activeAcademicYear = computed(() => {
    return page.props.academicPeriod?.academic_year || props.stats?.academic_year || '2025/2026';
});

const activeSemesterType = computed(() => {
    return page.props.academicPeriod?.semester_type || props.stats?.semester || 'Genap';
});

const isOddPeriod = computed(() => activeSemesterType.value.toLowerCase() === 'ganjil');

// Ambil StudyPlan milik mahasiswa yang sedang login
const currentStudyPlan = computed(() => {
    return props.studyPlans.find(sp => sp.student?.npm === props.studentProfile?.npm) || null;
});

// Sinkronkan pilihan awal dari KRS mahasiswa yang sudah ada
watch(currentStudyPlan, (plan) => {
    if (plan?.items?.length) {
        selectedClassIds.value = plan.items
            .map(item => item.course_class_id || item.course_class?.id)
            .filter(Boolean);
    }
}, { immediate: true });

// Filter seluruh kelas sesuai periode aktif (Ganjil -> semester 1,3,5,7 | Genap -> semester 2,4,6,8)
const periodClasses = computed(() => {
    return props.classes.filter((cc) => {
        const sem = Number(cc.course?.semester || 0);
        if (!sem) return true;
        return isOddPeriod.value ? sem % 2 === 1 : sem % 2 === 0;
    });
});

const availableClasses = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return periodClasses.value.filter((cc) => {
        if (selectedClassIds.value.includes(cc.id)) return false;
        if (!q) return true;
        return (cc.course?.code || '').toLowerCase().includes(q)
            || (cc.course?.name || '').toLowerCase().includes(q)
            || (cc.lecturer?.name || '').toLowerCase().includes(q);
    });
});

const chosenClasses = computed(() => {
    return periodClasses.value.filter(cc => selectedClassIds.value.includes(cc.id));
});

// Kelompokkan daftar mata kuliah tersedia per semester (1,3,5,7 untuk Ganjil | 2,4,6,8 untuk Genap)
const availableBySemester = computed(() => {
    const groups = new Map();
    for (const cc of availableClasses.value) {
        const sem = Number(cc.course?.semester || 0);
        if (!groups.has(sem)) {
            groups.set(sem, []);
        }
        groups.get(sem).push(cc);
    }
    return Array.from(groups.entries())
        .sort((a, b) => a[0] - b[0])
        .map(([semester, items]) => ({ semester, items }));
});

const selectedCredits = computed(() => {
    return props.classes
        .filter(cc => selectedClassIds.value.includes(cc.id))
        .reduce((sum, cc) => sum + Number(cc.course?.credits || 0), 0);
});

const canSelectClass = (cc) => {
    if (selectedClassIds.value.includes(cc.id)) return true;
    return selectedCredits.value + Number(cc.course?.credits || 0) <= maxSks;
};

const toggleClassSelection = (cc) => {
    if (selectedClassIds.value.includes(cc.id)) {
        selectedClassIds.value = selectedClassIds.value.filter(id => id !== cc.id);
        return;
    }
    if (!canSelectClass(cc)) return;
    selectedClassIds.value = [...selectedClassIds.value, cc.id];
};

const submitPerwalian = () => {
    if (selectedClassIds.value.length === 0 || selectedCredits.value > maxSks) return;
    isSubmitting.value = true;
    router.post(
        route('siakad.perwalian.submit'),
        {
            class_ids: selectedClassIds.value,
            notes: perwalianNotes.value || null,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                showPerwalianPicker.value = false;
            },
            onFinish: () => {
                isSubmitting.value = false;
            },
        }
    );
};

// Daftar mata kuliah yang sudah tersimpan di StudyPlan mahasiswa
const enrolledCourseRows = computed(() => {
    const items = currentStudyPlan.value?.items || [];
    return items.map((item, idx) => {
        const cc = item.course_class || props.classes.find(c => c.id === item.course_class_id);
        return {
            no: idx + 1,
            matakuliah: cc ? `${cc.course?.code || ''} - ${cc.course?.name || ''}` : '-',
            semester: cc?.course?.semester || '-',
            dosen: cc?.lecturer?.name || '-',
            hari: cc?.schedule_day || '-',
            waktu: cc?.schedule_time || '-',
            ruangan: cc?.room || '-',
            sks: cc?.course?.credits || 0,
        };
    });
});

const perwalianStatusMeta = computed(() => {
    const st = currentStudyPlan.value?.status;
    if (st === 'approved') {
        return {
            label: 'DISETUJUI (ACC DOSEN WALI)',
            badge: '✓ Disetujui',
            boxClass: 'bg-emerald-50 text-emerald-700 border-emerald-200',
            pillClass: 'bg-emerald-100 text-emerald-800 border-emerald-300',
            icon: '✓',
        };
    }
    if (st === 'submitted' || st === 'pending') {
        return {
            label: 'MENUNGGU ACC DOSEN WALI',
            badge: '⏳ Menunggu ACC',
            boxClass: 'bg-amber-50 text-amber-700 border-amber-200',
            pillClass: 'bg-amber-100 text-amber-800 border-amber-300',
            icon: '⏳',
        };
    }
    return {
        label: 'BELUM MENGAJUKAN PERWALIAN',
        badge: 'Draft',
        boxClass: 'bg-slate-100 text-slate-600 border-slate-200',
        pillClass: 'bg-slate-100 text-slate-700 border-slate-300',
        icon: '📝',
    };
});

const isAlreadyApproved = computed(() => currentStudyPlan.value?.status === 'approved');
const canEditPerwalian = computed(() => !isAlreadyApproved.value);

const perwalianButtonLabel = computed(() => {
    if (showPerwalianPicker.value) {
        return '✕ Tutup Form Perwalian';
    }
    if (currentStudyPlan.value && currentStudyPlan.value.status !== 'approved') {
        return '✏️ Ubah Perwalian';
    }
    return '🚀 Mulai Perwalian';
});

const perwalianError = computed(() => page.props.errors?.perwalian || '');
</script>

<template>
    <div class="space-y-6">
        <!-- Judul Halaman & Breadcrumbs -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Perwalian Akademik</h2>
                <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                    <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                        <span>🏠 Home</span>
                    </button>
                    <span>&rsaquo;</span>
                    <span class="text-slate-600 font-bold">Akademik</span>
                    <span>&rsaquo;</span>
                    <span class="text-[#8B1419] font-bold">Perwalian &amp; Pengambilan Mata Kuliah</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    v-if="canEditPerwalian"
                    type="button"
                    @click="showPerwalianPicker = !showPerwalianPicker"
                    class="px-4 py-2 rounded-xl bg-[#8B1419] hover:bg-[#720e12] text-white font-black text-xs shadow-sm transition flex items-center gap-1.5 cursor-pointer"
                >
                    <span>{{ perwalianButtonLabel }}</span>
                </button>
                <span
                    v-else
                    class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-xs"
                >
                    🔒 Sudah Di-ACC (Terkunci)
                </span>
                <button
                    type="button"
                    @click="alert('Lembar Hasil Perwalian Mahasiswa berhasil diekspor ke PDF.')"
                    class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                >
                    <span>🖨️ Cetak Perwalian (PDF)</span>
                </button>
            </div>
        </div>

        <!-- Panel Interaktif Mulai Perwalian (Otomatis Ganjil / Genap, Maks 24 SKS) -->
        <div v-if="showPerwalianPicker" class="bg-white border-2 border-red-200 rounded-3xl shadow-sm overflow-hidden">
            <div class="p-5 bg-red-50/70 border-b border-red-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <span class="px-2.5 py-0.5 rounded-md bg-red-700 text-white text-[10px] font-black uppercase tracking-wider">
                        Periode Aktif: {{ activeAcademicYear }} &bull; Semester {{ activeSemesterType }}
                    </span>
                    <h3 class="text-base font-black text-slate-900 mt-1.5">
                        Pemilihan Mata Kuliah Perwalian (Semester {{ activeSemesterType }})
                    </h3>
                    <p class="text-xs text-slate-600">
                        Menampilkan seluruh mata kuliah Semester {{ activeSemesterType }} ({{ isOddPeriod ? 'Sem. 1, 3, 5, 7' : 'Sem. 2, 4, 6, 8' }}) secara otomatis. Batas maksimal: <strong>24 SKS</strong>.
                    </p>
                </div>

                <!-- Live Counter SKS -->
                <div class="bg-white rounded-2xl border border-red-200 p-3.5 min-w-[220px] shrink-0 space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-black">
                        <span class="text-slate-600">Total SKS Dipilih:</span>
                        <span :class="selectedCredits >= maxSks ? 'text-amber-700' : 'text-red-700'" class="font-mono text-sm">
                            {{ selectedCredits }} / {{ maxSks }} SKS
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div
                            class="h-full rounded-full transition-all duration-300"
                            :class="selectedCredits >= maxSks ? 'bg-amber-500' : 'bg-[#8B1419]'"
                            :style="{ width: `${Math.min(100, Math.round((selectedCredits / maxSks) * 100))}%` }"
                        ></div>
                    </div>
                    <div class="text-[10px] text-slate-500 font-semibold">
                        {{ selectedClassIds.length }} mata kuliah dipilih &bull; Sisa kuota: {{ maxSks - selectedCredits }} SKS
                    </div>
                </div>
            </div>

            <div v-if="perwalianError" class="mx-5 mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                ⚠️ {{ perwalianError }}
            </div>

            <div class="p-5 space-y-5">
                <!-- Daftar 1: Mata Kuliah Tersedia (dikelompokkan per semester ke bawah) -->
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider">
                            1. Daftar Mata Kuliah Tersedia — Semester {{ activeSemesterType }} ({{ availableClasses.length }})
                        </h4>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari kode, nama mata kuliah, atau dosen..."
                            class="w-full sm:w-80 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs"
                        />
                    </div>

                    <div
                        v-for="group in availableBySemester"
                        :key="`sem-group-${group.semester}`"
                        class="overflow-x-auto border border-slate-200 rounded-2xl shadow-2xs"
                    >
                        <div class="px-4 py-2.5 bg-slate-100/90 border-b border-slate-200 flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 text-xs font-black text-slate-900 uppercase tracking-wider">
                                <span class="px-2 py-0.5 rounded-md bg-[#8B1419] text-white text-[10px]">SEM {{ group.semester }}</span>
                                <span>Semester {{ group.semester }}</span>
                            </span>
                            <span class="text-[11px] font-bold text-slate-600 font-mono">
                                {{ group.items.length }} Matkul &bull; {{ group.items.reduce((s, x) => s + Number(x.course?.credits || 0), 0) }} SKS
                            </span>
                        </div>
                        <table class="w-full min-w-[720px] table-fixed text-left text-xs border-collapse">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="py-2.5 px-3 text-center w-14">Ambil</th>
                                    <th class="py-2.5 px-4 w-[38%]">Mata Kuliah</th>
                                    <th class="py-2.5 px-4 w-[26%]">Dosen Pengampu</th>
                                    <th class="py-2.5 px-3 text-center w-[22%]">Jadwal &amp; Ruang</th>
                                    <th class="py-2.5 px-3 text-center w-20">SKS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="cc in group.items"
                                    :key="cc.id"
                                    @click="toggleClassSelection(cc)"
                                    class="transition"
                                    :class="canSelectClass(cc) ? 'hover:bg-red-50/40 cursor-pointer' : 'opacity-50 cursor-not-allowed'"
                                >
                                    <td class="py-2.5 px-3 text-center" @click.stop>
                                        <input
                                            type="checkbox"
                                            :checked="false"
                                            :disabled="!canSelectClass(cc)"
                                            @change="toggleClassSelection(cc)"
                                            class="rounded border-slate-300 text-[#8B1419] focus:ring-[#8B1419] cursor-pointer"
                                        />
                                    </td>
                                    <td class="py-2.5 px-4">
                                        <div class="font-black text-slate-900 truncate">{{ cc.course?.code }} - {{ cc.course?.name }}</div>
                                        <div class="text-[10px] text-slate-500 truncate">{{ cc.course?.department }} &bull; Kelas {{ cc.class_code }}</div>
                                    </td>
                                    <td class="py-2.5 px-4 font-medium text-slate-800 truncate">{{ cc.lecturer?.name || '-' }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="font-mono font-bold text-red-700">{{ cc.schedule_day }}</span>, {{ cc.schedule_time }}
                                        <div class="text-[10px] text-slate-500 truncate">{{ cc.room }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-mono font-black text-slate-900">
                                        {{ cc.course?.credits || 0 }} SKS
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="availableBySemester.length === 0" class="border border-slate-200 rounded-2xl py-6 text-center text-xs text-slate-400 font-bold">
                        Seluruh mata kuliah yang tersedia pada filter ini sudah diambil atau belum ada kelas dibuka.
                    </div>
                </div>

                <!-- Daftar 2: Mata Kuliah yang Diambil (Ceklis) -->
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1.5">
                            <span>✅</span>
                            <span>2. Mata Kuliah yang Diambil ({{ chosenClasses.length }} Matkul &bull; {{ selectedCredits }} / {{ maxSks }} SKS)</span>
                        </h4>
                    </div>

                    <div class="overflow-x-auto border border-emerald-200 rounded-2xl bg-emerald-50/20">
                        <table class="w-full min-w-[720px] table-fixed text-left text-xs border-collapse">
                            <thead class="bg-emerald-50 border-b border-emerald-200 text-emerald-900 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="py-2.5 px-3 text-center w-14">Dipilih</th>
                                    <th class="py-2.5 px-4 w-[38%]">Mata Kuliah</th>
                                    <th class="py-2.5 px-4 w-[26%]">Dosen Pengampu</th>
                                    <th class="py-2.5 px-3 text-center w-[22%]">Jadwal</th>
                                    <th class="py-2.5 px-3 text-center w-20">SKS</th>
                                    <th class="py-2.5 px-3 text-right w-20">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-100">
                                <tr v-for="cc in chosenClasses" :key="`chosen-${cc.id}`" class="bg-white/80">
                                    <td class="py-2.5 px-3.5 text-center">
                                        <input
                                            type="checkbox"
                                            checked
                                            @change="toggleClassSelection(cc)"
                                            class="rounded border-emerald-400 text-emerald-600 focus:ring-emerald-600 cursor-pointer"
                                        />
                                    </td>
                                    <td class="py-2.5 px-4 font-black text-slate-900">
                                        {{ cc.course?.code }} - {{ cc.course?.name }}
                                    </td>
                                    <td class="py-2.5 px-4 text-slate-700">{{ cc.lecturer?.name || '-' }}</td>
                                    <td class="py-2.5 px-3 text-center font-mono text-slate-600">
                                        {{ cc.schedule_day }}, {{ cc.schedule_time }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-mono font-black text-emerald-800">
                                        {{ cc.course?.credits || 0 }} SKS
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <button
                                            type="button"
                                            @click="toggleClassSelection(cc)"
                                            class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[10px] border border-rose-200 cursor-pointer"
                                        >
                                            ✕ Batal
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="chosenClasses.length === 0">
                                    <td colspan="6" class="py-6 text-center text-slate-400 font-bold">
                                        Belum ada mata kuliah yang dipilih. Centang mata kuliah pada daftar di atas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <input
                        v-model="perwalianNotes"
                        type="text"
                        placeholder="Catatan untuk Dosen Wali (opsional)..."
                        class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs"
                    />
                    <button
                        type="button"
                        :disabled="isSubmitting || selectedClassIds.length === 0 || selectedCredits > maxSks"
                        @click="submitPerwalian"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-sm transition cursor-pointer disabled:opacity-50 shrink-0"
                    >
                        {{ isSubmitting ? 'Mengirim Pengajuan...' : `✓ Ajukan Perwalian (${selectedCredits} SKS)` }}
                    </button>
                </div>
            </div>
        </div>

        <!-- 1. Kotak Status Perwalian Mahasiswa -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3.5">
                    <div :class="perwalianStatusMeta.boxClass" class="h-12 w-12 rounded-xl border flex items-center justify-center font-bold text-2xl shadow-xs shrink-0">
                        {{ perwalianStatusMeta.icon }}
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Status Perwalian {{ activeAcademicYear }} &bull; Semester {{ activeSemesterType }}
                        </span>
                        <h3 class="text-lg font-black text-slate-900">{{ perwalianStatusMeta.label }}</h3>
                    </div>
                </div>

                <span :class="perwalianStatusMeta.pillClass" class="px-3.5 py-1.5 rounded-xl font-bold text-xs border shadow-2xs self-start sm:self-auto">
                    {{ perwalianStatusMeta.badge }}
                </span>
            </div>

            <!-- Data Dosen Wali & Mahasiswa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200 space-y-1">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Dosen Pembimbing Akademik / Wali:</span>
                    <div class="font-black text-slate-900 text-sm">{{ studentProfile.dosen_wali || '-' }}</div>
                    <div class="text-[11px] font-mono text-slate-600">{{ studentProfile.faculty }} &bull; {{ studentProfile.major }}</div>
                </div>
                <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200 space-y-1">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Beban Studi Saat Ini:</span>
                    <div class="font-black text-slate-900 text-sm">
                        {{ currentStudyPlan?.total_credits || 0 }} / 24 SKS &bull; {{ enrolledCourseRows.length }} Mata Kuliah
                    </div>
                    <div class="text-[11px] text-slate-600">NPM: {{ studentProfile.npm }} &bull; {{ studentProfile.semester }}</div>
                </div>
            </div>

            <!-- Catatan Resmi Dosen Wali -->
            <div v-if="currentStudyPlan?.advisor_notes" class="bg-red-50/40 p-4 rounded-xl border border-red-200/60 space-y-1 text-xs">
                <span class="font-bold text-red-800 flex items-center gap-1.5 text-xs">
                    <span>📝</span>
                    <span>Catatan Perwalian:</span>
                </span>
                <p class="text-slate-700 italic pl-5 leading-relaxed">
                    "{{ currentStudyPlan.advisor_notes }}"
                </p>
            </div>
        </div>

        <!-- 2. Tabel Rincian Mata Kuliah Perwalian Mahasiswa -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <span>📚</span>
                    <span>Daftar Mata Kuliah Perwalian ({{ activeSemesterType }} {{ activeAcademicYear }})</span>
                </h4>
                <span class="text-xs font-mono font-bold text-slate-500">Total: {{ currentStudyPlan?.total_credits || 0 }} SKS</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="py-3 px-3.5 text-center w-12">No</th>
                            <th class="py-3 px-4">Mata Kuliah</th>
                            <th class="py-3 px-4">Dosen Pengampu</th>
                            <th class="py-3 px-3 text-center">Jadwal Kuliah</th>
                            <th class="py-3 px-3 text-center">Ruangan</th>
                            <th class="py-3 px-3 text-center">SKS</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <tr
                            v-for="item in enrolledCourseRows"
                            :key="`perwalian-${item.no}`"
                            class="hover:bg-slate-50/80 transition"
                        >
                            <td class="py-3 px-3.5 text-center font-bold text-slate-400">
                                {{ item.no }}
                            </td>
                            <td class="py-3 px-4 font-black text-slate-900">
                                {{ item.matakuliah }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800">
                                {{ item.dosen }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono text-slate-600">
                                <span class="font-bold text-[#d9534f]">{{ item.hari }}</span>, {{ item.waktu }}
                            </td>
                            <td class="py-3 px-3 text-center font-bold text-slate-700">
                                {{ item.ruangan }}
                            </td>
                            <td class="py-3 px-3 text-center font-mono font-black text-slate-900">
                                {{ item.sks }} SKS
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span :class="perwalianStatusMeta.pillClass" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold border">
                                    {{ perwalianStatusMeta.badge }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="enrolledCourseRows.length === 0">
                            <td colspan="7" class="py-8 text-center text-slate-400 font-bold">
                                Belum ada mata kuliah yang diambil. Klik tombol <strong>🚀 Mulai Perwalian</strong> di atas untuk memilih mata kuliah.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
