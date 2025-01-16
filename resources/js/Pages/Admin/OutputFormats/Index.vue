<template>
    <AdminLayout :title="$t('outputFormats')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.output-formats.add')"
                    >
                        {{ $t('createNewOutputFormat') }}
                    </Link>
                </div>
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>

                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                    <Input 
                        :model-value="outputFormats?.params.s" 
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchOutputFormats({ s: $event.target.value, page: 1 })"
                    />
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table 
                            :headings="headings"
                            :data="outputFormatsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- STATUS -->
                            <template #status="{ row }">
                                <div
                                    v-if="row.status"
                                    class="text-link-blue"
                                >
                                    {{ $t('active') }}
                                </div>

                                <div v-else class="text-gray-400">
                                    {{ $t('inactive') }}
                                </div>
                            </template>
                            
                            <!-- JOB_TYPE -->
                            <template #job_type="{ row }">
                                <span>
                                    {{ jobTypes[row.job_type] }}
                                </span>
                            </template>

                            <!-- CREATED BY -->
                            <template #created_by="{ row }">
                                <span>
                                    {{ row.team?.name }}
                                </span>
                            </template>

                            <!-- COUNT FIELDS -->
                            <template #count_fields="{ row }">
                                <span>
                                    {{ row.fields?.length ?? 0 }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-0.5">
                                    <Link 
                                        :href="route('admin.output-formats.show', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.edit')"
                                    >
                                        <PencilSquareIcon class="h-6 w-6" aria-hidden="true" />
                                    </Link>

                                    <template v-if="row.status">
                                        <span :title="$t('statusIsActive')">
                                            <TrashIcon class="h-6 w-6 text-gray-300 cursor-not-allowed ml-2" aria-hidden="true" />
                                        </span>
                                    </template>

                                    <template v-else>
                                        <button 
                                            class="hover:text-indigo-900 ml-2"
                                            :title="$t('options.delete')"
                                            @click="confirmOutputFormatDeletion(row.id)"
                                        >
                                            <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <!-- Delete Output Type Confirmation Modal -->
            <ConfirmationModal
                :show="confirmingOutputFormatDeletion"
                @close="cancelOutputFormatDeletion"
            >
                <template #title>
                    {{ $t('modal.deleteOutputFormat') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteOutputFormat_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="confirmingOutputFormatDeletion = false"
                    >
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deleteOutputFormat"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, PencilSquareIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    outputFormats: Object,
    jobTypes: Object,
    jobOutputLangs: Object
})

const outputFormatsList = ref(props.outputFormats.data)
const filterParams = ref(props.outputFormats.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'output_formats.name' },
    { label: t('headings.description'), value: 'description', sortable: true, sortValue: 'output_formats.description' },
    { label: t('headings.status'), value: 'status', sortable: true, sortValue: 'output_formats.status' },
    { label: t('headings.jobType'), value: 'job_type', sortable: true, sortValue: 'output_formats.job_type' },
    { label: t('headings.createdBy'), value: 'created_by', sortable: true, sortValue: 'output_formats.team_id.teams.name' },
    { label: t('headings.countFields'), value: 'count_fields', sortable: false, sortValue: '' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchOutputFormats = async (newParams) => {
    await axios.get(route('admin.output-formats.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        outputFormatsList.value = response.data.outputFormats.data
        filterParams.value = response.data.outputFormats.params
    })
}

const filterParamsPage = (page) => {
    searchOutputFormats({ page: page })
}

const filterParamsSort = (sort) => {
    searchOutputFormats({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingOutputFormatDeletion = ref(false)
const outputFormatDeletionId = ref(null)

const confirmOutputFormatDeletion = (outputFormatId) => {
    confirmingOutputFormatDeletion.value = true
    outputFormatDeletionId.value = outputFormatId
}
const cancelOutputFormatDeletion = () => {
    confirmingOutputFormatDeletion.value = false
    outputFormatDeletionId.value = null
}
const deleteForm = useForm({})
const deleteOutputFormat = () => {
    if (outputFormatDeletionId.value) {
        deleteForm.delete(route('admin.output-formats.destroy', outputFormatDeletionId.value), {
            errorBag: 'deleteOutputFormat',
            preserveScroll: true,
            onSuccess: () => {
                searchOutputFormats()
                cancelOutputFormatDeletion()
            }
        })
    }
}

</script>

<i18n lang="json">
{
    "en": {
        "headings": {
            "name": "Name",
            "description": "Description",
            "status": "Status",
            "jobType": "Job type",
            "createdBy": "Created by",
            "countFields": "Output fields",
            "options": "Options"
        },
        "options": {
            "edit": "Edit output format",
            "delete": "Delete output format"
        },
        "statusIsActive": "Status is active!",
        "outputFormats": "Output formats",
        "createNewOutputFormat": "Create new output format",
        "search": "Search",
        "modal": {
            "deleteOutputFormat": "Delete output format",
            "deleteOutputFormat_Sure": "Are you sure you want to delete the output format?"
        },
        "active": "Active",
        "inactive": "Inactive",
        "cancel": "Cancel",
        "delete": "Delete"
    },
    "de": {
        "headings": {
            "description": "Beschreibung",
            "createdBy": "Erstellt von",
            "jobType": "Job-Typ",
            "countFields": "Ausgabefelder",
            "options": "Optionen"
        },
        "options": {
            "edit": "Ausgabeformat bearbeiten",
            "delete": "Ausgabeformat löschen"
        },
        "statusIsActive": "Status ist aktiv!",
        "outputFormats": "Ausgabeformat",
        "createNewOutputFormat": "Neues Ausgabeformat erstellen",
        "search": "Suchen",
        "modal": {
            "deleteOutputFormat": "Prompt löschen",
            "deleteOutputFormat_Sure": "Möchten Sie diesen Prompt wirklich löschen?"
        },
        "active": "Aktiv",
        "inactive": "Inaktiv",
        "cancel": "Abbrechen",
        "delete": "Prompt löschen"
    }
}
</i18n>