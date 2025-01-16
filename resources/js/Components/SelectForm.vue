<template>
    <select 
        v-model="selected"
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
    >
        <option 
            v-for="option in options"
            :key="option.value"
            :value="option.value"
            :disabled="option.disabled ?? false"
            :class="option.used ?? false? 'text-link-blue font-bold' : (option.label?.includes(window.PROMPT_SYMBOL_REQUIRED)? 'text-status-cancel': '')"
        >
            <span v-if="option.used ?? false">
                &check;
            </span>
            {{ option.label }}
        </option>
    </select>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    modelValue: [String, Number],
    options: Object
})

const selected = ref(props.modelValue)

const emit = defineEmits(['update:modelValue'])

watch(
    () => selected.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)
</script>