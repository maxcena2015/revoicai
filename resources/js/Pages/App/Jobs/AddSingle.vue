<template>
    <AppLayout :title="$t('singleJob')">
        <template #pageTitle>
            {{ $t('createNewJob') }}
        </template>
        <template #pageTitleDescription>
            <div class="mt-2 text-sm text-gray-500">
                {{ $t('createNewJob_Desc') }}
            </div>
        </template>

        <template #content>
            <FormFullSection @submitted="createJob">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>1.</span> {{ $t('selectName') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('selectName_Desc') }}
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
                            <span>2.</span> {{ $t('selectPrompt') }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('selectPrompt_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-2">
                            <!-- Prompts -->
                            <div class="col-span-12 sm:col-span-4">
                                <SelectForm
                                    id="job-prompt"
                                    v-model="formJob.prompt_id"
                                    :options="promptsOptions"
                                    name="prompt"
                                    class="mt-3"
                                />
                                <InputError :message="formJob.errors.prompt_id" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>3.</span> {{ $t('fillPlaceholders') }}
                        </h3>
                    </div>

                    <template v-if="selectedPrompt">
                        <div class="col-span-12 sm:col-span-6">
                            <p class="mt-5 text-sm text-gray-400">
                                {{ $t('predefinedFields_Desc') }}
                            </p>
                        </div>

                        <div class="col-span-12 sm:col-span-4">
                            <div class="mt-2 grid grid-cols-2 gap-6">
                                <div
                                    v-for="(predefinedField, key) in outputFormatPredefinedFields"
                                    :key="key"
                                >
                                    <InputLabel
                                        :for="'predefined-field' + key"
                                        class="block font-medium text-sm text-gray-700"
                                    >
                                        {{ predefinedField.name }}
                                        <span
                                            v-if="predefinedField.required"
                                            class="text-status-cancel"
                                            v-text="window.PROMPT_SYMBOL_REQUIRED"
                                        />
                                    </InputLabel>

                                    <TextInput
                                        :id="'predefined-field' + key"
                                        v-model="formJob.items[0][predefinedField.name.toLowerCase().replaceAll(' ', '_')]"
                                        name="name"
                                        type="text"
                                        class="mt-1 block w-full"
                                        autocomplete="off"
                                    />

                                    <div class="flex relative">
                                        <InputError :message="formJob.errors['items.0.' + predefinedField.key]" class="mt-1" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="col-span-12 sm:col-span-6">
                        <p class="mt-5 text-sm text-gray-400">
                            {{ $t('fillPlaceholders_Desc') }}
                        </p>
                    </div>

                    <div class="col-span-12 sm:col-span-4">
                        <template v-if="selectedPrompt && selectedPromptPlaceholders">
                            <template
                                v-for="(placeholder, key) in selectedPromptPlaceholders"
                                :key="key"
                            >
                                <div class="flex justify-end relative my-2">
                                    <textarea
                                        :id="key + '-prompt-field'"
                                        v-model="formJob.items[0][key]"
                                        rows="6"
                                        class="block w-full resize-y rounded-md border-0 py-1.5 pb-10 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        :placeholder="$t('placeholderEnterData')"
                                    />

                                    <div class="absolute bottom-2 right-2 bg-status-finish text-white py-1 px-2 rounded-full font-bold text-sm">
                                        {{ placeholder }}
                                    </div>
                                </div>

                                <div class="flex relative">
                                    <InputError :message="formJob.errors['items.0.' + key]" class="mt-1" />
                                </div>
                            </template>

                            <template v-if="blacklistForFields">
                                <InputLabel
                                    for="blacklists-selected"
                                    class="mt-6 block font-medium text-sm text-gray-700"
                                    :value="$t('blacklist')"
                                />
                                <!-- Blacklists options -->
                                <div class="col-span-1">
                                    <SelectForm
                                        id="blacklists-selected"
                                        v-model="blacklistsSelected"
                                        :options="blacklistsOptions"
                                        name="blacklists_selected"
                                        class="mt-3"
                                    />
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
                                        v-model="formJob.blacklists_data"
                                        rows="3"
                                        class="block w-full resize-y rounded-md border-0 p-2 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        :placeholder="$t('placeholderBlacklist')"
                                    />
                                    <InputError :message="formJob.errors['blacklists_data.0.items']" class="mt-1" />
                                </template>
                            </template>
                        </template>

                        <template v-else>
                            <InputError :message="$t('pleaseSelectPrompt')" class="italic" />
                        </template>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium">
                            <span>4.</span> {{ $t('selectOutputLanguage') }}
                        </h3>

                        <div class="grid grid-cols-6 gap-2">
                            <!-- OUTPUT LANG -->
                            <div class="col-span-12 sm:col-span-1">
                                <SelectForm
                                    id="job-output-lang"
                                    v-model="formJob.output_lang"
                                    :options="outputLangsOptions"
                                    name="output_lang"
                                    class="mt-3"
                                />
                                <InputError :message="formJob.errors.output_lang" class="mt-2" />
                            </div>
                        </div>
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

                            <InputError v-if="!isEnoughTeamCredits" :message="errorMessageCredits" class="mt-2 italic col-span-6" />
                        </div>
                    </div>
                </template>

                <template #actions>
                    <!-- SUBMIT -->
                    <div class="flex w-full items-center justify-start">
                        <SecondaryButton
                            class="inline-flex mr-3"
                            @click="createJob"
                        >
                            {{ $t('saveAsDraft') }}
                        </SecondaryButton>

                        <PrimaryButton
                            class="inline-flex disabled:opacity-50"
                            type="button"
                            :disabled="!canStartJob || !isEnoughTeamCredits"
                            @click="createJob({ is_start: true })"
                        >
                            {{ $t('startJobFor') }} {{ $t('creditInButton', 1) }}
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
import SelectForm from '@/Components/SelectForm.vue'

const props = defineProps({
    prompts: Object,
    jobOutputLangs: Object,
    teamBlacklists: Object,
    jobTypes: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()

const { isEnoughTeamCredits } = useCredits()

const formJob = useForm({
    _method: 'POST',
    name: null,
    prompt_id: 0,
    output_lang: 'en',
    items: [],
    blacklists_data: ''
})

useExitConfirmation({
    check: () => formJob.isDirty,
    message: t('confirmMessage'),
    allowedUrls: [
        route('jobs.job.store'),
        route('jobs.job.file-upload')
    ]
})

const selectedPrompt = computed(() => {
    return props.prompts.find(prompt => prompt.id == formJob.prompt_id)
})

const selectedPromptPlaceholders = computed(() => {
    return selectedPrompt.value?.placeholders ?? []
})

const firstOptionEmpty = { value: 0, label: '' }

const promptsOptions = computed(() => {
    const promptsOptions = props.prompts.map((prompt) => (
        {
            value: prompt.id,
            label: prompt.name + ' (' + $stringFormat(props.jobTypes[prompt.type]) + ' - ' + $stringFormat(prompt?.output_format?.name) + ')' + (prompt.is_system ? ' - ' + prompt.created_by : '')
        }
    ))

    return [firstOptionEmpty, ...promptsOptions]
})

const outputLangsOptions = computed(() => {
    const outputLangsOptions = props.jobOutputLangs && Object.keys(props.jobOutputLangs)
        ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] }) )
        : []

    return [firstOptionEmpty, ...outputLangsOptions]
})

