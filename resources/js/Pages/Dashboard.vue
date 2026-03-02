<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <span>Dashboard</span>
        </template>

        <div class="mx-auto max-w-7xl">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="text-xs font-semibold text-slate-500">Sales</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">Customers</div>
                    <div class="mt-1 text-sm text-slate-600">Manage accounts and billing profiles.</div>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="text-xs font-semibold text-slate-500">Sales</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">Invoices</div>
                    <div class="mt-1 text-sm text-slate-600">Create, send, and track payments.</div>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="text-xs font-semibold text-slate-500">HR</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">Employees</div>
                    <div class="mt-1 text-sm text-slate-600">Directory, roles, and status.</div>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="text-xs font-semibold text-slate-500">Security</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">MFA</div>
                    <div class="mt-1 text-sm text-slate-600">Protect accounts with 2FA.</div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-semibold text-slate-900">Quick actions</div>
                        <div class="text-xs text-slate-500">Start common workflows</div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <a
                            :href="route('customers.create')"
                            class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-white"
                        >
                            Create customer
                        </a>
                        <a
                            :href="route('invoices.create')"
                            class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-white"
                        >
                            Create invoice
                        </a>
                        <a
                            :href="route('employees.create')"
                            class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-white"
                        >
                            Add employee
                        </a>
                        <a
                            :href="route('mfa.settings')"
                            class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-white"
                        >
                            Security settings
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="text-sm font-semibold text-slate-900">System</div>
                    <div class="mt-1 text-xs text-slate-500">Environment & platform</div>

                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-slate-600">App</div>
                            <div class="font-semibold text-slate-900">ERP Portal</div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-slate-600">Tenant</div>
                            <div class="max-w-[12rem] truncate font-semibold text-slate-900">{{ $page.props.tenant?.name ?? '—' }}</div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-slate-600">User</div>
                            <div class="max-w-[12rem] truncate font-semibold text-slate-900">{{ $page.props.auth.user.email }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
