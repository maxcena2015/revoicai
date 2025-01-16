<template>
    <span>
        <span @click="startConfirmingPassword">
            <slot />
        </span>

        <DialogModal :show="confirmingPassword" @close="closeModal">
            <template #title>
                {{ title || $t('title') }}
            </template>

            <template #content>
                {{ content || $t('content') }}

                <div class="mt-4">
                    <TextInput
                        ref="passwordInput" 
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-3/4"
                        :placeholder="$t('password')"
                        autocomplete="current-password" @keyup.enter="confirmPassword"
                    />
                    <InputError :message="form.error" class="mt-2" />
                </div>
            </template>

            <template #footer>
                <SecondaryButton @click="closeModal">
                    {{ $t('cancel') }}
                </SecondaryButton>

                <PrimaryButton 
                    class="ml-3" 
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                    @click="confirmPassword"
                >
                    {{ button || $t('button') }}
                </PrimaryButton>
            </template>
        </DialogModal>
    </span>
</template>

<script setup>
import { ref, reactive, nextTick } from 'vue'
import { useI18n } from 'vue-i18n'
import DialogModal from './DialogModal.vue'
import InputError from './InputError.vue'
import PrimaryButton from './PrimaryButton.vue'
import SecondaryButton from './SecondaryButton.vue'
import TextInput from './TextInput.vue'

const emit = defineEmits(['confirmed'])

defineProps({
    title: {
        type: String
    },
    content: {
        type: String
    },
    button: {
        type: String
    }
})

const confirmingPassword = ref(false)

const form = reactive({
    password: '',
    error: '',
    processing: false
})

const passwordInput = ref(null)

const startConfirmingPassword = () => {
    axios.get(route('password.confirmation')).then(response => {
        if (response.data.confirmed) {
            emit('confirmed')
        } else {
            confirmingPassword.value = true

            setTimeout(() => passwordInput.value.focus(), 250)
        }
    })
}

const confirmPassword = () => {
    form.processing = true

    axios.post(route('password.confirm'), {
        password: form.password
    }).then(() => {
        form.processing = false

        closeModal()
        nextTick().then(() => emit('confirmed'))

    }).catch(error => {
        form.processing = false
        form.error = error.response.data.errors.password[0]
        passwordInput.value.focus()
    })
}

const closeModal = () => {
    confirmingPassword.value = false
    form.password = ''
    form.error = ''
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "title": "Confirm Password",
        "content": "For your security, please confirm your password to continue.",
        "button": "Confirm",
        "password": "Password",
        "cancel": "Cancel"
    },
    "de": {
        "title": "Passwort bestätigen",
        "content": "Bitte bestätigen Sie zu Ihrer Sicherheit Ihr Passwort, um fortzufahren.",
        "button": "Bestätigen",
        "password": "Passwort",
        "cancel": "Abbrechen"
    }
}
</i18n>