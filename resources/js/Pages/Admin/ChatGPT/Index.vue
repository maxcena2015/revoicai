<template>
    <AdminLayout :title="$t('chatGPT')">
        <template #pageTitle>
            {{ $t('chatGPT') }}
        </template>

        <template #content>
            <div class="grid grid-cols-2 gap-4 items-stretch">
                <div v-loading="running" class="col-span-1">
                    <!-- ChatGPT send -->
                    <div class="min-h-full grid grid-cols-1 content-between bg-white shadow sm:rounded-tl-md sm:rounded-tr-md">
                        <div class="p-4">
                            <!-- OutputFormat -->
                            <div class="col-span-12 sm:col-span-3">
                                <p class="text-sm text-gray-500">
                                    {{ $t('selectOutputFormat') }}
                                </p>

                                <SelectForm
                                    id="field-prompt-id"
                                    v-model="chatGPTForm.output_format_id"
                                    :options="outputFormatsOptions"
                                    name="prompt"
                                />
                                <InputError :message="chatGPTForm.errors.output_format_id" class="mt-2" />
                            </div>

                            <!-- Prompts -->
                            <div v-if="chatGPTForm.output_format_id && chatGPTForm.output_format_id > 0" class="col-span-12">
                                <p class="mt-3 text-sm text-gray-500">
                                    {{ $t('selectPrompt') }}
                                </p>

                                <SelectForm
                                    id="field-output-type-id"
                                    v-model="chatGPTForm.prompt_id"
                                    :options="promptsOptions"
                                    name="prompt"
                                />
                                <InputError :message="chatGPTForm.errors.prompt_id" class="mt-2" />
                            </div>

                            <!-- OUTPUT FORMAT FIELDS -->
                            <div v-if="chatGPTForm.prompt_id && chatGPTForm.prompt_id > 0" class="col-span-12">
                                <p class="mt-3 text-sm text-gray-500">
                                    {{ $t('outputFormatFields') }}
                                </p>

                                <p class="my-3 text-sm text-gray-400">
                                    {{ $t('outputFormatFields_Desc') }}
                                </p>

                                <template
                                    v-for="outputField in propertiesOutputFields"
                                    :key="outputField.id"
                                >
                                    <div class="w-full relative flex items-center mb-2">
                                        <input
                                            :id="'prompt-output-fields-in-response-' + outputField.id"
                                            v-model="outputField.selected"
                                            :name="'output_fields_in_response' + outputField.id"
                                            type="checkbox"
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                        >
                                        <InputLabel
                                            :for="'prompt-output-fields-in-response-' + outputField.id"
                                            class="ml-2 text-sm leading-6 font-medium text-gray-900"
                                            :value="outputField.name"
                                        />
                                    </div>
                                </template>
                            </div>

                            <!-- Output Lang -->
                            <div class="col-span-12">
                                <p class="mt-3 text-sm text-gray-500">
                                    {{ $t('selectOutputLanguage') }}
                                </p>

                                <SelectForm
                                    id="field-output-lang"
                                    v-model="chatGPTForm.output_lang"
                                    :options="outputLangsOptions"
                                    name="output_lang"
                                    class="mt-3"
                                />
                                <InputError :message="chatGPTForm.errors.output_lang" class="mt-2" />
                            </div>

                            <!-- Blacklist -->
                            <div v-if="blacklistForFields.length > 0" class="col-span-12">
                                <p class="mt-4 text-sm text-gray-500">
                                    {{ $t('blacklist') }}
                                </p>

                                <p class="mt-1 text-sm text-gray-400">
                                    {{ blacklistDesc }}
                                </p>

                                <textarea
                                    id="blacklist-items"
                                    v-model="chatGPTForm.blacklist"
                                    rows="3"
                                    class="block w-full resize-y rounded-md border-0 p-2 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                    :placeholder="$t('placeholderBlacklist')"
                                />
                            </div>

                            <div v-if="selectedPrompt" class="col-span-12">
                                <p class="mt-3 text-sm text-gray-500">
                                    {{ $t('promptText') }}
                                </p>

                                <textarea
                                    id="field-prompt-description"
                                    v-model="selectedPrompt.description"
                                    name="description"
                                    :rows="countRows"
                                    class="block w-full resize-y rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                    :placeholder="$t('placeholderDescription')"
                                />
                            </div>
                        </div>

                        <div class="flex items-center justify-end p-4 bg-gray-100 text-right shadow sm:rounded-bl-md sm:rounded-br-md">
                            <PrimaryButton type="button" class="disabled:opacity-50" :class="{ 'opacity-25': running }" :disabled="running || (chatGPTForm.prompt_id == 0 || chatGPTForm.output_format_id == 0)" @click="runChatGPT">
                                {{ $t('sendRequest') }}
                            </PrimaryButton>
                        </div>
                    </div>
                </div>

                <!-- ChatGPT request -->
                <div class="col-span-1">
                    <div class="p-4 bg-white shadow sm:rounded-md min-h-full">
                        <div>
                            <p class="text-sm text-gray-400 font-bold">
                                {{ $t('chatGPTrequest') }}
                            </p>
                        </div>

                        <HighCode
                            ref="requestRef"
                            class="code"
                            theme="light"
                            lang="json"
                            height="auto"
                            width="100%"
                            border-radius="0.25rem"
                            font-size="12px"
                            lang-name=" "
                        />
                    </div>
                </div>
            </div>

            <!-- ChatGPT result -->
            <div class="col-span-6 sm:col-span-4 mt-4">
                <div class="bg-white p-4 shadow sm:rounded-md min-h-full">
                    <div>
                        <p class="text-sm text-gray-400 font-bold">
                            {{ $t('chatGPTresponse') }}
                            <template v-if="running">
                                <span class="text-status-run uppercase">{{ $t('running') }}</span>
                            </template>

                            <template v-else>
                                <span v-if="resultHasError" class="text-status-cancel uppercase">{{ $t('error') }}</span>
                                <span v-else-if="resultRef?.length > 0" class="text-status-finish uppercase">{{ $t('success') }}</span>
                            </template>
                        </p>
                    </div>

                    <HighCode
                        ref="resultRef"
                        class="code"
                        theme="light"
                        lang="json"
                        height="auto"
                        width="100%"
                        border-radius="0.25rem"
                        font-size="12px"
                        lang-name=" "
                    />
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4 mt-4">
                <div class="bg-white p-4 shadow sm:rounded-md min-h-full">
                    <div>
                        <p class="text-sm text-gray-400 font-bold">
                            {{ $t('chatGPTresponseFormat') }}
                            <span v-if="resultHasError" class="text-status-cancel uppercase">{{ $t('error') }}</span>
                            <span v-else-if="formattedResultRef?.length > 0" class="text-status-finish uppercase">{{ $t('success') }}</span>
                        </p>
                    </div>

                    <HighCode
                        ref="formattedResultRef"
                        class="code"
                        theme="light"
                        lang="json"
                        height="auto"
                        width="100%"
                        border-radius="0.25rem"
                        font-size="12px"
                        lang-name=" "
                    />
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { omitEmptyParams, stringifyJSON } from '@/helpers'
import { useExitConfirmation, useGlobalProperties } from '@/Composables'
import { HighCode } from 'vue-highlight-code'
import 'vue-highlight-code/dist/style.css'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import SelectForm from '@/Components/SelectForm.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'

