<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const sidebarOpen = ref(false);

const page = usePage();

const showEssSection = computed(() => !!page.props.auth?.is_employee);

const hasEssTimesheets = computed(() => route().has('ess.timesheets.index'));
const hasEssLeave = computed(() => route().has('ess.leave.index'));

const navigation = computed(() => [
    {
        title: 'Main',
        items: [
            {
                label: 'Dashboard',
                href: route('dashboard'),
                active: route().current('dashboard'),
            },
        ],
    },
    {
        title: 'Sales',
        items: [
            {
                label: 'Customers',
                href: route('customers.index'),
                active: route().current('customers.*'),
            },
            {
                label: 'Invoices',
                href: route('invoices.index'),
                active: route().current('invoices.*'),
            },
        ],
    },
    {
        title: 'Purchases',
        items: [
            {
                label: 'Vendors',
                href: route('vendors.index'),
                active: route().current('vendors.*'),
            },
            {
                label: 'Purchase Invoices',
                href: route('purchase-invoices.index'),
                active: route().current('purchase-invoices.*'),
            },
        ],
    },
    {
        title: 'Inventory',
        items: [
            {
                label: 'Products',
                href: route('products.index'),
                active: route().current('products.*'),
            },
            {
                label: 'Warehouses',
                href: route('warehouses.index'),
                active: route().current('warehouses.*'),
            },
        ],
    },
    {
        title: 'Projects',
        items: [
            {
                label: 'Projects',
                href: route('projects.index'),
                active: route().current('projects.*'),
            },
        ],
    },
    {
        title: 'HR',
        items: [
            {
                label: 'Departments',
                href: route('departments.index'),
                active: route().current('departments.*'),
            },
            {
                label: 'Employees',
                href: route('employees.index'),
                active: route().current('employees.*'),
            },
            {
                label: 'Leave Types',
                href: route('leave-types.index'),
                active: route().current('leave-types.*'),
            },
            {
                label: 'Leave Requests',
                href: route('leave-requests.index'),
                active: route().current('leave-requests.*'),
            },
            {
                label: 'Attendance',
                href: route('attendance-records.index'),
                active: route().current('attendance-records.*'),
            },
        ],
    },
    {
        title: 'Payroll',
        items: [
            {
                label: 'Structures',
                href: route('payroll-structures.index'),
                active: route().current('payroll-structures.*'),
            },
            {
                label: 'Runs',
                href: route('payroll-runs.index'),
                active: route().current('payroll-runs.*'),
            },
        ],
    },
    {
        title: 'Employee Self Service',
        items: showEssSection.value
            ? [
                  ...(hasEssTimesheets.value
                      ? [
                            {
                                label: 'My Timesheet',
                                href: route('ess.timesheets.index'),
                                active: route().current('ess.timesheets.*'),
                            },
                        ]
                      : []),
                  ...(hasEssLeave.value
                      ? [
                            {
                                label: 'My Leave',
                                href: route('ess.leave.index'),
                                active: route().current('ess.leave.*'),
                            },
                        ]
                      : []),
              ]
            : [],
    },
    {
        title: 'Admin',
        items: [
            {
                label: 'Roles',
                href: route('admin.roles.index'),
                active: route().current('admin.roles.*'),
            },
            {
                label: 'Users',
                href: route('admin.users.index'),
                active: route().current('admin.users.*'),
            },
            {
                label: 'Tenant Settings',
                href: route('admin.tenant-settings.edit'),
                active: route().current('admin.tenant-settings.*'),
            },
            {
                label: 'MFA Settings',
                href: route('mfa.settings'),
                active: route().current('mfa.*'),
            },
        ],
    },
].filter((section) => (section.items?.length ?? 0) > 0));

