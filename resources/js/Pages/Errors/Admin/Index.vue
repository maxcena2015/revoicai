<template>
    <AdminLayout :title="title">
        <template #content>
            <Error :status="status" :title="title" :message="message" />
        </template>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Error from '@/Components/Error.vue'

defineProps({
    status: Number,
    title: String,
    message: String
})

</script>