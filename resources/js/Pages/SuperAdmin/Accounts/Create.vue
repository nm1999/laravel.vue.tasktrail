<template>
    <div class="flex h-screen bg-slate-100">
        <aside class="w-64 bg-white p-4 shadow-md"><SideBar /></aside>
        <main class="flex-1 overflow-auto p-8">
            <div class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow">
                <h1 class="text-2xl font-bold text-slate-900">Create organisation account</h1>
                <p class="mt-1 text-sm text-slate-500">Creates the account and its first administrator.</p>

                <form class="mt-8 grid gap-5 md:grid-cols-2" @submit.prevent="submit">
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium">Organisation name</label>
                        <input v-model="form.organization_name" class="w-full rounded-lg border-slate-300" required />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium">Owner first name</label>
                        <input v-model="form.firstname" class="w-full rounded-lg border-slate-300" required />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium">Owner surname</label>
                        <input v-model="form.surname" class="w-full rounded-lg border-slate-300" required />
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium">Owner email</label>
                        <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300" required />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium">Password</label>
                        <input v-model="form.password" type="password" class="w-full rounded-lg border-slate-300" required />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium">Confirm password</label>
                        <input v-model="form.password_confirmation" type="password" class="w-full rounded-lg border-slate-300" required />
                    </div>

                    <p v-for="(message, field) in form.errors" :key="field" class="md:col-span-2 text-sm text-red-600">
                        {{ message }}
                    </p>

                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" :disabled="form.processing" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                            Create account
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3";
import SideBar from "../SideBar.vue";

const form = useForm({
    organization_name: "",
    firstname: "",
    surname: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const submit = () => form.post("/super-admin/accounts");
</script>
