<template>
    <AppLayout :title="$t('createTeam')">
        <template #pageTitle>
            {{ $t('createTeam') }}
        </template>

        <template #content>
            <CreateTeamForm />
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import CreateTeamForm from '@/Pages/App/Team/Partials/CreateTeamForm.vue'

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "createTeam": "Create Team"
    },
    "de": {
        "createTeam": "Team erstellen"
    }
}
</i18n>