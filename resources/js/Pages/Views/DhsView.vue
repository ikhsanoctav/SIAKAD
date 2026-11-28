<script setup>
import { ref } from 'vue';

defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['openEdom', 'navigate']);

const dhsFilterSemester = ref('all'); // all, 1, 2
const showEdomModal = ref(false);
const isSubmittingEdom = ref(false);
const edomSuccessMessage = ref('');

const dhsSemester1 = [
    { no: 1, matakuliah: 'AGAMA', kehadiran: 94, tugas: 50, uts: 68, uas: 0, total: 0, grade: '0', sks: 2 },
    { no: 2, matakuliah: 'ALGORITMA PEMROGRAMAN', kehadiran: 81, tugas: 50, uts: 60, uas: 92, total: 70.8, grade: 'AB', sks: 3 },
    { no: 3, matakuliah: 'BAHASA INGGRIS I', kehadiran: 94, tugas: 95, uts: 94, uas: 90, total: 90.75, grade: 'A', sks: 2 },
    { no: 4, matakuliah: 'JARINGAN KOMPUTER', kehadiran: 88, tugas: 80, uts: 97, uas: 88, total: 89, grade: 'A', sks: 3 },
    { no: 5, matakuliah: 'KALKULUS I', kehadiran: 81, tugas: 80, uts: 29, uas: 12, total: 50, grade: 'C', sks: 3 },
    { no: 6, matakuliah: 'MATEMATIKA DISKRIT', kehadiran: 88, tugas: 88, uts: 37, uas: 75, total: 69, grade: 'B', sks: 3 },
    { no: 7, matakuliah: 'PANCASILA', kehadiran: 100, tugas: 68, uts: 60, uas: 86, total: 80, grade: 'A', sks: 2 },
    { no: 8, matakuliah: 'PENGANTAR MANAJEMEN', kehadiran: 100, tugas: 80, uts: 90, uas: 90, total: 90, grade: 'A', sks: 2 },
    { no: 9, matakuliah: 'PENGANTAR TEKNOLOGI INFORMASI', kehadiran: 100, tugas: 80, uts: 90, uas: 90, total: 89, grade: 'A', sks: 2 },
    { no: 10, matakuliah: 'PRAKTIKUM ALGORITMA PEMROGRAMAN', kehadiran: 81, tugas: 95, uts: 95, uas: 85, total: 88.1, grade: 'A', sks: 1 },
];

const dhsSemester2 = [
    { no: 1, matakuliah: 'BAHASA INGGRIS II', kehadiran: 81, tugas: 60, uts: 63, uas: 68, total: 67, grade: 'B', sks: 2 },
    { no: 2, matakuliah: 'ETIKA PROFESI DAN PROFESIONAL', kehadiran: 100, tugas: 95, uts: 90, uas: 80, total: 86, grade: 'A', sks: 2 },
    { no: 3, matakuliah: 'KALKULUS II', kehadiran: 75, tugas: 80, uts: 52, uas: 10, total: 53, grade: 'C', sks: 3 },
    { no: 4, matakuliah: 'KEWARGANEGARAAN', kehadiran: 63, tugas: 70, uts: 65, uas: 68, total: 67, grade: 'B', sks: 2 },
    { no: 5, matakuliah: 'KONSEP SISTEM INFORMASI', kehadiran: 94, tugas: 80, uts: 80, uas: 80, total: 80, grade: 'A', sks: 3 },
];


const getGradeBadgeClass = (grade) => {
    switch (grade) {
        case 'A':
            return 'bg-emerald-100 text-emerald-800 border-emerald-300';
        case 'AB':
            return 'bg-blue-100 text-blue-800 border-blue-300';
        case 'B':
            return 'bg-sky-100 text-sky-800 border-sky-300';
        case 'C':
            return 'bg-amber-100 text-amber-800 border-amber-300';
        case '0':
        case 'D':
        case 'E':
            return 'bg-rose-100 text-rose-800 border-rose-300';
        default:
            return 'bg-slate-100 text-slate-800 border-slate-300';
    }
};
</script>

