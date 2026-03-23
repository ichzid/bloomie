<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login.store'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <div class="space-y-6">
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-semibold text-gray-800">
                    Masuk ke Bloomé
                </h1>
                <p class="text-sm text-gray-500">
                    Lanjutkan pesanan bunga dan hadiah spesialmu.
                </p>
            </div>

            <div
                v-if="page.props.flash.success"
                class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            >
                {{ page.props.flash.success }}
            </div>

            <div
                v-if="page.props.flash.error || form.errors.socialite"
                class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"
            >
                {{ page.props.flash.error || form.errors.socialite }}
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700" for="email">
                        Email
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                    />
                    <p v-if="form.errors.email" class="text-sm text-rose-600">
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700" for="password">
                        Password
                    </label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                    />
                    <p v-if="form.errors.password" class="text-sm text-rose-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <label class="flex items-center gap-3 text-sm text-gray-600">
                    <input v-model="form.remember" type="checkbox" class="rounded border-gray-300 text-rose-500 focus:ring-rose-300" />
                    <span>Ingat saya</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-md bg-rose-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-600 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    {{ form.processing ? 'Memproses...' : 'Masuk' }}
                </button>
            </form>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200" />
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-white px-3 text-gray-400">atau</span>
                </div>
            </div>

            <div class="space-y-3">
                <a
                    :href="route('socialite.redirect', { provider: 'google' })"
                    class="flex w-full items-center justify-center gap-3 rounded-md bg-white px-4 py-3 text-gray-700 ring-1 ring-gray-300 transition hover:bg-gray-50"
                >
                    <span>Masuk dengan Google</span>
                </a>
                <a
                    :href="route('socialite.redirect', { provider: 'facebook' })"
                    class="flex w-full items-center justify-center gap-3 rounded-md bg-[#1877F2] px-4 py-3 text-white transition hover:bg-[#1669d8]"
                >
                    <span>Masuk dengan Facebook</span>
                </a>
            </div>

            <p class="text-center text-sm text-gray-500">
                Belum punya akun?
                <Link :href="route('register')" class="font-semibold text-rose-500 hover:text-rose-600">
                    Daftar di sini
                </Link>
            </p>
        </div>
    </GuestLayout>
</template>
