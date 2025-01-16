<template>
    <AdminLayout :title="$t('freeListings') + ': ' + $stringFormat(currentEmailAddress)">
        <template #content>
            <div>
                <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="col-span-2 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                        <dt class="truncate text-sm font-medium text-gray-500">
                            {{ $t('emailAddress') }}:
                        </dt>
                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            {{ $stringFormat(currentEmailAddress) }}
                        </dd>
                    </div>

                    <div class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                        <dt class="truncate text-sm font-medium text-gray-500">
                            {{ $t('totalListing') }}:
                        </dt>
                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            {{ $stringFormat(filterParams.total) }}
                        </dd>
                    </div>

                    <div class="col-span-1 mt-4 sm:mt-0 sm:flex-none">
                        <div class="grid grid-rows-2 grid-flow-col gap-2">
                            <div class="flex justify-end items-center">
                                <template v-if="emailOnBlacklist">
                                    <DangerButton
                                        class="py-1 text-xxs leading-3"
                                        @click="confirmRemoveEmailBlacklist(currentEmailAddress)"
                                    >
                                        <span 
                                            class="relative mr-4"
                                            :title="$t('removeFromBlacklist')"
                                        >
                                            <ExclamationTriangleIcon class="absolute animate-ping h-5 w-5 -my-2" aria-hidden="true" />
                                            <ExclamationTriangleIcon class="h-5 w-5 -my-2" aria-hidden="true" />
                                        </span>

                                        {{ $t('removeFromBlacklist') }}
                                    </DangerButton>
                                </template>

                                <template v-else>
                                    <PrimaryButton
                                        class="py-1 text-xxs leading-3"
                                        @click="confirmBlacklistEmail(currentEmailAddress)"
                                    >
                                        {{ $t('blacklistEmail') }}
                                    </PrimaryButton>
                                </template>
                            </div>
                        
                            <div class="flex justify-end items-center">
                                <span class="sr-only">
                                    {{ $t('search') }}
                                </span>

                                <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                                <Input 
                                    :model-value="freeListings?.params.s" 
                                    type="text"
                                    class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                                    :placeholder="$t('search')"
                                    @keyup="searchFreeListings({ s: $event.target.value, page: 1 })"
                                />
                            </div>
                        </div>
                    </div>
                </dl>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table 
                            :headings="headings"
                            :data="freeListingsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- UPDATED_AT -->
                            <template #updated_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.updated_at, 'h') }}
                                </span>
                            </template>

                            <!-- OUTPUT_LANG -->
                            <template #output_lang="{ row }">
                                <span>
                                    {{ $stringFormat(jobOutputLangs[row.output_lang]) }}
                                </span>
                            </template>

                            <!-- PLACEHOLDER -->
                            <template #placeholder="{ row }">
                                <span
                                    class="text-xs text-indigo-600 hover:underline cursor-all-scroll"
                                    :title="$t('viewProductData')"
                                    @click="viewDataModal(row.placeholder)"
                                >
                                    {{ row.placeholder }}
                                </span>
                            </template>

                            <!-- SENT_EMAIL -->
                            <template #sent_email="{ row }">
                                <span class="inline-block whitespace-nowrap px-3 text-sm text-gray-500 -my-2">
                                    <span v-if="row.sent_email" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        {{ $t('yes') }}
                                    </span>
                                    <span v-else class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-600/20">
                                        {{ $t('no') }}
                                    </span>
                                </span>
                            </template>

                            <!-- STATUS -->
                            <template #status="{ row }">
                                <FreeListingStatus :free-lsting="row" />
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1">
                                    <button 
                                        class="hover:text-indigo-900 ml-2"
                                        :title="$t('viewProductData')"
                                        @click="viewDataModal(row.placeholder)"
                                    >
                                        <Bars3BottomLeftIcon class="h-5 w-5" aria-hidden="true" />
                                    </button>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <!-- Put this email to blacklist Modal -->
            <ConfirmationModal
                :show="confirmingBlacklistEmail"
                @close="cancelBlacklistEmail"
            >
                <template #title>
                    {{ $t('modal.blacklistEmail') }}
                </template>

                <template #content>
                    {{ $t('modal.blacklistEmail_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="confirmingBlacklistEmail = false"
                    >
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        :class="{ 'opacity-25': blacklistEmailForm.processing }"
                        :disabled="blacklistEmailForm.processing"
                        @click="putToBlaclistEmail"
                    >
                        {{ $t('modal.putToBlacklist') }}
                    </PrimaryButton>
                </template>
            </ConfirmationModal>

            <!-- Remove this email from blacklist Modal -->
            <ConfirmationModal
                :show="confirmingRemoveEmailBlacklist"
                @close="cancelRemoveEmailBlacklist"
            >
                <template #title>
                    {{ $t('modal.removeEmailBlacklist') }}
                </template>

                <template #content>
                    {{ $t('modal.removeEmailBlacklist_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="confirmingRemoveEmailBlacklist = false"
                    >
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': removeEmailBlacklistForm.processing }"
                        :disabled="removeEmailBlacklistForm.processing"
                        @click="deleteEmailBlacklist"
                    >
                        {{ $t('modal.removeFromBlacklist') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>

            <!-- View data Modal -->
            <ViewDataModal
                :show="confirmingViewData"
                @close="closeViewDataModal"
            >
                <template #name>
                    {{ $t('productData') }}
                </template>

                <template #value>
                    <textarea 
                        v-model="viewData"
                        :rows="textareaRowCount"
                        class="w-full resize-y rounded-md border-0 p-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                        disabled="true"
                    />
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="closeViewDataModal"
                    >
                        {{ $t('modal.close') }}
                    </SecondaryButton>
                </template>
            </ViewDataModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import { useRefresh } from '@/Composables'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import ViewDataModal from '@/Components/ViewDataModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import FreeListingStatus from '@/Components/FreeListingStatus.vue'
import { MagnifyingGlassIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import { Bars3BottomLeftIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    freeListings: Object,
    currentEmailAddress: String,
    jobOutputLangs: Object,
    emailOnBlacklist: Boolean
})

const freeListingsList = ref(props.freeListings.data)
const filterParams = ref(props.freeListings.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.date'), value: 'updated_at', sortable: true, sortValue: 'updated_at' },
    { label: t('headings.ipAddress'), value: 'ip_address', sortable: true, sortValue: 'ip_address' },
    { label: t('headings.outputLang'), value: 'output_lang', sortable: true, sortValue: 'output_lang' },
    { label: t('headings.placeholder'), value: 'placeholder', sortable: false, sortValue: '' },
    { label: t('headings.sentEmail'), value: 'sent_email', sortable: true, sortValue: 'sent_email' },
    { label: t('headings.status'), value: 'status', sortable: true, sortValue: 'status' },    
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchFreeListings = async (newParams) => {
    await axios.get(route('admin.free-listings.show-filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams,
        email: props.currentEmailAddress
    }))).then((response) => {
        freeListingsList.value = response.data.freeListings.data
        filterParams.value = response.data.freeListings.params
    })
}

const filterParamsPage = (page) => {
    searchFreeListings({ page: page })
}

const filterParamsSort = (sort) => {
    searchFreeListings({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingBlacklistEmail = ref(false)
const freeListingEmail = ref(null)

const confirmBlacklistEmail = (email) => {
    confirmingBlacklistEmail.value = true
    freeListingEmail.value = email
}
const cancelBlacklistEmail = () => {
    confirmingBlacklistEmail.value = false
    freeListingEmail.value = null
}
const blacklistEmailForm = useForm({})
const putToBlaclistEmail = () => {
    if (freeListingEmail.value) {
        blacklistEmailForm.put(route('admin.blacklist-email.to-blacklist', freeListingEmail.value), {
            errorBag: 'putToBlaclistEmail',
            preserveScroll: true,
            onSuccess: () => {
                searchFreeListings()
                cancelBlacklistEmail()
            }
        })
    }
}

const confirmingRemoveEmailBlacklist = ref(false)
const removeEmailBlacklist = ref(null)

const confirmRemoveEmailBlacklist = (email) => {
    confirmingRemoveEmailBlacklist.value = true
    removeEmailBlacklist.value = email
}
const cancelRemoveEmailBlacklist = () => {
    confirmingRemoveEmailBlacklist.value = false
    removeEmailBlacklist.value = null
}
const removeEmailBlacklistForm = useForm({})
const deleteEmailBlacklist = () => {
    if (removeEmailBlacklist.value) {
        removeEmailBlacklistForm.delete(route('admin.blacklist-email.remove-from-blacklist', removeEmailBlacklist.value), {
            errorBag: 'deleteEmailBlacklist',
            preserveScroll: true,
            onSuccess: () => {
                searchFreeListings()
                cancelRemoveEmailBlacklist()
            }
        })
    }
}

const confirmingViewData = ref(false)
const viewData = ref('')

const viewDataModal = (placeholder) => {
    viewData.value = placeholder
    confirmingViewData.value = true
}

const closeViewDataModal = () => {
    confirmingViewData.value = false
    viewData.value = ''
}

const textareaRowCount = computed(() => {
    return viewData.value?.length ? viewData.value.split('\n').length + 2 : 2
})

useRefresh(() => freeListingsList.value.filter(freeListing => freeListing.status == window.FREE_LISTING_STATUS_RUN).length, searchFreeListings, 5000)

</script>

<i18n lang="json">
{
    "en": {
        "freeListings": "Free Listings",
        "emailAddress": "Email address",
        "totalListing": "Created listings",
        "blacklistEmail": "Blacklist this email",
        "removeFromBlacklist": "Remove from blacklist",
        "headings": {
            "date": "Date",            
            "ipAddress": "IP address",
            "outputLang": "Output language",
            "placeholder": "Product data",
            "sentEmail": "Email sent",
            "status": "Status",
            "options": "Options"
        },
        "options": {
            "viewInputTextField": "View user input specified in a text field",
            "putToBlacklist": "Put user to blacklist"
        },
        "search": "Search IP address",
        "modal": {
            "blacklistEmail": "Blacklist this email",
            "blacklistEmail_Sure": "Are you sure you want to blacklist this email?",
            "putToBlacklist": "Put to blacklist",
            "removeEmailBlacklist": "Remove this email from the blacklist",
            "removeEmailBlacklist_Sure": "Are you sure you want to remove this email from blacklist?",
            "removeFromBlacklist": "Remove from blacklist",
            "cancel": "Cancel",
            "close": "Close"
        },
        "yes": "Yes",
        "no": "No",
        "productData": "Entered product data",
        "viewProductData": "View entered product data"
    },
    "de": {
        "freeListings": "Kostenlose Auflistungen",
        "emailAddress": "E-Mail-Adresse",
        "totalListing": "Auflistungen erstellt",
        "blacklistEmail": "Diese E-Mail auf die Blacklist setzen",
        "removeFromBlacklist": "Von der Blacklist entfernen",
        "headings": {
            "date": "Datum",
            "ipAddress": "IP Adresse",
            "outputLang": "Ausgabesprache",
            "placeholder": "Produktdaten",
            "sentEmail": "E-Mail gesendet",
            "status": "Status",
            "options": "Optionen"
        },
        "options": {
            "viewInputTextField": "Zeigen Sie die in einem Textfeld angegebene Benutzereingabe an",
            "putToBlacklist": "Benutzer auf die schwarze Liste setzen"
        },        
        "search": "IP-Adresse suchen",
        "modal": {
            "blacklistEmail": "Setzen Sie diese E-Mail auf die schwarze Liste",
            "blacklistEmail_Sure": "Sind Sie sicher, dass Sie diese E-Mail auf die schwarze Liste setzen möchten?",
            "putToBlacklist": "Auf die schwarze Liste setzen",
            "removeEmailBlacklist": "Entfernen Sie diese E-Mail von der Blacklist",
            "removeEmailBlacklist_Sure": "Sind Sie sicher, dass Sie diese E-Mail von der Blacklist entfernen möchten?",
            "removeFromBlacklist": "Von der Blacklist entfernen",
            "cancel": "Abbrechen",
            "close": "Schließen"
        },
        "yes": "Ja",
        "no": "Nein",
        "productData": "Eingegebene Produktdaten",
        "viewProductData": "Eingegebene Produktdaten ansehen"
    }
}
</i18n>