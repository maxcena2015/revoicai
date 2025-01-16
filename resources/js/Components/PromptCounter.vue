<template>
    <div class="col-span-6 sm:col-span-3 text-right italic text-sm">
        {{ $t('textareaCounter_1') }} <b>{{ $t('textareaCounter_2', countWords) }}</b> {{ $t('textareaCounter_3', countCharacters) }} <b>{{ $t('textareaCounter_4', countCharacters) }}</b>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const props = defineProps({
    modelValue: String
})

const countWords = computed(() => {
    return props.modelValue?.length ? props.modelValue.match(/\S+/g).length : 0
})

const countCharacters = computed(() => {
    return props.modelValue?.length ? props.modelValue.replace(/\s/g, '').length : 0
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "textareaCounter_1": "The prompt has a total of",
        "textareaCounter_2": "no words | {count} word | {count} words",
        "textareaCounter_3": "and",
        "textareaCounter_4": "no characters | {count} character | {count} characters"
    },
    "de": {
        "textareaCounter_1": "Der Prompt verfügt insgesamt über",
        "textareaCounter_2": "Keine Wörter | {count} Wort | {count} Wörter",
        "textareaCounter_3": "und",
        "textareaCounter_4": "keine Zeichen | {count} Zeichen | {count} Zeichen"
    }
}
</i18n>