<template>
    <AppLayout :title="job.name">
        <template v-if="!job.is_deleted ?? false" #pageTitle>
            {{ titlePage }}
        </template>

        <template v-if="!job.is_deleted ?? false" #pageTitleDescription>
            <JobDescriptionShowPage :desc="descriptionPage" :job-data="job" :progress="progressJob" :successful-items="jobSuccessfulItems" :output-format-id="outputFormatByPrompt?.id ?? null" />
        </template>

        <template #content>
            <template v-if="job.is_deleted ?? false">
                {{ $t('jobIsDeleted') }}
            </template>

            <template v-else>
                <FormFullSection>
                    <template #form>
                        <div class="col-span-12 sm:col-span-6">
                            <h3 class="text-lg font-medium">
                                <span>1.</span> {{ $t('jobName') }}
                            </h3>

                            <p class="my-3 text-sm text-gray-400">
                                {{ $t('jobName_Desc') }}
                            </p>

                            <div class="grid grid-cols-6 gap-2">
                                <!-- NAME -->
                                <div class="col-span-6 sm:col-span-4">
                                    <TextInput
                                        id="name"
                                        :value="job.name"
                                        :disabled="true"
                                        type="text"
                                        class="mt-1 block w-full disabled:opacity-50"
                                        autocomplete="off"
                                    />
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

                            <div class="grid grid-cols-6 gap-2">
                                <!-- PROPTS -->
                                <div class="col-span-12 sm:col-span-2">
                                    <SelectForm
                                        id="job-prompt"
                                        v-model="jobPromptId"
                                        :options="promptsOptions"
                                        name="prompt"
                                        class="mt-3"
                                        disabled="disabled"
                                    />
                                </div>
                            </div>
                        </div>

                        <SectionBorder class="col-span-12 sm:col-span-6" />

                        <div class="col-span-12 sm:col-span-6">
                            <h3 class="text-lg font-medium">
                                <span>3.</span> {{ $t('filledPlaceholders') }}
                            </h3>

                            <p class="my-3 text-sm text-gray-400">
                                {{ $t('fillPlaceholders_Desc') }}
                            </p>
                        </div>

                        <div v-if="job.file_name" class="col-span-12 sm:col-span-6">
                            <a
                                v-loading="downloadingFile"
                                class="mt-0 mb-2 py-2 inline-block text-sm font-black items-top hover:underline"
                                href=""
                                :title="$t('download')"
                                @click.prevent="downloadExcelFile"
                            >
                                {{ job.file_name }}
                                <CheckIcon class="h-4 w-4 stroke-3 inline-flex rounded bg-main text-white p-0.5 ml-2" aria-hidden="true" />
                            </a>
                            <InputError :message="errorFileNotFound" class="mt-2" />
                        </div>

                        <div class="col-span-12 sm:col-span-6 overflow-hidden">
                            <p v-if="job.file_name" class="mb-2 text-sm font-black">
                                {{ $t('selectPlaceholders_Note_1', jobItems.length) }}
                                <template v-if="jobItems.length > showItemsCount">
                                    {{ $t('selectPlaceholders_Note_3', showItemsCount) }}
                                </template>
                            </p>

                            <p v-else class="mb-2 text-sm font-black">
                                {{ $t('isSingleJob') }}
                            </p>
                            <!-- Table -->
                            <TableJobItems
                                :items="jobItems"
                                :headings="tableData.headings"
                                :keys="tableData.keys"
                                :placeholders-title="tableData.placeholdersTitle"
                                :count="showItemsCount" class="overflow-x-auto"
                                show-more-button
                            />
                            <div v-if="jobItems.length > showItemsCount" class="mt-2 text-sm flex justify-end">
                                <SecondaryButton
                                    class="ml-3 text-link-blue underline p-0 normal-case border-0 hover:bg-transparent hover:no-underline hover:text-main focus:ring-0 focus:ring-offset-0 focus:ring-transparent"
                                    variant="outline-primary"
                                    @click="getMoreItems"
                                >
                                    {{ $t('showMore') }}
                                </SecondaryButton>
                            </div>
                        </div>

                        <div v-if="blacklistItems?.length > 0 ?? false" class="col-span-12 sm:col-span-6 overflow-hidden">
                            <p class="mt-3 text-sm font-black">
                                {{ $t('blacklist') }}
                            </p>

                            <p class="mt-1 text-sm text-gray-400">
                                {{ blacklistDesc }}
                            </p>

                            <div class="w-full mt-2 p-1 border border-gray-300 rounded-md">
                                <span
                                    v-for="(value, key) in blacklistItems" :key="key"
                                    class="inline-flex m-1 items-center gap-x-1.5 rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10"
                                >
                                    {{ value }}
                                </span>
                            </div>
                        </div>

                        <SectionBorder class="col-span-12 sm:col-span-6" />

                        <div class="col-span-12 sm:col-span-6">
                            <h3 class="text-lg font-medium">
                                <span>4.</span> {{ $t('selectedOutputLanguage') }}
                            </h3>

                            <div class="grid grid-cols-6 gap-2">
                                <!-- OUTPUT LANG -->
                                <div class="col-span-12 sm:col-span-1">
                                    <SelectForm
                                        id="job-output-lang"
                                        v-model="jobOutputLang"
                                        :options="outputLangsOptions"
                                        name="output_lang"
                                        class="mt-3"
                                        disabled="disabled"
                                    />
                                </div>
                            </div>
                        </div>

                        <SectionBorder class="col-span-12 sm:col-span-6" />

                        <div class="col-span-12 sm:col-span-6">
                            <h3 class="text-lg font-medium">
                                <span>5.</span> {{ $t('jobStarted') }}
                            </h3>

                            <p class="my-3 text-sm text-gray-400">
                                {{ $t('jobStarted_Desc') }}
                            </p>

                            <div class="grid grid-cols-6 gap-2">
                                <!-- CHECKBOX AGREE -->
                                <div class="col-span-6 flex items-center justify-start">
                                    <input
                                        id="job-agree-checked"
                                        :checked="true"
                                        :disabled="true"
                                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm disabled:opacity-50"
                                        type="checkbox"
                                    >
                                    <InputLabel class="ml-2 flex-inline" for="job-agree-checked" :value="$t('checkboxAgree')" />
                                </div>
                            </div>
                        </div>
                    </template>

                    <template #actions>
                        <!-- SUBMIT -->
                        <div class="flex w-full items-center justify-between">
                            <div class="inline-flex">
                                <SecondaryButton
                                    class="inline-flex mr-3"
                                    :disabled="true"
                                >
                                    {{ $t('updateJob') }}
                                </SecondaryButton>

                                <PrimaryButton
                                    class="inline-flex disabled:opacity-50"
                                    type="button"
                                    :disabled="true"
                                >
                                    {{ $t('startJobFor') }} {{ $t('creditInButton', job.total_items) }}
                                </PrimaryButton>
                            </div>

                            <div class="inline-flex">
                                <DangerButton
                                    v-if="[window.JOB_STATUS_CANCEL, window.JOB_STATUS_FINISH].includes(job.status)"
                                    class="ml-3 whitespace-nowrap disabled:opacity-50"
                                    :class="{ 'opacity-25': softDeleteForm.processing }"
                                    :disabled="softDeleteForm.processing"
                                    @click="confirmingJobDeletion = true"
                                >
                                    {{ $t('softDeleteJob') }}
                                </DangerButton>
                            </div>
                        </div>
                    </template>
                </FormFullSection>

                <!-- Delete Job Confirmation Modal -->
                <ConfirmationModal :show="confirmingJobDeletion" @close="confirmingJobDeletion = false">
                    <template #title>
                        {{ $t('modal.softDeleteJob') }}
                    </template>

                    <template #content>
                        {{ $t('modal.softDeleteJob_Sure') }}
                    </template>

                    <template #footer>
                        <SecondaryButton @click="confirmingJobDeletion = false">
                            {{ $t('cancel') }}
                        </SecondaryButton>

                        <DangerButton
                            class="ml-3"
                            :class="{ 'opacity-25': softDeleteForm.processing }"
                            :disabled="softDeleteForm.processing"
                            @click="softDeleteJob"
                        >
                            {{ $t('modal.softDelete') }}
                        </DangerButton>
                    </template>
                </ConfirmationModal>
            </template>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AppLayout from '@/Layouts/AppLayout.vue'
