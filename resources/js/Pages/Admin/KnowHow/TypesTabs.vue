<template>
    <div>
        <template v-if="catecoriesTypesTabs && catecoriesTypesTabs.length > 0">
            <dl class="my-5 grid grid-cols-2 gap-4 sm:grid-cols-6">
                <template
                    v-for="postTypeTab in catecoriesTypesTabs"
                    :key="postTypeTab.type"
                >
                    <div
                        class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3 border-b-4"
                        :class="postTypeTab.active || route().current('admin.category.*', postTypeTab.type) ? 'border-indigo-400' : 'border-white'"
                    >
                        <dt class="truncate text-sm font-medium text-gray-500">
                            <div class="flex justify-between italic">
                                <span class="inline-flex">
                                    {{ $t('categories') }}:
                                </span>
                                <span class="inline-flex items-center text-black">
                                    {{ postTypeTab.count }}
                                    <Squares2X2Icon class="ml-1.5 -mt-1 inline h-5 w-5" aria-hidden="true" />
                                </span>
                            </div>
                        </dt>

                        <dd class="mt-1.5 text-sm tracking-tight text-gray-900">
                            <div class="flex justify-between">
                                <span 
                                    v-if="postTypeTab.active"
                                    class="text-indigo-600"
                                >
                                    {{ $t('types.' + postTypeTab.type + '.name') }}
                                </span>

                                <Link 
                                    v-else
                                    :href="route('admin.know-how.' + postTypeTab.type + '.categories.index')"
                                    :title="$t('types.' + postTypeTab.type + '.name')"
                                    :active="postTypeTab.active"
                                    class="hover:text-indigo-600 hover:underline"
                                    :class="postTypeTab.active ? 'text-indigo-600' : ''"
                                >
                                    {{ $t('types.' + postTypeTab.type + '.name') }}
                                </Link>

                                <Link 
                                    :href="route('admin.category.add', postTypeTab.type)"
                                    :title="$t('types.' + postTypeTab.type + '.categoryCreate')"
                                    class="hover:text-indigo-600 hover:underline"
                                >
                                    <SquaresPlusIcon class="ml-1.5 -mt-1 inline h-5 w-5" aria-hidden="true" />
                                </Link>
                            </div>
                        </dd>
                    </div>
                </template>
            </dl>
        </template>

        <template v-else>
            <div class="flex justify-center items-center">
                {{ $t('noCategoryTypes') }}
            </div>
        </template>

        <template v-if="postsTypesTabs && postsTypesTabs.length > 0">
            <dl class="my-5 grid grid-cols-2 gap-4 sm:grid-cols-6">
                <template
                    v-for="postTypeTab in postsTypesTabs"
                    :key="postTypeTab.type"
                >
                    <div
                        class="col-span-1 overflow-hidden rounded-md bg-white p-3 shadow sm:p-3 border-b-4"
                        :class="postTypeTab.active || route().current('admin.post.*', postTypeTab.type) ? 'border-indigo-400' : 'border-white'"
                    >
                        <dt class="truncate text-sm font-medium text-gray-500">
                            <div class="flex justify-between italic">
                                <span class="inline-flex">
                                    {{ $t('posts') }}:
                                </span>
                                <span class="inline-flex items-center text-black">
                                    {{ postTypeTab.count }}
                                    <NewspaperIcon class="ml-1.5 -mt-1 inline h-5 w-5" aria-hidden="true" />
                                </span>
                            </div>
                        </dt>

                        <dd class="mt-1.5 text-sm tracking-tight text-gray-900">
                            <div class="flex justify-between">
                                <span 
                                    v-if="postTypeTab.active"
                                    class="text-indigo-600"
                                >
                                    {{ $t('types.' + postTypeTab.type + '.name') }}
                                </span>

                                <Link 
                                    v-else
                                    :href="route('admin.know-how.' + postTypeTab.type + '.posts.index')"
                                    :title="$t('types.' + postTypeTab.type + '.name')"
                                    :active="postTypeTab.active"
                                    class="hover:text-indigo-600 hover:underline"
                                    :class="postTypeTab.active ? 'text-indigo-600' : ''"
                                >
                                    {{ $t('types.' + postTypeTab.type + '.name') }}
                                </Link>

                                <Link 
                                    :href="route('admin.post.add', postTypeTab.type)"
                                    :title="$t('types.' + postTypeTab.type + '.postCreate')"
                                    class="hover:text-indigo-600 hover:underline"
                                >
                                    <DocumentPlusIcon class="ml-1.5 -mt-1 inline h-5 w-5" aria-hidden="true" />
                                </Link>
                            </div>
                        </dd>
                    </div>
                </template>
            </dl>
        </template>

        <template v-else>
            <div class="flex justify-center items-center">
                {{ $t('noPostsTypes') }}
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link } from '@inertiajs/vue3'
import { NewspaperIcon, Squares2X2Icon, SquaresPlusIcon, DocumentPlusIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    tabsPostsData: Object,
    tabsCategoriesData: Object
})

const postsTypesTabs = computed(() => {
    return props.tabsPostsData?.map((tab) => (
        {
            count: tab.items,
            type: tab.type,
            active: route().current('admin.know-how.' + tab.type + '.posts.index')
        }
    )) ?? []
})

const catecoriesTypesTabs = computed(() => {
    return props.tabsCategoriesData?.map((tab) => (
        {
            count: tab.items,
            type: tab.type,
            active: route().current('admin.know-how.' + tab.type + '.categories.index')
        }
    )) ?? []
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "posts": "Posts",
        "noPostsTypes": "No posts",
        "categories": "Categories",
        "noCategoryTypes": "No category",        
        "types": {
            "blog": {
                "name": "Blog",
                "postCreate": "Create new Blog post",
                "categoryCreate": "Create new Blog category"                
            },
            "knowledge": {
                "name": "Knowledge",
                "postCreate": "Create new Knowledge post",
                "categoryCreate": "Create new Knowledge category"
            }
        }
    },
    "de": {
        "posts": "Posts",
        "noPostsTypes": "Keine Posts",
        "categories": "Kategorien",
        "noCategoryTypes": "Keine Kategorie",        
        "types": {
            "blog": {
                "name": "Blog",
                "postCreate": "Erstellen Sie einen neuen Blogbeitrag",
                "categoryCreate": "Erstellen Sie eine neue Blog-Kategorie"
            },
            "knowledge": {
                "name": "Knowledge",
                "postCreate": "Erstellen Sie einen neuen Knowledge-Beitrag",
                "categoryCreate": "Erstellen Sie eine neue Wissenskategorie"
            }
        }
    }
}
</i18n>
