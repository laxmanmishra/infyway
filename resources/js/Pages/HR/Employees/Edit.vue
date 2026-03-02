<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employee: Object,
    departments: Array,
});

const form = useForm({
    department_id: props.employee.department_id ?? null,
    employee_code: props.employee.employee_code || '',
    first_name: props.employee.first_name,
    last_name: props.employee.last_name || '',
    email: props.employee.email || '',
    phone: props.employee.phone || '',
    job_title: props.employee.job_title || '',
    join_date: props.employee.join_date_label || '',
    professional_tax_state: props.employee.professional_tax_state || '',
    title: props.employee.title || '',
    annual_ctc: props.employee.annual_ctc ?? null,
    pan: props.employee.pan || '',
    provident_fund: props.employee.provident_fund ?? true,
    pf_uan: props.employee.pf_uan || '',
    esic_number: props.employee.esic_number || '',
    taxable_salary_current_fy_outside: props.employee.taxable_salary_current_fy_outside ?? null,
    exemptions_current_fy: props.employee.exemptions_current_fy ?? null,
    tds_deducted_current_fy: props.employee.tds_deducted_current_fy ?? null,
    past_taxable_salary: props.employee.past_taxable_salary ?? null,
    past_tds: props.employee.past_tds ?? null,
    gender: props.employee.gender || '',
    date_of_birth: props.employee.date_of_birth_label || '',
    bank_account_number: props.employee.bank_account_number || '',
    bank_ifsc_code: props.employee.bank_ifsc_code || '',
    status: props.employee.status,
});

const deleteForm = useForm({});

function submit() {
    form.put(route('employees.update', props.employee.id));
}

function destroyEmployee() {
    deleteForm.delete(route('employees.destroy', props.employee.id));
}
</script>

<template>
    <Head title="Edit Employee" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Employee</h2>
                <Link :href="route('employees.show', employee.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-gray-700">First Name</label>
                                <input v-model="form.first_name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Last Name</label>
                                <input v-model="form.last_name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Employee Code</label>
                                <input v-model="form.employee_code" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.employee_code" class="mt-1 text-sm text-red-600">{{ form.errors.employee_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Department</label>
                                <select v-model="form.department_id" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="null">Unassigned</option>
                                    <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                                </select>
                                <div v-if="form.errors.department_id" class="mt-1 text-sm text-red-600">{{ form.errors.department_id }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Email</label>
                                <input v-model="form.email" type="email" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Phone</label>
                                <input v-model="form.phone" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Job Title</label>
                                <input v-model="form.job_title" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.job_title" class="mt-1 text-sm text-red-600">{{ form.errors.job_title }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Join Date</label>
                                <input v-model="form.join_date" placeholder="DD/MM/YYYY" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.join_date" class="mt-1 text-sm text-red-600">{{ form.errors.join_date }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Professional Tax Location (State)</label>
                                <input v-model="form.professional_tax_state" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.professional_tax_state" class="mt-1 text-sm text-red-600">{{ form.errors.professional_tax_state }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Title</label>
                                <input v-model="form.title" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Annual CTC</label>
                                <input v-model="form.annual_ctc" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.annual_ctc" class="mt-1 text-sm text-red-600">{{ form.errors.annual_ctc }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">PAN</label>
                                <input v-model="form.pan" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.pan" class="mt-1 text-sm text-red-600">{{ form.errors.pan }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Provident Fund? (Y/N)</label>
                                <select v-model="form.provident_fund" class="mt-1 w-full rounded border-gray-300">
                                    <option :value="true">Y</option>
                                    <option :value="false">N</option>
                                </select>
                                <div v-if="form.errors.provident_fund" class="mt-1 text-sm text-red-600">{{ form.errors.provident_fund }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">PF UAN</label>
                                <input v-model="form.pf_uan" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.pf_uan" class="mt-1 text-sm text-red-600">{{ form.errors.pf_uan }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">ESIC Number</label>
                                <input v-model="form.esic_number" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.esic_number" class="mt-1 text-sm text-red-600">{{ form.errors.esic_number }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Taxable salary paid in current F.Y. till now (outside XPayroll)</label>
                                <input v-model="form.taxable_salary_current_fy_outside" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.taxable_salary_current_fy_outside" class="mt-1 text-sm text-red-600">{{ form.errors.taxable_salary_current_fy_outside }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Exemptions in current F.Y. till now</label>
                                <input v-model="form.exemptions_current_fy" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.exemptions_current_fy" class="mt-1 text-sm text-red-600">{{ form.errors.exemptions_current_fy }}</div>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-sm font-medium text-gray-700">TDS deducted in current F.Y. till now</label>
                                <input v-model="form.tds_deducted_current_fy" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.tds_deducted_current_fy" class="mt-1 text-sm text-red-600">{{ form.errors.tds_deducted_current_fy }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Past Taxable Salary</label>
                                <input v-model="form.past_taxable_salary" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.past_taxable_salary" class="mt-1 text-sm text-red-600">{{ form.errors.past_taxable_salary }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Past TDS</label>
                                <input v-model="form.past_tds" type="number" step="0.01" min="0" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.past_tds" class="mt-1 text-sm text-red-600">{{ form.errors.past_tds }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Gender (M/F/Other)</label>
                                <select v-model="form.gender" class="mt-1 w-full rounded border-gray-300">
                                    <option value="">Select</option>
                                    <option value="M">M</option>
                                    <option value="F">F</option>
                                    <option value="Other">Other</option>
                                </select>
                                <div v-if="form.errors.gender" class="mt-1 text-sm text-red-600">{{ form.errors.gender }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Date of Birth</label>
                                <input v-model="form.date_of_birth" placeholder="DD/MM/YYYY" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.date_of_birth" class="mt-1 text-sm text-red-600">{{ form.errors.date_of_birth }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Bank Account Number</label>
                                <input v-model="form.bank_account_number" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.bank_account_number" class="mt-1 text-sm text-red-600">{{ form.errors.bank_account_number }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Bank IFSC Code</label>
                                <input v-model="form.bank_ifsc_code" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.bank_ifsc_code" class="mt-1 text-sm text-red-600">{{ form.errors.bank_ifsc_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Status</label>
                                <select v-model="form.status" class="mt-1 w-full rounded border-gray-300">
                                    <option value="active">active</option>
                                    <option value="inactive">inactive</option>
                                    <option value="terminated">terminated</option>
                                </select>
                                <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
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
                                @click="destroyEmployee"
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