import { useRefresh, useDownloadFile, useGlobalProperties } from '@/Composables'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TextInput from '@/Components/TextInput.vue'
import InputError from '@/Components/InputError.vue'
import SelectForm from '@/Components/SelectForm.vue'
import TableJobItems from '@/Components/TableJobItems.vue'
import JobDescriptionShowPage from '@/Pages/App/Jobs/JobDescriptionShowPage.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import { CheckIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    job: Object,
    jobOutputLangs: Object,
    teamBlacklists: Object,
    jobTypes: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()
const { downloadExcel } = useDownloadFile()

const jobPromptId = ref(props.job.prompt.id)

const jobOutputLang = ref(props.job.output_lang)

const jobSuccessfulItems = ref(props.job.successful_items ?? 0)

const blacklistsSelected = ref(props.job?.items?.filter(item => item.blacklist_data !== null).shift()?.blacklist_data?.key ?? null)

const getJobItems = () => {
    return props.job.items?.map((item) => {
        const blacklist = blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS ? { blacklist: item.blacklist_data?.items.join(' ') ?? '' }: {}
        return { ...item.row, ...blacklist }
    })
}

const jobItems = ref(getJobItems())

const tableData = ref({
    'keys': [],
    'headings': {},
    'placeholdersTitle': {}
})

