<template>
    <footer class="bg-white" aria-labelledby="footer-heading">
        <h2 id="footer-heading" class="sr-only">
            {{ $t('footer') }}
        </h2>

        <div class="px-6 pt-4 pb-4 mx-auto max-w-7xl sm:pt-6 lg:px-8 lg:pt-8">
            <div class="xl:grid xl:grid-cols-3 xl:gap-8">
                <div class="space-y-8">
                    <span class="text-sm leading-6 text-gray-700">
                        <AppLogo class="inline-flex w-auto h-6" />
                        <span class="inline-flex h-6 ml-2 align-middle">{{ $stringFormat($page.props?.config?.app_name) }}</span>
                    </span>                    

                    <p class="text-sm leading-6 text-gray-600">
                        {{ $t('text', { appName: $stringFormat($page.props?.config?.app_name) }) }}
                    </p>

                    <div class="flex space-x-6">
                        <a 
                            v-for="item in navigation.social"
                            :key="item.name"
                            :href="item.href"
                            class="text-gray-400 hover:text-gray-500"
                        >
                            <span class="sr-only">
                                {{ item.name }}
                            </span>

                            <component :is="item.icon" class="w-6 h-6" aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 mt-16 xl:col-span-2 xl:mt-0">
                    <div class="md:grid md:grid-cols-2 md:gap-8">
                        <div>
                            <h3 class="text-sm font-semibold leading-6 text-gray-900">
                                {{ $t('solutions') }}
                            </h3>

                            <ul role="list" class="mt-6 space-y-4">
                                <li
                                    v-for="item in navigation.solutions"
                                    :key="item.name"
                                >
                                    <a :href="item.href" class="text-sm leading-6 text-gray-600 hover:text-gray-900">
                                        {{ item.name }}
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-10 md:mt-0">
                            <h3 class="text-sm font-semibold leading-6 text-gray-900">
                                {{ $t('support') }}
                            </h3>

                            <ul role="list" class="mt-6 space-y-4">
                                <li
                                    v-for="item in navigation.support"
                                    :key="item.name"
                                >
                                    <a :href="item.href" class="text-sm leading-6 text-gray-600 hover:text-gray-900">
                                        {{ item.name }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="md:grid md:grid-cols-2 md:gap-8">
                        <div>
                            <h3 class="text-sm font-semibold leading-6 text-gray-900">
                                {{ $t('company') }}
                            </h3>

                            <ul role="list" class="mt-6 space-y-4">
                                <li
                                    v-for="item in navigation.company"
                                    :key="item.name"
                                >
                                    <a :href="item.href" class="text-sm leading-6 text-gray-600 hover:text-gray-900">
                                        {{ item.name }}
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-10 md:mt-0">
                            <h3 class="text-sm font-semibold leading-6 text-gray-900">
                                {{ $t('legal') }}
                            </h3>

                            <ul role="list" class="mt-6 space-y-4">
                                <li
                                    v-for="item in navigation.legal"
                                    :key="item.name"
                                >
                                    <a :href="item.href" class="text-sm leading-6 text-gray-600 hover:text-gray-900">
                                        {{ item.name }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-6 border-t border-gray-900/10 sm:mt-8 lg:mt-10">
                <p class="text-xs leading-5 text-gray-500">
                    &copy; {{ currentYear }} {{ $t('copyright') }}
                </p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { defineComponent, h } from 'vue'
import AppLogo from '@/Components/AppLogo.vue'

const { t } = useI18n()

const currentYear = (new Date()).getFullYear()

const navigation = {
    solutions: [
        { name: t('navigation.solutions.strategy'), href: 'https://www.revoic.com/consulting/strategy' },
        { name: t('navigation.solutions.accountManagement'), href: 'https://www.revoic.com/account-management/amazon-account-management' },
        { name: t('navigation.solutions.amazonAdvertising'), href: 'https://www.revoic.com/account-management/amazon-advertising' },
        { name: t('navigation.solutions.seminars'), href: 'https://www.revoic.com/seminars/attendance' }
    ],
    support: [
        { name: t('navigation.support.documentation'), href: 'https://mica-crustacean-b04.notion.site/Revoic-AI-GER-d697a1fba97d4e12b86b1de43b3509cc' }
    ],
    company: [
        { name: t('navigation.company.about'), href: 'https://www.revoic.com/' },
        { name: t('navigation.company.blog'), href: 'https://www.revoic.com/blog' }
    ],
    legal: [
        { name: t('navigation.legal.imprint'), href: 'https://www.revoic.com/imprint' },
        { name: t('navigation.legal.privacy'), href: 'https://www.revoic.com/privacy' }
    ],
    social: [
        {
            name: 'Instagram',
            href: 'https://www.instagram.com/revoic_com/',
            // eslint-disable-next-line vue/one-component-per-file
            icon: defineComponent({
                render: () =>
                    h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
                        h('path', {
                            'fill-rule': 'evenodd',
                            d: 'M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z',
                            'clip-rule': 'evenodd'
                        })
                    ])
            })
        },
        {
            name: 'Twitter',
            href: 'https://twitter.com/revoic_com',
            // eslint-disable-next-line vue/one-component-per-file
            icon: defineComponent({
                render: () =>
                    h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
                        h('path', {
                            d: 'M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84'
                        })
                    ])
            })
        },
        {
            name: 'GitHub',
            href: 'https://github.com/revoic',
            // eslint-disable-next-line vue/one-component-per-file
            icon: defineComponent({
                render: () =>
                    h('svg', { fill: 'currentColor', viewBox: '0 0 24 24' }, [
                        h('path', {
                            'fill-rule': 'evenodd',
                            d: 'M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z',
                            'clip-rule': 'evenodd'
                        })
                    ])
            })
        }
    ]
}
useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "footer": "Footer",
        "solutions": "Solutions",
        "support": "Support",
        "company": "Company",
        "legal": "Legal",
        "text": "{appName} is a product of REVOIC GmbH - the Cologne agency for Amazon.",
        "copyright": "REVOIC GmbH. All rights reserved.",
        "navigation": {
            "solutions": {
                "strategy": "Strategy",
                "accountManagement": "Account Management",
                "amazonAdvertising": "Amazon Advertising",
                "seminars": "Seminars"
            },
            "support": {
                "documentation": "Documentation"
            },
            "company": {
                "about": "About",
                "blog": "Blog"
            },
            "legal": {
                "imprint": "Imprint",
                "privacy": "Privacy"
            }
        }
    },
    "de": {
        "footer": "Fusszeile",
        "solutions": "Lösungen",
        "support": "Unterstützung",
        "company": "Gesellschaft",
        "legal": "Legal",
        "text": "{appName} ist ein Produkt der REVOIC GmbH - Der Kölner Agentur für Amazon.",
        "copyright": "REVOIC GmbH. Alle Rechte vorbehalten.",
        "navigation": {
            "solutions": {
                "strategy": "Strategie",
                "accountManagement": "Kontoverwaltung",
                "amazonAdvertising": "Amazon-Werbung",
                "seminars": "Seminare"
            },
            "support": {
                "documentation": "Dokumentation"
            },
            "company": {
                "about": "Über",
                "blog": "Blog"
            },
            "legal": {
                "imprint": "Impressum",
                "privacy": "Privatsphäre"
            }
        }
    }
}
</i18n>