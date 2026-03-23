<script setup>
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    cart: {
        type: Object,
        required: true,
    },
});

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value ?? 0);

const updateForm = useForm({
    quantity: 1,
});

const removeForm = useForm({});
const clearForm = useForm({});
const updatingKey = ref(null);
const removingKey = ref(null);

const updateItem = (item) => {
    updatingKey.value = item.key;
    updateForm.quantity = item.quantity;
    updateForm.patch(route('cart.update', item.key), {
        preserveScroll: true,
        onFinish: () => {
            updatingKey.value = null;
        },
    });
};

const removeItem = (item) => {
    removingKey.value = item.key;
    removeForm.delete(route('cart.remove', item.key), {
        preserveScroll: true,
        onFinish: () => {
            removingKey.value = null;
        },
    });
};

const clearCart = () => {
    clearForm.delete(route('cart.clear'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <StorefrontLayout title="Cart">
        <section class="mx-auto max-w-7xl px-4 pb-20 pt-12 sm:px-6 lg:px-8 lg:pt-16">
            <div class="fade-up flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-display text-4xl font-medium tracking-tight text-stone-900 sm:text-5xl">
                        Keranjang Anda
                    </h1>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-stone-500">
                        Tinjau kembali pilihan rangkaian bunga Anda sebelum melanjutkan ke pembayaran.
                    </p>
                </div>

                <div v-if="cart.items.length" class="flex">
                    <button
                        type="button"
                        @click="clearCart"
                        :disabled="clearForm.processing"
                        class="group flex items-center gap-2 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-400 transition-colors hover:text-rose-500 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 transition-transform group-hover:scale-110"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>

            <div v-if="cart.items.length" class="mt-12 grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">
                <div class="fade-up fade-up-delay-1 space-y-6">
                    <article
                        v-for="(item, index) in cart.items"
                        :key="item.key"
                        class="surface-card relative overflow-hidden bg-white/70 p-4 transition-all duration-300 hover:bg-white sm:p-6"
                    >
                        <div class="flex flex-col gap-6 sm:flex-row">
                            <!-- Image -->
                            <div
                                v-if="item.image"
                                class="relative h-40 w-full shrink-0 overflow-hidden rounded-[1.25rem] bg-stone-100 sm:h-36 sm:w-32"
                            >
                                <img :src="item.image" :alt="item.name" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" />
                            </div>
                            <div
                                v-else
                                class="relative flex h-40 w-full shrink-0 items-center justify-center overflow-hidden rounded-[1.25rem] bg-[linear-gradient(150deg,_rgba(251,113,133,0.08),_rgba(251,191,36,0.12),_rgba(255,255,255,1))] sm:h-36 sm:w-32"
                            >
                                <span class="text-[0.55rem] font-bold uppercase tracking-[0.2em] text-rose-300">No Image</span>
                            </div>

                            <!-- Details -->
                            <div class="flex flex-1 flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex items-start justify-between gap-4">
                                        <Link :href="route('products.show', item.slug)" class="font-display text-2xl font-medium tracking-tight text-stone-900 transition-colors hover:text-rose-500">
                                            {{ item.name }}
                                        </Link>
                                        <button
                                            type="button"
                                            @click="removeItem(item)"
                                            :disabled="removeForm.processing || updateForm.processing"
                                            class="text-stone-300 transition-colors hover:text-rose-500 disabled:cursor-not-allowed disabled:opacity-50"
                                            aria-label="Hapus item"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        </button>
                                    </div>

                                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-[0.7rem] font-bold uppercase tracking-[0.1em] text-stone-400">
                                        <span v-if="item.variant_size">Ukuran: {{ item.variant_size }}</span>
                                        <span v-if="item.variant_color">Warna: {{ item.variant_color }}</span>
                                    </div>
                                    <div class="mt-3 text-lg font-bold text-stone-900">{{ formatCurrency(item.price) }}</div>
                                </div>

                                <div class="flex items-end justify-between border-t border-stone-100 pt-4">
                                    <div class="flex items-center gap-4 text-sm">
                                        <div class="flex h-10 w-28 items-center justify-between rounded-full border border-stone-200 bg-white">
                                            <button
                                                type="button"
                                                @click="item.quantity > 1 && (item.quantity--, updateItem(item))"
                                                :disabled="updateForm.processing || item.quantity <= 1"
                                                class="flex h-full w-8 items-center justify-center text-stone-400 transition hover:text-stone-900 focus:outline-none disabled:opacity-50"
                                            >
                                                &minus;
                                            </button>
                                            <input
                                                type="number"
                                                v-model.number="item.quantity"
                                                @change="updateItem(item)"
                                                min="1"
                                                :max="item.stock"
                                                class="w-8 border-none bg-transparent p-0 text-center text-xs font-bold text-stone-900 focus:ring-0"
                                            />
                                            <button
                                                type="button"
                                                @click="item.quantity < item.stock && (item.quantity++, updateItem(item))"
                                                :disabled="updateForm.processing || item.quantity >= item.stock"
                                                class="flex h-full w-8 items-center justify-center text-stone-400 transition hover:text-stone-900 focus:outline-none disabled:opacity-50"
                                            >
                                                &plus;
                                            </button>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <div class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-stone-400">Subtotal</div>
                                        <div class="mt-1 text-xl font-bold text-rose-500">{{ formatCurrency(item.subtotal) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="fade-up fade-up-delay-2">
                    <aside class="surface-card sticky top-28 overflow-hidden bg-white/80 p-6 sm:p-8">
                        <div class="absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-rose-100 to-transparent"></div>
                        <div class="text-[0.65rem] font-bold uppercase tracking-[0.3em] text-rose-500">Ringkasan Pesanan</div>
                        
                        <dl class="mt-6 space-y-4 text-sm text-stone-500">
                            <div class="flex justify-between">
                                <dt>Banyak jenis bunga</dt>
                                <dd class="font-medium text-stone-900">{{ cart.summary.unique_items }} macam</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt>Total kuantitas</dt>
                                <dd class="font-medium text-stone-900">{{ cart.summary.total_items }} item</dd>
                            </div>
                            <div class="flex justify-between border-t border-stone-100 pt-5">
                                <dt class="text-base font-bold text-stone-900">Total Belanja</dt>
                                <dd class="text-2xl font-bold tracking-tight text-rose-500">{{ formatCurrency(cart.summary.subtotal) }}</dd>
                            </div>
                        </dl>

                        <div class="mt-8 space-y-4">
                            <Link
                                :href="route('checkout.index')"
                                class="btn-primary flex w-full justify-center shadow-rose-500/20"
                            >
                                Lanjut ke Checkout
                            </Link>
                            <Link
                                :href="route('products.index')"
                                class="btn-secondary flex w-full justify-center shadow-[0_2px_10px_rgba(28,25,23,0.03)]"
                            >
                                Jelajahi Koleksi Lain
                            </Link>
                        </div>
                    </aside>
                </div>
            </div>

            <div
                v-else
                class="fade-up fade-up-delay-1 mx-auto mt-16 max-w-2xl text-center"
            >
                <div class="flex justify-center mb-8">
                    <div class="relative flex h-24 w-24 items-center justify-center rounded-full bg-rose-50/50">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="h-10 w-10 text-rose-300">
                            <path d="M19 8H5L6.5 21H17.5L19 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M16 11V7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                <h2 class="font-display text-4xl text-stone-900">Keranjang masih kosong</h2>
                <p class="mt-4 text-sm text-stone-500 leading-relaxed">
                    Koleksi bunga eksklusif Bloome menanti Anda. Temukan buket atau hampers sempurna untuk momen spesial Anda.
                </p>
                <div class="mt-8">
                    <Link
                        :href="route('products.index')"
                        class="btn-primary inline-flex justify-center"
                    >
                        Pilih Rangkaian Bunga
                    </Link>
                </div>
            </div>
        </section>
    </StorefrontLayout>
</template>
