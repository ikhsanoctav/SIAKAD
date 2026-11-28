<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    auditLogs: { type: Array, default: () => [] },
    academicPeriod: { type: Object, default: null },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const overrideReason = ref('');

const handleUnlockPeriod = () => {
    if (!props.academicPeriod?.id || overrideReason.value.trim().length < 5) {
        alert('Alasan wajib diisi minimal 5 karakter untuk tercatat di Audit Log.');
        return;
    }
    router.post(route('siakad.superadmin.override.unlock'), {
        target_type: 'period',
        target_id: props.academicPeriod.id,
        reason: overrideReason.value,
    }, {
        preserveScroll: true,
        onSuccess: () => { overrideReason.value = ''; },
    });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="audit_logs"
            menu-title="Audit Log & Recovery Override"
            header-badge="AUDIT TRAIL • IMMUTABLE LOGS"
            header-subtitle="Pemantauan seluruh aktivitas sensitif lintas role dan pintu darurat Superadmin Override"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="space-y-6">
                <!-- Superadmin Override Card -->
                <div class="bg-white rounded-2xl border border-red-200 p-5 shadow-2xs space-y-3">
                    <h2 class="text-base font-black text-slate-900">Superadmin Override: Buka Kunci Periode / KRS / Nilai</h2>
                    <p class="text-xs text-slate-500">Setiap tindakan override wajib mencantumkan alasan dan dicatat permanen ke Audit Log.</p>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            v-model="overrideReason"
                            type="text"
                            placeholder="Alasan wajib override (mis. Perpanjangan masa KRS karena pemeliharaan server)..."
                            class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-xs"
                        />
                        <button
                            type="button"
                            @click="handleUnlockPeriod"
                            class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-black cursor-pointer shrink-0"
                        >
                            🔓 Override Buka Periode
                        </button>
                    </div>
                </div>

                <!-- Immutable Audit Log Table -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="text-base font-black text-slate-900">Riwayat Audit Log Sistem ({{ auditLogs.length }} Terbaru)</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3">Aktor &amp; Peran</th>
                                    <th class="px-5 py-3">Aksi</th>
                                    <th class="px-5 py-3">Target</th>
                                    <th class="px-5 py-3">Alasan / Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="log in auditLogs" :key="log.id" class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3 font-mono text-[11px] text-slate-500">{{ String(log.created_at).slice(0, 19).replace('T', ' ') }}</td>
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ log.actor_name }}</div>
                                        <div class="text-[10px] font-mono text-slate-500">{{ log.actor_role }} &bull; {{ log.ip_address }}</div>
                                    </td>
                                    <td class="px-5 py-3 font-mono font-black text-red-700">{{ log.action }}</td>
                                    <td class="px-5 py-3 font-mono text-slate-600">{{ log.target_type }} #{{ log.target_id }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ log.reason || '-' }}</td>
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
