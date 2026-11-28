<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    event: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const setReminder = () => {
    alert('Pengingat kegiatan kalender berhasil ditambahkan ke kalender perangkat Anda.');
    emit('close');
};
</script>

<template>
    <div
        v-if="show && event"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">📅</span>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kegiatan Akademik</span>
                        <h3 class="text-sm font-black text-slate-900">{{ event.category }}</h3>
                    </div>
                </div>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-600 text-sm font-bold w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <h4 class="font-black text-xs sm:text-sm text-slate-900 leading-snug">
                    {{ event.title }}
                </h4>
                <div class="flex items-center gap-2 text-xs font-mono font-bold text-[#8B1419]">
                    <span>🗓️</span>
                    <span>{{ event.duration }}</span>
                </div>
            </div>

            <div class="space-y-2 text-xs text-slate-600 leading-relaxed">
                <p class="font-semibold text-slate-800">Deskripsi Pelaksanaan:</p>
                <p class="p-3 bg-white rounded-xl border border-slate-200 text-slate-600 text-[11px]">
                    {{ event.description }}
                </p>
                <div class="flex justify-between items-center text-[10px] text-slate-400 pt-1">
                    <span>Penyelenggara: {{ event.level }} UKRI</span>
                    <span class="font-mono text-emerald-700 font-bold">✓ Terverifikasi BAAK</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex justify-between gap-2">
                <button
                    type="button"
                    @click="setReminder"
                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer"
                >
                    ⏰ Setel Pengingat
                </button>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
