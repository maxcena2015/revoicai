<template>
    <AdminLayout :title="titlePage">
        <template #pageTitle>
            <AdminSettingsNavigationTabs class="mb-3" />

            {{ titlePage }}
        </template>

        <template #content>
            <FormFullSection @submitted="createUpdateJob(formRevoicSetting.id)">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('revoicSetting_Desc') }}
                        </p>
                        <div class="grid grid-cols-6 gap-2">
                            <!-- KEY -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="revoic-setting-key"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('key')"
                                />
                                <TextInput 
                                    id="revoic-setting-key" 
                                    v-model="formRevoicSetting.key" 
                                    name="key"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('placeholderKey')"
                                />
                                <InputError :message="formRevoicSetting.errors.key" class="mt-2" />
                            </div>

                            <!-- VALUE -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="revoic-setting-value"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('value')"
                                />
                                <TextInput 
                                    id="revoic-setting-value" 
                                    v-model="formRevoicSetting.value" 
                                    name="value"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('placeholderValue')"
                                />
                                <InputError :message="formRevoicSetting.errors.value" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <!-- description -->
                        <div class="col-span-6 sm:col-span-3">
                            <InputLabel
                                for="revoic-setting-description"
                                class="block font-medium text-sm text-gray-700"
                                :value="$t('description')"
                            />
                            <TextInput 
                                id="revoic-setting-description" 
                                v-model="formRevoicSetting.description" 
                                name="description"
                                type="text" 
                                class="mt-1 block w-full"
                                :placeholder="$t('placeholderDescription')"
                            />
                            <InputError :message="formRevoicSetting.errors.description" class="mt-2" />
                        </div>
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <Link 
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            :href="route('admin.settings.general.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>

                        <PrimaryButton 
                            type="button"
                            @click="revoicSettingCreateUpdate(formRevoicSetting.id)"
                        >
                            {{ formRevoicSetting.id ? $t('update') : $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminSettingsNavigationTabs from '@/Layouts/AdminSettingsNavigationTabs.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'

const props = defineProps({
    revoicSetting: Object
})

const { t } = useI18n()

const formRevoicSetting = useForm({
    _method: props.revoicSetting.id ? 'PUT' : 'POST',
    id: props.revoicSetting?.id ?? null,
    key: props.revoicSetting?.key ?? null,
    value: props.revoicSetting?.value ?? null,
    description: props.revoicSetting?.description ?? ''
})

const titlePage = computed(() => {
    return formRevoicSetting.id ? t('editSetting') : t('createSetting')
})

const revoicSettingCreateUpdate = (id) => {
    const routeUrl = id ? route('admin.settings.general.setting.update', id) : route('admin.settings.general.setting.store')

    formRevoicSetting.post(routeUrl, {
        errorBag: 'createUpdateRevoicSetting',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "editSetting": "Edit setting",
        "createSetting": "Create setting",
        "revoicSetting_Desc": "General Setting - desc",
        "key": "Key",
        "placeholderKey": "Placeholder for key",
        "value": "Value",
        "placeholderValue": "Placeholder for value",
        "description": "Description",
        "placeholderDescription": "Placeholder for description",
        "cancel": "Cancel",
        "create": "Create",
        "update": "Update"
    },
    "de": {
        "editSetting": "Einstellung bearbeiten",
        "createSetting": "Einstellung erstellen",
        "revoicSetting_Desc": "Allgemeine Einstellung - Absch",
        "key": "Key",
        "placeholderKey": "Platzhalter für Key",
        "value": "Wert",
        "placeholderValue": "Platzhalter für Wert",
        "description": "Beschreibung",
        "placeholderDescription": "Platzhalter für Beschreibung",
        "cancel": "Abbrechen",
        "create": "Erstellen",
        "update": "Aktualisieren"
    }
}
</i18n>