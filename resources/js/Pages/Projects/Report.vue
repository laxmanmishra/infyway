<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
    kpis: Object,
    labels: Object,
    taskCountsByStatus: Object,
    hoursByEmployee: Array,
});

function fmtHours(h) {
    const v = Number(h || 0);
    return Number.isFinite(v) ? v.toFixed(2) : '0.00';
}
</script>

<template>
    <Head title="Project Report" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Project Report</h2>
                    <div class="mt-1 text-sm text-gray-600">
                        <span class="font-medium">{{ project.code || '—' }}</span>
                        <span class="text-gray-400">·</span>
                        <span class="font-medium">{{ project.name }}</span>
                        <span v-if="project.customer?.name" class="text-gray-400">·</span>
                        <span v-if="project.customer?.name">{{ project.customer.name }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <Link :href="route('projects.show', project.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Budget</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">{{ labels.budget_amount_label }}</div>
                        <div class="mt-1 text-xs text-slate-500">Currency: {{ project.currency_code }}</div>
                    </div>

                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cost</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">{{ labels.cost_amount_label }}</div>
                        <div class="mt-1 text-xs text-slate-500">Tracked (manual + seeded estimate)</div>
                    </div>

                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Profit</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">{{ labels.profit_amount_label }}</div>
                        <div class="mt-1 text-xs text-slate-500">Budget minus cost</div>
                    </div>

                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Billable Amount</div>
                        <div class="mt-1 text-lg font-semibold text-slate-900">{{ labels.billable_amount_label }}</div>
                        <div class="mt-1 text-xs text-slate-500">From billable time logs</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-sm font-semibold text-slate-800">Hours</div>
                        <div class="mt-3 space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Total</span>
                                <span class="font-semibold">{{ fmtHours(kpis.total_hours) }}h</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Billable</span>
                                <span class="font-semibold">{{ fmtHours(kpis.billable_hours) }}h</span>
                            </div>
                            <div class="flex items-center justify-between border-t pt-2">
                                <span class="text-slate-600">Non-billable</span>
                                <span class="font-semibold">{{ fmtHours((kpis.total_hours || 0) - (kpis.billable_hours || 0)) }}h</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-sm font-semibold text-slate-800">Task Status</div>
                        <div class="mt-3 space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">todo</span>
                                <span class="font-semibold">{{ taskCountsByStatus?.todo || 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">in_progress</span>
                                <span class="font-semibold">{{ taskCountsByStatus?.in_progress || 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between border-t pt-2">
                                <span class="text-slate-600">done</span>
                                <span class="font-semibold">{{ taskCountsByStatus?.done || 0 }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="text-sm font-semibold text-slate-800">Estimates</div>
                        <div class="mt-3 space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Estimated Hours</span>
                                <span class="font-semibold">{{ fmtHours(kpis.estimated_hours_total) }}h</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-600">Actual Hours</span>
                                <span class="font-semibold">{{ fmtHours(kpis.actual_hours_total) }}h</span>
                            </div>
                            <div class="flex items-center justify-between border-t pt-2">
                                <span class="text-slate-600">Variance</span>
                                <span class="font-semibold">{{ fmtHours((kpis.actual_hours_total || 0) - (kpis.estimated_hours_total || 0)) }}h</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold text-slate-800">Hours by Employee</div>
                            <div class="mt-1 text-xs text-slate-500">Total and billable hours, plus billable amount</div>
                        </div>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-sm font-semibold text-gray-700">
                                    <th class="px-3 py-2">Employee</th>
                                    <th class="px-3 py-2">Total Hours</th>
                                    <th class="px-3 py-2">Billable Hours</th>
                                    <th class="px-3 py-2">Billable Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="r in hoursByEmployee" :key="r.employee_id" class="text-sm">
                                    <td class="px-3 py-2 font-medium">{{ r.employee_name }}</td>
                                    <td class="px-3 py-2">{{ fmtHours(r.total_hours) }}h</td>
                                    <td class="px-3 py-2">{{ fmtHours(r.billable_hours) }}h</td>
                                    <td class="px-3 py-2">{{ r.billable_amount_label }}</td>
                                </tr>

                                <tr v-if="!hoursByEmployee?.length" class="text-sm">
                                    <td class="px-3 py-3 text-gray-500" colspan="4">No time logs yet.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
