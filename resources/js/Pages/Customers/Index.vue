<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    customers: Object,
});
</script>

<template>
    <Head title="Customers" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Customers</h2>
                <Link
                    :href="route('customers.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Customer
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
                                        <th class="px-3 py-2">Email</th>
                                        <th class="px-3 py-2">Phone</th>
                                        <th class="px-3 py-2">Currency</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="c in customers.data" :key="c.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ c.name }}</td>
                                        <td class="px-3 py-2">{{ c.email || '-' }}</td>
                                        <td class="px-3 py-2">{{ c.phone || '-' }}</td>
                                        <td class="px-3 py-2">{{ c.currency_code || '-' }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link
                                                :href="route('customers.show', c.id)"
                                                class="text-indigo-600 hover:text-indigo-900"
                                            >
                                                View
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ customers.from || 0 }} to {{ customers.to || 0 }} of {{ customers.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link
                                    v-if="customers.prev_page_url"
                                    :href="customers.prev_page_url"
                                    class="rounded border px-3 py-1 hover:bg-gray-50"
                                >
                                    Prev
                                </Link>
                                <Link
                                    v-if="customers.next_page_url"
                                    :href="customers.next_page_url"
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
