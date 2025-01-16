<template>
    <div class="bg-white py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-4xl sm:text-center">
                <!--h2 class="text-base font-semibold leading-7 text-indigo-600">
                    Pricing
                </h2-->

                <p class="mt-2 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    {{ $t('pricing') }}
                </p>
            </div>

            <!--p class="mx-auto mt-3 max-w-2xl text-lg leading-8 text-gray-600 sm:text-center">
                {{ $t('text_1_1') }}
            </p>

            <p class="mx-auto mt-3 max-w-2xl text-lg leading-8 text-gray-600 sm:text-center">
                {{ $t('text_1_2') }}
            </p>


            <div class="mx-auto max-w-4xl sm:text-center">
                <p class="mt-6 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    {{ $t('textTitle_2') }}
                </p>

                <p class="mt-2 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    {{ $t('textTitle_3') }}
                </p>
            </div>

            <div class="mx-auto max-w-4xl sm:text-center">
                <p class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    <Link href="#" class="text-base font-semibold leading-7 text-indigo-600">
                        {{ $t('buttonTestFree') }}
                        <span aria-hidden="true">→</span>
                    </Link>    
                </p>                
            </div-->


            <div class="mt-12 flow-root">
                <div class="isolate -mt-16 grid max-w-sm grid-cols-1 gap-y-16 divide-y divide-gray-100 sm:mx-auto lg:-mx-8 lg:mt-0 lg:max-w-none lg:grid-cols-3 lg:divide-x lg:divide-y-0 xl:-mx-4">
                    <div v-for="plan in plans" :key="plan.id" class="pt-16 lg:px-8 lg:pt-0 xl:px-14">
                        <h3 :id="plan.id" class="text-base font-semibold leading-7 text-gray-900">
                            {{ plan.name }}
                        </h3>

                        <p class="mt-6 flex items-baseline gap-x-1">
                            <span class="text-4xl font-bold tracking-tight text-gray-900">
                                {{ plan.perListing }} {{ currencySymbol }} <span class="text-lg"> / Listing</span>
                            </span>
                        </p>

                        <p class="mt-3 text-sm leading-6 text-gray-500">
                            {{ $t('price.packagePrice') }}: {{ plan.price }} EUR
                        </p>

                        <!--a 
                            :href="plan.href" 
                            :aria-describedby="plan.id"
                            class="mt-10 block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                        >
                            Buy plan
                        </a-->

                        <p class="mt-6 text-sm font-semibold leading-6 text-gray-900">
                            {{ plan.description }}
                        </p>

                        <ul role="list" class="mt-6 space-y-3 text-sm leading-6 text-gray-600">
                            <li v-for="feature in plan.features" :key="feature" class="flex gap-x-3">
                                <CheckCircleIcon class="h-6 w-5 flex-none text-indigo-600" aria-hidden="true" />
                                {{ feature }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
//import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { CheckCircleIcon } from '@heroicons/vue/20/solid'

const { t } = useI18n()

const currencySymbol = '€'

const plans = [
    {
        name: '100 Listings',
        id: 'plan-100',
        href: '#',
        price: '250',
        perListing: '2,50',
        features: [
            t('features.createProductListings', 100),
            t('features.customPrompts'),
            t('features.apiAccess'),
            t('features.mailSupport')
        ]
    },
    {
        name: '500 Listings',
        id: 'plan-500',
        href: '#',
        price: '1.000',
        perListing: '2,00',
        features: [
            t('features.createProductListings', 500),
            t('features.customPrompts'),
            t('features.apiAccess'),
            t('features.mailSupport')
        ]
    },
    {
        name: '1.000 Listings',
        id: 'plan-1000',
        href: '#',
        price: '1.500',
        perListing: '1,50',
        features: [
            t('features.createProductListings', 1000),
            t('features.customPrompts'),
            t('features.apiAccess'),
            t('features.mailSupport')
        ]
    }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "textTitle_1": "A suitable subscription plan for all needs",
        "text_1_1": "Thanks to a range of predefined settings, our tool provides optimal assistance in creating platform-specific product listings.",
        "text_1_2": "Do you have specific ideas and want to further customize your product listings? Our subscription plans offer you the utmost flexibility to take action yourself and tailor the conditions for your product listings to your individual products.",
        "textTitle_2": "Need help in managing your product listings?",
        "textTitle_3": "Start a free trial now!",
        "buttonTestFree": "Test 14 days for free",
        "pricing": "Pricing",
        "price": {
            "packagePrice": "Package price"
        },
        "features": {
            "createProductListings": "Create {count} product listings",
            "customPrompts": "Custom prompts",
            "apiAccess": "API access",
            "mailSupport": "E-Mail support"
        }
    },
    "de": {
        "textTitle_1": "Für alle Ansprüche ein geeignetes Abo-Modell",
        "text_1_1": "Unser Tool bietet Ihnen dank einer Auswahl vordefinierter Einstellungen optimale Unterstützung bei der Erstellung von plattformspezifischen Produkt-Listings.",
        "text_1_2": "Sie haben konkrete Vorstellungen und wollen Ihre Produkt-Listings noch stärker individualisieren? Unsere Abo-Modelle bieten Ihnen größtmögliche Flexibilität, um selbst aktiv zu werden und die Bedingungen für Ihre Produkt-Listings individuell auf Ihre Produkte zuzuschneiden.",
        "textTitle_2": "Brauchen Sie Unterstützung bei der Pflege Ihrer Produkt-Listings?",
        "textTitle_3": "Starten Sie jetzt die kostenlose Testphase!",
        "buttonTestFree": "14 Tage kostenlos testen",
        "pricing": "Preise",
        "price": {
            "packagePrice": "Paketpreis"
        },
        "features": {
            "createProductListings": "{count} Produktlistings erstellen",
            "customPrompts": "Eigene Prompts",
            "apiAccess": "API-Zugang",
            "mailSupport": "E-Mail Support"
        }
    }
}
</i18n>