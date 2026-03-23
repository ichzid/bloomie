<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import WishlistButton from '@/Components/WishlistButton.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        required: true,
    },
});

const formatCurrency = (value) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);

const selectedImage = ref(props.product.image || (props.product.images?.length ? props.product.images[0].url : null));
const selectedVariants = ref({});
const cartForm = useForm({
    product_id: props.product.id,
    quantity: 1,
    variants: {},
});

const variantGroups = computed(() =>
    Object.entries(props.product.variants ?? {}).reduce((acc, [key, value]) => {
        const options = Array.isArray(value) ? value : value?.sizes || value?.colors || [];
        if (options.length) {
            acc[key] = options;
        }

        return acc;
    }, {}),
);

const calculatePrice = computed(() => {
    let basePrice = props.product.price;
    if (props.product.variants) {
        Object.entries(selectedVariants.value).forEach(([, option]) => {
            basePrice += option.price_adjustment || option.price_modifier || 0;
        });
    }
    return basePrice;
});

const updateVariant = (groupName, option) => {
    selectedVariants.value[groupName] = option;
    cartForm.variants[groupName] = option.name || option.value;
};

watch(
    () => props.product,
    (newProduct) => {
        selectedImage.value = newProduct.image || (newProduct.images?.length ? newProduct.images[0].url : null);
        selectedVariants.value = {};
        cartForm.product_id = newProduct.id;
        cartForm.quantity = 1;
        cartForm.variants = {};

        Object.entries(newProduct.variants ?? {}).forEach(([groupName, options]) => {
            const normalizedOptions = Array.isArray(options) ? options : options?.sizes || options?.colors || [];
            if (normalizedOptions.length > 0) {
                updateVariant(groupName, normalizedOptions[0]);
            }
        });
    },
    { immediate: true, deep: true },
);

const addToCart = () => {
    cartForm.post(route('cart.add'), {
        preserveScroll: true,
    });
};

const buyNow = () => {
    cartForm.post(route('cart.add'), {
        preserveScroll: true,
        onSuccess: () => {
            window.location.href = route('checkout.index');
        },
    });
};
</script>

