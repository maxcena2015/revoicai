<template>
    <AppLayout :title="$t('jobs')">
        <template #pageTitle>
            {{ $t('jobs') }}
        </template>
        
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto justify-start items-center">
                    <Link
                        class="w-auto inline-flex rounded-md px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm bg-indigo-600 hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('jobs.job.from-file')"
                    >
                        {{ $t('addJobFromFile') }}
                    </Link>
                    <Link
                        class="w-auto inline-flex rounded-md ml-4 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm bg-indigo-600 hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('jobs.job.addSingle')"
                    >
                        {{ $t('createSingleJob') }}
                    </Link>
                </div>
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input
                        id="s"
                        :model-value="jobs?.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchJobs({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>
            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="jobsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- JON NAME -->
                            <template #job_name="{ row }">
                                <Link 
                                    :href="route('jobs.job.show', row.id)"
                                    class="text-indigo-600 hover:text-indigo-900 block truncate sm:max-w-[180px]"
                                    variant="secondary"
                                >
                                    {{ row.name }}
                                </Link>
                            </template>

                            <!-- LAST_DATE -->
                            <template #last_date="{ row }">
                                <span v-if="row.started_at">
                                    {{ $dateLongFormat(row.started_at, 'h') }}
                                </span>

                                <span v-else>
                                    {{ $dateLongFormat(row.updated_at, 'h') }}
                                </span>
                            </template>

                            <!-- OUTPUT FORMAT -->
                            <template #output_format="{ row }">
                                <span v-if="row.prompt?.output_format ?? null">
                                    {{ row.type_name }} - {{ row.prompt.output_format.name }}
                                </span>

                                <span v-else>
                                    {{ $stringFormat() }}
                                </span>
                            </template>

                            <!-- OUTPUT_LANG_NAME -->
                            <template #output_lang_name="{ row }">
                                {{ row.output_lang_name }}
                            </template>

                            <!-- STATUS -->
                            <template #status_name="{ row }">
                                <JobStatus :job="row" />
                            </template>

                            <!-- CREATED BY -->
                            <template #created_by="{ row }">
                                <span>
                                    {{ row.user?.name }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="relative whitespace-nowrap pr-4 text-left text-sm">
                                    <Link 
                                        v-if="( row.status == window.JOB_STATUS_CANCEL || row.status == window.JOB_STATUS_FINISH ) && ( row.prompt?.output_format?.id ?? null)"
                                        :href="route('listings.output-format.index', { output_format: row.prompt.output_format.id, job: row.id })"
                                        class="text-indigo-600 hover:text-indigo-900"
                                        variant="secondary"
                                    >
                                        {{ $t('showListings') }}
                                    </Link>

                                    <span v-else class="text-gray-400">
                                        {{ $t('showListings') }}
                                    </span>

                                    <Link 
                                        v-if="row.status == window.JOB_STATUS_RUN"
                                        :href="route('jobs.job.cancel', row.id)"
                                        class="ml-3 text-indigo-600 hover:text-indigo-900"
                                        variant="secondary"
                                    >
                                        {{ $t('cancel') }}
                                    </Link>

                                    <span v-else class="ml-3 text-gray-400">
                                        {{ $t('cancel') }}
                                    </span>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>
        </template>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import { useRefresh } from '@/Composables'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import AppLayout from '@/Layouts/AppLayout.vue'
import Table from '@/Components/Table.vue'
import JobStatus from '@/Components/JobStatus.vue'
import Input from '@/Components/Input.vue'

const props = defineProps({
    jobs: Object
})

const jobsList = ref(props.jobs.data)
const filterParams = ref(props.jobs.params)

const searchJobs = async (newParams = {}) => {
    await axios.get(route('jobs.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        jobsList.value = response.data.jobs.data
        filterParams.value = response.data.jobs.params
    })
}

const filterParamsPage = (page) => {
    searchJobs({ page: page })
}

const filterParamsSort = (sort) => {
    searchJobs({ field: sort.field, orderBy: sort.orderBy })
}

const { t } = useI18n()

const headings = [
    { label: t('headings.name'), value: 'job_name', sortable: true, sortValue: 'jobs_revoic.name' },
    { label: t('headings.date'), value: 'last_date', sortable: true, sortValue: 'jobs_revoic.updated_at' },
    { label: t('headings.totalItems'), value: 'total_items', sortable: true, sortValue: 'jobs_revoic.total_items' },
    { label: t('headings.type'), value: 'output_format', sortable: true, sortValue: 'jobs_revoic.type' },
    { label: t('headings.outputLanguage'), value: 'output_lang_name', sortable: true, sortValue: 'jobs_revoic.output_lang' },
    { label: t('headings.status'), value: 'status_name', sortable: true, sortValue: 'jobs_revoic.status' },
    { label: t('headings.createdBy'), value: 'created_by', sortable: false, sortValue: '' },
    { label: t('headings.options'), value: 'options' }
]

useRefresh(() => jobsList.value.filter(job => job.status == window.JOB_STATUS_RUN).length, searchJobs, 5000)

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "jobs": "Existing jobs",
        "addJobFromFile": "Create batch job from file",
        "createSingleJob": "Create single listing",
        "search": "Search",
        "headings": {
            "name": "Job name",
            "date": "Date",
            "totalItems": "Listings",
            "type": "Output format",
            "outputLanguage": "Output language",
            "status": "Status",
            "createdBy": "Created by",
            "options": "Options"
        },
        "statuses": {
            "draft": "Draft",
            "cancel": "Canceled",
            "run": "Running",
            "finish": "Finished"
        },
        "showListings": "Show listings",
        "cancel": "Cancel"
    },
    "de": {
        "jobs": "Bestehende Jobs",
        "addJobFromFile": "Mehrere Listings aus einer Datei erstellen",
        "createSingleJob": "Einzelnes Listing erstellen",
        "search": "Suchen",
        "headings": {
            "name": "Jobname",
            "date": "Datum",
            "totalItems": "Listings",
            "type": "Ausgabeformat",
            "outputLanguage": "Ausgabesprache",
            "createdBy": "Erstellt von",
            "options": "Optionen"
        },
        "statuses": {
            "draft": "Entwurf",
            "cancel": "Abgebrochen",
            "run": "In Arbeit",
            "finish": "Fertig"
        },
        "showListings": "Listings anzeigen",
        "cancel": "Abbrechen"
    }
}
</i18n>