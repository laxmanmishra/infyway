<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    invoices: Object,
    vendorId: [String, Number, null],
});
</script>

<template>
    <Head title="Purchase Invoices" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Purchase Invoices</h2>
                <div class="flex items-center gap-2">
                    <a
                        :href="route('purchase-invoices.export.csv', vendorId ? { vendor_id: vendorId } : {})"
                        class="inline-flex items-center rounded-md border px-3 py-2 text-sm font-medium hover:bg-gray-50"
                    >
                        Export CSV
                    </a>
                    <Link
                        :href="route('purchase-invoices.create', vendorId ? { vendor_id: vendorId } : {})"
                        class="inline-flex items-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700"
                    >
                        New Bill
                    </Link>
                </div>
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
                                        <th class="px-3 py-2">Number</th>
                                        <th class="px-3 py-2">Date</th>
                                        <th class="px-3 py-2">Vendor</th>
                                        <th class="px-3 py-2">Total</th>
                                        <th class="px-3 py-2">Status</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="inv in invoices.data" :key="inv.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ inv.invoice_number }}</td>
                                        <td class="px-3 py-2">{{ inv.invoice_date_label || inv.invoice_date }}</td>
                                        <td class="px-3 py-2">{{ inv.vendor?.name }}</td>
                                        <td class="px-3 py-2">{{ inv.grand_total_label || `${inv.currency_code} ${inv.grand_total}` }}</td>
                                        <td class="px-3 py-2">{{ inv.status }}</td>
                                        <td class="px-3 py-2 text-right">
                                            <Link :href="route('purchase-invoices.show', inv.id)" class="text-indigo-600 hover:text-indigo-900">View</Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>Showing {{ invoices.from || 0 }} to {{ invoices.to || 0 }} of {{ invoices.total }}</div>
                            <div class="flex gap-2">
                                <Link v-if="invoices.prev_page_url" :href="invoices.prev_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Prev</Link>
                                <Link v-if="invoices.next_page_url" :href="invoices.next_page_url" class="rounded border px-3 py-1 hover:bg-gray-50">Next</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
