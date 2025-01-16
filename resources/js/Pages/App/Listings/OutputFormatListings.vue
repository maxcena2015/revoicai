<template>
    <AppLayout :title="$t('listings')">
        <template #pageTitle>
            {{ $t('listings') }}
        </template>

        <template #content>
            <OutputFormatsTabs :listings-group-by-output-format="listingsGroupByOutputFormat" :job-types-names="jobTypesNames" />

            <template v-if="currentOutputFormat.id">
                <div class="grid grid-cols-9 gap-x-6 items-end">
                    <div class="col-span-2 justify-start">
                        <span class="text-base font-semibold">
                            {{ $t('actions') }}
                        </span>
                    </div>

                    <div class="col-span-5 flex justify-between gap-2">
                        <div class="inline-flex">
                            <span class="text-base font-semibold">
                                {{ $t('filterListings') }}
                            </span>
                            <button
                                type="button"
                                class="ml-2 text-xs text-indigo-600 hover:underline"
                                @click="clearAllComboboxesForm"
                            >
                                {{ $t('clearAll') }}
                            </button>
                        </div>

                        <div class="inline-flex items-center">
                            <input
                                id="listings-needs-improvement"
                                v-model="applyFilters.needs_improvement"
                                class="mr-2 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                type="checkbox"
                                @change="filtersParams"
                            >

                            <label class="text-sm font-medium leading-6 text-gray-900 truncate" for="listings-needs-improvement">
                                <span>
                                    {{ $t('needsImprovement') }}
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="col-span-2 justify-start truncate min-w-[100px]">
                        <span class="text-base font-semibold ml-8 whitespace-nowrap">
                            {{ $t('searchListing') }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-9 gap-x-6 items-end">
                    <div class="col-span-2">
                        <div v-if="selectedAction" class="relative w-full">
                            <Listbox v-model="selectedAction" as="div" :disabled="selectAllIds.length == 0">
                                <ListboxButton class="disabled:opacity-50 inline-flex w-full cursor-default rounded-md bg-white py-1 pl-3 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                    <div class="relative h-full w-full">
                                        <span class="block truncate pr-10">{{ selectedAction.name }}</span>
                                        <span class="pointer-events-none absolute top-0 right-0 pr-2">
                                            <ChevronUpDownIcon class="h-6 w-6 text-gray-400" aria-hidden="true" />
                                        </span>
                                    </div>
                                </ListboxButton>

                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                        <ListboxOption
                                            v-for="actionListing in listingActions.filter((action) => action.display)"
                                            :key="actionListing.id"
                                            :value="actionListing" as="template"
                                        >
                                            <li
                                                class="relative cursor-default select-none py-2 px-3 hover:bg-gray-50 hover:cursor-pointer"
                                                :class="selectedAction.id == actionListing.id ? 'bg-gray-100' : ''"
                                                @click="actionListing.callback"
                                            >
                                                {{ actionListing.name }}
                                            </li>
                                        </ListboxOption>
                                    </ListboxOptions>
                                </transition>
                            </Listbox>
                        </div>
                    </div>

                    <div class="col-span-5">
                        <div class="flex justify-between gap-1 whitespace-nowrap">
                            <ComboboxForm
                                v-if="filters?.jobs"
                                v-model="applyFilters.job_id"
                                :options="jobsOptions"
                                :title="$t('headings.jobName')"
                                class="min-w-[70px]"
                                selectable
                                @update:model-value="filtersParams"
                            />

                            <ComboboxForm
                                v-if="filters?.outputLanguages"
                                v-model="applyFilters.output_lang"
                                :options="outputLanguagesOptions"
                                :title="$t('headings.outputLanguage')"
                                class="min-w-[70px]"
                                selectable
                                @update:model-value="filtersParams"
                            />

                            <ComboboxForm
                                v-if="filters?.listingStatuses"
                                v-model="applyFilters.status"
                                :options="listingStatusesOptions"
                                :title="$t('headings.status')"
                                class="min-w-[70px]"
                                selectable
                                @update:model-value="filtersParams"
                            />

                            <ComboboxForm
                                v-if="filters?.teamUsers"
                                v-model="applyFilters.assigned_user_id"
                                :options="teamUsersOptions"
                                :title="$t('headings.assignedTo')"
                                class="min-w-[70px]"
                                selectable
                                @update:model-value="filtersParams"
                            />
                        </div>
                    </div>

                    <div class="col-span-2">
                        <div class="w-full flex justify-end items-center min-w-[130px]">
                            <span class="sr-only">
                                {{ $t('search') }}
                            </span>
                            <MagnifyingGlassIcon class="h-6 w-6 inline-flex" aria-hidden="true" />
                            <Input
                                id="s"
                                :model-value="jobListings?.params.s"
                                type="text"
                                class="ml-2 w-full py-1 sm:text-sm sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                                :placeholder="searchInputPlaceholder"
                                @keyup="searchListings({ s: $event.target.value, page: 1 })"
                            />
                            <!-- change placeholder -->
                        </div>
                    </div>
                </div>

                <div class="mt-4 flow-root">
                    <div class="min-w-full py-2 align-middle">
                        <Table
                            v-loading="downloadingFile"
                            :headings="headingsTable"
                            :data="listingsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- SELECT -->
                            <template #_select="{ row }">
                                <input
                                    v-model="selectAllIds"
                                    :value="row.id"
                                    class="ml-4 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    type="checkbox"
                                >
                            </template>

                            <!-- DATA->fields -->
                            <template #data="{ row, keyHeading }">
                                {{ $stringFormat((keyHeading && row.data && keyHeading in row.data) ? (Array.isArray(row.data[keyHeading]) ? row.data[key].join(' ') : row.data[keyHeading]) : null) }}
                            </template>

                            <template #status="{ row}">
                                <span :class="{ 'text-status-cancel': row.status == window.JOB_LISTIND_STATUS_ERROR }">
                                    {{ row.status_name }}
                                </span>
                            </template>

                            <!-- STARTED_AT -->
                            <template #started_at="{ row }">
                                {{ $dateLongFormat(row.job.started_at, 'h') }}
                            </template>

                            <!-- OUTPUT_LANG_NAME -->
                            <template #output_lang_name="{ row }">
                                {{ row.job.output_lang_name }}
                            </template>

                            <!-- ASSIGNED_TO -->
                            <template #assigned_to="{ row }">
                                {{ row.assigned_user?.name }}
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-0.5">
                                    <Link
                                        :href="route('listings.listing.show', row.id)"
                                        class="text-xs text-indigo-600 hover:underline"
                                        :title="$t('options.show')"
                                    >
                                        {{ $t('options.show') }}
                                    </Link>
                                </div>
                            </template>

                            <template #footer>
                                <div class="min-w-full mt-3 align-middle">
                                    <!-- SELECT ALL -->
                                    <div v-if="listingsList.length" class="col-span-6 flex items-start justify-start">
                                        <input
                                            id="select-all-checked"
                                            v-model="inputSelectAll"
                                            :checked="listingsList.length > 0 && listingsList.length == selectAllIds.length"
                                            class="ml-6 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            type="checkbox"
                                            @change="selectAll($event.target.checked)"
                                        >
                                        <InputLabel class="ml-2 flex-inline" for="select-all-checked" :value="$t('selectAll')" />
                                    </div>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </template>

            <!-- Action Modal -->
            <ActionModal
                :show="showActionModal"
                @close="closeActionModal"
            >
                <template #title>
                    {{ selectedAction.name }} {{ selectedAction?.id == 'transfer' ? $t('modal.selectedListings') : '' }}
                </template>

                <template #content>
                    <div class="my-3">
                        {{ $t('modal.selectedListingsCount', selectAllIds.length) }}
                    </div>

                    <div class="grid grid-cols-2 gap-6 w-full">
                        <template v-if="selectedAction?.id == 'assignment'">
                            <div>
                                <ComboboxForm
                                    v-model="actionData.assignment.status"
                                    :options="listingStatusesOptions"
                                    :title="$t('modal.changeStatus')"
                                    selectable
                                />
                                <InputError :message="actionForm.errors.status" class="mt-2 block" />
                            </div>

                            <div>
                                <ComboboxForm
                                    v-model="actionData.assignment.user_id"
                                    :options="teamUsersOptions"
                                    :title="$t('modal.assignTo')"
                                    selectable
                                />
                                <InputError :message="actionForm.errors.user_id" class="mt-2 block" />
                            </div>
                        </template>

                        <template v-if="selectedAction?.id == 'transfer'">
                            <template v-if="actionData.transfer.error">
                                <div class="col-span-2 whitespace-pre-wrap">
                                    {{ $t('modal.errorMessage_1') }}
                                    <div class="mt-2 font-medium leading-6 text-gray-900">
                                        {{ $t('modal.errorMessage_2') }}
                                    </div>
                                </div>
                            </template>

                            <template v-else>
                                <!--<div>
                                    <InputLabel class="block text-sm font-medium leading-6 text-gray-900" :value="$t('modal.transferTo')" />
                                    <TextInput
                                        v-model="actionData.transfer.typeName"
                                        type="text"
                                        class="w-full rounded-md border-0 bg-white py-1 pl-3 pr-8 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                        :readonly="true"
                                        autocomplete="off"
                                    />
                                    <InputError :message="actionForm.errors.type" class="mt-2 block" />
                                </div>-->

                                <div>
                                    <ComboboxForm
                                        v-model="actionData.transfer.credential_id"
                                        :options="transferCredentialsOptions"
                                        :title="$t('modal.selectCredential')"
                                        selectable
                                    />
                                    <InputError :message="actionForm.errors.credential_id" class="mt-2 block" />
                                </div>

                                <div>
                                    <ComboboxForm
                                        v-model="actionData.transfer.marketplace_id"
                                        :options="selectedMarketplaces"
                                        :title="$t('modal.selectMarketplace')"
                                        selectable
                                    />
                                    <InputError :message="actionForm.errors.marketplace_id" class="mt-2 block" />
                                </div>
                            </template>
                        </template>
                    </div>
                </template>

                <template #footer>
                    {{ doActionModal.processing }}
                    <PrimaryButton
                        class="mr-3 disabled:opacity-25"
                        :disabled="isDisabledUpdateData"
                        @click="doActionModal"
                    >
                        {{ selectedAction?.id == 'transfer'? $t('modal.transferListings') : $t('save') }}
                    </PrimaryButton>

                    <SecondaryButton
                        @click="closeActionModal"
                    >
                        {{ $t('cancel') }}
                    </SecondaryButton>
                </template>
            </ActionModal>

            <!-- Delete Listings Confirmation Modal -->
            <ConfirmationModal :show="confirmingListingsDeletion" @close="cancelListingsDeletion">
                <template #title>
                    {{ $t('modal.deleteListings') }}
                </template>

                <template #content>
                    <div class="my-3">
                        {{ $t('modal.selectedListingsCount', selectAllIds.length) }}
                    </div>
                    <div>
                        {{ $t('modal.deleteListings_Sure') }}
                    </div>
                </template>

                <template #footer>
                    <SecondaryButton @click="cancelListingsDeletion">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteListingsForm.processing }"
                        :disabled="deleteListingsForm.processing"
                        @click="deleteListings"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import _ from 'lodash'
