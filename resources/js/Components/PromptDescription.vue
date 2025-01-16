<template>
    <div class="col-span-12 sm:col-span-6">
        <InputLabel
            for="prompt-textarea-en"
            class="mb-3 block font-medium text-sm text-gray-700"
            :value="labelTitle ?? ($t('prompt') + ' ' + lang.toUpperCase())"
        />

        <div v-if="canEdit" class="flex justify-items-start items-center">
            <button
                :id="addPlaceholderButtonId"
                class="w-auto inline-flex rounded-md bg-indigo-600 disabled:bg-gray-200 disabled:text-gray-400 px-3 py-1 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                type="button"
                :disabled="!isFocusTextarea"
                @click="addPlaceholder(textareaHistory, textareaId, window.LOCALE_EN)"
            >
                {{ $t('addPlaceholder') }}
            </button>

            <button
                id="textarea-undo"
                type="button"
                class="mx-6 inline-flex hover:text-indigo-600 disabled:opacity-50"
                :disabled="textareaHistory?.currentIndex == 0"
                @click="textareaUndo"
            >
                <ArrowUturnLeftIcon class="h-5 w-5" aria-hidden="true" />
            </button>

            <button
                id="textarea-redo"
                type="button"
                class="inline-flex hover:text-indigo-600 disabled:opacity-50"
                :disabled="textareaHistory?.currentIndex === textareaHistory?.stack.length - 1"
                @click="textareaRedo"
            >
                <ArrowUturnRightIcon class="h-5 w-5" aria-hidden="true" />
            </button>
        </div>
    </div>

    <div class="mt-2 col-span-12 sm:col-span-6">
        <textarea 
            :id="textareaId"
            v-model="descPrompt"
            name="description_en"
            :rows="countRows"
            class="block w-full resize-y rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 disabled:opacity-50"
            :placeholder="$t('placeholderDescription')"
            :textChange="changeDescriptionTextarea(descPrompt, textareaHistory)"
            :disabled="!canEdit"
            @focus="isFocusTextarea = true"
        />
    </div>

    <div class="col-span-12 sm:col-span-6 mt-2">
        <PromptCounter v-model="descPrompt" />
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import InputLabel from '@/Components/InputLabel.vue'
import PromptCounter from '@/Components/PromptCounter.vue'
import { ArrowUturnLeftIcon, ArrowUturnRightIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    modelValue: String,
    lang: {
        type: String,
        default: ''
    },
    labelTitle: {
        type: String,
        default: null
    },
    canEdit: {
        type: Boolean,
        default: () => true
    }
})

const descPrompt = ref(props.modelValue)

const textareaId = 'prompt-description-' + props.lang
const addPlaceholderButtonId = 'add-placeholder-button-' + props.lang

const UndoRedojs = window.UndoRedojs
const textareaHistory = ref(new UndoRedojs(5, descPrompt.value))

const isFocusTextarea = ref(false)

const addPlaceholder = () => {

    const insertText = '{}'
    let textarea = document.getElementById(textareaId)

    const start_position = textarea.selectionStart
    const end_position = textarea.selectionEnd

    textarea.value = `${textarea.value.substring(
        0,
        start_position
    )}${insertText}${textarea.value.substring(
        end_position,
        textarea.value.length
    )}`

    descPrompt.value = textarea.value

    textareaHistory.value.record(textarea.value)

    textarea.selectionStart = textarea.selectionEnd = start_position + 1
    textarea.focus()
}

onMounted(() => window.addEventListener('click', focusOutTextarea))
onUnmounted(() => window.removeEventListener('click', focusOutTextarea, false))

const focusOutTextarea = e => {
    if (e.target.id !== addPlaceholderButtonId && e.target.id != textareaId) {
        return isFocusTextarea.value = false
    }
}

const changeDescriptionTextarea = (description, textareaHistory) => {
    if (textareaHistory.current() !== description) {
        if ((description.length - textareaHistory.current().length) > 1 || (description.length - textareaHistory.current().length) < -1 || (description.length - textareaHistory.current().length) === 0) {
            textareaHistory.record(description, true)
        } else {
            textareaHistory.record(description)
        }
    }
}

const textareaRedo = () => {
    if (textareaHistory.value.redo(true) !== undefined) {
        descPrompt.value = textareaHistory.value.redo()
    }
}

const textareaUndo = () => {
    if (textareaHistory.value.undo(true) !== undefined) {
        descPrompt.value = textareaHistory.value.undo()
    }
}

const countRows = computed(() => {
    const count = descPrompt.value?.length ? descPrompt.value.split('\n').length + 1 : 5
    return count <= 12 ? count : 12
})

const emit = defineEmits(['update:modelValue'])

watch(
    () => props.modelValue, () => {
        descPrompt.value = props.modelValue
    }
)

watch(
    () => descPrompt.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "prompt": "Prompt",
        "addPlaceholder": "Add Placeholder",
        "placeholderDescription": "Placeholder Description"
    },
    "de": {
        "prompt": "Prompt",
        "addPlaceholder": "Platzhalter hinzufügen",
        "placeholderDescription": "Platzhalterbeschreibung"
    }
}
</i18n>