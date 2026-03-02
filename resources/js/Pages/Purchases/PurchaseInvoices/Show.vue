<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    invoice: Object,
});
</script>

<template>
    <Head :title="invoice.invoice_number" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Purchase Invoice</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('purchase-invoices.edit', invoice.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('purchase-invoices.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <div class="text-sm text-gray-600">Number</div>
                                <div class="font-medium">{{ invoice.invoice_number }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Status</div>
                                <div class="font-medium">{{ invoice.status }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Vendor</div>
                                <div class="font-medium">{{ invoice.vendor?.name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Date</div>
                                <div class="font-medium">{{ invoice.invoice_date_label || invoice.invoice_date }}</div>
                            </div>
                        </div>

                        <div class="mt-6 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Description</th>
                                        <th class="px-3 py-2">Qty</th>
                                        <th class="px-3 py-2">Unit Price</th>
                                        <th class="px-3 py-2">Tax</th>
                                        <th class="px-3 py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="l in invoice.lines" :key="l.id" class="text-sm">
                                        <td class="px-3 py-2">{{ l.description }}</td>
                                        <td class="px-3 py-2">{{ l.qty }}</td>
                                        <td class="px-3 py-2">{{ l.unit_price_label || `${invoice.currency_code} ${l.unit_price}` }}</td>
                                        <td class="px-3 py-2">
                                            <span v-if="l.tax_code">{{ l.tax_code.code }} ({{ l.tax_code.rate }}%)</span>
                                            <span v-else>-</span>
                                        </td>
                                        <td class="px-3 py-2 text-right">{{ l.line_total_label || `${invoice.currency_code} ${l.line_total}` }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <div class="w-full max-w-sm space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-medium">{{ invoice.subtotal_label || `${invoice.currency_code} ${invoice.subtotal}` }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax</span>
                                    <span class="font-medium">{{ invoice.tax_total_label || `${invoice.currency_code} ${invoice.tax_total}` }}</span>
                                </div>
                                <div class="flex justify-between border-t pt-2">
                                    <span class="text-gray-900 font-semibold">Grand Total</span>
                                    <span class="text-gray-900 font-semibold">{{ invoice.grand_total_label || `${invoice.currency_code} ${invoice.grand_total}` }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
