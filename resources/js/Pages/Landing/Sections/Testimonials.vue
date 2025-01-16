<template>
    <section class="py-24 bg-gray-900 sm:py-16">
        <div class="px-6 mx-auto max-w-7xl lg:px-8">
            <div class="grid max-w-2xl grid-cols-1 mx-auto lg:mx-0 lg:max-w-none lg:grid-cols-2">
                <div class="flex flex-col pb-10 sm:pb-16 lg:pb-0 lg:pr-8 xl:pr-20">
                    <img class="self-start h-9 pt-2 pb-1 mt-3" :src="REVOIC" alt="">
                    
                    <figure class="flex flex-col justify-between flex-auto mt-10">
                        <blockquote class="text-lg leading-8 text-white">
                            <p>
                                “{{ $t('people_1.desc', { appName: $stringFormat($page.props?.config?.app_name) }) }}”
                            </p>
                        </blockquote>

                        <figcaption class="flex items-center mt-10 gap-x-6">
                            <img class="bg-gray-800 rounded-full h-14 w-14" :src="sb" alt="">

                            <div class="text-base">
                                <div class="font-semibold text-white">
                                    {{ $t('people_1.name') }}
                                </div>

                                <div class="mt-1 text-gray-400">
                                    {{ $t('people_1.position') }}
                                </div>
                            </div>
                        </figcaption>
                    </figure>
                </div>

                <div class="flex flex-col pt-10 border-t border-white/10 sm:pt-16 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0 xl:pl-20">
                    <img class="self-start h-12" :src="AMALYTIX" alt="">

                    <figure class="flex flex-col justify-between flex-auto mt-10">
                        <blockquote class="text-lg leading-8 text-white">
                            <p>
                                “{{ $t('people_2.desc', { appName: $stringFormat($page.props?.config?.app_name) }) }}”
                            </p>
                        </blockquote>

                        <figcaption class="flex items-center mt-10 gap-x-6">
                            <img class="bg-gray-800 rounded-full h-14 w-14" :src="tf" lt="">

                            <div class="text-base">
                                <div class="font-semibold text-white">
                                    {{ $t('people_2.name') }}
                                </div>
                                <div class="mt-1 text-gray-400">
                                    {{ $t('people_2.position') }}
                                </div>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import AMALYTIX from '@/../img/Pages/Landing/Sections/Testimonials/AMALYTIX.png'
import REVOIC from '@/../img/Pages/Landing/Sections/Testimonials/REVOIC.png'
import sb from '@/../img/Pages/Landing/Sections/Testimonials/sb.png'
import tf from '@/../img/Pages/Landing/Sections/Testimonials/tf.jpeg'

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "people_1": {
            "name": "Stephan Bruns",
            "position": "Managing Director REVOIC",
            "desc": "With the help of {appName}, we can also quickly provide large product portfolios with optimized listings. An absolute game changer, especially for seasonal items."
        },
        "people_2": {
            "name": "Trutz Fries",
            "position": "Managing Director AMALYTIX",
            "desc": "{appName} was developed in such a way that the prompts can be individually adapted to the situation of a brand. The output format is also flexible. Whether listings for Amazon, eBay or Walmart. {appName} supports any data format."
        }
    },
    "de": {
        "people_1": {
            "name": "Stephan Bruns",
            "position": "Geschäftsführer REVOIC",
            "desc": "Mit Hilfe von {appName} können wir auch große Produktportfolios schnell mit optimierten Listings versehen. Gerade für Saison-Artikel ein absoluter Game-Changer."
        },
        "people_2": {
            "name": "Trutz Fries",
            "position": "Geschäftsführer AMALYTIX",
            "desc": "{appName} wurde so entwickelt, dass die Prompts individuell auf die Situation einer Marke angepasst werden können. Dabei ist auch das Ausgabe-Format flexibel. Ob Listings für Amazon, eBay oder Walmart. {appName} unterstützt beliebige Datenformate."
        }
    }
}
</i18n>