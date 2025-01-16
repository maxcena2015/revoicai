<template>
    <ActionSection>
        <template #title>
            {{ $t('twoFactorAuthentication') }}
        </template>

        <template #description>
            {{ $t('twoFactorAuthentication_Desc') }}
        </template>

        <template #content>
            <h3 v-if="twoFactorEnabled && ! confirming" class="text-lg font-medium text-gray-900">
                {{ $t('enabledTwoFactorAuthentication') }}
            </h3>
            <h3 v-else-if="twoFactorEnabled && confirming" class="text-lg font-medium text-gray-900">
                {{ $t('finishEnablingTwoFactorAuthentication') }}
            </h3>
            <h3 v-else class="text-lg font-medium text-gray-900">
                {{ $t('notEnabledTwoFactorAuthentication') }}
            </h3>
            <div class="mt-3 max-w-xl text-sm text-gray-600">
                <p>
                    {{ $t('twoFactorAuthentication_Note') }}
                </p>
            </div>
            <div v-if="twoFactorEnabled">
                <div v-if="qrCode">
                    <div class="mt-4 max-w-xl text-sm text-gray-600">
                        <p v-if="confirming" class="font-semibold">
                            {{ $t('finishEnablingTwoFactorAuthentication_Note') }}
                        </p>
                        <p v-else>
                            {{ $t('enabledTwoFactorAuthentication_Note') }}
                        </p>
                    </div>
                    <!-- eslint-disable-next-line vue/no-v-html -->
                    <div class="mt-4 p-2 inline-block bg-white" v-html="qrCode" />
                    <div v-if="setupKey" class="mt-4 max-w-xl text-sm text-gray-600">
                        <p class="font-semibold">
                            <!-- eslint-disable-next-line vue/no-v-html -->
                            {{ $t('setupKey') }}: <span v-html="setupKey" />
                        </p>
                    </div>
                    <div v-if="confirming" class="mt-4">
                        <InputLabel for="code" :value="$t('code')" />
                        <TextInput
                            id="code"
                            v-model="confirmationForm.code"
                            type="text"
                            name="code"
                            class="block mt-1 w-1/2"
                            inputmode="numeric"
                            autofocus
                            autocomplete="one-time-code"
                            @keyup.enter="confirmTwoFactorAuthentication"
                        />
                        <InputError :message="confirmationForm.errors.code" class="mt-2" />
                    </div>
                </div>
                <div v-if="recoveryCodes.length > 0 && ! confirming">
                    <div class="mt-4 max-w-xl text-sm text-gray-600">
                        <p class="font-semibold">
                            {{ $t('recoveryCodes_Note') }}
                        </p>
                    </div>
                    <div class="grid gap-1 max-w-xl mt-4 px-4 py-4 font-mono text-sm bg-gray-100 rounded-lg">
                        <div v-for="code in recoveryCodes" :key="code">
                            {{ code }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-5">
                <div v-if="! twoFactorEnabled">
                    <ConfirmsPassword @confirmed="enableTwoFactorAuthentication">
                        <PrimaryButton type="button" :class="{ 'opacity-25': enabling }" :disabled="enabling">
                            {{ $t('enable') }}
                        </PrimaryButton>
                    </ConfirmsPassword>
                </div>
                <div v-else>
                    <ConfirmsPassword @confirmed="confirmTwoFactorAuthentication">
                        <PrimaryButton
                            v-if="confirming"
                            type="button"
                            class="mr-3"
                            :class="{ 'opacity-25': enabling }"
                            :disabled="enabling"
                        >
                            {{ $t('confirm') }}
                        </PrimaryButton>
                    </ConfirmsPassword>
                    <ConfirmsPassword @confirmed="regenerateRecoveryCodes">
                        <SecondaryButton
                            v-if="recoveryCodes.length > 0 && ! confirming"
                            class="mr-3"
                        >
                            {{ $t('regenerateRecoveryCodes') }}
                        </SecondaryButton>
                    </ConfirmsPassword>
                    <ConfirmsPassword @confirmed="showRecoveryCodes">
                        <SecondaryButton
                            v-if="recoveryCodes.length === 0 && ! confirming"
                            class="mr-3"
                        >
                            {{ $t('showRecoveryCodes') }}
                        </SecondaryButton>
                    </ConfirmsPassword>
                    <ConfirmsPassword @confirmed="disableTwoFactorAuthentication">
                        <SecondaryButton
                            v-if="confirming"
                            :class="{ 'opacity-25': disabling }"
                            :disabled="disabling"
                        >
                            {{ $t('cancel') }}
                        </SecondaryButton>
                    </ConfirmsPassword>
                    <ConfirmsPassword @confirmed="disableTwoFactorAuthentication">
                        <DangerButton
                            v-if="! confirming"
                            :class="{ 'opacity-25': disabling }"
                            :disabled="disabling"
                        >
                            {{ $t('disable') }}
                        </DangerButton>
                    </ConfirmsPassword>
                </div>
            </div>
        </template>
    </ActionSection>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import ActionSection from '@/Components/ActionSection.vue'
import ConfirmsPassword from '@/Components/ConfirmsPassword.vue'
import DangerButton from '@/Components/DangerButton.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

const props = defineProps({
    requiresConfirmation: Boolean
})

const enabling = ref(false)
const confirming = ref(false)
const disabling = ref(false)
const qrCode = ref(null)
const setupKey = ref(null)
const recoveryCodes = ref([])

const confirmationForm = useForm({
    code: ''
})

const twoFactorEnabled = computed(
    () => !enabling.value && usePage().props.auth.user?.two_factor_enabled
)

watch(twoFactorEnabled, () => {
    if (!twoFactorEnabled.value) {
        confirmationForm.reset()
        confirmationForm.clearErrors()
    }
})

const enableTwoFactorAuthentication = () => {
    enabling.value = true

    router.post(route('two-factor.enable'), {}, {
        preserveScroll: true,
        onSuccess: () => Promise.all([
            showQrCode(),
            showSetupKey(),
            showRecoveryCodes()
        ]),
        onFinish: () => {
            enabling.value = false
            confirming.value = props.requiresConfirmation
        }
    })
}

const showQrCode = () => {
    return axios.get(route('two-factor.qr-code')).then(response => {
        qrCode.value = response.data.svg
    })
}

const showSetupKey = () => {
    return axios.get(route('two-factor.secret-key')).then(response => {
        setupKey.value = response.data.secretKey
    })
}

const showRecoveryCodes = () => {
    return axios.get(route('two-factor.recovery-codes')).then(response => {
        recoveryCodes.value = response.data
    })
}

const confirmTwoFactorAuthentication = () => {
    confirmationForm.post(route('two-factor.confirm'), {
        errorBag: 'confirmTwoFactorAuthentication',
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            confirming.value = false
            qrCode.value = null
            setupKey.value = null
        }
    })
}

