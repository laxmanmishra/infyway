<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    run: Object,
});
</script>

<template>
    <Head title="Payroll Run" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Payroll Run</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('payroll-runs.edit', run.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('payroll-runs.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <div class="text-sm text-gray-600">Code</div>
                                <div class="font-medium">{{ run.run_code || run.id }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Run Date</div>
                                <div class="font-medium">{{ run.run_date_label || run.run_date }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Status</div>
                                <div class="font-medium">{{ run.status }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Period</div>
                                <div class="font-medium">{{ run.period_start_label || run.period_start }} - {{ run.period_end_label || run.period_end }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Structure</div>
                                <div class="font-medium">{{ run.payroll_structure?.name || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Currency</div>
                                <div class="font-medium">{{ run.currency_code }}</div>
                            </div>
                        </div>

                        <div class="mt-6 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Employee</th>
                                        <th class="px-3 py-2">Gross</th>
                                        <th class="px-3 py-2">Deductions</th>
                                        <th class="px-3 py-2">Net</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="i in run.items" :key="i.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">
                                            {{ i.employee?.first_name }}{{ i.employee?.last_name ? ' ' + i.employee.last_name : '' }}
                                        </td>
                                        <td class="px-3 py-2">{{ i.gross_label || `${run.currency_code} ${i.gross}` }}</td>
                                        <td class="px-3 py-2">{{ i.deductions_label || `${run.currency_code} ${i.deductions}` }}</td>
                                        <td class="px-3 py-2">{{ i.net_label || `${run.currency_code} ${i.net}` }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <div class="w-full max-w-sm space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Gross Total</span>
                                    <span class="font-medium">{{ run.gross_total_label || `${run.currency_code} ${run.gross_total}` }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Deductions</span>
                                    <span class="font-medium">{{ run.deductions_total_label || `${run.currency_code} ${run.deductions_total}` }}</span>
                                </div>
                                <div class="flex justify-between border-t pt-2">
                                    <span class="text-gray-900 font-semibold">Net Total</span>
                                    <span class="text-gray-900 font-semibold">{{ run.net_total_label || `${run.currency_code} ${run.net_total}` }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
