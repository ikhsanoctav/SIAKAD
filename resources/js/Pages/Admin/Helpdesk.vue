<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    helpdeskTickets: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);

const updateTicket = (ticketId, status) => {
    router.post(route('siakad.helpdesk.update', ticketId), {
        status,
        resolution_notes: status === 'escalated_superadmin'
            ? 'Dieskalasi oleh Admin SIAKAD ke Superadmin (UPT IT) untuk penanganan lanjutan.'
            : 'Ditindaklanjuti dan diselesaikan oleh Admin SIAKAD.',
    }, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="helpdesk"
            menu-title="Helpdesk & Eskalasi Tiket"
            header-badge="ADMIN SIAKAD (PUSKOM) • HELPDESK"
            header-subtitle="Terima, tindak lanjuti, dan eskalasikan tiket kendala pengguna ke Superadmin (UPT IT)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Antrean Tiket Helpdesk Pengguna ({{ helpdeskTickets.length }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                <th class="px-5 py-3">No. Tiket &amp; Pelapor</th>
                                <th class="px-5 py-3">Kategori &amp; Subjek</th>
                                <th class="px-5 py-3">Prioritas</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi Admin SIAKAD</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="t in helpdeskTickets" :key="t.id" class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="font-mono font-bold text-red-700">{{ t.ticket_number }}</div>
                                    <div class="text-[11px] text-slate-600">{{ t.user?.name }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">[{{ t.category }}] {{ t.subject }}</div>
                                    <div class="text-[11px] text-slate-500">{{ t.description }}</div>
                                </td>
                                <td class="px-5 py-3.5 uppercase font-bold">{{ t.priority }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 uppercase">{{ t.status }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-1.5">
                                    <button
                                        v-if="t.status !== 'resolved'"
                                        type="button"
                                        @click="updateTicket(t.id, 'escalated_superadmin')"
                                        class="px-2.5 py-1 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-[11px] cursor-pointer"
                                    >
                                        Eskalasi ke Superadmin
                                    </button>
                                    <button
                                        v-if="t.status !== 'resolved'"
                                        type="button"
                                        @click="updateTicket(t.id, 'resolved')"
                                        class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] cursor-pointer"
                                    >
                                        ✓ Selesaikan
                                    </button>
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
