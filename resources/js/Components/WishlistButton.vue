<script setup>
import axios from 'axios';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    productId: {
        type: Number,
        required: true,
    },
    className: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: 'Wishlist',
    },
    compact: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const processing = ref(false);

const isAuthenticated = computed(() => !!page.props.auth.user);
const isWishlisted = computed(() => (page.props.wishlist?.product_ids ?? []).includes(props.productId));

const syncWishlistState = (wishlisted) => {
    const current = [...(page.props.wishlist?.product_ids ?? [])];
    const next = wishlisted
        ? Array.from(new Set([...current, props.productId]))
        : current.filter((id) => id !== props.productId);

    page.props.wishlist.product_ids = next;
    page.props.wishlist.count = next.length;
};

const toggle = async () => {
    if (!isAuthenticated.value || processing.value) {
        return;
    }

    processing.value = true;

    try {
        const { data } = await axios.post(route('wishlist.toggle', props.productId), {}, {
            headers: {
                Accept: 'application/json',
            },
        });

        syncWishlistState(data.wishlisted);
    } finally {
        processing.value = false;
    }
};
</script>

<template>
    <Link
        v-if="!isAuthenticated"
        :href="route('login')"
        class="inline-flex items-center justify-center gap-2.5 rounded-full border border-stone-200 bg-white text-sm font-bold text-stone-600 shadow-sm transition-all hover:-translate-y-0.5 hover:border-rose-200 hover:text-rose-600 hover:shadow"
        :class="[compact ? 'h-10 w-10 px-0 py-0' : 'px-5 py-2.5', className]"
    >
        <span class="text-lg leading-none transition-transform hover:scale-110" :class="{ 'scale-110 text-rose-500': isWishlisted }">
            {{ isWishlisted ? '♥' : '♡' }}
        </span>
        <span v-if="!compact">{{ label }}</span>
    </Link>

    <button
        v-else
        type="button"
        class="inline-flex items-center justify-center gap-2.5 rounded-full border text-sm font-bold shadow-sm transition-all active:scale-95"
        :class="[
            compact ? 'h-10 w-10 px-0 py-0' : 'px-5 py-2.5',
            isWishlisted
                ? 'border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-100 hover:shadow'
                : 'border-stone-200 bg-white text-stone-600 hover:-translate-y-0.5 hover:border-rose-200 hover:text-rose-600 hover:shadow',
            processing ? 'cursor-not-allowed opacity-70' : '',
            className,
        ]"
        :disabled="processing"
        @click="toggle"
    >
        <span
            class="text-lg leading-none transition-transform duration-300"
            :class="{ 'scale-110 text-rose-500': isWishlisted }"
        >
            {{ isWishlisted ? '♥' : '♡' }}
        </span>
        <span v-if="!compact">{{ isWishlisted ? 'Tersimpan' : label }}</span>
    </button>
</template>
