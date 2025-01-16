<template>
    <AppLayout :title="$t('singleJob')">
        <template #pageTitle>
            {{ job.name }}
            <span class="italic text-xs text-gray-400">- {{ $t('statusDraft') }}</span>
        </template>

        <template #content>
            <FormFullSection @submitted="updateJob">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        {{ $t('singleListing_Desc') }}
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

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
                                    v-model="formJob.name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    autocomplete="off"
                                />
                                <InputError :message="formJob.errors.name" class="mt-2" />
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
                            <div class="col-span-12 sm:col-span-4">
                                <SelectForm
                                    id="job-prompt"
                                    v-model="placeholdersSelectedPrompt.id"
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
                            <span>3.</span> {{ $t('fillPlaceholders') }}
                        </h3>
                    </div>

                    <template v-if="outputFormatPredefinedFields.length > 0">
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
                                        v-model="formJob.items[0][predefinedField.key]"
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
                        <template
                            v-for="(placeholder, key) in placeholdersSelectedPrompt?.placeholders"
                            :key="key"
                        >
                            <div class="flex justify-end relative mt-4">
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
                            </template>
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
                    <div class="flex w-full items-center justify-between">
                        <div class="inline-flex">
                            <SecondaryButton
                                class="inline-flex mr-3"
                                @click="updateJob"
                            >
                                {{ $t('updateJob') }}
                            </SecondaryButton>

                            <PrimaryButton
                                class="inline-flex disabled:opacity-50"
                                type="button"
                                :disabled="!canStartJob || !isEnoughTeamCredits"
                                @click="updateJob({ is_start: true })"
                            >
                                {{ $t('startJobFor') }} {{ $t('creditInButton', 1) }}
                            </PrimaryButton>

                            <InputError :message="formJob.errors.status" class="mt-2" />
                        </div>

                        <div class="inline-flex">
                            <DangerButton
                                class="ml-3 whitespace-nowrap disabled:opacity-50"
                                :class="{ 'opacity-25': deleteForm.processing }"
                                :disabled="deleteForm.processing || canStartJob"
                                @click="confirmingJobDeletion = true"
                            >
                                {{ $t('deleteJob') }}
                            </DangerButton>
                        </div>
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
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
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
import { computed, onMounted, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useGlobalProperties, useCredits } from '@/Composables'
import AppLayout from '@/Layouts/AppLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectForm from '@/Components/SelectForm.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'

