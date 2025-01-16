<template>
    <Dropdown width="auto" class="px-0 py-0 rounded-md cursor-pointer">
        <template #trigger>
            <div class="flex items-center space-x-2 text-base font-medium text-white hover:text-gray-100">
                <img class="object-cover w-6 h-6 " :src="currentLanguage.image_url" :alt="currentLanguage.locale">
            </div>
        </template>
        <template #content>
            <Link
                v-for="language in otherLanguages" 
                :key="language.locale" 
                :href="langRoute(language.locale)"
                class="block px-3 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out"
                @click.prevent="changeLocale(language.locale)" 
            >
                <div class="flex items-center space-x-2">
                    <img class="object-cover w-5 h-5" :src="language.image_url" :alt="language.locale">
                    <div class="pr-5">
                        {{ language.name }}
                    </div>
                </div>
            </Link>
        </template>
    </Dropdown>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link, usePage } from '@inertiajs/vue3'
import Dropdown from '@/Components/Dropdown.vue'
import en from '@/../img/en.png'
import de from '@/../img/de.png'

const i18n = useI18n()

const { t } = useI18n()

const languages = [
    { 'locale': window.LOCALE_EN, 'name': t('english'), 'image_url': en },
    { 'locale': window.LOCALE_DE, 'name': t('german'), 'image_url': de }
]

const currentLanguage = computed(() => {
    return languages.find((item) => item.locale == usePage().props.locale)
})

const otherLanguages = computed(() => {
    return languages.filter((item) => item.locale != usePage().props.locale)
})

function langRoute(locale) {
    if (usePage().props.auth.user) {
        return route('profile.language.update', locale)
    } else {
        return route('lang.update', locale)
    }
}

function changeLocale(locale){
    i18n.locale.value = locale
}
</script>

<i18n lang="json">
{
    "en": {
        "language": "Language",
        "english": "English",
        "german": "German"
    },
    "de": {
        "language": "Sprache",
        "english": "Englisch",
        "german": "Deutsch"
    }
}
</i18n>