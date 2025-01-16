<template>
    <AppLayout :title="$t('listings')">
        <template #pageTitle>
            {{ $t('listings') }}
        </template>
        
        <template #content>
            <OutputFormatsTabs :listings-group-by-output-format="listingsGroupByOutputFormat" :job-types-names="jobTypesNames" />
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import OutputFormatsTabs from '@/Pages/App/Listings/OutputFormatsTabs.vue'

defineProps({
    listingsGroupByOutputFormat: Object,
    jobTypesNames: Object
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "listings": "Listings"
    },
    "de": {
        "listings": "Listings"
    }
}
</i18n>