<template>
    <AppLayout :title="$stringFormat(postTitle)">
        <template #pageTitle>
            {{ $t(post.type) }}
        </template>

        <template #content>
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 lg:col-span-3 sm:col-span-4">
                    <SidebarCategories :categories="categories" :active-category="post.category" :type-category="post.type" />
                </div>

                <div class="col-span-6 lg:col-span-9 sm:col-span-8">
                    <div>
                        <dl class="grid grid-cols-4 gap-4 sm:grid-cols-4">
                            <div class="col-span-9 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3">
                                <dt class="truncate text-sm font-medium text-gray-500">
                                    {{ $t('postTitle') }}
                                </dt>
                                <dd class="mt-1 text-sm tracking-tight text-gray-900">
                                    {{ $stringFormat(postTitle) }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div v-if="post.cover_url" class="flex mt-4 justify-center">
                        <div class="bg-white p-3 border-r border-gray-200 rounded-md shadow">
                            <div class="flex-inline w-auto">
                                <div class="justify-center items-center h-full w-auto border-gray-300 border flex-inline rounded-md overflow-hidden">
                                    <img 
                                        :src="post.cover_url" :alt="post.title"
                                        class="h-72 max-w-full w-auto object-cover"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 bg-white p-3 border-r border-gray-200 rounded-md">
                        <div v-html="$stringFormat(props.post?.content)" />
                    </div>
                </div>
            </div>
        </template>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import SidebarCategories from '@/Pages/App/KnowHow/SidebarCategories.vue'

const props = defineProps({
    categories: Object,
    post: Object
})

const postTitle = computed(() => {
    return props.post?.title ?? null
} )

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "knowledge": "Knowledge",
        "postTitle": "Title",
        "createdBy": "Created by",
        "postCreatedAt": "Created at",
        "posts": "Posts",
        "noPosts": "No posts"
    },
    "de": {
        "knowledge": "Knowledge",
        "postTitle": "Titel",
        "createdBy": "Erstellt von",
        "postCreatedAt": "Erstellt am",
        "posts": "Posts",
        "noPosts": "Keine Posts"
    }
}
</i18n>