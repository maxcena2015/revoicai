<template>
    <AdminLayout :title="$t('amazonMarketplaces')">
        <template #content>
            <AdminSettingsNavigationTabs />

            <div class="col-span-1">
                <div class="p-4 bg-white shadow sm:rounded-b-md min-h-full">
                    <div class="sm:flex sm:items-center">
                        <div class="mt-4 sm:mt-0 sm:flex-auto">
                            <Link
                                class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                :href="route('admin.settings.amazon-marketplace.add')"
                            >
                                {{ $t('addNewMarketplace') }}
                            </Link>
                        </div>
                        <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <span class="sr-only">
                                {{ $t('search') }}
                            </span>

                            <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                            <Input 
                                :model-value="marketplaces?.params.s" 
                                type="text"
                                class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                                :placeholder="searchPlaceholder"
                                @keyup="searchMarketplaces({ s: $event.target.value, page: 1 })"
                            />
                        </div>
                    </div>

                    <div class="mt-4 flow-root">
                        <div class="overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle">
                                <Table 
                                    :headings="headings"
                                    :data="marketplacesList"
                                    row-key="id"
                                    :page="filterParams.page"
                                    :per-page="filterParams.perPage"
                                    :field="filterParams.field"
                                    :order-by="filterParams.orderBy"
                                    :total="filterParams.total"
                                    @sort-changed="filterParamsSort"
                                    @page-changed="filterParamsPage"
                                >
                                    <!-- MARKET -->
                                    <template #market="{ row }">
                                        <div class="flex items-center">
                                            <IconFlag :market-code="row.market_code" :market="row.market" />
                                        </div>
                                    </template>

                                    <!-- REGION -->
                                    <template #region="{ row }">
                                        <div>
                                            {{ props.regionsNames[row.region] ?? t('unknownRegion') }}
                                        </div>
                                    </template>

                                    <!-- ACTIVE -->
                                    <template #active="{ row }">
                                        <div
                                            v-if="row.active"
                                            class="text-link-blue"
                                        >
                                            {{ $t('yes') }}
                                        </div>

                                        <div v-else class="text-gray-400">
                                            {{ $t('no') }}
                                        </div>
                                    </template>
                                
                                    <!-- OPTIONS -->
                                    <template #options="{ row }">
                                        <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-0.5">
                                            <Link 
                                                :href="route('admin.settings.amazon-marketplace.show', row.id)"
                                                class="hover:text-indigo-900"
                                                :title="$t('editTitle')"
                                            >
                                                <PencilSquareIcon class="h-6 w-6" aria-hidden="true" />
                                            </Link>

                                            <template v-if="row.status">
                                                <TrashIcon class="h-6 w-6 text-gray-300 cursor-not-allowed ml-2" aria-hidden="true" />
                                            </template>

                                            <template v-else>
                                                <button 
                                                    class="hover:text-indigo-900 ml-2"
                                                    :title="$t('deleteTitle')"
                                                    @click="confirmMarketplaceDeletion(row.id)"
                                                >
                                                    <TrashIcon class="h-6 w-6" aria-hidden="true" />
                                                </button>
                                            </template>
                                        </div>
                                    </template>
                                </Table>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Marketplace Type Confirmation Modal -->
                    <ConfirmationModal
                        :show="confirmingMarketplaceDeletion"
                        @close="cancelMarketplaceDeletion"
                    >
                        <template #title>
                            {{ $t('modal.deleteMarketplace') }}
                        </template>

                        <template #content>
                            {{ $t('modal.deleteMarketplace_Sure') }}
                        </template>

                        <template #footer>
                            <SecondaryButton
                                @click="confirmingMarketplaceDeletion = false"
                            >
                                {{ $t('cancel') }}
                            </SecondaryButton>

                            <DangerButton
                                class="ml-3"
                                :class="{ 'opacity-25': deleteForm.processing }"
                                :disabled="deleteForm.processing"
                                @click="deleteMarketplace"
                            >
                                {{ $t('delete') }}
                            </DangerButton>
                        </template>
                    </ConfirmationModal>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminSettingsNavigationTabs from '@/Layouts/AdminSettingsNavigationTabs.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import IconFlag from '@/Components/IconFlag.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, PencilSquareIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    marketplaces: Object,
    regionsNames: Object
})

