<template>
    <div class="flex h-screen bg-slate-100">
        <aside class="w-64 bg-white p-4 shadow-md"><SideBar /></aside>
        <main class="flex-1 overflow-auto p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Organisation accounts</h1>
                    <p class="mt-1 text-slate-500">Create, suspend, or delete customer accounts.</p>
                </div>
                <Link href="/super-admin/accounts/create" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">
                    Create account
                </Link>
            </div>

            <div class="mt-8 overflow-hidden rounded-xl bg-white shadow">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Account</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Owner</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Users</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="account in accounts.data" :key="account.id">
                            <td class="px-6 py-4 font-medium">{{ account.name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ account.owner?.email }}</td>
                            <td class="px-6 py-4 text-sm">{{ account.members_count }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="account.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'"
                                >
                                    {{ account.is_active ? 'Active' : 'Suspended' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    type="button"
                                    class="rounded-md border border-slate-300 px-3 py-1.5 text-sm"
                                    @click="toggleStatus(account)"
                                >
                                    {{ account.is_active ? 'Suspend' : 'Activate' }}
                                </button>
                                <button type="button" class="rounded-md border border-red-200 px-3 py-1.5 text-sm text-red-600" @click="removeAccount(account)">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</template>

<script setup>
import { Link, router } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import SideBar from "../SideBar.vue";

defineProps({ accounts: Object });

const toggleStatus = (account) => {
    router.patch(`/super-admin/accounts/${account.id}/status`, { is_active: !account.is_active });
};

const removeAccount = (account) => {
    Swal.fire({
        title: "Delete account?",
        text: `This permanently deletes ${account.name} and its users.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Delete",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/super-admin/accounts/${account.id}`);
        }
    });
};
</script>
