<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    tenant: Object,
    settings: Object,
});

const form = useForm({
    timezone: props.tenant.timezone || 'UTC',
    default_currency_code: props.tenant.default_currency_code || 'INR',
    date_format: props.settings.date_format || 'd-m-Y',
    logo: null,
});

function submit() {
    form.post(route('admin.tenant-settings.update'), {
        forceFormData: true,
    });
}
</script>

<template>
    <Head title="Tenant Settings" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Tenant Settings</h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <div class="text-sm font-semibold text-gray-700">Company Logo</div>
                                <div class="mt-2 flex items-center gap-4">
                                    <div class="h-14 w-14 overflow-hidden rounded-lg border bg-white">
                                        <img
                                            v-if="$page.props.tenantSettings?.logo_url"
                                            :src="$page.props.tenantSettings.logo_url"
                                            alt="Logo"
                                            class="h-full w-full object-contain"
                                        />
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" accept="image/*" @change="(e) => (form.logo = e.target.files?.[0] || null)" />
                                        <div v-if="form.errors.logo" class="mt-1 text-sm text-red-600">{{ form.errors.logo }}</div>
                                        <div class="mt-1 text-xs text-gray-500">PNG/JPG up to 2MB.</div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Timezone</label>
                                <select v-model="form.timezone" class="mt-1 w-full rounded border-gray-300">
                                    <option value="Asia/Kolkata">Asia/Kolkata</option>
                                    <option value="Asia/Dubai">Asia/Dubai</option>
                                    <option value="UTC">UTC</option>
                                </select>
                                <div v-if="form.errors.timezone" class="mt-1 text-sm text-red-600">{{ form.errors.timezone }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Currency</label>
                                <select v-model="form.default_currency_code" class="mt-1 w-full rounded border-gray-300">
                                    <option value="INR">INR</option>
                                    <option value="AED">AED</option>
                                </select>
                                <div v-if="form.errors.default_currency_code" class="mt-1 text-sm text-red-600">{{ form.errors.default_currency_code }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Date Format</label>
                                <select v-model="form.date_format" class="mt-1 w-full rounded border-gray-300">
                                    <option value="d-m-Y">dd-mm-yyyy</option>
                                    <option value="Y-m-d">yyyy-mm-dd</option>
                                    <option value="d/m/Y">dd/mm/yyyy</option>
                                    <option value="m/d/Y">mm/dd/yyyy</option>
                                </select>
                                <div v-if="form.errors.date_format" class="mt-1 text-sm text-red-600">{{ form.errors.date_format }}</div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                            >
                                Save
                            </button>
                            <div v-if="form.recentlySuccessful" class="text-sm text-green-700">Saved.</div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