function navItemClass(isActive) {
    return isActive
        ? 'group flex items-center gap-3 rounded-lg bg-sky-500/15 px-3 py-2 text-sm font-semibold text-sky-200 ring-1 ring-sky-500/20'
        : 'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-200/80 hover:bg-white/5 hover:text-white';
}
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <div
            v-show="sidebarOpen"
            class="fixed inset-0 z-40 bg-slate-950/60 lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <aside
            class="fixed inset-y-0 start-0 z-50 flex w-72 flex-col border-e border-white/10 bg-slate-950 text-white transition-transform lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="flex h-14 items-center justify-between px-4">
                <Link :href="route('dashboard')" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/10">
                        <ApplicationLogo class="h-6 w-6 fill-current text-white" />
                    </div>
                    <div>
                        <div class="text-sm font-semibold tracking-wide">ERP Portal</div>
                        <div class="text-[11px] text-white/60">Enterprise Suite</div>
                    </div>
                </Link>

                <button
                    class="rounded-lg p-2 text-white/70 hover:bg-white/5 hover:text-white lg:hidden"
                    @click="sidebarOpen = false"
                    type="button"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                        <path
                            fill-rule="evenodd"
                            d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </button>
            </div>

            <div v-if="$page.props.tenant" class="px-4 pb-3">
                <div class="rounded-xl bg-white/5 px-3 py-2 text-xs text-white/70 ring-1 ring-white/10">
                    <div class="text-[11px] font-semibold text-white/80">Tenant</div>
                    <div class="mt-1 truncate text-sm font-semibold text-white">{{ $page.props.tenant.name }}</div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 pb-4">
                <div v-for="section in navigation" :key="section.title" class="mt-4">
                    <div class="px-3 text-[11px] font-semibold uppercase tracking-wider text-white/40">
                        {{ section.title }}
                    </div>
                    <div class="mt-2 space-y-1">
                        <Link
                            v-for="item in section.items"
                            :key="item.label"
                            :href="item.href"
                            :class="navItemClass(item.active)"
                        >
                            <span class="h-2 w-2 rounded-full" :class="item.active ? 'bg-sky-300' : 'bg-white/20'"></span>
                            <span class="truncate">{{ item.label }}</span>
                        </Link>
                    </div>
                </div>
            </nav>
        </aside>

        <div class="lg:ps-72">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
                <div class="flex h-14 items-center justify-between gap-3 px-4 sm:px-6">
                    <div class="flex items-center gap-3">
                        <button
                            class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 lg:hidden"
                            @click="sidebarOpen = true"
                            type="button"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path
                                    fill-rule="evenodd"
                                    d="M3 6.75A.75.75 0 0 1 3.75 6h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6.75Zm0 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Zm0 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>

                        <div class="hidden md:block text-sm font-semibold text-slate-900">
                            ERP Portal
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden lg:flex lg:w-96">
                            <div class="relative w-full">
                                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10.5 3.75a6.75 6.75 0 1 0 3.633 12.443l4.087 4.087a.75.75 0 0 0 1.06-1.06l-4.087-4.087A6.75 6.75 0 0 0 10.5 3.75Zm-5.25 6.75a5.25 5.25 0 1 1 10.5 0 5.25 5.25 0 0 1-10.5 0Z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 ps-10 pe-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-400 focus:ring-sky-400"
                                    placeholder="Search (coming soon)"
                                    disabled
                                />
                            </div>
                        </div>

                        <div class="relative">
                            <Dropdown align="right" width="48" contentClasses="py-1 bg-white">
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                                    >
                                        <span class="max-w-[10rem] truncate">{{ $page.props.auth.user.name }}</span>
                                        <svg
                                            class="h-4 w-4 text-slate-500"
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-3">
                                        <div class="text-xs font-semibold text-slate-500">Signed in as</div>
                                        <div class="mt-1 truncate text-sm font-semibold text-slate-900">{{ $page.props.auth.user.email }}</div>
                                    </div>
                                    <div class="border-t border-slate-100"></div>
                                    <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                                    <DropdownLink :href="route('mfa.settings')">MFA Settings</DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>
            </header>

            <div class="px-4 py-6 sm:px-6">
                <div v-if="$slots.header" class="mb-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="text-xl font-semibold text-slate-900">
                                <slot name="header" />
                            </div>
                        </div>
                    </div>
                </div>

                <slot />
            </div>
        </div>
    </div>
</template>
