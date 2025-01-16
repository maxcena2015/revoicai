<template>
    <header class="absolute inset-x-0 z-50 top-50">
        <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1" :class="route().current('index') ? 'text-white' : 'text-gray-700'">
                <span>
                    <AppLogo class="inline-flex w-auto h-6" />
                    <span class="inline-flex h-6 ml-2 align-middle">{{ $stringFormat($page.props?.config?.app_name) }}</span>
                </span>
            </div>

            <div class="flex lg:hidden">
                <button
                    type="button"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-400"
                    @click="mobileMenuOpen = true"
                >
                    <span class="sr-only">Open main menu</span>
                    <Bars3Icon class="w-6 h-6" aria-hidden="true" />
                </button>
            </div>

            <div class="hidden lg:flex lg:flex-1 lg:justify-end" :class="route().current('index')? 'text-white': 'text-gray-700'">
                <Link v-if="$page.props.auth.user" :href="route('jobs.index')">
                    {{ $t('home') }}
                </Link>

                <template v-else>
                    <Link :href="route('login')" class="text-sm font-semibold leading-6 hover:text-indigo-500">
                        {{ $t('logIn') }}
                    </Link>
                    <span class="mx-3">|</span>
                    <Link v-if="route().has('register')" :href="route('register')" class="text-sm font-semibold leading-6 hover:text-gray-400">
                        {{ $t('register') }}
                    </Link>
                </template>

                <div class="inline-block ml-6">
                    <LangSwitcher />
                </div>
            </div>
        </nav>

        <Dialog
            as="div"
            class="lg:hidden"
            :open="mobileMenuOpen"
            @close="mobileMenuOpen = false"
        >
            <div class="fixed inset-0 z-50" />

            <DialogPanel
                class="fixed inset-y-0 right-0 z-50 w-full px-6 py-6 overflow-y-auto bg-gray-900 sm:max-w-sm sm:ring-1 sm:ring-white/10"
            >
                <div class="flex items-center justify-between">
                    <div class="inline-block ml-3">
                        <LangSwitcher />
                    </div>

                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-400" @click="mobileMenuOpen = false">
                        <span class="sr-only">
                            Close menu
                        </span>
                        <XMarkIcon class="w-6 h-6" aria-hidden="true" />
                    </button>
                </div>

                <div class="flow-root mt-6">
                    <div class="-my-6 divide-y divide-gray-500/25">
                        <!--div class="py-6 space-y-2">
                            <a
                                v-for="item in navigation"
                                :key="item.name"
                                :href="item.href"
                                class="block px-3 py-2 -mx-3 text-base font-semibold leading-7 text-white rounded-lg hover:bg-gray-800"
                            >
                                {{ item.name }}
                            </a>
                        </div-->

                        <div class="py-6 text-white hover:text-gray-400">
                            <Link v-if="$page.props.auth.user" :href="route('jobs.index')">
                                {{ $t('home') }}
                            </Link>

                            <template v-else>
                                <Link :href="route('login')" class="text-sm font-semibold leading-6 text-white">
                                    {{ $t('logIn') }}
                                </Link>

                                <Link v-if="route().has('register')" :href="route('register')" class="ml-2 text-sm font-semibold leading-6 text-white hover:text-gray-400">
                                    {{ $t('register') }}
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>
            </DialogPanel>
        </Dialog>
    </header>
</template>

<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { Dialog, DialogPanel } from '@headlessui/vue'
import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'
import LangSwitcher from '@/Components/LangSwitcher.vue'
import AppLogo from '@/Components/AppLogo.vue'

/*
const navigation = [
    { name: 'Product', href: '#' },
    { name: 'Features', href: '#' },
    { name: 'Marketplace', href: '#' },
    { name: 'Company', href: '#' }
]
*/

const mobileMenuOpen = ref(false)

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
        "logIn": "Einloggen",
        "register": "Registrieren"
    }
}
</i18n>
