<template>
    <Layout :title="$t('emailVerification')">
        <template #main>
            <AuthenticationCard>
                <div class="mb-4 text-sm text-gray-600">
                    {{ $t('resendVerificationEmail_Note') }}
                </div>

                <div v-if="verificationLinkSent" class="mb-4 font-medium text-sm text-green-600">
                    {{ $t('resendVerificationEmail_Send') }}
                </div>

                <form @submit.prevent="submit">
                    <div class="mt-4 flex items-center justify-between">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            {{ $t('resendVerificationEmail') }}
                        </PrimaryButton>

                        <div>
                            <Link 
                                v-if="$page.props.auth.user?.email_verified_at"
                                :href="route('profile.show')"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                {{ $t('editProfile') }}
                            </Link>
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 ml-2"
                            >
                                {{ $t('logOut') }}
                            </Link>
                        </div>
                    </div>
                </form>
            </AuthenticationCard>
        </template>
    </Layout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AuthenticationCard from '@/Components/AuthenticationCard.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import Layout from '@/Layouts/Index/Layout.vue'

const props = defineProps({
    status: String
})

const form = useForm({})

const submit = () => {
    form.post(route('verification.send'))
}

const verificationLinkSent = computed(() => props.status === 'verification-link-sent')

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "emailVerification": "Email Verification",
        "editProfile": "Edit Profile",
        "logOut": "Log Out",
        "resendVerificationEmail": "Resend Verification Email",
        "resendVerificationEmail_Note": "Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.",
        "resendVerificationEmail_Send": "A new verification link has been sent to the email address you provided in your profile settings."
    },
    "de": {
        "emailVerification": "E-Mail-Verifizierung",
        "editProfile": "Profil bearbeiten",
        "logOut": "Ausloggen",
        "resendVerificationEmail": "Bestätigungsmail erneut senden",
        "resendVerificationEmail_Note": "Bevor Sie fortfahren, könnten Sie Ihre E-Mail-Adresse bestätigen, indem Sie auf den Link klicken, den wir Ihnen gerade per E-Mail zugesandt haben? Wenn Sie die E-Mail nicht erhalten haben, senden wir Ihnen gerne eine neue zu.",
        "resendVerificationEmail_Send": "Ein neuer Bestätigungslink wurde an die E-Mail-Adresse gesendet, die Sie in Ihren Profileinstellungen angegeben haben."
    }
}
</i18n>