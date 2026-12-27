<template>
    <div class="flex h-screen bg-slate-100">
        <aside class="w-64 bg-white p-4 shadow-md"><SideBar /></aside>
        <main class="flex-1 overflow-auto p-8">
            <h1 class="text-3xl font-bold text-slate-900">Super Admin Dashboard</h1>
            <p class="mt-1 text-slate-500">Manage every organisation account on TaskTrail.</p>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <div class="rounded-xl bg-white p-6 shadow">
                    <p class="text-sm text-slate-500">Total accounts</p>
                    <p class="mt-2 text-3xl font-bold">{{ stats.total_accounts }}</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow">
                    <p class="text-sm text-slate-500">Active accounts</p>
                    <p class="mt-2 text-3xl font-bold">{{ stats.active_accounts }}</p>
                </div>
                <div class="rounded-xl bg-white p-6 shadow">
                    <p class="text-sm text-slate-500">Total users</p>
                    <p class="mt-2 text-3xl font-bold">{{ stats.total_users }}</p>
                </div>
            </div>

            <div class="mt-8 rounded-xl bg-white p-6 shadow">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold">Recent accounts</h2>
                    <Link href="/super-admin/accounts/create" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">
                        Create account
                    </Link>
                </div>
                <div class="mt-5 divide-y">
                    <div v-for="account in recent_accounts" :key="account.id" class="flex items-center justify-between py-4">
                        <div>
                            <p class="font-medium text-slate-900">{{ account.name }}</p>
                            <p class="text-sm text-slate-500">{{ account.owner?.email }}</p>
                        </div>
                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold"
                            :class="account.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'"
                        >
                            {{ account.is_active ? 'Active' : 'Suspended' }}
                        </span>
                    </div>
                    <p v-if="recent_accounts.length === 0" class="py-6 text-center text-sm text-slate-500">No accounts yet.</p>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
import SideBar from "./SideBar.vue";

defineProps({
    stats: Object,
    recent_accounts: Array,
});
</script>