import { insertArrayToArray } from '@/helpers'
import { Listbox, ListboxButton, ListboxOption, ListboxOptions } from '@headlessui/vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import { useDownloadFile } from '@/Composables'
import ComboboxForm from '@/Components/ComboboxForm.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import ActionModal from '@/Components/ActionModal.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import OutputFormatsTabs from '@/Pages/App/Listings/OutputFormatsTabs.vue'
import { ChevronUpDownIcon } from '@heroicons/vue/20/solid'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    jobListings: Object,
    currentOutputFormat: Object,
    listingsGroupByOutputFormat: Object,
    filters: Object,
    extraOutputFields: Object,
    jobTypesNames: Object,
    amazonCredentials: Object,
    amazonMarketplaces: Object
})

const { t } = useI18n()
const { downloadExcel } = useDownloadFile()

const listingsList = ref(props.jobListings.data)
const filterParams = ref(props.jobListings.params)

const jobsOptions = computed(() => [
    { id: null, value: 'All'},
    ...(props.filters.jobs?.map(job => ({
        id: job.id,
        value: job.name
    })) ?? [])
])

const outputLanguagesOptions = computed(() => [
    { id: null, value: 'All' },
    ...(props.filters.outputLanguages
        ? Object.keys(props.filters.outputLanguages).map((key) => (
            {
                id: key,
                value: props.filters.outputLanguages[key]
            }
        ))
        : [])
])