const showItemsCount = ref(10)

const getMoreItems = () => {
    showItemsCount.value = jobItems.value.length > (showItemsCount.value + 10) ?
        showItemsCount.value + 10 :
        jobItems.value.length
}

const titlePage = computed(() => {
    let title = ''

    if (props.job.status == window.JOB_STATUS_CANCEL) {
        title = t('titlePageCancel')
    } else if (props.job.status == window.JOB_STATUS_RUN || props.job.status == window.JOB_STATUS_FINISH) {
        title = t('titlePage') + ' ' + t('statuses.status' + props.job.status) + '.'
    }

    return title
})

const descriptionPage = computed(() => {
    let desc = ''
    if(props.job.status == window.JOB_STATUS_RUN){
        desc = t('statuses_Desc.run')
    } else if(props.job.status == window.JOB_STATUS_CANCEL){
        desc = t('statuses_Desc.cancel')
    } else if(props.job.status == window.JOB_STATUS_FINISH) {
        desc = t('statuses_Desc.finish')
    }

    return desc
})

const progressJob = computed(() => {
    return props.job.total_items > 0 && jobSuccessfulItems.value > 0 ? (parseFloat(jobSuccessfulItems.value / props.job.total_items).toFixed(2)) * 100: 3
})

const outputFormatByPrompt = computed(() => props.job?.prompt?.output_format ?? null)

onMounted(() => {
    const arrayKeys = props.job.items[0]?.row ? Object.keys(props.job.items[0]?.row) : []

    if (arrayKeys.length > 0) {
        tableData.value.keys = arrayKeys.map((key) => {
            tableData.value.headings[key] = props.job.file_name ? props.job.prompt.file_headings[key] : props.job.prompt.placeholders[key]
            return key
        })
    }

    const predefinedFieldsTitle = {}
    if (outputFormatByPrompt.value) {
        const predefinedFields = outputFormatByPrompt.value?.fields?.filter(field => field.predefined_job && field.is_active) ?? []
        predefinedFields.forEach((field) => {
            predefinedFieldsTitle[field.key] = field.name + (field.required? window.PROMPT_SYMBOL_REQUIRED : '')
        })
    }

    tableData.value.placeholdersTitle = { ...props.job?.prompt?.placeholders, ...predefinedFieldsTitle }

    if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS) {
        tableData.value.keys.push('blacklist')
        tableData.value.headings['blacklist'] = props.job?.items?.filter(item => item.blacklist_data !== null).shift()?.blacklist_data?.title ?? ''
        tableData.value.placeholdersTitle['blacklist'] = window.IS_BLACKLIST + t('blacklistPlaceholderTitle')
    }
})

