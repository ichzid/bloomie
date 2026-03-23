<script setup>
defineProps({
    items: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div class="space-y-4">
        <div
            v-for="item in items"
            :key="item.key"
            class="flex items-start gap-4"
        >
            <div
                class="mt-1 h-3 w-3 rounded-full"
                :class="item.state === 'completed'
                    ? 'bg-emerald-500'
                    : item.state === 'current'
                        ? 'bg-rose-500 ring-4 ring-rose-100'
                        : 'bg-stone-300'"
            />
            <div>
                <div class="text-sm font-semibold text-stone-800">{{ item.label }}</div>
                <div class="text-xs uppercase tracking-[0.3em] text-stone-400">{{ item.state }}</div>
            </div>
        </div>
    </div>
</template>
