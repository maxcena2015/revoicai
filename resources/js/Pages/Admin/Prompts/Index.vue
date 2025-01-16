<template>
    <AdminLayout :title="$t('prompts')">
        <template #content>
            <h3 class="mb-3 text-lg font-medium text-gray-900">
                {{ $t('systemsPrompts') }}
            </h3>

            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.prompts.add')"
                    >
                        {{ $t('createSystemPrompt') }}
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
                                    :href="route('admin.prompts.show', row.id)"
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
                                <span v-if="row.output_format?.name ?? null">
                                    {{ jobTypesName[row.output_format.job_type] }} - {{ row.output_format.name }}
                                </span>
                                <span v-else>
                                    {{ $stringFormat() }}
                                </span>
                            </template>

                            <!-- IS_ACTIVE -->
                            <template #is_active="{ row }">
                                <Switch 
                                    v-model="row.is_active"
                                    :class="[row.is_active ? 'bg-indigo-600' : 'bg-gray-200', 'flex items-center -my-1 relative h-5 w-10 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                    @click="switchIsActivePrompt(!row.is_active, row.id)"
                                >
                                    <span class="sr-only">Use setting</span>
                                    <span aria-hidden="true" :class="[row.is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                </Switch>
                            </template>

                            <!-- CREATED BY -->
                            <template #team_name="{ row }">
                                <span>
                                    {{ row.team?.name }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1.5">
                                    <Link 
                                        :href="route('admin.prompts.clone', row.id)"
                                        class="hover:text-indigo-900 mx-3"
                                        :title="$t('options.clone')"
                                    >
                                        <DocumentDuplicateIcon class="h-6 w-6" aria-hidden="true" />
                                    </Link>

                                    <button 
                                        :href="route('admin.prompts.destroy', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.delete')"
                                        @click="confirmPromptDeletion(row.id)"
                                    >
                                        <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                    </button>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <SectionBorder class="col-span-12 sm:col-span-6" />

            <h3 class="mb-3 text-lg font-medium text-gray-900">
                {{ $t('promptsDefaultText') }}
            </h3>

            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.prompts.default-text.add')"
                    >
                        {{ $t('createDefaultText') }}
                    </Link>
                </div>
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>

                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                    <Input
                        :model-value="promptsDefaultTexts?.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchPromptsDefaultText({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headingsDefaultText"
                            :data="defaultTextList"
                            row-key="id"
                            :page="filterDefaultTextParams.page"
                            :per-page="filterDefaultTextParams.perPage"
                            :field="filterDefaultTextParams.field"
                            :order-by="filterDefaultTextParams.orderBy"
                            :total="filterDefaultTextParams.total"
                            @sort-changed="filterParamsSortDefaultText"
                            @page-changed="filterParamsPageDefaultText"
                        >
                            <!-- TYPE -->
                            <template #type="{ row }">
                                <span>
                                    {{ $stringFormat(jobTypesName[row.type]) }}
                                </span>
                            </template>

                            <!-- LANG -->
                            <template #lang="{ row }">
                                <span>
                                    {{ $stringFormat(jobOutputLangs[row.lang]) }} {{ '(' + $stringFormat(row.lang).toUpperCase() + ')' }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1.5">
                                    <Link 
                                        :href="route('admin.prompts.default-text.show', row.id)"
                                        class="hover:text-indigo-900 mx-3"
                                        :title="$t('optionsDefaultText.edit')"
                                    >
                                        <PencilIcon class="h-5 w-5" aria-hidden="true" />
                                    </Link>

                                    <button 
                                        :href="route('admin.prompts.default-text.destroy', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('optionsDefaultText.delete')"
                                        @click="confirmPromptDefaultTextDeletion(row.id)"
                                    >
                                        <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                    </button>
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

            <!-- Delete Prompt Default Text Confirmation Modal -->
            <ConfirmationModal :show="confirmingPromptDefaultTextDeletion" @close="cancelPromptDefaultTextDeletion">
                <template #title>
                    {{ $t('modal.deletePromptDefaultText') }}
                </template>

                <template #content>
                    {{ $t('modal.deletePromptDefaultText_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingPromptDefaultTextDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deleteDefaultTextPrompt"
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
import SectionBorder from '@/Components/SectionBorder.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, DocumentDuplicateIcon, PencilIcon } from '@heroicons/vue/24/solid'
import { Switch } from '@headlessui/vue'

const props = defineProps({
    prompts: Object,
    promptsDefaultTexts: Object,
    jobTypesName: Object,
    jobOutputLangs: Object
})

const { t } = useI18n()

// Prompts
const promptsList = ref(props.prompts.data)
const filterParams = ref(props.prompts.params)

const headings = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'prompts.name' },
    { label: t('headings.outputFormatName'), value: 'output_format_name', sortable: true, sortValue: 'prompts.output_format_id.output_formats.name' },
    { label: t('headings.updatedAt'), value: 'updated_at', sortable: true, sortValue: 'prompts.updated_at' },
    { label: t('headings.isActive'), value: 'is_active', sortable: false, sortValue: 'prompts.is_active' },
    { label: t('headings.createdBy'), value: 'team_name', sortable: true, sortValue: 'prompts.team_id.teams.name' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchPrompts = async (newParams) => {
    await axios.get(route('admin.prompts.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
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
    if (promptDeletionId.value) {
        deleteForm.delete(route('admin.prompts.destroy', promptDeletionId.value), {
            errorBag: 'deletePrompt',
            preserveScroll: true,
            onSuccess: () => {
                searchPrompts()
                cancelPromptDeletion()
            }
        })
    }
}

const switchIsActivePromptForm = useForm({ _method: 'PUT'})

const switchIsActivePrompt = (isActive, promptId) => {
    switchIsActivePromptForm.transform(data => ({
        ...data,
        is_active: isActive
    })).post(route('admin.prompts.switch-is-active', promptId), {
        errorBag: 'switchIsActivePromptForm',
        preserveScroll: true,
        onSuccess: () => {
            searchPrompts()
        }
    })
}

// Prompts Default Text
const defaultTextList = ref(props.promptsDefaultTexts.data)
const filterDefaultTextParams = ref(props.promptsDefaultTexts.params)

const headingsDefaultText = [
    { label: t('headingsDefaultText.name'), value: 'name', sortable: true, sortValue: 'name' },
    { label: t('headingsDefaultText.type'), value: 'type', sortable: true, sortValue: 'type' },
    { label: t('headingsDefaultText.lang'), value: 'lang', sortable: true, sortValue: 'lang' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchPromptsDefaultText = async (newParams) => {
    await axios.get(route('admin.prompts.default-text.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        defaultTextList.value = response.data.promptsDefaultTexts.data
        filterDefaultTextParams.value = response.data.promptsDefaultTexts.params
    })
}

const filterParamsPageDefaultText = (page) => {
    searchPromptsDefaultText({ page: page })
}

const filterParamsSortDefaultText = (sort) => {
    searchPromptsDefaultText({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingPromptDefaultTextDeletion = ref(false)
const promptDefaultTextDeletionId = ref(null)

const confirmPromptDefaultTextDeletion = (promptDefaultTextId) => {
    confirmingPromptDefaultTextDeletion.value = true
    promptDefaultTextDeletionId.value = promptDefaultTextId
}

const cancelPromptDefaultTextDeletion = () => {
    confirmingPromptDefaultTextDeletion.value = false
    promptDefaultTextDeletionId.value = null
}

const deleteDefaultTextForm = useForm({})

const deleteDefaultTextPrompt = () => {
    if (promptDefaultTextDeletionId.value) {
        deleteDefaultTextForm.delete(route('admin.prompts.default-text.destroy', promptDefaultTextDeletionId.value), {
            errorBag: 'deletePrompt',
            preserveScroll: true,
            onSuccess: () => {
                searchPromptsDefaultText()
                cancelPromptDefaultTextDeletion()
            }
        })
    }
}

</script>

<i18n lang="json">
{
    "en": {
        "prompts": "Prompts",
        "systemsPrompts": "System Prompts",
        "createSystemPrompt": "Create new system prompt",
        "promptsDefaultText": "Default text Prompts",
        "createDefaultText": "Create default text",
        "search": "Search",
        "headings": {
            "name": "Name",
            "outputFormatName": "Output format",
            "updatedAt": "Last updated",
            "isActive": "Is Active",
            "createdBy": "Created by",
            "options": "Options"
        },
        "headingsDefaultText": {
            "name": "Name",
            "type": "Type",
            "lang": "Language"
        },
        "options": {
            "edit": "Edit Prompt",
            "clone": "Clone Prompt",
            "delete": "Delete Prompt"
        },
        "optionsDefaultText":{
            "edit": "Edit Default Text",
            "delete": "Delete Default Text"
        },
        "modal": {
            "deletePrompt": "Delete Prompt",
            "deletePrompt_Sure": "Are you sure you want to delete this prompt?",
            "deletePromptDefaultText": "Delete Default Text",
            "deletePromptDefaultText_Sure": "Are you sure you want to delete this default text?"
        },
        "yes": "Yes",
        "no": "No"
    },
    "de": {
        "prompts": "Prompts",
        "systemsPrompts": "System-Prompts",
        "createSystemPrompt": "Neuen System-Prompt erstellen",
        "promptsDefaultText": "Standard-Textaufforderungen",
        "createDefaultText": "Standardtext erstellen",
        "search": "Suchen",
        "headings": {
            "outputFormatName": "Output Format",
            "updatedAt": "Zuletzt aktualisiert",
            "isActive": "Ist aktiv",
            "createdBy": "Erstellt von",
            "options": "Optionen"
        },
        "headingsDefaultText": {
            "name": "Name",
            "type": "Typ",
            "lang": "Sprache"
        },
        "options": {
            "edit": "Prompt bearbeiten",
            "clone": "Duplizieren",
            "delete": "Prompt löschen"
        },
        "optionsDefaultText": {
            "edit": "Standardtext bearbeiten",
            "delete": "Standardtext löschen"
        },
        "modal": {
            "deletePrompt": "Prompt löschen",
            "deletePrompt_Sure": "Möchten Sie diesen Prompt wirklich löschen?",
            "deletePromptDefaultText": "Standardtext löschen",
            "deletePromptDefaultText_Sure": "Möchtest du diesen Standardtext wirklich löschen?"
        },
        "yes": "Ja",
        "no": "Nein"
    }
}
</i18n>