const blacklistsSelected = ref(null)

const blacklistsOptions = computed(() => {
    return [
        { value: null, label: '' },
        { value: window.BLACKLIST_USE_CUSTOM_ITEMS, label: t('customBlacklist') },
        ...props.teamBlacklists?.map((teamBlacklist) => ({ value: teamBlacklist.id, label: t('blacklistLabel') + teamBlacklist.name })) ?? []
    ]
})

const blacklistSelectedItems = computed(() => {
    return props.teamBlacklists?.find((teamBlacklist) => teamBlacklist.id == blacklistsSelected.value)?.items ?? []
})

const canStartJob = ref(false)

const errorMessageCredits = computed(() => {
    return !isEnoughTeamCredits.value && canStartJob.value
        ? t('notEnoughCredits')
        : ''
})

const getBlacklistData = () => {
    if (blacklistsSelected.value === null) {
        return null
    }

    let blacklistitems = blacklistsSelected.value > window.BLACKLIST_USE_CUSTOM_ITEMS ? blacklistSelectedItems.value: []

    if (blacklistsSelected.value == window.BLACKLIST_USE_CUSTOM_ITEMS && formJob.blacklists_data?.length > 0) {
        blacklistitems = formJob.blacklists_data.trim().split(' ').filter(Boolean)
    }

    return [{ key: blacklistsSelected.value, items: blacklistitems }]
}

