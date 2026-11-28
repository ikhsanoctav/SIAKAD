<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    studentProfile: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['close']);

const submitAgreement = () => {
    alert('Pengajuan perjanjian pembayaran berhasil dikirimkan ke Biro Keuangan UKRI.');
    emit('close');
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-lg">📜</span>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Perjanjian Pembayaran &amp; Cicilan BPP</h3>
                        <p class="text-[11px] text-slate-500">Pengajuan dispensasi pembayaran uang kuliah semester UKRI.</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-600 text-sm font-bold w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                <div class="flex justify-between font-bold">
                    <span class="text-slate-600">Mahasiswa:</span>
                    <span class="text-slate-900">{{ studentProfile.name }} ({{ studentProfile.npm }})</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span class="text-slate-600">Semester Pengajuan:</span>
                    <span class="text-red-700">Semester 5 (Genap 2025/2026)</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span class="text-slate-600">Status Saat Ini:</span>
                    <span class="text-emerald-700">Lunas / Bebas Dispensasi</span>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Rencana Termin Cicilan:</label>
                    <select class="w-full rounded-xl border border-slate-200 p-2 text-xs font-medium">
                        <option>Termin 1 (50% Sebelum UTS) + Termin 2 (50% Sebelum UAS)</option>
                        <option>Termin 3 Kali Pembayaran (Bulanan)</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Alasan Pengajuan Dispensasi:</label>
                    <textarea rows="3" placeholder="Tuliskan alasan pengajuan dispensasi pembayaran..." class="w-full rounded-xl border border-slate-200 p-2.5 text-xs"></textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[10px] text-slate-400">Verifikasi BAAK &amp; Keuangan UKRI</span>
                <button
                    type="button"
                    @click="submitAgreement"
                    class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-xs shadow-sm transition cursor-pointer"
                >
                    Ajukan Perjanjian
                </button>
            </div>
        </div>
    </div>
</template>