const listingStatusesOptions = computed(() => [
    { id: null, value: 'All' },
    ...(props.filters.listingStatuses
        ? Object.keys(props.filters.listingStatuses).map((key) => (
            {
                id: key,
                value: props.filters.listingStatuses[key]
            }
        ))
        : [])
])

const teamUsersOptions = computed(() => [
    { id: null, value: 'All' },
    ...(props.filters.teamUsers?.map(user => ({
        id: user.id,
        value: user.name
    })) ?? [])
])

const searchListings = async (newParams = {}) => {
    await axios.get(route('listings.output-format.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        filters: filterParams.value?.filters ?? [],
        ...newParams,
        output_format: props.currentOutputFormat.id ?? null
    }))).then((response) => {
        listingsList.value = response.data.jobListings.data
        filterParams.value = response.data.jobListings.params
        // selectAll(false)
    })
}

const searchInputPlaceholder = computed(() => {
    return [t('searchPlaceholder'), ...(props.extraOutputFields?.map(extraColumn => extraColumn.name) ?? [])].join(', ')
})

const applyFiltersDefault = {
    job_id: null,
    type: null,
    output_lang: null,
    status: null,
    assigned_user_id: null,
    needs_improvement: null
}

const applyFilters = ref({...applyFiltersDefault, ...filterParams.value?.filters})

