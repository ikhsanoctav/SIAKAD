<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    dispensations: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const handleValidateDispensation = (id) => {
    router.post(route('siakad.keuangan.dispensations.validate', id), {}, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="keuangan_dispensasi"
            menu-title="Validasi Dispensasi (Keuangan)"
            header-badge="BIRO KEUANGAN • VALIDASI DISPENSASI"
            header-subtitle="Validasi pengajuan dispensasi yang telah disetujui Wakil Rektor II untuk membuka akses KRS & Kartu Ujian"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Antrean Validasi Dispensasi WR II</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / NPM</th>
                                <th class="px-5 py-3">Bentuk &amp; Kesepakatan WR II</th>
                                <th class="px-5 py-3">Batas Waktu</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Validasi Keuangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="item in dispensations" :key="item.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ item.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ item.student?.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-800">{{ item.dispensation_type }}</div>
                                    <div class="text-[11px] text-slate-500">{{ item.agreed_terms || item.reason }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-slate-600">{{ item.agreed_deadline ? String(item.agreed_deadline).slice(0, 10) : '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">{{ item.status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        v-if="item.status === 'approved_wr2'"
                                        type="button"
                                        @click="handleValidateDispensation(item.id)"
                                        class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs cursor-pointer"
                                    >
                                        ✓ Validasi &amp; Buka Akses
                                    </button>
                                    <span v-else-if="item.status === 'validated_keuangan'" class="text-xs font-bold text-emerald-700">✓ Akses Terbuka</span>
                                    <span v-else class="text-xs text-slate-400">Menunggu WR II</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
