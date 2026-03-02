<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="ERP Portal" />

    <div class="min-h-screen bg-slate-950">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-24 left-1/2 h-[480px] w-[480px] -translate-x-1/2 rounded-full bg-sky-500/20 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/4 h-[420px] w-[420px] rounded-full bg-indigo-500/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6 py-10">
            <header class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/10">
                        <div class="h-5 w-5 rounded-sm bg-white"></div>
                    </div>
                    <div>
                        <div class="text-sm font-semibold tracking-wide text-white">ERP Portal</div>
                        <div class="text-xs text-white/60">Multi-tenant business suite</div>
                    </div>
                </div>

                <nav v-if="canLogin" class="flex items-center gap-2">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-white/10 hover:bg-white/90"
                    >
                        Open Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-lg px-4 py-2 text-sm font-semibold text-white/90 ring-1 ring-white/10 hover:bg-white/5"
                        >
                            Sign in
                        </Link>
                    </template>
                </nav>
            </header>

            <main class="mt-14">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-medium text-white/80 ring-1 ring-white/10">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Secure RBAC + MFA-ready
                        </div>
                        <h1 class="mt-5 text-4xl font-semibold tracking-tight text-white sm:text-5xl">
                            Run your organization from one place.
                        </h1>
                        <p class="mt-5 text-base leading-relaxed text-white/70">
                            Sales, HR, Finance, and Administration in a single ERP. Built with multi-tenancy,
                            audit logging, and modern UX.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <Link
                                v-if="$page.props.auth.user"
                                :href="route('dashboard')"
                                class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-white/90"
                            >
                                Go to dashboard
                            </Link>
                            <Link
                                v-else
                                :href="route('login')"
                                class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-white/90"
                            >
                                Sign in to continue
                            </Link>

                            <a
                                href="#modules"
                                class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/10 hover:bg-white/5"
                            >
                                Browse modules
                            </a>
                        </div>

                        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                                <div class="text-xs font-medium text-white/60">Tenancy</div>
                                <div class="mt-1 text-sm font-semibold text-white">Team-scoped RBAC</div>
                            </div>
                            <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                                <div class="text-xs font-medium text-white/60">Security</div>
                                <div class="mt-1 text-sm font-semibold text-white">MFA + throttling</div>
                            </div>
                            <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                                <div class="text-xs font-medium text-white/60">Audit</div>
                                <div class="mt-1 text-sm font-semibold text-white">RBAC change logs</div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-white">Quick access</div>
                            <div class="text-xs text-white/60">Portal shortcuts</div>
                        </div>

                        <div class="mt-6 grid gap-3">
                            <Link
                                :href="$page.props.auth.user ? route('customers.index') : route('login')"
                                class="group flex items-center justify-between rounded-xl bg-white/5 px-4 py-3 ring-1 ring-white/10 hover:bg-white/10"
                            >
                                <div>
                                    <div class="text-sm font-semibold text-white">Sales</div>
                                    <div class="text-xs text-white/60">Customers, invoices</div>
                                </div>
                                <div class="text-xs font-semibold text-white/70 group-hover:text-white">Open</div>
                            </Link>

                            <Link
                                :href="$page.props.auth.user ? route('employees.index') : route('login')"
                                class="group flex items-center justify-between rounded-xl bg-white/5 px-4 py-3 ring-1 ring-white/10 hover:bg-white/10"
                            >
                                <div>
                                    <div class="text-sm font-semibold text-white">HR</div>
                                    <div class="text-xs text-white/60">Employees, leave, attendance</div>
                                </div>
                                <div class="text-xs font-semibold text-white/70 group-hover:text-white">Open</div>
                            </Link>

                            <Link
                                :href="$page.props.auth.user ? route('payroll-runs.index') : route('login')"
                                class="group flex items-center justify-between rounded-xl bg-white/5 px-4 py-3 ring-1 ring-white/10 hover:bg-white/10"
                            >
                                <div>
                                    <div class="text-sm font-semibold text-white">Payroll</div>
                                    <div class="text-xs text-white/60">Runs, structures</div>
                                </div>
                                <div class="text-xs font-semibold text-white/70 group-hover:text-white">Open</div>
                            </Link>
                        </div>
                    </div>
                </div>

                <section id="modules" class="mt-16">
                    <div class="flex items-end justify-between gap-6">
                        <div>
                            <h2 class="text-2xl font-semibold text-white">Modules</h2>
                            <p class="mt-2 text-sm text-white/70">
                                Start with the core areas and expand as your business grows.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <Link
                            :href="$page.props.auth.user ? route('customers.index') : route('login')"
                            class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <div class="text-sm font-semibold text-white">Sales</div>
                            <div class="mt-1 text-xs text-white/60">Customers, invoices</div>
                        </Link>

                        <Link
                            :href="$page.props.auth.user ? route('employees.index') : route('login')"
                            class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <div class="text-sm font-semibold text-white">Human Resources</div>
                            <div class="mt-1 text-xs text-white/60">Employees, leave, attendance</div>
                        </Link>

                        <Link
                            :href="$page.props.auth.user ? route('payroll-structures.index') : route('login')"
                            class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <div class="text-sm font-semibold text-white">Payroll</div>
                            <div class="mt-1 text-xs text-white/60">Structures, runs</div>
                        </Link>

                        <Link
                            :href="$page.props.auth.user ? route('admin.roles.index') : route('login')"
                            class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <div class="text-sm font-semibold text-white">Administration</div>
                            <div class="mt-1 text-xs text-white/60">Roles, permissions, user roles</div>
                        </Link>

                        <Link
                            :href="$page.props.auth.user ? route('mfa.settings') : route('login')"
                            class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10 transition hover:bg-white/10"
                        >
                            <div class="text-sm font-semibold text-white">Security</div>
                            <div class="mt-1 text-xs text-white/60">MFA settings</div>
                        </Link>

                        <div class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-semibold text-white">Inventory</div>
                                    <div class="mt-1 text-xs text-white/60">Products, warehouses</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="mt-16 border-t border-white/10 py-10 text-xs text-white/60">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})</div>
                    <div class="text-white/50"> {{ new Date().getFullYear() }} ERP Portal</div>
                </div>
            </footer>
        </div>
    </div>
</template>
