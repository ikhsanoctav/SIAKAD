<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'REST API Gateway Tester',
    },
    loading: {
        type: Boolean,
        default: false,
    },
    data: {
        type: [Object, Array, null],
        default: null,
    },
    error: {
        type: [Object, String, null],
        default: null,
    },
});

defineEmits(['close']);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs"
        @click.self="$emit('close')"
    >
        <div class="w-full max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl space-y-4 max-h-[85vh] flex flex-col">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-lg">⚡</span>
                    <h3 class="text-sm font-black text-slate-900">{{ title }}</h3>
                </div>
                <button
                    type="button"
                    @click="$emit('close')"
                    class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="flex-1 overflow-y-auto space-y-3">
                <div v-if="loading" class="py-12 text-center text-slate-500 text-xs flex flex-col items-center justify-center gap-2">
                    <div class="w-6 h-6 border-2 border-red-700 border-t-transparent rounded-full animate-spin"></div>
                    <span>Menghubungi SIAKAD REST API Gateway...</span>
                </div>

                <div v-else-if="error" class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                    <p class="font-bold">Gagal memanggil API:</p>
                    <pre class="mt-2 font-mono text-[11px] overflow-x-auto">{{ JSON.stringify(error, null, 2) }}</pre>
                </div>

                <div v-else-if="data" class="space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span class="font-bold text-emerald-600">✓ Respon HTTP 200 OK</span>
                        <span class="font-mono text-[10px]">Header: X-API-KEY Valid</span>
                    </div>
                    <div class="bg-slate-900 rounded-xl p-4 text-emerald-400 font-mono text-xs overflow-x-auto max-h-[50vh]">
                        <pre>{{ JSON.stringify(data, null, 2) }}</pre>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-200 flex justify-end">
                <button
                    type="button"
                    @click="$emit('close')"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</template>
