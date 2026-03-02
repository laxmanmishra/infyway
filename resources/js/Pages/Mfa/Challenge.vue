<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    otp: '',
});

function submit() {
    form.post(route('mfa.challenge.verify'));
}
</script>

<template>
    <GuestLayout>
        <Head title="Two-Factor Verification" />

        <div class="mb-4 text-sm text-gray-600">
            Enter the 6-digit code from your authenticator app.
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="otp" value="Code" />
                <TextInput
                    id="otp"
                    class="mt-1 block w-full"
                    v-model="form.otp"
                    required
                    autofocus
                    autocomplete="one-time-code"
                />
                <InputError class="mt-2" :message="form.errors.otp" />
            </div>

            <div class="mt-4 flex items-center justify-end">
                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Verify
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
