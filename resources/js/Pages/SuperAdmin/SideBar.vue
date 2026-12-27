<template>
    <div class="h-full flex flex-col">
        <div class="pb-6 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-slate-900">TaskTrail</h1>
            <p class="text-xs text-slate-500 mt-1">Super Admin</p>
        </div>

        <nav class="mt-6 flex-1 space-y-2">
            <Link
                href="/super-admin/dashboard"
                class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
                Dashboard
            </Link>
            <Link
                href="/super-admin/accounts"
                class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
                Accounts
            </Link>
            <Link
                href="/super-admin/accounts/create"
                class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
                Create Account
            </Link>
        </nav>

        <Link
            href="/super-admin/logout"
            method="post"
            as="button"
            class="rounded-lg px-3 py-2.5 text-left text-sm font-medium text-red-600 hover:bg-red-50"
        >
            Logout
        </Link>
    </div>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
</script>
