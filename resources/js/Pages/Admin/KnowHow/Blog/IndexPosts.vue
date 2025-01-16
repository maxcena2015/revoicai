<template>
    <AdminLayout :title="$t('title')">
        <template #content>
            <TypesTabs :tabs-posts-data="tabsPostsData" :tabs-categories-data="tabsCategoriesData" />

            <div class="sm:flex sm:items-center">
                <div class="mt-4 sm:mt-0 sm:flex-auto">
                    <Link
                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        :href="route('admin.post.add', window.POST_TYPE_BLOG)"
                    >
                        {{ $t('createNewPost') }}
                    </Link>
                </div>

                <div class="flex justify-center items-center mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <span class="sr-only">
                        {{ $t('search') }}
                    </span>

                    <MagnifyingGlassIcon class="h-6 w-6" aria-hidden="true" />

                    <Input 
                        :model-value="posts?.params.s" 
                        type="text"
                        class="w-64 flex-grow ml-2 py-1 sm:leading-6 placeholder:text-gray-400 placeholder:text-sm italic"
                        :placeholder="$t('search')"
                        @keyup="searchPosts({ s: $event.target.value, page: 1 })"
                    />
                </div>
            </div>

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <Table 
                            :headings="headings"
                            :data="postsList"
                            row-key="id"
                            :page="filterParams.page"
                            :per-page="filterParams.perPage"
                            :field="filterParams.field"
                            :order-by="filterParams.orderBy"
                            :total="filterParams.total"
                            @sort-changed="filterParamsSort"
                            @page-changed="filterParamsPage"
                        >
                            <!-- CATEGORY_ID -->
                            <template #category_id="{ row }">
                                <span>
                                    {{ $stringFormat(row.category?.name) }}
                                </span>
                            </template>

                            <!-- COVER_PATH -->
                            <template #cover_path="{ row }">
                                <span class="inline-block whitespace-nowrap px-3 text-sm text-gray-500 -my-2">
                                    <span v-if="row.cover_url" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        {{ $t('yes') }}
                                    </span>
                                    <span v-else class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-600/20">
                                        {{ $t('no') }}
                                    </span>
                                </span>
                            </template>

                            <!-- CONTENT -->
                            <template #content="{ row }">
                                {{ $stringFormat(row.content ?? '').replace(/<\/?[^>]+(>|$)/g, "") }}
                            </template>

                            <!-- CREATED_BY_USER -->
                            <template #create_user_id="{ row }">
                                <span>
                                    {{ $stringFormat(row.created_user?.name) }}
                                </span>
                            </template>

                            <!-- IS_PUBLISHED -->
                            <template #is_published="{ row }">
                                <span class="inline-block whitespace-nowrap px-3 text-sm text-gray-500 -my-2">
                                    <span v-if="row.is_published" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                        {{ $t('yes') }}
                                    </span>
                                    <span v-else class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset ring-gray-600/20">
                                        {{ $t('no') }}
                                    </span>
                                </span>
                            </template>

                            <!-- UPDATED_AT -->
                            <template #updated_at="{ row }">
                                <span>
                                    {{ $dateLongFormat(row.updated_at, 'h') }}
                                </span>
                            </template>

                            <!-- OPTIONS -->
                            <template #options="{ row }">
                                <div class="flex items-center justify-end whitespace-nowrap pr-4 text-right text-sm -my-1">
                                    <Link 
                                        :href="route('admin.post.show', {post: row.id, type: row.type })"
                                        class="hover:text-indigo-900"
                                        :title="$t('options.showPost')"
                                    >
                                        <PencilSquareIcon class="h-5 w-5" aria-hidden="true" />
                                    </Link>

                                    <button 
                                        class="hover:text-indigo-900 ml-2"
                                        :title="$t('options.deletePost')"
                                        @click="confirmPostDeletion(row.id)"
                                    >
                                        <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                    </button>
                                </div>
                            </template>
                        </Table>
                    </div>
                </div>
            </div>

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
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteForm.processing }"
                        :disabled="deleteForm.processing"
                        @click="deletePost"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>
        </template>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { omitEmptyParams } from '@/helpers'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TypesTabs from '@/Pages/Admin/KnowHow/TypesTabs.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import Table from '@/Components/Table.vue'
