<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

defineProps({
    stats: { type: Object, default: () => ({}) },
});

const showHotlineModal = ref(false);
const showAccountModal = ref(false);
const npmQuery = ref('');
const searchResult = ref(null);
const hasSearched = ref(false);
const isSearching = ref(false);

const handleSearchNpm = async () => {
    if (!npmQuery.value.trim()) return;
    isSearching.value = true;
    hasSearched.value = false;
    try {
        const res = await fetch(route('siakad.wr3.students.search', { npm: npmQuery.value.trim() }), {
            headers: { Accept: 'application/json' },
        });
        const data = await res.json();
        searchResult.value = data.student || null;
        hasSearched.value = true;
    } finally {
        isSearching.value = false;
    }
};
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <AuthenticatedLayout
            active-menu="wr3_cari"
            menu-title="Pencarian Mahasiswa NPM (Admin WR III)"
            header-badge="ADMIN WR III • PENCARIAN NPM"
            header-subtitle="Akses baca data lengkap mahasiswa berdasarkan NPM (setiap pencarian tercatat di Audit Log)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
        >
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                <form @submit.prevent="handleSearchNpm" class="flex flex-col sm:flex-row gap-2.5">
                    <input
                        v-model="npmQuery"
                        type="text"
                        placeholder="Masukkan NPM mahasiswa (contoh: 2210631170001)..."
                        class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-mono font-bold"
                    />
                    <button
                        type="submit"
                        :disabled="isSearching"
                        class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-black uppercase cursor-pointer"
                    >
                        {{ isSearching ? 'Mencari...' : '🔍 Cari NPM' }}
                    </button>
                </form>

                <div v-if="searchResult" class="p-5 rounded-2xl border border-emerald-200 bg-emerald-50/50 space-y-2 text-xs">
                    <div class="flex items-center justify-between border-b border-emerald-200/60 pb-2">
                        <div>
                            <span class="text-base font-black text-slate-900 block">{{ searchResult.name }}</span>
                            <span class="font-mono font-bold text-emerald-800">NPM: {{ searchResult.npm }}</span>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase bg-emerald-100 text-emerald-900">
                            Status: {{ searchResult.status }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div><span class="text-slate-500">Fakultas:</span> <strong class="block">{{ searchResult.faculty }}</strong></div>
                        <div><span class="text-slate-500">Program Studi:</span> <strong class="block">{{ searchResult.department }}</strong></div>
                        <div><span class="text-slate-500">Angkatan / Semester:</span> <strong class="block">{{ searchResult.entry_year }} (Sem. {{ searchResult.semester }})</strong></div>
                    </div>
                </div>
                <div v-else-if="hasSearched" class="p-4 rounded-xl bg-slate-100 text-xs font-bold text-slate-500 text-center">
                    Mahasiswa dengan NPM "{{ npmQuery }}" tidak ditemukan.
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
