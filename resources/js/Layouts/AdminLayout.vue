<script setup>
import ToastStack from '@/Components/ToastStack.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const page = usePage();
const isSidebarOpen = ref(false);

const navigation = [
    {
        label: 'Dashboard',
        route: 'dashboard',
        active: ['dashboard'],
        icon: 'M3 11l9-8 9 8v10a2 2 0 01-2 2h-4v-6H9v6H5a2 2 0 01-2-2V11z',
    },
    {
        label: 'Orders',
        route: 'admin.orders.index',
        active: ['admin.orders.*'],
        icon: 'M4 7h16M4 12h16M4 17h10',
    },
    {
        label: 'Products',
        route: 'admin.products.index',
        active: ['admin.products.*'],
        icon: 'M20 7L12 3 4 7l8 4 8-4zm-16 5l8 4 8-4M4 17l8 4 8-4',
    },
    {
        label: 'Categories',
        route: 'admin.categories.index',
        active: ['admin.categories.*'],
        icon: 'M3 7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z',
    },
    {
        label: 'Settings',
        route: 'admin.settings.index',
        active: ['admin.settings.*', 'admin.payment-accounts.*'],
        icon: 'M12 8a4 4 0 100 8 4 4 0 000-8zm0-5v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10l1.4 1.4m0-12.8L17 7m-10 10l-1.4 1.4',
    },
];

const userInitials = computed(() => {
    const name = page.props.auth.user?.name ?? '';
    const initials = name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((chunk) => chunk[0])
        .join('')
        .toUpperCase();

    return initials || 'AD';
});

const isRouteActive = (item) => item.active.some((pattern) => route().current(pattern));

const closeSidebar = () => {
    isSidebarOpen.value = false;
};

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

watch(
    () => page.url,
    () => {
        closeSidebar();
    },
);
</script>

<template>
    <div class="min-h-screen bg-slate-100 text-slate-900">
        <ToastStack />

        <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute -left-20 top-10 h-80 w-80 rounded-full bg-cyan-200/40 blur-3xl" />
            <div class="absolute right-0 top-1/3 h-96 w-96 rounded-full bg-blue-100/70 blur-3xl" />
        </div>

        <div class="flex min-h-screen">
            <div
                v-if="isSidebarOpen"
                class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"
                @click="closeSidebar"
            />

            <aside
                class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200/70 bg-white/95 p-5 shadow-2xl transition-transform duration-200 lg:static lg:translate-x-0 lg:shadow-none"
                :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            >
                <div class="flex items-center justify-between">
                    <Link :href="route('dashboard')" class="flex items-center gap-3">
                        <div class="grid h-11 w-11 place-content-center rounded-2xl bg-slate-900 text-sm font-bold text-white">
                            BL
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Bloome Admin</p>
                            <p class="text-xs text-slate-500">Control Center</p>
                        </div>
                    </Link>

                    <button
                        type="button"
                        class="rounded-xl border border-slate-200 p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                        @click="closeSidebar"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="mt-8 space-y-2">
                    <Link
                        v-for="item in navigation"
                        :key="item.label"
                        :href="route(item.route)"
                        class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition"
                        :class="isRouteActive(item)
                            ? 'bg-slate-900 text-white shadow-[0_14px_30px_-18px_rgba(15,23,42,0.8)]'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon" />
                        </svg>
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>

                <div class="mt-auto rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Storefront</p>
                    <p class="mt-2 text-sm text-slate-600">Lihat tampilan toko dari sisi customer.</p>
                    <Link
                        :href="route('home')"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:border-slate-300 hover:text-slate-900"
                    >
                        Buka Website
                    </Link>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
                    <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="rounded-xl border border-slate-200 p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                                @click="toggleSidebar"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Panel Admin</p>
                                <p class="hidden text-xs text-slate-500 sm:block">Kelola operasional toko dengan cepat.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 py-2 md:flex">
                                <div class="grid h-8 w-8 place-content-center rounded-full bg-slate-900 text-xs font-semibold text-white">
                                    {{ userInitials }}
                                </div>
                                <div class="leading-tight">
                                    <p class="text-sm font-semibold text-slate-800">{{ $page.props.auth.user.name }}</p>
                                    <p class="text-xs text-slate-500">{{ $page.props.auth.user.email }}</p>
                                </div>
                            </div>

                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:border-rose-200 hover:text-rose-600"
                            >
                                Logout
                            </Link>
                        </div>
                    </div>
                </header>

                <div class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <section
                        v-if="$slots.header"
                        class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-[0_22px_45px_-35px_rgba(15,23,42,0.35)]"
                    >
                        <slot name="header" />
                    </section>

                    <main class="page-shell">
                        <slot />
                    </main>
                </div>
            </div>
        </div>
    </div>
</template>
