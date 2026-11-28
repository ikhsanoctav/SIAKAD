<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    letterRequests: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const handleIssueLetter = (id) => {
    router.post(route('siakad.tu.letters.issue', id), {}, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="layanan_surat"
            menu-title="Layanan Surat & Penomoran Otomatis (TU)"
            header-badge="TATA USAHA • PELAYANAN SURAT"
            header-subtitle="Verifikasi dan penerbitan surat resmi mahasiswa dengan nomor otomatis & kode QR verifikasi"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Antrean Permohonan Surat Mahasiswa ({{ letterRequests.length }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">Mahasiswa / NPM</th>
                                <th class="px-5 py-3">Jenis Surat</th>
                                <th class="px-5 py-3">Keperluan</th>
                                <th class="px-5 py-3">Nomor Surat</th>
                                <th class="px-5 py-3">Status &amp; QR</th>
                                <th class="px-5 py-3 text-right">Aksi TU</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="letter in letterRequests" :key="letter.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ letter.student?.name }}</div>
                                    <div class="text-[11px] font-mono text-slate-500">{{ letter.student?.npm }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-800">{{ letter.letter_type }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ letter.purpose }}</td>
                                <td class="px-5 py-3.5 font-mono text-slate-700">{{ letter.letter_number || 'Belum Terbit' }}</td>
                                <td class="px-5 py-3.5">
                                    <span
                                        :class="letter.status === 'issued' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-blue-100 text-blue-800 border-blue-300'"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold border"
                                    >
                                        {{ letter.status === 'issued' ? `✓ Terbit (${letter.qr_verification_code})` : 'Menunggu Verifikasi' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        v-if="letter.status !== 'issued'"
                                        type="button"
                                        @click="handleIssueLetter(letter.id)"
                                        class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs cursor-pointer"
                                    >
                                        🖨️ Terbitkan &amp; Nomor Otomatis
                                    </button>
                                    <span v-else class="text-xs font-mono font-bold text-emerald-700">✓ Selesai</span>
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
