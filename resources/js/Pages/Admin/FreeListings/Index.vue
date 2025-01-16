<template>
    <AdminLayout :title="$t('freeListings')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-white border border-gray-300 px-3 py-1 text-center text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.blacklist-emails.index')"
                    >
                        {{ $t('viewEmailsBlacklist') }}
                    </Link>
                </div>

                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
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

                            <!-- COUNT_LISTINGS -->
                            <template #total_listing="{ row }">
                                <span>
                                    {{ row.total_listing }}
                                </span>
                            </template>

                            <!-- STATUS -->
                            <template #status="{ row }">
                                <FreeListingStatus :free-lsting="row" />
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1">
                                    <Link 
                                        :href="route('admin.free-listings.show', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.viewAllListings')"
                                    >
                                        <ListBulletIcon class="h-5 w-5" aria-hidden="true" />
                                    </Link>

                                    <template v-if="blacklistEmails.length > 0 && blacklistEmails.includes(row.email.toLowerCase())">
                                        <button 
                                            class="hover:text-indigo-900 ml-2 relative ml-2 text-status-cancel"
                                            :title="$t('options.removeEmailBlacklist')"
                                            @click="confirmRemoveEmailBlacklist(row.email)"
                                        >
                                            <ExclamationTriangleIcon class="absolute animate-ping h-5 w-5" aria-hidden="true" />
                                            <ExclamationTriangleIcon class=" h-5 w-5" aria-hidden="true" />
                                        </button>
                                    </template>

                                    <template v-else>
                                        <button 
                                            class="hover:text-indigo-900 ml-2"
                                            :title="$t('options.putToBlacklist')"
                                            @click="confirmBlacklistEmail(row.email)"
                                        >
                                            <NoSymbolIcon class="h-5 w-5" aria-hidden="true" />
                                        </button>
                                    </template>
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
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import { useRefresh } from '@/Composables'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import FreeListingStatus from '@/Components/FreeListingStatus.vue'
import { MagnifyingGlassIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'
import { ListBulletIcon, NoSymbolIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    freeListings: Object,
    blacklistEmails: Object
})

const freeListingsList = ref(props.freeListings.data)
const filterParams = ref(props.freeListings.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.date'), value: 'updated_at', sortable: true, sortValue: 'free_listings.updated_at' },
    { label: t('headings.email'), value: 'email', sortable: true, sortValue: 'free_listings.email' },
    { label: t('headings.ipAddress'), value: 'ip_address', sortable: false, sortValue: '' },
    { label: t('headings.totalListing'), value: 'total_listing', sortable: true, sortValue: 'free_listings_group.total_listing' },
    { label: t('headings.status'), value: 'status', sortable: false, sortValue: '' },    
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchFreeListings = async (newParams) => {
    await axios.get(route('admin.free-listings.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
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

useRefresh(() => freeListingsList.value.filter(freeListing => freeListing.status == window.FREE_LISTING_STATUS_RUN).length, searchFreeListings, 5000)

</script>

<i18n lang="json">
{
    "en": {
        "headings": {
            "date": "Date",
            "email": "Email address",
            "ipAddress": "IP address",
            "totalListing": "Created listings",
            "status": "Status",
            "options": "Options"
        },
        "options": {
            "viewAllListings": "View all listings",
            "putToBlacklist": "Put user to blacklist",
            "removeEmailBlacklist": "Remove email from blacklist"
        },
        "viewEmailsBlacklist": "View emails blacklist",
        "freeListings": "Free Listings",
        "search": "Search email address",
        "modal": {
            "blacklistEmail": "Blacklist this email",
            "blacklistEmail_Sure": "Are you sure you want to blacklist this email?",
            "putToBlacklist": "Put to blacklist",
            "removeEmailBlacklist": "Remove this email from the blacklist",
            "removeEmailBlacklist_Sure": "Are you sure you want to remove this email from blacklist?",
            "removeFromBlacklist": "Remove from blacklist",
            "cancel": "Cancel",
            "close": "Close"
        }
    },
    "de": {
        "headings": {
            "date": "Datum",
            "email": "E-Mail-Adresse",
            "ipAddress": "IP Adresse",
            "totalListing": "Auflistungen erstellt",
            "status": "Status",
            "options": "Optionen"
        },
        "options": {
            "viewAllListings": "Alle Einträge anzeigen",
            "putToBlacklist": "Benutzer auf die schwarze Liste setzen",
            "removeEmailBlacklist": "E-Mail auf Blacklist"
        },
        "viewEmailsBlacklist": "E-Mail von der Blacklist entfernen",
        "freeListings": "Kostenlose Auflistungen",
        "search": "E-Mail-Adresse suchen",
        "modal": {
            "blacklistEmail": "Setzen Sie diese E-Mail auf die schwarze Liste",
            "blacklistEmail_Sure": "Sind Sie sicher, dass Sie diese E-Mail auf die schwarze Liste setzen möchten?",
            "putToBlacklist": "Auf die schwarze Liste setzen",
            "removeEmailBlacklist": "Entfernen Sie diese E-Mail von der Blacklist",
            "removeEmailBlacklist_Sure": "Sind Sie sicher, dass Sie diese E-Mail von der Blacklist entfernen möchten?",
            "removeFromBlacklist": "Von der Blacklist entfernen",
            "cancel": "Abbrechen",
            "close": "Schließen"
        }
    }
}
</i18n>