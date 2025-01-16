<template>
    <AdminLayout :title="$t('posts')">
        <template #content>
            <TypesTabs :tabs-posts-data="tabsPostsData" :tabs-categories-data="tabsCategoriesData" />
        </template>
    </AdminLayout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TypesTabs from '@/Pages/Admin/KnowHow/TypesTabs.vue'

defineProps({
    tabsPostsData: Object,
    tabsCategoriesData: Object
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "posts": "Posts"
    },
    "de": {
        "posts": "Listings"
    }
}
</i18n>