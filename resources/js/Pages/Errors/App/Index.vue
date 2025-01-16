<template>
    <AppLayout :title="title">
        <template #content>
            <Error :status="status" :title="title" :message="message" />
        </template>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import Error from '@/Components/Error.vue'

defineProps({
    status: Number,
    title: String,
    message: String
})

</script>