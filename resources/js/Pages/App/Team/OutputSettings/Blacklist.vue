<template>
    <AppLayout :title="formTaemBlacklist?.name? $t('updateBlacklist'): $t('addBlacklist')">
        <template #pageTitle>
            {{ pageTitle }}
        </template>

        <template #content>
            <FormFullSection @submitted="teamBlacklistCreateUpdate">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium flex items-center">
                            {{ $t('blacklistSettings') }}:
                        </h3>
                    </div>

                    <!-- ACTIVE -->
                    <div class="col-span-6 sm:col-span-6">
                        <InputLabel
                            for="blacklist-field-active"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('activeField')"
                        />

                        <div class="mt-1">
                            <Switch 
                                id="blacklist-field-active" 
                                v-model="formTaemBlacklist.active"
                                :class="[formTaemBlacklist.active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                            >
                                <span aria-hidden="true" :class="[formTaemBlacklist.active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                            </Switch>
                        </div>
                    </div>

                    <!-- NAME -->
                    <div class="mt-2 col-span-4 sm:col-span-4">
                        <InputLabel
                            for="blacklist-field-name"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('nameField')"
                        />
                        <TextInput 
                            id="blacklist-field-name" 
                            v-model="formTaemBlacklist.name" 
                            name="name"
                            type="text" 
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderNameField')"
                        />
                        <InputError :message="formTaemBlacklist.errors.name" class="mt-2" />
                    </div>

                    <!-- Items -->
                    <div class="mt-3 col-span-6 sm:col-span-6">
                        <InputLabel
                            for="blacklist-field-items"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('itemsField')"
                        />

                        <div class="w-full flex justify-start items-top">
                            <TextInput
                                v-model="itemData.value"
                                name="add-item"
                                type="text"
                                class="inline-flex col-span-2 placeholder:text-gray-400 placeholder:text-sm py-1"
                                :placeholder="$t('enterNameItem')"
                            />
                            <PrimaryButton 
                                v-if="itemData.key === null"
                                type="button"
                                class="ml-4 inline-flex bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50"
                                :class="{'' : itemData.value?.length > 0 }"
                                :disabled="itemData.value?.length == 0 || formTaemBlacklist.items.includes(itemData.value)"
                                @click="addNewItem(itemData.key)"
                            >
                                {{ $t('addItem') }}
                            </PrimaryButton>

                            <PrimaryButton 
                                v-else
                                type="button"
                                class="ml-4 inline-flex bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50"
                                :class="{ '': itemData.value?.length > 0 }"
                                :disabled="itemData.value?.length == 0 || (formTaemBlacklist.items.includes(itemData.value) && formTaemBlacklist.items.indexOf(itemData.value) != itemData.key)"
                                @click="updateItem(itemData.key, itemData.value)"
                            >
                                {{ $t('updateItem') }}
                            </PrimaryButton>
                        </div>

                        <div class="w-full mt-2 pb-2 pr-2 space-x-2 space-y-2 border border-gray-300 rounded-md">
                            <InputError :message="formTaemBlacklist.errors.items" class="mt-2" />

                            <template v-if="formTaemBlacklist.items?.length > 0 ?? false">
                                <span
                                    v-for="(value, key) in formTaemBlacklist.items" :key="key"
                                    class="inline-flex items-center gap-x-1.5 rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10"
                                >
                                    <button
                                        type="button"
                                        class="cursor-text"
                                        @click="changeItem(key)"
                                    >
                                        {{ value }}
                                    </button>

                                    <button 
                                        type="button"
                                        class="group relative -mr-1 h-3.5 w-3.5 rounded-sm hover:bg-gray-500/20"
                                        @click="deleteItem(key)"
                                    >
                                        <XMarkIcon class="h-3.5 w-3.5 stroke-gray-600/50 group-hover:stroke-gray-600/75" aria-hidden="true" />
                                    </button>
                                </span>    
                            </template>

                            <template v-else>
                                <span
                                    class="inline-flex items-center gap-x-1.5 rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-status-cancel ring-1 ring-inset ring-gray-500/10"
                                >
                                    {{ $t('noItems') }}
                                </span>
                            </template>
                        </div>
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <Link 
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                            :href="route('team.output-settings.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>

                        <PrimaryButton
                            v-if="teamBlacklist"
                            type="button"
                            class="disabled:opacity-50"
                            :disabled="!formTaemBlacklist.isDirty"
                            @click="teamBlacklistCreateUpdate"
                        >
                            {{ $t('update') }}
                        </PrimaryButton>

                        <PrimaryButton 
                            v-else
                            type="button"
                            class="disabled:opacity-50"
                            :disabled="!formTaemBlacklist.isDirty"
                            @click="teamBlacklistCreateUpdate"
                        >
                            {{ $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import { Switch } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    team: Object,
    teamBlacklist: Object || null
})

const { t } = useI18n()

const formTaemBlacklist = useForm({
    _method: props.teamBlacklist?.id? 'PUT': 'POST',
    name: props.teamBlacklist?.name ?? '',
    items: props.teamBlacklist?.items ?? [],
    active: props.teamBlacklist?.active ?? false
})

const pageTitle = computed(() => {
    return props.teamBlacklist?.id ? (formTaemBlacklist.name.length ? formTaemBlacklist.name: t('enterName')) : t('addBlacklist')
})

const defaultItemData = reactive({ value: '', key: null })

const itemData = ref({...defaultItemData})

const addNewItem = () => {
    formTaemBlacklist.items.push(itemData.value.value)
    itemData.value = { ...defaultItemData }
}

const updateItem = (key, value) => {
    formTaemBlacklist.items[key] = value
    itemData.value = { ...defaultItemData }
}

const changeItem = (key) => {
    itemData.value.value = formTaemBlacklist.items[key]
    itemData.value.key = key
}

const deleteItem = (key) => {
    formTaemBlacklist.items.splice(key, 1)
}

const teamBlacklistCreateUpdate = () => {
    const routeUrl = props.teamBlacklist?.id ? route('team.blacklist.update', props.teamBlacklist.id) : route('team.blacklist.store')

    formTaemBlacklist.post(routeUrl, {
        errorBag: 'createUpdateTeamBlacklist',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "updateBlacklist": "Update Blacklist",
        "addBlacklist": "Add Blacklist",
        "blacklistSettings": "Blacklist settings",
        "activeField": "Is active?",
        "nameField": "Name",
        "placeholderNameField": "Enter Name",
        "itemsField": "Items",
        "enterName": "Empty Name!",
        "enterNameItem": "Enter Name item",
        "addItem": "Add new item",
        "updateItem": "Update item",
        "noItems": "No items",
        "cancel": "Cancel",
        "update": "Update",
        "create": "Create"
    },
    "de": {
        "updateBlacklist": "Blacklist aktualisieren",
        "addBlacklist": "Blacklist hinzufügen",
        "blacklistSettings": "Blacklist-Einstellungen",
        "activeField": "Ist aktiv?",
        "nameField": "Name",
        "placeholderNameField": "Name eingeben",
        "itemsField": "Gegenstände",
        "enterName": "Leerer Name!",
        "enterNameItem": "Geben Sie den Namen ein",
        "addItem": "Füge neuen Gegenstand hinzu",
        "updateItem": "Gegenstand aktualisieren",
        "noItems": "Keine Gegenstände",
        "cancel": "Stornieren",
        "update": "Aktualisieren"
    }
}
</i18n>