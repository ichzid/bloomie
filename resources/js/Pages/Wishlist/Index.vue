<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    products: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head title="Wishlist - Bloome" />

    <StorefrontLayout>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-3xl border-b border-stone-200 pb-8">
                <p class="text-[0.65rem] font-bold uppercase tracking-[0.4em] text-rose-500">Koleksi Personal</p>
                <h1 class="mt-4 font-display text-5xl font-medium leading-[1.1] tracking-tight text-stone-900 sm:text-6xl">
                    Wishlist Kamu
                </h1>
                <p class="mt-5 text-base leading-relaxed text-stone-600 sm:text-lg">
                    Daftar rangkaian bunga dan hadiah yang kamu simpan, siap dipesan kapan pun momen spesialnya tiba.
                </p>
            </div>

            <div v-if="products.length > 0" class="mt-12 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <ProductCard
                    v-for="product in products"
                    :key="product.id"
                    :product="product"
                />
            </div>

            <div
                v-else
                class="mt-12 rounded-[2rem] border-2 border-dashed border-stone-200 bg-stone-50/50 px-6 py-20 text-center"
            >
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-white text-3xl text-rose-300 shadow-sm">
                    ♡
                </div>
                <h2 class="mt-6 font-display text-3xl font-medium tracking-tight text-stone-800">Wishlist masih kosong</h2>
                <p class="mt-3 text-sm text-stone-500">
                    Kamu belum menyimpan produk apa pun. Mulai jelajahi koleksi kami<br />dan temukan yang kamu suka.
                </p>
                <Link
                    :href="route('products.index')"
                    class="btn-primary mt-8"
                >
                    Lihat Koleksi Produk
                </Link>
            </div>
        </div>
    </StorefrontLayout>
</template>
