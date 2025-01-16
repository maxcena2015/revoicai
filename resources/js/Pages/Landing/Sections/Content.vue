<template>
    <div class="py-16 bg-white sm:py-16">
        <div class="px-6 mx-auto max-w-7xl lg:px-8">
            <div class="grid items-start max-w-2xl grid-cols-1 mx-auto gap-x-8 gap-y-16 sm:gap-y-24 lg:mx-0 lg:max-w-none lg:grid-cols-2">
                <div class="lg:pr-4">
                    <div class="relative px-6 pt-80 overflow-hidden bg-gray-900 shadow-2xl rounded-3xl pb-9 sm:px-12 lg:max-w-lg lg:px-8 lg:pb-8 xl:px-10 xl:pb-10">
                        <img v-if="$page.props.locale == window.LOCALE_EN" class="absolute inset-0 object-cover w-full h-full" :src="revoicAIvisualEN" alt="">
                        <img v-else class="absolute inset-0 object-cover w-full h-full" :src="revoicAIvisualDE" alt="">
                    </div>
                </div>

                <div>
                    <div class="text-base leading-7 text-gray-700 lg:max-w-lg">
                        <!--p class="text-base font-semibold leading-7 text-indigo-600">
                            Company values
                        </p-->
                        <div
                            v-for="(data, contentIdx) in contentData" :key="contentIdx"
                            class="mb-6"
                        >
                            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                                {{ data.title }}
                            </h1>

                            <div 
                                v-for="(row, rowIdx) in data.rows"
                                :key="rowIdx"
                                class="max-w-xl"
                            >
                                <p class="mt-3">
                                    {{ row }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!--dl class="grid grid-cols-2 gap-8 pt-10 mt-10 border-t border-gray-900/10 sm:grid-cols-4">
                        <div v-for="(stat, statIdx) in stats" :key="statIdx">
                            <dt class="text-sm font-semibold leading-6 text-gray-600">
                                {{ stat.label }}
                            </dt>

                            <dd class="mt-2 text-3xl font-bold leading-10 tracking-tight text-gray-900">
                                {{ stat.value }}
                            </dd>
                        </div>
                    </dl-->

                    <div class="flex">
                        <Link href="#" class="text-base font-semibold leading-7 text-indigo-600">
                            {{ $t('buttonLearnMore') }}
                            <span aria-hidden="true">→</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useGlobalProperties } from '@/Composables'
import revoicAIvisualDE from '@/../img/Pages/Landing/Sections/Content/revoic-ai-visual-de.png'
import revoicAIvisualEN from '@/../img/Pages/Landing/Sections/Content/revoic-ai-visual-en.png'

const { $stringFormat } = useGlobalProperties()

const { t } = useI18n()

/*
const stats = [
    { label: 'Founded', value: '2023' },
    { label: 'Employees', value: '37' },
    { label: 'Countries', value: '12' },
    { label: 'Raised', value: '$25M' }
]
*/
const contentData = [
    { 
        title: t('textTitle_1'),
        rows: [
            t('text_1_1', { appName: $stringFormat(usePage().props?.config?.app_name) })
        ]
    }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "textTitle_1": "Optimize hundreds of listings in minutes",
        "text_1_1": "Optimize product listings in minutes with {appName}! Transform manual listing tasks across multiple marketplaces and languages into automated processes. Just upload your data via Excel, and let {appName} generate and optimize listings for platforms like Amazon, eBay, and more. Expand to new markets effortlessly with our AI-driven tool."
    },
    "de": {
        "textTitle_1": "Optimieren Sie hunderte Listings in Minuten, nicht Stunden",
        "text_1_1": "Optimieren Sie Produkte in Minuten mit {appName}! Laden Sie einfach Ihre Daten als Excel-Datei hoch und lassen Sie {appName} Angebote für Plattformen wie Amazon, eBay und mehr generieren und optimieren. Erschließen Sie mühelos neue Märkte mit unserem KI-gesteuerten Tool."
    }
}
</i18n>