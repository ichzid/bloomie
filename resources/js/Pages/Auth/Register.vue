<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register.store'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Daftar" />

        <div class="space-y-6">
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-semibold text-gray-800">
                    Buat Akun Bloomé
                </h1>
                <p class="text-sm text-gray-500">
                    Simpan wishlist, checkout lebih cepat, dan pantau ordermu.
                </p>
            </div>

            <div
                v-if="page.props.flash.success"
                class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            >
                {{ page.props.flash.success }}
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700" for="name">
                        Nama
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        autocomplete="name"
                        class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                    />
                    <p v-if="form.errors.name" class="text-sm text-rose-600">
                        {{ form.errors.name }}
                    </p>
                </div>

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
                        autocomplete="new-password"
                        class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                    />
                    <p v-if="form.errors.password" class="text-sm text-rose-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700" for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm text-gray-800 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                    />
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-md bg-rose-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-600 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    {{ form.processing ? 'Memproses...' : 'Daftar' }}
                </button>
            </form>

            <p class="text-center text-sm text-gray-500">
                Sudah punya akun?
                <Link :href="route('login')" class="font-semibold text-rose-500 hover:text-rose-600">
                    Masuk di sini
                </Link>
            </p>
        </div>
    </GuestLayout>
</template>
