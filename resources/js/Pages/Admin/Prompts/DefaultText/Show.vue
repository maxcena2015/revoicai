<template>
    <AppLayout :title="titlePage">
        <template #pageTitle>
            {{ titlePage }}
        </template>

        <template #content>
            <FormFullSection id="prompt-default-text-page">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('titlePromptDefaultText_Desc') }}
                        </p>

                        <div class="grid grid-cols-12 gap-2">
                            <!-- NAME -->
                            <div class="col-span-12 sm:col-span-6">
                                <InputLabel
                                    for="prompt-default-text-name"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('name')"
                                />
                                <TextInput 
                                    id="prompt-default-text-name" 
                                    v-model="formDefaultText.name" 
                                    name="name"
                                    type="text"
                                    class="mt-1 block w-full disabled:opacity-50"
                                    :placeholder="$t('placeholderName')"
                                />
                                <InputError :message="formDefaultText.errors.name" class="mt-2" />
                            </div>

                            <!-- TYPE -->
                            <div class="col-span-12 sm:col-span-3">
                                <InputLabel
                                    for="prompt-default-text-type"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('type')"
                                />
                                <SelectForm
                                    id="prompt-default-text-type"
                                    v-model="formDefaultText.type"
                                    :options="jobTypesOptions"
                                    name="type"
                                />
                                <InputError :message="formDefaultText.errors.type" class="mt-2" />
                            </div>

                            <!-- LANG -->
                            <div class="col-span-12 sm:col-span-3">
                                <InputLabel
                                    for="prompt-default-text-lang"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('lang')"
                                />
                                <SelectForm
                                    id="prompt-default-text-lang"
                                    v-model="formDefaultText.lang"
                                    :options="jobLangsOptions"
                                    name="lang"
                                />
                                <InputError :message="formDefaultText.errors.lang" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <PromptDescription v-model="formDefaultText.text" :label-title="$t('labelText')" />

                        <InputError :message="formDefaultText.errors.text" />
                    </div>

                    <PromptPlaceholders v-model="formDefaultText.text" />
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <InputError :message="formDefaultText.errors.not_update" class="mr-4" />
                        <Link
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                            :href="route('admin.prompts.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>
                        <PrimaryButton
                            type="button"
                            class="disabled:opacity-50 disabled:hover:bg-gray-800"
                            @click="promptDefaultTextCreateUpdate(formDefaultText.id)"
                        >
                            {{ formDefaultText.id ? $t('update') : $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectForm from '@/Components/SelectForm.vue'
import PromptDescription from '@/Components/PromptDescription.vue'
import PromptPlaceholders from '@/Components/PromptPlaceholders.vue'

const props = defineProps({
    promptDefaultText: Object,
    jobTypes: Object,
    jobOutputLangs: Object
})

const { t } = useI18n()

const formDefaultText = useForm({
    _method: props.promptDefaultText?.id ? 'PUT' : 'POST',
    id: props.promptDefaultText?.id ?? null,
    name: props.promptDefaultText?.name ?? null,
    type: props.promptDefaultText?.type ?? null,
    lang: props.promptDefaultText?.lang ?? null,
    text: props.promptDefaultText?.text ?? ''
})

const titlePage = computed(() => {
    return formDefaultText.id ? t('editPromptDefaultText') : t('createPromptDefaultText')
})

const promptDefaultTextCreateUpdate = (promptId) => {
    const routeUrl = promptId ? route('admin.prompts.default-text.update', promptId) : route('admin.prompts.default-text.store')

    formDefaultText.post(routeUrl, {
        errorBag: 'createUpdatePromptDefaultText',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const firstOptionEmpty = { value: '', label: '' }

const jobTypesOptions = computed(() => {
    if (props.jobTypes) {
        const options = Object.keys(props.jobTypes) ? Object.keys(props.jobTypes).map((key) => ({ value: key, label: props.jobTypes[key] })) : []
        return [firstOptionEmpty].concat(options)
    }

    return [firstOptionEmpty]
})

const jobLangsOptions = [
    { 'value': window.LOCALE_EN, 'label': props.jobOutputLangs[window.LOCALE_EN] },
    { 'value': window.LOCALE_DE, 'label': props.jobOutputLangs[window.LOCALE_DE] }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "titlePromptDefaultText_Desc": "Title page PromptDefaultText_Desc",
        "name": "Name",
        "placeholderName": "Placeholder name",
        "type": "Type",
        "lang": "Language",
        "labelText": "Text",
        "editPromptDefaultText": "Edit Default text",
        "createPromptDefaultText": "Create default text",
        "cancel": "Cancel",
        "create": "Create",
        "update": "Update"
    },
    "de": {
        "titlePromptDefaultText_Desc": "Titelseite PromptDefaultText_Desc",
        "name": "Name",
        "placeholderName": "Platzhaltername",
        "type": "Typ",
        "lang": "Sprache",
        "labelText": "Text",
        "editPromptDefaultText": "Bearbeiten Sie den Standardtext",
        "createPromptDefaultText": "Erstellen Sie einen Standardtext",
        "cancel": "Abbrechen",
        "create": "Erstellen",
        "update": "Aktualisieren"
    }
}
</i18n>