<template>
                <div class="space-y-5">
                    <!-- Judul Halaman & Breadcrumbs Sesuai Gambar Asli -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Data Hasil Studi</h2>
                            <!-- Breadcrumb: Home > Data Hasil Studi > Laporan -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mt-1">
                                <button type="button" @click="$emit('navigate', 'dashboard')" class="hover:text-[#8B1419] flex items-center gap-1 cursor-pointer">
                                    <span>🏠 Home</span>
                                </button>
                                <span>&rsaquo;</span>
                                <span class="text-slate-600 font-bold">Data Hasil Studi</span>
                                <span>&rsaquo;</span>
                                <span class="text-[#8B1419] font-bold">Laporan</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi & Filter Semester -->
                        <div class="flex items-center gap-2">
                            <div class="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200 text-xs font-bold">
                                <button
                                    type="button"
                                    @click="dhsFilterSemester = 'all'"
                                    :class="dhsFilterSemester === 'all' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                >
                                    Semua
                                </button>
                                <button
                                    type="button"
                                    @click="dhsFilterSemester = '1'"
                                    :class="dhsFilterSemester === '1' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                >
                                    Sem. 1
                                </button>
                                <button
                                    type="button"
                                    @click="dhsFilterSemester = '2'"
                                    :class="dhsFilterSemester === '2' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                                >
                                    Sem. 2
                                </button>
                            </div>

                            <button
                                type="button"
                                @click="alert('Laporan Resmi Data Hasil Studi (DHS) berhasil diekspor ke format PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak DHS (PDF)</span>
                            </button>
                        </div>
                    </div>

                    <!-- 1. Banner Pemberitahuan Evaluasi Dosen (LMS-UKRI Alert Card) -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 shadow-sm text-center space-y-1.5">
                        <h3 class="text-xs sm:text-sm font-black uppercase tracking-wider text-sky-950">
                            PENGISIAN FORM EVALUASI DOSEN OLEH MAHASISWA (EDOM)
                        </h3>
                        <p class="text-xs text-sky-800">
                            Silahkan isi evaluasi kinerja dosen secara obyektif untuk peningkatan mutu pembelajaran UKRI.
                        </p>
                        <div class="pt-1">
                            <button
                                type="button"
                                @click="$emit('openEdom')"
                                class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-xs shadow-xs transition cursor-pointer inline-flex items-center gap-1.5"
                            >
                                <span>✍️ Buka Form Evaluasi Dosen (EDOM)</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>

                    <!-- 2. Kotak Identitas Mahasiswa (LMS-UKRI Solid Surface) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm space-y-2 text-xs text-slate-700">
                        <div class="font-black uppercase tracking-wider text-[11px] text-slate-900 border-b border-slate-100 pb-2 flex items-center justify-between">
                            <span>Data Hasil Studi &bull; Transkrip Akademik</span>
                            <span class="text-slate-400 font-normal">Fakultas Ilmu Komputer &amp; Sistem Informasi</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-400 uppercase text-[10px] w-12">NPM</span>
                                <span class="font-mono font-black text-slate-900 text-xs sm:text-sm bg-slate-100 px-2.5 py-0.5 rounded border border-slate-200">{{ studentProfile.npm }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-400 uppercase text-[10px] w-12">NAMA</span>
                                <span class="font-black text-slate-900 text-xs sm:text-sm uppercase">{{ studentProfile.name }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Tabel Data Hasil Studi Lengkap (Semester 1 & Semester 2) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <!-- Header Kolom Tabel Sesuai Gambar -->
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px] tracking-wider">
                                    <tr>
                                        <th class="py-3 px-3.5 text-center w-12">No</th>
                                        <th class="py-3 px-4 min-w-[200px]">MATAKULIAH</th>
                                        <th class="py-3 px-3 text-center min-w-[90px]">Kehadiran<br><span class="text-[9px] font-normal lowercase">(Tot. Hari)</span></th>
                                        <th class="py-3 px-3 text-center min-w-[80px]">Tugas<br><span class="text-[9px] font-normal lowercase">(0 - 100)</span></th>
                                        <th class="py-3 px-3 text-center min-w-[80px]">UTS<br><span class="text-[9px] font-normal lowercase">(0 - 100)</span></th>
                                        <th class="py-3 px-3 text-center min-w-[80px]">UAS<br><span class="text-[9px] font-normal lowercase">(0 - 100)</span></th>
                                        <th class="py-3 px-3 text-center min-w-[70px]">Total</th>
                                        <th class="py-3 px-3.5 text-center min-w-[60px]">Grade</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    <!-- ============================================== -->
                                    <!-- HEADER GRUP: SEMESTER 1                        -->
                                    <!-- ============================================== -->
                                    <template v-if="dhsFilterSemester === 'all' || dhsFilterSemester === '1'">
                                        <tr class="bg-slate-100/90 border-y border-slate-200">
                                            <td colspan="8" class="py-2.5 px-4 font-black text-slate-900 text-xs uppercase tracking-wider">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <span class="h-2 w-2 rounded-full bg-red-600"></span>
                                                    <span>Semester 1</span>
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- 10 Baris Mata Kuliah Semester 1 Sesuai Gambar -->
                                        <tr
                                            v-for="item in dhsSemester1"
                                            :key="`sem1-${item.no}`"
                                            class="hover:bg-slate-50/80 transition-colors"
                                        >
                                            <td class="py-2.5 px-3.5 text-center font-bold text-slate-400">
                                                {{ item.no }}
                                            </td>
                                            <td class="py-2.5 px-4 font-black text-slate-900">
                                                {{ item.matakuliah }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.kehadiran }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.tugas }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.uts }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.uas }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-900">
                                                {{ item.total }}
                                            </td>
                                            <td class="py-2.5 px-3.5 text-center">
                                                <span
                                                    :class="getGradeBadgeClass(item.grade)"
                                                    class="inline-block px-2 py-0.5 rounded text-[10px] font-black border uppercase"
                                                >
                                                    {{ item.grade }}
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- Footer Catatan Semester 1 Sesuai Gambar -->
                                        <tr class="bg-slate-50/40 border-b border-slate-200">
                                            <td colspan="8" class="py-2.5 px-4 text-right text-[11px] text-slate-400 italic font-medium">
                                                Pengisian nilai belum lengkap
                                            </td>
                                        </tr>
                                    </template>

                                    <!-- ============================================== -->
                                    <!-- HEADER GRUP: SEMESTER 2                        -->
                                    <!-- ============================================== -->
                                    <template v-if="dhsFilterSemester === 'all' || dhsFilterSemester === '2'">
                                        <tr class="bg-slate-100/90 border-y border-slate-200">
                                            <td colspan="8" class="py-2.5 px-4 font-black text-slate-900 text-xs uppercase tracking-wider">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <span class="h-2 w-2 rounded-full bg-red-600"></span>
                                                    <span>Semester 2</span>
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- 5 Baris Mata Kuliah Semester 2 Sesuai Gambar -->
                                        <tr
                                            v-for="item in dhsSemester2"
                                            :key="`sem2-${item.no}`"
                                            class="hover:bg-slate-50/80 transition-colors"
                                        >
                                            <td class="py-2.5 px-3.5 text-center font-bold text-slate-400">
                                                {{ item.no }}
                                            </td>
                                            <td class="py-2.5 px-4 font-black text-slate-900">
                                                {{ item.matakuliah }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.kehadiran }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.tugas }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.uts }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700">
                                                {{ item.uas }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-900">
                                                {{ item.total }}
                                            </td>
                                            <td class="py-2.5 px-3.5 text-center">
                                                <span
                                                    :class="getGradeBadgeClass(item.grade)"
                                                    class="inline-block px-2 py-0.5 rounded text-[10px] font-black border uppercase"
                                                >
                                                    {{ item.grade }}
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- Footer Catatan Semester 2 Sesuai Gambar -->
                                        <tr class="bg-slate-50/40 border-b border-slate-200">
                                            <td colspan="8" class="py-2.5 px-4 text-right text-[11px] text-emerald-700 italic font-medium">
                                                Nilai resmi terverifikasi Bagian Akademik &bull; IPS: 3.82
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
</template>
