<template>
    <FormSection @submitted="createTeam">
        <template #title>
            {{ $t('teamDetails') }}
        </template>

        <template #description>
            {{ $t('teamDetails_Desc') }}
        </template>

        <template #form>
            <div class="col-span-6">
                <InputLabel :value="$t('teamOwner')" />
                <div class="flex items-center mt-2">
                    <img class="object-cover w-12 h-12 rounded-full" :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                    <div class="ml-4 leading-tight">
                        <div class="text-gray-900">
                            {{ $page.props.auth.user.name }}
                        </div>
                        <div class="text-sm text-gray-700">
                            {{ $page.props.auth.user.email }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <InputLabel for="name" :value="$t('teamName')" />
                <TextInput
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="block w-full mt-1"
                    autofocus
                />
                <InputError :message="form.errors.name" class="mt-2" />
            </div>
        </template>

        <template #actions>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ $t('create') }}
            </PrimaryButton>
        </template>
    </FormSection>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

const form = useForm({
    name: ''
})

const createTeam = () => {
    form.post(route('team.store'), {
        errorBag: 'createTeam',
        preserveScroll: true
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "teamDetails": "Team Details",
        "teamDetails_Desc": "Create a new team to collaborate with others on projects.",
        "teamOwner": "Team Owner",
        "teamName": "Team Name",
        "create": "Create"
    },
    "de": {
        "teamDetails": "Team erstellen",
        "teamDetails_Desc": "Erstellen Sie ein neues Team, um mit anderen an Projekten zusammenzuarbeiten.",
        "teamOwner": "Teambesitzer",
        "teamName": "Teamname",
        "create": "Erstellen"
    }
}
</i18n>