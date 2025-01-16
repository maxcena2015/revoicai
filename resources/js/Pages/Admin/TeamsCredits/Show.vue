<template>
    <AdminLayout :title="$t('teamCredits') + '-' + team.name">
        <template #pageTitle>
            {{ team.name }}
        </template>

        <template #content>
            <div class="sm:flex sm:items-center mb-3">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <button
                        class="w-auto inline-flex rounded-md bg-gray-800 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-600"
                        @click="showCreditPlanActionModal = true"
                    >
                        {{ team.is_unlimited_credit_plan ? $t('Disable') : $t('Enable') }} {{ $t('unlimitedPlan') }}
                    </button>
                </div>
            </div>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <button
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        @click="showActionModal = true"
                    >
                        {{ $t('addCreditsManually') }}
                    </button>

                    <span class="ml-6 font-bold">
                        <template v-if="!isUnlimitedCreditPlan">
                            {{ $t('totalCredits') }} = {{ totalCreditsValue }}
                        </template>
                        <template v-else>
                            {{ $t('unlimitedCredits') }}
                        </template>
                    </span>
                </div>

                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input
                        :model-value="credits.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('searchFields')"
                        @keyup="searchCredits({ s: $event.target.value, page: 1 })"
                    />
                </div>
            </div>
            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="creditsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- USER NAME -->
                            <template #user_id="{ row }">
                                <span>
                                    {{ row.user?.name }}
                                </span>
                            </template>

                            <!-- JOB NAME -->
                            <template #used_for_job_id="{ row }">
                                <span>
                                    {{ row.job?.name }}
                                </span>
                            </template>

                            <!-- CREATED AT -->
                            <template #created_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.created_at, 'h') }}
                                </span>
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
                    {{ $t('addCreditsManually') }}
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
                            <span class="font-bold">{{ $t('headings.note') }}:</span> {{ addCreditsForm.note }}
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
                            {{ $t('addCredits') }}
                        </PrimaryButton>
                    </div>
                </template>
            </ActionModal>

            <!-- Action Modal -->
            <ActionModal
                :show="showCreditPlanActionModal"
                @close="closeCreditPlanActionModal"
            >
                <template #title>
                    {{ $t('switchCreditPlan') }}
                </template>

                <template #content>
                    {{ $t('switchCreditPlan_desc') }} {{ team.is_unlimited_credit_plan ? $t('Disable').toLowerCase() : $t('Enable').toLowerCase() }} {{ $t('unlimitedPlan') }}
                </template>

                <template #footer>
                    <div class="flex w-full justify-between">
                        <SecondaryButton
                            @click="closeCreditPlanActionModal"
                        >
                            {{ $t('cancel') }}
                        </SecondaryButton>

                        <PrimaryButton
                            class="ml-3 disabled:opacity-25 float-left "
                            @click="switchCreditPlan"
                        >
                            {{ $t('Confirm') }}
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
import { useForm } from '@inertiajs/vue3'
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
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import {useCredits} from '@/Composables'

const props = defineProps({
    team: Object,
    credits: Object,
    totalCredits: String
})

const creditsList = ref(props.credits.data)
const filterParams = ref(props.credits.params)

const { t } = useI18n()


const totalCreditsValue = ref(props.totalCredits)

const headings = [
    { label: t('headings.note'), value: 'note', sortable: true, sortValue: 'team_credits.note' },
    { label: t('headings.credits'), value: 'credits', sortable: true, sortValue: 'team_credits.credits' },
    { label: t('headings.userName'), value: 'user_id', sortable: true, sortValue: 'team_credits.user_id.users.name' },
    { label: t('headings.jobName'), value: 'used_for_job_id', sortable: true, sortValue: 'team_credits.used_for_job_id.jobs_revoic.name' },
    { label: t('headings.createdAt'), value: 'created_at', sortable: true, sortValue: 'team_credits.created_at' }
]

const searchCredits = async (newParams) => {
    await axios.get(route('admin.team-credits.show.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        filters: filterParams.value?.filters ?? [],
        team_id: props.team.id,
        ...newParams
    }))).then((response) => {
        creditsList.value = response.data.credits.data
        filterParams.value = response.data.credits.params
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

const showCreditPlanActionModal = ref(false)

const { isUnlimitedCreditPlan } = useCredits()

const closeActionModal = () => {
    showActionModal.value = false
    addCreditsForm.credits = '1'
}

const closeCreditPlanActionModal = () => {
    showCreditPlanActionModal.value = false
}

const addCreditsForm = useForm({
    _method: 'POST',
    team_id: props.team.id,
    credits: '1',
    note: t('addManually')
})

const switchCreditPlanForm = useForm({
    _method: 'POST',
    team_id: props.team.id
})

const addCreditsManually = () => {
    addCreditsForm.post(route('admin.team-credits.add'), {
        errorBag: 'addCreditsManually',
        preserveScroll: true,
        onSuccess: (response) => {
            creditsList.value = response.props.credits.data
            totalCreditsValue.value = parseInt(response.props.totalCredits)
            closeActionModal()
        }
    })
}

const switchCreditPlan = () => {

    switchCreditPlanForm.post(route('admin.team-credits.switch-credit-plan'), {
        errorBag: 'addCreditsManually',
        preserveScroll: true,
        onSuccess: () => {
            closeCreditPlanActionModal()
        }
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "teamCredits": "Team credits",
        "search": "Search",
        "searchFields": "Note",
        "totalCredits": "Total credits",
        "unlimitedCredits": "Unlimited Credits",
        "headings": {
            "note": "Note",
            "credits": "Credits",
            "userName": "User Name",
            "jobName": "Job Name",
            "createdAt": "Created At"
        },
        "addCredits": "Add credits",
        "Confirm": "Confirm",
        "enable": "Enable",
        "unlimitedPlan": " unlimited plan",
        "switchCreditPlan": "Switch credit plan",
        "switchCreditPlan_desc": "You are going to",
        "addManually": "Add manually",
        "selectCredits": "Select credits:"
    },
    "de": {
        "teamCredits": "Team-Credits",
        "search": "Suchen",
        "searchFields": "Notiz",
        "totalCredits": "Gesamt Credits",
        "unlimitedCredits": "Unbegrenzte Credits",
        "headings": {
            "note": "Notiz",
            "credits": "Credits",
            "userName": "Nutzername",
            "jobName": "Aktion",
            "createdAt": "Erstellt am"
        },
        "addCredits": "Credits hinzufügen",
        "Confirm": "Bestätigen",
        "enable": "Aktivieren",
        "unlimitedPlan": "Sie den unbegrenzten Plan",
        "switchCreditPlan": "Kreditplan wechseln",
        "switchCreditPlan_desc": "Du wirst es tun",
        "addManually": "Manuell hinzufügen",
        "selectCredits": "Credits auswählen:"
    }
}
</i18n>
