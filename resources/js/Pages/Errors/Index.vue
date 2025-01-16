<template>
    <Error :status="status" :title="title" :message="message" />
</template>

<script setup>
import Error from '@/Components/Error.vue'

defineProps({
    status: Number,
    title: String,
    message: String
})

</script>