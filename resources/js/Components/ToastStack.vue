<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const page = usePage();
const toasts = ref([]);
const timeoutIds = new Map();
let nextId = 1;

const flash = computed(() => page.props.flash ?? {});

const dismissToast = (id) => {
    toasts.value = toasts.value.filter((toast) => toast.id !== id);

    const timeoutId = timeoutIds.get(id);
    if (timeoutId) {
        window.clearTimeout(timeoutId);
        timeoutIds.delete(id);
    }
};

const pushToast = (type, message) => {
    if (!message) {
        return;
    }

    const id = nextId++;

    toasts.value.push({
        id,
        type,
        message,
    });

    const timeoutId = window.setTimeout(() => dismissToast(id), 4200);
    timeoutIds.set(id, timeoutId);
};

watch(
    flash,
    (value) => {
        pushToast('success', value.success);
        pushToast('error', value.error);
    },
    {
        immediate: true,
    },
);

onBeforeUnmount(() => {
    timeoutIds.forEach((timeoutId) => window.clearTimeout(timeoutId));
    timeoutIds.clear();
});
</script>

<template>
    <div class="pointer-events-none fixed inset-x-0 top-4 z-[70] mx-auto flex w-full max-w-md flex-col gap-3 px-4">
        <transition-group name="toast">
            <div
                v-for="toast in toasts"
                :key="toast.id"
                class="pointer-events-auto overflow-hidden rounded-[1.5rem] border px-5 py-4 shadow-[0_24px_60px_-30px_rgba(28,25,23,0.45)] backdrop-blur"
                :class="toast.type === 'success'
                    ? 'border-emerald-200 bg-emerald-50/95 text-emerald-700'
                    : 'border-rose-200 bg-rose-50/95 text-rose-700'"
            >
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 text-base leading-none">
                        {{ toast.type === 'success' ? '✓' : '!' }}
                    </div>
                    <div class="flex-1 text-sm font-medium leading-6">
                        {{ toast.message }}
                    </div>
                    <button
                        type="button"
                        class="text-xs font-semibold uppercase tracking-[0.2em] opacity-70 transition hover:opacity-100"
                        @click="dismissToast(toast.id)"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </transition-group>
    </div>
</template>
