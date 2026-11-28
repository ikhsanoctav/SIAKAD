<script setup>
defineProps({
    studentProfile: {
        type: Object,
        required: true,
    },
});

defineEmits(['navigate']);

const printCard = () => {
    window.print();
};
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs flex justify-between items-center">
                        <div>
                            <h2 class="text-base font-black text-slate-900">Kartu Peserta Ujian Mahasiswa</h2>
                            <p class="text-xs text-slate-500">Cetak dan bawa kartu ujian resmi saat mengikuti UTS maupun UAS di ruang ujian.</p>
                        </div>
                        <button
                            type="button"
                            @click="alert('Kartu Ujian berhasil diunduh dalam format PDF.')"
                            class="px-3.5 py-2 rounded-xl bg-[#8B1419] hover:bg-[#720e12] text-white font-bold text-xs shadow-xs transition"
                        >
                            🖨️ Cetak Kartu Ujian
                        </button>
                    </div>

                    <div class="bg-white rounded-3xl border-2 border-slate-200 p-6 sm:p-8 shadow-sm space-y-6 max-w-2xl mx-auto">
                        <div class="flex items-center justify-between border-b-2 border-slate-800 pb-4">
                            <div class="flex items-center gap-3">
                                <img src="/images/ukri-logo.png" alt="Logo" class="h-12 w-12 object-contain" />
                                <div>
                                    <h3 class="text-sm font-black text-slate-900">UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA</h3>
                                    <p class="text-[11px] font-bold text-[#8B1419]">KARTU TANDA PESERTA UJIAN (UTS / UAS)</p>
                                </div>
                            </div>
                            <div class="text-right text-[10px] font-mono text-slate-500">
                                <div>T.A 2025/2026</div>
                                <div>SEMESTER GENAP</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">NPM:</span>
                                <span class="font-mono font-black text-slate-900">{{ studentProfile.npm }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">NAMA MAHASISWA:</span>
                                <span class="font-black text-slate-900">{{ studentProfile.name }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">PROGRAM STUDI:</span>
                                <span class="font-black text-slate-900">{{ studentProfile.prodi }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px]">STATUS KEHADIRAN:</span>
                                <span class="font-bold text-emerald-700">✓ Memenuhi Syarat (96.5%)</span>
                            </div>
                        </div>
                    </div>
                </div>
</template>
