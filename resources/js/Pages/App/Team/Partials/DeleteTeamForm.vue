<template>
    <ActionSection>
        <template #title>
            {{ $t('deleteTeam') }}
        </template>

        <template #description>
            {{ $t('deleteTeam_Desc') }}
        </template>

        <template #content>
            <div class="max-w-xl text-sm text-gray-600">
                {{ $t('deleteTeam_Note') }}
            </div>
            <div class="mt-5">
                <DangerButton @click="confirmTeamDeletion">
                    {{ $t('deleteTeam') }}
                </DangerButton>
            </div>

            <!-- Delete Team Confirmation Modal -->
            <ConfirmationModal :show="confirmingTeamDeletion" @close="confirmingTeamDeletion = false">
                <template #title>
                    {{ $t('deleteTeam') }}
                </template>

                <template #content>
                    {{ $t('deleteTeam_Modal') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingTeamDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>
                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteTeam"
                    >
                        {{ $t('deleteTeam') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </ActionSection>
</template>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import ActionSection from '@/Components/ActionSection.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import DangerButton from '@/Components/DangerButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'

defineProps({
    team: Object
})

const confirmingTeamDeletion = ref(false)
const form = useForm({})

const confirmTeamDeletion = () => {
    confirmingTeamDeletion.value = true
}

const deleteTeam = () => {
    form.delete(route('team.destroy'), {
        errorBag: 'deleteTeam'
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "deleteTeam": "Delete Team",
        "deleteTeam_Desc": "Permanently delete this team.",
        "deleteTeam_Note": "Once a team is deleted, all of its resources and data will be permanently deleted. Before deleting this team, please download any data or information regarding this team that you wish to retain.",
        "deleteTeam_Modal": "Are you sure you want to delete this team? Once a team is deleted, all of its resources and data will be permanently deleted.",
        "cancel": "Cancel"
    },
    "de": {
       "deleteTeam": "Team löschen",
        "deleteTeam_Desc": "Dieses Team dauerhaft löschen.",
        "deleteTeam_Note": "Sobald ein Team gelöscht wird, werden alle seine Ressourcen und Daten dauerhaft gelöscht. Bevor Sie dieses Team löschen, laden Sie bitte alle Daten oder Informationen zu diesem Team herunter, die Sie behalten möchten.",
        "deleteTeam_Modal": "Sind Sie sicher, dass Sie dieses Team löschen möchten? Sobald ein Team gelöscht wird, werden alle seine Ressourcen und Daten dauerhaft gelöscht.",
        "cancel": "Abbrechen"
    }
}
</i18n>