<template>
    <AppLayout :title="$t(type)">
        <template #pageTitle>
            {{ $t(type) }}
        </template>

        <template #content>
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 lg:col-span-3 sm:col-span-4">
                    <SidebarCategories :categories="categories" :active-category="category" :type-category="type" />
                </div>

                <div class="col-span-6 lg:col-span-9 sm:col-span-8">
                    <div class="flex grow flex-col gap-y-5 overflow-y-auto">
                        <div class="bg-white p-4 border-r border-gray-200 rounded-md">
                            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                                <template v-if="category?.icon ?? false">
                                    <component :is="heroIconsList[category.icon]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                                </template>
                                {{ $stringFormat(category?.name) }}
                            </h2>
                        </div>

                        <template v-if="posts?.length > 0 ?? false">
                            <div 
                                v-for="post in posts"
                                :key="post.id"
                                class="bg-white p-4 border-r border-gray-200 rounded-md"
                            >
                                <h3 class="text-lg font-medium">
                                    {{ $stringFormat(post?.title) }}
                                </h3>

                                <div
                                    class="mt-4"
                                    v-html="getContentPost(post)"
                                />
                            </div>
                        </template>

                        <template v-else>
                            <div class="bg-white p-4 border-r border-gray-200 rounded-md">
                                {{ $t('noPosts') }}
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </AppLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import SidebarCategories from '@/Pages/App/KnowHow/SidebarCategories.vue'
import * as heroIconsList from '@heroicons/vue/24/outline'

defineProps({
    type: String,
    category: Object||null,
    categories: Object,
    posts: Object
})

const getContentPost = (post) => {
    const contentPost = post?.content ?? null
    return contentPost
        ? _.truncate(
            contentPost.replace(/<\/?[^>]+(>|$)/g, ''),
            {
                'length': window.POST_SHORT_CONTENT_LENDTH
            })
        : null
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "knowledge": "Knowledge",
        "blog": "Blog",
        "noPosts": "No posts"
    },
    "de": {
        "knowledge": "Knowledge",
        "blog": "Blog",
        "noPosts": "Keine Posts"
    }
}
</i18n>