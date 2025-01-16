<template>
    <nav class="bg-white border-b border-gray-100">
        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <AppLogo class="inline-flex h-6 w-auto" />
                        <span class="inline-flex h-6 align-middle ml-2">{{ $stringFormat($page.props?.config?.app_name) }}</span>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden xl:space-x-8 lg:space-x-4 sm:-my-px lg:ml-6 sm:flex">
                        <NavLink :href="route('jobs.index')" :active="route().current('jobs.*')">
                            {{ $t('nav.jobs') }}
                        </NavLink>
                        <NavLink :href="route('listings.index')" :active="route().current('listings.*')">
                            {{ $t('nav.listings') }}
                        </NavLink>
                        <NavLink :href="route('prompts.index')" :active="route().current('prompts.*')">
                            {{ $t('nav.prompts') }}
                        </NavLink>
                        <NavLink v-if="false" :href="route('billing.index')" :active="route().current('billing.index')">
                            {{ $t('nav.billing') }}
                        </NavLink>
                        <NavLink v-if="false" :href="route('jobs.index')" :active="route().current('jobs.*')">
                            {{ $t('nav.team') }}
                        </NavLink>
                        <NavLink v-if="$page.props.auth.user.is_admin" :href="route('admin.users.index')" :active="route().current('admin.*')">
                            {{ $t('nav.admin') }}
                        </NavLink>
                    </div>
                </div>

                <div class="hidden sm:flex sm:items-center ml-1 lg:text-base sm:text-sm">
                    <div class="relative flex items-center whitespace-nowrap">
                        <CircleStackIcon class="h-7 w-7 mr-1 -my-1" aria-hidden="true" />
                        <span>{{ !isUnlimitedCreditPlan ? $t('credit.creditLeft', $page.props.auth.user.current_team?.total_credits ?? 0) : $t('credit.unlimitedCredit') }}</span>
                        <Link :href="route('jobs.index')" :text="$t('credit.buyMore')" class="ml-2 hover:underline font-bold text-link-blue" />
                    </div>
                </div>

                <div class="hidden sm:flex sm:items-center ml-1">
                    <!--div class="relative">
                        <a
                            class="inline-flex items-center px-1 text-sm text-gray-500 hover:text-gray-700 focus:outline-none transition duration-150 ease-in-out"
                            target="_blank"
                            :href="helpPageUrl"
                        >
                            <QuestionMarkCircleIcon class="h-7 w-7" aria-hidden="true" />
                        </a>
                    </div-->

                    <div class="ml-1 relative">
                        <!-- Teams Dropdown -->
                        <Dropdown align="right" width="40">
                            <template #trigger>
                                <!--component :is="heroIcons['QuestionMarkCircleIcon']" class="h-7 w-7" aria-hidden="true" /-->
                                <span class="inline-flex rounded-md whitespace-nowrap">
                                    <button type="button" class="inline-flex items-center px-3 py-2 sm:px-1 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ $t('knowHow.title') }}
                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </template>

                            <template #content>
                                <div class="w-40">
                                    <DropdownLink :href="route('know-how.index', window.POST_TYPE_KNOWLEDGE)">
                                        {{ $t('knowHow.knowledge') }}
                                    </DropdownLink>

                                    <DropdownLink :href="route('know-how.index', window.POST_TYPE_BLOG)">
                                        {{ $t('knowHow.blog') }}
                                    </DropdownLink>
                                </div>
                            </template>
                        </Dropdown>
                    </div>

                    <div class="ml-1 relative">
                        <!-- Teams Dropdown -->
                        <Dropdown v-if="$page.props.jetstream.hasTeamFeatures" align="right" width="60">
                            <template #trigger>
                                <span class="inline-flex rounded-md whitespace-nowrap">
                                    <button type="button" class="inline-flex items-center px-3 py-2 sm:px-1 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        <template v-if="$page.props.auth.user.current_team">
                                            {{ $page.props.auth.user.current_team.name }}
                                        </template>
                                        <template v-else>
                                            {{ $t('teams.noTeam') }}
                                        </template>
                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </template>

                            <template #content>
                                <div class="w-60">
                                    <!-- Team Management -->
                                    <template v-if="$page.props.jetstream.hasTeamFeatures">
                                        <!-- Output settings Page -->
                                        <DropdownLink :href="route('team.output-settings.index')">
                                            {{ $t('teams.buttonOutputSettings') }}
                                        </DropdownLink>

                                        <div class="border-t border-gray-200" />

                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ $t('teams.manageTeam') }}
                                        </div>

                                        <!-- Link Credits Page-->
                                        <DropdownLink :href="route('team.credits')">
                                            {{ $t('teams.buttonCredits') }}
                                        </DropdownLink>

                                        <!-- Team Settings -->
                                        <DropdownLink v-if="$page.props.auth.user.current_team_id" :href="route('team.show')">
                                            {{ $t('teams.teamSettings') }}
                                        </DropdownLink>

                                        <!-- Create New Team -->
                                        <DropdownLink v-if="$page.props.jetstream.canCreateTeams" :href="route('team.create')">
                                            {{ $t('teams.createNewTeam') }}
                                        </DropdownLink>

                                        <!-- Team Switcher -->
                                        <template v-if="$page.props.auth.user.all_teams.length > 1">
                                            <div class="border-t border-gray-200" />

                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                {{ $t('teams.switchTeams') }}
                                            </div>

                                            <template v-for="team in $page.props.auth.user.all_teams" :key="team.id">
                                                <form @submit.prevent="switchToTeam(team)">
                                                    <DropdownLink as="button">
                                                        <div class="flex items-center">
                                                            <svg v-if="team.id == $page.props.auth.user.current_team_id" class="mr-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>

                                                            <div>{{ team.name }}</div>
                                                        </div>
                                                    </DropdownLink>
                                                </form>
                                            </template>
                                        </template>
                                    </template>
                                </div>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="ml-1 relative">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button v-if="$page.props.jetstream.managesProfilePhotos" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="h-8 w-8 rounded-full object-cover" :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                                </button>

                                <span v-else class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 sm:px-1 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ $page.props.auth.user.name }}
                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            </template>

                            <template #content>
                                <!-- Account Management -->
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    {{ $t('account.manageAccount') }}
                                </div>

                                <DropdownLink :href="route('profile.show')">
                                    {{ $t('account.profile') }}
                                </DropdownLink>

                                <a
                                    v-if="$page.props.auth.user.is_admin" :href="route('telescope')"
                                    class="block px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out"
                                    target="_blank"
                                >
                                    {{ $t('account.logs') }}
                                </a>

                                <DropdownLink v-if="$page.props.jetstream.hasApiFeatures" :href="route('api-tokens.index')">
                                    {{ $t('account.apiTokens') }}
                                </DropdownLink>

                                <div class="border-t border-gray-200" />

                                <!-- Authentication -->
                                <form @submit.prevent="logout">
                                    <DropdownLink as="button">
                                        {{ $t('account.logOut') }}
                                    </DropdownLink>
                                </form>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Language Dropdown -->
                    <div class="ml-1 relative">
                        <LangSwitcher />
                    </div>
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out" @click="showingNavigationDropdown = ! showingNavigationDropdown">
                        <svg
                            class="h-6 w-6"
                            stroke="currentColor"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <path
                                :class="{'hidden': showingNavigationDropdown, 'inline-flex': ! showingNavigationDropdown }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                :class="{'hidden': ! showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': showingNavigationDropdown, 'hidden': ! showingNavigationDropdown}" class="sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                <ResponsiveNavLink :href="route('jobs.index')" :active="route().current('jobs.index')">
                    {{ $t('nav.jobs') }}
                </ResponsiveNavLink>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="flex items-center px-4">
                    <div v-if="$page.props.jetstream.managesProfilePhotos" class="shrink-0 mr-3">
                        <img class="h-10 w-10 rounded-full object-cover" :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name">
                    </div>

                    <div>
                        <div class="font-medium text-base text-gray-800">
                            {{ $page.props.auth.user.name }}
                        </div>
                        <div class="font-medium text-sm text-gray-500">
                            {{ $page.props.auth.user.email }}
                        </div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <ResponsiveNavLink :href="route('profile.show')" :active="route().current('profile.show')">
                        {{ $t('account.profile') }}
                    </ResponsiveNavLink>

                    <a
                        v-if="$page.props.auth.user.is_admin" :href="route('telescope')"
                        class="block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out"
                        target="_blank"
                    >
                        {{ $t('account.logs') }}
                    </a>

                    <ResponsiveNavLink v-if="$page.props.jetstream.hasApiFeatures" :href="route('api-tokens.index')" :active="route().current('api-tokens.index')">
                        {{ $t('account.apiTokens') }}
                    </ResponsiveNavLink>

                    <!-- Authentication -->
                    <form method="POST" @submit.prevent="logout">
                        <ResponsiveNavLink as="button">
                            {{ $t('account.logOut') }}
                        </ResponsiveNavLink>
                    </form>

                    <!-- Team Management -->
                    <template v-if="$page.props.jetstream.hasTeamFeatures">
                        <div class="border-t border-gray-200" />

                        <!-- Output settings Page -->
                        <ResponsiveNavLink :href="route('team.output-settings.index')" :active="route().current('team.output-settings.*')">
                            {{ $t('teams.buttonOutputSettings') }}
                        </ResponsiveNavLink>

                        <div class="border-t border-gray-200" />

                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ $t('teams.manageTeam') }}
                        </div>

                        <!-- Link Credits Page-->
                        <ResponsiveNavLink :href="route('team.credits')" :active="route().current('team.credits')">
                            {{ $t('teams.buttonCredits') }}
                        </ResponsiveNavLink>

                        <!-- Team Settings -->
                        <ResponsiveNavLink :href="route('jobs.index')" :active="route().current('jobs.index')">
                            {{ $t('teams.teamSettings') }}
                        </ResponsiveNavLink>

                        <!-- Create New Team -->
                        <ResponsiveNavLink v-if="$page.props.jetstream.canCreateTeams" :href="route('team.create')" :active="route().current('team.create')">
                            {{ $t('teams.createNewTeam') }}
                        </ResponsiveNavLink>

                        <!-- Team Switcher -->
                        <template v-if="$page.props.auth.user.all_teams.length > 1">
                            <div class="border-t border-gray-200" />

                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ $t('teams.switchTeams') }}
                            </div>

                            <template v-for="team in $page.props.auth.user.all_teams" :key="team.id">
                                <form @submit.prevent="switchToTeam(team)">
                                    <ResponsiveNavLink as="button">
                                        <div class="flex items-center">
                                            <svg v-if="team.id == $page.props.auth.user.current_team_id" class="mr-2 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>{{ team.name }}</div>
                                        </div>
                                    </ResponsiveNavLink>
                                </form>
                            </template>
                        </template>
                    </template>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { ref } from 'vue'
