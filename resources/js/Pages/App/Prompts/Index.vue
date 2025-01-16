<template>
    <AppLayout :title="$t('prompts')">
        <template #pageTitle>
            {{ $t('prompts') }}
        </template>

        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto justify-start items-center">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('prompts.add')"
                    >
                        {{ $t('createNewPrompt') }}
                    </Link>
                </div>

                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input
                        :model-value="prompts?.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchPrompts({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="promptsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- NAME -->
                            <template #name="{ row }">
                                <Link 
                                    :href="route('prompts.show', row.id)"
                                    class="text-indigo-600 hover:text-indigo-900 block truncate sm:max-w-[180px]"
                                    variant="secondary"
                                >
                                    {{ row.name }}
                                </Link>
                            </template>

                            <!-- UPDATED AT -->
                            <template #updated_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.updated_at, 'h') }}
                                </span>
                            </template>

                            <!-- OUTPUT FORMAT NAME -->
                            <template #output_format_name="{ row }">
                                <span v-if="row.output_format?.name">
                                    {{ jobTypesName[row.output_format.job_type] ?? $stringFormat() }} - {{ row.output_format.name }}
                                </span>

                                <span v-else>
                                    {{ $stringFormat() }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 -my-0.5 text-right text-sm">
                                    <Link 
                                        :href="route('prompts.clone', row.id)"
                                        class="hover:text-indigo-900 mx-3"
                                        :title="$t('options.clone')"
                                    >
                                        <DocumentDuplicateIcon class="h-6 w-6" aria-hidden="true" />
                                    </Link>

                                    <button 
                                        v-if="!row.is_system"
                                        :href="route('prompts.destroy', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.delete')"
                                        @click="confirmPromptDeletion(row.id)"
                                    >
                                        <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                    </button>

                                    <template v-else>
                                        <TrashIcon class="text-gray-300 h-6 w-6" aria-hidden="true" />
                                    </template>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <!-- Delete Prompt Confirmation Modal -->
            <ConfirmationModal :show="confirmingPromptDeletion" @close="cancelPromptDeletion">
                <template #title>
                    {{ $t('modal.deletePrompt') }}
                </template>

                <template #content>
                    {{ $t('modal.deletePrompt_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingPromptDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deletePrompt"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, DocumentDuplicateIcon } from '@heroicons/vue/24/solid'
import AppLayout from '@/Layouts/AppLayout.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import DangerButton from '@/Components/DangerButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'

const props = defineProps({
    prompts: Object,
    jobTypesName: Object
})

const promptsList = ref( props.prompts.data )
const filterParams = ref( props.prompts.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'prompts.name' },
    { label: t('headings.outputFormatName'), value: 'output_format_name', sortable: true, sortValue: 'prompts.output_format_id.output_formats.name' },
    { label: t('headings.updatedAt'), value: 'updated_at', sortable: true, sortValue: 'prompts.updated_at' },
    { label: t('headings.createdBy'), value: 'created_by', sortable: true, sortValue: 'prompts.team_id.teams.name' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchPrompts = async (newParams) => {
    await axios.get(route('prompts.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        promptsList.value = null
        promptsList.value = response.data.prompts.data
        filterParams.value = response.data.prompts.params
    })
}

const filterParamsPage = (page) => {
    searchPrompts({ page: page })
}

const filterParamsSort = (sort) => {
    searchPrompts({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingPromptDeletion = ref(false)
const promptDeletionId = ref(null)

const confirmPromptDeletion = (promptId) => {
    confirmingPromptDeletion.value = true
    promptDeletionId.value = promptId
}

const cancelPromptDeletion = () => {
    confirmingPromptDeletion.value = false
    promptDeletionId.value = null
}

const deleteForm = useForm({})

const deletePrompt = () => {
    if(promptDeletionId.value){
        deleteForm.delete(route('prompts.destroy', promptDeletionId.value), {
            errorBag: 'deletePrompt',
            preserveScroll: true,
            onSuccess: () => { 
                searchPrompts() 
                cancelPromptDeletion()
            }
        })
    }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "headings": {
            "name": "Name",
            "outputFormatName": "Output Format",
            "updatedAt": "Last updated",
            "createdBy": "Created by",
            "options": "Options"
        },
        "options": {
            "edit": "Edit Prompt",
            "clone": "Clone Prompt",
            "delete": "Delete Prompt"
        },
        "prompts": "Prompts",
        "createNewPrompt": "Create new prompt",
        "search": "Search",
        "modal": {
            "deletePrompt": "Delete Prompt",
            "deletePrompt_Sure": "Are you sure to delete the Prompt?"
        },
        "cancel": "Cancel",
        "delete": "Delete"
    },
    "de": {
        "headings": {
            "name": "Bezeichnung",
            "outputFormatName": "Ausgabeformat",
            "updatedAt": "Letzte Aktualisierung",
            "createdBy": "Erstellt von",
            "options": "Optionen"
        },
        "options": {
            "edit": "Prompt bearbeiten",
            "clone": "Duplizieren",
            "delete": "Prompt löschen"
        },
        "prompts": "Prompts",
        "createNewPrompt": "Neuen Prompt erstellen",
        "search": "Suchen",
        "modal": {
            "deletePrompt": "Prompt löschen",
            "deletePrompt_Sure": "Möchten Sie diesen Prompt wirklich löschen?"
        },
        "cancel": "Abbruch",
        "delete": "Prompt löschen"
    }
}
</i18n>