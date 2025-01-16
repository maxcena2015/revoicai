<template>
    <AdminLayout :title="$t('generalSettings')">
        <template #content>
            <AdminSettingsNavigationTabs />

            <h3 class="my-3 text-lg font-medium text-gray-900">
                {{ $t('generalSettings') }}
            </h3>

            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.settings.general.setting.add')"
                    >
                        {{ $t('createSetting') }}
                    </Link>
                </div>
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>

                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                    <Input
                        :model-value="revoicSettings?.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchRevoicSettings({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="settingsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1.5">
                                    <Link 
                                        :href="route('admin.settings.general.setting.show', row.id)"
                                        class="mr-2 hover:text-indigo-900"
                                        :title="$t('options.edit')"
                                    >
                                        <PencilSquareIcon class="h-6 w-6" aria-hidden="true" />
                                    </Link>

                                    <button 
                                        :href="route('admin.settings.general.setting.destroy', row.id)"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.delete')"
                                        @click="confirmRevoicSettingDeletion(row.id)"
                                    >
                                        <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                    </button>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <!-- Delete General Setting Confirmation Modal -->
            <ConfirmationModal :show="confirmingRevoicSettingDeletion" @close="cancelRevoicSettingDeletion">
                <template #title>
                    {{ $t('modal.deleteRevoicSetting') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteRevoicSetting_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingRevoicSettingDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deleteRevoicSetting"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { useI18n } from 'vue-i18n'
import { Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminSettingsNavigationTabs from '@/Layouts/AdminSettingsNavigationTabs.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, PencilSquareIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    revoicSettings: Object
})

const { t } = useI18n()

const settingsList = ref(props.revoicSettings.data)
const filterParams = ref(props.revoicSettings.params)

const headings = [
    { label: t('headings.key'), value: 'key', sortable: true, sortValue: 'revoic_settings.key' },
    { label: t('headings.value'), value: 'value', sortable: true, sortValue: 'revoic_settings.value' },
    { label: t('headings.description'), value: 'description', sortable: false, sortValue: 'revoic_settings.description' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchRevoicSettings = async (newParams) => {
    await axios.get(route('admin.settings.general.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        settingsList.value = response.data.revoicSettings.data
        filterParams.value = response.data.revoicSettings.params
    })
}

const filterParamsPage = (page) => {
    searchRevoicSettings({ page: page })
}

const filterParamsSort = (sort) => {
    searchRevoicSettings({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingRevoicSettingDeletion = ref(false)
const revoicSettingDeletionId = ref(null)

const confirmRevoicSettingDeletion = (id) => {
    confirmingRevoicSettingDeletion.value = true
    revoicSettingDeletionId.value = id
}

const cancelRevoicSettingDeletion = () => {
    confirmingRevoicSettingDeletion.value = false
    revoicSettingDeletionId.value = null
}

const deleteForm = useForm({})

const deleteRevoicSetting = () => {
    if (revoicSettingDeletionId.value) {
        deleteForm.delete(route('admin.settings.general.setting.destroy', revoicSettingDeletionId.value), {
            errorBag: 'deleteRevoicSetting',
            preserveScroll: true,
            onSuccess: () => {
                searchRevoicSettings()
                cancelRevoicSettingDeletion()
            }
        })
    }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "generalSettings": "General Settings",
        "createSetting": "Create setting",
        "headings": {
            "key": "Key",
            "value": "Value",
            "description": "Description",
            "options": "Options"
        },
        "options": {
            "edit": "Edit general Setting",
            "delete": "Delete general Setting"
        },
        "search": "Search",
        "modal": {
            "deleteRevoicSetting": "Delete general setting",
            "deleteRevoicSetting_Sure": "Are you sure you want to delete the general setting?"
        },
        "cancel": "Cancel",
        "delete": "Delete"
    },
    "de": {
        "generalSettings": "Allgemeine Einstellungen",
        "createSetting": "Einstellung erstellen",
        "headings": {
            "key": "Key",
            "value": "Wert",
            "description": "Beschreibung",
            "options": "Optionen"
        },
        "options": {
            "edit": "Allgemeine Einstellungen bearbeiten",
            "delete": "Allgemeine Einstellung löschen"
        },
        "search": "Suchen",
        "modal": {
            "deleteRevoicSetting": "Allgemeine Einstellung löschen",
            "deleteRevoicSetting_Sure": "Sind Sie sicher, dass Sie die allgemeine Einstellung löschen möchten?"
        },
        "cancel": "Abbrechen",
        "delete": "Prompt löschen"
    }
}
</i18n>