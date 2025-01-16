<template>
    <div class="text-main xl:-ml-4">
        <Head :title="title" />

        <Banner />

        <Impersonating />

        <Notice
            v-if="$page.props.auth"
            :show="!isEnoughTeamCredits"
            :message="$t('notEnoughCredistMessageNotice')"
        />

        <AlertContainer />

        <div class="min-h-screen flex flex-col bg-gray-100">
            <AppNavigationMenu />

            <!-- Page Heading -->
            <header v-if="$slots.header" class="bg-white shadow">
                <div class="w-full max-w-7xl mx-auto px-4 py-3">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-grow flex flex-col">
                <div class="w-full max-w-7xl mx-auto px-4 pb-6">
                    <slot name="tabs" />
                    <slot name="pageNotice" />
                    <h2 class="mt-6 font-semibold text-xl text-gray-800 leading-tight">
                        <slot name="pageTitle" />
                    </h2>
                    <slot name="pageTitleDescription" />
                    <div class="mt-6">
                        <slot name="content" />
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useCredits } from '@/Composables'
import Banner from '@/Components/Banner.vue'
import AlertContainer from '@/Components/AlertContainer.vue'
import AppNavigationMenu from '@/Layouts/AppNavigationMenu.vue'
import Notice from '@/Components/Notice.vue'
import Impersonating from '@/Layouts/AppImpersonating.vue'

defineProps({
    title: String
})

useI18n()

const { isEnoughTeamCredits } = useCredits()
</script>

<i18n lang="json">
{
    "en": {
        "notEnoughCredistMessageNotice": "Your team has no credits."
    },
    "de": {
        "notEnoughCredistMessageNotice": "Ihr Team hat keine Credits."
    }
}
</i18n>
