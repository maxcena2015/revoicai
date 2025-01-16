<template>
    <div class="col-span-12 sm:col-span-6">
        {{ desc }} 
        <span 
            v-if="[window.JOB_STATUS_FINISH, window.JOB_STATUS_CANCEL].includes(jobData.status)"
            class="ml-1 font-bold"
        >
            {{ $t('showListings') + '.' }}
        </span>
    </div>
    <div class="col-span-12 sm:col-span-6 mt-1">
        <div class="w-full sm:w-1/2 bg-gray-300 rounded-full h-3">
            <div 
                class="h-full rounded-full"
                :class="jobData.status == window.JOB_STATUS_CANCEL? 'bg-gray-500': 'bg-status-finish'"
                :style="'width:' + progress + '%'"
            />
        </div>
    </div>
    

    <div class="col-span-12 sm:col-span-6 mt-6">
        <slot name="content" />

        <div class="col-span-12 sm:col-span-6 my-2.5">
            {{ successfulItems }} of {{ $t('listingsAreFinished', jobData.total_items) }}
        </div>

        <div class="col-span-12 sm:col-span-6">
            <Link
                v-if="successfulItems > 0 && [window.JOB_STATUS_FINISH, window.JOB_STATUS_CANCEL].includes(jobData.status)"
                class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                :href="route('listings.output-format.index', { output_format: outputFormatId, job: jobData.id })"
            >
                {{ $t('showListings') }}
            </Link>

            <span v-else class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1 text-center text-sm font-semibold text-white shadow-sm opacity-30">
                {{ $t('showListings') }}
            </span>

            <Link
                v-if="[window.JOB_STATUS_RUN].includes(jobData.status)"
                class="ml-4 w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                :href="route('jobs.job.cancel', jobData.id)"
            >
                {{ $t('cancelJob') }}
            </Link>

            <span v-else class="ml-4 w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1 text-center text-sm font-semibold text-white shadow-sm opacity-30">
                {{ $t('cancelJob') }}
            </span>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'

defineProps({
    jobData: Object,
    desc: String,
    progress: Number,
    successfulItems: Number,
    outputFormatId:  Number || null
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "showListings": "Show Listings",
        "cancelJob": "Cancel",
        "listingsAreFinished": "no listings finished | {count} listing is finished | {count} listings are finished"
    },
    "de": {
        "showListings": "Listings anzeigen",
        "cancelJob": "Abbrechen",
        "listingsAreFinished": "Keine Listings fertiggestellt | {count} Listing ist fertiggestellt | {count} Listings sind fertiggestellt"
    }
}
</i18n>