<template>
    <Head :title="`${product.name} - Bloome`" />

    <StorefrontLayout :title="product.name">
        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-14">
            <nav class="mb-8 flex text-xs font-bold uppercase tracking-wider text-slate-400" aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-2">
                    <li>
                        <Link :href="route('home')" class="transition-colors hover:text-slate-900">Beranda</Link>
                    </li>
                    <li>/</li>
                    <li>
                        <Link :href="route('products.index')" class="transition-colors hover:text-slate-900">Katalog</Link>
                    </li>
                    <li v-if="product.category">/</li>
                    <li v-if="product.category">
                        <Link
                            :href="route('products.index', { category: product.category.slug })"
                            class="transition-colors hover:text-slate-900"
                        >
                            {{ product.category.name }}
                        </Link>
                    </li>
                    <li>/</li>
                    <li class="text-slate-900">{{ product.name }}</li>
                </ol>
            </nav>

            <div class="grid gap-10 lg:grid-cols-[1fr_1.1fr] lg:items-start lg:gap-16">
                <div class="lg:sticky lg:top-24">
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-2 shadow-sm">
                        <div class="relative overflow-hidden rounded-2xl bg-slate-50">
                            <div class="absolute right-5 top-5 z-10">
                                <WishlistButton
                                    :product-id="product.id"
                                    compact
                                    class-name="border-slate-200 bg-white/90 shadow-sm backdrop-blur-md"
                                />
                            </div>

                            <div v-if="selectedImage" class="aspect-[4/5] w-full">
                                <img :src="selectedImage" :alt="product.name" class="h-full w-full object-cover object-center" />
                            </div>
                            <div v-else class="flex aspect-[4/5] items-center justify-center">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">No image</span>
                            </div>
                        </div>
                    </div>

                    <div v-if="product.images && product.images.length > 1" class="mt-4 grid grid-cols-4 gap-3">
                        <button
                            v-for="(img, index) in product.images"
                            :key="index"
                            type="button"
                            class="overflow-hidden rounded-xl border bg-white transition-all"
                            :class="selectedImage === img.url ? 'border-slate-900 shadow-md ring-1 ring-slate-900' : 'border-slate-200 hover:border-slate-400'"
                            @click="selectedImage = img.url"
                        >
                            <img :src="img.url" alt="" class="aspect-square w-full object-cover" />
                        </button>
                    </div>
                </div>

                <div class="space-y-10">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-rose-600">
                            {{ product.category?.name || 'Collection' }}
                        </div>
                        <h1 class="mt-3 font-display text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                            {{ product.name }}
                        </h1>
                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            <div class="text-3xl font-bold text-slate-900">
                                {{ formatCurrency(calculatePrice) }}
                            </div>
                            <div class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                                Stok {{ product.stock }}
                            </div>
                        </div>
                    </div>

                    <div class="soft-panel">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-900">
                            Tentang rangkaian ini
                        </div>
                        <div class="mt-4 prose prose-sm prose-slate max-w-none leading-relaxed text-slate-600" v-html="product.description"></div>
                    </div>

                    <form class="space-y-8" @submit.prevent>
                        <div v-if="Object.keys(variantGroups).length" class="space-y-8">
                            <div v-for="(options, groupName) in variantGroups" :key="groupName">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-900">
                                    {{ groupName }}
                                </div>

                                <div class="mt-4 flex flex-wrap gap-3">
                                    <button
                                        v-for="option in options"
                                        :key="option.value || option.name"
                                        type="button"
                                        class="rounded-xl border px-4 py-3 text-sm font-semibold transition-all"
                                        :class="(selectedVariants[groupName]?.value === option.value || selectedVariants[groupName]?.name === option.name)
                                            ? 'border-slate-900 bg-slate-900 text-white shadow-md'
                                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-400 hover:text-slate-900'"
                                        @click="updateVariant(groupName, option)"
                                    >
                                        <div>{{ option.value || option.name }}</div>
                                        <div v-if="(option.price_modifier || option.price_adjustment) > 0" class="mt-1 text-xs opacity-80">
                                            +{{ formatCurrency(option.price_modifier || option.price_adjustment) }}
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="soft-panel">
                            <div class="grid gap-4 sm:grid-cols-[9rem_1fr] sm:items-end">
                                <div>
                                    <label for="quantity" class="text-xs font-bold uppercase tracking-wider text-slate-900">
                                        Jumlah
                                    </label>
                                    <div class="mt-3 flex h-12 rounded-xl border border-slate-200 bg-white">
                                        <button
                                            type="button"
                                            class="flex w-12 items-center justify-center text-slate-500 transition-colors hover:text-slate-900"
                                            :disabled="cartForm.quantity <= 1"
                                            @click="cartForm.quantity > 1 && cartForm.quantity--"
                                        >
                                            -
                                        </button>
                                        <input
                                            id="quantity"
                                            v-model.number="cartForm.quantity"
                                            type="text"
                                            class="w-full border-0 bg-transparent p-0 text-center text-sm font-bold text-slate-900 focus:ring-0"
                                            min="1"
                                            :max="product.stock"
                                        />
                                        <button
                                            type="button"
                                            class="flex w-12 items-center justify-center text-slate-500 transition-colors hover:text-slate-900"
                                            :disabled="cartForm.quantity >= product.stock"
                                            @click="cartForm.quantity < product.stock && cartForm.quantity++"
                                        >
                                            +
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3 sm:flex-row">
                                    <button
                                        type="button"
                                        class="btn-secondary h-12 flex-1"
                                        :disabled="cartForm.processing || product.stock < 1"
                                        @click="addToCart"
                                    >
                                        Tambah ke keranjang
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-primary h-12 flex-1"
                                        :disabled="cartForm.processing || product.stock < 1"
                                        @click="buyNow"
                                    >
                                        Beli sekarang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="soft-panel">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-900">
                            Catatan Pengiriman
                        </div>
                        <ul class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600 list-inside list-disc">
                            <li>Pengiriman dilakukan pada jam operasional toko dan dapat disesuaikan lewat catatan checkout.</li>
                            <li>Untuk bunga musiman, tim kami akan memilih substitusi yang senada bila stok tertentu sedang kosong.</li>
                            <li>Jika Anda butuh tampilan yang sangat spesifik, gunakan jalur pesanan custom agar dapat dibahas lebih detail.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <section v-if="relatedProducts && relatedProducts.length > 0" class="mt-24">
                <div class="flex flex-col gap-4 border-b border-slate-200 pb-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <div class="section-tag">Mungkin Anda suka</div>
                        <h2 class="section-title mt-5">Koleksi terkait.</h2>
                    </div>
                    <Link :href="route('products.index')" class="text-sm font-bold text-slate-900 transition-colors hover:text-rose-600">
                        Lihat katalog
                    </Link>
                </div>

                <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                    <ProductCard
                        v-for="related in relatedProducts"
                        :key="related.id"
                        :product="related"
                    />
                </div>
            </section>
        </section>
    </StorefrontLayout>
</template>
