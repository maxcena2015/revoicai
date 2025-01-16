<template>
    <span>
        <span
            :class="{
                'text-status-finish': job.status == window.JOB_STATUS_FINISH,
                'text-status-run': job.status == window.JOB_STATUS_RUN,
                'text-status-cancel': job.status == window.JOB_STATUS_CANCEL,
                'text-status-draft': job.status == window.JOB_STATUS_DRAFT
            }"
        >
            {{ $t('statuses.' + job.status_name) }}
        </span>
        <span v-if="job.status == window.JOB_STATUS_RUN" class="relative inline-flex h-3 w-3 ml-2 pt-0.5">
            <span class="absolute animate-ping inline-flex h-full w-full rounded-full bg-status-run opacity-75" />
            <span class="absolute inline-flex h-full w-full rounded-full bg-status-run" />
        </span>
        <span v-if="job.status == window.JOB_STATUS_RUN" class="ml-2 text-gray-400 text-xs">
            {{ job.successful_items ?? 0 }} / {{ job.total_items }}
        </span>
    </span>
</template>

<script setup>
defineProps({
    job: Object
})
</script>
