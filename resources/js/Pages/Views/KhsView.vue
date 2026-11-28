<script setup>
import { ref } from 'vue';

defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['navigate']);

const selectedKhsSemester = ref(6);
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-base font-black text-slate-900">Kartu Hasil Studi (KHS) Mahasiswa</h2>
                            <p class="text-xs text-slate-500">Nilai akhir perkuliahan resmi per semester.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-500">Pilih Semester:</span>
                            <select v-model="selectedKhsSemester" class="text-xs rounded-xl border border-slate-200 font-bold px-3 py-1.5">
                                <option :value="6">Semester 6 (Genap 2025/2026)</option>
                                <option :value="5">Semester 5 (Ganjil 2025/2026)</option>
                                <option :value="4">Semester 4 (Genap 2024/2025)</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <div class="flex items-center justify-between text-xs font-bold border-b border-slate-100 pb-3">
                            <div>IPS: <span class="text-[#8B1419] font-black">3.90</span> | IPK: <span class="text-[#8B1419] font-black">3.84</span></div>
                            <div class="text-emerald-700">Maks SKS Semester Depan: 24 SKS</div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <tr>
                                        <th class="py-3 px-4">Kode MK</th>
                                        <th class="py-3 px-4">Mata Kuliah</th>
                                        <th class="py-3 px-4 text-center">SKS</th>
                                        <th class="py-3 px-4 text-center">Nilai</th>
                                        <th class="py-3 px-4 text-center">Bobot</th>
                                        <th class="py-3 px-4 text-center">Mutu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr v-for="c in courses.slice(0, 5)" :key="c.id" class="hover:bg-slate-50">
                                        <td class="py-3 px-4 font-mono font-bold">{{ c.code }}</td>
                                        <td class="py-3 px-4 font-bold text-slate-900">{{ c.name }}</td>
                                        <td class="py-3 px-4 text-center font-bold">{{ c.credits }}</td>
                                        <td class="py-3 px-4 text-center font-black text-emerald-700">A</td>
                                        <td class="py-3 px-4 text-center font-mono">4.00</td>
                                        <td class="py-3 px-4 text-center font-mono font-bold">{{ c.credits * 4 }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
</template>
