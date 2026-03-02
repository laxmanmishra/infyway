<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    permissions: Array,
});

const form = useForm({
    name: '',
    permissions: [],
});

function togglePermission(id) {
    const idx = form.permissions.indexOf(id);
    if (idx >= 0) form.permissions.splice(idx, 1);
    else form.permissions.push(id);
}

function submit() {
    form.post(route('admin.roles.store'));
}
</script>

<template>
    <Head title="Create Role" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Role</h2>
                <Link :href="route('admin.roles.index')" class="text-sm text-gray-600 hover:text-gray-900">Back</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <form class="p-6" @submit.prevent="submit">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Name</label>
                            <input v-model="form.name" class="mt-1 w-full rounded border-gray-300" />
                            <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                        </div>

                        <div class="mt-6">
                            <div class="text-sm font-semibold text-gray-700">Permissions</div>
                            <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <label v-for="p in permissions" :key="p.id" class="flex items-center gap-2 text-sm">
                                    <input
                                        type="checkbox"
                                        :checked="form.permissions.includes(p.id)"
                                        @change="togglePermission(p.id)"
                                    />
                                    <span>{{ p.name }}</span>
                                </label>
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
