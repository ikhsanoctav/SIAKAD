<script setup>
defineProps({
    stats: {
        type: Object,
        default: () => ({ total_students: 9, total_lecturers: 4, total_classes: 8 }),
    },
    classes: {
        type: Array,
        default: () => [],
    },
});

defineEmits(['testApi', 'navigate']);
</script>

<template>
                <div class="space-y-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                                <span>⚡</span>
                                <span>Spesifikasi REST API Gateway SIAKAD UKRI (v2.4)</span>
                            </h2>
                            <span class="px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-emerald-100 text-emerald-800">
                                Status: Online &bull; Ready for LMS
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            API Gateway ini digunakan oleh <strong>LMS UKRI</strong> untuk menarik data kelas perkuliahan, roster mahasiswa perwalian yang telah di-ACC, serta mengirim balik rekap nilai akhir dosen.
                        </p>

                        <!-- API Key Info Card -->
                        <div class="mt-4 p-4 rounded-xl bg-slate-900 text-white space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-400">Autentikasi Header API:</span>
                                <span class="text-emerald-400 font-mono">X-API-KEY</span>
                            </div>
                            <div class="flex items-center justify-between bg-slate-800/80 p-2.5 rounded-lg font-mono text-xs text-amber-300">
                                <span>{{ stats.api_key }}</span>
                                <span class="text-[10px] text-slate-400 font-sans">Gunakan pada header permintaan LMS</span>
                            </div>
                        </div>
                    </div>

                    <!-- Endpoints -->
                    <div class="space-y-3">
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-mono text-xs font-black shrink-0">GET</span>
                                <div>
                                    <div class="font-mono text-xs font-black text-slate-900">/api/v1/health</div>
                                    <div class="text-[11px] text-slate-500">Cek status konektivitas, database, dan ringkasan data SIAKAD.</div>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="$emit('testApi', 'Health Check SIAKAD', '/api/v1/health')"
                                class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 transition"
                            >
                                ⚡ Uji Live Endpoint &rarr;
                            </button>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-mono text-xs font-black shrink-0">GET</span>
                                <div>
                                    <div class="font-mono text-xs font-black text-slate-900">/api/v1/classes</div>
                                    <div class="text-[11px] text-slate-500">Ambil daftar seluruh kelas perkuliahan aktif semester Genap 2025/2026.</div>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="$emit('testApi', 'Daftar Kelas Perkuliahan', '/api/v1/classes')"
                                class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 transition"
                            >
                                ⚡ Uji Live Endpoint &rarr;
                            </button>
                        </div>
                    </div>
                </div>
</template>