const regenerateRecoveryCodes = () => {
    axios
        .post(route('two-factor.recovery-codes'))
        .then(() => showRecoveryCodes())
}

const disableTwoFactorAuthentication = () => {
    disabling.value = true

    router.delete(route('two-factor.disable'), {
        preserveScroll: true,
        onSuccess: () => {
            disabling.value = false
            confirming.value = false
        }
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "twoFactorAuthentication": "Two Factor Authentication",
        "twoFactorAuthentication_Desc": "Add additional security to your account using two factor authentication.",
        "enabledTwoFactorAuthentication": "You have enabled two factor authentication.",
        "finishEnablingTwoFactorAuthentication": "Finish enabling two factor authentication.",
        "notEnabledTwoFactorAuthentication": "You have not enabled two factor authentication.",
        "twoFactorAuthentication_Note": "When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.",
        "finishEnablingTwoFactorAuthentication_Note": "To finish enabling two factor authentication, scan the following QR code using your phone's authenticator application or enter the setup key and provide the generated OTP code.",
        "enabledTwoFactorAuthentication_Note": "Two factor authentication is now enabled. Scan the following QR code using your phone's authenticator application or enter the setup key.",
        "setupKey": "Setup Key",
        "code": "Code",
        "recoveryCodes_Note": "Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two factor authentication device is lost.",
        "enable": "Enable",
        "confirm": "Confirm",
        "regenerateRecoveryCodes": "Regenerate Recovery Codes",
        "showRecoveryCodes": "Show Recovery Codes",
        "cancel": "Cancel",
        "disable": "Disable"
    },
    "de": {
        "twoFactorAuthentication": "Zwei-Faktor-Authentifizierung",
        "twoFactorAuthentication_Desc": "Fügen Sie Ihrem Konto zusätzliche Sicherheit durch die Zwei-Faktor-Authentifizierung hinzu.",
        "enabledTwoFactorAuthentication": "Sie haben die Zwei-Faktor-Authentifizierung aktiviert.",
        "finishEnablingTwoFactorAuthentication": "Beenden Sie die Aktivierung der Zwei-Faktor-Authentifizierung.",
        "notEnabledTwoFactorAuthentication": "Sie haben die Zwei-Faktor-Authentifizierung nicht aktiviert.",
        "twoFactorAuthentication_Note": "Wenn die Zwei-Faktor-Authentifizierung aktiviert ist, werden Sie während der Authentifizierung zur Eingabe eines sicheren, zufälligen Tokens aufgefordert. Sie können diesen Token über die Google Authenticator-Anwendung Ihres Telefons abrufen.",
        "finishEnablingTwoFactorAuthentication_Note": "Um die Aktivierung der Zwei-Faktor-Authentifizierung abzuschließen, scannen Sie den folgenden QR-Code mit der Authentifizierungsanwendung Ihres Telefons oder geben Sie den Setup-Schlüssel ein und geben Sie den generierten OTP-Code an.",
        "enabledTwoFactorAuthentication_Note": "Die Zwei-Faktor-Authentifizierung ist jetzt aktiviert. Scannen Sie den folgenden QR-Code mit der Authentifizierungsanwendung Ihres Telefons oder geben Sie den Setup-Schlüssel ein.",
        "setupKey": "Setup-Schlüssel",
        "recoveryCodes_Note": "Speichern Sie diese Wiederherstellungscodes in einem sicheren Passwort-Manager. Sie können verwendet werden, um den Zugriff auf Ihr Konto wiederherzustellen, wenn Ihr Zwei-Faktor-Authentifizierungsgerät verloren geht.",
        "enable": "Erlauben",
        "confirm": "Bestätigen",
        "regenerateRecoveryCodes": "Wiederherstellungscodes neu generieren",
        "showRecoveryCodes": "Wiederherstellungscodes anzeigen",
        "cancel": "Abbrechen",
        "disable": "Deaktivieren"
    }
}
</i18n>