const props = defineProps({
    outputFormats: Object,
    prompts: Object,
    jobTypes: Object,
    jobOutputLangs: Object,
    translationMessageBlock: String,
    openai: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()

const chatGPTForm = useForm({
    prompt_id: 0,
    output_format_id: 0,
    output_lang: null,
    blacklist: ''
})

const firstOptionEmpty = { value: 0, label: '' }

const outputFormatsOptions = computed(() => [
    firstOptionEmpty,
    ...(props.outputFormats?.map(outputFormat => ({
        value: outputFormat.id,
        label: outputFormat.name.concat(' (', $stringFormat(props.jobTypes[outputFormat.job_type]), ')', (outputFormat.status ? ' - ' + t('isActive') : ''))
    })) ?? [])
])

const outputFormatDesc = ref('')
const selectedOutputFormat = ref(null)

watch(() => chatGPTForm.output_format_id, () => {
    selectedOutputFormat.value = chatGPTForm.output_format_id != 0 ? props.outputFormats.find(outputFormat => outputFormat.id == chatGPTForm.output_format_id): null
    outputFormatDesc.value = selectedOutputFormat.value?.description ?? ''
    chatGPTForm.prompt_id = 0
})

const promptsOptions = computed(() => {
    if (chatGPTForm.output_format_id != 0) {
        if(selectedOutputFormat.value){
            const promptsOptions = props.prompts.filter((prompt) => selectedOutputFormat.value.id == prompt.output_format_id).map((prompt) => {
                return { value: prompt.id, label: prompt.name.concat(prompt.is_active ? ' - ' + t('isActive') : '') }
            })

            return [firstOptionEmpty].concat(promptsOptions)
        }
    }

    return [firstOptionEmpty]
})

const outputLangsOptions = computed(() => {
    if (props.jobOutputLangs) {
        const outputLangsOptions = Object.keys(props.jobOutputLangs) ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] })) : []
        return [firstOptionEmpty].concat(outputLangsOptions)
    }

    return [firstOptionEmpty]
})