const promptsOptions = computed(() => {
    const prompt = props.job?.prompt ?? null
    return [{
        value: jobPromptId.value,
        label: prompt.name + ' (' + $stringFormat(props.jobTypes[prompt?.output_format?.job_type]) + ' - ' + $stringFormat(prompt?.output_format?.name) + ')' + (prompt.is_system ? ' - ' + prompt.created_by : '')
    }]
})

const outputLangsOptions = computed(() => {
    return [{ value: jobOutputLang.value, label: props.jobOutputLangs[jobOutputLang.value] }]
})

const blacklistItems = computed(() => {
    return blacklistsSelected.value != window.BLACKLIST_USE_COLUMN_ITEMS
        ? (props.job.items[0].blacklist_data?.items ?? [])
        : []
})

const blacklistForFields = computed(() => {
    return outputFormatByPrompt.value?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? null
})

const blacklistDesc = computed(() => {
    return blacklistForFields.value
        ? t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field => '"' + field.name + '"').join(', '), ':')
        : ''
})

const errorFileNotFound = ref()

const downloadingFile = ref(false)

const downloadExcelFile = async () => {
    try {
        downloadingFile.value = true
        const result = await downloadExcel(route('jobs.job.download-imported-file', props.job.id), props.job.file_name)

        if (result == 0) {
            errorFileNotFound.value = t('noFile')
            setTimeout(() => errorFileNotFound.value = null, 2000)
        }
    } finally {
        downloadingFile.value = false
    }
}

const getLatestJobData = async () => {
    await axios.get(route('jobs.job.latest-data', props.job.id)).then((response) => {
        jobSuccessfulItems.value = response.data.job.successful_items ?? 0

        if(response.data?.job.status != window.JOB_STATUS_RUN){
            router.get(route('jobs.job.show', props.job.id))
        }
    })
}

const confirmingJobDeletion = ref(false)

const softDeleteForm = useForm({})

const softDeleteJob = () => {
    softDeleteForm.delete(route('jobs.job.soft-delete', props.job.id), {
        errorBag: 'softDeleteJob',
        preserveScroll: true,
        onSuccess: () => {
            confirmingJobDeletion.value = false
        }
    })
}

useRefresh(() => props.job.status == window.JOB_STATUS_RUN && props.job.total_items > jobSuccessfulItems.value, getLatestJobData, 5000)

useI18n()

</script>

