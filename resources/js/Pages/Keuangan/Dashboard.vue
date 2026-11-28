<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    studyPlans: {
        type: Array,
        default: () => [],
    },
    classes: {
        type: Array,
        default: () => [],
    },
    lecturers: {
        type: Array,
        default: () => [],
    },
    courses: {
        type: Array,
        default: () => [],
    },
    dispensations: {
        type: Array,
        default: () => [],
    },
    studentBills: {
        type: Array,
        default: () => [],
    },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

const handleValidateDispensation = (dispensationId) => {
    router.post(route('siakad.keuangan.dispensations.validate', dispensationId), {}, {
        preserveScroll: true,
    });
};

const handleVerifyPayment = (bill) => {
    const remaining = Math.max(0, Number(bill.amount) - Number(bill.paid_amount));
    if (remaining <= 0) return;
    router.post(route('siakad.keuangan.bills.verify-payment', bill.id), {
        amount: remaining,
        payment_method: 'Loket Keuangan / VA',
    }, { preserveScroll: true });
};

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        history_pembayaran: 'siakad.history-pembayaran',
        perjanjian_pembayaran: 'siakad.perjanjian-pembayaran',
        kartu_ujian: 'siakad.kartu-ujian',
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
            menu-title="Dashboard Bagian Keuangan (BPP)"
            header-badge="BIRO KEUANGAN & BPP • SIAKAD UKRI"
            header-subtitle="Biro Keuangan Universitas Kebangsaan Republik Indonesia • Pengawasan BPP, SKS & Perjanjian Cicilan Mahasiswa"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                Biro Finansial &amp; BPP
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-400/20 text-emerald-300 border border-emerald-300/30 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Rekonsiliasi Bank Harian: Sesuai
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Panel Biro Keuangan Universitas
                        </h2>
                        <p class="text-xs sm:text-sm text-emerald-100 leading-relaxed">
                            Pantau penerimaan pembayaran Biaya Penyelenggaraan Pendidikan (BPP), validasi surat dispensasi dan perjanjian pembayaran cicilan, serta otorisasi status bebas tunggakan untuk syarat kartu ujian.
                        </p>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Bebas Tunggakan</span>
                            <span class="text-xl">💳</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-emerald-600">8 / 9</span>
                            <span class="text-xs font-bold text-slate-500">Mahasiswa</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Memenuhi syarat ikut UTS/UAS
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Dispensasi WR II</span>
                            <span class="text-xl">📝</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-black text-amber-600">{{ dispensations.filter(d => d.status === 'approved_wr2').length }}</span>
                            <span class="text-xs font-bold text-slate-500">Perlu Validasi</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Sudah disetujui Wakil Rektor II
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Realisasi BPP Masuk</span>
                            <span class="text-xl">💰</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-black text-slate-900">Rp 1.48M</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Bank Mandiri & BSI Virtual Account
                        </p>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-500 mb-2">
                            <span class="text-xs font-black uppercase tracking-wider">Sisa Piutang Berjalan</span>
                            <span class="text-xl">⏳</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-black text-slate-800">Rp 7.2M</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                            Jatuh tempo akhir semester
                        </p>
                    </div>
                </div>

                <!-- Validasi Dispensasi WR II & Tagihan Mahasiswa (PRD 8.5) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">
                                Validasi Dispensasi Tunggakan (Persetujuan WR II)
                            </h3>
                            <p class="text-xs text-slate-500">
                                Dispensasi yang telah disetujui Wakil Rektor II divalidasi Keuangan agar KRS/Kartu Ujian mahasiswa terbuka.
                            </p>
                        </div>
                        <Link
                            :href="route('siakad.perjanjian-pembayaran')"
                            class="text-xs font-bold text-red-700 hover:underline"
                        >
                            Buka Modul Perjanjian &rarr;
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                    <th class="px-5 py-3">Nama Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Bentuk &amp; Kesepakatan WR II</th>
                                    <th class="px-5 py-3">Batas Waktu</th>
                                    <th class="px-5 py-3">Status Alur</th>
                                    <th class="px-5 py-3 text-right">Validasi Keuangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="item in dispensations" :key="item.id" class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900">{{ item.student?.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500 font-semibold">{{ item.student?.npm }} &bull; {{ item.student?.department }}</div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-800">{{ item.dispensation_type }}</div>
                                        <div class="text-[11px] text-slate-500">{{ item.agreed_terms || item.reason }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-slate-500">{{ item.agreed_deadline ? String(item.agreed_deadline).slice(0, 10) : '-' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span
                                            :class="[
                                                item.status === 'validated_keuangan' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' :
                                                item.status === 'approved_wr2' ? 'bg-blue-100 text-blue-800 border-blue-300' :
                                                'bg-amber-100 text-amber-800 border-amber-300',
                                                'px-2.5 py-1 rounded-full text-[10px] font-bold border'
                                            ]"
                                        >
                                            {{ item.status === 'validated_keuangan' ? '✓ Divalidasi Keuangan' : item.status === 'approved_wr2' ? 'Disetujui WR II' : 'Menunggu WR II' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            v-if="item.status === 'approved_wr2'"
                                            type="button"
                                            @click="handleValidateDispensation(item.id)"
                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition cursor-pointer"
                                        >
                                            ✓ Validasi &amp; Buka Akses
                                        </button>
                                        <span v-else-if="item.status === 'validated_keuangan'" class="text-xs text-emerald-700 font-bold">
                                            ✓ Akses Terbuka
                                        </span>
                                        <span v-else class="text-xs text-slate-400 font-bold">
                                            Menunggu WR II
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Verifikasi Tagihan & Penerbitan Kuitansi Otomatis -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="text-base font-black text-slate-900">Tagihan Mahasiswa &amp; Penerbitan Kuitansi Otomatis</h3>
                        <p class="text-xs text-slate-500">Nomor kuitansi dibuat otomatis oleh sistem (immutable) saat pembayaran diverifikasi.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa / Invoice</th>
                                    <th class="px-5 py-3">Tagihan</th>
                                    <th class="px-5 py-3">Terbayar</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="bill in studentBills.slice(0, 6)" :key="bill.id">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ bill.student?.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500">{{ bill.invoice_number }}</div>
                                    </td>
                                    <td class="px-5 py-3 font-mono">{{ formatRupiah(bill.amount) }}</td>
                                    <td class="px-5 py-3 font-mono text-emerald-700">{{ formatRupiah(bill.paid_amount) }}</td>
                                    <td class="px-5 py-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">{{ bill.status }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <button
                                            v-if="['unpaid', 'partial'].includes(bill.status)"
                                            type="button"
                                            @click="handleVerifyPayment(bill)"
                                            class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold cursor-pointer"
                                        >
                                            Lunasi &amp; Terbitkan Kuitansi
                                        </button>
                                        <span v-else class="text-[11px] font-mono text-emerald-700 font-bold">✓ KWT Terbit</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
