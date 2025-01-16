<template>
    <AdminLayout :title="$t('deletedJobs')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto" />
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input 
                        :model-value="deletedJobs?.params.s"
                        type="text" class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchUsers({ s: $event.target.value, page: 1 })" 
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
                        </Table>
                    </div>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { useI18n } from 'vue-i18n'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import JobStatus from '@/Components/JobStatus.vue'

const props = defineProps({
    deletedJobs: Object
})

const jobsList = ref(props.deletedJobs.data)
const filterParams = ref(props.deletedJobs.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'jobs_revoic.name' },
    { label: t('headings.date'), value: 'last_date', sortable: true, sortValue: 'jobs_revoic.updated_at' },
    { label: t('headings.totalItems'), value: 'total_items', sortable: true, sortValue: 'jobs_revoic.total_items' },
    { label: t('headings.type'), value: 'output_format', sortable: true, sortValue: 'jobs_revoic.type' },
    { label: t('headings.status'), value: 'status_name', sortable: true, sortValue: 'jobs_revoic.status' },
    { label: t('headings.createdBy'), value: 'created_by', sortable: false, sortValue: '' }
]

const searchUsers = async (newParams) => {
    await axios.get(route('admin.jobs.deleted.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        jobsList.value = response.data.deletedJobs.data
        filterParams.value = response.data.deletedJobs.params
    })
}

const filterParamsPage = (page) => {
    searchUsers({ page: page })
}

const filterParamsSort = (sort) => {
    searchUsers({ field: sort.field, orderBy: sort.orderBy })
}

</script>

<i18n lang="json">
{
    "en": {
        "deletedJobs": "Deleted Jobs",
        "search": "Search",
        "headings": {
            "name": "Job name",
            "date": "Date",
            "totalItems": "Listings",
            "type": "Output format",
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
        "yes": "Yes",
        "no": "No",
        "show": "Show",
        "verified": "Verified",
        "notVerified": "Not Verified"
    },
    "de": {
        "deletedJobs": "Gelöschte Jobs",
        "search": "Suchen",
        "headings": {
            "isAdmin": "Ist Admin",
            "isEmailVerified": "E-Mail-Adresse bestätigt",
            "currentTeam": "Aktuelles Team",
            "createdAt": "Erstellt am"
        },
        "statuses": {
            "draft": "Entwurf",
            "cancel": "Abgebrochen",
            "run": "In Arbeit",
            "finish": "Fertig"
        },
        "yes": "Ja",
        "no": "Nein",
        "show": "Anzeigen",
        "verified": "Verifiziert",
        "notVerified": "Nicht verifiziert"
    }
}
</i18n>