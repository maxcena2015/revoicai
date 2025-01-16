<template>
    <div class="flex flex-wrap items-start justify-between w-full px-4 py-2 bg-indigo-600 border rounded-md shadow-md">
        <div class="flex items-start flex-1 w-0">
            <span class="flex p-2 bg-indigo-800 rounded-lg">
                <svg v-if="computedMessage.variant=='success'" class="w-5 h-5 text-white" x-description="Heroicon name: solid/check-circle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                <svg v-else-if="computedMessage.variant=='warning'" class="w-5 h-5 text-white" x-description="Heroicon name: solid/exclamation" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <svg v-else-if="computedMessage.variant=='error'" class="w-5 h-5 text-white" x-description="Heroicon name: solid/x-circle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                <svg v-else-if="computedMessage.variant=='info'" class="w-5 h-5 text-white" x-description="Heroicon name: solid/information-circle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
            </span>

            <div class="ml-3 mt-1.5 font-medium text-white">
                {{ computedMessage.content }}
                <div v-if="computedMessage.url" class="mt-2">
                    <Link
                        :href="computedMessage.url"
                        class="flex items-center justify-center px-4 py-2 text-sm font-medium text-indigo-600 bg-white border border-transparent rounded-md shadow-sm hover:bg-indigo-50"
                    >
                        {{ computedMessage.details }}
                    </Link>
                </div>
            </div>
        </div>

        <div class="flex-shrink-0 order-2 sm:order-3 sm:ml-3 mt-1.5">
            <button
                type="button"
                class="flex -mr-1 font-semibold rounded-md focus:outline-none sm:-mr-2"
                :class="{
                    'text-white hover:text-green-500': computedMessage.variant=='success',
                    'text-yellow-400 hover:text-yellow-500': computedMessage.variant=='warning',
                    'text-red-400 hover:text-red-500': computedMessage.variant=='error',
                    'text-white hover:text-blue-500': computedMessage.variant=='info',
                }"
                @click="$emit('dismiss-click', computedMessage.id)"
            >
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, reactive, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    message: {
        type: Object
    }
})

const emit = defineEmits(['dismiss-click'])

const defaultTitle = computed(() => {
    if (props.message.variant == 'success') {
        return 'Success'
    } else if (props.message.variant == 'warning') {
        return 'Warning'
    } else if (props.message.variant == 'error') {
        return 'Error'
    } else if (props.message.variant == 'info') {
        return 'Info'
    } else {
        return 'Info'
    }
})

const defaultMessage = reactive({
    variant: 'info',
    title: defaultTitle.value,
    content: '',
    url: null,
    details: 'Details',
    timeout: 5000
})

const computedMessage = computed(() => {
    const trimedMessage = _(props.message).omitBy(_.isUndefined).value()
    return { ...defaultMessage, ...trimedMessage }
})

onMounted(() => {
    setTimeout(() => emit('dismiss-click', computedMessage.value.id), computedMessage.value.timeout)
})
</script>