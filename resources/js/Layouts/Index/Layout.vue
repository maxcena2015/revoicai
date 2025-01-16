<template>
    <Head :title="title" />

    <Impersonating />

    <AlertContainer />
    
    <div class="min-h-screen flex flex-col bg-dots-darker bg-center bg-gray-100 -ml-4">
        <Header />
        <div class="flex-grow flex flex-col">
            <slot name="main" />
        </div>

        <Footer />
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import Header from '@/Layouts/Index/Header.vue'
import Footer from '@/Layouts/Index/Footer.vue'
import AlertContainer from '@/Components/AlertContainer.vue'
import Impersonating from '@/Layouts/AppImpersonating.vue'

defineProps({
    title: String
})

</script>