const outputLangText = ref('')

watch(() => chatGPTForm.output_lang, () => {
    outputLangText.value = chatGPTForm.output_lang ? props.translationMessageBlock.replaceAll('{{output_lang}}', props.jobOutputLangs[chatGPTForm.output_lang] ?? 'NULL') : ''
})

const selectedPrompt = ref(null)

watch(() => chatGPTForm.prompt_id, () => {
    selectedPrompt.value = chatGPTForm.prompt_id != 0 ? props.prompts.find(prompt => prompt.id == chatGPTForm.prompt_id): null
})

const countRows = computed(() => {
    return selectedPrompt.value?.description?.split('\n').length + 5 ?? 10
})

watch(() => chatGPTForm.prompt_id, () => {
    selectedPrompt.value = chatGPTForm.prompt_id != 0 ? props.prompts.find(prompt => prompt.id == chatGPTForm.prompt_id) : null
})

const requestRef = ref('')
const requestData = ref({})

const propertiesOutputFields = computed(() => {
    return selectedOutputFormat.value?.fields?.filter(field => field.is_active && field.for_chat_gpt).map(field => {
        return reactive({
            id: field.id,
            name: field.name,
            selected: selectedPrompt.value?.output_fields_in_response?.includes(field.id) ?? false
        })
    }) ?? []
})

watch(() => [selectedOutputFormat.value, selectedPrompt.value?.description, outputLangText.value, propertiesOutputFields.value], () => {
    if(selectedOutputFormat.value){
        const outputFieldsInResponse = propertiesOutputFields.value?.filter((field) => field.selected).map((field) => field.id) ?? []
        const fields = selectedOutputFormat.value.fields?.filter((field) => field.is_active && field.for_chat_gpt && (outputFieldsInResponse.length == 0 || outputFieldsInResponse.includes(field.id))) ?? []
        const propertiesArray = {}
        const selectedLanguageName = outputLangsOptions.value?.filter(language => (language.value === chatGPTForm.output_lang))[0]?.label

        fields.forEach(field => {
            propertiesArray[field.key] = { type: field.type, description: field.description }
        })

        const requiredArray = fields.filter((field) => field.required).map((field) => field.key)

        requestData.value = {
            model: props.openai.model,
            temperature: props.openai.temperature,
            messages: [
                {
                    role: 'system',
                    content: 'You are a machine that only returns and replies with valid, iterable RFC8259 compliant JSON in your responses.'
                },
                {
                    role: 'user',
                    content: (selectedPrompt.value?.description.replaceAll(/~language~/g, selectedLanguageName) ?? '')
                }
            ],
            functions: [{
                name: props.openai.listingFunctionName,
                description: selectedOutputFormat.value.description,
                parameters: {
                    type: 'object',
                    properties: propertiesArray,
                    required: requiredArray
                }
            }],
            function_call: { name: props.openai.listingFunctionName }
        }

        requestRef.value.modelValue = stringifyJSON(requestData.value)
    } else {
        requestRef.value.modelValue = ''
    }
}, { deep: true })

