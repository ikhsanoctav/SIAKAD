<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number, null],
        default: null,
    },
    options: {
        type: Array,
        default: () => [],
    },
    placeholder: {
        type: String,
        default: 'Cari atau pilih...',
    },
    emptyText: {
        type: String,
        default: 'Data tidak ditemukan.',
    },
});

const emit = defineEmits(['update:modelValue']);

const searchQuery = ref('');
const isOpen = ref(false);

const selectedOption = computed(() =>
    props.options.find(opt => opt.value === props.modelValue) || null
);

const filteredOptions = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return props.options;
    return props.options.filter(opt =>
        (opt.label || '').toLowerCase().includes(q)
        || (opt.sublabel || '').toLowerCase().includes(q)
    );
});

const selectOption = (opt) => {
    emit('update:modelValue', opt.value);
    searchQuery.value = '';
    isOpen.value = false;
};

const closeDelayed = () => {
    setTimeout(() => {
        isOpen.value = false;
    }, 150);
};
</script>

<template>
    <div class="relative">
        <div class="relative">
            <input
                v-model="searchQuery"
                type="text"
                @focus="isOpen = true"
                @blur="closeDelayed"
                :placeholder="selectedOption ? selectedOption.label : placeholder"
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 pr-8 text-xs font-bold text-slate-800 placeholder:text-slate-700 focus:border-red-600 focus:outline-none focus:placeholder:text-slate-400"
            />
            <button
                type="button"
                @mousedown.prevent="isOpen = !isOpen"
                class="absolute inset-y-0 right-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                tabindex="-1"
            >
                &#9662;
            </button>
        </div>
        <div
            v-if="isOpen"
            class="absolute z-40 mt-1 w-full max-h-60 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-lg divide-y divide-slate-100"
        >
            <div v-if="filteredOptions.length === 0" class="px-3 py-2.5 text-slate-400 text-xs">
                {{ emptyText }}
            </div>
            <button
                v-for="opt in filteredOptions"
                :key="opt.value"
                type="button"
                @mousedown.prevent="selectOption(opt)"
                class="w-full text-left px-3 py-2 hover:bg-red-50 transition cursor-pointer"
                :class="opt.value === modelValue ? 'bg-red-50/80 text-red-800 font-bold' : 'text-slate-700'"
            >
                <div class="text-xs font-bold">{{ opt.label }}</div>
                <div v-if="opt.sublabel" class="text-[10px] text-slate-500">{{ opt.sublabel }}</div>
            </button>
        </div>
    </div>
</template>
