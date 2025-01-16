<template>
    <div v-if="(countBytes > 0 && (min != 0 || max != 0))?? false" class="text-xxs flex justify-start items-center">
        <span
            class="font-bold"
            :class="outOfRange ? 'text-status-finish': 'text-status-cancel'"
        >
            {{ countBytes }} {{ $t('bytes') }}
        </span>

        <span v-if="min > 0">, {{ $t('min') }} {{ min }}</span>

        <span v-if="max > 0">, {{ $t('max') }} {{ max }}</span>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { getCountBytes } from '@/helpers'

const props = defineProps({
    fieldValue: String,
    min: {
        type: Number,
        default: 0
    },
    max: {
        type: Number,
        default: 0
    },
    index: {
        type: Number,
        default: 0
    }
})

const outOfRange = computed(() => {
    return countBytes.value >= props.min && countBytes.value <= props.max
})

const countBytes = computed(() => {
    return getCountBytes(props.fieldValue)
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "bytes": "Bytes",
        "min": "min",
        "max": "max."
    },
    "de": {
        "bytes": "Bytes",
        "min": "min",
        "max": "max."
    }
}
</i18n>