<template>
    <AdminLayout :title="$t('addUser')">
        <template #pageTitle>
            {{ $t('addUser') }}
        </template>

        <template #content>
            <FormSection @submitted="createUser">
                <template #title>
                    {{ $t('addUserInformation') }}
                </template>

                <template #description>
                    {{ $t('addUserInformation_Desc') }}
                </template>

                <template #form>
                    <!-- Name -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="name" :value="$t('name')" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full placeholder:lowercase"
                            :placeholder="$t('name')"
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="email" :value="$t('email')" />
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="mt-1 block w-full placeholder:lowercase"
                            :placeholder="$t('email')"
                        />
                        <InputError :message="form.errors.email" class="mt-2" />
                    </div>

                    <!-- Language -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="lang" :value="$t('language')" />
                        <SelectLang 
                            id="lang"
                            v-model="form.lang"
                            name="lang"
                        />
                        <InputError :message="form.errors.lang" class="mt-2" />
                    </div>

                    <!-- Personal Team Name -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="personal-team-name" :value="$t('personalTeamName')" />
                        <TextInput
                            id="personal-team-name"
                            v-model="form.personalTeamName"
                            type="text"
                            class="mt-1 block w-full placeholder:lowercase"
                            :placeholder="$t('teamName')"
                        />
                        <InputError :message="form.errors.personalTeamName" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="col-span-6 sm:col-span-4">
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

                    <!-- Confirm Password -->
                    <div class="col-span-6 sm:col-span-4">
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
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <PrimaryButton class="inline-flex" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            {{ $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormSection>
        </template>
    </AdminLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectLang from '@/Components/SelectLang.vue'

defineProps({})

const form = useForm({
    _method: 'POST',
    name: '',
    email: '',
    lang: 'de',
    personalTeamName: '',
    password: '',
    password_confirmation: ''
})

const createUser = () => {
    form.post(route('admin.users.store'), {
        errorBag: 'createUser',
        preserveScroll: true,
        onSuccess: () => form.reset()
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "addUser": "Add User",
        "addUserInformation": "New User Information",
        "addUserInformation_Desc": "Create New User account.",
        "language": "Language",
        "name": "Name",
        "email": "Email",
        "teamName": "Team name",
        "personalTeamName": "Personal team name",
        "password": "Password",
        "confirmPassword": "Confirm password"
    },
    "de": {
        "addUser": "Benutzer hinzufügen",
        "addUserInformation": "Neue Benutzerinformationen",
        "addUserInformation_Desc": "Erstellen Sie ein neues Benutzerkonto.",
        "language": "Sprache",
        "teamName": "Team-Name",
        "personalTeamName": "Persönlicher Team-Name",
         "password": "Passwort",
        "confirmPassword": "Bestätige das Passwort"
    }
}
</i18n>