<script setup>
import { ref } from 'vue';

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'uploaded']);

const isUploadingTransfer = ref(false);
const transferSuccessMsg = ref('');
const transferBankName = ref('BNI Virtual Account');
const transferAmount = ref('4.000.000');

const handleTransferUpload = () => {
    isUploadingTransfer.value = true;
    setTimeout(() => {
        isUploadingTransfer.value = false;
        transferSuccessMsg.value = `Bukti transfer berhasil diunggah sebesar Rp ${transferAmount.value}. Menunggu verifikasi Biro Keuangan UKRI (1x24 Jam).`;
        setTimeout(() => {
            transferSuccessMsg.value = '';
            emit('uploaded');
            emit('close');
        }, 1800);
    }, 1000);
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
                    <span class="text-lg">📤</span>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Upload Bukti Transfer Bank</h3>
                        <p class="text-[11px] text-slate-500">Konfirmasi pembayaran BPP / UKT mahasiswa UKRI.</p>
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

            <div v-if="transferSuccessMsg" class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold">
                ✅ {{ transferSuccessMsg }}
            </div>

            <form @submit.prevent="handleTransferUpload" class="space-y-3 text-xs">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Pilih Rekening Tujuan / Virtual Account:</label>
                    <select v-model="transferBankName" class="w-full rounded-xl border border-slate-200 p-2 text-xs font-bold">
                        <option value="BNI Virtual Account">BNI Virtual Account (98820241320009)</option>
                        <option value="Bank Mandiri UKRI">Bank Mandiri Giro UKRI (130-00-1234567-8)</option>
                        <option value="BSI Syariah UKRI">Bank Syariah Indonesia / BSI (711-2345-678)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Nominal Transfer (Rp):</label>
                        <input
                            type="text"
                            v-model="transferAmount"
                            class="w-full rounded-xl border border-slate-200 p-2 font-mono font-bold text-xs"
                        />
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Tanggal Bayar:</label>
                        <input
                            type="date"
                            value="2026-02-12"
                            class="w-full rounded-xl border border-slate-200 p-2 font-medium text-xs"
                        />
                    </div>
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Lampiran File Struk / Bukti Transfer (JPG/PNG/PDF):</label>
                    <input
                        type="file"
                        accept="image/*,application/pdf"
                        required
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 border border-slate-200 rounded-xl p-1"
                    />
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <button
                        type="button"
                        @click="$emit('close')"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="isUploadingTransfer"
                        class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg v-if="isUploadingTransfer" class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>{{ isUploadingTransfer ? 'Mengunggah...' : 'Unggah & Konfirmasi' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
