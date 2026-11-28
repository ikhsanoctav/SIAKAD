<script setup>
defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['openAgreement', 'navigate']);
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
                        <h2 class="text-base font-black text-slate-900">Perjanjian Dispensasi &amp; Cicilan Biaya Kuliah</h2>
                        <p class="text-xs text-slate-500">Pengajuan skema cicilan pembayaran BPP bagi mahasiswa yang membutuhkan dispensasi waktu.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-3 text-xs">
                        <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-emerald-900">
                            <span class="font-bold block text-sm">Status: Tidak Memiliki Tunggakan</span>
                            <span class="text-xs text-emerald-700 mt-0.5 block">Seluruh kewajiban biaya semester Genap 2025/2026 telah terlunasi secara penuh.</span>
                        </div>
                    </div>
                </div>
</template>
