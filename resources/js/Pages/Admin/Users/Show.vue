<template>
    <AdminLayout :title="$t('user') + ' ' + user.name">
        <template #pageTitle>
            <div class="flex justify-start items-center">
                <span>{{ $t('user') }}: {{ user.name }}</span>
                <button
                    v-if="$page.props.auth.user.id != user.id"
                    class="inline-flex -my-2 py-1 p-2 ml-4 text-gray-500 hover:text-indigo-600 rounded-md bg-white ring-1 ring-inset ring-gray-600/20 hover:ring-indigo-600"
                    title="Impersonate"
                    @click="impersonate(user.id)"
                >
                    <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 448 512" stroke="currentColor" aria-hidden="true">
                        <path fill="currentColor" d="M383.9 308.3l23.9-62.6c4-10.5-3.7-21.7-15-21.7h-58.5c11-18.9 17.8-40.6 17.8-64v-.3c39.2-7.8 64-19.1 64-31.7 0-13.3-27.3-25.1-70.1-33-9.2-32.8-27-65.8-40.6-82.8-9.5-11.9-25.9-15.6-39.5-8.8l-27.6 13.8c-9 4.5-19.6 4.5-28.6 0L182.1 3.4c-13.6-6.8-30-3.1-39.5 8.8-13.5 17-31.4 50-40.6 82.8-42.7 7.9-70 19.7-70 33 0 12.6 24.8 23.9 64 31.7v.3c0 23.4 6.8 45.1 17.8 64H56.3c-11.5 0-19.2 11.7-14.7 22.3l25.8 60.2C27.3 329.8 0 372.7 0 422.4v44.8C0 491.9 20.1 512 44.8 512h358.4c24.7 0 44.8-20.1 44.8-44.8v-44.8c0-48.4-25.8-90.4-64.1-114.1zM176 480l-41.6-192 49.6 32 24 40-32 120zm96 0l-32-120 24-40 49.6-32L272 480zm41.7-298.5c-3.9 11.9-7 24.6-16.5 33.4-10.1 9.3-48 22.4-64-25-2.8-8.4-15.4-8.4-18.3 0-17 50.2-56 32.4-64 25-9.5-8.8-12.7-21.5-16.5-33.4-.8-2.5-6.3-5.7-6.3-5.8v-10.8c28.3 3.6 61 5.8 96 5.8s67.7-2.1 96-5.8v10.8c-.1.1-5.6 3.2-6.4 5.8z" />
                    </svg>
                    {{ $t('buttonImpersonate') }}
                </button>
            </div>
        </template>
        
        <template #content>
            <FormSection @submitted="updateUser(form.id)">
                <template #title>
                    {{ $t('userInformation') }}
                </template>

                <template #description>
                    {{ $t('userInformation_Desc') }}
                </template>

                <template #form>
                    <!-- Name -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="name" :value="$t('name')" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            :class="(!canEditForm ? 'opacity-60' : '')"
                            autocomplete="name"
                            :disabled="!canEditForm"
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
                            class="mt-1 block w-full"
                            :class="(!canEditForm? 'opacity-60': '')"
                            autocomplete="username"
                            :disabled="!canEditForm"
                        />
                        <InputError :message="form.errors.email" class="mt-2" />
                        <!--div v-if="$page.props.jetstream.hasEmailVerification && user.email_verified_at === null">
                            <p class="text-sm mt-2">
                                {{ $t('emailAddressUnverified') }}
                                <Link
                                    :href="route('verification.send')"
                                    method="post"
                                    as="button"
                                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    @click.prevent="sendEmailVerification"
                                >
                                    {{ $t('reSendVerificationEmail') }}
                                </Link>
                            </p>
                            <div v-show="verificationLinkSent" class="mt-2 font-medium text-sm text-green-600">
                                {{ $t('verificationLinkSent_Note') }}
                            </div>
                        </div-->
                    </div>

                    <!-- Language -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel for="lang" :value="$t('language')" />
                        <SelectLang
                            id="lang"
                            v-model="form.lang"
                            name="lang"
                            :disabled="!canEditForm"
                        />
                        <InputError :message="form.errors.lang" class="mt-2" />
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center" :class="( canEditForm? 'justify-between': 'justify-end')">
                        <template v-if="canEditForm">
                            <SecondaryButton class="inline-flex" @click="cancelEditForm">
                                {{ $t('cancel') }}
                            </SecondaryButton>
                            <div v-if="form.isDirty" class="inline-flex">
                                <ActionMessage :on="form.recentlySuccessful" class="mr-3">
                                    {{ $t('updated') }}
                                </ActionMessage>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    {{ $t('update') }}
                                </PrimaryButton>
                            </div>
                        </template>
                        <template v-else>
                            <PrimaryButton class="inline-flex" type="button" @click="changeStatusForm(true)">
                                {{ $t('edit') }}
                            </PrimaryButton>
                        </template>
                    </div>
                </template>
            </FormSection>

            <SectionBorder />

            <FormSection @submitted="updateIsAdmin(formIsAdmin.id)">
                <template #title>
                    {{ $t('userIsAdmin') }}
                </template>

                <template #description>
                    {{ $t('userIsAdmin_Desc') }}
                </template>

                <template #form>
                    <!-- Ia Admin -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel :value="$t('userIsAdmin') + '?'" />
                        <fieldset 
                            :disabled="!canEditIFormIsAdmin"
                            class="mt-4"
                            :class="(!canEditIFormIsAdmin ? 'opacity-60' : '')"
                        >
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <label class="flex items-center ml-3 text-sm font-medium leading-6 text-gray-900">
                                        <input
                                            v-model="formIsAdmin.is_admin"
                                            :value="true"
                                            name="is_admin" 
                                            type="radio" 
                                            :checked="formIsAdmin.is_admin == '1'"
                                            class="mr-3 h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600" 
                                        >
                                        {{ $t('yes') }}
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <label class="flex items-center ml-3 text-sm font-medium leading-6 text-gray-900">
                                        <input 
                                            v-model="formIsAdmin.is_admin"
                                            :value="false"
                                            name="is_admin" 
                                            type="radio" 
                                            :checked="formIsAdmin.is_admin == '0'"
                                            class="mr-3 h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600" 
                                        >
                                        {{ $t('no') }}
                                    </label>
                                </div>
                                <InputError :message="formIsAdmin.errors.is_admin" class="mt-2" />
                            </div>
                        </fieldset>
                    </div>
                </template>

                <template #actions>
                    <div v-if="$page.props.auth.user.id != formIsAdmin.id" class="flex w-full items-center" :class="(canEditIFormIsAdmin ? 'justify-between' : 'justify-end')">
                        <template v-if="canEditIFormIsAdmin">
                            <SecondaryButton class="inline-flex" @click="cancelEditFormIsAdmin">
                                {{ $t('cancel') }}
                            </SecondaryButton>
                            <div v-if="formIsAdmin.isDirty" class="inline-flex">
                                <ActionMessage :on="formIsAdmin.recentlySuccessful" class="mr-3">
                                    {{ $t('updated') }}
                                </ActionMessage>
                                <PrimaryButton :class="{ 'opacity-25': formIsAdmin.processing }" :disabled="formIsAdmin.processing">
                                    {{ $t('update') }}
                                </PrimaryButton>
                            </div>
                        </template>
                        <template v-else>
                            <PrimaryButton class="inline-flex" type="button" @click="changeStatusFormIsAdmin(true)">
                                {{ $t('edit') }}
                            </PrimaryButton>
                        </template>
                    </div>
                </template>
            </FormSection>

            <div v-if="personalTeam.owner">
                <SectionBorder />

                <!-- Personal Team -->
                <ActionSection class="mt-10 sm:mt-0">
                    <template #title>
                        {{ $t('personalTeam') }}
                    </template>

                    <template #description>
                        {{ $t('personalTeam_Desc') }}
                    </template>

                    <!-- Personal Team Information -->
                    <template #content>
                        <div class="space-y-6">
                            <div class="grid grid-cols-3 gap-2 items-center">
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full object-cover" :src="personalTeam.owner.profile_photo_url" :alt="personalTeam.name">
                                    <div class="ml-4">
                                        {{ personalTeam.name }}
                                    </div>
                                </div>

                                <div class="flex items-center">
                                    {{ personalTeam.owner.email }}
                                </div>

                                <div class="flex items-center justify-end">
                                    <!-- Manage Team Member Role -->
                                    <div class="ml-2 text-sm text-gray-400">
                                        Personal
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </ActionSection>
            </div>

            <div v-if="personalTeam.users.length > 0">
                <SectionBorder />

                <!-- Manage Team Members -->
                <ActionSection class="mt-10 sm:mt-0">
                    <template #title>
                        {{ $t('teamMembers') }}
                    </template>

                    <template #description>
                        {{ $t('teamMembers_Desc') }}
                    </template>

                    <!-- Team Member List -->
                    <template #content>
                        <div class="space-y-6">
                            <div v-for="teamUser in personalTeam.users" :key="teamUser.id" class="grid grid-cols-3 gap-2 items-center">
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full object-cover" :src="teamUser.profile_photo_url" :alt="teamUser.name">
                                    <div class="ml-4">
                                        {{ teamUser.name }} 
                                    </div>
                                </div>

                                <div class="flex items-center">
                                    {{ teamUser.email }}
                                </div>

                                <div class="flex items-center justify-end">
                                    <!-- Manage Team Member Role -->
                                    <div class="ml-2 text-sm text-gray-400">
                                        {{ displayableRole(teamUser.membership.role) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </ActionSection>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ActionMessage from '@/Components/ActionMessage.vue'
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import ActionSection from '@/Components/ActionSection.vue'
import SelectLang from '@/Components/SelectLang.vue'

const props = defineProps({
    user: Object,
    personalTeam: Object,
    availableRoles: Array
})

const form = useForm({
    _method: 'PUT',
    id: props.user.id,
    name: props.user.name,
    email: props.user.email,
    lang: props.user.lang,
    currentTeamId: props.user.current_team_id,
    currentTeam: props.user.team
})

const formIsAdmin = useForm({
    _method: 'PUT',
    id: props.user.id,
    is_admin: props.user.is_admin
})

const canEditForm = ref(false)
const canEditIFormIsAdmin = ref(false)

const updateUser = (userId) => {
    form.post(route('admin.users.update', userId), {
        errorBag: 'updateUser',
        preserveScroll: true,
        onSuccess: () => changeStatusForm(false)
    })
}

const updateIsAdmin = (userId) => {
    formIsAdmin.post(route('admin.users.update-admin', userId), {
        errorBag: 'updateIsAdmin',
        preserveScroll: true,
        onSuccess: () => { 
            changeStatusFormIsAdmin(false)
            if(usePage().props.jetstream?.flash?.error){
                formIsAdmin.reset()
            }
        }
    })
}

const displayableRole = (role) => {
    return props.availableRoles.find(r => r.key === role)?.name
}

const changeStatusForm = (status) => {
    canEditForm.value = status
}

const cancelEditForm = () => {
    changeStatusForm(false)
    form.reset()
}

const changeStatusFormIsAdmin = (status) => {
    canEditIFormIsAdmin.value = status
}

const cancelEditFormIsAdmin = () => {
    changeStatusFormIsAdmin(false)
    formIsAdmin.reset()
}

const impersonate = (userId) => {
    document.location = route('admin.users.impersonate', userId)
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "user": "User",
        "userInformation": "User Information",
        "buttonImpersonate": "Impersonate",
        "userInformation_Desc": "Update user account information.",
        "name": "Name",
        "email": "Email",
        "language": "Language",
        "saved": "Saved",
        "save": "Save",
        "edit": "Edit",
        "personalTeam": "Personal Team",
        "personalTeam_Desc": "The personal team's name and email information.",
        "personal": "Personal",
        "teamMembers": "Team Members",
        "teamMembers_Desc": "All of the people that are part of this team.",
        "userIsAdmin": "Is a super Admin",
        "userIsAdmin_Desc": "Super Admin is a user who has complete access to all.",
        "yes": "Yes",
        "no": "No"
    },
    "de": {
        "user": "Benutzer",
        "userInformation": "Benutzerinformation",
        "userInformation_Desc": "Aktualisieren Sie die Benutzerkontoinformationen.",
        "buttonImpersonate": "Imitieren",
        "language": "Sprache",
        "saved": "Gespeichert",
        "save": "Speichern",
        "edit": "Bearbeiten",
        "personalTeam": "Persönliches Team",
        "personalTeam_Desc": "Der Name und die E-Mail-Informationen des persönlichen Teams.",
        "personal": "Persönlich",
        "teamMembers": "Teammitglieder",
        "teamMembers_Desc": "Alle Menschen, die Teil dieses Teams sind.",
        "yes": "Ja",
        "no": "Nein"
    }
}
</i18n>