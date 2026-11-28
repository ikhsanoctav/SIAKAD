<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import HotlineModal from '@/Components/Modals/HotlineModal.vue';
import AccountModal from '@/Components/Modals/AccountModal.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    studentStats: { type: Object, default: () => ({ by_department: {}, by_entry_year: {}, by_status: {} }) },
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

const handleNavigate = (menuKey) => {
    const routeMap = {
        dashboard: 'siakad.dashboard',
        biodata: 'siakad.biodata',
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
            menu-title="Dashboard Admin WR III (Kemahasiswaan)"
            header-badge="ADMIN WR III • WAKIL REKTOR III"
            header-subtitle="Statistik Kemahasiswaan & Pencarian Data Mahasiswa Berbasis NPM (Read-Only + Audit Logged)"
            :stats="stats"
            @open-hotline="showHotlineModal = true"
            @open-account="showAccountModal = true"
            @update:active-menu="handleNavigate"
        >
            <div class="space-y-6">
                <!-- Banner -->
                <div class="bg-gradient-to-r from-emerald-950 via-teal-900 to-slate-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm">
                    <div class="space-y-2 max-w-3xl">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-white/20 text-white">
                                Wakil Rektor III &bull; Kemahasiswaan
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-400/20 text-emerald-200 border border-emerald-300/30">
                                Akses Baca &amp; Audit Tercatat
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                            Statistik &amp; Pemantauan Data Kemahasiswaan
                        </h2>
                        <p class="text-xs sm:text-sm text-emerald-100 leading-relaxed">
                            Pantau distribusi mahasiswa berdasarkan program studi, angkatan, dan status aktif/cuti. Pencarian profil lengkap mahasiswa berdasarkan NPM otomatis tercatat dalam Audit Log keamanan.
                        </p>
                    </div>
                </div>

                <!-- Pencarian Mahasiswa Dengan NPM (PRD 8.10) -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base font-black text-slate-900">Pencarian Profil Mahasiswa Berdasarkan NPM</h3>
                            <p class="text-xs text-slate-500">Setiap pencarian akan dicatat ke Audit Log sistem sesuai standar privasi PDP.</p>
                        </div>
                        <span class="text-[11px] font-mono bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg">Contoh NPM: 2210631170001</span>
                    </div>

                    <form @submit.prevent="handleSearchNpm" class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            v-model="npmQuery"
                            type="text"
                            placeholder="Masukkan NPM mahasiswa..."
                            class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-mono font-bold focus:border-emerald-600 focus:outline-none"
                        />
                        <button
                            type="submit"
                            :disabled="isSearching"
                            class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-black uppercase tracking-wider cursor-pointer disabled:opacity-50"
                        >
                            {{ isSearching ? 'Mencari...' : '🔍 Cari NPM' }}
                        </button>
                    </form>

                    <!-- Hasil Pencarian -->
                    <div v-if="searchResult" class="p-5 rounded-2xl border border-emerald-200 bg-emerald-50/50 space-y-2 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-emerald-200/60 pb-2">
                            <div>
                                <span class="text-base font-black text-slate-900 block">{{ searchResult.name }}</span>
                                <span class="font-mono font-bold text-emerald-800">NPM: {{ searchResult.npm }}</span>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-black uppercase bg-emerald-100 text-emerald-900 border border-emerald-300">
                                Status: {{ searchResult.status }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div><span class="text-slate-500">Fakultas:</span> <strong class="block text-slate-800">{{ searchResult.faculty }}</strong></div>
                            <div><span class="text-slate-500">Program Studi:</span> <strong class="block text-slate-800">{{ searchResult.department }}</strong></div>
                            <div><span class="text-slate-500">Angkatan / Semester:</span> <strong class="block text-slate-800">{{ searchResult.entry_year }} (Sem. {{ searchResult.semester }})</strong></div>
                        </div>
                        <div class="text-[11px] text-slate-600 pt-1">
                            Dosen Wali: <strong>{{ searchResult.advisor?.name || '-' }}</strong> &bull; Email: <span class="font-mono">{{ searchResult.email }}</span>
                        </div>
                    </div>
                    <div v-else-if="hasSearched" class="p-4 rounded-xl bg-slate-100 text-xs font-bold text-slate-500 text-center">
                        Mahasiswa dengan NPM "{{ npmQuery }}" tidak ditemukan.
                    </div>
                </div>

                <!-- Statistik Mahasiswa Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Per Program Studi -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-2">
                            Jumlah Mahasiswa per Prodi
                        </h4>
                        <div class="space-y-2.5 text-xs">
                            <div v-for="(count, dept) in studentStats.by_department" :key="dept" class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">{{ dept }}</span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 font-mono font-black text-slate-900">{{ count }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Per Angkatan -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-2">
                            Distribusi per Angkatan
                        </h4>
                        <div class="space-y-2.5 text-xs">
                            <div v-for="(count, year) in studentStats.by_entry_year" :key="year" class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">Angkatan {{ year }}</span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-emerald-50 font-mono font-black text-emerald-800">{{ count }} Mhs</span>
                            </div>
                        </div>
                    </div>

                    <!-- Per Status -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-2">
                            Status Keaktifan Mahasiswa
                        </h4>
                        <div class="space-y-2.5 text-xs">
                            <div v-for="(count, status) in studentStats.by_status" :key="status" class="flex items-center justify-between">
                                <span class="font-bold uppercase text-slate-700">{{ status }}</span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 font-mono font-black text-indigo-800">{{ count }} Mhs</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>

        <HotlineModal :show="showHotlineModal" @close="showHotlineModal = false" />
        <AccountModal :show="showAccountModal" @close="showAccountModal = false" />
    </div>
</template>
