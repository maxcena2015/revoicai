<template>
    <AppLayout :title="pageTitle">
        <template #pageNotice>
            <Notice
                v-if="listing.needs_improvement"
                :show="listing.needs_improvement"
                :message="$t('messageNoticeNeedsImprovement')"
                :classes="'mt-4 bg-red-200'"
            />
        </template>

        <template #pageTitle>
            {{ pageTitle }}
        </template>

        <template #content>
            <div>
                <dl class="mt-5 grid grid-cols-4 gap-4 sm:grid-cols-4">
                    <div class="col-span-2 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                        <dt class="truncate text-sm font-medium text-gray-500">
                            {{ $t('jobName') }}
                        </dt>
                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            {{ $stringFormat(listing.job?.name) }}
                        </dd>
                    </div>

                    <div class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                        <dt class="truncate text-sm font-medium text-gray-500">
                            {{ $t('outputFormat') }}
                        </dt>
                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            {{ $stringFormat(listing.job?.type_name) }} - {{ $stringFormat(currentOutputFormat?.name) }}
                        </dd>
                    </div>

                    <div class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                        <dt class="truncate text-sm font-medium text-gray-500">
                            {{ $t('outputLanguage') }}
                        </dt>
                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            {{ $stringFormat(listing.job?.output_lang_name) }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="mt-5 bg-white shadow sm:rounded-md sm:rounded-md">
                <div class="p-4 py-5 sm:p-6">
                    <div class="grid grid-cols-4 gap-4 sm:grid-cols-4 items-start">
                        <div class="col-span-2">
                            <div
                                v-if="(predefinedJobFields && predefinedJobFields.length > 0) ?? false"
                                class="grid grid-cols-2 gap-4 sm:grid-cols-2"
                            >
                                <div
                                    v-for="predefinedField in predefinedJobFields"
                                    :key="predefinedField.id"
                                >
                                    <div class="text-sm font-semibold tracking-tight text-gray-900">
                                        {{ predefinedField.name }}
                                    </div>
                                    <div class="text-sm">
                                        {{ predefinedField.fieldValue }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-1">
                            <label class="text-sm font-semibold tracking-tight text-gray-900 truncate" for="blacklists-selected">
                                {{ $t('status') }}
                            </label>

                            <select
                                id="blacklists-selected"
                                v-model="listingStatus"
                                class="w-full rounded-md border-0 bg-white py-1 pl-3 pr-8 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 text-gray-900"
                                @change="updateStatus"
                            >
                                <option v-for="jobType in listingStatusesOptions" :key="jobType.value" :value="jobType.value">
                                    {{ jobType.label }}
                                </option>
                            </select>

                            <InputError :message="updateStatusForm.errors.status" class="mt-2 block" />
                        </div>

                        <div class="col-span-1">
                            <ComboboxForm
                                v-model="listingAssignedUserId"
                                :options="teamUsersOptions"
                                :title="$t('assignedTo')"
                                title-class="text-sm font-semibold tracking-tight text-gray-900"
                                :start="1"
                                selectable
                                @update:model-value="assignedToUser"
                            />
                            <InputError :message="updateAssignedUserForm.errors.assigned_user_id" class="mt-2 block" />
                        </div>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div
                        v-if="contentFields.length > 0"
                        class="col-span-12 sm:col-span-6"
                    >
                        <div
                            v-for="contentField in contentFields"
                            :key="contentField.id"
                            class="mb-6"
                        >
                            <div class="text-sm font-semibold tracking-tight text-gray-900">
                                {{ contentField.name }}
                            </div>

                            <template v-if="contentField.is_array && contentField.listing_each_item">
                                <template
                                    v-for="(itemValue, index) in contentField.fieldValue"
                                    :key="index"
                                >
                                    <div class="mt-1 flex">
                                        <FieldValueCounter
                                            :field-value="itemValue"
                                            :min="contentField.listing_min_bytes"
                                            :max="contentField.listing_max_bytes"
                                        />
                                        <SecondaryButton
                                            class="ml-2 !px-3 !py-2 text-xxs leading-3"
                                            @click="redoDataByField(contentField, index)"
                                        >
                                            {{ $t('redo') }}
                                        </SecondaryButton>
                                    </div>

                                    <div
                                        class="mb-2 text-sm whitespace-pre-wrap"
                                        :class="contentField.show_in_table ? 'font-bold' : ''"
                                        v-html="itemValue"
                                    />
                                </template>
                            </template>

                            <template v-else>
                                <div class="mt-1 flex">
                                    <FieldValueCounter
                                        :field-value="Array.isArray(contentField.fieldValue) ? contentField.fieldValue.join('') : contentField.fieldValue"
                                        :min="contentField.listing_min_bytes"
                                        :max="contentField.listing_max_bytes"
                                    />
                                    <SecondaryButton
                                        class="ml-2 !px-3 !py-2 text-xxs leading-3"
                                        @click="redoDataByField(contentField)"
                                    >
                                        {{ $t('redo') }}
                                    </SecondaryButton>
                                </div>

                                <div
                                    class="mt-2 text-sm whitespace-pre-wrap"
                                    :class="contentField.show_in_table ? 'font-bold' : ''"
                                    v-html="Array.isArray(contentField.fieldValue) ? contentField.fieldValue.join('\n') : contentField.fieldValue"
                                />
                            </template>


                            <button
                                type="button"
                                class="text-xs text-indigo-600 hover:underline"
                                @click="editDataByField(contentField)"
                            >
                                {{ $t('clickToEdit') }}
                            </button>
                        </div>
                    </div>

                    <div v-if="listing.status == window.JOB_LISTIND_STATUS_ERROR" class="col-span-12 sm:col-span-6">
                        <SectionBorder class="col-span-12 sm:col-span-6" />

                        <div class="bg-white p-4 shadow sm:rounded-md min-h-full">
                            <div>
                                <p class="text-sm text-gray-400 font-bold">
                                    {{ $t('errorContentData') }}:
                                </p>
                            </div>

                            <HighCode
                                ref="errorContentData"
                                class="code"
                                theme="light"
                                lang="json"
                                height="auto"
                                width="100%"
                                border-radius="0.25rem"
                                font-size="12px"
                                lang-name=" "
                                :copy="false"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end px-4 py-3 bg-gray-50 text-right sm:px-6 shadow sm:rounded-bl-md sm:rounded-br-md">
                    <div class="flex w-full items-center justify-end">
                        <Link
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                            :href="currentOutputFormat ?? null
                                ? route('listings.output-format.index', currentOutputFormat.id)
                                : route('listings.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Edit field data Listing Modal -->
            <UpdateFieldModal
                :show="confirmingUpdateFieldData"
                @close="closeUpdateFieldModal"
            >
                <template #name>
                    {{ editFieldData.name }}
                </template>

                <template #value>
                    <template v-if="editFieldData.is_array">
                        <div v-if="!editFieldData.each_item">
                            <FieldValueCounter
                                :field-value="Array.isArray(editFieldData.value) ? editFieldData.value.join('') : editFieldData.value"
                                :min="editFieldData.min_bytes"
                                :max="editFieldData.max_bytes"
                            />
                        </div>

                        <template
                            v-for="(value, index) in editFieldData.value"
                            :key="index"
                        >
                            <div v-if="editFieldData.each_item" class="mt-2">
                                <FieldValueCounter
                                    :field-value="value"
                                    :min="editFieldData.min_bytes"
                                    :max="editFieldData.max_bytes"
                                    :index="index"
                                />
                            </div>

                            <span class="mb-1 mr-2 inline-flex text-left items-center gap-x-1.5 rounded-md bg-gray-50 px-2 py-1 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                {{ value }}

                                <button
                                    type="button"
                                    class="group relative ml-2 -mr-1 h-4 w-4 rounded-sm hover:bg-gray-500/20"
                                    :title="$t('modal.changeItem')"
                                    @click="changeItem(index, value)"
                                >
                                    <PencilIcon class="h-4 w-4 stroke-gray-600/50 group-hover:stroke-gray-600/75" aria-hidden="true" />
                                </button>
                                <button
                                    type="button"
                                    class="group relative -mr-1 h-4 w-4 rounded-sm hover:bg-gray-500/20"
                                    :title="$t('modal.deleteItem')"
                                    @click="editFieldData.value.splice(index, 1)"
                                >
                                    <XMarkIcon class="h-4 w-4 stroke-gray-600/50 group-hover:stroke-gray-600/75" aria-hidden="true" />
                                </button>
                            </span>
                        </template>

                        <SectionBorder class="col-span-12 sm:col-span-6 mb-4" :classes="'my-3'" />

                        <div v-if="editFieldData.each_item" class="w-full flex justify-start items-top">
                            <FieldValueCounter
                                :field-value="itemData.value"
                                :min="editFieldData.min_bytes"
                                :max="editFieldData.max_bytes"
                            />
                        </div>

                        <div class="w-full flex justify-center items-top">
                            <textarea
                                v-model="itemData.value"
                                rows="3"
                                class="w-full h-auto inline-flex resize-y rounded-md border-0 p-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            />

                            <div class="ml-4 w-36">
                                <PrimaryButton
                                    v-if="itemData.index === null"
                                    type="button"
                                    class="w-full h-fit inline-flex justify-center bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50"
                                    :class="{ '': itemData.value?.length > 0 }"
                                    :disabled="itemData.value?.length == 0 || editFieldData.value.includes(itemData.value)"
                                    @click="addNewItem(itemData.index)"
                                >
                                    {{ $t('modal.addItem') }}
                                </PrimaryButton>

                                <PrimaryButton
                                    v-else
                                    type="button"
                                    class="w-full h-fit inline-flex justify-center bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50"
                                    :class="{ '': itemData.value?.length > 0 }"
                                    :disabled="itemData.value?.length == 0 || (editFieldData.value.includes(itemData.value) && editFieldData.value.indexOf(itemData.value) != itemData.index)"
                                    @click="updateItem(itemData.index, itemData.value)"
                                >
                                    {{ $t('modal.updateItem') }}
                                </PrimaryButton>

                                <SecondaryButton
                                    class="w-full h-fit mt-2 justify-center disabled:opacity-50"
                                    :disabled="itemData.index === null"
                                    @click="clearItemData"
                                >
                                    {{ $t('modal.clear') }}
                                </SecondaryButton>
                            </div>
                        </div>
                    </template>

                    <template v-else>
                        <div class="mb-2">
                            <FieldValueCounter
                                :field-value="editFieldData.value"
                                :min="editFieldData.min_bytes"
                                :max="editFieldData.max_bytes"
                            />
                        </div>

                        <textarea
                            v-model="editFieldData.value"
                            rows="6"
                            class="w-full resize-y rounded-md border-0 p-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                        />
                    </template>

                    <div class="flex">
                        <InputError :message="listingDataForm.errors.field_value" class="mt-1" />
                    </div>
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="closeUpdateFieldModal"
                    >
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        @click="listingDataUpdate"
                    >
                        {{ $t('modal.updateFieldData') }}
                    </PrimaryButton>
                </template>
            </UpdateFieldModal>

            <DialogModal
                :show="confirmingRedoFieldData"
                @close="closeRedoFieldModal"
            >
                <template #title>
                    {{ $t('Confirmation') }}
                </template>

                <template #content>
                    {{ $t('modal.tokenForRedo') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="closeRedoFieldModal"
                    >
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        :disabled="listingDataRedoForm.processing"
                        @click="listingDataRedoUpdate"
                    >
                        {{ $t('modal.updateFieldData') }}
                    </PrimaryButton>
                </template>
            </DialogModal>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { useForm, Link } from '@inertiajs/vue3'
import { stringifyJSON } from '@/helpers'
import AppLayout from '@/Layouts/AppLayout.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import UpdateFieldModal from '@/Components/UpdateFieldModal.vue'
import DialogModal from '@/Components/DialogModal.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import InputError from '@/Components/InputError.vue'
import ComboboxForm from '@/Components/ComboboxForm.vue'
import FieldValueCounter from '@/Components/FieldValueCounter.vue'
import Notice from '@/Components/Notice.vue'
import { HighCode } from 'vue-highlight-code'
import 'vue-highlight-code/dist/style.css'
import { XMarkIcon, PencilIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    listing: Object,
    teamUsers: Object,
    listingStatuses: Object
})

const { t } = useI18n()

const listingData = ref(props.listing.data)
const listingStatus = ref(props.listing.status)
const listingAssignedUserId = ref(props.listing.assigned_user_id?.toString())

const pageTitle = ref('')

const showInTableFields = ref([])
const errorContentData = ref(null)

const getTitlePage = (listing_data) => {
    if (showInTableFields.value.length > 0 && listing_data) {
        const titleItems = Object.values(_.pick(listing_data, showInTableFields.value.map(field => field.key)))

        pageTitle.value = titleItems?.map(titleItem => Array.isArray(titleItem) ? titleItem.join(' ') : titleItem).join(' ') ?? ''
    } else {
        pageTitle.value = ''
    }
}

const currentOutputFormat = computed(() => {
    return props.listing?.job?.prompt?.output_format ?? null
})

const outputFieldsInResponse = computed(() => {
    return props.listing?.job?.prompt?.output_fields_in_response ?? []
})

const outputFormatFields = computed(() => {
    return currentOutputFormat.value?.active_fields.filter((field) => outputFieldsInResponse.value.length == 0 || !field.for_chat_gpt || field.for_chat_gpt && outputFieldsInResponse.value.includes(field.id)) ?? [] ?? []
})

onMounted(() => {
    showInTableFields.value = outputFormatFields.value?.filter((field) => field.show_in_table) ?? []

    if(props.listing.status == window.JOB_LISTIND_STATUS_ERROR && props.listing.error_content_data){
        errorContentData.value.modelValue = stringifyJSON(props.listing.error_content_data)
    }

    getTitlePage(listingData.value)
})

const predefinedJobFields = computed(() => {
    return outputFormatFields.value?.filter((field) => field.predefined_job).map((field) => ({ ...field, fieldValue: getValueData(field.key) })) ?? []
})

const contentFields = computed(() => {
    return outputFormatFields.value?.filter((field) => field.predefined_job == false).map((field) => ({ ...field, fieldValue: getValueData(field.key) })) ?? []
})

const confirmingUpdateFieldData = ref(false)

const closeUpdateFieldModal = () => {
    confirmingUpdateFieldData.value = false
    editFieldData.value = {}
    clearItemData()
}

const confirmingRedoFieldData = ref(false)

const closeRedoFieldModal = () => {
    confirmingRedoFieldData.value = false
    redoFieldData.value = {}
}

const getValueData = (fieldKey) => {
    return listingData.value[fieldKey] ?? ''
}

const editFieldData = ref({})

const editDataByField = (field) => {
    const fieldValue = listingData.value[field.key]

    editFieldData.value = {
        key: field.key,
        name: field.name,
        min_bytes: field.listing_min_bytes,
        max_bytes: field.listing_max_bytes,
        each_item: field.listing_each_item,
        is_array: field.is_array,
        value: field.is_array? [... Array.isArray(fieldValue)? fieldValue : [fieldValue]]: fieldValue
    }

    confirmingUpdateFieldData.value= true
}

const redoFieldData = ref({})

const redoDataByField = (field, index = null) => {
    const fieldValue = listingData.value[field.key]

    redoFieldData.value = {
        key: field.key,
        name: field.name,
        is_array: field.is_array,
        value_index: field.is_array ? index : null,
        value: field.is_array? [... Array.isArray(fieldValue)? fieldValue : [fieldValue]]: fieldValue
    }

    confirmingRedoFieldData.value= true
}

const listingDataForm = useForm({
    _method: 'PUT',
    field_key: null,
    field_value: null
})

const listingDataUpdate = () => {
    listingDataForm.transform(data => ({
        ...data,
        field_key: editFieldData.value.key,
        field_value: editFieldData.value.value
    })).post(route('listings.listing.update-field-data', props.listing.id), {
        errorBag: 'listingDataUpdate',
        preserveScroll: true,
        onSuccess: () => {
            listingData.value[editFieldData.value.key] = editFieldData.value.value
            getTitlePage(listingData.value)
            if(props.listing.needs_improvement && props.listing.status != window.JOB_LISTING_STATUS_FINALIZED){
                listingStatus.value = window.JOB_LISTING_STATUS_DRAFT
            }
            closeUpdateFieldModal()
        }
    })
}

const listingDataRedoForm = useForm({
    _method: 'PUT',
    field_key: null,
    field_name: null,
    field_array_index: null
})

const listingDataRedoUpdate = () => {
    listingDataRedoForm.transform(data => ({
        ...data,
        field_key: redoFieldData.value.key,
        field_name: redoFieldData.value.name,
        field_array_index: redoFieldData.value.value_index
    })).post(route('listings.listing.redo-field-data', props.listing.id), {
        errorBag: 'listingDataRedoUpdate',
        preserveScroll: true,
        onSuccess: (response) => {
            listingData.value[redoFieldData.value.key] = response.props.listing.data[redoFieldData.value.key]
            getTitlePage(listingData.value)
            if(props.listing.needs_improvement && props.listing.status != window.JOB_LISTING_STATUS_FINALIZED){
                listingStatus.value = window.JOB_LISTING_STATUS_DRAFT
            }
            closeRedoFieldModal()
        }
    })
}

const listingStatusesOptions = computed(() => {
    if (props.listingStatuses) {
        return Object.keys(props.listingStatuses) ? Object.keys(props.listingStatuses).map((key) => ({ value: key.toString(), label: props.listingStatuses[key] })) : []
    }

    return []
})

const teamUsersOptions = computed(() => [
    { id: null, value: t('all') },
    ...(props.teamUsers?.map(user => ({
        id: user.id,
        value: user.name
    })) ?? [])
])

const updateStatusForm = useForm({
    _method: 'PUT',
    status: null
})

const updateStatus = () => {
    updateStatusForm.transform(data => ({
        ...data,
        status: listingStatus.value
    })).post(route('listings.listing.update-status', props.listing.id), {
        errorBag: 'updateStatus',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const updateAssignedUserForm = useForm({
    _method: 'PUT',
    assigned_user_id: null
})

const assignedToUser = () => {
    updateAssignedUserForm.transform(data => ({
        ...data,
        assigned_user_id: listingAssignedUserId.value
    })).post(route('listings.listing.assigned-to-user', props.listing.id), {
        errorBag: 'updateAssignedUserForm',
        preserveScroll: true,
        onSuccess: () => { }
    })
}

const defaultItemData = reactive({ value: '', index: null })

const itemData = ref({ ...defaultItemData })

const changeItem = (index, value) => {
    itemData.value.value = value
    itemData.value.index = index
}

const addNewItem = () => {
    editFieldData.value.value.push(itemData.value.value)
    clearItemData()
}

const updateItem = (index, value) => {
    editFieldData.value.value[index] = value
    clearItemData()
}

const clearItemData = () => {
    itemData.value = { ...defaultItemData }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "jobName": "Job name",
        "outputFormat": "Output format",
        "outputLanguage": "Output language",
        "status": "Status",
        "assignedTo": "Assigned to",
        "clickToEdit": "Edit",
        "redo": "Redo",
        "counter": {
            "bytes": "Bytes",
            "min": "min",
            "max": "max."
        },
        "modal":{
            "Confirmation": "Confirmation",
            "tokenForRedo":  "You are running redo function. For this operation you will be charged with 1 credit for doing redo function",
            "cancel": "Cancel",
            "updateFieldData": "Update",
            "addItem": "Add",
            "updateItem": "Update",
            "clear": "Clear",
            "changeItem": "Edit item",
            "deleteItem": "Delete item"
        },
        "all": "All",
        "errorContentData": "Incorrect data",
        "messageNoticeNeedsImprovement": "Your listing has fields that exceed the maximum number of bytes. Please check the number of bytes and make changes if necessary."
    },
    "de": {
        "jobName": "Jobname",
        "outputFormat": "Ausgabeformat",
        "outputLanguage": "Ausgabesprache",
        "status": "Status",
        "assignedTo": "Zugewiesen an",
        "clickToEdit": "Bearbeiten",
        "redo": "Redo",
        "counter": {
            "bytes": "Bytes",
            "min": "min",
            "max": "max."
        },
        "modal": {
            "Confirmation": "Bestätigung",
            "tokenForRedo":  "Für die Ausführung der Redo-Funktion wird Ihnen 1 Credit in Rechnung gestellt",
            "cancel": "Abbrechen",
            "updateFieldData": "Aktualisieren",
            "addItem": "Addieren",
            "updateItem": "Update",
            "clear": "Klar",
            "changeItem": "Element bearbeiten",
            "deleteItem": "Element löschen"
        },
        "all": "Alle",
        "errorContentData": "Falsche Daten",
        "messageNoticeNeedsImprovement": "Ihr Listing weist Felder auf, die die maximale Anzahl an Bytes überschreiten. Bitte kontrollieren Sie die Bytes-Anzahl und nehmen gegebenenfalls Änderungen vor."
    }
}
</i18n>
