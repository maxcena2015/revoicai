<template>
    <Modal
        :show="show"
        :max-width="maxWidth"
        overflow-class="overflow-none"
        :closeable="closeable"
        @close="close"
    >
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 rounded-t-lg">
            <div class="w-full">
                <div class="mt-3 text-center sm:mt-0 sm:text-left">
                    <h3 class="text-lg font-medium text-gray-900">
                        <slot name="title" />
                    </h3>

                    <div class="mt-4 mx-3 text-sm text-gray-600">
                        <slot name="content" />
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-start items-start flex-row px-6 py-4 bg-gray-100 text-right rounded-b-lg">
            <slot name="footer" />
        </div>
    </Modal>
</template>

<script setup>
import Modal from './Modal.vue'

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