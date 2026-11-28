<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    classes: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const selectedClassId = ref(props.classes[0]?.id || null);
const selectedMeetingNumber = ref(5);
const correctionReason = ref('');

const selectedClass = computed(() => props.classes.find(c => c.id === selectedClassId.value) || props.classes[0]);
const currentMeeting = computed(() => selectedClass.value?.meetings?.find(m => m.meeting_number === selectedMeetingNumber.value) || selectedClass.value?.meetings?.[0]);

const handleCorrect = (attendance, newStatus) => {
    const reason = correctionReason.value.trim() || prompt('Alasan wajib koreksi presensi (tercatat di Audit Log):');
    if (!reason || reason.trim().length < 5) {
        alert('Alasan wajib diisi minimal 5 karakter.');
        return;
    }
    router.post(route('siakad.akademik.attendance.correct', attendance.id), {
        status: newStatus,
        reason,
    }, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="koreksi_presensi"
            menu-title="Koreksi Presensi (Admin Akademik)"
            header-badge="ADMIN AKADEMIK • KOREKSI PRESENSI"
            header-subtitle="Perbaikan data kehadiran kelas mana pun atas permintaan Dosen/Mahasiswa (alasan wajib & tercatat Audit Log)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Kelas Perkuliahan</label>
                        <select v-model="selectedClassId" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.siakad_class_id }} - {{ c.course?.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Pertemuan</label>
                        <select v-model="selectedMeetingNumber" class="w-full rounded-xl border-slate-300 text-xs font-bold">
                            <option v-for="m in (selectedClass?.meetings || [])" :key="m.id" :value="m.meeting_number">Pertemuan {{ m.meeting_number }} ({{ m.meeting_date }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-black uppercase text-[10px] text-slate-500 block mb-1">Alasan Wajib Koreksi</label>
                        <input v-model="correctionReason" type="text" placeholder="Contoh: Surat tugas resmi universitas..." class="w-full rounded-xl border-slate-300 text-xs" />
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase text-[10px]">
                                    <th class="px-5 py-3">Mahasiswa / NPM</th>
                                    <th class="px-5 py-3">Status Saat Ini</th>
                                    <th class="px-5 py-3">Keterangan</th>
                                    <th class="px-5 py-3 text-right">Ubah Status (Audit Logged)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="att in (currentMeeting?.attendances || [])" :key="att.id" class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3">
                                        <div class="font-bold text-slate-900">{{ att.student?.name }}</div>
                                        <div class="text-[11px] font-mono text-slate-500">{{ att.student?.npm }}</div>
                                    </td>
                                    <td class="px-5 py-3 font-black uppercase text-slate-800">{{ att.status }}</td>
                                    <td class="px-5 py-3 text-slate-500">{{ att.notes || '-' }}</td>
                                    <td class="px-5 py-3 text-right space-x-1">
                                        <button type="button" @click="handleCorrect(att, 'hadir')" class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-[11px] cursor-pointer">Hadir</button>
                                        <button type="button" @click="handleCorrect(att, 'izin')" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-bold text-[11px] cursor-pointer">Izin</button>
                                        <button type="button" @click="handleCorrect(att, 'sakit')" class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 font-bold text-[11px] cursor-pointer">Sakit</button>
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
