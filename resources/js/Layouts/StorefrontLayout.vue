<script setup>
import ToastStack from '@/Components/ToastStack.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    title: {
        type: String,
        default: 'Bloome',
    },
});

const page = usePage();
const mobileMenuOpen = ref(false);

const homeHref = computed(() => route('home'));
const whatsappNumber = computed(() => page.props.shop?.whatsapp_number ?? '6281234567890');
const whatsappHref = computed(() => `https://wa.me/${String(whatsappNumber.value).replace(/\D+/g, '')}`);

const homeSections = computed(() => ({
    home: homeHref.value,
    products: `${homeHref.value}#products`,
    features: `${homeHref.value}#features`,
    testimonials: `${homeHref.value}#testimonials`,
}));

const storefrontLinks = computed(() => [
    { label: 'Beranda', href: homeSections.value.home },
    { label: 'Koleksi', href: homeSections.value.products },
    { label: 'Layanan', href: homeSections.value.features },
    { label: 'Ulasan', href: homeSections.value.testimonials },
]);

const footerLinks = computed(() => [
    { label: 'Katalog Produk', href: route('products.index') },
    { label: 'Pesan Custom', href: whatsappHref.value },
    { label: 'Keranjang', href: route('cart.index') },
    ...(page.props.auth.user ? [{ label: 'Wishlist', href: route('wishlist.index') }] : []),
]);

const socialLinks = computed(() => [
    page.props.shop?.instagram
        ? { label: 'Instagram', href: page.props.shop.instagram, external: true }
        : null,
    page.props.shop?.facebook
        ? { label: 'Facebook', href: page.props.shop.facebook, external: true }
        : null,
    { label: 'WhatsApp', href: whatsappHref.value, external: true },
].filter(Boolean));
</script>

