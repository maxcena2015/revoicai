<template>
    <AppLayout :title="$t('teamSettings')">
        <template #pageTitle>
            {{ $t('teamSettings') }}
        </template>

        <template #content>
            <UpdateTeamNameForm :team="team" :permissions="permissions" />

            <TeamMemberManager
                class="mt-10 sm:mt-0"
                :team="team"
                :available-roles="availableRoles"
                :user-permissions="permissions"
                :regions-names="regionsNames"
                :connects-accounts-amazon="connectsAccountsAmazon"
            />

            <template v-if="permissions.canDeleteTeam && !team.personal_team">
                <SectionBorder />

                <DeleteTeamForm class="mt-10 sm:mt-0" :team="team" />
            </template>
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import DeleteTeamForm from '@/Pages/App/Team/Partials/DeleteTeamForm.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TeamMemberManager from '@/Pages/App/Team/Partials/TeamMemberManager.vue'
import UpdateTeamNameForm from '@/Pages/App/Team/Partials/UpdateTeamNameForm.vue'

defineProps({
    team: Object,
    availableRoles: Array,
    permissions: Object,
    regionsNames: Object,
    connectsAccountsAmazon: Object
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "teamSettings": "Team Settings"
    },
    "de": {
        "teamSettings": "Teameinstellungen"
    }
}
</i18n>
