<template>
    <AppLayout :title="$t('outputSettings')">
        <template #pageTitle>
            {{ $t('outputSettings') }}
        </template>
        
        <template #content>
            <FormFullSection @submitted="outputRulesCreateUpdate">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium flex items-center">
                            {{ $t('addOutputRules') }}:
                        </h3>
                    </div>

                    <template v-if="outputFieldsExtend?.length">
                        <p class="mb-3 text-sm text-gray-400">
                            {{ $t('addOutputRules_Desc') }}
                        </p>
                        
                        <div class="col-span-12 sm:col-span-6">
                            <template
                                v-for="outputFieldExtend in outputFieldsExtend"
                                :key="outputFieldExtend.field_id"
                            >
                                <div class="w-full relative flex items-center mb-2">
                                    <input 
                                        :id="'field-rule-' + outputFieldExtend.key"
                                        v-model="outputFieldExtend.active"
                                        :name="'field_extend_' + outputFieldExtend.key" 
                                        type="checkbox" 
                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                    >
                                    <InputLabel
                                        :for="'field-rule-' + outputFieldExtend.key"
                                        class="ml-2 text-sm leading-6 font-medium text-gray-900"
                                        :value="outputFieldExtend.name"
                                    />
                                </div>

                                <template v-if="outputFieldExtend.active">
                                    <div class="flex mb-4 items-start">
                                        <template
                                            v-for="rule in outputFieldExtend.rules"
                                            :key="rule.key"
                                        >
                                            <div class="pl-6 ">
                                                <InputLabel
                                                    :for="outputFieldExtend.key + 'field-rule-' + rule.key"
                                                    class="block font-medium text-sm"
                                                    :value="rule.name"
                                                />
                                                <input 
                                                    v-if="rule.type == 'number'"
                                                    :id="outputFieldExtend.key + 'field-rule-' + rule.key" 
                                                    v-model="rule.value" 
                                                    :name="outputFieldExtend.key + 'rule_' + rule.key"
                                                    type="number"
                                                    min="0"
                                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block w-full"
                                                    onkeyup="if (value < 0) value = 0"
                                                >
                                                <TextInput 
                                                    v-else
                                                    :id="outputFieldExtend.key + 'field-rule-' + rule.key" 
                                                    v-model="rule.value" 
                                                    :name="outputFieldExtend.key + 'rule_' + rule.key"
                                                    type="text"
                                                    class="block w-full placeholder:text-gray-400 placeholder:text-sm"
                                                    :placeholder="rule.name"
                                                />
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </template>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <PrimaryButton 
                            type="button"
                            @click="outputRulesCreateUpdate"
                        >
                            {{ $t('update') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>

            <div class="col-span-12 sm:col-span-6 mt-12">
                <h3 class="text-lg font-medium flex items-center">
                    {{ $t('addBlacklist') }}:
                </h3>

                <p class="mb-3 text-sm text-gray-400">
                    {{ $t('addBlacklist_Desc') }}
                </p>

                <div class="sm:flex sm:items-center mb-4">
                    <div class="mt-4 sm:mt-0 sm:flex-auto justify-start items-center">
                        <Link
                            class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                            :href="route('team.blacklist.add')"
                        >
                            {{ $t('createNewBlacklist') }}
                        </Link>
                    </div>

                    <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                        <span class="sr-only">
                            {{ $t('search') }}
                        </span>
                        <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                        <Input
                            :model-value="teamBlacklists?.params.s"
                            type="text"
                            class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                            :placeholder="$t('headings.name')"
                            @keyup="searchTeamBlacklists({ s: $event.target.value, page: 1 })"
                        /> 
                    </div>
                </div>

                <Table
                    :headings="headingsBlacklists"
                    :data="blacklists"
                    row-key="id"
                    :page="filterParams?.page ?? 1"
                    :per-page="filterParams?.perPage ?? 1"
                    :field="filterParams?.field ?? ''"
                    :order-by="filterParams?.orderBy ?? 'asc'"
                    :total="filterParams?.total ?? 0"
                    @sort-changed="filterParamsSort"
                    @page-changed="filterParamsPage"
                >
                    <!-- BLACKLIST NAME -->
                    <template #name="{ row }">
                        <Link 
                            :href="route('team.blacklist.show', row.id)"
                            class="text-indigo-600 hover:text-indigo-900 block truncate sm:max-w-[220px]"
                            variant="secondary"
                        >
                            {{ row.name }}
                        </Link>
                    </template>

                    <!-- ITEMS COUNT -->
                    <template #items_count="{ row }">
                        {{ row.items?.length ?? 0 }}
                    </template>

                    <!-- ACTIVE -->
                    <template #active="{ row }">
                        <div
                            v-if="row.active"
                            class="text-link-blue"
                        >
                            {{ $t('active') }}
                        </div>

                        <div v-else class="text-gray-400">
                            {{ $t('inactive') }}
                        </div>
                    </template>

                    <!-- OPTIONS -->
                    <template #options="{ row }">
                        <div class="flex items-center justify-end whitespace-nowrap pr-4 -my-1 text-right text-sm">
                            <button 
                                class="hover:text-indigo-900"
                                :title="$t('options.delete')"
                                @click="confirmBlacklistDeletion(row.id)"
                            >
                                <TrashIcon class="h-6 w-6" aria-hidden="true" />
                            </button>
                        </div>
                    </template>
                </Table>
            </div>

            <!-- Delete Team Confirmation Modal -->
            <ConfirmationModal :show="confirmingBlacklistDeletion" @close="cancelBlacklistDeletion">
                <template #title>
                    {{ $t('modal.deleteBlacklist') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteBlacklist_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingBlacklistDeletion = false">
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deleteBlacklist"
                    >
                        {{ $t('modal.delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { useForm, Link } from '@inertiajs/vue3'
import { omitEmptyParams } from '@/helpers'
import AppLayout from '@/Layouts/AppLayout.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import Table from '@/Components/Table.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import TextInput from '@/Components/TextInput.vue'
import Input from '@/Components/Input.vue'
import InputLabel from '@/Components/InputLabel.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    team: Object,
    teamBlacklists: Object,
    activeOutputFormats: Object,
    teamOutputFieldsExtend: Object
})

const { t } = useI18n()

const formOutputRules = useForm({
    _method: 'PUT'
})

const outputRulesList = [
    { key: 'max_bytes', name: t('rules.maxBytes'), value: 0, type: 'number' },
    { key: 'add_start', name: t('rules.addStart'), value: '', type: 'text' },
    { key: 'add_end', name: t('rules.addEnd'), value: '', type: 'text' }
]

const outputFieldsExtend = computed(() => {
    // TODO change if used several job types
    return props.activeOutputFormats
        ?.find(outputFormat => outputFormat.job_type == window.OUTPUT_FORMAT_TYPE_AMAZON)
        ?.fields
        .filter(field => field.is_active && field.for_chat_gpt)
        .map(field => {
            const outputField = props.teamOutputFieldsExtend?.find(teamOutputFieldExtend => teamOutputFieldExtend.field_id == field.id) ?? field
            let rules = structuredClone(outputRulesList)

            if (outputField) {
                rules.map(rule => rule.value = outputField[rule.key] ?? rule.value)
            }

            return reactive({
                field_id: field.id,
                key: field.key,
                name: field.name,
                active: outputField?.active ?? false,
                rules: rules
            })
        })
        ?? null
})

const outputRulesCreateUpdate = () => {
    formOutputRules.transform(data => ({
        ...data,
        team_output_fields: outputFieldsExtend.value
    })).post(route('team.output-fields-extend.create-update'), {
        errorBag: 'createUpdateOutputSettings',
        preserveScroll: true,
        onSuccess: () => { }
    })
}

const blacklists = ref(props.teamBlacklists.data)
const filterParams = ref(props.teamBlacklists.params)

const headingsBlacklists = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'name' },
    { label: t('headings.itemsCount'), value: 'items_count', sortable: false, sortValue: 'items' },
    { label: t('headings.active'), value: 'active', sortable: true, sortValue: 'active' },
    { value: 'options' }
]

const searchTeamBlacklists = async (newParams = {}) => {
    await axios.get(route('team.output-settings.blacklists.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        blacklists.value = response.data.teamBlacklists.data
        filterParams.value = response.data.teamBlacklists.params
    })
}

const filterParamsPage = (page) => {
    searchTeamBlacklists({ page: page })
}

const filterParamsSort = (sort) => {
    searchTeamBlacklists({ field: sort.field, orderBy: sort.orderBy })
}

const confirmingBlacklistDeletion = ref(false)
const blacklistDeletionId = ref(null)

const confirmBlacklistDeletion = (blacklistId) => {
    confirmingBlacklistDeletion.value = true
    blacklistDeletionId.value = blacklistId
}

const cancelBlacklistDeletion = () => {
    confirmingBlacklistDeletion.value = false
    blacklistDeletionId.value = null
}

const deleteForm = useForm({})

const deleteBlacklist = () => {
    if (blacklistDeletionId.value) {
        deleteForm.delete(route('team.blacklist.destroy', blacklistDeletionId.value), {
            errorBag: 'deleteBlacklist',
            preserveScroll: true,
            onSuccess: () => {
                searchTeamBlacklists()
                cancelBlacklistDeletion()
            }
        })
    }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "outputSettings": "Team output settings",
        "addOutputRules": "Add output rules",
        "addOutputRules_Desc": "Add Output Rules desc",
        "rules": {
            "addStart": "Add word at beginning",
            "addEnd": "Add word at end",
            "maxBytes": "Max. number of characters"
        },
        "addBlacklist": "Add blacklist",
        "addBlacklist_Desc": "Blacklist desc",
        "createNewBlacklist": "Create new Blacklist",
        "headings": {
            "name": "Blacklist name",
            "itemsCount": "Number of items",
            "active": "Active",
            "options": "Options"
        },
        "modal": {
            "deleteBlacklist": "Delete Blacklist?",
            "deleteBlacklist_Sure": "Delete Blacklist sure",
            "cancel": "Cancel",
            "delete": "Delete"
        },
        "update": "Update",
        "active": "Active",
        "inactive": "Inactive"
    },
    "de": {
        "outputSettings": "Team-Ausgabeeinstellungen",
        "addOutputRules": "Ausgaberegeln hinzufügen",
        "addOutputRules_Desc": "Add Output Rules desc",
        "rules": {
            "addStart": "Wort am Anfang hinzufügen",
            "addEnd": "Wort am Ende hinzufügen",
            "maxBytes": "Max. Anzahl von Charakteren"
        },
        "addBlacklist": "Blacklist hinzufügen",
        "addBlacklist_Desc": "Blacklist desc",
        "createNewBlacklist": "Neue Blacklist erstellen",
        "headings": {
            "name": "Blacklist-Name",
            "itemsCount": "Anzahl der Teile",
            "active": "Aktiv",
            "options": "Optionen"
        },
        "modal": {
            "deleteBlacklist": "Blacklist löschen?",
            "deleteBlacklist_Sure": "Delete Blacklist sure",
            "cancel": "Stornieren",
            "delete": "Löschen"
        },
        "update": "Aktualisieren",
        "active": "Aktiv",
        "inactive": "Inaktiv"
    }
}
</i18n>