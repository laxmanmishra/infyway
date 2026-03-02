<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    projects: Object,
});
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Projects</h2>
                <Link
                    :href="route('projects.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Project
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Code</th>
                                        <th class="px-3 py-2">Name</th>
                                        <th class="px-3 py-2">Customer</th>
                                        <th class="px-3 py-2">Dates</th>
                                        <th class="px-3 py-2">Budget</th>
                                        <th class="px-3 py-2">Status</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="p in projects.data" :key="p.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ p.code || '-' }}</td>
                                        <td class="px-3 py-2">{{ p.name }}</td>
                                        <td class="px-3 py-2">{{ p.customer?.name || '-' }}</td>
                                        <td class="px-3 py-2">
                                            {{ p.start_date_label || p.start_date || '-' }}
                                            <span class="text-gray-400">→</span>
                                            {{ p.end_date_label || p.end_date || '-' }}
                                        </td>
                                        <td class="px-3 py-2">{{ p.budget_amount_label || `${p.currency_code || ''} ${p.budget_amount}` }}</td>
                                        <td class="px-3 py-2">{{ p.status }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('projects.show', p.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ projects.from || 0 }} to {{ projects.to || 0 }} of {{ projects.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link
                                    v-if="projects.prev_page_url"
                                    :href="projects.prev_page_url"
                                    class="rounded border px-3 py-1 hover:bg-gray-50"
                                >
                                    Prev
                                </Link>
                                <Link
                                    v-if="projects.next_page_url"
                                    :href="projects.next_page_url"
                                    class="rounded border px-3 py-1 hover:bg-gray-50"
                                >
                                    Next
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
