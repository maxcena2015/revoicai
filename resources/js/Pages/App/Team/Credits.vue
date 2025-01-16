<template>
    <AppLayout :title="$t('teamCredits')">
        <template #pageTitle>
            {{ $t('teamCredits') }}
        </template>
        
        <template #content>
            Team ({{ team.name }}) Credits Page
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    team: Object
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "teamCredits": "Team credits"
    },
    "de": {
        "teamCredits": "Team-Credits"
    }
}
</i18n>