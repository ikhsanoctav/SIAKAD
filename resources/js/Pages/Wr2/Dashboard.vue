<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    studentBills: { type: Array, default: () => [] },
    dispensations: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const filterDepartment = ref('ALL');
const selectedDispensation = ref(null);
const decisionForm = ref({
    decision: 'approved_wr2',
    agreed_terms: '',
    agreed_deadline: '',
    wr2_notes: '',
});

const arrearsBills = computed(() => {
    return props.studentBills.filter(b => {
        const isArrear = ['unpaid', 'partial'].includes(b.status);
        const matchDept = filterDepartment.value === 'ALL' || b.student?.department === filterDepartment.value;
        return isArrear && matchDept;
    });
});

const departments = computed(() => {
    const set = new Set(props.studentBills.map(b => b.student?.department).filter(Boolean));
    return ['ALL', ...Array.from(set)];
});

const totalArrearsAmount = computed(() => {
    return arrearsBills.value.reduce((acc, b) => acc + Math.max(0, Number(b.amount) - Number(b.paid_amount)), 0);
});

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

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
        onSuccess: () => {
            selectedDispensation.value = null;
        },
    });
};

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        history_pembayaran: 'siakad.history-pembayaran',
        perjanjian_pembayaran: 'siakad.perjanjian-pembayaran',
    };
    if (routeMap[menuKey] && typeof route === 'function') {
        router.visit(route(routeMap[menuKey]));
    }
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="dashboard"
            menu-title="Dashboard Admin WR II (Keuangan & Umum)"
            header-badge="ADMIN WR II • WAKIL REKTOR II"
            header-subtitle="Pemantauan Tunggakan Mahasiswa & Persetujuan Dispensasi (Diteruskan ke Keuangan)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Banner -->
                <div class="bg-gradient-to-r from-orange-900 via-amber-900 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="space-y-2 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white">
                                Perwakilan Wakil Rektor II
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-orange-400/20 text-orange-200 border border-orange-300/30">
                                Read-Only Tagihan &bull; Approval Dispensasi
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Pemantauan Tunggakan &amp; Persetujuan Dispensasi
                        </h2>
                        <p class="text-xs sm:text-sm text-orange-100 leading-relaxed">
                            Pantau rekap tunggakan mahasiswa per prodi dan semester, tetapkan bentuk serta batas waktu kesepakatan dispensasi, dan teruskan persetujuan ke Bagian Keuangan untuk validasi pembukaan KRS/Ujian.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Mahasiswa Bertunggakan</span>
                            <span class="text-xl">⚠️</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-rose-700">{{ arrearsBills.length }}</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            KRS/Kartu Ujian tertahan hingga lunas/dispensasi
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Total Nominal Tunggakan</span>
                            <span class="text-xl">💸</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-xl font-black text-slate-900">{{ formatRupiah(totalArrearsAmount) }}</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Akses data tagihan bersifat hanya baca (Read-Only)
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Menunggu Keputusan WR II</span>
                            <span class="text-xl">📩</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-amber-600">{{ dispensations.filter(d => d.status === 'pending_wr2').length }}</span>
                            <span class="text-xs font-bold text-slate-500">Pengajuan</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Perlu penetapan kesepakatan &amp; bukti
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Diteruskan ke Keuangan</span>
                            <span class="text-xl">✅</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">{{ dispensations.filter(d => ['approved_wr2', 'validated_keuangan'].includes(d.status)).length }}</span>
                            <span class="text-xs font-bold text-slate-500">Disetujui WR II</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            {{ dispensations.filter(d => d.status === 'validated_keuangan').length }} sudah divalidasi Keuangan
                        </p>
                    </div>
                </div>

                <!-- Pengajuan Dispensasi Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-black text-slate-900">Antrean Pengajuan Dispensasi Tunggakan</h3>
                            <p class="text-xs text-slate-500">Setujui atau tolak berdasarkan kesepakatan kedua belah pihak, lalu teruskan ke Keuangan.</p>
                        </div>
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
                                        <div class="text-[11px] font-mono text-slate-500">{{ disp.student?.npm }} &bull; {{ disp.student?.department }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 max-w-md">
                                        <div class="font-bold text-slate-800">{{ disp.dispensation_type }}</div>
                                        <div class="text-[11px] text-slate-500">{{ disp.reason }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-slate-600">{{ disp.agreed_deadline ? String(disp.agreed_deadline).slice(0, 10) : '-' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            :class="[
                                                disp.status === 'validated_keuangan' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' :
                                                disp.status === 'approved_wr2' ? 'bg-blue-100 text-blue-800 border-blue-300' :
                                                disp.status === 'pending_wr2' ? 'bg-amber-100 text-amber-800 border-amber-300' :
                                                'bg-rose-100 text-rose-800 border-rose-300',
                                                'px-2.5 py-1 rounded-full text-[10px] font-bold border'
                                            ]"
                                        >
                                            {{ disp.status === 'validated_keuangan' ? '✓ Divalidasi Keuangan' : disp.status === 'approved_wr2' ? 'Disetujui WR II (Ke Keuangan)' : disp.status === 'pending_wr2' ? 'Menunggu WR II' : 'Ditolak' }}
                                        </span>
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
                                        <span v-else class="text-[11px] font-mono text-slate-400">
                                            {{ disp.wr2_proof_path ? '📎 Bukti Terlampir' : 'Diproses' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Rincian Tunggakan (Read-Only) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-black text-slate-900">Rincian Mahasiswa Bertunggakan (Read-Only)</h3>
                            <p class="text-xs text-slate-500">Filter berdasarkan program studi untuk memantau kewajiban pembayaran.</p>
                        </div>
                        <select v-model="filterDepartment" class="text-xs font-bold rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5">
                            <option v-for="dept in departments" :key="dept" :value="dept">{{ dept === 'ALL' ? 'Semua Prodi' : dept }}</option>
                        </select>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa</th>
                                    <th class="px-5 py-3">No. Invoice</th>
                                    <th class="px-5 py-3">Total Tagihan</th>
                                    <th class="px-5 py-3">Sudah Dibayar</th>
                                    <th class="px-5 py-3 text-right">Sisa Tunggakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="bill in arrearsBills" :key="bill.id">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ bill.student?.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500">{{ bill.student?.npm }} &bull; {{ bill.student?.department }}</div>
                                    </td>
                                    <td class="px-5 py-3 font-mono text-slate-600">{{ bill.invoice_number }}</td>
                                    <td class="px-5 py-3 font-mono">{{ formatRupiah(bill.amount) }}</td>
                                    <td class="px-5 py-3 font-mono text-emerald-700">{{ formatRupiah(bill.paid_amount) }}</td>
                                    <td class="px-5 py-3 text-right font-mono font-black text-rose-700">{{ formatRupiah(bill.amount - bill.paid_amount) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <!-- Modal Keputusan WR II -->
        <div v-if="selectedDispensation" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 max-w-lg w-full p-6 space-y-4 shadow-2xl">
                <h3 class="text-base font-black text-slate-900">Keputusan Dispensasi WR II: {{ selectedDispensation.student?.name }}</h3>
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Keputusan</label>
                        <select v-model="decisionForm.decision" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option value="approved_wr2">✓ Setujui &amp; Teruskan ke Keuangan</option>
                            <option value="rejected_wr2">✕ Tolak Pengajuan Dispensasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Bentuk &amp; Syarat Kesepakatan Kedua Belah Pihak</label>
                        <textarea v-model="decisionForm.agreed_terms" rows="3" class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Batas Waktu Pelunasan Disepakati</label>
                        <input type="date" v-model="decisionForm.agreed_deadline" class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="selectedDispensation = null" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 cursor-pointer">Batal</button>
                    <button type="button" @click="submitDecision" class="px-4 py-2 rounded-xl bg-orange-700 hover:bg-orange-800 text-white text-xs font-black cursor-pointer">Simpan Keputusan</button>
                </div>
            </div>
        </div>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
