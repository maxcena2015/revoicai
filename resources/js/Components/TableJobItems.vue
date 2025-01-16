<template>
    <div class="flex flex-col min-w-full">
        <table class="table-fixed min-w-full divide-y divide-gray-300 overflow-hidden bg-white shadow sm:rounded-lg">
            <thead class="border-b border-gray-200 bg-header-grey shadow-sm">
                <tr>
                    <th 
                        v-for="(heading, key) in headings" 
                        :key="key" scope="col"
                        class="text-xs font-semibold tracking-wider text-left text-gray-500 px-2 pt-1"
                    >
                        <div class="w-36 min-w-full whitespace-nowrap">
                            <div 
                                class="grid gap-2 grid-cols-1"
                                :class="placeholdersTitle && Object.keys(placeholdersTitle).length == 0? 'grid-rows-1': 'grid-rows-2'"
                            >
                                <div>
                                    <SelectForm
                                        v-if="!headingsHidden.includes(key) && placeholders"
                                        v-model="selected[key]"
                                        :options="placeholders"
                                        class="py-1 pr-6 text-xs"
                                    />
                                    <div 
                                        v-if="placeholdersTitle && placeholdersTitle[key]" 
                                        class="h-6 inline-block mt-1 py-1 px-2 rounded-md font-bold text-xs"
                                        :class="placeholdersTitle[key].includes(window.IS_BLACKLIST)? 'bg-white text-gray underline' : 'bg-status-finish text-white'"
                                    >
                                        {{ placeholdersTitle[key].replaceAll(window.IS_BLACKLIST, '') }}
                                    </div>
                                </div>

                                <div class="w-full truncate break-normal cursor-help" :title="heading">
                                    {{ heading }}
                                </div>
                            </div>
                        </div>
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                <!-- Data -->
                <tr v-for="(item, rowKey) in items.slice(0, count)" :key="rowKey">
                    <template
                        v-for="(key, keyIndex) in keys"
                        :key="rowKey + '-' + keyIndex"
                    >
                        <td 
                            v-if="keys?.includes(key) ?? false"
                            class="py-2 px-2 text-sm font-medium leading-none truncate sm:max-w-[200px] cursor-context-menu"
                            :title="item[key]"
                        >
                            <slot 
                                :name="key" 
                                :value="item[key]" 
                                :row="item"
                                :cell="rowKey"
                                :index="keyIndex"
                                :data="items.slice(0, count)"
                            >
                                <template v-if="showMoreButton && (item[key]?.length > 60 ?? false)">
                                    {{ item[key].slice(0, 50).concat('...') }}

                                    <button
                                        type="button"
                                        :title="$t('showMore')"
                                        class="text-xxs underline text-indigo-600 ml-2 inline"
                                        @click="openMarketplacesModal($stringFormat(placeholdersTitle[key] ?? null), $stringFormat(headings[key] ?? null), $stringFormat(item[key] ?? null))"
                                    >
                                        {{ $t('showMore') }}
                                    </button>
                                </template>
                                <template v-else>
                                    {{ item[key] }}
                                </template>
                            </slot>
                        </td>
                    </template>
                </tr>

                <tr v-if="Object.keys(items).length == 0">
                    <td :colspan="headings.length" class="text-sm font-medium leading-none px-4 py-3">
                        <div class="flex justify-center items-center w-36 min-w-full whitespace-nowrap">
                            {{ $t('noItems') }}
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Show More Value Modal -->
        <ActionModal
            :show="showMoreValueModal"
            @close="closeShowMoreValueModal"
        >
            <template #title>
                <div class="flex items-center justify-start">
                    {{ $t('modal.placeholder') }}: <span class="h-6 inline-block ml-2 py-1 px-2 rounded-md font-bold text-xs bg-status-finish text-white">{{ showMoreValueData.placeholder }}</span>
                </div>

                <div class="flex items-center justify-start">
                    {{ $t('modal.column') }}: <span class="ml-2 mt-1 text-xs font-semibold tracking-wider text-gray-500">{{ showMoreValueData.column }}</span>
                </div>
            </template>

            <template #content>
                <div
                    class="px-4 py-2 -mx-3 text-sm whitespace-pre-wrap border border-gray-300 rounded-md"
                    v-html="showMoreValueData.data"
                />
            </template>

            <template #footer>
                <SecondaryButton
                    @click="closeShowMoreValueModal"
                >
                    {{ $t('modal.close') }}
                </SecondaryButton>
            </template>
        </ActionModal>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import SelectForm from '@/Components/SelectForm.vue'
import ActionModal from '@/Components/ActionModal.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'

const props = defineProps({
    modelValue: Object,
    headings: Object, 
    headingsHidden: {
        type: Array[Object],
        default: () => []
    },
    keys: {
        type: Array[Object],
        required: true
    },
    items: {
        type: Array[Object],
        default: () => []
    },
    placeholders : {
        type: Array[Object],
        default: () => null
    },
    placeholdersTitle: {
        type: Array[Object],
        default: () => null
    },
    count: Number,
    showMoreButton: {
        type: Boolean,
        default: false
    }
})

const selected = ref(props.modelValue)

const emit = defineEmits(['update:modelValue', 'page-changed'])

watch(
    () => selected.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)

const showMoreValueModal = ref(false)
const showMoreValueData = ref(null)

const openMarketplacesModal = (placeholder, column, data) => {
    showMoreValueData.value = {
        data: data,
        column: column,
        placeholder
    }
    showMoreValueModal.value = true
}

const closeShowMoreValueModal = () => {
    showMoreValueModal.value = false
    showMoreValueData.value = null
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "noData": "No data",
        "showMore": "show more",
        "modal": {
            "placeholder": "Placeholder",
            "column": "Column name",
            "close": "Close"
        }
    },
    "de": {
        "noData": "Keine Daten",
        "showMore": "Zeig mehr",
        "modal": {
            "placeholder": "Platzhalter",
            "column": "Spaltenname",
            "close": "Schließen"
        }
    }
}
</i18n>