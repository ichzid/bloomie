<script setup>
import WishlistButton from '@/Components/WishlistButton.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    product: {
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
</script>

<template>
    <article class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
        <div class="relative">
            <div class="absolute right-4 top-4 z-10 transition-transform duration-300 group-hover:scale-105">
                <WishlistButton
                    :product-id="product.id"
                    compact
                    class-name="border-slate-200 bg-white/90 shadow-sm backdrop-blur-md"
                />
            </div>

            <Link :href="route('products.show', product.slug)" class="block">
                <div
                    v-if="product.image"
                    class="aspect-[4/5] overflow-hidden bg-slate-50"
                >
                    <img
                        :src="product.image"
                        :alt="product.name"
                        class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                    />
                </div>
                <div
                    v-else
                    class="flex aspect-[4/5] items-center justify-center bg-slate-100"
                >
                    <div class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                        Bloome
                    </div>
                </div>
            </Link>
        </div>

        <div class="flex flex-1 flex-col justify-between p-6">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[0.7rem] font-bold uppercase tracking-wider text-slate-400">
                            {{ product.category?.name || 'Collection' }}
                        </p>
                        <Link
                            :href="route('products.show', product.slug)"
                            class="mt-2 block font-display text-2xl font-bold leading-tight tracking-tight text-slate-900 transition-colors group-hover:text-rose-600"
                        >
                            {{ product.name }}
                        </Link>
                    </div>

                    <span
                        v-if="product.badge"
                        class="rounded-md bg-rose-50 px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-rose-600"
                    >
                        {{ product.badge }}
                    </span>
                </div>

                <p class="mt-3 text-sm leading-relaxed text-slate-500 line-clamp-2">
                    {{ product.description || 'Hadirkan nuansa elegan dan modern untuk setiap momen spesial Anda.' }}
                </p>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <div class="text-[0.65rem] font-bold uppercase tracking-wider text-slate-400">
                            Mulai dari
                        </div>
                        <div class="mt-1 text-lg font-bold text-slate-900">
                            {{ formatCurrency(product.price) }}
                        </div>
                    </div>
                    <div class="text-right text-xs font-medium text-slate-500">
                        Stok {{ product.stock }}
                    </div>
                </div>

                <Link
                    :href="route('products.show', product.slug)"
                    class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 transition-colors group-hover:bg-slate-900 group-hover:text-white"
                >
                    Lihat Detail
                </Link>
            </div>
        </div>
    </article>
</template>
