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
                    <div class="bg-white p-4 border-r border-gray-200 rounded-md">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            <template v-if="category?.icon ?? false">
                                <component :is="heroIconsList[category.icon]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                            </template>
                            {{ $stringFormat(category?.name) }} {{ posts?.length > 0 ?? false ? $t('posts') : $t('noPosts') }}
                        </h2>
                    </div>

                    <template v-if="posts && posts.length > 0">
                        <ul role="list" class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            <li 
                                v-for="post in posts"
                                :key="post.id"
                                class="col-span-1 divide-y divide-gray-200 rounded-lg bg-white shadow"
                            >
                                <div class="flex w-full h-44 p-3">
                                    <div class="flex justify-center items-center h-full w-full border-gray-300 border flex-inline rounded-md overflow-hidden">
                                        <template v-if="post.cover_url">
                                            <Link :href="route('know-how.post.index', { type: post.type, post: post.id })">
                                                <img :src="post.cover_url" :alt="post.title" class="h-full w-auto object-cover">
                                            </Link>
                                        </template>

                                        <template v-else>
                                            <PhotoIcon class="h-24 w-24 inline-flex stroke-1" aria-hidden="true" />
                                        </template>
                                    </div>
                                </div>

                                <div class="flex w-full px-3 py-1 overflow-hidden">
                                    <Link 
                                        class="flex w-full text-lg font-medium text-gray-900 underline hover:no-underline"
                                        :href="route('know-how.post.index', {type: post.type, post: post.id})"
                                    >
                                        {{ $stringFormat(post?.title) }}
                                    </Link>
                                </div>

                                <div class="flex w-full p-3 text-xs h-24 overflow-hidden">
                                    <div
                                        v-html="$stringFormat(getContentPost(post))"
                                    />
                                </div>

                                <div>
                                    <div class="-mt-px flex divide-x divide-gray-200">
                                        <div class="flex w-14 flex-none p-2">
                                            <template v-if="$page.props.jetstream.managesProfilePhotos && (post?.created_user?.profile_photo_url ?? false)">
                                                <img :src="post.created_user.profile_photo_url" :alt="$stringFormat(post.created_user?.name)" class="h-9 w-9 flex-shrink-0 border-gray-700 border-2 w-auto object-cover rounded-full overflow-hidden">
                                            </template>

                                            <template v-else>
                                                <UserCircleIcon class="h-12 w-12 -m-1 text-gray-700 inline-flex stroke-1" aria-hidden="true" />
                                            </template>
                                        </div>

                                        <div class="-ml-px flex w-0 flex-auto">
                                            <div class="w-full p-2 grid grid-rows-2 gap-1 text-sm leading-4 overflow-hidden">
                                                <div class="flex-inline text-left">
                                                    {{ $stringFormat(post.created_user?.name) }}
                                                </div>

                                                <div class="flex-inline text-right text-xs">
                                                    {{ $dateLongFormat(post.created_at) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </template>
                </div>
            </div>
        </template>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import AppLayout from '@/Layouts/AppLayout.vue'
import SidebarCategories from '@/Pages/App/KnowHow/SidebarCategories.vue'
import { PhotoIcon, UserCircleIcon } from '@heroicons/vue/24/outline'

defineProps({
    type: String,
    category: Object || null,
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
        :  null
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "knowledge": "Knowledge",
        "blog": "Blog",
        "posts":  "Posts",
        "noPosts":  "No posts"
    },
    "de": {
        "knowledge": "Knowledge",
        "blog": "Blog",
        "posts": "Posts",
        "noPosts": "Keine Posts"
    }
}
</i18n>