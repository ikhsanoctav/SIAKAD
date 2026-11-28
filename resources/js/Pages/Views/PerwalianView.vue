<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({ approved_study_plans: 9 }),
    },
});

const emit = defineEmits(['toggleApproval', 'navigate']);

const searchQuery = ref('');
const statusFilter = ref('all');

const filteredStudyPlans = computed(() => {
    let list = props.studyPlans;
    if (statusFilter.value !== 'all') {
        list = list.filter((plan) => plan.status === statusFilter.value);
    }
    if (searchQuery.value.trim() !== '') {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (plan) =>
                plan.student_name?.toLowerCase().includes(q) ||
                plan.student_npm?.toLowerCase().includes(q) ||
                plan.academic_advisor?.toLowerCase().includes(q)
        );
    }
    return list;
});

const handleToggle = (id) => {
    emit('toggleApproval', id);
};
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
                                <span class="text-[#8B1419] font-bold">Konsultasi Perwalian &amp; ACC KRS</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a
                                href="https://wa.me/6281220013001?text=Halo%20Bapak%20Popon%20Dauni,%20S.T.,%20M.Kom.,%20saya%20Mochamad%20Fauzan%20(20241320009)%20ingin%20berkonsultasi%20perwalian%20semester%205."
                                target="_blank"
                                rel="noopener noreferrer"
                                class="px-3.5 py-2 rounded-xl bg-[#25D366] hover:bg-[#20ba5a] text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>💬 Hubungi Dosen Wali</span>
                            </a>
                            <button
                                type="button"
                                @click="alert('Lembar Hasil Perwalian Mahasiswa berhasil diekspor ke PDF.')"
                                class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-2xs transition flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>🖨️ Cetak Lembar Perwalian (PDF)</span>
                            </button>
                        </div>
                    </div>

                    <!-- 1. Kotak Status Perwalian Mahasiswa (LMS-UKRI Solid Surface Card) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3.5">
                                <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold text-2xl shadow-xs shrink-0">
                                    ✓
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status Perwalian Semester 5</span>
                                    <h3 class="text-lg font-black text-slate-900">DISETUJUI (ACC DOSEN WALI)</h3>
                                </div>
                            </div>

                            <span class="px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 font-bold text-xs border border-emerald-200 shadow-2xs self-start sm:self-auto">
                                Tgl Disetujui: 18 Februari 2026
                            </span>
                        </div>

                        <!-- Data Dosen Wali & Mahasiswa -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200 space-y-1">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Dosen Pembimbing Akademik / Wali:</span>
                                <div class="font-black text-slate-900 text-sm">Popon Dauni, S.T., M.Kom.</div>
                                <div class="text-[11px] font-mono text-slate-600">NIDN: 0418058501 &bull; Fasilkom UKRI</div>
                            </div>
                            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200 space-y-1">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Beban Studi Disetujui:</span>
                                <div class="font-black text-slate-900 text-sm">20 SKS &bull; 9 Mata Kuliah</div>
                                <div class="text-[11px] text-slate-600">Kelompok: A1 &bull; IPK Terakhir: 3.82</div>
                            </div>
                        </div>

                        <!-- Catatan Resmi Dosen Wali -->
                        <div class="bg-red-50/40 p-4 rounded-xl border border-red-200/60 space-y-1 text-xs">
                            <span class="font-bold text-red-800 flex items-center gap-1.5 text-xs">
                                <span>📝</span>
                                <span>Catatan &amp; Bimbingan Dosen Wali:</span>
                            </span>
                            <p class="text-slate-700 italic pl-5 leading-relaxed">
                                "Rencana studi Semester 5 (Genap 2025/2026) telah disetujui. Fokus pada pemahaman mata kuliah pemrograman modern Python, praktikum, dan persiapan topik skripsi/proyek sistem informasi. Pastikan absensi kuliah selalu di atas 75%."
                            </p>
                        </div>
                    </div>

                    <!-- 2. Tabel Rincian 9 Mata Kuliah yang Telah di-ACC Dosen Wali -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                            <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                                <span>📚</span>
                                <span>Daftar Mata Kuliah Semester 5 yang Di-ACC</span>
                            </h4>
                            <span class="text-xs font-mono font-bold text-slate-500">Total: 20 SKS</span>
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
                                        <th class="py-3 px-4 text-center">Status ACC</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    <tr
                                        v-for="item in jadwalList"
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
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                ✓ Disetujui
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
</template>
