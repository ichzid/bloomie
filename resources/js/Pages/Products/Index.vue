<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    sortOptions: {
        type: Array,
        required: true,
    },
});

const filterForm = reactive({
    category: props.filters.category ?? '',
    sort: props.filters.sort ?? 'latest',
});

const applyFilters = () => {
    router.get(
        route('products.index'),
        {
            category: filterForm.category || undefined,
            sort: filterForm.sort || undefined,
        },
        {
            preserveScroll: true,
            preserveState: true,
            replace: true,
        },
    );
};

const selectCategory = (slug = '') => {
    filterForm.category = slug;
    applyFilters();
};
</script>

<template>
    <StorefrontLayout title="Katalog Produk">
        <section class="mx-auto max-w-7xl px-4 pb-16 pt-10 sm:px-6 lg:px-8 lg:pb-24 lg:pt-16">
            <div class="grid gap-8 lg:grid-cols-[1fr_24rem] lg:items-end">
                <div class="max-w-3xl">
                    <div class="section-tag">Katalog Collection</div>
                    <h1 class="section-title mt-5">
                        Temukan rangkaian yang pas untuk <em>momen spesial</em> Anda.
                    </h1>
                    <p class="section-copy mt-5 max-w-2xl">
                        Jelajahi koleksi kami yang dirancang dengan elegan, menampilkan nuansa bersih dan modern untuk setiap hadiah.
                    </p>
                </div>

                <div class="soft-panel">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500" for="sort">
                        Urutkan
                    </label>
                    <select
                        id="sort"
                        v-model="filterForm.sort"
                        class="mt-3 w-full rounded-xl border-slate-200 bg-white py-3 pl-4 pr-10 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:ring-slate-900/20"
                        @change="applyFilters"
                    >
                        <option
                            v-for="option in sortOptions"
                            :key="option.value"
                            :value="option.value"
                        >
                            {{ option.label }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="mt-10 soft-panel">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            Filter kategori
                        </div>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button
                                type="button"
                                @click="selectCategory()"
                                :class="['pill-button', !filterForm.category ? 'pill-button-active' : '']"
                            >
                                Semua
                            </button>
                            <button
                                v-for="category in categories"
                                :key="category.id"
                                type="button"
                                @click="selectCategory(category.slug)"
                                :class="['pill-button', filterForm.category === category.slug ? 'pill-button-active' : '']"
                            >
                                {{ category.name }}
                            </button>
                        </div>
                    </div>

                    <div class="text-sm leading-relaxed text-slate-500">
                        Menampilkan <span class="font-bold text-slate-900">{{ products.from ?? 0 }}</span> -
                        <span class="font-bold text-slate-900">{{ products.to ?? 0 }}</span> dari
                        <span class="font-bold text-slate-900">{{ products.total }}</span> produk
                    </div>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-between gap-4 border-b border-slate-200 pb-4">
                <p class="text-sm text-slate-500">
                    Katalog modern dan clean untuk pengalaman belanja yang nyaman.
                </p>
                <Link
                    v-if="filterForm.category || filterForm.sort !== 'latest'"
                    :href="route('products.index')"
                    class="text-sm font-bold text-rose-600 transition-colors hover:text-rose-700"
                >
                    Reset filter
                </Link>
            </div>

            <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <ProductCard
                    v-for="product in products.data"
                    :key="product.id"
                    :product="product"
                />
            </div>

            <div
                v-if="products.data.length === 0"
                class="mt-12 rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center"
            >
                <div class="font-display text-4xl font-bold text-slate-900">Produk belum ditemukan</div>
                <p class="mt-4 text-base leading-relaxed text-slate-500">
                    Coba ganti kategori atau kembalikan urutan ke versi default.
                </p>
                <button
                    type="button"
                    class="btn-secondary mt-8"
                    @click="filterForm.category = ''; filterForm.sort = 'latest'; applyFilters();"
                >
                    Hapus filter
                </button>
            </div>

            <div v-if="products.links?.length > 3" class="mt-16 flex flex-wrap items-center justify-center gap-2">
                <component
                    :is="link.url ? Link : 'span'"
                    v-for="(link, index) in products.links"
                    :key="`${index}-${link.label}`"
                    :href="link.url || undefined"
                    preserve-scroll
                    class="flex h-11 min-w-[2.75rem] items-center justify-center rounded-xl border px-4 text-sm font-bold transition-all"
                    :class="link.active
                        ? 'border-transparent bg-slate-900 text-white shadow-md'
                        : link.url
                            ? 'border-slate-200 bg-white text-slate-600 hover:-translate-y-1 hover:border-slate-300 hover:text-slate-900'
                            : 'border-transparent bg-transparent text-slate-400'"
                    v-html="link.label"
                />
            </div>
        </section>
    </StorefrontLayout>
</template>
