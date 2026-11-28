<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['close', 'openUpload']);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-lg">💰</span>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Status Tunggakan Mahasiswa</h3>
                        <p class="text-[11px] text-slate-500">Pemeriksaan tagihan aktif keuangan UKRI.</p>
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

            <!-- Box Status Hijau Bersih -->
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-1">
                <div class="h-10 w-10 mx-auto rounded-full bg-emerald-500 text-white flex items-center justify-center text-xl font-bold">
                    ✓
                </div>
                <h4 class="font-black text-emerald-900 text-sm mt-1">TIDAK ADA TUNGGAKAN</h4>
                <p class="text-xs text-emerald-700">Semua tagihan SPP dan BPP hingga Semester 5 telah lunas 100%.</p>
            </div>

            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                <div class="flex justify-between p-2.5 bg-slate-50 border-b border-slate-100">
                    <span class="text-slate-500">Total Tagihan (Sem 1-5):</span>
                    <span class="font-mono font-bold text-slate-900">Rp 21.900.000</span>
                </div>
                <div class="flex justify-between p-2.5 bg-white border-b border-slate-100">
                    <span class="text-slate-500">Total Terbayar:</span>
                    <span class="font-mono font-bold text-emerald-700">Rp 21.900.000</span>
                </div>
                <div class="flex justify-between p-2.5 bg-slate-50">
                    <span class="text-slate-500 font-bold">Sisa Kewajiban:</span>
                    <span class="font-mono font-black text-emerald-700">Rp 0 (Lunas)</span>
                </div>
            </div>

            <div class="pt-2 flex justify-between gap-2">
                <button
                    type="button"
                    @click="$emit('openUpload')"
                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                >
                    📤 Upload Bukti Baru
                </button>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
