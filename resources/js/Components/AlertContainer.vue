<template>
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-xl pt-2 sm:pt-5" style="z-index: 100;">
        <div class="px-2 sm:px-2 lg:px-2">
            <!-- Success message from session -->
            <transition
                enter-active-class="transition duration-300 ease-in-out transform"
                enter-from-class="-translate-y-full"
                enter-to-class="translate-y-0"
                leave-active-class="transition-opacity duration-300 ease-linear"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <Alert v-if="successMessage" :message="successMessage" @dismiss-click="closeSuccess" />
            </transition>

            <!-- Error message from session -->
            <template v-for="(message, index) in errorMessages" :key="message.id">
                <transition
                    enter-active-class="transition duration-300 ease-in-out transform"
                    enter-from-class="-translate-y-full"
                    enter-to-class="translate-y-0"
                    leave-active-class="transition-opacity duration-300 ease-linear"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <Alert :message="message" @dismiss-click="closeError(index)" />
                </transition>
            </template>

            <!-- Validation messages -->
            <template v-for="message in firstValidationMessages" :key="message.id">
                <transition
                    enter-active-class="transition duration-300 ease-in-out transform"
                    enter-from-class="-translate-y-full"
                    enter-to-class="translate-y-0"
                    leave-active-class="transition-opacity duration-300 ease-linear"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <Alert :message="message" @dismiss-click="closeValidation(message.form, message.id)" />
                </transition>
            </template>

            <!-- Custom message -->
            <template v-for="message in lastMessages" :key="message.id">
                <transition
                    enter-active-class="transition duration-300 ease-in-out transform"
                    enter-from-class="-translate-y-full"
                    enter-to-class="translate-y-0"
                    leave-active-class="transition-opacity duration-300 ease-linear"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <Alert :message="message" @dismiss-click="close($event)" />
                </transition>
            </template>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Alert from '@/Components/AlertBox.vue'

let next_id = 0
const messages = ref([])

const successMessage = computed(() => {
    let success = usePage().props.jetstream.flash?.success
    return success ? {
        variant: 'success',
        content: success,
        timeout: usePage().props.jetstream.flash?.timeout
    } : null
})

const errorMessages = computed(() => {
    let error = usePage().props.jetstream?.flash?.error
    if (!error) return null

    let errors = Array.isArray(error) ? error : [ error ]
    return errors.map(error => ({
        variant: 'error',
        content: error,
        timeout: usePage().props.jetstream.flash?.timeout
    }))
})

const validationMessages = computed(() => {
    let forms = Object.entries(usePage().props.errorBags).map((form) => {
        return Object.entries(form[1]).map((field) => {
            return {
                variant: 'error',
                content: field[1][0],
                form: form[0],
                id: field[0],
                timeout: 5000
            }
        })
    })

    return forms ? forms[0] : []
})

const firstValidationMessages = computed(() => validationMessages.value?.slice(0, 3))

const lastMessages = computed(() => messages.value?.slice(-3))

onMounted(() => Emitter.on('alert', push))

onUnmounted(() => Emitter.off('alert', push))

function push (message) {
    messages.value.unshift({
        'id': next_id++,
        ...(typeof message === 'object' ? message : { content : message })
    })
}

function close (id) {
    const index = messages.value.findIndex((item) => item.id == id)
    if (index != -1) {
        messages.value.splice(index, 1)
    }
}

function closeSuccess () {
    usePage().props.jetstream.flash.success =  null
}

function closeError (index) {
    if (index && Array.isArray(usePage().props.jetstream.flash.error)) {
        usePage().props.jetstream.flash.error.splice(index, 1)
    } else {
        usePage().props.jetstream.flash.error = null
    }
}

function closeValidation (form, id) {
    delete usePage().props.errorBags[form][id]
}
</script>