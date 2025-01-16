<template>
    <div class="flex flex-col justify-center items-center">
        <h1 class="text-2xl mt-8 mb-4">
            {{ title }}
        </h1>

        <div>
            {{ message }}
        </div>
    </div>
</template>

<script setup>
defineProps({
    status: Number,
    title: String,
    message: String
})

</script>