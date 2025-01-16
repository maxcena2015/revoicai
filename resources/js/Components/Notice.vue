<template>
    <div v-if="show" :class="classes">
        <div class="max-w-7xl mx-auto py-2 px-3">
            <div class="flex items-center justify-between flex-wrap">
                <div class="w-0 flex-1 flex items-center min-w-0">
                    <span class="flex p-2 rounded-lg bg-white opacity-40 text-orange-500">
                        <ExclamationTriangleIcon class="h-7 w-7" aria-hidden="true" />
                    </span>

                    <p class="ml-3 italic font-medium text-sm text-gray-800">
                        {{ message }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline'

defineProps({
    show: Boolean,
    message: {
        type: String,
        default: () => 'A message will be displayed here.'
    },
    classes: {
        type: String,
        default: 'bg-notice'
    }
})

</script>
