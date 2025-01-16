<template>
    <span>
        <span
            :class="{
                'text-status-finish': freeLsting.status == window.FREE_LISTING_STATUS_FINISH,
                'text-status-run': freeLsting.status == window.FREE_LISTING_STATUS_RUN,
                'text-status-cancel': freeLsting.status == window.FREE_LISTING_STATUS_CANCEL
            }"
        >
            {{ $t('statuses.' + freeLsting.status_name) }}
        </span>
        <span v-if="freeLsting.status == window.FREE_LISTING_STATUS_RUN" class="relative inline-flex h-3 w-3 ml-2 pt-0.5">
            <span class="absolute animate-ping inline-flex h-full w-full rounded-full bg-status-run opacity-75" />
            <span class="absolute inline-flex h-full w-full rounded-full bg-status-run" />
        </span>
    </span>
</template>

<script setup>
import { useI18n } from 'vue-i18n'

defineProps({
    freeLsting: Object
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "statuses": {
            "cancel": "Canceled",
            "run": "Running",
            "finish": "Finished"
        }
    }, 
    "de": {
        "statuses": {
            "cancel": "Abgebrochen",
            "run": "In Arbeit",
            "finish": "Fertig"
        }
    }
}
</i18n>