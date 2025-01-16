<template>
    <div>
        <template v-if="outputFormatsTabs && outputFormatsTabs.length > 0">
            <dl class="my-5 grid grid-cols-4 gap-4 sm:grid-cols-4">
                <template
                    v-for="outputFormatTab in outputFormatsTabs"
                    :key="outputFormatTab.id"
                >
                    <div
                        class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3 border-b-4"
                        :class="route().current('listings.output-format.index', outputFormatTab.id) ? 'border-indigo-400' : 'border-white'"
                    >
                        <dt class="truncate text-sm font-medium text-gray-500">
                            <div class="pr-0.5 flex justify-between italic">
                                <span class="inline-flex">
                                    {{ $t('outputFormat') }}:
                                </span>
                                <span class="inline-flex items-center text-black">
                                    {{ outputFormatTab.count }}
                                    <ListBulletIcon class="ml-1.5 -mt-0.5 inline h-4 w-4" aria-hidden="true" />
                                </span>
                            </div>
                        </dt>

                        <dd class="mt-1 text-sm tracking-tight text-gray-900">
                            <span 
                                v-if="route().current('listings.output-format.index', outputFormatTab.id)"
                                class="text-indigo-600"
                            >
                                {{ outputFormatTab.title }}
                            </span>

                            <Link 
                                v-else
                                :href="route('listings.output-format.index', outputFormatTab.id)"
                                :title="outputFormatTab.title"
                                :active="route().current('listings.output-format.index', outputFormatTab.id)"
                                class="hover:text-indigo-600 hover:underline"
                                :class="route().current('listings.output-format.index', outputFormatTab.id) ? 'text-indigo-600' : ''"
                            >
                                {{ outputFormatTab.title }}
                            </Link>
                        </dd>
                    </div>
                </template>
            </dl>
        </template>

        <template v-else>
            <div class="flex justify-center items-center">
                {{ $t('noListings') }}
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'
import { useGlobalProperties } from '@/Composables'
import { ListBulletIcon } from '@heroicons/vue/20/solid'

const props = defineProps({
    listingsGroupByOutputFormat: Object,
    jobTypesNames: Object
})

const { $stringFormat } = useGlobalProperties()

const outputFormatsTabs = computed(() => {
    return props.listingsGroupByOutputFormat?.map((items) => {
        const outputFormat = items[0].output_format

        return {
            count: items.length,
            id: outputFormat.id,
            title: $stringFormat(props.jobTypesNames[outputFormat.job_type]) + ' - ' + outputFormat.name
        } 
    }) ?? []
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "outputFormat": "Output format",
        "noListings": "No listings"
    },
    "de": {
        "outputFormat": "Ausgabeformat",
        "noListings": "Keine Auflistungen"
    }
}
</i18n>
