<template>
    <Layout :title="$t('forgotPassword')">
        <template #main>
            <AuthenticationCard>
                <div class="mb-4 text-sm text-gray-600">
                    {{ $t('forgotPassword_Note') }}
                </div>

                <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
                    {{ status }}
                </div>

                <form @submit.prevent="submit">
                    <div>
                        <InputLabel for="email" value="Email" />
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

                    <div class="flex items-center justify-end mt-4">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            {{ $t('emailPasswordResetLink') }}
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

defineProps({
    status: String
})

const form = useForm({
    email: ''
})

const submit = () => {
    form.post(route('password.email'))
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "forgotPassword": "Forgot Password",
        "emailPasswordResetLink": "Email Password Reset Link",
        "forgotPassword_Note": "Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one."
    },
    "de": {
        "forgotPassword": "Passwort vergessen",
        "emailPasswordResetLink": "E-Mail-Link zum Zurücksetzen des Passworts",
        "forgotPassword_Note": "Haben Sie Ihr Passwort vergessen? Kein Problem. Teilen Sie uns einfach Ihre E-Mail-Adresse mit und wir senden Ihnen per E-Mail einen Link zum Zurücksetzen Ihres Passworts, mit dem Sie ein neues Passwort auswählen können."
    }
}
</i18n>