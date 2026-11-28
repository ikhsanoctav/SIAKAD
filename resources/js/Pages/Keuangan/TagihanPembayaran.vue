<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    studentBills: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

const handleVerifyPayment = (bill) => {
    const remaining = Math.max(0, Number(bill.amount) - Number(bill.paid_amount));
    if (remaining <= 0) return;
    router.post(route('siakad.keuangan.bills.verify-payment', bill.id), {
        amount: remaining,
        payment_method: 'Loket Keuangan / VA',
    }, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="keuangan_tagihan"
            menu-title="Tagihan & Penerbitan Kuitansi (Keuangan)"
            header-badge="BIRO KEUANGAN • TAGIHAN & KUITANSI"
            header-subtitle="Verifikasi pembayaran mahasiswa dan penerbitan nomor kuitansi otomatis (immutable)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Daftar Tagihan &amp; Pembayaran Mahasiswa</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / Invoice</th>
                                <th class="px-5 py-3">Tagihan</th>
                                <th class="px-5 py-3">Terbayar</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi Keuangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="bill in studentBills" :key="bill.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ bill.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ bill.invoice_number }} &bull; {{ bill.student?.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-mono">{{ formatRupiah(bill.amount) }}</td>
                                <td class="px-5 py-3.5 font-mono text-emerald-700">{{ formatRupiah(bill.paid_amount) }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">{{ bill.status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        v-if="['unpaid', 'partial'].includes(bill.status)"
                                        type="button"
                                        @click="handleVerifyPayment(bill)"
                                        class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold cursor-pointer"
                                    >
                                        Lunasi &amp; Terbitkan Kuitansi
                                    </button>
                                    <span v-else class="text-xs font-mono font-bold text-emerald-700">✓ KWT Terbit</span>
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
