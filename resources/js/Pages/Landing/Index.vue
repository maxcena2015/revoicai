<template>
    <Layout :title="title">
        <template #main>
            <Hero />

            <!-- <LogoClouds /> -->

            <Content />

            <FreeListing 
                v-if="!$page.props.auth.user"
                :job-output-langs="freeListing?.jobOutputLangs ?? []"
            />

            <Testimonials />

            <Pricing />

            <FAQ />

            <!-- <LogoClouds /> -->
        </template>
    </Layout>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import Layout from '@/Layouts/Index/Layout.vue'
import Hero from '@/Pages/Landing/Sections/Hero.vue'
//import LogoClouds from '@/Pages/Landing/Sections/LogoClouds.vue'
import Content from '@/Pages/Landing/Sections/Content.vue'
import Testimonials from '@/Pages/Landing/Sections/Testimonials.vue'
import Pricing from '@/Pages/Landing/Sections/Pricing.vue'
import FAQ from '@/Pages/Landing/Sections/FAQ.vue'
import FreeListing from '@/Pages/Landing/Sections/FreeListing.vue'

defineProps({
    title: String,
    freeListing: Object || null
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "home": "Home",
        "logIn": "Log in",
        "register": "Register"
    },
    "de": {
        "home": "Start",
        "logIn": "Anmelden",
        "register": "Registrieren"
    }
}
</i18n>