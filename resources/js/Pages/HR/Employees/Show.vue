<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    employee: Object,
});
</script>

<template>
    <Head title="Employee" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Employee</h2>
                <div class="flex items-center gap-3">
                    <Link :href="route('employees.edit', employee.id)" class="text-sm text-gray-600 hover:text-gray-900">Edit</Link>
                    <Link :href="route('employees.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div><span class="font-semibold">Name:</span> {{ employee.first_name }}{{ employee.last_name ? ' ' + employee.last_name : '' }}</div>
                            <div><span class="font-semibold">Employee ID:</span> {{ employee.employee_code || employee.id }}</div>
                            <div><span class="font-semibold">Department:</span> {{ employee.department?.name || '-' }}</div>
                            <div><span class="font-semibold">Email:</span> {{ employee.email || '-' }}</div>
                            <div><span class="font-semibold">Phone:</span> {{ employee.phone || '-' }}</div>
                            <div><span class="font-semibold">Job Title:</span> {{ employee.job_title || '-' }}</div>
                            <div><span class="font-semibold">Date of Hiring:</span> {{ employee.join_date_label || '-' }}</div>
                            <div><span class="font-semibold">Professional Tax Location (State):</span> {{ employee.professional_tax_state || '-' }}</div>
                            <div><span class="font-semibold">Title:</span> {{ employee.title || '-' }}</div>
                            <div><span class="font-semibold">Annual CTC:</span> {{ employee.annual_ctc ?? '-' }}</div>
                            <div><span class="font-semibold">PAN:</span> {{ employee.pan || '-' }}</div>
                            <div><span class="font-semibold">Provident Fund:</span> {{ employee.provident_fund ? 'Yes' : 'No' }}</div>
                            <div><span class="font-semibold">PF UAN:</span> {{ employee.pf_uan || '-' }}</div>
                            <div><span class="font-semibold">ESIC Number:</span> {{ employee.esic_number || '-' }}</div>
                            <div><span class="font-semibold">Taxable Salary Paid Outside Payroll:</span> {{ employee.taxable_salary_current_fy_outside ?? '-' }}</div>
                            <div><span class="font-semibold">Exemptions:</span> {{ employee.exemptions_current_fy ?? '-' }}</div>
                            <div><span class="font-semibold">TDS Deducted:</span> {{ employee.tds_deducted_current_fy ?? '-' }}</div>
                            <div><span class="font-semibold">Past Taxable Salary:</span> {{ employee.past_taxable_salary ?? '-' }}</div>
                            <div><span class="font-semibold">Past TDS:</span> {{ employee.past_tds ?? '-' }}</div>
                            <div><span class="font-semibold">Gender:</span> {{ employee.gender || '-' }}</div>
                            <div><span class="font-semibold">Date of Birth:</span> {{ employee.date_of_birth_label || '-' }}</div>
                            <div><span class="font-semibold">Bank Account Number:</span> {{ employee.bank_account_number || '-' }}</div>
                            <div><span class="font-semibold">Bank IFSC Code:</span> {{ employee.bank_ifsc_code || '-' }}</div>
                            <div><span class="font-semibold">Status:</span> {{ employee.status }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