const createJob = ({ is_start }) => {

    formJob.transform(data => ({
        ...data,
        blacklists_data: getBlacklistData(),
        is_start: is_start ?? false
    })).post(route('jobs.job.store'), {
        errorBag: 'createJob',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const outputFormatPredefinedFields = computed(() => {
    return outputFormatByPrompt.value?.fields?.filter(field => field.predefined_job && field.is_active) ?? []
})

const outputFormatByPrompt = computed(() => {
    return selectedPrompt.value?.output_format ?? null
})

const blacklistForFields = computed(() => {
    return outputFormatByPrompt.value?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? null
})

const blacklistDesc = computed(() => {
    return blacklistForFields.value
        ? t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field =>  '"' + field.name + '"').join(', '), ':')
        : ''
})

watch(() => formJob.prompt_id, () => {
    if (selectedPrompt.value) {
        const arrayKeys = Object.keys(selectedPromptPlaceholders.value)

        formJob.items = []
        let obj = {}

        outputFormatPredefinedFields.value.forEach((field) => {
            obj[field.key] = ''
        })

        if (arrayKeys.length > 0) {
            arrayKeys.forEach((key) => {
                obj[key] = ''
            })
        }

        formJob.items.push(obj)
    }
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "singleJob": "Single Job",
        "createNewJob": "Create single listing",
        "createNewJob_Desc": "You can create a single listing by selecting a prompt and entering the product data manually. Single listings count as one job and will be charged with 1 credit.",
        "selectName": "Select a name",
        "selectName_Desc": "Please enter a name for your job in the text field. The job name has no influence on the listing but serves to distinguish your jobs from one another. You cannot change the name of your job afterwards.",
        "jobName_Note": "Your name must be at least 10 characters long",
        "selectPrompt": "Select a prompt",
        "selectPrompt_Desc": "Please select a prompt for your job. The prompt should be chosen accordingly to your desired output format.",
        "predefinedFields_Desc": "In the text fields, you can manually enter your product data to create your listing. The text fields correspond to the placeholders in your prompt. These are predefined placeholders.",
        "fillPlaceholders": "Enter your data",
        "fillPlaceholders_Desc": "Enter your product data here to create the listing.",
        "placeholderEnterData": "Enter data for this placeholder",
        "pleaseSelectPrompt": "Please select a prompt!",
        "blacklist": "Use blacklist for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistLabel": "Blacklist - ",
        "customBlacklist": "Custom",
        "placeholderBlacklist": "Items for blacklist",
        "selectOutputLanguage": "Select output language for your job",
        "startJob": "Start job or save as draft",
        "startJob_Desc": "Please check your settings carefully. Credits used are not refundable. Once a job is started it cannot be edited anymore. You can also save your job as a draft and come back to edit it again.",
        "startJobFor": "Start job for",
        "saveAsDraft": "Save as draft",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "I understand that once the job was started and listings are created those credits cannot be refunded in case of an error.",
        "confirmMessage": "Changes you made may not be saved.",
        "notEnoughCredits": "Not enough credits."
    },
    "de": {
        "singleJob": "Einzelnes Listing",
        "createNewJob": "Einzelnes Listing erstellen",
        "createNewJob_Desc": "Sie können ein einzelnes Listing erstellen, indem Sie einen Prompt auswählen und die Produktdaten manuell eingeben. Einzelne Listings gelten als ein Job und werden mit 1 Credit berechnet.",
        "jobName_Note": "Ihr Name muss mindestens 10 Zeichen lang sein",
        "selectName": "Wählen Sie einen Namen",
        "jselectName_Desc": "Bitte geben Sie einen Namen für Ihren Job ein. Der Jobname hat keinen Einfluss auf das Listing, sondern dient dazu, Ihre Jobs voneinander unterscheiden zu können. Sie können den Jobnamen nachträglich nicht ändern.",
        "selectPrompt": "Wählen Sie einen Prompt",
        "selectPrompt_Desc": "Bitte wählen Sie einen Prompt für Ihren Job. Der Prompt sollte entsprechend Ihrem gewünschten Ausgabeformat gewählt werden.",
        "predefinedFields_Desc": "In den Textfeldern können Sie Ihre Produktdaten zur Erstellung Ihres Listings manuell eingeben. Die Textfelder entsprechen den Platzhaltern in Ihrem Prompt. Dies sind vordefinierte Platzhalter.",
        "fillPlaceholders": "Geben Sie Ihre Daten ein",
        "fillPlaceholders_Desc": "Geben Sie hier Ihre Produktdaten zur Erstellung des Listings ein.",
        "placeholderEnterData": "Geben Sie Daten für diesen Platzhalter ein",
        "pleaseSelectPrompt": "Bitte wählen Sie einen Prompt aus!",
        "blacklist": "Verwenden Sie eine Blacklist für Ausgabefelder",
        "blacklist_Desc": "Keine Felder | Diese Wörter werden aus der Ausgabe entfernt - | Diese Wörter werden aus den Ausgabefeldern entfernt - ",
        "blacklistLabel": "Blacklist - ",
        "customBlacklist": "Benutzerdefiniert",
        "placeholderBlacklist": "Elemente für die Blacklist",
        "selectOutputLanguage": "Wählen Sie die Ausgabesprache für Ihren Job aus",
        "startJob": "Job starten oder als Entwurf speichern",
        "startJob_Desc": "Bitte überprüfen Sie Ihre Eingaben sorgfältig. Verbrauchte Credits können nicht zurückerstattet werden. Sobald ein Job gestartet wurde, kann dieser nicht mehr bearbeitet werden. Sie können Ihren Auftrag alternativ als Entwurf speichern.",
        "startJobFor": "Job starten für",
        "saveAsDraft": "Als Entwurf speichern",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "Mir ist bewusst, dass anfallende Kosten im Falle eines Fehlers nicht zurückerstattet werden können, sobald der Auftrag gestartet und Listings erstellt wurden.",
        "confirmMessage": "Die von Ihnen vorgenommenen Änderungen werden möglicherweise nicht gespeichert.",
        "notEnoughCredits": "Nicht genügend Credits."
    }
}
</i18n>
