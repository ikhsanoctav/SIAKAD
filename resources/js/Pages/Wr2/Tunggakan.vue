<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    studentBills: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const filterDepartment = ref('ALL');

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

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="wr2_tunggakan"
            menu-title="Pemantauan Tunggakan (Admin WR II)"
            header-badge="ADMIN WR II • DATA TUNGGAKAN"
            header-subtitle="Rincian mahasiswa bertunggakan per program studi (hanya baca / read-only)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-black text-slate-900">Rincian Mahasiswa Bertunggakan ({{ arrearsBills.length }})</h2>
                        <p class="text-xs text-slate-500">Akses data tagihan dan pembayaran hanya baca.</p>
                    </div>
                    <select v-model="filterDepartment" class="text-xs font-bold rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5">
                        <option v-for="dept in departments" :key="dept" :value="dept">{{ dept === 'ALL' ? 'Semua Prodi' : dept }}</option>
                    </select>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / NPM</th>
                                <th class="px-5 py-3">No. Invoice</th>
                                <th class="px-5 py-3">Tagihan</th>
                                <th class="px-5 py-3">Terbayar</th>
                                <th class="px-5 py-3 text-right">Sisa Tunggakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="bill in arrearsBills" :key="bill.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ bill.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ bill.student?.npm }} &bull; {{ bill.student?.department }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-slate-600">{{ bill.invoice_number }}</td>
                                <td class="px-5 py-3.5 font-mono">{{ formatRupiah(bill.amount) }}</td>
                                <td class="px-5 py-3.5 font-mono text-emerald-700">{{ formatRupiah(bill.paid_amount) }}</td>
                                <td class="px-5 py-3.5 text-right font-mono font-black text-rose-700">{{ formatRupiah(bill.amount - bill.paid_amount) }}</td>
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
