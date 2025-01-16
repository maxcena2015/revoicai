<template>
    <AppLayout :title="$t('apiTokens')">
        <template #pageTitle>
            {{ $t('apiTokens') }}
        </template>
        
        <template #content>
            <ApiTokenManager
                :tokens="tokens"
                :available-permissions="availablePermissions"
                :default-permissions="defaultPermissions"
            />
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import ApiTokenManager from '@/Pages/API/Partials/ApiTokenManager.vue'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    tokens: Array,
    availablePermissions: Array,
    defaultPermissions: Array
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "apiTokens": "API Tokens"
    },
    "de": {
        "apiTokens": "API-Tokens"
    }
}
</i18n>