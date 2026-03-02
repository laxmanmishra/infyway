<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    invoice: Object,
    vendors: Array,
    taxCodes: Array,
    defaultCurrencyCode: String,
});

const form = useForm({
    vendor_id: props.invoice.vendor_id,
    invoice_date: props.invoice.invoice_date,
    due_date: props.invoice.due_date,
    currency_code: props.invoice.currency_code || props.defaultCurrencyCode || 'INR',
    fx_rate: props.invoice.fx_rate,
    status: props.invoice.status,
    lines: (props.invoice.lines || []).map((l) => ({
        description: l.description,
        qty: l.qty,
        unit_price: l.unit_price,
        tax_code_id: l.tax_code_id,
    })),
});

const deleteForm = useForm({});

function addLine() {
    form.lines.push({ description: '', qty: 1, unit_price: 0, tax_code_id: null });
}

function removeLine(idx) {
    if (form.lines.length <= 1) return;
    form.lines.splice(idx, 1);
}

function submit() {
    form.put(route('purchase-invoices.update', props.invoice.id));
}

function destroyInvoice() {
    deleteForm.delete(route('purchase-invoices.destroy', props.invoice.id));
}
</script>

<template>
    <Head title="Edit Purchase Invoice" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Purchase Invoice</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('purchase-invoices.show', invoice.id)" class="text-sm text-gray-600 hover:text-gray-900">View</Link>
                    <Link :href="route('purchase-invoices.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Vendor</label>
                                <select v-model="form.vendor_id" class="mt-1 w-full rounded border-gray-300">
                                    <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.name }}</option>
                                </select>
                                <div v-if="form.errors.vendor_id" class="mt-1 text-sm text-red-600">{{ form.errors.vendor_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Invoice Date</label>
                                <input v-model="form.invoice_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.invoice_date" class="mt-1 text-sm text-red-600">{{ form.errors.invoice_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Due Date</label>
                                <input v-model="form.due_date" type="date" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.due_date" class="mt-1 text-sm text-red-600">{{ form.errors.due_date }}</div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Currency</label>
                                    <input v-model="form.currency_code" class="mt-1 w-full rounded border-gray-300" maxlength="3" />
                                    <div v-if="form.errors.currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.currency_code }}</div>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">FX Rate</label>
                                    <input v-model="form.fx_rate" type="number" step="0.00000001" class="mt-1 w-full rounded border-gray-300" />
                                    <div v-if="form.errors.fx_rate" class="mt-1 text-sm text-red-600">{{ form.errors.fx_rate }}</div>
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="form.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="draft">draft</option>
                                    <option value="issued">issued</option>
                                    <option value="paid">paid</option>
                                    <option value="void">void</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-gray-700">Lines</h3>
                                <button type="button" class="rounded border px-3 py-1 text-sm hover:bg-gray-50" @click="addLine">Add line</button>
                            </div>

                            <div class="mt-3 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr class="text-left text-sm font-semibold text-gray-700">
                                            <th class="px-3 py-2">Description</th>
                                            <th class="px-3 py-2">Qty</th>
                                            <th class="px-3 py-2">Unit Price</th>
                                            <th class="px-3 py-2">Tax</th>
                                            <th class="px-3 py-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        <tr v-for="(line, idx) in form.lines" :key="idx" class="text-sm">
                                            <td class="px-3 py-2">
                                                <input v-model="line.description" class="w-full rounded border-gray-300" />
                                                <div v-if="form.errors[`lines.${idx}.description`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`lines.${idx}.description`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input v-model="line.qty" type="number" step="0.0001" class="w-28 rounded border-gray-300" />
                                                <div v-if="form.errors[`lines.${idx}.qty`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`lines.${idx}.qty`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input v-model="line.unit_price" type="number" step="0.01" class="w-32 rounded border-gray-300" />
                                                <div v-if="form.errors[`lines.${idx}.unit_price`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`lines.${idx}.unit_price`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <select v-model="line.tax_code_id" class="w-56 rounded border-gray-300">
                                                    <option :value="null">No tax</option>
                                                    <option v-for="t in taxCodes" :key="t.id" :value="t.id">
                                                        {{ t.code }} ({{ t.rate }}%)
                                                    </option>
                                                </select>
                                                <div v-if="form.errors[`lines.${idx}.tax_code_id`]" class="mt-1 text-xs text-red-600">
                                                    {{ form.errors[`lines.${idx}.tax_code_id`] }}
                                                </div>
                                            </td>
                                            <td class="px-3 py-2 text-right">
                                                <button type="button" class="text-sm text-red-600 hover:text-red-800" @click="removeLine(idx)">Remove</button>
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
                                @click="destroyInvoice"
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
