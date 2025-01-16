<template>
    <div>
        <div class="sm:hidden">
            <label for="tabs" class="sr-only">Select a tab</label>
            <!-- Use an "onChange" listener to redirect the user to the selected tab URL. -->
            <select 
                id="tabs" 
                name="tabs"
                class="block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option v-for="tab in tabs" :key="tab.name" :selected="tab.current">
                    {{ tab.name }}
                </option>
            </select>
        </div>

        <div class="hidden sm:block">
            <nav class="isolate flex divide-x divide-gray-200 rounded-t-md shadow" aria-label="Tabs">
                <Link 
                    v-for="(tab, tabIdx) in tabs" :key="tab.name" 
                    :href="tab.href"
                    :class="[
                        tab.current ? 'text-gray-900' : 'hover:text-gray-700 opacity-50 hover:opacity-80', 
                        tabIdx === 0 ? 'rounded-tl-md' : '', 
                        tabIdx === tabs.length - 1 ? 'rounded-tr-md' : '', 
                        'group relative min-w-0 flex-1 overflow-hidden bg-white py-4 px-4 text-center text-sm font-medium focus:z-10'
                    ]"
                    :aria-current="tab.current ? 'page' : undefined"
                >
                    <span>{{ tab.name }}</span>
                    <span aria-hidden="true" :class="[tab.current ? 'bg-indigo-500' : 'bg-transparent', 'absolute inset-x-0 bottom-0 h-0.5']" />
                </Link>
            </nav>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()

const tabs = [
    { name: t('general'), href: route('admin.settings.general.index'), current: route().current('admin.settings.general.*') },
    { name: t('AmazonMarketplaces'), href: route('admin.settings.amazon-marketplaces.index'), current: route().current('admin.settings.amazon-marketplace*') }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "general": "General",
        "AmazonMarketplaces": "Amazon marketplaces",
        "other": "Other"
    },
    "de": {}
}
</i18n>
