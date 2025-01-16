<template>
    <Combobox 
        v-model="selectedOption"
        as="div"
    >
        <ComboboxLabel :class="titleClass" class="truncate">
            {{ title }}
        </ComboboxLabel>

        <div class="relative">
            <ComboboxInput
                ref="inputRef"
                class="w-full rounded-md border-0 bg-white py-1 pl-3 pr-8 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                :class="modelValue != null? 'text-gray-900': 'text-gray-400'"
                :display-value="(options) => options? getActiveValue(): getPlaceholder()"
                @change="query = $event.target.value"
                @focus="selectText"
            />
            <ComboboxButton class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
            </ComboboxButton>

            <ComboboxOptions 
                v-if="filteredOptions.length > 0"
                class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
            >
                <ComboboxOption 
                    v-for="option in filteredOptions?.slice(start)"
                    :key="option.id"
                    v-slot="{ active, selected }"
                    :value="option.id"
                    as="template"
                >
                    <li 
                        :class="
                            [
                                'relative cursor-default select-none p-2', 
                                active ? 'bg-indigo-600 text-white' : 'text-gray-900',
                                selected ? 'bg-gray-10' : ''
                            ]"
                    >
                        <span :class="['block truncate', selected && 'font-semibold', option.id == null? 'italic text-gray-400' : '']">
                            {{ option.value }}
                        </span>
                    </li>
                </ComboboxOption>
            </ComboboxOptions>
        </div>
    </Combobox>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { ChevronUpDownIcon } from '@heroicons/vue/20/solid'
import { Combobox, ComboboxButton, ComboboxInput, ComboboxLabel, ComboboxOption, ComboboxOptions } from '@headlessui/vue'


const props = defineProps({
    modelValue: [String, Number],
    options: Object,
    title: String,
    titleClass: {
        type: String,
        default: 'block text-sm font-medium leading-6 text-gray-900'
    },
    start: {
        type: Number,
        default: 0
    },
    selectable: {
        type: Boolean,
        default: false
    }
})

const query = ref('')
const selectedOption = ref(props.modelValue)

const filteredOptions = computed(() =>
    query.value === ''
        ? props.options
        : props.options.filter((option) => {
            return option.value.toLowerCase().includes(query.value.toLowerCase()) || option.id == null
        })
)

const inputRef = ref()

const getActiveValue = () => {
    return props.options.find((item) => item.id == selectedOption.value)?.value
}

const getPlaceholder = () => {
    return props.options.find((item) => item.id === null)?.value
}

const selectText = () => {
    props.selectable && inputRef.value?.$el.setSelectionRange(0, inputRef.value.$el.value.length)
}


const emit = defineEmits(['update:modelValue'])

watch(
    () => props.modelValue, () => {
        selectedOption.value = props.modelValue
    }
)

watch(
    () => selectedOption.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)
</script>