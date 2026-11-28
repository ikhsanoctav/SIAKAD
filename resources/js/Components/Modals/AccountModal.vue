<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    studentProfile: {
        type: Object,
        required: true,
    },
    authUser: {
        type: Object,
        default: null,
    },
});

defineEmits(['close']);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-5 relative">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <span>⚙️</span>
                    <span>Pengaturan Akun SIAKAD UKRI</span>
                </h3>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-600 text-sm font-bold cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="h-12 w-12 rounded-xl bg-[#8B1419] text-white flex items-center justify-center font-black text-lg">
                    {{ studentProfile.name ? studentProfile.name.charAt(0) : 'U' }}
                </div>
                <div class="overflow-hidden">
                    <div class="font-black text-sm text-slate-900 truncate">{{ studentProfile.name }}</div>
                    <div class="font-mono text-xs text-slate-500">NPM: {{ studentProfile.npm }}</div>
                    <div class="text-[10px] text-emerald-700 font-bold uppercase">{{ authUser?.role || 'Mahasiswa' }} UKRI</div>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="text-[11px] font-bold text-slate-600 block mb-1">Ganti Password Akun:</label>
                    <input
                        type="password"
                        placeholder="Password Baru..."
                        class="w-full p-2.5 rounded-xl border border-slate-200 text-xs focus:ring-red-600 focus:border-red-600"
                    />
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-800 font-bold text-xs border border-red-200 transition cursor-pointer"
                >
                    🚪 Logout dari Akun
                </Link>

                <button
                    type="button"
                    @click="$emit('close')"
                    class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer"
                >
                    Simpan &amp; Tutup
                </button>
            </div>
        </div>
    </div>
</template>