<i18n lang="json">
{
    "en": {
        "statuses": {
            "status-1": "canceled",
            "status1": "running",
            "status2": "finished"
        },
        "statuses_Desc": {
            "run": "Running jobs cannot be edited anymore. You can cancel your job.",
            "cancel": "You can see the already created listings by clicking on",
            "finish": "You can see the result by clicking on"
        },
        "modal": {
            "softDeleteJob": "Delete Job",
            "softDeleteJob_Sure": "Are you sure you want to delete the Job?",
            "softDelete": "Delete"
        },
        "jobName_Desc": "Please enter a name for your job in the text field. The job name has no influence on the listing but serves to distinguish your jobs from one another. You cannot change the name of your job afterwards.",
        "titlePage": "Your job is ",
        "titlePageCancel": "Your job has been canceled.",
        "selectedPrompt": "Selected prompt",
        "selectedPrompt_Desc": "Please select a prompt for your job. The prompt should be chosen accordingly to your desired output format. ",
        "filledPlaceholders": "Filled placeholders",
        "selectedOutputLanguage": "Selected output language for this job",
        "jobStarted": "Job started",
        "jobStarted_Desc": "Please check your settings carefully. Credits used are not refundable. Once a job is started it cannot be edited anymore. You can also save your job as a draft and come back to edit it again.",
        "startJobFor": "Start job for",
        "updateJob": "Update draft",
        "jobName": "Job name",
        "fillPlaceholders": "Fill placeholders",
        "fillPlaceholders_Desc": "Please assign the placeholders of the selected prompt to the columns of your excel file. Therefore, click on the drop-down menu to select the according placeholder that matches the data of that specific column.",
        "startJob": "Start Job or save as draft",
        "softDeleteJob": "Delete Job",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "I understand that once the job was started and listings are created those credits cannot be refunded in case of an error.",
        "isSingleJob": "This is a single job",
        "selectPlaceholders_Note_1": "The file contains {count} rows. | The file contains {count} row. | The file contains {count} rows.",
        "selectPlaceholders_Note_3": "The first {count} rows are displayed as a simple.",
        "download": "Download",
        "noFile": "File not found!",
        "jobIsDeleted": "Job is deleted!",
        "blacklist": "This blacklist is used for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistPlaceholderTitle": "Used in blacklist"
    },
    "de": {
        "statuses": {
            "status-1": "Abgebrochen",
            "status1": "In Arbeit",
            "status2": "Fertig"
        },
        "statuses_Desc": {
            "run": "Laufende Jobs können nicht mehr bearbeitet werden. Sie können Ihren Job abbrechen.",
            "cancel": "Sie können bereits erstellte Listings sehen, indem Sie auf klicken",
            "finish": "Sie können die erstellten Listings sehen, indem Sie auf klicken"
        },
        "modal": {
            "softDeleteJob": "Job löschen",
            "softDeleteJob_Sure": "Möchten Sie den Job wirklich löschen?",
            "softDelete": "Job löschen"
        },
        "titlePage": "Ihr Job ist ",
        "titlePageCancel": "Ihr Job wurde abgebrochen.",
        "jobName": "Jobname",
        "jobName_Desc": "Bitte geben Sie einen Namen für Ihren Job ein. Der Jobname hat keinen Einfluss auf das Listing, sondern dient dazu, Ihre Jobs voneinander unterscheiden zu können. Sie können den Jobnamen nachträglich nicht ändern.",
        "selectedPrompt": "Ausgewählter Prompt",
        "selectedPrompt_Desc": "Bitte wählen Sie einen Prompt für Ihren Job. Der Prompt sollte entsprechend Ihrem gewünschten Ausgabeformat gewählt werden.",
        "filledPlaceholders": "Eingegebene Daten",
        "selectedOutputLanguage": "Ausgewählte Ausgabesprache für diesen Job",
        "jobStarted": "Job starten",
        "jobStarted_Desc": "Bitte überprüfen Sie Ihre Eingaben sorgfältig. Verbrauchte Credits können nicht zurückerstattet werden. Sobald ein Job gestartet wurde, kann dieser nicht mehr bearbeitet werden. Sie können Ihren Auftrag alternativ als Entwurf speichern.",
        "fillPlaceholders": "Eingegebene Daten",
        "fillPlaceholders_Desc": "Bitte ordnen Sie die Platzhalter des augewählten Prompts den Spalten Ihrer Excel-Datei zu. Klicken Sie dazu auf das Dropdown-Menü, um den entsprechenden Platzhalter auszuwählen, der den Daten in der jeweiligen Spalte entspricht.",
        "startJob": "Job starten oder als Entwurf speichern",
        "startJobFor": "Job starten für",
        "softDeleteJob": "Job löschen",
        "updateJob": "Entwurf aktualisieren",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "Mir ist bewusst, dass anfallende Kosten im Falle eines Fehlers nicht zurückerstattet werden können, sobald der Auftrag gestartet und Listings erstellt wurden.",
        "isSingleJob": "Dies ist ein Job zur Erstellung eines einzelnen Listings",
        "selectPlaceholders_Note_1": "Die Datei enthält {count} Zeilen. | Die Datei enthält {count} Zeile. | Die Datei enthält {count} Zeilen.",
        "selectPlaceholders_Note_3": "Die ersten {count} Zeilen werden einfach angezeigt.",
        "download": "Herunterladen",
        "noFile": "Datei nicht gefunden!",
        "jobIsDeleted": "Job wird gelöscht!",
        "blacklist": "Diese Blacklist wird für Ausgabefelder verwendet",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistPlaceholderTitle": "Wird in der Blacklist verwendet"
    }
}
</i18n>
