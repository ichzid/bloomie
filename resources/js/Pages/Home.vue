<script setup>
import ProductCard from '@/Components/ProductCard.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    featuredProducts: {
        type: Array,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
});

const page = usePage();

const heroProduct = computed(() => props.featuredProducts[0] ?? null);
const whatsappHref = computed(() => `https://wa.me/${String(page.props.shop?.whatsapp_number ?? '6281234567890').replace(/\D+/g, '')}`);

const stats = computed(() => [
    {
        value: `${String(props.categories.length).padStart(2, '0')}+`,
        label: 'Kategori kurasi',
    },
    {
        value: `${String(props.featuredProducts.length).padStart(2, '0')}+`,
        label: 'Pilihan unggulan',
    },
    {
        value: '1-on-1',
        label: 'Custom request',
    },
]);

const features = [
    {
        title: 'Bunga segar pilihan',
        description: 'Setiap rangkaian disusun dari stok yang dipilih untuk menjaga tone warna dan ketahanan tampilannya.',
    },
    {
        title: 'Desain personal',
        description: 'Bouquet, hampers, dan gift set bisa disesuaikan dengan mood board, warna, dan budget pelanggan.',
    },
    {
        title: 'Wrapping elegan',
        description: 'Nuansa packaging dibuat rapi dan premium supaya tetap cantik saat sampai di tangan penerima.',
    },
    {
        title: 'Checkout sederhana',
        description: 'Pilih produk, isi data penerima, lalu lanjutkan konfirmasi pembayaran dengan alur yang ringan.',
    },
    {
        title: 'Konsultasi cepat',
        description: 'Tim toko bisa langsung diajak diskusi melalui WhatsApp untuk request custom atau bantuan pemilihan produk.',
    },
    {
        title: 'Cocok untuk momen spesial',
        description: 'Mulai dari anniversary, wisuda, ulang tahun, hingga wedding, semuanya dirancang dengan rasa yang hangat.',
    },
];

const testimonials = [
    {
        quote: 'Hasil bouquet-nya lembut dan mewah. Warna bunganya persis seperti yang saya bayangkan, jadi hadiahnya terasa personal.',
        name: 'Nabila Putri',
        location: 'Medan',
    },
    {
        quote: 'Proses order cepat dan mudah. Saya suka karena tampilannya premium tapi alur checkout-nya tetap simpel.',
        name: 'Rizky Ananda',
        location: 'Medan Baru',
    },
    {
        quote: 'Request custom gift box dibantu dengan sabar. Detail wrapping dan kartu ucapannya juga rapi sekali.',
        name: 'Sari Melinda',
        location: 'Helvetia',
    },
];
</script>

