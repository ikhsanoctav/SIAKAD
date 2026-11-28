<script setup>
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    scopedGrades: { type: Array, default: () => [] },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const editingGrade = ref(null);
const editScore = ref(0);
const editReason = ref('');

const openEditModal = (g) => {
    editingGrade.value = g;
    editScore.value = g.final_score;
    editReason.value = '';
};

const submitGradeUpdate = () => {
    if (!editingGrade.value || editReason.value.trim().length < 5) {
        alert('Alasan pembaruan nilai wajib diisi minimal 5 karakter (tercatat Audit Log).');
        return;
    }
    router.post(route('siakad.tu.grades.update', editingGrade.value.id), {
        final_score: editScore.value,
        reason: editReason.value,
    }, {
        preserveScroll: true,
        onSuccess: () => { editingGrade.value = null; },
    });
};

const printPdf = () => {
    window.print();
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="tu_nilai"
            menu-title="Ekspor & Pembaruan Nilai (Tata Usaha)"
            :header-badge="`TATA USAHA • ${authUser?.scope_label || 'LINGKUP AKUN'}`"
            header-subtitle="Ekspor nilai ke Excel/CSV atau PDF serta pembaruan nilai sesuai lingkup fakultas/prodi (wajib alasan & audit logged)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-black text-slate-900">Daftar Nilai Mahasiswa ({{ scopedGrades.length }})</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-teal-100 text-teal-900 border border-teal-300">
                                {{ authUser?.scope_label }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Hanya menampilkan nilai mahasiswa sesuai lingkup fakultas/prodi akun Anda.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a
                            :href="route('siakad.tu.grades.export')"
                            class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-black"
                        >
                            📊 Ekspor Excel / CSV
                        </a>
                        <button
                            type="button"
                            @click="printPdf"
                            class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-black cursor-pointer"
                        >
                            🖨️ Cetak / PDF
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / NPM</th>
                                <th class="px-5 py-3">Program Studi</th>
                                <th class="px-5 py-3">Mata Kuliah &amp; Kelas</th>
                                <th class="px-5 py-3 text-center">Nilai Akhir</th>
                                <th class="px-5 py-3 text-center">Huruf</th>
                                <th class="px-5 py-3 text-right">Pembaruan Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="g in scopedGrades" :key="g.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ g.study_plan_item?.study_plan?.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ g.study_plan_item?.study_plan?.student?.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ g.study_plan_item?.study_plan?.student?.department }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-800">{{ g.study_plan_item?.course_class?.course?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ g.study_plan_item?.course_class?.siakad_class_id }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-center font-mono font-bold">{{ g.final_score }}</td>
                                <td class="px-5 py-3.5 text-center font-black">{{ g.grade_letter }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        type="button"
                                        @click="openEditModal(g)"
                                        class="px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold cursor-pointer"
                                    >
                                        ✏️ Perbarui Nilai
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>

        <div v-if="editingGrade" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 space-y-4 shadow-2xl">
                <h3 class="text-base font-black text-slate-900">Pembaruan Nilai ({{ editingGrade.study_plan_item?.study_plan?.student?.name }})</h3>
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Nilai Akhir Baru (0 - 100)</label>
                        <input v-model="editScore" type="number" step="0.01" min="0" max="100" class="w-full rounded-xl border-slate-300 text-xs font-mono font-bold" />
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Alasan Wajib Pembaruan (Audit Log)</label>
                        <textarea v-model="editReason" rows="3" placeholder="Contoh: Koreksi kesalahan input nilai praktikum oleh TU Prodi..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="editingGrade = null" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="button" @click="submitGradeUpdate" class="px-4 py-2 rounded-xl bg-teal-700 text-white text-xs font-black cursor-pointer">Simpan &amp; Catat Audit</button>
                </div>
            </div>
        </div>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