const filterParamsPage = (page) => {
    searchListings({ page: page })
}

const filterParamsSort = (sort) => {
    searchListings({ field: sort.field, orderBy: sort.orderBy })
}

const filtersParams = () => {

    searchListings({ filters: applyFilters.value })
}

const clearAllComboboxesForm = () => {
    if(window.location?.search){
        window.history.pushState({}, '', route('listings.output-format.index', props.currentOutputFormat.id))
    }

    applyFilters.value = { ...applyFiltersDefault }
    searchListings({ filters: applyFiltersDefault })
}

const selectedAction = ref(null)

const listingActions = [
    { id: null, name: t('actionsList.action'), display: true },
    { id: 'assignment', name: t('actionsList.assignment'), display: true, callback: () => actionAssignment() },
    { id: 'transfer', name: t('actionsList.transfer'), display: true, callback: () => actionTransfer() },
    { id: 'download', name: t('actionsList.download'), display: true, callback: () => downloadExcelFile() },
    { id: 'delete', name: t('actionsList.delete'), display: true, callback: () => confirmingListingsDeletion.value = true }
]

const resetSelectedAction = () => {
    selectedAction.value = listingActions[0]
}

onMounted (() => {
    resetSelectedAction()
})

const inputSelectAll = ref(false)
const selectAllIds = ref([])


const selectAll = (checked) => {
    selectAllIds.value = checked
        ? selectAllIds.value.concat(_.map(listingsList.value, 'id')).filter(function(value, index, array) {
            return array.indexOf(value) === index
        })
        : []
}

const actionData = ref({
    assignment:{
        status: null,
        user_id: null
    },
    transfer: {
        type: null,
        typeName: null,
        credential_id: null,
        marketplace_id: null,
        error: true
    }
})

const selectedMarketplaces = props.amazonMarketplaces.map(item => ({
    id: item.marketplace_id,
    value: item.market
}))

// watch(() => actionData.value.transfer.credential_id, (newValue) => {
//     const credentialData = props.amazonCredentials.find(cred => cred.id === newValue)
//     selectedMarketplaces.value = credentialData && credentialData.marketplaces ? credentialData.marketplaces.map(item => ({
//         id: item.marketplace_id,
//         value: item.market
//     })) : []
//
//     actionData.value.transfer.marketplace_id = null
// })

watch(actionData.value.assignment, (newValues) => {
    isDisabledUpdateData.value = Object.values(newValues).filter((value) => value != null).length == 0
})

const showActionModal = ref(false)

