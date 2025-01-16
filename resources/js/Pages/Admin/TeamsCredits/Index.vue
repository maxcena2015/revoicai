<template>
    <AdminLayout :title="$t('credits')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto" />
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input
                        :model-value="teamsCredits.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('searchTeamName')"
                        @keyup="searchCredits({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>
            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="teamsCreditsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- TEAM NAME -->
                            <template #team_id="{ row }">
                                <span>
                                    {{ row.team?.name }}
                                </span>
                            </template>

                            <!-- USER NAME -->
                            <template #user_id="{ row }">
                                <span>
                                    {{ row.user?.name }}
                                </span>
                            </template>

                            <!-- CREATED AT -->
                            <template #created_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.created_at, 'h') }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-0.5">
                                    <button 
                                        class="hover:text-indigo-900 ml-2"
                                        :title="$t('addCreditsManually') + row.team.name"
                                        @click="openActionModal(row.team)"
                                    >
                                        <CreditCardIcon class="h-6 w-6" aria-hidden="true" />
                                    </button>

                                    <Link 
                                        :href="route('admin.team-credits.show', row.team_id)"
                                        class="ml-4 text-indigo-600 hover:text-indigo-900"
                                        variant="secondary"
                                    >
                                        {{ $t('moreDetails') }}
                                    </Link>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

            <!-- Action Modal -->
            <ActionModal
                :show="showActionModal"
                @close="closeActionModal"
            >
                <template #title>
                    {{ $t('addCreditsManually') }} {{ addCreditsTeam.name }}
                </template>

                <template #content>
                    <div class="grid grid-cols-1 gap-1 w-full">
                        <!-- INPUT CREDITS -->
                        <InputLabel for="add-credits" :value="$t('selectCredits')" class="w-full" />

                        <TextInput
                            id="add-credits"
                            v-model="addCreditsForm.credits"
                            type="number"
                            min="1"
                            class="mt-1 block w-full"
                            onkeyup="if(value < 0) value = 1"
                        />
                        <InputError :message="addCreditsForm.errors.credits" class="mt-2 w-full" />

                        <div class="mt-2 italic text-xs text-gray-400">
                            <span class="font-bold">{{ $t('note') }}:</span> {{ addCreditsForm.note }}
                        </div>
                    </div>
                </template>

                <template #footer>
                    <div class="flex w-full justify-between">
                        <SecondaryButton
                            @click="closeActionModal"
                        >
                            {{ $t('cancel') }}
                        </SecondaryButton>

                        <PrimaryButton
                            class="ml-3 disabled:opacity-25 float-left "
                            :disabled="isDisabledUpdateData"
                            @click="addCreditsManually"
                        >
                            {{ $t('addManually') }}
                        </PrimaryButton>
                    </div>
                </template>
            </ActionModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import InputLabel from '@/Components/InputLabel.vue'
import TextInput from '@/Components/TextInput.vue'
import InputError from '@/Components/InputError.vue'
import ActionModal from '@/Components/ActionModal.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import { MagnifyingGlassIcon, CreditCardIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    teamsCredits: Object
})

const teamsCreditsList = ref(props.teamsCredits.data)
const filterParams = ref(props.teamsCredits.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.teamName'), value: 'team_id', sortable: true, sortValue: 'credits.team_id_??' },
    { label: t('headings.totalCredits'), value: 'total_credits', sortable: true, sortValue: 'total_credits' },
    { label: t('headings.createdAt'), value: 'created_at', sortable: true, sortValue: 'created_at' },
    { label: '', value: 'options' }
]

const searchCredits = async (newParams) => {
    await axios.get(route('admin.team-credits.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        teamsCreditsList.value = response.data.teamsCredits.data
        filterParams.value = response.data.teamsCredits.params
    })
}

const filterParamsPage = (page) => {
    searchCredits({ page: page })
}

const filterParamsSort = (sort) => {
    searchCredits({ field: sort.field, orderBy: sort.orderBy })
}

const showActionModal = ref(false)
const isDisabledUpdateData = ref(false)

const openActionModal = (team) => {
    showActionModal.value = true
    addCreditsTeam.value.id = team.id
    addCreditsTeam.value.name = team.name
}

const closeActionModal = () => {
    showActionModal.value = false
    addCreditsTeam.value.id = 0
    addCreditsForm.credits = '1'
}

const addCreditsTeam = ref({ id: 0, name: ''})

const addCreditsForm = useForm({
    _method: 'POST',
    credits: '1',
    note: t('addManually')
})

const addCreditsManually = () => {
    addCreditsForm.transform(data => ({
        ...data,
        team_id: addCreditsTeam.value.id
    })).post(route('admin.team-credits.add'), {
        errorBag: 'addCreditsManually',
        preserveScroll: true,
        onSuccess: (response) => {
            teamsCreditsList.value = response.props.teamsCredits.data
            closeActionModal()
        }
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "credits": "Credits",
        "teamsCredits": "Teams credits",
        "search": "Search",
        "searchTeamName": "Team Name",
        "headings": {
            "teamName": "Team Name",
            "totalCredits": "Total credits",
            "createdAt": "Created At"
        },
        "addCreditsManually": "Add credits manually to ",
        "moreDetails": "more",
        "addManually": "Add manually",
        "note": "Note"
    },
    "de": {
        "credits": "Credits",
        "teamsCredits": "Teams-Credits",
        "search": "Suchen",
        "searchTeamName": "Teamname",
        "headings": {
            "teamName": "Teamname",
            "totalCredits": "Gesamt Credits",
            "createdAt": "Erstellt am"
        },
        "addCreditsManually": "Fügen Sie Credits manuell hinzu ",
        "moreDetails": "mehr",
        "addManually": "Manuell hinzufügen",
        "note": "Notiz"
    }
}
</i18n>