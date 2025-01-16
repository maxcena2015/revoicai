<template>
    <div class="flex flex-col min-w-full">
        <div class="border-t border-gray-200 overflow-hidden overflow-x-auto rounded-lg">
            <table class="min-w-full divide-y divide-gray-300 bg-white shadow sm:rounded-lg">
                <thead class="border-b border-gray-200 bg-header-grey shadow-sm">
                    <tr>
                        <th 
                            v-for="heading in computedHeadings" 
                            :key="'heading:' + heading.value" scope="col"
                            class="text-xs font-semibold tracking-wider text-left text-gray-500 uppercase px-2 py-2"
                            :class="heading.class ? heading.class: ''"
                        >
                            <div 
                                class="items-center group inline-flex whitespace-nowrap"
                                :class="{ 'hover:cursor-pointer': heading.sortable, 'hover:cursor-default': !heading.sortable }"
                                @click="!heading.sortable || $emit('sort-changed', { field: heading.sortValue ?? heading.value, orderBy: orderBy == 'desc'? 'asc': 'desc' })"
                            >
                                {{ heading.label }}
                                <span 
                                    v-if="heading.sortable" 
                                    class="ml-2 flex-none rounded text-gray-400 group-hover:visible group-focus:visible"
                                    :class="{ 'invisible': field != heading.sortValue, 'text-main': field == heading.sortValue }"
                                >
                                    <ChevronUpIcon v-if="orderBy=='asc'" class="h-5 w-5" aria-hidden="true" />
                                    <ChevronDownIcon v-if="orderBy == 'desc'" class="h-5 w-5" aria-hidden="true" />
                                </span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Data -->
                    <tr v-for="row in data" :key="'row:' + row[rowKey]" :class="{ 'bg-red-200': row.needs_improvement } ">
                        <td 
                            v-for="(heading, headingIndex) in computedHeadings"
                            :key="'item:' + row[rowKey] + ':' + heading.value"
                            class="text-sm font-medium leading-none px-2 py-2 truncate max-w-[220px]"
                        >
                            <slot 
                                :name="heading.value" 
                                :value="_.get(row, heading.value.split('.'))" 
                                :row="row"
                                :key-heading="heading.key ?? null"
                                :cell="heading" :index="headingIndex" :data="data"
                            >
                                {{ _.get(row, heading.value.split('.')) }}
                            </slot>
                        </td>
                    </tr>
                    <tr v-if="!data.length">
                        <td :colspan="computedHeadings.length" class="text-sm font-medium leading-none px-4 py-2">
                            <div class="flex justify-center items-center">
                                {{ $t('noData') }}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <slot name="footer" />

        <Paginator
            v-if="total > perPage" 
            :page="page"
            :total="total"
            :per-page="perPage"
            @page-changed="$emit('page-changed', $event)" 
        />
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import Paginator from '@/Components/Paginator.vue'
import { ChevronDownIcon, ChevronUpIcon } from '@heroicons/vue/20/solid'
import _ from 'lodash'

const props = defineProps({
    headings: {
        type: Array[Object],
        required: true
    },
    data: {
        type: Array[Object],
        default: () => []
    },
    rowKey: {
        type: String,
        required: true
    },
    field: {
        type: String
    },
    orderBy: {
        type: String
    },
    page: {
        type: Number
    },
    perPage: {
        type: Number
    },
    total: {
        type: Number
    }
})

defineEmits([
    'sort-changed',
    'page-changed'
])

const computedHeadings = computed(() => props.headings.filter(heading => heading.visible !== false))

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "noData": "No data"
    },
    "de": {
        "noData": "Keine Daten"
    }
}
</i18n>