const actionTransfer = () => {
    const idsListing = Object.values(selectAllIds.value)
    const typesSelectedListings = listingsList.value?.filter(listing => idsListing.includes(listing.id))?.map(listing => listing.job.type)

    actionData.value.transfer.error = true

    if ([...new Set(typesSelectedListings)].length == 1) {
        const selectedFirstListing = listingsList.value.find(listing => listing.id == idsListing[0])
        actionData.value.transfer.type = selectedFirstListing.job.type
        actionData.value.transfer.typeName = selectedFirstListing.job.type_name
        actionData.value.transfer.error = false
    }

    openActionModal()
}
const actionAssignment = () => {
    actionData.value.assignment.status = null
    actionData.value.assignment.user_id = null
    openActionModal()
}
const openActionModal = () => {
    showActionModal.value = true
}

const closeActionModal = () => {
    showActionModal.value = false
    isDisabledUpdateData.value = true
    resetSelectedAction()
}

const actionForm = useForm({ _method: 'PUT' })

const doActionModal = () => {
    const routeName = selectedAction.value.id == 'assignment'? 'listings.action.assignment' : (selectedAction.value.id == 'transfer'? 'listings.action.transfer' : null)

    if(routeName){
        actionForm.transform(data => ({
            ...data,
            ...actionData.value[selectedAction.value.id],
            ids: selectAllIds.value
        })).put(route(routeName), {
            errorBag: 'actionForm',
            preserveScroll: true,
            onSuccess: () => {
                searchListings()
                closeActionModal()
                selectAll(false)
            }
        })
    }
}

const downloadingFile = ref(false)

const downloadExcelFile = async () => {
    try {
        downloadingFile.value = true
        await downloadExcel(route('listings.action.download', { ids: selectAllIds.value }), 'listings.xlsx')
    } finally {
        resetSelectedAction()
        selectAll(false)
        downloadingFile.value = false
    }
}

const isDisabledUpdateData = ref(true)

