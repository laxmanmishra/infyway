<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    users: Object,
    roles: Array,
});

function roleIdsFor(user) {
    if (!user.roles) return [];
    return user.roles.map(r => r.id);
}

function submit(userId, selectedRoleIds) {
    const form = useForm({
        roles: selectedRoleIds,
    });

    form.put(route('admin.users.roles.update', userId), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Users</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-sm font-semibold text-gray-700">
                                        <th class="px-3 py-2">Name</th>
                                        <th class="px-3 py-2">Email</th>
                                        <th class="px-3 py-2">Roles</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="u in users.data" :key="u.id" class="text-sm">
                                        <td class="px-3 py-2 font-medium">{{ u.name }}</td>
                                        <td class="px-3 py-2">{{ u.email }}</td>
                                        <td class="px-3 py-2">
                                            <select
                                                multiple
                                                class="w-full rounded border-gray-300"
                                                :value="roleIdsFor(u)"
                                                @change="(e) => submit(u.id, Array.from(e.target.selectedOptions).map(o => Number(o.value)))"
                                            >
                                                <option v-for="r in roles" :key="r.id" :value="r.id">{{ r.name }}</option>
                                            </select>
                                        </td>
                                        <td class="px-3 py-2 text-right text-xs text-gray-500">
                                            Changes save immediately
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                            <div>
                                Showing {{ users.from || 0 }} to {{ users.to || 0 }} of {{ users.total }}
                            </div>
                            <div class="flex gap-2">
                                <a
                                    v-if="users.prev_page_url"
                                    :href="users.prev_page_url"
                                    class="rounded border px-3 py-1 hover:bg-gray-50"
                                >
                                    Prev
                                </a>
                                <a
                                    v-if="users.next_page_url"
                                    :href="users.next_page_url"
                                    class="rounded border px-3 py-1 hover:bg-gray-50"
                                >
                                    Next
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
