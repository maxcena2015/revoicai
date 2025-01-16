<template>
    <template v-if="placeholdersPrompt">
        <div class="col-span-6 sm:col-span-3 text-gray-700">
            {{ $t('textarea_Desc') }}
        </div>

        <div
            class="col-span-12 sm:col-span-6 mt-4 flex gap-4 justify-start items-center"
            :class="!canEdit ? 'opacity-50' : ''"
        >
            <template
                v-for="placeholder in placeholdersPrompt" 
                :key="placeholder.key"
            >
                <div v-if="placeholder.value" class="bg-status-finish text-white py-1 px-2 rounded-full font-bold text-sm">
                    {{ placeholder.value }}
                    <span v-if="placeholder.count > 1">
                        x {{ placeholder.count }}
                    </span>
                </div>

                <div v-else class="bg-[#e8833a] text-white py-1 px-2 rounded-full font-bold text-sm">
                    {{ $t('empty') }}
                </div>
            </template>
        </div>
    </template>
</template>

<script setup>
import { computed, onMounted, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { usePrompt } from '@/Composables'

const props = defineProps({
    modelValue: String,
    canEdit: {
        type: Boolean,
        default: () => true
    }
})

const emit = defineEmits(['placeholders'])

const { getPlaceholdersDescription } = usePrompt()

const placeholdersPrompt = computed(() => {
    return getPlaceholdersDescription(props.modelValue)
})

onMounted(() => {
    if(placeholdersPrompt.value && placeholdersPrompt.value.length > 0){
        emit('placeholders', placeholdersPrompt.value)
    }
})

watch(() => placeholdersPrompt.value, (placeholders) => {
    emit('placeholders', placeholders)
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "textarea_Desc": "Placeholder used in the prompt",
        "empty": "Empty"
    },
    "de": {
        "textarea_Desc": "Verwendete Placeholder im Prompt",
        "empty": "Leer"
    }
}
</i18n>