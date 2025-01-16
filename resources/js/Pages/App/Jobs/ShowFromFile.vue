<template>
    <AppLayout :title="$t('updateJobFile')">
        <template #pageTitle>
            {{ job.name }}
            <span class="italic text-xs text-gray-400">- {{ $t('statusDraft') }}</span>
        </template>

        <template #pageTitleDescription>
            <div class="mt-2 text-sm text-gray-500">
                {{ $t('updateJobFile_Desc') }}
            </div>
        </template>

        <template #content>
            <FormFullSection @submitted="updateFromFile">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>1.</span> {{ $t('selectName') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('jobName_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-2">
                            <!-- Name -->
                            <div class="col-span-6 sm:col-span-4">
                                <TextInput
                                    id="name"
                                    v-model="formJob.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    autocomplete="off"
                                />
                                <InputError :message="formJob.errors.name" class="mt-2" />

                                <p class="mt-3 text-sm text-gray-400">
                                    {{ $t('jobName_Note') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>2.</span> {{ $t('selectedPrompt') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('selectedPrompt_Desc') }}
                        </p>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <div class="grid grid-cols-6 gap-2">
                            <!-- Prompts -->
                            <div class="col-span-12 sm:col-span-4">
                                <SelectForm
                                    id="job-prompt"
                                    v-model="formJob.prompt_id"
                                    :options="promptsOptions"
                                    name="prompt"
                                    disabled="true"
                                />
                            </div>
                        </div>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>3.</span> {{ $t('uploadFileData') }}
                        </h3>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <a
                            v-loading="downloadingFile"
                            class="mt-0 mb-2 py-2 inline-block text-sm font-black items-top hover:underline"
                            href=""
                            @click.prevent="downloadExcelFile"
                        >
                            {{ job.file_name }}
                            <CheckIcon class="h-4 w-4 stroke-3 inline-flex rounded bg-main text-white p-0.5 ml-2" aria-hidden="true" />
                        </a>
                        <InputError :message="errorFileNotFound" class="mt-2" />
                    </div>

                    <template v-if="formJob.items">
                        <div class="col-span-12 sm:col-span-6">
                            <p class="my-3 text-sm text-gray-400">
                                {{ $t('selectPlaceholders_Desc') }}
                            </p>
                        </div>

                        <div class="col-span-12 sm:col-span-6 overflow-hidden">
                            <p class="mb-2 text-sm font-black">
                                {{ $t('selectPlaceholders_Note_1', formJob.items.length) }} {{ $t('selectPlaceholders_Note_2', formJob.items.length) }}
                                <template v-if="formJob.items.length > showItemsCount">
                                    {{ $t('selectPlaceholders_Note_3', showItemsCount) }}
                                </template>

                                <InputError v-if="!isEnoughTeamCreditsForJob" :message="errorMessageCredits" class="italic" />
                            </p>

                            <!-- Table -->
                            <TableJobItems
                                :items="formJob.items"
                                :headings="tableData.headings"
                                :keys="tableData.keys"
                                :placeholders-title="tableData.placeholdersTitle"
                                :count="showItemsCount" class="overflow-x-auto"
                            />

                            <div v-if="formJob.items.length > showItemsCount" class="mt-2 text-sm flex justify-end">
                                <SecondaryButton
                                    class="ml-3 text-link-blue underline p-0 normal-case border-0 hover:bg-transparent hover:no-underline hover:text-main focus:ring-0 focus:ring-offset-0 focus:ring-transparent"
                                    variant="outline-primary"
                                    @click="getMoreItems"
                                >
                                    {{ $t('showMore') }}
                                </SecondaryButton>
                            </div>
                        </div>

                        <template v-if="blacklistForFields">
                            <div class="col-span-12 sm:col-span-6 overflow-hidden">
                                <InputLabel
                                    for="blacklists-selected"
                                    class="mt-6 block font-medium text-sm text-gray-700"
                                    :value="$t('blacklist')"
                                />

                                <div class="grid grid-cols-6 gap-2">
                                    <div class="col-span-12 sm:col-span-3">
                                        <!-- Blacklists options -->
                                        <div class="col-span-1">
                                            <SelectForm
                                                id="blacklists-selected"
                                                v-model="blacklistsSelected"
                                                :options="blacklistsOptions"
                                                :disabled="blacklistsSelected == window.BLACKLIST_USE_COLUMN_ITEMS"
                                                name="blacklists_selected"
                                                class="mt-3 disabled:opacity-50"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <p v-if="blacklistsSelected !== null" class="mt-3 mb-1 text-sm text-gray-400">
                                    {{ blacklistDesc }}
                                </p>

                                <template v-if="blacklistsSelected > window.BLACKLIST_USE_CUSTOM_ITEMS">
                                    <div
                                        v-if="blacklistSelectedItems?.length > 0 ?? false"
                                        class="w-full mt-2 p-1 border border-gray-300 rounded-md"
                                    >
                                        <span
                                            v-for="(value, key) in blacklistSelectedItems" :key="key"
                                            class="inline-flex m-1 items-center gap-x-1.5 rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10"
                                        >
                                            {{ value }}
                                        </span>
                                    </div>
                                </template>

                                <template v-if="blacklistsSelected === window.BLACKLIST_USE_CUSTOM_ITEMS">
                                    <textarea
                                        id="blacklist"
                                        v-model="customBlacklist"
                                        rows="3"
                                        class="block w-full resize-y rounded-md border-0 p-2 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        :placeholder="$t('placeholderBlacklist')"
                                    />
                                </template>
                            </div>
                        </template>
                    </template>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>4.</span> {{ $t('selectLanguageJob') }}
                        </h3>
                    </div>

                    <!-- OUTPUT LANG -->
                    <div class="col-span-12 sm:col-span-1">
                        <SelectForm
                            id="job-output-lang"
                            v-model="formJob.output_lang"
                            :options="outputLangsOptions"
                            name="output_lang"
                            class="mt-3"
                        />
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <InputError :message="formJob.errors.output_lang" class="mt-2" />
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>5.</span> {{ $t('startJob') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('startJob_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-2">
                            <!-- CHECKBOX AGREE -->
                            <div class="col-span-6 flex items-center justify-start">
                                <input
                                    id="job-agree-checked"
                                    v-model="canStartJob"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    type="checkbox"
                                >
                                <InputLabel class="ml-2 flex-inline" for="job-agree-checked" :value="$t('checkboxAgree')" />
                            </div>

                            <InputError v-if="!isEnoughTeamCreditsForJob" :message="errorMessageCredits" class="mt-2 italic col-span-6" />
                        </div>
                    </div>
                </template>

                <template #actions>
                    <!-- SUBMIT -->
                    <div class="flex w-full items-center justify-between">
                        <div class="inline-flex">
                            <SecondaryButton class="inline-flex mr-3" @click="updateFromFile">
                                {{ $t('updateAsDraft') }}
                            </SecondaryButton>

                            <PrimaryButton
                                class="inline-flex disabled:opacity-50"
                                type="button"
                                :disabled="!canStartJob || !isEnoughTeamCreditsForJob"
                                @click="updateFromFile({ is_start: true })"
                            >
                                {{ $t('startJobFor') }} {{ $t('creditInButton', formJob.items.length) }}
                            </PrimaryButton>
                        </div>
                    </div>

                    <div class="inline-flex">
                        <DangerButton
                            class="ml-3 whitespace-nowrap disabled:opacity-50"
                            :disabled="canStartJob"
                            @click="confirmingJobDeletion = true"
                        >
                            {{ $t('deleteJob') }}
                        </DangerButton>
                    </div>
                </template>
            </FormFullSection>

            <!-- Delete Job Confirmation Modal -->
            <ConfirmationModal :show="confirmingJobDeletion" @close="confirmingJobDeletion = false">
                <template #title>
                    {{ $t('modal.deleteJob') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteJob_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingJobDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3 whitespace-nowrap disabled:opacity-50"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing || canStartJob"
                        @click="deleteJob"
                    >
                        {{ $t('modal.delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AppLayout>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import { useDownloadFile, useGlobalProperties, useCredits } from '@/Composables'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TextInput from '@/Components/TextInput.vue'
import TableJobItems from '@/Components/TableJobItems.vue'
import SelectForm from '@/Components/SelectForm.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import { CheckIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    job: Object,
    jobOutputLangs: Object,
    teamBlacklists: Object,
    jobTypes: Object
})

const { t } = useI18n()
const { downloadExcel } = useDownloadFile()
const { $stringFormat } = useGlobalProperties()

const showItemsCount = ref(10)

const { totalTeamCredits, checkCredits } = useCredits()

const isEnoughTeamCreditsForJob = computed(() => checkCredits(props.job.items.length))

const errorMessageCredits = ref('')

const blacklistsSelected = ref(props.job?.items?.filter(item => item.blacklist_data !== null).shift()?.blacklist_data?.key ?? null)

const getJobItems = () => {
    let arrayRows = []

    props.job.items?.forEach((item) => {
        let row = {...item.row}
        if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS) {
            row['blacklist'] = item?.blacklist_data?.items.join(' ') ?? ''
        }
        arrayRows.push(row)
    })

    return arrayRows
}

const formJob = useForm({
    _method: 'PUT',
    name: props.job.name,
    prompt_id: 0,
    output_lang: props.job.output_lang,
    items: getJobItems(),
    output_format_id: 0
})

const tableData = ref({
    'keys': [],
    'headings': {},
    'placeholdersTitle': {}
})

const outputFormatByPrompt = ref(props.job?.prompt?.output_format ?? null)

onMounted(() => {
    const arrayKeys = Object.keys(props.job.prompt.file_headings)

    if (arrayKeys.length > 0) {
        arrayKeys.forEach((key) => {
            tableData.value.keys.push(key)
            tableData.value.headings[key] = props.job.prompt.file_headings[key]
        })
    }

    const predefinedFieldsTitle = {}
    if (outputFormatByPrompt.value) {
        const predefinedFields = outputFormatByPrompt.value.fields?.filter(field => field.predefined_job && field.is_active) ?? []
        predefinedFields.forEach((field) => {
            predefinedFieldsTitle[field.key] = field.name + (field.required ? window.PROMPT_SYMBOL_REQUIRED : '')
        })

        formJob.output_format_id = outputFormatByPrompt.value.id
    }

    tableData.value.placeholdersTitle = { ...props.job?.prompt?.placeholders, ...predefinedFieldsTitle }

    if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS) {
        tableData.value.keys.push('blacklist')
        tableData.value.headings['blacklist'] = props.job?.items?.filter(item => item.blacklist_data !== null).shift()?.blacklist_data?.title ?? ''
        tableData.value.placeholdersTitle['blacklist'] =  window.IS_BLACKLIST + t('blacklistPlaceholderTitle')
    }
})

const canStartJob = ref(false)

watch(() => canStartJob.value, () => {
    errorMessageCredits.value = canStartJob.value
        ? (t('notEnoughCredits') + (totalTeamCredits.value != 0 ? ' ' + t('onlyUsed', totalTeamCredits.value) : ''))
        : ''
})

const customBlacklist = ref(props.job?.items[0]?.blacklist_data?.key == window.BLACKLIST_USE_CUSTOM_ITEMS ? props.job.items[0].blacklist_data.items.join(' ') : '')

const getBlacklistData = () => {
    if (formJob.items?.length > 0) {
        if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS){
            return props.job.items?.map(item => item.blacklist_data) ?? null
        }

        if (blacklistsSelected.value == window.BLACKLIST_USE_CUSTOM_ITEMS && customBlacklist.value?.length > 0) {
            return Array(formJob.items.length).fill({
                key: blacklistsSelected.value,
                items: customBlacklist.value.trim().split(' ').filter(Boolean)
            })
        }

        if (blacklistsSelected.value > window.BLACKLIST_USE_CUSTOM_ITEMS && blacklistSelectedItems.value?.length > 0) {
            return Array(formJob.items.length).fill({
                key: blacklistsSelected.value,
                items: blacklistSelectedItems.value
            })
        }
    }

    return null
}

const updateFromFile = ({ is_start }) => {

    formJob.transform(data => ({
        ...data,
        status: props.job.status,
        is_start: is_start ?? false,
        blacklists_data: getBlacklistData()
    })).post(route('jobs.job.update', props.job.id), {
        errorBag: 'updateFromFile',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const promptsOptions = computed(() => {
    const prompt = props?.job?.prompt ?? null
    return [{
        value: 0,
        label: prompt
            ? prompt.name + ' (' + $stringFormat(props.jobTypes[prompt?.output_format?.job_type]) + ' - ' + $stringFormat(prompt?.output_format?.name) + ')' + (prompt.is_system ? ' - ' + prompt.created_by : '')
            : ''
    }]
})

const outputLangsOptions = computed(() => {
    if (props.jobOutputLangs) {
        const outputLangsOptions = Object.keys(props.jobOutputLangs) ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] })) : []
        return [{ value: '', label: '' }, ...outputLangsOptions]
    }

    return []
})

const getMoreItems = () => {
    showItemsCount.value = formJob.items.length > (showItemsCount.value + 10) ?
        showItemsCount.value + 10 :
        formJob.items.length
}
const errorFileNotFound = ref()

const downloadingFile = ref(false)

const downloadExcelFile = async () => {
    try {
        downloadingFile.value = true
        const result = await downloadExcel(route('jobs.job.download-imported-file', props.job.id), props.job.file_name)

        if(result == 0){
            errorFileNotFound.value = t('noFile')
            setTimeout(() => errorFileNotFound.value = null, 2000)
        }
    } finally {
        downloadingFile.value = false
    }
}

const blacklistForFields = computed(() => {
    return outputFormatByPrompt.value?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? null
})

const blacklistsOptions = computed(() => {
    if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS) {
        return [{ value: window.BLACKLIST_USE_COLUMN_ITEMS, label: t('useColumn') }]
    }

    return [
        { value: null, label: '' },
        { value: window.BLACKLIST_USE_CUSTOM_ITEMS, label: t('customBlacklist') },
        { value: window.BLACKLIST_USE_COLUMN_ITEMS, label: t('useColumn'), disabled: true },
        ...props.teamBlacklists?.map((teamBlacklist) => ({ value: teamBlacklist.id, label: t('blacklistLabel') + teamBlacklist.name })) ?? []
    ]
})

const blacklistDesc = computed(() => {
    if (blacklistForFields.value) {
        const blacklistFieldsNames = blacklistForFields.value.map(field => '"' + field.name + '"').join(', ')

        if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS) {
            return t('blacklistColumn_Desc', blacklistForFields.value.length).concat(blacklistFieldsNames, '.')
        }

        return t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field => '"' + field.name + '"').join(', '), blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS ? '.' : ':')
    }

    return ''
})

const blacklistSelectedItems = computed(() => {
    return props.teamBlacklists?.find((teamBlacklist) => teamBlacklist.id == blacklistsSelected.value)?.items ?? []
})

const confirmingJobDeletion = ref(false)

const deleteForm = useForm({})

const deleteJob = () => {
    deleteForm.delete(route('jobs.job.destroy', props.job.id), {
        errorBag: 'deleteJob',
        preserveScroll: true,
        onSuccess: () => {
            confirmingJobDeletion.value = false
        }
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "modal": {
            "deleteJob": "Delete Job",
            "deleteJob_Sure": "Are you sure to delete the Job?",
            "delete": "Delete"
        },
        "statusDraft": "Draft",
        "updateJobFile": "Update batch job from file",
        "updateJobFile_Desc": "Description for Update Batch Job from file",
        "jobName": "Job name",
        "selectName": "Select a name",
        "jobName_Desc": "Description for name",
        "jobName_Note": "Your name must be at least 10 characters long",
        "uploadFileData": "Uploaded file",
        "uploadFileData_Desc": "Description for uploaded file",
        "selectedPrompt": "Selected prompt",
        "selectedPrompt_Desc": "Description for selected prompt",
        "selectPlaceholders_Desc": "Description for select placeholders",
        "selectPlaceholders_Note_1": "The file contains {count} rows. | The file contains {count} row. | The file contains {count} rows.",
        "selectPlaceholders_Note_2": "{count} credits will be used. | {count} credit will be used. | {count} credits will be used.",
        "selectPlaceholders_Note_3": "The first {count} rows are displayed as a simple.",
        "showMore": "Show more",
        "selectLanguageJob": "Select the output language for your job",
        "startJob": "Start job or update as draft",
        "startJob_Desc": "Description for job type",
        "startJobFor": "Start job for",
        "updateAsDraft": "Update as Draft",
        "deleteJob": "Delete job",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "I understand that once the job was started and listings are created those credits cannot be refunded in case of an error.",
        "noFile": "File not found!",
        "notEnoughCredits": "Not enough credits.",
        "onlyUsed": "Only the first {count} rows will be used. All other rows will be deleted! | Only the first row is used. All other rows will be deleted! | Only the first {count} rows will be used. All other rows will be deleted!",
        "blacklist": "Use blacklist for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistColumn_Desc": "No fields | The words in the corresponding cells will be removed from the output - | Words in the corresponding cells will be removed from the output fields - ",
        "blacklistLabel": "Blacklist - ",
        "placeholderBlacklist": "Items for blacklist",
        "blacklistPlaceholderTitle": "Used in blacklist",
        "customBlacklist": "Custom",
        "useColumn": "Select a column in the table"
    },
    "de": {
        "modal": {
            "deleteJob": "Job löschen",
            "deleteJob_Sure": "Möchten Sie den Job wirklich löschen?",
            "delete": "Löschen"
        },
        "statusDraft": "Entwurf",
        "updateJobFile": "Batch-Job aus Datei aktualisieren",
        "updateJobFile_Desc": "Beschreibung für Batch-Job aus Datei aktualisieren",
        "jobName": "Jobname",
        "selectName": "Wählen Sie einen Namen",
        "jobName_Desc": "Bitte geben Sie einen Namen für Ihren Job ein. Der Jobname hat keinen Einfluss auf das Listing, sondern dient dazu, Ihre Jobs voneinander unterscheiden zu können. Sie können den Jobnamen nachträglich nicht ändern.",
        "jobName_Note": "Ihr Name muss mindestens 10 Zeichen lang sein",
        "uploadFileData": "Hochgeladene Datei",
        "uploadFileData_Desc": "Datei hochladen",
        "selectedPrompt": "Ausgewählter Prompt",
        "selectedPrompt_Desc": "Bitte wählen Sie einen Prompt für Ihren Job. Der Prompt sollte entsprechend Ihrem gewünschten Ausgabeformat gewählt werden.",
        "selectPlaceholders_Desc": "Weisen Sie die Platzhalter den Spalten Ihrer Excel-Datei zu.",
        "selectPlaceholders_Note_1": "Die Datei enthält {count} Zeilen. | Die Datei enthält {count} Zeile. | Die Datei enthält {count} Zeilen.",
        "selectPlaceholders_Note_2": "Es werden {count} Credits verwendet. | Es wird {count} Credit verwendet. | Es werden {count} Credits verwendet.",
        "selectPlaceholders_Note_3": "Die ersten {count} Zeilen werden einfach angezeigt.",
        "showMore": "Zeig mehr",
        "selectLanguageJob": "Wählen Sie die Ausgabesprache für Ihren Job",
        "startJob": "Job starten oder als Entwurf speichern",
        "startJob_Desc": "Bitte überprüfen Sie Ihre Eingaben sorgfältig. Verbrauchte Credits können nicht zurückerstattet werden. Sobald ein Job gestartet wurde, kann dieser nicht mehr bearbeitet werden. Sie können Ihren Auftrag alternativ als Entwurf speichern.",
        "startJobFor": "Job starten für",
        "updateAsDraft": "Als Entwurf speichern",
        "deleteJob": "Job löschen",
        "creditInButton": "0 Credits | 1 Credit | {count} Credits",
        "checkboxAgree": "Mir ist bewusst, dass anfallende Kosten im Falle eines Fehlers nicht zurückerstattet werden können, sobald der Auftrag gestartet und Listings erstellt wurden.",
        "noFile": "Datei nicht gefunden!",
        "notEnoughCredits": "Nicht genügend Credits.",
        "onlyUsed": "Es werden nur die ersten {count} Zeilen verwendet. Alle anderen Zeilen werden gelöscht! | Es wird nur die erste Zeile verwendet. Alle anderen Zeilen werden gelöscht! | Es werden nur die ersten {count} Zeilen verwendet. Alle anderen Zeilen werden gelöscht!",
        "blacklist": "Verwenden Sie eine Blacklist für Ausgabefelder",
        "blacklist_Desc": "Keine Felder | Diese Wörter werden aus der Ausgabe entfernt - | Diese Wörter werden aus den Ausgabefeldern entfernt - ",
        "blacklistColumn_Desc": "No fields | Die Wörter in den entsprechenden Zellen werden aus der Ausgabe entfernt - | Wörter in den entsprechenden Zellen werden aus den Ausgabefeldern entfernt - ",
        "blacklistLabel": "Blacklist - ",
        "placeholderBlacklist": "Elemente für die Blacklist",
        "blacklistPlaceholderTitle": "Wird in der Blacklist verwendet",
        "customBlacklist": "Benutzerdefiniert",
        "useColumn": "Wählen Sie eine Spalte in der Tabelle aus"
    }
}
</i18n>
