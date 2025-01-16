<template>
    <AdminLayout :title="titlePage">
        <template #pageTitle>
            {{ titlePage }} <span v-if="prompt.is_system" class="italic text-xs text-gray-400">- {{ $t('system') }}</span>
        </template>

        <template #content>
            <FormFullSection @submitted="createUpdateJob(formPrompt.id)">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('titlePrompt_Desc') }}
                        </p>
                        <div class="grid grid-cols-6 gap-2">
                            <!-- TITLE -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="prompt-name"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('title')"
                                />
                                <TextInput 
                                    id="prompt-name" 
                                    v-model="formPrompt.name" 
                                    name="name"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('placeholderTitle')"
                                />
                                <InputError :message="formPrompt.errors.name" class="mt-2" />
                            </div>

                            <!-- OUTPUT FORMAT -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel 
                                    for="prompt-output-format-id"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('outputFormat')"
                                />
                                <select
                                    id="prompt-output-format-id"
                                    v-model="formPrompt.output_format_id"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                >
                                    <option v-for="option in outputFormatsOptions" :key="option.key" :value="option.key">
                                        {{ option.name }}
                                    </option>
                                </select>
                                <InputError :message="formPrompt.errors.output_format_id" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <template v-if="formPrompt.type">
                        <div class="col-span-12 sm:col-span-6">
                            <PromptDescription v-model="formPrompt.description_en" :lang="window.LOCALE_EN" />

                            <InputError :message="formPrompt.errors.description_en" />
                        </div>

                        <PromptPlaceholders v-model="formPrompt.description_en" @placeholders="updatePlaceholdersEN" />

                        <div class="col-span-12 sm:col-span-6 flex gap-4 justify-start items-center">
                            <InputError :message="formPrompt.errors['placeholders_en.0']" />
                        </div>

                        <div class="col-span-12 sm:col-span-6 flex gap-4 justify-start items-center">
                            <InputError :message="formPrompt.errors['placeholders_en']" />
                        </div>

                        <SectionBorder class="col-span-12 sm:col-span-6" classes="py-3" />

                        <div class="col-span-12 sm:col-span-6">
                            <PromptDescription v-model="formPrompt.description_de" :lang="window.LOCALE_DE" />

                            <InputError :message="formPrompt.errors.description_de" />
                        </div>

                        <PromptPlaceholders v-model="formPrompt.description_de" @placeholders="updatePlaceholdersDE" />

                        <div class="col-span-12 sm:col-span-6 flex gap-4 justify-start items-center">
                            <InputError :message="formPrompt.errors['placeholders_de.0']" />
                        </div>

                        <div class="col-span-12 sm:col-span-6 flex gap-4 justify-start items-center">
                            <InputError :message="formPrompt.errors['placeholders_de']" />
                        </div>
                    </template>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <InputError :message="formPrompt.errors.not_update" class="mr-4" />
                        <Link 
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            :href="route('admin.prompts.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>
                        <PrimaryButton 
                            type="button"
                            @click="promptCreateUpdate(formPrompt.id)"
                        >
                            {{ formPrompt.id ? $t('update') : $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref, watch, computed } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { usePrompt } from '@/Composables'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import PromptDescription from '@/Components/PromptDescription.vue'
import PromptPlaceholders from '@/Components/PromptPlaceholders.vue'
import SectionBorder from '@/Components/SectionBorder.vue'

const props = defineProps({
    prompt: Object,
    activeOutputFormats: Object,
    promptsDefaultTexts: Object
})


const { t } = useI18n()
const { getPlaceholdersDescription } = usePrompt()

const outputFormatsOptions = computed(() => {
    return props.activeOutputFormats?.map(outputFormat => ({ key: outputFormat.id, name: outputFormat.job_type_name + ' - ' + outputFormat.name })) ?? []
})

const formPrompt = useForm({
    _method: props.prompt.id ? 'PUT' : 'POST',
    id: props.prompt?.id ?? null,
    team_id: props.prompt?.team_id ?? null,
    output_format_id: props.prompt?.output_format_id ?? null,
    name: props.prompt?.name ?? null,
    type: props.prompt?.type ?? null,
    description_en: props.prompt?.description_en ?? '',
    description_de: props.prompt?.description_de ?? '',
    placeholders_en: getPlaceholdersDescription(props.prompt?.description_en ?? ''),
    placeholders_de: getPlaceholdersDescription(props.prompt?.description_de ?? '')
})

const titlePage = computed(() => {
    return formPrompt.id ? t('editPrompt') : t('createPrompt')
})

const selectedOutputFormat = computed(() => {
    return props.activeOutputFormats.find((outputFormat) => outputFormat.id == formPrompt.output_format_id)
})

const getDefaultTexts = (description, lang) => {
    return props.activeOutputFormats?.map((outputFormat) => {
        let text = ''

        if (formPrompt.output_format_id == outputFormat.id) {
            text = description
        } else if (props.promptsDefaultTexts && props.promptsDefaultTexts.length > 0) {
            text = props.promptsDefaultTexts.find((defaultText) => defaultText.type == outputFormat.job_type && defaultText.lang == lang)?.text ?? ''
        }

        return {
            id: outputFormat.id,
            text: text
        }
    }) ?? []
}

const defaultTextsEN = ref(getDefaultTexts(formPrompt.description_en, window.LOCALE_EN))
const defaultTextsDE = ref(getDefaultTexts(formPrompt.description_de, window.LOCALE_DE))

watch(() => formPrompt.output_format_id, (output_format_id, old_output_format_id) => {
    if(old_output_format_id){
        defaultTextsEN.value.find((defaultText) => defaultText.id == old_output_format_id).text = formPrompt.description_en
        defaultTextsDE.value.find((defaultText) => defaultText.id == old_output_format_id).text = formPrompt.description_de
    }    

    formPrompt.type = selectedOutputFormat.value?.job_type ?? window.OUTPUT_FORMAT_TYPE_AMAZON
    formPrompt.description_en = defaultTextsEN.value?.find((defaultText) => defaultText.id == output_format_id)?.text ?? ''
    formPrompt.description_de = defaultTextsDE.value?.find((defaultText) => defaultText.id == output_format_id)?.text ?? ''
})

const promptCreateUpdate = (promptId) => {
    const routeUrl = promptId ? route('admin.prompts.update', promptId) : route('admin.prompts.store')

    formPrompt.transform(data => ({
        ...data,
        placeholders_en: Object.assign({}, ...formPrompt.placeholders_en.map(({ key, value }) => ({ [key]: value }))),
        placeholders_de: Object.assign({}, ...formPrompt.placeholders_de.map(({ key, value }) => ({ [key]: value })))
    })).post(routeUrl, {
        errorBag: 'createUpdatePrompt',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const updatePlaceholdersEN = (placeholders) => {
    formPrompt.placeholders_en = placeholders
}

const updatePlaceholdersDE = (placeholders) => {
    formPrompt.placeholders_de = placeholders
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "editPrompt": "Edit Prompt",
        "createPrompt": "Create Prompt",
        "system": "System",
        "titlePrompt_Desc": "Description for title",
        "title": "Title",
        "placeholderTitle": "Enter name for job here",
        "outputFormat": "Output Format",
        "cancel": "Cancel",
        "create": "Create",
        "update": "Update"
    },
    "de": {
        "editPrompt": "Prompt bearbeiten",
        "createPrompt": "Prompt erstellen",
        "titlePrompt_Desc": "Titelbeschreibung",
        "title": "Titel",
        "placeholderTitle": "Hier Name für Job eintragen",
        "outputFormat": "Ausgabeformat",
        "cancel": "Abbrechen",
        "create": "Erstellen",
        "update": "Aktualisieren"
    }
}
</i18n>