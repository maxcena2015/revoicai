<template>
    <FormSection @submitted="updateTeamName">
        <template #title>
            {{ $t('teamName') }}
        </template>

        <template #description>
            {{ $t('teamName_Desc') }}
        </template>

        <template #form>
            <!-- Team Owner Information -->
            <div class="col-span-6">
                <InputLabel :value="$t('teamOwner')" />
                <div class="flex items-center mt-2">
                    <img class="w-12 h-12 rounded-full object-cover" :src="team.owner.profile_photo_url" :alt="team.owner.name">
                    <div class="ml-4 leading-tight">
                        <div class="text-gray-900">
                            {{ team.owner.name }}
                        </div>
                        <div class="text-gray-700 text-sm">
                            {{ team.owner.email }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Name -->
            <div class="col-span-6 sm:col-span-4">
                <InputLabel for="name" :value="$t('teamName')" />
                <TextInput
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="mt-1 block w-full"
                    :disabled="! permissions.canUpdateTeam"
                />
                <InputError :message="form.errors.name" class="mt-2" />
            </div>
        </template>

        <template v-if="permissions.canUpdateTeam" #actions>
            <ActionMessage :on="form.recentlySuccessful" class="mr-3">
                {{ $t('saved') }}
            </ActionMessage>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ $t('save') }}
            </PrimaryButton>
        </template>
    </FormSection>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import ActionMessage from '@/Components/ActionMessage.vue'
import FormSection from '@/Components/FormSection.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

const props = defineProps({
    team: Object,
    permissions: Object
})

const form = useForm({
    name: props.team.name
})

const updateTeamName = () => {
    form.put(route('team.update'), {
        errorBag: 'updateTeamName',
        preserveScroll: true
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "teamName": "Team Name",
        "teamName_Desc": "The team's name and owner information.",
        "teamOwner": "Team Owner",
        "saved": "Saved.",
        "save": "Save"
    },
    "de": {
        "teamName": "Teamname",
        "teamName_Desc": "Der Name und die Eigentümerinformationen des Teams.",
        "teamOwner": "Teambesitzer",
        "saved": "Gespeichert.",
        "save": "Speichern"
    }
}
</i18n>