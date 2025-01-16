<template>
    <Listbox 
        :id="id"
        v-model="selected"
        as="div"
    >
        <div class="relative mt-1">
            <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-2 pl-3 pr-10 text-left text-gray-900 shadow-sm border border-gray-300 focus:ring-1 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                <span class="flex items-center truncate">
                    <component :is="heroIconsList[selected]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                    <span>{{ selected?.replace(/([A-Z])/g, ' $1').trim().replaceAll('Icon', '') ?? $t('select') }}</span>
                </span>
                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                </span>
            </ListboxButton>

            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                    <ListboxOption 
                        v-for="iconOption in iconsOptions"
                        :key="iconOption.value"
                        as="template"
                        :value="iconOption.value"
                    >
                        <li 
                            class="hover:bg-indigo-600 hover:text-white"
                            :class="[selected == iconOption.value ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']"
                        >
                            <span class="flex items-center">
                                <template v-if="iconOption.value">
                                    <component :is="heroIconsList[iconOption.value]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                                </template>
                                <span>
                                    {{ $stringFormat(iconOption.label).replace(/([A-Z])/g, ' $1').trim().replaceAll('Icon', '') }}
                                </span>
                            </span>
                        </li>
                    </ListboxOption>
                </ListboxOptions>
            </transition>
        </div>
    </Listbox>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { Listbox, ListboxButton, ListboxOption, ListboxOptions } from '@headlessui/vue'
import { ChevronUpDownIcon } from '@heroicons/vue/20/solid'
import * as heroIconsList from '@heroicons/vue/24/outline'

const props = defineProps({
    modelValue: [String, Number],
    id: {
        type: String,
        default: 'select-icon'
    }
})

const { t } = useI18n()

const selected = ref(props.modelValue)

const emit = defineEmits(['update:modelValue'])

const firstOptionEmpty = { value: null, label: t('select') }
const iconsOptions = computed(() => {
    if (heroIconsList) {
        const options = Object.keys(heroIconsList) ? Object.keys(heroIconsList).map((key) => ({ value: key, label: key })) : []
        return [firstOptionEmpty].concat(options)
    }

    return [firstOptionEmpty]
})

watch(
    () => selected.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "select": "-- Select --"
    },
    "de": {
        "select": "-- Wählen --"
    }
}
</i18n>