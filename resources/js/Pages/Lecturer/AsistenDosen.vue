<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    classes: { type: Array, default: () => [] },
    assistantAssignments: { type: Array, default: () => [] },
    allUsers: { type: Array, default: () => [] },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const asdosForm = ref({
    user_id: '',
    course_class_id: props.classes[0]?.id || '',
    can_attendance: true,
    can_draft_grade: true,
});

const handleAssignAsdos = () => {
    if (!asdosForm.value.user_id || !asdosForm.value.course_class_id) return;
    router.post(route('siakad.dosen.asdos.assign'), asdosForm.value, { preserveScroll: true });
};

const handleRevokeAsdos = (assignmentId) => {
    router.post(route('siakad.dosen.asdos.revoke', assignmentId), {}, { preserveScroll: true });
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="dosen_asdos"
            menu-title="Kelola Asisten Dosen (Penugasan Kelas)"
            header-badge="DOSEN • DELEGASI ASISTEN DOSEN"
            header-subtitle="Tugaskan mahasiswa/alumni pada kelas yang Anda ampu menggunakan akun yang sama"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-5">
                <form @submit.prevent="handleAssignAsdos" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs border-b border-slate-100 pb-5">
                    <select v-model="asdosForm.user_id" class="rounded-xl border-slate-300 text-xs font-bold">
                        <option value="">-- Pilih Mahasiswa / Asdos --</option>
                        <option v-for="u in allUsers.filter(u => ['mahasiswa', 'asisten_dosen'].includes(u.role) && !u.deleted_at)" :key="u.id" :value="u.id">
                            {{ u.name }} ({{ u.username }})
                        </option>
                    </select>
                    <select v-model="asdosForm.course_class_id" class="rounded-xl border-slate-300 text-xs font-bold">
                        <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.siakad_class_id }} - {{ c.course?.name }}</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-700 hover:bg-cyan-800 text-white font-black text-xs cursor-pointer">
                        + Tugaskan Asisten Dosen
                    </button>
                </form>

                <div class="divide-y divide-slate-100 text-xs">
                    <div v-for="asg in assistantAssignments" :key="asg.id" class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-slate-900">{{ asg.user?.name }} <span class="font-mono text-slate-500">({{ asg.user?.username }})</span></div>
                            <div class="text-[11px] text-slate-500">Kelas: <strong>{{ asg.course_class?.siakad_class_id }}</strong> &bull; Status: <span class="uppercase font-bold">{{ asg.status }}</span></div>
                        </div>
                        <button
                            v-if="asg.status === 'active'"
                            type="button"
                            @click="handleRevokeAsdos(asg.id)"
                            class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 font-bold text-xs cursor-pointer"
                        >
                            Cabut Penugasan
                        </button>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