const props = defineProps({
    job: Object,
    jobOutputLangs: Object,
    teamBlacklists: Object,
    jobTypes: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()

const { isEnoughTeamCredits } = useCredits()

const errorMessageCredits = ref('')

const getJobItems = () => {
    let arrayRows = []

    props.job.items?.forEach((item) => {
        arrayRows.push(item.row)
    })

    return arrayRows
}

const formJob = useForm({
    _method: 'PUT',
    name: props.job.name,
    output_lang: props.job.output_lang,
    items: getJobItems(),
    blacklists_data: props.job?.items[0].blacklist_data?.key == window.BLACKLIST_USE_CUSTOM_ITEMS ? props.job.items[0].blacklist_data.items.join(' ') : ''
})

const placeholdersSelectedPrompt = ref(props.job?.prompt)

const canStartJob = ref(false)

watch(() => canStartJob.value, () => {
    errorMessageCredits.value = canStartJob.value
        ? t('notEnoughCredits')
        : ''
})

const getBlacklistData = () => {
    if (blacklistsSelected.value === null) {
        return null
    }

    let blacklistitems = blacklistsSelected.value > window.BLACKLIST_USE_CUSTOM_ITEMS ? blacklistSelectedItems.value : []

    if (blacklistsSelected.value == window.BLACKLIST_USE_CUSTOM_ITEMS && formJob.blacklists_data?.length > 0) {
        blacklistitems = formJob.blacklists_data.trim().split(' ').filter(Boolean)
    }

    return [{
        key: blacklistsSelected.value,
        items: blacklistitems
    }]
}

const updateJob = ({ is_start }) => {
    formJob.transform(data => ({
        ...data,
        status: props.job.status,
        blacklists_data: getBlacklistData(),
        is_start: is_start ?? false
    })).post(route('jobs.job.update', props.job.id), {
        errorBag: 'createUpdateJob',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const outputFormatPredefinedFields = ref([])

onMounted(() => {
    outputFormatPredefinedFields.value = props.job?.prompt?.output_format?.fields?.filter(field => field.predefined_job && field.is_active) ?? []
})

const promptsOptions = computed(() => {
    const prompt = props.job?.prompt ?? null
    return [{
        value: placeholdersSelectedPrompt.value.id,
        label: prompt.name + ' (' + $stringFormat(props.jobTypes[prompt?.output_format?.job_type]) + ' - ' + $stringFormat(prompt?.output_format?.name) + ')' + (prompt.is_system ? ' - ' + prompt.created_by : '')
    }]
})

const outputLangsOptions = computed(() => {
    if (props.jobOutputLangs) {
        const outputLangsOptions = Object.keys(props.jobOutputLangs) ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] })) : []
        return [{ value: '', label: '' }, ...outputLangsOptions]
    }

    return []
})

const blacklistsSelected = ref(props.job?.items[0].blacklist_data?.key ?? null)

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

const blacklistForFields = computed(() => {
    return props.job?.prompt?.output_format?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? null
})

const blacklistDesc = computed(() => {
    return blacklistForFields.value
        ? t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field => '"' + field.name + '"').join(', '), ':')
        : ''
})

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
        "singleJob": "Single Job",
        "singleListing": "Single listing",
        "singleListing_Desc": "Description for single listing",
        "jobName": "Job name",
        "jobName_Desc": "Description for name",
        "selectedPrompt": "Selected prompt",
        "selectedPrompt_Desc": "Description for selected prompt",
        "predefinedFields_Desc": "Description for predefined fields in output format",
        "fillPlaceholders": "Fill placeholders",
        "fillPlaceholders_Desc": "Description for fill placeholders",
        "placeholderEnterData": "Enter data for this placeholder",
        "pleaseSelectPrompt": "Please select a Prompt!",
        "blacklist": "Use blacklist for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "blacklistLabel": "Blacklist - ",
        "customBlacklist": "Custom",
        "placeholderBlacklist": "Placeholder for blacklist",
        "selectOutputLanguage": "Select output language for you job",
        "startJob": "Start job",
        "startJob_Desc": "Description for Job type",
        "startJobFor": "Start job for",
        "updateAsDraft": "Update as Draft",
        "deleteJob": "Delete job",
        "creditInButton": "0 credits | 1 credit | {count} credits",
        "checkboxAgree": "I understand that once the job was started and listings are created those credits cannot be refunded in case of an error.",
        "notEnoughCredits": "Not enough credits."
    },
    "de": {
        "modal": {
            "deleteJob": "Job löschen",
            "deleteJob_Sure": "Möchten Sie den Job wirklich löschen?",
            "delete": "Löschen"
        },
        "statusDraft": "Entwurf",
        "singleJob": "Einzelner Job",
        "singleListing": "Einzelnes Listing",
        "singleListing_Desc": "Sie können ein einzelnes Listing erstellen, indem Sie einen Prompt auswählen und die Produktdaten manuell eingeben. Einzelne Listings gelten als ein Job und werden mit 1 Credit berechnet.",
        "jobName": "Jobname",
        "jobName_Desc": "Bitte geben Sie einen Namen für Ihren Job ein. Der Jobname hat keinen Einfluss auf das Listing, sondern dient dazu, Ihre Jobs voneinander unterscheiden zu können. Sie können den Jobnamen nachträglich nicht ändern.",
        "selectedPrompt": "Ausgewählter Prompt",
        "selectedPrompt_Desc": "Bitte wählen Sie einen Prompt für Ihren Job. Der Prompt sollte entsprechend Ihrem gewünschten Ausgabeformat gewählt werden.",
        "predefinedFields_Desc": "In den Textfeldern können Sie Ihre Produktdaten zur Erstellung Ihres Listings manuell eingeben. Die Textfelder entsprechen den Platzhaltern in Ihrem Prompt. Dies sind vordefinierte Platzhalter.",
        "fillPlaceholders": "Geben Sie Ihre Daten ein",
        "fillPlaceholders_Desc": "In der Tabelle sehen Sie, welche Platzhalter welchen Spalten zugeordnet worden sind.",
        "placeholderEnterData": "Geben Sie die Daten für diesen Platzhalter ein",
        "pleaseSelectPrompt": "Bitte wählen Sie einen Prompt aus!",
        "blacklist": "Verwenden Sie eine Blacklist für Ausgabefelder",
        "blacklist_Desc": "Keine Felder | Diese Wörter werden aus der Ausgabe entfernt - | Diese Wörter werden aus den Ausgabefeldern entfernt - ",
        "blacklistLabel": "Blacklist - ",
        "customBlacklist": "Benutzerdefiniert",
        "placeholderBlacklist": "Platzhalter für Blacklist",
        "selectOutputLanguage": "Wählen Sie eine Ausgabesprache für Ihren Job",
        "startJob": "Job starten",
        "startJob_Desc": "Bitte überprüfen Sie Ihre Eingaben sorgfältig. Verbrauchte Credits können nicht zurückerstattet werden. Sobald ein Job gestartet wurde, kann dieser nicht mehr bearbeitet werden. Sie können Ihren Auftrag alternativ als Entwurf speichern.",
        "startJobFor": "Job starten für",
        "updateAsDraft": "Entwurf aktualisieren",
        "deleteJob": "Job löschen",
        "creditInButton": "0 credits | 1 kredit | {count} credits",
        "checkboxAgree": "Mir ist bewusst, dass anfallende Kosten im Falle eines Fehlers nicht zurückerstattet werden können, sobald der Auftrag gestartet und Listings erstellt wurden.",
        "notEnoughCredits": "Nicht genügend Credits."
    }
}
</i18n>
