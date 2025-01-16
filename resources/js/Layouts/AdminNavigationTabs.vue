<template>
    <div>
        <div class="hidden sm:block">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex xl:space-x-8 lg:space-x-4" aria-label="Tabs">
                    <NavLink 
                        :href="route('admin.users.index')"
                        :active="route().current('admin.users.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.users.index') ? 'text-indigo-600' : ''"
                    >
                        <UsersIcon class="h-5 w-5" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('users') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.team-credits.index')"
                        :active="route().current('admin.team-credits.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.team-credits.*') ? 'text-indigo-600' : ''"
                    >
                        <CircleStackIcon class="h-5 w-5" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('teamsCredits') }}
                        </span>
                    </NavLink>
    
                    <!--NavLink 
                        :href="route('admin.index')"
                        :active="route().current('admin.index')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.index') ? 'text-indigo-600' : ''"
                    >
                        <ArrowTrendingUpIcon class="h-5 w-5 stroke-3" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('statistics') }}
                        </span>
                    </NavLink-->

                    <!--NavLink 
                        :href="route('admin.index')"
                        :active="route().current('admin.index')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.index') ? 'text-indigo-600' : ''"
                    >
                        <DocumentMagnifyingGlassIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('logs') }}
                        </span>
                    </NavLink-->

                    <!--NavLink 
                        :href="route('admin.index')"
                        :active="route().current('admin.index')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.index') ? 'text-indigo-600' : ''"
                    >
                        <QueueListIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('queues') }}
                        </span>
                    </NavLink-->

                    <NavLink 
                        :href="route('admin.prompts.index')"
                        :active="route().current('admin.prompts.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.prompts.*') ? 'text-indigo-600' : ''"
                    >
                        <LightBulbIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('prompts') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.jobs.deleted.index')"
                        :active="route().current('admin.jobs.deleted.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.jobs.deleted.*') ? 'text-indigo-600' : ''"
                    >
                        <Bars4Icon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('softDeletedJobs') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.output-formats.index')"
                        :active="route().current('admin.output-formats.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.output-formats.*') ? 'text-indigo-600' : ''"
                    >
                        <SwatchIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('outputFormats') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.free-listings.index')"
                        :active="route().current('admin.free-listings.*') || route().current('admin.blacklist-email*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.free-listings.*') || route().current('admin.blacklist-email*') ? 'text-indigo-600' : ''"
                    >
                        <GiftIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('freeListing') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.chat-gpt')"
                        :active="route().current('admin.chat-gpt*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.chat-gpt*') ? 'text-indigo-600' : ''"
                    >
                        <ChatBubbleBottomCenterTextIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('chatGPT') }}
                        </span>
                    </NavLink>

                    <NavLink 
                        :href="route('admin.know-how.index')"
                        :active="route().current('admin.know-how*') || route().current('admin.post*') || route().current('admin.categor*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.know-how*') || route().current('admin.post*') || route().current('admin.categor*') ? 'text-indigo-600' : ''"
                    >
                        <NewspaperIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('posts') }}
                        </span>
                    </NavLink>
                    
                    <NavLink 
                        :href="route('admin.settings.general.index')"
                        :active="route().current('admin.settings.*')"
                        class="pt-3 pb-3 px-1"
                        :class="route().current('admin.settings.*') ? 'text-indigo-600' : ''"
                    >
                        <Cog8ToothIcon class="h-5 w-5 stroke-2" aria-hidden="true" />

                        <span class="font-medium sm:ml-1 lg:ml-2 whitespace-nowrap">
                            {{ $t('settings') }}
                        </span>
                    </NavLink>
                </nav>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import NavLink from '@/Components/NavLink.vue'
import { UsersIcon, CircleStackIcon } from '@heroicons/vue/20/solid'
//ArrowTrendingUpIcon, DocumentMagnifyingGlassIcon, QueueListIcon,
import { LightBulbIcon, Cog8ToothIcon, SwatchIcon, Bars4Icon, ChatBubbleBottomCenterTextIcon, GiftIcon, NewspaperIcon } from '@heroicons/vue/24/outline'

defineProps({})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "users": "Users",
        "teamsCredits": "Team credits",
        "prompts": "Prompts",
        "softDeletedJobs": "Soft-deleted Jobs",
        "statistics": "Statistics",
        "logs": "Logs",
        "queues": "Queues",
        "outputFormats": "Output formats",
        "freeListing": "Free Listing",
        "chatGPT": "ChatGPT",
        "posts": "Posts",
        "settings": "Settings"
    },
    "de": {
        "users": "Benutzer",
        "teamsCredits": "Team-Credits",
        "prompts": "Prompts",
        "softDeletedJobs": "Vorläufig gelöschte Jobs",
        "statistics": "Statistiken",
        "logs": "Protokolle",
        "queues": "Warteschlange",
        "outputFormats": "Ausgabeformate",
        "freeListing": "Kostenlose Auflistung",
        "chatGPT": "ChatGPT",
        "posts": "Posts",
        "settings": "Einstellungen"
    }
}
</i18n>
