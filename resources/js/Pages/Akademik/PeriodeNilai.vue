<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    classes: { type: Array, default: () => [] },
    academicPeriod: { type: Object, default: null },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const togglePeriodField = (field) => {
    if (!props.academicPeriod?.id) return;
    router.post(route('siakad.akademik.periods.toggle', props.academicPeriod.id), { field }, { preserveScroll: true });
};

const handleLockClassGrades = (courseClassId) => {
    router.post(route('siakad.akademik.grades.lock', courseClassId), {}, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="periode_nilai"
            menu-title="Periode KRS & Validasi Kunci Nilai"
            header-badge="ADMIN AKADEMIK (BAAK)"
            header-subtitle="Buka/tutup periode KRS, perubahan KRS, input nilai, serta validasi & kunci nilai akhir"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="space-y-6">
                <!-- Periode KRS & Penilaian -->
                <div v-if="academicPeriod" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-black text-slate-900">
                            Periode Aktif: T.A. {{ academicPeriod.academic_year }} ({{ academicPeriod.semester_type }})
                        </h2>
                        <p class="text-xs text-slate-500">Pengaturan akses pengisian KRS dan input nilai semester berjalan.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button
                            type="button"
                            @click="togglePeriodField('is_krs_open')"
                            :class="academicPeriod.is_krs_open ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'"
                            class="px-4 py-2.5 rounded-xl text-xs font-black cursor-pointer"
                        >
                            {{ academicPeriod.is_krs_open ? '✓ Pengisian KRS Dibuka' : '✕ Pengisian KRS Ditutup' }}
                        </button>
                        <button
                            type="button"
                            @click="togglePeriodField('is_krs_revision_open')"
                            :class="academicPeriod.is_krs_revision_open ? 'bg-amber-600 text-white' : 'bg-slate-200 text-slate-700'"
                            class="px-4 py-2.5 rounded-xl text-xs font-black cursor-pointer"
                        >
                            {{ academicPeriod.is_krs_revision_open ? '✓ Perubahan KRS Dibuka' : '✕ Perubahan KRS Ditutup' }}
                        </button>
                        <button
                            type="button"
                            @click="togglePeriodField('is_grading_open')"
                            :class="academicPeriod.is_grading_open ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700'"
                            class="px-4 py-2.5 rounded-xl text-xs font-black cursor-pointer"
                        >
                            {{ academicPeriod.is_grading_open ? '✓ Input Nilai Dosen Dibuka' : '✕ Input Nilai Ditutup' }}
                        </button>
                    </div>
                </div>

                <!-- Validasi & Penguncian Nilai per Kelas -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="text-base font-black text-slate-900">Validasi &amp; Penguncian Nilai Akhir Kelas</h3>
                        <p class="text-xs text-slate-500">Nilai yang sudah dikunci hanya dapat diubah lewat revisi BAAK atau Superadmin Override.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Kode Kelas</th>
                                    <th class="px-5 py-3">Mata Kuliah</th>
                                    <th class="px-5 py-3">Dosen Pengampu</th>
                                    <th class="px-5 py-3 text-right">Aksi Validasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="cls in classes" :key="cls.id" class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3 font-mono font-bold text-red-700">{{ cls.siakad_class_id }}</td>
                                    <td class="px-5 py-3 font-bold text-slate-900">{{ cls.course?.name }} ({{ cls.class_code }})</td>
                                    <td class="px-5 py-3 text-slate-600">{{ cls.lecturer?.name }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <button
                                            type="button"
                                            @click="handleLockClassGrades(cls.id)"
                                            class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold cursor-pointer"
                                        >
                                            🔒 Validasi &amp; Kunci Nilai
                                        </button>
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
    </div>
</template>
