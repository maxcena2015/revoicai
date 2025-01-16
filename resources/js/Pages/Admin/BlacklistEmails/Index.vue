<template>
    <AdminLayout :title="$t('blacklistEmails')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto" />

                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>

                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                    <Input 
                        :model-value="blacklistEmails?.params.s" 
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchBlacklistEmails({ s: $event.target.value, page: 1 })"
                    />
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table 
                            :headings="headings"
                            :data="blacklistEmailsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- CREATED_BY_USER -->
                            <template #create_user_id="{ row }">
                                <span>
                                    {{ $stringFormat(row?.created_user?.name) }}
                                </span>
                            </template>

                            <!-- UPDATED_AT -->
                            <template #updated_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.updated_at, 'h') }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1">
                                    <button 
                                        class="hover:text-indigo-900 ml-2 relative ml-2 text-status-cancel"
                                        :title="$t('options.removeEmailBlacklist')"
                                        @click="confirmRemoveEmailBlacklist(row.email)"
                                    >
                                        <ExclamationTriangleIcon class=" h-5 w-5" aria-hidden="true" />
                                    </button>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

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
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import { MagnifyingGlassIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    blacklistEmails: Object
})

const blacklistEmailsList = ref(props.blacklistEmails.data)
const filterParams = ref(props.blacklistEmails.params)

const { t } = useI18n()

const headings = [
    
    { label: t('headings.email'), value: 'email', sortable: true, sortValue: 'blacklist_emails.email' },
    { label: t('headings.createdBy'), value: 'create_user_id', sortable: true, sortValue: 'blacklist_emails.create_user_id.users.name' },
    { label: t('headings.dateAdded'), value: 'updated_at', sortable: true, sortValue: 'blacklist_emails.updated_at' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchBlacklistEmails = async (newParams) => {
    await axios.get(route('admin.blacklist-emails.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        blacklistEmailsList.value = response.data.blacklistEmails.data
        filterParams.value = response.data.blacklistEmails.params
    })
}

const filterParamsPage = (page) => {
    searchBlacklistEmails({ page: page })
}

const filterParamsSort = (sort) => {
    searchBlacklistEmails({ field: sort.field, orderBy: sort.orderBy })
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
                searchBlacklistEmails()
                cancelRemoveEmailBlacklist()
            }
        })
    }
}

</script>

<i18n lang="json">
{
    "en": {
        "headings": {
            "email": "Email address",
            "dateAdded": "Date added",
            "createdBy": "Created by",
            "options": "Options"
        },
        "options": {
            "removeEmailBlacklist": "Remove email from blacklist"
        },
        "viewEmailsBlacklist": "View emails blacklist",
        "blacklistEmails": "Blacklist emails",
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
            "email": "E-Mail-Adresse",
            "dateAdded": "Datum hinzugefügt",
            "createdBy": "Erstellt von",
            "options": "Optionen"
        },
        "options": {
            "removeEmailBlacklist": "E-Mail auf Blacklist"
        },
        "viewEmailsBlacklist": "E-Mail von der Blacklist entfernen",
        "blacklistEmails": "E-Mails auf eine Blacklist setzen",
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