import { router, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import AppLogo from '@/Components/AppLogo.vue'
import LangSwitcher from '@/Components/LangSwitcher.vue'
import { CircleStackIcon } from '@heroicons/vue/24/solid'
import {useCredits} from '@/Composables'

defineProps({
    title: String
})

const showingNavigationDropdown = ref(false)

const { isUnlimitedCreditPlan } = useCredits()

const switchToTeam = (team) => {
    router.put(route('current-team.update'), {
        team_id: team.id
    }, {
        preserveState: false
    })
}

const logout = () => {
    router.post(route('logout'))
}
/*
const helpPageUrl = computed(() => {
    if (usePage().props.locale === window.LOCALE_EN) {
        return 'https://mica-crustacean-b04.notion.site/Revoic-AI-ENG-b5d742594e104ce39b3a85fe307cb2cf?pvs=4'
    }

    return 'https://mica-crustacean-b04.notion.site/Revoic-AI-GER-d697a1fba97d4e12b86b1de43b3509cc?pvs=4'
})
*/

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "nav": {
            "jobs": "Jobs",
            "billing": "Billing",
            "team": "Team",
            "admin": "Admin",
            "prompts": "Prompts",
            "listings": "Listings"
        },
        "credit": {
            "creditLeft": "no credits | one credit left| {count} credits left",
            "unlimitedCredit": "Unlimited Credits",
            "buyMore": "Buy more"
        },
        "knowHow": {
            "title": "Know-how",
            "knowledge": "Knowledge",
            "blog": "Blog"
        },
        "teams": {
            "noTeam": "No team",
            "manageTeam": "Manage team",
            "teamSettings": "Team settings",
            "createNewTeam": "Create new team",
            "switchTeams": "Switch teams",
            "buttonOutputSettings": "Output settings",
            "buttonSettings": "Settings",
            "teamCredits": "Team credits",
            "buttonCredits": "Credits"
        },
        "account": {
            "manageAccount": "Manage account",
            "profile": "Profile",
            "logs": "Logs",
            "apiTokens": "API tokens",
            "logOut": "Log out"
        }
    },
    "de": {
        "nav": {
            "jobs": "Jobs",
            "billing": "Abrechnung",
            "prompts": "Prompts",
            "listings": "Listings"
        },
        "credit": {
            "creditLeft": "keine Credits | noch ein Credit übrig| {count} Credits übrig",
            "unlimitedCredit": "Unbegrenzte Credits",
            "buyMore": "Credits kaufen"
        },
        "knowHow":{
            "title": "Know-how",
            "knowledge": "Knowledge",
            "blog": "Blog"
        },
        "teams": {
            "noTeam": "Kein Team",
            "manageTeam": "Team Verwalten",
            "teamSettings": "Teameinstellungen",
            "createNewTeam": "Neues Team erstellen",
            "switchTeams": "Wechseln Sie das Team",
            "buttonOutputSettings": "Ausgabeeinstellungen",
            "buttonSettings": "Einstellungen",
            "teamCredits": "Team-Credits",
            "buttonCredits": "Credits"
        },
        "account": {
            "manageAccount": "Konto verwalten",
            "profile": "Profil",
            "logs": "Protokolle",
            "apiTokens": "API-Tokens",
            "logOut": "Ausloggen"
        }
    }
}
</i18n>
