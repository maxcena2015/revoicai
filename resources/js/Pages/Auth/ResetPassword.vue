<template>
    <Layout :title="$t('resetPassword')">
        <template #main>
            <AuthenticationCard>
                <form @submit.prevent="submit">
                    <div>
                        <InputLabel for="email" :value="$t('email')" />
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="mt-1 block w-full"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="mt-4">
                        <InputLabel for="password" :value="$t('password')" />
                        <TextInput
                            id="password"
                            v-model="form.password"
                            type="password"
                            class="mt-1 block w-full"
                            required
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div class="mt-4">
                        <InputLabel for="password_confirmation" :value="$t('confirmPassword')" />
                        <TextInput
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            class="mt-1 block w-full"
                            required
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            {{ $t('resetPassword') }}
                        </PrimaryButton>
                    </div>
                </form>
            </AuthenticationCard>
        </template>
    </Layout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AuthenticationCard from '@/Components/AuthenticationCard.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import Layout from '@/Layouts/Index/Layout.vue'

const props = defineProps({
    email: String,
    token: String
})

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: ''
})

const submit = () => {
    form.post(route('password.update'), {
        onFinish: () => form.reset('password', 'password_confirmation')
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "resetPassword": "Reset Password",
        "email": "Email",
        "password": "Password",
        "confirmPassword": "Confirm Password"
    },
    "de": {
        "resetPassword": "Passwort zurücksetzen",
        "password": "Passwort",
        "confirmPassword": "Passwort bestätigen"
    }
}
</i18n>