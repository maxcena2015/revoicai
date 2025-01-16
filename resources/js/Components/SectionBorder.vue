<template>
    <div class="hidden sm:block">
        <div :class="classes">
            <div class="border-t border-gray-200" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    classes: {
        type: String,
        default: 'py-8'
    }
})
</script>