const defaultHeadings = [
    { label: t('headings.select'), value: '_select', sortable: false, sortValue: '' },
    { label: t('headings.dateStarted'), value: 'started_at', sortable: true, sortValue: 'job_listings.job_id.jobs_revoic.started_at' },
    { label: t('headings.jobName'), value: 'job.name', sortable: true, sortValue: 'job_listings.job_id.jobs_revoic.name' },
    { label: t('headings.outputLanguage'), value: 'output_lang_name', sortable: true, sortValue: 'job_listings.job_id.jobs_revoic.output_lang' },
    { label: t('headings.status'), value: 'status', sortable: true, sortValue: 'status' },
    { label: t('headings.assignedTo'), value: 'assigned_to', sortable: false, sortValue: '' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const headingsTable = computed(() => {
    const extraColumnsHeadings = props.extraOutputFields?.map(extraColumn => ({ label: extraColumn.key, value: 'data', sortable: true, sortValue: 'data->' + extraColumn.key, key: extraColumn.key }) ) ?? []

    return extraColumnsHeadings && extraColumnsHeadings.length > 0 ?
        insertArrayToArray(defaultHeadings, extraColumnsHeadings, window.JOBLISTING_EXTRA_COLUMN_POSITION + 1):
        defaultHeadings
})

// TODO not implement
// const transferMarketplaces = [
//     { id: 'usa', name: 'USA' },
//     { id: 'canada', name: 'Canada' },
//     { id: 'uk', name: 'UK' },
//     { id: 'germany', name: 'Germany' }
// ]
//
// const transferMarketplacesOptions = computed(() => [
//     ...(transferMarketplaces?.map(item => ({
//         id: item.id,
//         value: item.name
//     })) ?? [])
// ])

const transferCredentialsOptions = computed(() => [
    ...(props.amazonCredentials?.map(item => ({
        id: item.id,
        value: item.region + ' - ' + item.auth_type
    })) ?? [])
])

watch(actionData.value.transfer, (newValues) => {
    isDisabledUpdateData.value = Object.values(newValues).filter((value) => value === null).length > 0
})

const confirmingListingsDeletion = ref(false)

const cancelListingsDeletion = () => {
    confirmingListingsDeletion.value = false
    resetSelectedAction()
}

const deleteListingsForm = useForm({})

const deleteListings = () => {
    if (selectAllIds.value) {
        deleteListingsForm.transform(data => ({
            ...data,
            ids: selectAllIds.value
        })).delete(route('listings.action.destroy-ids'), {
            errorBag: 'deleteListingsForm',
            preserveScroll: true,
            onSuccess: () => {
                searchListings()
                cancelListingsDeletion()
                resetSelectedAction()
                selectAll(false)
            }
        })
    }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "listings": "Listings",
        "outputFormat": "Output format",
        "search": "Search",
        "searchPlaceholder": "Job name",
        "headings": {
            "select": "Select",
            "jobName": "Job name",
            "dateStarted": "Date",
            "outputLanguage": "Output language",
            "status": "Status",
            "assignedTo": "Assigned to",
            "options": "Options"
        },
        "options": {
            "show": "Show listing"
        },
        "actionsList": {
            "action": "Action",
            "assignment": "Change status / assignment",
            "transfer": "Transfer",
            "download": "Download",
            "delete": "Delete"
        },
        "modal":{
            "changeStatus": "Change status",
            "doNotChange": "(Don't change)",
            "assignTo": "Assign to",
            "transferTo": "Transfer to",
            "selectCredential": "Select credential",
            "selectMarketplace": "Select marketplace",
            "transferListings": "Transfer listings",
            "selectedListings": "selected listings",
            "selectedListingsCount": "no selected listings | {count} selected listing | {count} selected listings",
            "deleteListings": "Delete selected listings",
            "deleteListings_Sure": "Are you sure you want to delete the selected Listings? Deleted Listings cannot be restored.",
            "errorMessage_1": "You have selected listings with more than one output format. Note that you can only transfer listings with the same output format to one platform at the time.",
            "errorMessage_2": "Please update your selection accordingly."
        },
        "needsImprovement": "Only needs improvement",
        "all": "All",
        "actions": "Actions",
        "filterListings": "Filter listings",
        "clearAll": "Clear filters",
        "searchListing": "Search",
        "selectAll": "Select all",
        "show": "Show",
        "cancel": "Cancel",
        "download": "Download",
        "save": "Save"
    },
    "de": {
        "listings": "Listings",
        "outputFormat": "Ausgabeformat",
        "search": "Suchen",
        "searchPlaceholder": "Jobname",
        "headings": {
            "select": "Wählen",
            "jobName": "Jobname",
            "dateStarted": "Datum",
            "outputLanguage": "Ausgabesprache",
            "assignedTo": "Zugewiesen an",
            "options": "Optionen"
        },
        "options": {
            "show": "Listing Zeigen"
        },
        "actionsList": {
            "action": "Aktionen",
            "assignment": "Status/Zuordnung ändern",
            "transfer": "Transferieren",
            "download": "Herunterladen",
            "delete": "Löschen"
        },
        "modal": {
            "changeStatus": "Status ändern",
            "doNotChange": "(Nicht ändern)",
            "assignTo": "Zuweisen an",
            "transferTo": "Übertragen an",
            "selectCredential": "Anmeldedaten auswählen",
            "selectMarketplace": "Marktplatz auswählen",
            "transferListings": "Listings transferieren",
            "selectedListings": "ausgewählte Listings",
            "selectedListingsCount": "Keine ausgewählten Listings | {count} ausgewählte Listings | {count} ausgewählte Listings",
            "deleteListings": "Ausgewählte Listings löschen",
            "deleteListings_Sure": "Möchten Sie die ausgewählten Listings wirklich löschen? Gelöschte Listings können nicht wieder hergestellt werden.",
            "errorMessage_1": "Sie haben Listings mit mehr als einem Ausgabeformat ausgewählt. Sie können nur Listings mit demselben Ausgabeformat zu einer Plattform gleichzeitig transferiren.",
            "errorMessage_2": "Bitte aktualisieren Sie Ihre Auswahl entsprechend."
        },
        "needsImprovement": "Nur verbesserungswürdig",
        "actions": "Aktionen",
        "filterListings": "Listings filtern",
        "clearAll": "Filter zurücksetzen",
        "searchListing": "Suchen",
        "selectAll": "Alle auswählen",
        "show": "Anzeigen",
        "cancel": "Abbrechen",
        "download": "Herunterladen",
        "save": "Speichern"
    }
}
</i18n>
