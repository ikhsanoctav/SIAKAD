<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close']);

const submitEdom = () => {
    alert('Terima kasih! Kuesioner Evaluasi Dosen (EDOM) berhasil dikirimkan.');
    emit('close');
};
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4 max-h-[90vh] flex flex-col relative">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <span>✍️</span>
                        <span>Form Evaluasi Dosen Oleh Mahasiswa (EDOM)</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Penilaian bersifat rahasia dan objektif untuk penjaminan mutu perkuliahan.</p>
                </div>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-600 text-sm font-bold w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="flex-1 overflow-y-auto space-y-4 pr-1 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="font-bold text-slate-700 block mb-1">Pilih Dosen &amp; Mata Kuliah:</label>
                    <select class="w-full text-xs rounded-xl border border-slate-200 p-2 font-bold text-slate-800">
                        <option>Popon Dauni, S.T., M.Kom. - SI1501 Pemrograman Modern (Python)</option>
                        <option>Dr. Ir. H. Ahmad Fauzi, M.T. - IF-301 Pemrograman Web</option>
                        <option>Dr. Siti Nurhaliza, M.Cs. - IF-402 Machine Learning</option>
                    </select>
                </div>

                <div class="space-y-3">
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 space-y-2">
                        <span class="font-bold text-slate-800 block">1. Penguasaan Materi Perkuliahan &amp; Praktikum:</span>
                        <div class="flex gap-2">
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs shadow-2xs">Sangat Baik (5)</button>
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold text-xs">Baik (4)</button>
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold text-xs">Cukup (3)</button>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/50 space-y-2">
                        <span class="font-bold text-slate-800 block">2. Ketepatan Waktu &amp; Kehadiran Perkuliahan:</span>
                        <div class="flex gap-2">
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs shadow-2xs">Sangat Tepat (5)</button>
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold text-xs">Tepat (4)</button>
                            <button type="button" class="flex-1 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold text-xs">Cukup (3)</button>
                        </div>
                    </div>

                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Saran / Masukan Mahasiswa:</label>
                        <textarea rows="2" placeholder="Tuliskan masukan yang membangun..." class="w-full text-xs rounded-xl border border-slate-200 p-2.5"></textarea>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[10px] text-slate-400 font-medium">Lembaga Penjaminan Mutu (LPM) UKRI</span>
                <button
                    type="button"
                    @click="submitEdom"
                    class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold text-xs shadow-sm transition cursor-pointer"
                >
                    Kirim Evaluasi Dosen
                </button>
            </div>
        </div>
    </div>
</template>