const marketplacesList = ref(props.marketplaces.data)
const filterParams = ref(props.marketplaces.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.marketplace'), value: 'market', sortable: true, sortValue: 'market' },
    { label: t('headings.description'), value: 'description', sortable: true, sortValue: 'description' },
    { label: t('headings.marketplaceId'), value: 'marketplace_id', sortable: true, sortValue: 'marketplace_id' },
    { label: t('headings.region'), value: 'region', sortable: true, sortValue: 'region' },
    { label: t('headings.active'), value: 'active', sortable: true, sortValue: 'active' },
    { label: '', value: 'options', class: 'md:w-10' }
]

const searchMarketplaces = async (newParams) => {
    await axios.get(route('admin.settings.amazon-marketplaces.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        marketplacesList.value = response.data.marketplaces.data
        filterParams.value = response.data.marketplaces.params
    })
}

const filterParamsPage = (page) => {
    searchMarketplaces({ page: page })
}

const filterParamsSort = (sort) => {
    searchMarketplaces({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingMarketplaceDeletion = ref(false)
const marketplaceDeletionId = ref(null)

const confirmMarketplaceDeletion = (marketplaceId) => {
    confirmingMarketplaceDeletion.value = true
    marketplaceDeletionId.value = marketplaceId
}
const cancelMarketplaceDeletion = () => {
    confirmingMarketplaceDeletion.value = false
    marketplaceDeletionId.value = null
}
const deleteForm = useForm({})
const deleteMarketplace = () => {
    if (marketplaceDeletionId.value) {
        deleteForm.delete(route('admin.settings.amazon-marketplace.destroy', marketplaceDeletionId.value), {
            errorBag: 'deleteMarketplace',
            preserveScroll: true,
            onSuccess: () => {
                searchMarketplaces()
                cancelMarketplaceDeletion()
            }
        })
    }
}

const searchPlaceholder = computed(() => {
    return [t('headings.marketplace'), t('headings.marketplaceId')].join(', ')
})


useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "amazonMarketplaces": "Amazon marketplaces",
        "addNewMarketplace": "Add new Marketplaces",
        "headings": {
            "marketplace": "Marketplace",
            "region": "Selling region",
            "description": "Description",
            "marketplaceId": "Marketplace Id",
            "active": "Active"
        },
        "modal": {
            "deleteMarketplace": "Delete Marketplace",
            "deleteMarketplace_Sure": "deleteMarketplace_Sure"
        },
        "unknownRegion": "Unknown region!!!", 
        "editTitle": "Edit marketplace",
        "deleteTitle": "Delete marketplace",
        "cancel": "Cancel",
        "delete": "Delete",
        "search": "Search",
        "yes": "Yes",
        "no": "No"
    },
    "de": {
        "amazonMarketplaces": "Amazon-Marktplätze",
        "addNewMarketplace": "Fügen Sie neue Marktplätze hinzu",
        "headings": {
            "marketplace": "Marktplatz",
            "region": "Verkaufsregion",
            "description": "Beschreibung",
            "marketplaceId": "Marktplatz-ID",
            "active": "Aktiv"
        },
        "modal": {
            "deleteMarketplace": "Marktplatz löschen",
            "deleteMarketplace_Sure": "deleteMarketplace_Sure"
        },
        "unknownRegion": "Unbekannte Region!!!", 
        "editTitle": "Marktplatz bearbeiten",
        "deleteTitle": "Marktplatz löschen",
        "cancel": "Stornieren",
        "delete": "Löschen",
        "search": "Suchen",
        "yes": "Ja",
        "no": "Nein"
    }
}
</i18n>