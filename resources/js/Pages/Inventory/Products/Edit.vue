<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
});

const form = useForm({
    sku: props.product.sku || '',
    name: props.product.name,
    description: props.product.description || '',
    unit: props.product.unit || '',
    sale_price: props.product.sale_price,
    cost_price: props.product.cost_price,
    is_active: !!props.product.is_active,
});

const deleteForm = useForm({});

function submit() {
    form.put(route('products.update', props.product.id));
}

function destroyProduct() {
    deleteForm.delete(route('products.destroy', props.product.id));
}
</script>

<template>
    <Head title="Edit Product" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Product</h2>
                <Link :href="route('products.show', product.id)" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="text-sm font-medium text-gray-700">SKU</label>
                                <input v-model="form.sku" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.sku" class="mt-1 text-sm text-red-600">{{ form.errors.sku }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Name</label>
                                <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" />
                                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Description</label>
                                <textarea v-model="form.description" class="mt-1 w-full rounded border-gray-300" rows="3" />
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Unit</label>
                                <input v-model="form.unit" class="mt-1 w-full rounded border-gray-300" placeholder="e.g. pcs, kg" />
                                <div v-if="form.errors.unit" class="mt-1 text-sm text-red-600">{{ form.errors.unit }}</div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Sale Price</label>
                                    <input v-model="form.sale_price" type="number" step="0.01" class="mt-1 w-full rounded border-gray-300" />
                                    <div v-if="form.errors.sale_price" class="mt-1 text-sm text-red-600">{{ form.errors.sale_price }}</div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-700">Cost Price</label>
                                    <input v-model="form.cost_price" type="number" step="0.01" class="mt-1 w-full rounded border-gray-300" />
                                    <div v-if="form.errors.cost_price" class="mt-1 text-sm text-red-600">{{ form.errors.cost_price }}</div>
                                </div>
                            </div>

                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" v-model="form.is_active" />
                                <span>Active</span>
                            </label>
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
                                @click="destroyProduct"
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
