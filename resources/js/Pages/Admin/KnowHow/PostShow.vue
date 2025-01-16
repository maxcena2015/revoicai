<template>
    <AdminLayout :title="title">
        <template #content>
            <TypesTabs :tabs-posts-data="tabsPostsData" :tabs-categories-data="tabsCategoriesData" />

            <FormFullSection @submitted="createUpdatePost(formPost.id)">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <h3 class="text-lg font-medium flex items-center">
                            {{ $t('post') }}: {{ formPost['title_' + $page.props.locale] }}
                        </h3>

                        <p class="mb-3 text-sm text-gray-400">
                            {{ $t('post_Desc') }}
                        </p>

                        <div class="grid grid-cols-6 gap-6">
                            <!-- TITLE_EN -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="post-title-en"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.title') + ' EN'"
                                />
                                <TextInput 
                                    id="post-title-en" 
                                    v-model="formPost.title_en"
                                    name="title_en"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('field.placeholderTitle')"
                                />
                                <InputError :message="formPost.errors.title_en" class="mt-2" />
                            </div>

                            <!-- TITLE_DE -->
                            <div class="col-span-6 sm:col-span-3">
                                <InputLabel
                                    for="post-title-de"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.title') + ' DE'"
                                />
                                <TextInput 
                                    id="post-title-de" 
                                    v-model="formPost.title_de" 
                                    name="title_de"
                                    type="text" 
                                    class="mt-1 block w-full"
                                    :placeholder="$t('field.placeholderTitle')"
                                />
                                <InputError :message="formPost.errors.title_de" class="mt-2" />
                            </div>

                            <!-- CATEGORY_ID -->
                            <div class="col-span-6 sm:col-span-2">
                                <InputLabel 
                                    for="post-category-id"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.categoryId')"
                                />
                                <SelectForm
                                    id="post-category-id"
                                    v-model="formPost.category_id"
                                    :options="postCategoriesOptions"
                                    name="category_id"
                                />
                                <InputError :message="formPost.errors.category_id" class="mt-2" />
                            </div>

                            <div class="col-span-6 sm:col-span-6" />

                            <!-- COVER_PATH_EN -->
                            <template v-if="formPost.type === window.POST_TYPE_BLOG">
                                <div class="col-span-6 sm:col-span-3">
                                    <InputLabel 
                                        for="post-image-en"
                                        class="block font-medium text-sm text-gray-700"
                                        :value="$t('field.image.name') + ' EN'"
                                    />

                                    <PrimaryButton 
                                        v-loading="loadingFile"
                                        class="inline-flex bg-link-blue mt-2"
                                        type="button"
                                        @click="useListingImage_EN.selectImage"
                                    >
                                        {{ $t('field.image.choose') }}
                                    </PrimaryButton>

                                    <template v-if="useListingImage_EN.state.preview">
                                        <DangerButton
                                            class="ml-3"
                                            @click="useListingImage_EN.deleteImage"
                                        >
                                            {{ $t('field.image.clear') }}
                                        </DangerButton>
                                    </template>

                                    <template v-else-if="formPost.cover_en_url">
                                        <DangerButton
                                            class="ml-3"
                                            @click="useListingImage_EN.deleteImage"
                                        >
                                            {{ $t('field.image.remove') }}
                                        </DangerButton>
                                    </template>

                                    <input
                                        ref="imageInputRef_EN"
                                        type="file"
                                        accept="image/png, image/jpeg"
                                        class="hidden"
                                        @change="useListingImage_EN.changeImage"
                                    >

                                    <InputError :message="formPost.errors.cover_file_en" class="mt-1" />

                                    <!-- COVER_IMAGE_PREVIEW_EN -->
                                    <div
                                        v-if="useListingImage_EN.state.preview" 
                                        class="mt-3 w-full h-auto flex justify-center"
                                    >
                                        <img :src="useListingImage_EN.state.preview" class="h-full w-auto object-cover border-gray-300 border rounded-md">
                                    </div>

                                    <div 
                                        v-else-if="formPost.cover_en_url"
                                        class="mt-3 w-full h-auto flex justify-center"
                                    >
                                        <img :src="formPost.cover_en_url" class="h-full w-auto object-cover border-gray-300 border rounded-md">
                                    </div>
                                </div>
                            </template>

                            <!-- COVER_PATH_DE -->
                            <template v-if="formPost.type === window.POST_TYPE_BLOG">
                                <div class="col-span-6 sm:col-span-3">
                                    <InputLabel 
                                        for="post-image-de"
                                        class="block font-medium text-sm text-gray-700"
                                        :value="$t('field.image.name') + ' DE'"
                                    />

                                    <PrimaryButton 
                                        v-loading="loadingFile"
                                        class="inline-flex bg-link-blue mt-2"
                                        type="button"
                                        @click="useListingImage_DE.selectImage"
                                    >
                                        {{ $t('field.image.choose') }}
                                    </PrimaryButton>

                                    <template v-if="useListingImage_DE.state.preview">
                                        <DangerButton
                                            class="ml-3"
                                            @click="useListingImage_DE.deleteImage"
                                        >
                                            {{ $t('field.image.clear') }}
                                        </DangerButton>
                                    </template>

                                    <template v-else-if="formPost.cover_de_url">
                                        <DangerButton
                                            class="ml-3"
                                            @click="useListingImage_DE.deleteImage"
                                        >
                                            {{ $t('field.image.remove') }}
                                        </DangerButton>
                                    </template>

                                    <input
                                        ref="imageInputRef_DE"
                                        type="file"
                                        accept="image/png, image/jpeg"
                                        class="hidden"
                                        @change="useListingImage_DE.changeImage"
                                    >

                                    <InputError :message="formPost.errors.cover_file_de" class="mt-1" />

                                    <!-- COVER_IMAGE_PREVIEW_DE -->
                                    <div 
                                        v-if="useListingImage_DE.state.preview"
                                        class="mt-3 w-full h-auto flex-inline items-center"
                                    >
                                        <img :src="useListingImage_DE.state.preview" class="border-gray-300 border rounded-md h-full w-auto object-cover">
                                    </div>
                                    
                                    <div 
                                        v-else-if="formPost.cover_de_url"
                                        class="mt-3 w-full h-auto flex justify-center"
                                    >
                                        <img :src="formPost.cover_de_url" class="h-full w-auto object-cover border-gray-300 border rounded-md">
                                    </div>
                                </div>
                            </template>

                            <!-- CONTENT_EN -->
                            <div class="col-span-6 sm:col-span-6">
                                <Editor 
                                    id="post-content-en"
                                    v-model="formPost.content_en"
                                    :label="$t('field.contentEN')"
                                    name="content_en"
                                />

                                <InputError :message="formPost.errors.content_en" class="mt-2" />
                            </div>

                            <!-- CONTENT_DE -->
                            <div class="col-span-6 sm:col-span-6">
                                <Editor 
                                    id="post-content-de"
                                    v-model="formPost.content_de"
                                    :label="$t('field.contentDE')"
                                    name="content_de"
                                />

                                <InputError :message="formPost.errors.content_de" class="mt-2" />
                            </div>
                            
                            <!-- IS_PUBLISHED -->
                            <div>
                                <InputLabel
                                    for="post-is-published"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('field.isPublished')"
                                />

                                <Switch 
                                    id="post-is-published" 
                                    v-model="formPost.is_published"
                                    :class="[formPost.is_published ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                >
                                    <span aria-hidden="true" :class="[formPost.is_published ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                </Switch>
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
                                :disabled="!formPost.isDirty"
                                @click="createUpdatePost(formPost.id)"
                            >
                                {{ formPost.id ? $t('update') : $t('create') }}
                            </PrimaryButton>

                            <Link 
                                class="inline-flex ml-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                :href="route('admin.know-how.' + formPost.type + '.posts.index')"
                            >
                                {{ $t('cancel') }}
                            </Link>
                        </div>

                        <div class="flex-item">
                            <DangerButton 
                                v-if="formPost.id"
                                @click="confirmPostDeletion(formPost.id)"
                            >
                                {{ $t('delete') }}
                            </DangerButton>
                        </div>
                    </div>
                </template>
            </FormFullSection>

            <!-- Delete Post Confirmation Modal -->
            <ConfirmationModal :show="confirmingPostDeletion" @close="cancelPostDeletion">
                <template #title>
                    {{ $t('modal.deletePost') }}
                </template>

                <template #content>
                    {{ $t('modal.deletePost_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton @click="confirmingPostDeletion = false">
                        {{ $t('modal.cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deletePost"
                    >
                        {{ $t('modal.delete') }}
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
import { useGlobalProperties, useCategories, useImage } from '@/Composables'
import Editor from '@/Components/EditorTinyMCE.vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TypesTabs from '@/Pages/Admin/KnowHow/TypesTabs.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectForm from '@/Components/SelectForm.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import { Switch } from '@headlessui/vue'

const props = defineProps({
    post: Object,
    postCategories: Object,
    tabsPostsData: Object,
    tabsCategoriesData: Object
})

const { t } = useI18n()
const { $stringFormat } = useGlobalProperties()
const { getCategoriesOptions } = useCategories()

const title = ref(props.post?.id ? $stringFormat(props.post?.title) : t('createPost'))

const formPost = useForm({
    _method: props.post.id ? 'PUT' : 'POST',
    id: props.post?.id ?? null,
    category_id: props.post?.category_id ?? null,
    title_en: props.post?.title_en ?? '',
    title_de: props.post?.title_de ?? '',
    type: props.post?.type ?? null,
    content_en: props.post?.content_en ?? '',
    content_de: props.post?.content_de ?? '',
    cover_en_url: props.post?.cover_en_url ?? null,
    cover_de_url: props.post?.cover_de_url ?? null,
    is_published: props.post?.is_published ?? false,
    cover_file_en: null,
    cover_file_de: null,
    delete_cover_en: false,
    delete_cover_de: false
})

const imageInputRef_EN = ref()
const imageInputRef_DE = ref()

const useListingImage_EN = useImage(imageInputRef_EN, {
    onChange: (file) => formPost.cover_file_en = file,
    onDelete: () => {
        formPost.cover_file_en = null
        formPost.cover_en_url = null
        formPost.delete_cover_en = true
    }
})

const useListingImage_DE = useImage(imageInputRef_DE, {
    onChange: (file) => formPost.cover_file_de = file,
    onDelete: () => {
        formPost.cover_file_de = null
        formPost.cover_de_url = null
        formPost.delete_cover_de = true
    }
})

const loadingFile = ref(false)

const createUpdatePost = (postId) => {
    const routeUrl = postId ? route('admin.post.update', postId) : route('admin.post.store', formPost.type)

    formPost.post(routeUrl, {
        errorBag: 'createUpdatePost',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

const confirmingPostDeletion = ref(false)
const postDeletionId = ref(null)

const confirmPostDeletion = (id) => {
    confirmingPostDeletion.value = true
    postDeletionId.value = id
}

const cancelPostDeletion = () => {
    confirmingPostDeletion.value = false
    postDeletionId.value = null
}

const deleteForm = useForm({})

const deletePost = () => {
    if (postDeletionId.value) {
        deleteForm.delete(route('admin.post.destroy', postDeletionId.value), {
            errorBag: 'deletePost',
            preserveScroll: true,
            onSuccess: () => {
                cancelPostDeletion()
            }
        })
    }
}

const firstOptionEmpty = { value: null, label: t('selectCategory') }

const postCategoriesOptions = computed(() => {
    if (props.postCategories) {
        return [firstOptionEmpty].concat(getCategoriesOptions(props.postCategories))
    }

    return [firstOptionEmpty]
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "post": "Post",
        "createPost": "Create post",
        "post_Desc": "Post description",
        "search": "Search email address",
        "field": {
            "title": "Title",
            "placeholderTitle": "Placeholder title",
            "categoryId": "Category",
            "image": {
                "name": "Cover image",
                "choose": "Choose image",
                "remove": "Remove image",
                "clear": "Clear"
            },
            "contentEN": "Content EN",
            "contentDE": "Content DE",
            "isPublished": "Published"
        },
        "modal": {
            "deletePost": "Delete this post",
            "deletePost_Sure": "Are you sure to delete the post?",
            "delete": "Delete",
            "cancel": "Cancel"
        },
        "selectCategory": "-- Select --"
    },
    "de": {
        "post": "Post",
        "createPost": "Post erstellen",
        "post_Desc": "Beitragsbeschreibung",
        "search": "E-Mail-Adresse suchen",
        "field": {
            "title": "Titel",
            "placeholderTitle": "Platzhaltertitel",
            "categoryId": "Kategorie",
            "image": {
                "name": "Cover-Bild",
                "choose": "Bild auswählen",
                "remove": "Entferne Bild",
                "clear": "Klar"
            },
            "contentEN": "Content EN",
            "contentDE": "Content DE",
            "isPublished": "Veröffentlicht"
        },
        "modal": {
            "deletePost": "Lösche diesen Beitrag",
            "deletePost_Sure": "Möchten Sie den Beitrag wirklich löschen?",
            "delete": "Löschen",
            "cancel": "Abbrechen"
        },
        "selectCategory": "-- Wählen --"
    }
}
</i18n>