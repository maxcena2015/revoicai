<template>
    <AdminLayout :title="title">
        <template #content>
            <TypesTabs :tabs-posts-data="tabsPostsData" :tabs-categories-data="tabsCategoriesData" />

            <FormFullSection @submitted="createUpdateCategory(formCategory.id)">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium flex items-center">
                            {{ $t('category') }}: {{ formCategory['name_' + $page.props.locale] }}
                        </h3>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('category_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-6">
                            <!-- NAME_EN -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="category-name-en"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.name') + ' EN'"
                                />
                                <TextInput 
                                    id="category-name-en" 
                                    v-model="formCategory.name_en" 
                                    name="name_en"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('field.placeholderName')"
                                />
                                <InputError :message="formCategory.errors.name_en" class="mt-2" />
                            </div>

                            <!-- NAME_DE -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="category-name-de"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.name') + ' DE'"
                                />
                                <TextInput 
                                    id="category-nam-de" 
                                    v-model="formCategory.name_de" 
                                    name="name_de"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('field.placeholderName')"
                                />
                                <InputError :message="formCategory.errors.name_de" class="mt-2" />
                            </div>

                            <template v-if="!formCategory.id">
                                <!-- PARENT_ID -->
                                <div class="col-span-6 sm:col-span-2">
                                    <InputLabel 
                                        for="category-parent-id"
                                        class="block font-medium text-sm text-gray-700"
                                        :value="$t('field.parentId')"
                                    />
                                    <SelectForm
                                        id="category-parent-id"
                                        v-model="formCategory.parent_id"
                                        :options="categoriesOptions"
                                        name="parent_id"
                                    />
                                    <InputError :message="formCategory.errors.parent_id" class="mt-2" />
                                </div>
                            </template>

                            <!-- ICON_ID -->
                            <div class="col-span-6 sm:col-span-2">
                                <template v-if="formCategory.type == window.POST_TYPE_KNOWLEDGE">
                                    <InputLabel 
                                        for="category-icon"
                                        class="block font-medium text-sm text-gray-700"
                                        :value="$t('field.icon')"
                                    />
                                    <SelectIconsForm
                                        id="category-icon"
                                        v-model="formCategory.icon"
                                    />
                                    <InputError :message="formCategory.errors.icon" class="mt-2" />
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-between">
                        <div class="flex-item">
                            <PrimaryButton 
                                type="button"
                                class="disabled:opacity-25"
                                :disabled="!formCategory.isDirty"
                                @click="createUpdateCategory(formCategory.id)"
                            >
                                {{ formCategory.id ? $t('update') : $t('create') }}
                            </PrimaryButton>

                            <Link 
                                class="inline-flex ml-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                :href="route('admin.know-how.' + formCategory.type + '.categories.index')"
                            >
                                {{ $t('cancel') }}
                            </Link>
                        </div>

                        <div class="flex-item">
                            <DangerButton 
                                v-if="formCategory.id"
                                @click="confirmCategoryDeletion(formCategory.id)"
                            >
                                {{ $t('delete') }}
                            </DangerButton>
                        </div>
                    </div>
                </template>
            </FormFullSection>

            <!-- Delete Category Confirmation Modal -->
            <ConfirmationModal :show="confirmingCategoryDeletion" @close="cancelCategoryDeletion">
                <template #title>
                    {{ $t('modal.deleteCategory') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteCategory_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingCategoryDeletion = false">
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deleteCategory"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useGlobalProperties, useCategories } from '@/Composables'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TypesTabs from '@/Pages/Admin/KnowHow/TypesTabs.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectForm from '@/Components/SelectForm.vue'
import SelectIconsForm from '@/Components/SelectIconsForm.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'

const props = defineProps({
    category: Object,
    categories: Object,
    tabsPostsData: Object,
    tabsCategoriesData: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()
const { getCategoriesOptions } = useCategories()

const title = computed(() => props.category?.id ? $stringFormat(props.category?.name) : t('createCategory'))

const formCategory = useForm({
    _method: props.category.id ? 'PUT' : 'POST',
    id: props.category?.id ?? null,
    name_en: props.category?.name_en ?? '',
    name_de: props.category?.name_de ?? '',
    type: props.category?.type ?? null,
    parent_id: props.category?.parent_id ?? null,
    icon: props.category?.icon ?? null
})

const createUpdateCategory = (categoryId) => {
    const routeUrl = categoryId ? route('admin.category.update', categoryId) : route('admin.category.store', formCategory.type)

    formCategory.post(routeUrl, {
        errorBag: 'createUpdateCategory',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const confirmingCategoryDeletion = ref(false)
const categoryDeletionId = ref(null)

const confirmCategoryDeletion = (id) => {
    confirmingCategoryDeletion.value = true
    categoryDeletionId.value = id
}

const cancelCategoryDeletion = () => {
    confirmingCategoryDeletion.value = false
    categoryDeletionId.value = null
}

const deleteForm = useForm({})
const deleteCategory = () => {
    if (categoryDeletionId.value) {
        deleteForm.delete(route('admin.category.destroy', categoryDeletionId.value), {
            errorBag: 'deleteCategory',
            preserveScroll: true,
            onSuccess: () => {
                cancelCategoryDeletion()
            }
        })
    }
}

const firstOptionEmpty = { value: null, label: t('top') }
const categoriesOptions = computed(() => {
    if (props.categories) {
        return [firstOptionEmpty].concat(getCategoriesOptions(props.categories))
    }

    return [firstOptionEmpty]
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "category": "Category",
        "createCategory": "Create category",
        "category_Desc": "Category description",
        "field": {
            "name": "Title",
            "placeholderName": "Placeholder name",
            "icon": "Icon",
            "parentId": "Parent category"
        },
        "modal": {
            "deleteCategory": "Delete category",
            "deleteCategory_Sure": "Are you sure you want to delete this category?"
        },
        "update": "Update",
        "create": "Create",
        "cancel": "Cancel",
        "delete": "Delete",
        "top": "-- Top --"
    },
    "de": {
        "category": "Kategorie",
        "createCategory": "Kategorie erstellen",
        "category_Desc": "Beitragsbeschreibung",
        "field": {
            "name": "Name",
            "placeholderName": "Platzhaltername",
            "icon": "Ikone",
            "parentId": "Eltern-Kategorie"
        },
        "modal": {
            "deleteCategory": "Kategorie löschen",
            "deleteCategory_Sure": "Sind Sie sicher, dass Sie diese Kategorie löschen möchten?"
        },
        "update": "Aktualisieren",
        "create": "Erstellen",
        "cancel": "Abbrechen",
        "delete": "Löschen",
        "top": "-- Top --"
    }
}
</i18n>