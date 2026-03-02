<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    runs: Object,
});
</script>

<template>
    <Head title="Payroll Runs" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Payroll Runs</h2>
                <Link
                    :href="route('payroll-runs.create')"
                    class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                >
                    New Run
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
                                        <th class="px-3 py-2">Run Date</th>
                                        <th class="px-3 py-2">Period</th>
                                        <th class="px-3 py-2">Structure</th>
                                        <th class="px-3 py-2">Net Total</th>
                                        <th class="px-3 py-2">Status</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="r in runs.data" :key="r.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ r.run_code || r.id }}</td>
                                        <td class="px-3 py-2">{{ r.run_date_label || r.run_date }}</td>
                                        <td class="px-3 py-2">{{ r.period_start_label || r.period_start }} - {{ r.period_end_label || r.period_end }}</td>
                                        <td class="px-3 py-2">{{ r.payroll_structure?.name || '-' }}</td>
                                        <td class="px-3 py-2">{{ r.net_total_label || `${r.currency_code} ${r.net_total}` }}</td>
                                        <td class="px-3 py-2">{{ r.status }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('payroll-runs.show', r.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ runs.from || 0 }} to {{ runs.to || 0 }} of {{ runs.total }}
                            </div>
                            <div class="flex gap-2">
                                <Link v-if="runs.prev_page_url" :href="runs.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="runs.next_page_url" :href="runs.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