<template>
    <div class="min-h-screen font-sans text-slate-900 selection:bg-rose-100 selection:text-rose-900 bg-white">
        <Head :title="props.title" />
        <ToastStack />

        <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/80 backdrop-blur-xl transition-all duration-300">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <Link :href="route('home')" class="group flex flex-col">
                    <span class="font-display text-2xl font-bold tracking-tight text-slate-900 transition-colors group-hover:text-rose-600">
                        {{ page.props.shop?.name ?? 'Bloome' }}
                    </span>
                    <span class="text-[0.65rem] font-medium uppercase tracking-[0.3em] text-slate-500">
                        {{ page.props.shop?.tagline ?? 'Flower Atelier' }}
                    </span>
                </Link>

                <nav class="hidden items-center gap-8 md:flex">
                    <a
                        v-for="link in storefrontLinks"
                        :key="link.label"
                        :href="link.href"
                        class="text-sm font-medium text-slate-600 transition-colors hover:text-rose-600"
                    >
                        {{ link.label }}
                    </a>
                </nav>

                <div class="hidden items-center gap-4 md:flex">
                    <Link
                        v-if="page.props.auth.user"
                        :href="route('wishlist.index')"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition-all hover:border-rose-200 hover:text-rose-600 shadow-sm"
                    >
                        Wishlist
                        <span
                            v-if="page.props.wishlist.count"
                            class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-600 px-1.5 text-[10px] font-bold text-white"
                        >
                            {{ page.props.wishlist.count }}
                        </span>
                    </Link>

                    <Link
                        :href="route('cart.index')"
                        class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2 text-sm font-medium text-white transition-all hover:bg-slate-800 shadow-sm hover:shadow-md"
                    >
                        Keranjang
                        <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-white px-1.5 text-[10px] font-bold text-slate-900">
                            {{ page.props.cart.total_items ?? 0 }}
                        </span>
                    </Link>

                    <template v-if="page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="text-sm font-medium text-slate-600 transition-colors hover:text-slate-900"
                        >
                            {{ page.props.auth.user.name.split(' ')[0] }}
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="text-sm font-medium text-slate-600 transition-colors hover:text-slate-900">
                            Masuk
                        </Link>
                    </template>
                </div>

                <div class="flex items-center gap-3 md:hidden">
                    <Link
                        :href="route('cart.index')"
                        class="relative flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-white shadow-sm"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white shadow-sm">
                            {{ page.props.cart.total_items ?? 0 }}
                        </span>
                    </Link>
                    <button
                        type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition-colors hover:bg-slate-50"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        <svg v-if="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div v-show="mobileMenuOpen" class="border-t border-slate-100 bg-white px-4 pb-6 pt-4 shadow-lg md:hidden">
                <div class="space-y-1">
                    <a
                        v-for="link in storefrontLinks"
                        :key="link.label"
                        :href="link.href"
                        class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-rose-600"
                        @click="mobileMenuOpen = false"
                    >
                        {{ link.label }}
                    </a>
                </div>

                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                    <template v-if="page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50"
                            @click="mobileMenuOpen = false"
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="block w-full rounded-xl bg-slate-50 px-4 py-3 text-left text-sm font-medium text-rose-600 hover:bg-rose-50"
                            @click="mobileMenuOpen = false"
                        >
                            Logout
                        </Link>
                    </template>
                    <template v-else>
                        <Link :href="route('register')" class="block w-full rounded-xl bg-slate-900 px-4 py-3 text-center text-sm font-medium text-white hover:bg-slate-800" @click="mobileMenuOpen = false">
                            Daftar Akun
                        </Link>
                        <Link :href="route('login')" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-sm font-medium text-slate-700 hover:bg-slate-50" @click="mobileMenuOpen = false">
                            Masuk
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <main class="page-shell relative z-10 overflow-hidden">
            <slot />
        </main>

        <footer class="relative mt-16 overflow-hidden bg-slate-950 pb-10 pt-16 text-white">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
            <div class="absolute -right-24 top-6 h-56 w-56 rounded-full bg-rose-600/10 blur-3xl"></div>
            <div class="absolute -left-20 bottom-0 h-48 w-48 rounded-full bg-blue-600/10 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-[1.25fr_0.85fr_0.9fr_1fr] lg:px-8">
                <div class="max-w-sm">
                    <div class="font-display text-3xl font-bold tracking-tight text-white">
                        {{ page.props.shop?.name ?? 'Bloome' }}
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-400">
                        {{ page.props.shop?.tagline ?? 'Merangkai keindahan untuk setiap momen berharga.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Navigasi</h3>
                    <div class="mt-5 flex flex-col gap-3 text-sm text-slate-400">
                        <a
                            v-for="link in storefrontLinks"
                            :key="link.label"
                            :href="link.href"
                            class="transition-colors hover:text-rose-400"
                        >
                            {{ link.label }}
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Belanja</h3>
                    <div class="mt-5 flex flex-col gap-3 text-sm text-slate-400">
                        <component
                            :is="link.href.startsWith('http') ? 'a' : Link"
                            v-for="link in footerLinks"
                            :key="link.label"
                            :href="link.href"
                            class="transition-colors hover:text-rose-400"
                            :target="link.href.startsWith('http') ? '_blank' : undefined"
                            :rel="link.href.startsWith('http') ? 'noreferrer noopener' : undefined"
                        >
                            {{ link.label }}
                        </component>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Kontak</h3>
                    <div class="mt-5 space-y-3 text-sm text-slate-400">
                        <p>{{ page.props.shop?.address || 'Alamat toko akan tampil di sini.' }}</p>
                        <a :href="whatsappHref" target="_blank" rel="noreferrer noopener" class="block transition-colors hover:text-rose-400">
                            {{ page.props.shop?.whatsapp_number ?? '-' }}
                        </a>
                        <div class="flex flex-wrap gap-3 pt-2">
                            <a
                                v-for="link in socialLinks"
                                :key="link.label"
                                :href="link.href"
                                target="_blank"
                                rel="noreferrer noopener"
                                class="inline-flex rounded-full border border-slate-800 bg-slate-900 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-slate-300 transition-colors hover:border-rose-500/30 hover:bg-rose-500/10 hover:text-rose-400"
                            >
                                {{ link.label }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative mx-auto mt-12 flex max-w-7xl flex-col gap-4 border-t border-slate-800 px-4 pt-6 text-xs text-slate-500 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <p>&copy; {{ new Date().getFullYear() }} {{ page.props.shop?.name ?? 'Bloome' }}. All rights reserved.</p>
                <p>Designed with a modern, clean aesthetic.</p>
            </div>
        </footer>
    </div>
</template>
