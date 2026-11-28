<script setup>
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    classes: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const selectedClassId = ref(props.classes[0]?.id || null);
const selectedClass = computed(() => props.classes.find(c => c.id === selectedClassId.value) || props.classes[0]);
const gradeRows = ref([]);

watch(selectedClass, (cls) => {
    if (!cls) return;
    gradeRows.value = (cls.study_plan_items || [])
        .filter(i => i.status === 'active' && i.study_plan?.student)
        .map(i => ({
            study_plan_item_id: i.id,
            npm: i.study_plan.student.npm,
            name: i.study_plan.student.name,
            task_score: i.student_grade?.task_score ?? 85,
            practicum_score: i.student_grade?.practicum_score ?? 85,
            uts_score: i.student_grade?.uts_score ?? 82,
            uas_score: i.student_grade?.uas_score ?? 86,
            grade_letter: i.student_grade?.grade_letter ?? '-',
            is_locked: i.student_grade?.is_locked_by_akademik ?? false,
        }));
}, { immediate: true });

const saveGrades = (finalize) => {
    if (!selectedClass.value) return;
    router.post(route('siakad.grades.save', selectedClass.value.id), {
        grades: gradeRows.value,
        finalize,
    }, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="dosen_penilaian"
            menu-title="Penilaian & Finalisasi Nilai (Dosen)"
            header-badge="DOSEN PENGAMPU • PENILAIAN"
            header-subtitle="Input komponen nilai (Tugas, Praktikum, UTS, UAS), kalkulasi otomatis, dan finalisasi ke Admin Akademik"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <select v-model="selectedClassId" class="rounded-xl border-slate-300 text-xs font-bold">
                        <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.siakad_class_id }} - {{ c.course?.name }}</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="button" @click="saveGrades(false)" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Simpan Draft</button>
                        <button type="button" @click="saveGrades(true)" class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-black cursor-pointer">✓ Finalisasi &amp; Ajukan ke BAAK</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-4 py-3">Mahasiswa / NPM</th>
                                <th class="px-4 py-3">Tugas (20%)</th>
                                <th class="px-4 py-3">Praktikum (15%)</th>
                                <th class="px-4 py-3">UTS (30%)</th>
                                <th class="px-4 py-3">UAS (35%)</th>
                                <th class="px-4 py-3 text-center">Huruf</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="row in gradeRows" :key="row.study_plan_item_id">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900">{{ row.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ row.npm }}</div>
                                </td>
                                <td class="px-4 py-3"><input v-model="row.task_score" :disabled="row.is_locked" type="number" min="0" max="100" class="w-20 rounded-lg border-slate-300 text-xs font-mono" /></td>
                                <td class="px-4 py-3"><input v-model="row.practicum_score" :disabled="row.is_locked" type="number" min="0" max="100" class="w-20 rounded-lg border-slate-300 text-xs font-mono" /></td>
                                <td class="px-4 py-3"><input v-model="row.uts_score" :disabled="row.is_locked" type="number" min="0" max="100" class="w-20 rounded-lg border-slate-300 text-xs font-mono" /></td>
                                <td class="px-4 py-3"><input v-model="row.uas_score" :disabled="row.is_locked" type="number" min="0" max="100" class="w-20 rounded-lg border-slate-300 text-xs font-mono" /></td>
                                <td class="px-4 py-3 text-center font-black">{{ row.grade_letter }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
