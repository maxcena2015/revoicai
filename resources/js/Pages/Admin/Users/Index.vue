<template>
    <AdminLayout :title="$t('users')">
        <template #content>
            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.users.create')"
                    >
                        {{ $t('addUser') }}
                    </Link>
                </div>
                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>
                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />
                    <Input
                        :model-value="users?.params.s"
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchUsers({ s: $event.target.value, page: 1 })"
                    /> 
                </div>
            </div>
            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table
                            :headings="headings"
                            :data="usersList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- IS ADMIN -->
                            <template #is_admin="{ row }">
                                <div v-if="row.is_admin">
                                    {{ $t('yes') }}
                                </div>
                                <div v-else class="whitespace-nowrap">
                                    {{ $t('no') }}
                                </div>
                            </template>

                            <!-- Is Email Verified -->
                            <template #email_verified_at="{ row }">
                                <span class="inline-block whitespace-nowrap px-3 text-sm text-gray-500 -my-2">
                                    <span v-if="row.email_verified_at" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        {{ $t('verified') }}
                                    </span>
                                    <span v-else class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-600/20">
                                        {{ $t('notVerified') }}
                                    </span>
                                </span>
                            </template>

                            <!-- CURRENT TEAM -->
                            <template #current_team_name="{ row }">
                                <span>
                                    {{ row.team?.name }}
                                </span>
                            </template>

                            <!-- CREATED AT -->
                            <template #created_at="{ row }">
                                <span>
                                    {{ $dateFormat(row.created_at) }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="relative whitespace-nowrap text-end pr-4 text-sm">
                                    <div class="flex justify-end items-center">
                                        <button
                                            v-if="$page.props.auth.user.id != row.id"
                                            class="inline-flex -my-2 py-1 p-2 mr-4 text-gray-500 hover:text-indigo-600 rounded-md bg-white ring-1 ring-inset ring-gray-600/20 hover:ring-indigo-600"
                                            title="Impersonate"
                                            @click="impersonate(row.id)"
                                        >
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 448 512" stroke="currentColor" aria-hidden="true">
                                                <path fill="currentColor" d="M383.9 308.3l23.9-62.6c4-10.5-3.7-21.7-15-21.7h-58.5c11-18.9 17.8-40.6 17.8-64v-.3c39.2-7.8 64-19.1 64-31.7 0-13.3-27.3-25.1-70.1-33-9.2-32.8-27-65.8-40.6-82.8-9.5-11.9-25.9-15.6-39.5-8.8l-27.6 13.8c-9 4.5-19.6 4.5-28.6 0L182.1 3.4c-13.6-6.8-30-3.1-39.5 8.8-13.5 17-31.4 50-40.6 82.8-42.7 7.9-70 19.7-70 33 0 12.6 24.8 23.9 64 31.7v.3c0 23.4 6.8 45.1 17.8 64H56.3c-11.5 0-19.2 11.7-14.7 22.3l25.8 60.2C27.3 329.8 0 372.7 0 422.4v44.8C0 491.9 20.1 512 44.8 512h358.4c24.7 0 44.8-20.1 44.8-44.8v-44.8c0-48.4-25.8-90.4-64.1-114.1zM176 480l-41.6-192 49.6 32 24 40-32 120zm96 0l-32-120 24-40 49.6-32L272 480zm41.7-298.5c-3.9 11.9-7 24.6-16.5 33.4-10.1 9.3-48 22.4-64-25-2.8-8.4-15.4-8.4-18.3 0-17 50.2-56 32.4-64 25-9.5-8.8-12.7-21.5-16.5-33.4-.8-2.5-6.3-5.7-6.3-5.8v-10.8c28.3 3.6 61 5.8 96 5.8s67.7-2.1 96-5.8v10.8c-.1.1-5.6 3.2-6.4 5.8z" />
                                            </svg> 
                                        </button>

                                        <Link 
                                            :href="route('admin.users.show', row.id)"
                                            class="inline-flex text-indigo-600 hover:text-indigo-900"
                                            variant="secondary"
                                        >
                                            {{ $t('show') }}
                                        </Link>
                                    </div>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
//import SecondaryButton from '@/Components/SecondaryButton.vue'

const props = defineProps({
    users: Object
})

const usersList = ref(props.users.data)
const filterParams = ref(props.users.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.name'), value: 'name', sortable: true, sortValue: 'users.name' },
    { label: t('headings.email'), value: 'email', sortable: true, sortValue: 'users.email' },
    { label: t('headings.isAdmin'), value: 'is_admin', sortable: true, sortValue: 'users.is_admin' },
    { label: t('headings.isEmailVerified'), value: 'email_verified_at', sortable: false, sortValue: 'users.email_verified_at' },
    { label: t('headings.currentTeam'), value: 'current_team_name', sortable: true, sortValue: 'users.current_team_id.teams.name' },
    { label: t('headings.createdAt'), value: 'created_at', sortable: true, sortValue: 'users.created_at' },
    { label: '', value: 'options' }
]

const searchUsers = async (newParams) => {
    await axios.get(route('admin.users.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        usersList.value = response.data.users.data
        filterParams.value = response.data.users.params
    })
}

const filterParamsPage = (page) => {
    searchUsers({ page: page })
}

const filterParamsSort = (sort) => {
    searchUsers({ field: sort.field, orderBy: sort.orderBy })
}

const impersonate = (userId) => {
    document.location = route('admin.users.impersonate', userId)
}

</script>

<i18n lang="json">
{
    "en": {
        "users": "Users",
        "addUser": "Add new User",
        "search": "Search",
        "headings":{
            "name": "Name",
            "email": "Email",
            "isAdmin": "Is Admin",
            "isEmailVerified": "Is Email Verified",
            "currentTeam": "Current Team",
            "createdAt": "Created At"
        },
        "yes": "Yes",
        "no": "No",
        "show": "Show",
        "verified": "Verified",
        "notVerified": "Not Verified"
    },
    "de": {
        "users": "Benutzer",
        "addUser": "Neuen Benutzer hinzufügen",
        "search": "Suchen",
        "headings": {
            "isAdmin": "Ist Admin",
            "isEmailVerified": "E-Mail-Adresse bestätigt",
            "currentTeam": "Aktuelles Team",
            "createdAt": "Erstellt am"
        },
        "yes": "Ja",
        "no": "Nein",
        "show": "Anzeigen",
        "verified": "Verifiziert",
        "notVerified": "Nicht verifiziert"
    }
}
</i18n>