import Input from '@/Components/Input.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import { TrashIcon, PencilSquareIcon } from '@heroicons/vue/24/solid'

const props = defineProps({
    tabsPostsData: Object,
    tabsCategoriesData: Object,
    posts: Object
})

const postsList = ref(props.posts.data)
const filterParams = ref(props.posts.params)

const { t } = useI18n()

const headings = [
    { label: t('headings.title'), value: 'title', sortable: true, sortValue: 'revoic_posts.title_' + usePage().props.locale },
    { label: t('headings.category'), value: 'category_id', sortable: true, sortValue: 'revoic_posts.category_id.revoic_post_categories.name_' + usePage().props.locale },
    { label: t('headings.image'), value: 'cover_path', sortable: false, sortValue: '' },
    { label: t('headings.createdBy'), value: 'create_user_id', sortable: true, sortValue: 'revoic_posts.create_user_id.users.name' },
    { label: t('headings.content'), value: 'content', sortable: true, sortValue: 'revoic_posts.content_' + usePage().props.locale },
    { label: t('headings.isPublished'), value: 'is_published', sortable: true, sortValue: 'revoic_posts.is_published' },
    { label: t('headings.updatedAt'), value: 'updated_at', sortable: true, sortValue: 'revoic_posts.updated_at' },
    { label: t('headings.options'), value: 'options', class: 'md:w-10' }
]

const searchPosts = async (newParams) => {
    await axios.get(route('admin.know-how.blog.posts.filter', omitEmptyParams({
        s: filterParams.value?.s,
        field: filterParams.value?.field,
        orderBy: filterParams.value?.orderBy,
        page: filterParams.value?.page,
        ...newParams
    }))).then((response) => {
        postsList.value = response.data.posts.data
        filterParams.value = response.data.posts.params
    })
}

const filterParamsPage = (page) => {
    searchPosts({ page: page })
}

const filterParamsSort = (sort) => {
    searchPosts({ field: sort.field, orderBy: sort.orderBy })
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
                searchPosts()
                cancelPostDeletion()
            }
        })
    }
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "title": "Blog posts",
        "createNewPost": "Create new Blog post",
        "headings": {
            "title": "Title",
            "category": "Category",
            "image": "Cover image",
            "createdBy": "Created by",
            "content": "Content",
            "isPublished": "Is published",
            "updatedAt": "Updated at",
            "options": "Options"
        },
        "options": {
            "showPost": "Show post",
            "deletePost": "Delete post"
        },
        "search": "Search title, contents",
        "modal": {
            "deletePost": "Delete this post",
            "deletePost_Sure": "Are you sure to delete the post?",
            "delete": "Delete",
            "cancel": "Cancel"
        },
        "yes": "Yes",
        "no": "No"
    },
    "de": {
        "title": "Blogeinträge",
        "createNewPost": "Erstellen Sie einen neuen Blogbeitrag",
        "headings": {
            "title": "Titel",
            "category": "Kategorie",
            "image": "Cover-Bild",
            "createdBy": "Erstellt von",
            "content": "Content",
            "isPublished": "Ist veröffentlicht",
            "updatedAt": "Aktualisiert am",
            "options": "Optionen"
        },
        "options": {
            "showPost": "Beitrag anzeigen",
            "deletePost": "Beitrag entfernen"
        },
        "search": "Titel, Inhalt durchsuchen",
        "modal": {
            "deletePost": "Lösche diesen Beitrag",
            "deletePost_Sure": "Möchten Sie den Beitrag wirklich löschen?",
            "delete": "Löschen",
            "cancel": "Abbrechen"
        },
        "yes": "Ja",
        "no": "Nein"
    }
}
</i18n>