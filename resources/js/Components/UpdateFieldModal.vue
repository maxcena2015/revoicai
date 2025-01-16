<template>
    <Modal
        :show="show"
        :max-width="maxWidth"
        :closeable="closeable"
        @close="close"
    >
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="grid grid-cols-10 gap-1 items-start">
                <div class="col-span-1 mx-auto shrink-0 flex items-start justify-center h-10 w-10 sm:mx-0 sm:h-10 sm:w-10">
                    <PencilSquareIcon class="h-6 w-6 inline-flex" aria-hidden="true" />
                </div>

                <div class="col-span-9 text-center sm:text-left">
                    <h3 class="text-lg font-medium text-gray-900">
                        <slot name="name" />
                    </h3>

                    <div class="mt-4 text-sm text-gray-600">
                        <slot name="value" />
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-right">
            <slot name="footer" />
        </div>
    </Modal>
</template>
<script setup>
import Modal from './Modal.vue'
import { PencilSquareIcon } from '@heroicons/vue/24/outline'

const emit = defineEmits(['close'])

defineProps({
    show: {
        type: Boolean,
        default: false
    },
    maxWidth: {
        type: String,
        default: '2xl'
    },
    closeable: {
        type: Boolean,
        default: true
    }
})

const close = () => {
    emit('close')
}
</script>