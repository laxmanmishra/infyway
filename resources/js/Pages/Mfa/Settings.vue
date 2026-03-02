<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    isEnabled: Boolean,
    qrSvg: String,
});

const enableForm = useForm({
    otp: '',
});

const disableForm = useForm({
    password: '',
});

function enable() {
    enableForm.post(route('mfa.enable'), {
        onFinish: () => enableForm.reset('otp'),
    });
}

function disable() {
    disableForm.post(route('mfa.disable'), {
        onFinish: () => disableForm.reset('password'),
    });
}
</script>

<template>
    <Head title="MFA Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">MFA Settings</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="isEnabled">
                            <div class="text-sm text-gray-700">
                                MFA is currently <span class="font-semibold">enabled</span> for your account.
                            </div>

                            <form class="mt-6" @submit.prevent="disable">
                                <div>
                                    <InputLabel for="password" value="Confirm Password" />
                                    <TextInput
                                        id="password"
                                        type="password"
                                        class="mt-1 block w-full"
                                        v-model="disableForm.password"
                                        required
                                        autocomplete="current-password"
                                    />
                                    <InputError class="mt-2" :message="disableForm.errors.password" />
                                </div>

                                <div class="mt-4">
                                    <PrimaryButton
                                        class="bg-red-600 hover:bg-red-700"
                                        :class="{ 'opacity-25': disableForm.processing }"
                                        :disabled="disableForm.processing"
                                    >
                                        Disable MFA
                                    </PrimaryButton>
                                </div>
                            </form>
                        </div>

                        <div v-else>
                            <div class="text-sm text-gray-700">
                                MFA is currently <span class="font-semibold">disabled</span>.
                            </div>

                            <div v-if="qrSvg" class="mt-6">
                                <div class="text-sm font-medium text-gray-700">Scan QR</div>
                                <div class="mt-2 rounded border bg-white p-4" v-html="qrSvg" />
                            </div>

                            <form class="mt-6" @submit.prevent="enable">
                                <div>
                                    <InputLabel for="otp" value="Enter code to confirm" />
                                    <TextInput
                                        id="otp"
                                        class="mt-1 block w-full"
                                        v-model="enableForm.otp"
                                        required
                                        autocomplete="one-time-code"
                                    />
                                    <InputError class="mt-2" :message="enableForm.errors.otp" />
                                </div>

                                <div class="mt-4">
                                    <PrimaryButton
                                        :class="{ 'opacity-25': enableForm.processing }"
                                        :disabled="enableForm.processing"
                                    >
                                        Enable MFA
                                    </PrimaryButton>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
