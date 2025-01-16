<template>
    <input
        ref="input"
        class=" border-0 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 rounded-md shadow-sm disabled:opacity-50"
        :value="modelValue"
        @input="$emit('update:modelValue', uppercase ? $event.target.value?.toUpperCase() : $event.target.value)"
    >
</template>

<script setup>
import { onMounted, ref } from 'vue'

defineProps({
    modelValue: [String, Number],
    uppercase: Boolean
})

defineEmits(['update:modelValue'])

const input = ref(null)

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus()
    }
})

defineExpose({ focus: () => input.value.focus() })
</script>