const blacklistForFields = computed(() => {
    return selectedOutputFormat.value?.fields?.filter(field => field.for_chat_gpt && field.apply_blacklist) ?? []
})

const blacklistDesc = computed(() => {
    return blacklistForFields.value
        ? t('blacklist_Desc', blacklistForFields.value.length).concat(blacklistForFields.value.map(field => '"' + field.key + '"').join(', '), ':')
        : ''
})

const resultRef = ref(null)
const formattedResultRef = ref(null)
const resultHasError = ref(false)
const running = ref(false)

const runChatGPT = async () => {
    try {
        resultRef.value.modelValue = ''
        formattedResultRef.value.modelValue = ''
        running.value = true
        resultHasError.value = false
        const response = await axios.get(route('admin.chat-gpt.run', omitEmptyParams({
            request: requestData.value,
            output_format_id: chatGPTForm.output_format_id,
            lang: chatGPTForm.output_lang,
            blacklist_items: chatGPTForm.blacklist?.trim().split(' ').filter(Boolean) ?? null
        })))

        if (response.data.result.choices[0].message.functionCall?.arguments) {
            response.data.result.choices[0].message.functionCall.arguments = JSON.parse(response.data.result.choices[0].message.functionCall.arguments.replaceAll(/[•\t.+]/g, ''))
        }

        resultRef.value.modelValue = stringifyJSON(response.data.result ?? null)
        formattedResultRef.value.modelValue = stringifyJSON(response.data.formattedResult ?? null)
    } catch (response) {
        resultHasError.value = true
        resultRef.value.modelValue = stringifyJSON(response.response.data ?? null)
        formattedResultRef.value.modelValue = null
    } finally {
        running.value = false
    }
}

useExitConfirmation({
    check: () => running.value,
    message: t('confirmMessage'),
    allowedUrls: [
        route('admin.chat-gpt.run')
    ]
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "chatGPT": "ChatGPT",
        "selectOutputFormat": "Select Output Format",
        "selectPrompt": "Select Prompt",
        "outputFormatFields": "Which fields do you wish to get as response?",
        "outputFormatFields_Desc": "outputFormatFields_Desc",
        "selectOutputLanguage": "Select output language",
        "blacklist": "Use blacklist for output fields",
        "blacklist_Desc": "No fields | These words will be removed from output - | These words will be removed from output fields - ",
        "promptText": "Prompt text",
        "sendRequest": "Send request",
        "isActive": "active",
        "confirmMessage": "A response from ChatGPT is expected. Leave the page anyway?",
        "chatGPTrequest": "ChatGPT: request",
        "chatGPTresponse" : "ChatGPT: response",
        "chatGPTresponseFormat": "ChatGPT: formatted response",
        "running": "Running",
        "error": "Error",
        "success": "Success"
    },
    "de": {
        "send": "Anfrage senden",
        "selectOutputFormat": "Wählen Sie Ausgabeformat",
        "selectOutputLanguage": "Ausgabesprache auswählen",
        "blacklist": "Verwenden Sie eine Blacklist für Ausgabefelder",
        "blacklist_Desc": "Keine Felder | Diese Wörter werden aus der Ausgabe entfernt - | Diese Wörter werden aus den Ausgabefeldern entfernt - ",
        "promptText": "Aufforderungstext",
        "selectPrompt": "Wählen Sie Aufforderung aus",
        "outputFormatFields": "Wählen Sie die Ausgabefelder für Ihre Listings aus.",
        "outputFormatFields_Desc": "Wenn ein Ausgabefeld nicht angekreuzt wird, erscheint dieses nicht im erstellten Listing.",
        "isActive": "aktiv",
        "confirmMessage": "Warten auf eine Antwort von ChatGPT. Die Seite trotzdem verlassen?",
        "chatGPTrequest": "ChatGPT: Anfrage",
        "chatGPTresponse": "ChatGPT: Antwort",
        "chatGPTresponseFormat": "ChatGPT: formatierte Antwort",
        "running": "Läuft",
        "error": "Error",
        "success": "Success"
    }
}
</i18n>
