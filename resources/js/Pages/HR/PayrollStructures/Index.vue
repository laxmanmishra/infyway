<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    structures: Object,
});
</script>

<template>
    <Head title="Payroll Structures" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Payroll Structures</h2>
                <Link
                    :href="route('payroll-structures.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Structure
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
                                        <th class="px-3 py-2">Name</th>
                                        <th class="px-3 py-2">Code</th>
                                        <th class="px-3 py-2">Currency</th>
                                        <th class="px-3 py-2">Active</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="s in structures.data" :key="s.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ s.name }}</td>
                                        <td class="px-3 py-2">{{ s.code || '-' }}</td>
                                        <td class="px-3 py-2">{{ s.currency_code }}</td>
                                        <td class="px-3 py-2">{{ s.is_active ? 'Yes' : 'No' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('payroll-structures.show', s.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ structures.from || 0 }} to {{ structures.to || 0 }} of {{ structures.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="structures.prev_page_url" :href="structures.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="structures.next_page_url" :href="structures.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
