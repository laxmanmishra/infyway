<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    run: Object,
    structures: Array,
    employees: Array,
});

const form = useForm({
    payroll_structure_id: props.run.payroll_structure_id ?? null,
    period_start: props.run.period_start,
    period_end: props.run.period_end,
    run_date: props.run.run_date,
    currency_code: props.run.currency_code,
    status: props.run.status,
    items: (props.run.items || []).map((i) => ({
        employee_id: i.employee_id,
        gross: i.gross,
        deductions: i.deductions,
    })),
});

if (!form.items.length) {
    form.items = [{ employee_id: props.employees?.[0]?.id || null, gross: 0, deductions: 0 }];
}

const deleteForm = useForm({});

function addItem() {
    form.items.push({ employee_id: props.employees?.[0]?.id || null, gross: 0, deductions: 0 });
}

function removeItem(idx) {
    if (form.items.length <= 1) return;
    form.items.splice(idx, 1);
}

function submit() {
    form.put(route('payroll-runs.update', props.run.id));
}

function destroyRun() {
    deleteForm.delete(route('payroll-runs.destroy', props.run.id));
}
</script>

<template>
    <Head title="Edit Payroll Run" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Payroll Run</h2>
                <Link :href="route('payroll-runs.show', run.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Structure</label>
                                <select v-model="form.payroll_structure_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null">None</option>
                                    <option v-for="s in structures" :key="s.id" :value="s.id">{{ s.name }}</option>
                                </select>
                                <div v-if="form.errors.payroll_structure_id" class="mt-1 text-sm text-red-600">{{ form.errors.payroll_structure_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Currency</label>
                                <input v-model="form.currency_code" maxlength="3" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="form.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="draft">draft</option>
                                    <option value="posted">posted</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Period Start</label>
                                <input v-model="form.period_start" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.period_start" class="mt-1 text-sm text-red-600">{{ form.errors.period_start }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Period End</label>
                                <input v-model="form.period_end" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.period_end" class="mt-1 text-sm text-red-600">{{ form.errors.period_end }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Run Date</label>
                                <input v-model="form.run_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.run_date" class="mt-1 text-sm text-red-600">{{ form.errors.run_date }}</div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-gray-700">Items</h3>
                                <button type="button" class="rounded border px-3 py-1 text-sm hover:bg-gray-50" @click="addItem">
                                    Add item
                                </button>
                            </div>

                            <div class="mt-3 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr class="text-left text-sm font-semibold text-gray-700">
                                            <th class="px-3 py-2">Employee</th>
                                            <th class="px-3 py-2">Gross</th>
                                            <th class="px-3 py-2">Deductions</th>
                                            <th class="px-3 py-2">Net</th>
                                            <th class="px-3 py-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr v-for="(item, idx) in form.items" :key="idx" class="text-sm">
                                            <td class="px-3 py-2">
                                                <select v-model="item.employee_id" class="w-72 rounded border-gray-300">
                                                    <option v-for="e in employees" :key="e.id" :value="e.id">
                                                        {{ e.first_name }}{{ e.last_name ? ' ' + e.last_name : '' }}
                                                    </option>
                                                </select>
                                                <div v-if="form.errors[`items.${idx}.employee_id`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`items.${idx}.employee_id`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input v-model="item.gross" type="number" step="0.01" min="0" class="w-40 rounded border-gray-300" />
                                                <div v-if="form.errors[`items.${idx}.gross`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`items.${idx}.gross`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input v-model="item.deductions" type="number" step="0.01" min="0" class="w-40 rounded border-gray-300" />
                                                <div v-if="form.errors[`items.${idx}.deductions`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`items.${idx}.deductions`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                {{ (Number(item.gross || 0) - Number(item.deductions || 0)).toFixed(2) }}
                                            </td>
                                            <td class="px-3 py-2 text-right">
                                                <button type="button" class="text-sm text-red-600 hover:text-red-800" @click="removeItem(idx)">
                                                    Remove
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                                >
                                    Save
                                </button>
                                <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                            </div>

                            <button
                                type="button"
                                @click="destroyRun"
                                :disabled="deleteForm.processing"
                                class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Delete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
