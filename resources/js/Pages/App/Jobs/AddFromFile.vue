<template>
    <AppLayout :title="$t('createNewJobFile')">
        <template #pageTitle>
            {{ $t('createNewJobFile') }}
        </template>

        <template #pageTitleDescription>
            <div class="mt-2 text-sm text-gray-500">
                {{ $t('createNewJobFile_Desc') }}
            </div>
        </template>

        <template #content>
            <FormFullSection @submitted="createFromFile">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>1.</span> {{ $t('selectName') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('jobName_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-2">
                            <!-- NAME -->
                            <div class="col-span-6 sm:col-span-4">
                                <TextInput
                                    id="name"
                                    v-model="formJob.name"
                                    name="name"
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
                            <span>2.</span> {{ $t('selectPrompt') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('selectPrompt_Desc') }}
                        </p>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <div class="grid grid-cols-6 gap-2">
                            <!-- PROMPTS -->
                            <div class="col-span-12 sm:col-span-4">
                                <SelectForm
                                    id="job-prompt"
                                    v-model="formJob.prompt_id"
                                    :options="promptsOptions"
                                    class="my-2"
                                    name="prompt"
                                />
                                <InputError :message="formJob.errors.prompt_id" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>3.</span> {{ $t('uploadFile') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('uploadFile_Desc') }}
                        </p>
                    </div>

                    <template v-if="formJob.prompt_id">
                        <div class="col-span-12 sm:col-span-6">
                            <p class="mt-t my-2 text-sm font-black flex items-top">
                                <template v-if="formJob.file">
                                    <span>{{ formJob.file?.name }} ({{ fileSizeString }})</span>
                                    <CheckIcon class="h-4 w-4 stroke-3 inline-flex rounded bg-main text-white p-0.5 ml-2" aria-hidden="true" />
                                </template>

                                <template v-else>
                                    {{ $t('noFileUploaded') }}
                                </template>
                            </p>

                            <PrimaryButton
                                v-loading="loadingFile"
                                class="inline-flex bg-link-blue"
                                type="button"
                                @click="clickInputFile"
                            >
                                {{ $t('uploadExcelFile') }}
                            </PrimaryButton>
                            <InputError :message="formJob.errors.file" class="mt-1" />

                            <input
                                ref="inputUploadExcelRef"
                                type="file"
                                name="upload-excel"
                                accept=".xls,.xlsx,.pdf"
                                class="hidden"
                                @change="selectFile($event)"
                            >
                        </div>

                        <template v-if="tableData.keys">
                            <div class="col-span-12 sm:col-span-6 mt-4">
                                <p class="my-3 text-sm text-gray-400">
                                    {{ $t('selectPlaceholders_Desc') }}
                                </p>
                            </div>

                            <div class="col-span-12 sm:col-span-6 overflow-hidden">
                                <p class="mb-2 text-sm font-black">
                                    {{ $t('selectPlaceholders_Note_1', tableData.items.length) }} {{ $t('selectPlaceholders_Note_2', tableData.items.length) }}
                                    <template v-if="tableData.items.length > showItemsCount">
                                        {{ $t('selectPlaceholders_Note_3', showItemsCount) }}
                                    </template>

                                    <InputError v-if="!isEnoughTeamCredits" :message="errorMessageCredits" class="italic" />
                                </p>

                                <!-- TABLE -->
                                <TableJobItems
                                    v-model="headingsToPlaceholders"
                                    :headings="tableData.headings"
                                    :headings-hidden="blacklistColumnSelected? [blacklistColumnSelected]: []"
                                    :items="tableData.items"
                                    :keys="tableData.keys"
                                    :placeholders="placeholdersOptions"
                                    :placeholders-title="tableData.placeholdersTitle"
                                    :count="showItemsCount"
                                    class="overflow-x-auto"
                                />

                                <div v-if="tableData.items.length > showItemsCount" class="mt-2 text-sm flex justify-end">
                                    <SecondaryButton
                                        class="ml-3 text-link-blue underline p-0 normal-case border-0 hover:bg-transparent hover:no-underline hover:text-main focus:ring-0 focus:ring-offset-0 focus:ring-transparent"
                                        variant="outline-primary"
                                        @click="getMoreItems"
                                    >
                                        {{ $t('showMore') }}
                                    </SecondaryButton>
                                </div>
                            </div>

                            <div class="col-span-12 sm:col-span-6">
                                <InputError :message="formJob.errors.items" class="mt-1" />
                                <InputError :message="formJob.errors['items.0']" class="mt-1" />
                            </div>
                        </template>

                        <template v-if="tableData.keys && blacklistForFields">
                            <div class="mt-3 col-span-12 sm:col-span-6">
                                <div class="grid grid-cols-6 gap-2">
                                    <!-- NAME -->
                                    <div class="col-span-6 sm:col-span-3">
                                        <p class="mb-2 text-sm font-black">
                                            {{ $t('blacklist') }}
                                        </p>

                                        <!-- Blacklists options -->
                                        <select
                                            id="blacklists-selected"
                                            v-model="blacklistsSelected"
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full mt-3"
                                        >
                                            <option v-for="jobType in blacklistsOptions" :key="jobType.value" :value="jobType.value">
                                                {{ jobType.label }}
                                            </option>
                                        </select>

                                        <p v-if="blacklistsSelected !== null" class="mt-3 mb-1 text-sm text-gray-400">
                                            {{ blacklistDesc }}
                                        </p>

                                        <template v-if="blacklistsSelected == window.BLACKLIST_USE_COLUMN_ITEMS">
                                            <SelectForm
                                                id="blacklist-selected-column"
                                                v-model="blacklistColumnSelected"
                                                :options="blacklistColumnsOptions"
                                                name="blacklists_selected_column"
                                                class="mt-3"
                                            />
                                        </template>
                                    </div>

                                    <div class="col-span-6">
                                        <template v-if="blacklistsSelected > window.BLACKLIST_USE_CUSTOM_ITEMS">
                                            <div
                                                v-if="blacklistSelectedItems?.length > 0 ?? false"
                                                class="w-full p-1 border border-gray-300 rounded-md"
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
                                </div>
                            </div>
                        </template>
                    </template>

                    <template v-if="!formJob.prompt_id">
                        <InputError :message="$t('pleaseSelectPrompt')" class="italic" />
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
                                    name="is_start"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    type="checkbox"
                                >

                                <InputLabel class="ml-2 flex-inline" for="job-agree-checked" :value="$t('checkboxAgree')" />
                            </div>

                            <InputError v-if="!isEnoughTeamCredits" :message="errorMessageCredits" class="mt-2 italic col-span-6" />
                        </div>
                    </div>
                </template>

                <template #actions>
                    <!-- SUBMIT -->
                    <div class="flex w-full items-center justify-start">
                        <SecondaryButton
                            class="inline-flex mr-3"
                            @click="createFromFile"
                        >
                            {{ $t('saveAsDraft') }}
                        </SecondaryButton>

                        <PrimaryButton
                            class="inline-flex disabled:opacity-50"
                            type="button"
                            :disabled="!canStartJob || !isEnoughTeamCredits"
                            @click="createFromFile({ is_start: true })"
                        >
                            {{ $t('startJobFor') }} {{ $t('creditInButton', tableData.items.length) }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useExitConfirmation, useGlobalProperties, useCredits } from '@/Composables'
import AppLayout from '@/Layouts/AppLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TextInput from '@/Components/TextInput.vue'
import TableJobItems from '@/Components/TableJobItems.vue'
import SelectForm from '@/Components/SelectForm.vue'
import { CheckIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    prompts: Object,
    jobOutputLangs: Object,
    teamBlacklists: Object,
    jobTypes: Object,
    helpLinkToPost: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()

const showItemsCount = ref(10)

const { isEnoughTeamCredits, totalTeamCredits, isUnlimitedCreditPlan } = useCredits()

const errorMessageCredits = ref('')

const formJob = useForm({
    _method:'POST',
    name: null,
    prompt_id: 0,
    output_lang: 'en',
    is_start: false,
    file_headings: [],
    file: null,
    items: []
})

useExitConfirmation({
    check: () => formJob.isDirty,
    message: t('confirmMessage'),
    allowedUrls: [
        route('jobs.job.store'),
        route('jobs.job.file-upload')
    ]
})

const initialTableData = {
    'keys': null,
    'items': [],
    'headings': null,
    'placeholdersTitle': {}
}

const tableData = ref({ ...initialTableData })

function resetTableData() {
    tableData.value = { ...initialTableData }
}

const inputUploadExcelRef = ref()

const clickInputFile = () => {
    inputUploadExcelRef.value.click()
}

const loadingFile = ref(false)

const selectFile = async (event) => {
    formJob.file = event.target.files ? event.target.files[0] : null
    resetTableData()
    canStartJob.value = false

    if(formJob.file){
        loadingFile.value = true
        const headers = { 'Content-Type': 'multipart/form-data' }
        await axios
            .post(
                route('jobs.job.file-upload'),
                { uploadExcel: formJob.file },
                { headers }
            )
            .then((response) => {
                tableData.value = response.data.upload? {...tableData.value, ...response.data.upload }: null
                event.target.value = ''
                loadingFile.value = false
                blacklistColumns.value = {...tableData.value.headings}
            })

        blacklistsSelected.value = null
    }
}

const placeholdersOptions = ref(null)
const blacklistForFields = ref(null)
const blacklistColumns = ref(null)
const blacklistColumnSelected = ref(null)

watch(() => formJob.prompt_id, (prompt_id) => {
    const selectedPrompt = props.prompts.find(prompt => prompt.id == prompt_id)
    const selectedPromptPlaceholders = selectedPrompt?.placeholders ?? []

    placeholdersOptions.value = [{ value: null, label: '', copyHeader: false }]

    if (selectedPrompt && selectedPromptPlaceholders){
        const outputFormatByPrompt = selectedPrompt?.output_format ?? null
        const outputFormatPredefinedFields = outputFormatByPrompt?.fields?.filter(field => field.predefined_job && field.is_active) ?? []

        outputFormatPredefinedFields.forEach((field) => {
            placeholdersOptions.value.push({ value: field.key, label: field.name + (field.required ? window.PROMPT_SYMBOL_REQUIRED : ''), used: false, copyHeader: false })
        })

        const arrayKeys = Object.keys(selectedPromptPlaceholders)
        if (arrayKeys.length > 0) {
            arrayKeys.forEach((key) => {
                placeholdersOptions.value.push({ value: key, label: selectedPromptPlaceholders[key], used: false, copyHeader: true })
            })
        }

        blacklistForFields.value = outputFormatByPrompt?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? null
    }
})

const customBlacklist = ref('')
const blacklistDesc = computed(() => {
    return blacklistForFields.value
        ? t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field => '"' + field.name + '"').join(', '), ':')
        : ''
})

const blacklistsSelected = ref(null)
watch(() => blacklistsSelected.value, (selected) => {
    if(selected !== window.BLACKLIST_USE_COLUMN_ITEMS){
        blacklistColumnSelected.value = null
    }
})

watch(() => blacklistColumnSelected.value, (newValue) => {
    if(headingsToPlaceholders.value[newValue] ?? false){
        headingsToPlaceholders.value[newValue] = ''
    }

    tableData.value.placeholdersTitle = newValue !== null
        ? { [newValue]: window.IS_BLACKLIST + t('blacklistPlaceholderTitle')}
        : {}
})

const blacklistsOptions = computed(() => {
    return [
        { value: null, label: '' },
        { value: window.BLACKLIST_USE_COLUMN_ITEMS, label: t('useColumn') },
        { value: window.BLACKLIST_USE_CUSTOM_ITEMS, label: t('customBlacklist') },
        ...props.teamBlacklists?.map((teamBlacklist) => ({ value: teamBlacklist.id, label: t('blacklistLabel') + teamBlacklist.name })) ?? []
    ]
})

const blacklistColumnsOptions = computed(() => {
    return blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS && blacklistColumns.value? Object.keys(blacklistColumns.value).map((key) => ({ value: key, label: blacklistColumns.value[key] })): []
})

const blacklistSelectedItems = computed(() => {
    return props.teamBlacklists?.find((teamBlacklist) => teamBlacklist.id == blacklistsSelected.value)?.items ?? []
})

const headingsToPlaceholders = ref([])

watch(() => tableData.value, () => {
    let keyObject = {}

    if (tableData.value.keys) {
        tableData.value.keys.forEach((key) => {
            keyObject[key] = ''
        })
    }

    headingsToPlaceholders.value = keyObject
})

watch(() => headingsToPlaceholders.value, (newValue) => {
    const selectedColumnKeys = Object.values(newValue).filter(value => !_.isEmpty(value))

    placeholdersOptions.value.map(placeholderOption => {
        placeholderOption.used = selectedColumnKeys.includes(placeholderOption.value)
    })
}, { deep: true })

const getItemsAndPlaceholdersName = () => {
    let placeholdersToHeadings = []

    tableData.value.keys.forEach((key) => {
        if(blacklistColumnSelected.value !== key && headingsToPlaceholders.value[key]){
            placeholdersToHeadings[headingsToPlaceholders.value[key]] = (placeholdersToHeadings[headingsToPlaceholders.value[key]] || [])
            placeholdersToHeadings[headingsToPlaceholders.value[key]].push(key)
        }
    })

    let placeholdersNameArray = {}
    Object.keys(placeholdersToHeadings).forEach((key) => {
        let arrN = []
        placeholdersToHeadings[key].forEach((headingKey) => {
            arrN.push(tableData.value.headings[headingKey])
        })
        placeholdersNameArray[key] = arrN.join(' + ')
    })
    formJob.file_headings = placeholdersNameArray

    const predefinedFields = props.prompts.find(prompt => prompt.id == formJob.prompt_id).output_format.fields?.filter(field => field.predefined_job && field.is_active).map(object => object.key.toLowerCase())

    let itemsArray = []
    Object.values(tableData.value.items).forEach((item) => {
        let itemValues = {}
        Object.keys(placeholdersToHeadings).forEach((key) => {
            let arrI = []

            placeholdersToHeadings[key].forEach((headingKey) => {
                if(item[headingKey]){
                    const headingLabel = tableData.value.headings[headingKey]

                    const valueItem = !predefinedFields.includes(headingLabel.toLowerCase())
                        ? (headingLabel + ': ' + item[headingKey])
                        : item[headingKey]

                    arrI.push(valueItem)
                }
            })

            itemValues[key] = arrI.join('\n')
        })

        itemsArray.push(itemValues)
    })
    formJob.items = itemsArray
}

const getBlacklistData = () => {
    if (tableData.value?.items?.length > 0){
        if (blacklistsSelected.value == window.BLACKLIST_USE_COLUMN_ITEMS && blacklistColumnSelected.value) {
            return tableData.value?.items.map((item) => item[blacklistColumnSelected.value] && ((item[blacklistColumnSelected.value].length > 0) || (item[blacklistColumnSelected.value] > 0)
                ? {
                    key: blacklistsSelected.value,
                    title: tableData.value?.headings[blacklistColumnSelected.value] ?? null,
                    items: item[blacklistColumnSelected.value].toString().split(' ') ?? null
                }
                : null
            ))
        }

        if (blacklistsSelected.value == window.BLACKLIST_USE_CUSTOM_ITEMS && customBlacklist.value?.length > 0) {
            return Array(tableData.value.items.length).fill({
                key: blacklistsSelected.value,
                items: customBlacklist.value.trim().split(' ').filter(Boolean)
            })
        }

        if (blacklistsSelected.value > window.BLACKLIST_USE_CUSTOM_ITEMS && blacklistSelectedItems.value?.length > 0) {
            return Array(tableData.value.items.length).fill({
                key: blacklistsSelected.value,
                items: blacklistSelectedItems.value
            })
        }
    }

    return null
}

const canStartJob = ref(false)

watch(() => canStartJob.value, () => {
    errorMessageCredits.value = canStartJob.value
        ? ( t('notEnoughCredits') + (totalTeamCredits.value != 0 ? ' ' + t('onlyUsed', totalTeamCredits.value) : '' ))
        : ''
})

const createFromFile = ({ is_start }) => {
    if(formJob.file){
        getItemsAndPlaceholdersName()
    }

    formJob.transform(data => ({
        ...data,
        is_start: is_start ?? false,
        items: is_start && !isUnlimitedCreditPlan.value ? formJob.items.toSpliced(totalTeamCredits.value): formJob.items,
        blacklists_data: getBlacklistData()
    })).post(route('jobs.job.store'), {
        errorBag: 'createFromFile',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const firstOptionEmpty = { value: 0, label: '' }

const promptsOptions = computed(() => {
    const promptsOptions = props.prompts.map((prompt) => {
        return {
            value: prompt.id,
            label: prompt.name + ' (' + $stringFormat(props.jobTypes[prompt.type]) + ' - ' + $stringFormat(prompt?.output_format?.name) + ')' + (prompt.is_system ? ' - ' + prompt.created_by : '')
        }

    })

    return [firstOptionEmpty].concat(promptsOptions)
})

const outputLangsOptions = computed(() => {
    if (props.jobOutputLangs) {
        const outputLangsOptions = Object.keys(props.jobOutputLangs) ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] }) ) : []
        return [firstOptionEmpty].concat(outputLangsOptions)
    }

    return []
})

const fileSizeString = computed(() => {
    if(formJob.file?.size && formJob.file?.size > 0){
        const kb = formJob.file.size / 1024

        return kb > 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb.toFixed(2) + ' KB'
    }

    return 0
})

const getMoreItems = () => {
    showItemsCount.value = tableData.value.items.length > (showItemsCount.value + 10)?
        showItemsCount.value + 10:
        tableData.value.items.length
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "statusDraft": "Draft",
        "createNewJobFile": "Create batch job from file",
        "createNewJobFile_Desc": "In a batch job you can create various listings simultaneously based on the data provided by you through an Excel file. A batch job will generate as much as listings as products you have listed in your Excel file. Each listing will be charged with 1 credit.",
        "jobName": "Job name",
        "selectName": "Select a name",
        "jobName_Desc": "Please enter a name for your job in the text field. The job name has no influence on the listing but serves to distinguish your jobs from one another. You cannot change the name of your job afterwards.",
        "jobName_Note": "Your name must be at least 10 characters long",
        "uploadFile": "Upload file",
        "uploadFile_Desc": "Please upload an Excel file (.xlsx) to provide the product data for your job. Your Excel file can contain a maximum of 50.000 rows of data.",
        "noFileUploaded": "No file uploaded",
        "uploadExcelFile": "Upload Excel file",
        "selectPrompt": "Select a prompt",
        "selectPrompt_Desc": "Please select a prompt for your job. The prompt should be chosen accordingly to your desired output format.",
        "pleaseSelectPrompt": "Please select a prompt!",
        "copyHeadersToPlaceholder": "Do you want to use column headers as placeholder value?",
        "linkTitleToPost": "Link to post",
        "selectPlaceholders_Desc": "Please assign the placeholders of the selected prompt to the columns of your excel file. Therefore, click on the drop-down menu to select the according placeholder that matches the data of that specific column.",
        "selectPlaceholders_Note_1": "The file contains {count} rows. | The file contains {count} row. | The file contains {count} rows.",
        "selectPlaceholders_Note_2": "{count} credits will be used. | {count} credit will be used. | {count} credits will be used.",
        "selectPlaceholders_Note_3": "The first {count} rows are displayed as a simple.",
        "showMore": "show more",
        "selectLanguageJob": "Select output language for your job",
        "startJob": "Start job or save as draft",
        "startJob_Desc": "Please check your settings carefully. Credits used are not refundable. Once a job is started it cannot be edited anymore. You can also save your job as a draft and come back to edit it again.",
        "startJobFor": "Start job for",
        "saveAsDraft": "Save as draft",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "I understand that once the job was started and listings are created those credits cannot be refunded in case of an error.",
        "confirmMessage": "Changes you made may not be saved.",
        "notEnoughCredits": "Not enough credits.",
        "onlyUsed": "Only the first {count} rows will be used. | Only the first row is used. | Only the first {count} rows will be used.",
        "blacklist": "Use blacklist for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistLabel": "Blacklist - ",
        "blacklistPlaceholderTitle": "As Blacklist",
        "placeholderBlacklist": "Items for blacklist",
        "customBlacklist": "Custom",
        "useColumn": "Select a column in the table"
    },
    "de": {
        "statusDraft": "Entwurf",
        "createNewJobFile": "Mehrere Listings aus einer Datei erstellen",
        "createNewJobFile_Desc": "Mit einem Batch-Job können Sie basierend auf den von Ihnen in einer Excel-Datei bereitgestellten Daten gleichzeitig mehrere Listings erstellen. Dabei wird pro Zeile in Ihrer Excel-Datei ein Listing erstellt. Für jedes Angebot wird 1 Credit berechnet.",
        "jobName": "Jobname",
        "selectName": "Wählen Sie einen Namen",
        "jobName_Desc": "Bitte geben Sie einen Namen für Ihren Job ein. Der Jobname hat keinen Einfluss auf das Listing, sondern dient dazu, Ihre Jobs voneinander unterscheiden zu können. Sie können den Jobnamen nachträglich nicht ändern.",
        "jobName_Note": "Ihr Name muss mindestens 10 Zeichen lang sein",
        "uploadFile": "Datei hochladen",
        "uploadFile_Desc": "Bitte laden Sie eine Excel-Datei (.xlsx) hoch, um die Produktinformationen für Ihren Job bereitzustellen. Ihre Excel-Datei kann maximal 50.000 Zeilen enthalten.",
        "noFileUploaded": "Sie haben keine Datei hochgeladen",
        "uploadExcelFile": "Laden sie eine Excel-Datei hoch",
        "selectPrompt": "Wählen Sie einen Prompt",
        "selectPrompt_Desc": "Bitte wählen Sie einen Prompt für Ihren Job. Der Prompt sollte entsprechend Ihrem gewünschten Ausgabeformat gewählt werden.",
        "pleaseSelectPrompt": "Bitte wählen Sie einen Prompt aus!",
        "copyHeadersToPlaceholder": "Möchten Sie Spaltenüberschriften als Platzhalterwert verwenden?",
        "linkTitleToPost": "Link zum Post",
        "selectPlaceholders_Desc": "Bitte ordnen Sie die Platzhalter des ausgewählten Prompts den Spalten Ihrer Excel-Datei zu. Klicken Sie dazu auf das Dropdown-Menü, um den entsprechenden Platzhalter auszuwählen, der zu den Daten der jeweiligen Spalte passt.",
        "selectPlaceholders_Note_1": "Die Datei enthält {count} Zeilen. | Die Datei enthält {count} Zeile. | Die Datei enthält {count} Zeilen.",
        "selectPlaceholders_Note_2": "Es werden {count} Credits verwendet. | Es wird {count} Credit verwendet. | Es werden {count} Credits verwendet.",
        "selectPlaceholders_Note_3": "Die ersten {count} Zeilen werden angezeigt.",
        "showMore": "Mehr anzeigen",
        "selectLanguageJob": "Wählen Sie eine Ausgabesprache für Ihren Job",
        "startJob": "Job starten",
        "startJob_Desc": "Bitte überprüfen Sie Ihre Eingaben sorgfältig. Verbrauchte Credits können nicht zurückerstattet werden. Sobald ein Job gestartet wurde, kann dieser nicht mehr bearbeitet werden. Sie können Ihren Auftrag alternativ als Entwurf speichern.",
        "startJobFor": "Job starten für",
        "saveAsDraft": "Als Entwurf speichern",
        "creditInButton": "0 credits | 1 kredit | {count} credits",
        "checkboxAgree": "Mir ist bewusst, dass die Credits auch im Falle eines Abbruchs nicht zurückerstattet werden können, sobald Ihr Job gestartet und Ihre Listings erstellt wurden.",
        "confirmMessage": "Von Ihnen vorgenommene Änderungen werden möglicherweise nicht gespeichert.",
        "notEnoughCredits": "Nicht genügend Credits.",
        "onlyUsed": "Es werden nur die ersten {count} Zeilen verwendet. | Es wird nur die erste Zeile verwendet. | Es werden nur die ersten {count} Zeilen verwendet.",
        "blacklist": "Verwenden Sie eine Blacklist für Ausgabefelder",
        "blacklist_Desc": "Keine Felder | Diese Wörter werden aus der Ausgabe entfernt - | Diese Wörter werden aus den Ausgabefeldern entfernt - ",
        "blacklistLabel": "Blacklist - ",
        "blacklistPlaceholderTitle": "Als Blacklist",
        "placeholderBlacklist": "Elemente für die Blacklist",
        "customBlacklist": "Benutzerdefiniert",
        "useColumn": "Wählen Sie eine Spalte in der Tabelle aus"
    }
}
</i18n>
