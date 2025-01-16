<template>
    <AppLayout :title="title">
        <template #pageTitle>
            {{ $t('billing') }}
        </template>
        
        <template #content>
            Content Billing
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    title: String
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "billing": "Billing"
    },
    "de": {
        "billing": "Abrechnung"
    }
}
</i18n>