<template>
    <InputLabel
        v-if="label && label.length > 0"
        :for="id"
        class="block font-medium text-sm text-gray-700"
        :value="label"
    />

    <Editor
        :id="id"
        v-model="content"
        :api-key="apiKey"
        :init="editorInit"
        :name="name"
    />
</template>

<script setup>
import { ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Editor from '@tinymce/tinymce-vue'
import InputLabel from '@/Components/InputLabel.vue'

const props = defineProps({
    modelValue: [String, Number],
    id: {
        type: String,
        default: 'tinymce-content-value'
    },
    name: {
        type: String,
        default: 'tinymce_content_value'
    },
    height: {
        type: Number,
        default: 300
    },
    toolbar: {
        type: Array,
        default: () => []
    },
    label: {
        type: String,
        default: ''
    }
})

const content = ref(props.modelValue)

const apiKey = usePage().props.config?.tinymce_api_key ?? ''

//Toolbar Buttons Available for TinyMCE: https://www.tiny.cloud/docs/tinymce/6/available-toolbar-buttons
const toolbarDefault = [
    'undo redo',
    'bold italic underline',
    'alignleft aligncenter alignright alignjustify',
    'fontselect fontsizeselect forecolor backcolor',
    'bullist numlist',
    'charmap hr','code removeformat',
    'link unlink'
]

const editorInit = ref({
    height: props.height,
    menubar: false,
    statusbar: false,
    selector: 'textarea',
    language: usePage().props.locale,
    plugins: [
        'lists charmap hr code link'
    ],
    toolbar: _.merge(toolbarDefault, props.toolbar).join('|'),
    theme_advanced_buttons3: ''
})

const emit = defineEmits(['update:modelValue'])

watch(
    () => content.value, (newValue) => {
        emit('update:modelValue', newValue)
    }
)

</script>
