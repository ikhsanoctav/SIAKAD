<script setup>
defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
});

defineEmits(['navigate']);
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-base font-black text-slate-900">Kartu Rencana Studi (KRS) - Semester Genap 2025/2026</h2>
                            <p class="text-xs text-slate-500">Mata kuliah yang telah disetujui (ACC Perwalian) oleh Dosen Wali.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ✓ Status: ACC Dosen Wali
                            </span>
                            <button
                                type="button"
                                @click="alert('KRS resmi berhasil dicetak.')"
                                class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition"
                            >
                                🖨️ Cetak KRS
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <tr>
                                    <th class="py-3 px-4">Kode MK</th>
                                    <th class="py-3 px-4">Nama Mata Kuliah</th>
                                    <th class="py-3 px-4 text-center">Kelas</th>
                                    <th class="py-3 px-4 text-center">SKS</th>
                                    <th class="py-3 px-4">Dosen Pengampu</th>
                                    <th class="py-3 px-4 text-center">Jadwal Kuliah</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="cls in classes.slice(0, 7)" :key="cls.id" class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-mono font-bold">{{ cls.course.code }}</td>
                                    <td class="py-3 px-4 font-black text-slate-900">{{ cls.course.name }}</td>
                                    <td class="py-3 px-4 text-center font-bold">{{ cls.class_code }}</td>
                                    <td class="py-3 px-4 text-center font-bold">{{ cls.course.credits }}</td>
                                    <td class="py-3 px-4 text-slate-700 font-medium">{{ cls.lecturer?.name }}</td>
                                    <td class="py-3 px-4 text-center font-mono text-[11px] text-slate-500">{{ cls.schedule_day }}, {{ cls.schedule_time }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Disetujui
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
</template>