<template>
    <StorefrontLayout title="Bloome - Boutique Florals">
        <section id="home" class="mx-auto grid max-w-7xl gap-10 px-4 pb-12 pt-10 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:gap-16 lg:px-8 lg:pb-20 lg:pt-16">
            <div class="space-y-8">
                <div class="section-tag fade-up">
                    Handmade with love
                </div>

                <div class="space-y-5">
                    <h1 class="fade-up fade-up-delay-1 font-display text-5xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl lg:text-[4rem]">
                        Rangkaian bunga dan <em>gift eksklusif</em> untuk momen yang istimewa.
                    </h1>
                    <p class="fade-up fade-up-delay-2 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        Bloome menghadirkan bouquet, hampers, dan custom gift dengan nuansa modern, clean, dan elegan. Setiap pesanan dirangkai agar terasa personal.
                    </p>
                </div>

                <div class="fade-up fade-up-delay-2 flex flex-col gap-4 sm:flex-row">
                    <a :href="`${route('home')}#products`" class="btn-primary">
                        Lihat koleksi
                    </a>
                    <a :href="whatsappHref" target="_blank" rel="noreferrer noopener" class="btn-outline">
                        Pesan custom
                    </a>
                </div>

                <div class="fade-up fade-up-delay-2 flex flex-wrap gap-8 border-t border-slate-200 pt-8">
                    <div v-for="stat in stats" :key="stat.label">
                        <div class="font-display text-3xl font-bold tracking-tight text-slate-900">
                            {{ stat.value }}
                        </div>
                        <div class="mt-1 text-sm font-medium text-slate-500">
                            {{ stat.label }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative isolate fade-up fade-up-delay-1">
                <div class="absolute -left-10 top-12 h-64 w-64 rounded-full bg-rose-100/50 blur-3xl"></div>
                <div class="absolute -right-4 bottom-8 h-64 w-64 rounded-full bg-slate-100/50 blur-3xl"></div>

                <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-2 shadow-xl sm:p-4">
                    <div v-if="heroProduct" class="overflow-hidden rounded-2xl bg-slate-50">
                        <div v-if="heroProduct.image" class="aspect-[4/5] w-full">
                            <img :src="heroProduct.image" :alt="heroProduct.name" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105" />
                        </div>
                        <div class="absolute bottom-6 left-6 right-6 rounded-xl border border-white/40 bg-white/80 p-4 backdrop-blur-md shadow-sm">
                            <div class="text-xs font-bold uppercase tracking-wider text-rose-600">
                                {{ heroProduct.category?.name || 'Featured Collection' }}
                            </div>
                            <div class="mt-1 font-display text-xl font-bold text-slate-900">
                                {{ heroProduct.name }}
                            </div>
                        </div>
                    </div>
                    <div v-else class="flex aspect-[4/5] items-center justify-center rounded-2xl bg-slate-100">
                        <span class="text-slate-400">Featured Image</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
            <div class="soft-panel flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="text-[0.75rem] font-bold uppercase tracking-[0.2em] text-slate-500">
                        Kategori
                    </div>
                    <div class="mt-3 flex flex-wrap gap-3">
                        <Link :href="route('products.index')" class="pill-button pill-button-active">
                            Semua koleksi
                        </Link>
                        <Link
                            v-for="category in categories"
                            :key="category.id"
                            :href="route('products.index', { category: category.slug })"
                            class="pill-button"
                        >
                            {{ category.name }}
                        </Link>
                    </div>
                </div>
                <p class="max-w-xl text-sm leading-relaxed text-slate-500">
                    Jelajahi berbagai pilihan kategori yang dirancang khusus untuk mempermudah Anda menemukan hadiah yang tepat.
                </p>
            </div>
        </section>

        <section id="products" class="mx-auto max-w-7xl px-4 pb-20 pt-6 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 border-b border-slate-200 pb-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <div class="section-tag">Koleksi kami</div>
                    <h2 class="section-title mt-5">
                        Pilihan <em>terbaik</em> untuk momen yang bermakna.
                    </h2>
                </div>
                <p class="section-copy max-w-xl">
                    Setiap produk di bawah ini adalah highlight yang paling cocok untuk merasakan pengalaman berbelanja modern: bersih, elegan, dan mudah dijelajahi.
                </p>
            </div>

            <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard
                    v-for="product in featuredProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>

            <div class="mt-12 flex justify-center">
                <Link :href="route('products.index')" class="btn-secondary">
                    Buka semua koleksi
                </Link>
            </div>
        </section>

        <section id="features" class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <div class="section-tag justify-center">Mengapa kami</div>
                <h2 class="section-title mt-5">
                    Layanan <em>premium</em> dengan kualitas terbaik.
                </h2>
                <p class="section-copy mt-5">
                    Pengalaman berbelanja yang dirancang untuk memprioritaskan kenyamanan, kecepatan, dan kepuasan Anda dalam setiap transaksi.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="feature in features"
                    :key="feature.title"
                    class="surface-card p-8 hover:-translate-y-1"
                >
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-lg font-bold text-white shadow-md">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="mt-6 font-display text-2xl font-bold leading-tight text-slate-900">
                        {{ feature.title }}
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        {{ feature.description }}
                    </p>
                </article>
            </div>
        </section>

        <section id="testimonials" class="bg-slate-900 py-24 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <div class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-300">
                        Ulasan pelanggan
                    </div>
                    <h2 class="mt-6 font-display text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
                        Mereka sudah merasakan <em>kualitasnya</em>.
                    </h2>
                </div>

                <div class="mt-16 grid gap-6 lg:grid-cols-3">
                    <article
                        v-for="testimonial in testimonials"
                        :key="testimonial.name"
                        class="rounded-2xl border border-slate-800 bg-slate-800/50 p-8 transition-colors hover:bg-slate-800"
                    >
                        <div class="flex items-center gap-1 text-yellow-400">
                            <svg v-for="i in 5" :key="i" class="h-5 w-5 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                        <p class="mt-6 text-base leading-relaxed text-slate-300">
                            "{{ testimonial.quote }}"
                        </p>
                        <div class="mt-8 border-t border-slate-700 pt-6">
                            <div class="font-bold text-white">{{ testimonial.name }}</div>
                            <div class="mt-1 text-sm text-slate-400">{{ testimonial.location }}</div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-slate-50 px-6 py-16 text-center shadow-sm sm:px-12 border border-slate-200">
                <div class="absolute -left-24 -top-24 h-96 w-96 rounded-full bg-rose-100/50 blur-3xl"></div>
                <div class="absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-slate-200/50 blur-3xl"></div>
                
                <div class="relative z-10 mx-auto max-w-3xl">
                    <div class="section-tag justify-center">Custom bouquet and gifting</div>
                    <h2 class="mt-6 font-display text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                        Momen spesial butuh sentuhan yang lebih personal.
                    </h2>
                    <p class="mt-6 text-lg leading-relaxed text-slate-600">
                        Jika Anda ingin merancang bouquet, hampers, atau gift set dengan spesifikasi tertentu, kami siap membantu mewujudkannya dengan cepat dan mudah.
                    </p>
                    <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                        <a :href="whatsappHref" target="_blank" rel="noreferrer noopener" class="btn-primary">
                            Chat WhatsApp sekarang
                        </a>
                        <Link :href="route('products.index')" class="btn-outline">
                            Jelajahi katalog
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </StorefrontLayout>
</template>
