<script setup>
defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['navigate']);
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
                        <h2 class="text-base font-black text-slate-900">Layanan Pengajuan Cuti Akademik</h2>
                        <p class="text-xs text-slate-500">Mahasiswa dapat mengajukan cuti akademik maksimal 2 semester dengan persetujuan BAAK &amp; Fakultas.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-4 max-w-xl">
                        <div class="p-3.5 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 font-medium">
                            Status saat ini: <strong>Aktif Kuliah</strong>. Tidak ada permohonan cuti aktif.
                        </div>

                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="font-bold text-slate-700 block mb-1">Pilih Semester Cuti:</label>
                                <select class="w-full text-xs rounded-xl border border-slate-200 p-2.5">
                                    <option>Semester Ganjil 2026/2027</option>
                                    <option>Semester Genap 2026/2027</option>
                                </select>
                            </div>

                            <div>
                                <label class="font-bold text-slate-700 block mb-1">Alasan Pengajuan Cuti:</label>
                                <textarea rows="3" placeholder="Tuliskan alasan pengajuan cuti secara rinci..." class="w-full text-xs rounded-xl border border-slate-200 p-2.5"></textarea>
                            </div>

                            <button
                                type="button"
                                @click="alert('Permohonan cuti telah diajukan ke BAAK UKRI.')"
                                class="px-4 py-2.5 rounded-xl bg-[#8B1419] text-white font-bold text-xs hover:bg-[#720e12] transition"
                            >
                                Ajukan Permohonan Cuti
                            </button>
                        </div>
                    </div>
                </div>
</template>
