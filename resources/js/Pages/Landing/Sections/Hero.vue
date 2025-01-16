<template>
    <div class="bg-gray-900">
        <div class="relative overflow-hidden isolate pt-14">
            <img :src="bg" alt="" class="absolute inset-0 object-cover w-full h-full -z-10">

            <div class="absolute inset-x-0 overflow-hidden -top-40 -z-10 transform-gpu blur-3xl sm:-top-80" aria-hidden="true">
                <div
                    class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"
                    style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                />
            </div>

            <div class="max-w-2xl py-32 mx-auto sm:py-48 lg:py-56">
                <!--div class="hidden sm:mb-8 sm:flex sm:justify-center">
                    <div class="relative px-3 py-1 text-sm leading-6 text-gray-400 rounded-full ring-1 ring-white/10 hover:ring-white/20">
                        Announcing our next round of funding.
                        <a href="#" class="ml-1 font-semibold text-white">
                            <span class="absolute inset-0" aria-hidden="true" />
                            Read more
                            <span class="ml-1" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div-->

                <div class="text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">
                        {{ $t('textTitle', { appName: $stringFormat($page.props?.config?.app_name) }) }}
                    </h1>

                    <p class="mt-6 text-lg leading-8 text-gray-300">
                        {{ $t('textDesc', { appName: $stringFormat($page.props?.config?.app_name) }) }}
                    </p>
                </div>
            </div>

            <div class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]" aria-hidden="true">
                <div
                    class="relative left-[calc(50%+3rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%+36rem)] sm:w-[72.1875rem]"
                    style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import bg from '@/../img/Pages/Landing/Sections/Hero/bg.jpg'

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "textTitle": "AI generated Amazon listings at scale. Perfect listings in just a few clicks with {appName}",
        "textDesc": "{appName} creates your product listings with just a few clicks. Whether it's for Amazon or eBay, in German or English - maintaining your product listings has never been easier with our tool.",
        "buttonStartTrial": "Become a beta tester",
        "buttonLearnMore": "Learn more"
    },
    "de": {
        "textTitle": "KI-generierte Amazon-Listings skalieren. Mit wenigen Klicks zum perfekten Listing mit {appName}",
        "textDesc": "{appName} erstellt mit wenigen Klicks Ihre Produktlistings. Ob für Amazon oder eBay, auf Deutsch oder Englisch - mit unserem Tool war die Pflege Ihrer Produkt-Listings noch nie leichter.",
        "buttonStartTrial": "Jetzt Beta-Tester werden",
        "buttonLearnMore": "Mehr erfahren"
    }
}
</i18n>
