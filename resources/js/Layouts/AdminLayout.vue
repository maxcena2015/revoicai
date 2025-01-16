<template>
    <AppLayout :title="title">
        <template #tabs>
            <AdminNavigationTabs />
        </template>

        <template #pageTitle>
            <slot name="pageTitle" />
        </template>


        <template #pageTitleDescription>
            <slot name="pageTitleDescription" />
        </template>

        <template #content>
            <slot name="content" />
        </template>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import AdminNavigationTabs from '@/Layouts/AdminNavigationTabs.vue'

defineProps({
    title: String
})
</script>
