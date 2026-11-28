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
const selectedDispensation = ref(null);
const decisionForm = ref({
    decision: 'approved_wr2',
    agreed_terms: '',
    agreed_deadline: '',
    wr2_notes: '',
});

const openDecisionModal = (disp) => {
    selectedDispensation.value = disp;
    decisionForm.value = {
        decision: 'approved_wr2',
        agreed_terms: disp.agreed_terms || 'Pelunasan bertahap sesuai kesepakatan dengan WR II.',
        agreed_deadline: disp.agreed_deadline ? String(disp.agreed_deadline).slice(0, 10) : '',
        wr2_notes: disp.wr2_notes || '',
    };
};

const submitDecision = () => {
    if (!selectedDispensation.value) return;
    router.post(route('siakad.wr2.dispensations.decide', selectedDispensation.value.id), decisionForm.value, {
        preserveScroll: true,
        onSuccess: () => { selectedDispensation.value = null; },
    });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="wr2_dispensasi"
            menu-title="Persetujuan Dispensasi (Admin WR II)"
            header-badge="ADMIN WR II • DISPENSASI"
            header-subtitle="Tetapkan bentuk dan batas waktu kesepakatan dispensasi, unggah bukti, dan teruskan ke Keuangan"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Pengajuan Dispensasi Tunggakan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / NPM</th>
                                <th class="px-5 py-3">Jenis &amp; Alasan</th>
                                <th class="px-5 py-3">Batas Waktu</th>
                                <th class="px-5 py-3">Status Alur</th>
                                <th class="px-5 py-3 text-right">Keputusan WR II</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="disp in dispensations" :key="disp.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ disp.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ disp.student?.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-800">{{ disp.dispensation_type }}</div>
                                    <div class="text-[11px] text-slate-500">{{ disp.reason }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-slate-600">{{ disp.agreed_deadline ? String(disp.agreed_deadline).slice(0, 10) : '-' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">{{ disp.status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        v-if="disp.status === 'pending_wr2'"
                                        type="button"
                                        @click="openDecisionModal(disp)"
                                        class="px-3 py-1.5 rounded-lg bg-orange-700 hover:bg-orange-800 text-white font-bold text-xs cursor-pointer"
                                    >
                                        Tinjau &amp; Putuskan
                                    </button>
                                    <span v-else class="text-[11px] font-mono text-slate-500">📎 {{ disp.wr2_proof_path || 'Diproses' }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>

        <div v-if="selectedDispensation" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full p-6 space-y-4 shadow-2xl">
                <h3 class="text-base font-black text-slate-900">Keputusan WR II: {{ selectedDispensation.student?.name }}</h3>
                <div class="space-y-3 text-xs">
                    <select v-model="decisionForm.decision" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                        <option value="approved_wr2">✓ Setujui &amp; Teruskan ke Keuangan</option>
                        <option value="rejected_wr2">✕ Tolak Pengajuan Dispensasi</option>
                    </select>
                    <textarea v-model="decisionForm.agreed_terms" rows="3" placeholder="Bentuk & syarat kesepakatan..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    <input type="date" v-model="decisionForm.agreed_deadline" class="w-full rounded-xl border-slate-300 text-xs" />
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="selectedDispensation = null" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold cursor-pointer">Batal</button>
                    <button type="button" @click="submitDecision" class="px-4 py-2 rounded-xl bg-orange-700 text-white text-xs font-black cursor-pointer">Simpan Keputusan</button>
                </div>
            </div>
        </div>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
