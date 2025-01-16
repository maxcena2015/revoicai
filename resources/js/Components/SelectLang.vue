<template>
    <select 
        v-model="selected"
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
    >
        <option v-for="option in options" :key="option.value" :value="option.value">
            {{ option.label }}
        </option>
    </select>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'

const props = defineProps({
    modelValue: String
})

const { t } = useI18n()

const selected = ref(props.modelValue)

const emit = defineEmits(['update:modelValue'])

watch(
    () => selected.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)

const options = ref([
    { value: window.LOCALE_EN, label: t('english') },
    { value: window.LOCALE_DE, label: t('german') }
])
</script>

<i18n lang="json">
{
    "en": {
        "english": "English",
        "german": "German"
    },
    "de": {
        "english": "Englisch",
        "german": "Deutsch"
    }
}
</i18n>