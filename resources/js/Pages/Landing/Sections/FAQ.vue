<template>
    <div class="bg-gray-900">
        <div class="mx-auto max-w-7xl px-6 py-8 sm:py-10 lg:px-8 lg:py-12">
            <div class="mx-auto max-w-4xl divide-y divide-white/10">
                <h2 class="text-2xl font-bold leading-10 tracking-tight text-white">
                    {{ $t('faq') }}
                </h2>

                <dl class="mt-10 space-y-6 divide-y divide-white/10">
                    <Disclosure
                        v-for="faq in faqs" :key="faq.question"
                        v-slot="{ open }"
                        as="div"
                        class="pt-6"
                    >
                        <dt>
                            <DisclosureButton class="flex w-full items-start justify-between text-left text-white">
                                <span class="text-base font-semibold leading-7">
                                    {{ faq.question }}
                                </span>

                                <span class="ml-6 flex h-7 items-center">
                                    <PlusSmallIcon v-if="!open" class="h-6 w-6" aria-hidden="true" />
                                    <MinusSmallIcon v-else class="h-6 w-6" aria-hidden="true" />
                                </span>
                            </DisclosureButton>
                        </dt>
                        <DisclosurePanel as="dd" class="mt-2 pr-12">
                            <p class="text-base leading-7 text-gray-300" v-html="faq.answer" />
                        </DisclosurePanel>
                    </Disclosure>
                </dl>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { usePage } from '@inertiajs/vue3'
import { useGlobalProperties } from '@/Composables'
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue'
import { MinusSmallIcon, PlusSmallIcon } from '@heroicons/vue/24/outline'

const { $stringFormat } = useGlobalProperties()

const { t } = useI18n()

const appName = $stringFormat(usePage().props?.config?.app_name)

const faqs = [
    {
        question: t('faqs.question_1', { appName }),
        answer: t('faqs.answer_1', { appName })
    },
    {
        question: t('faqs.question_2', { appName }),
        answer: t('faqs.answer_2', { appName })
    },
    {
        question: t('faqs.question_3'),
        answer: t('faqs.answer_3')
    },
    {
        question: t('faqs.question_4'),
        answer: t('faqs.answer_4', {text: '{Material}', tag_1: '<i>', tag_2: '</i>'})
    },
    {
        question: t('faqs.question_5'),
        answer: t('faqs.answer_5')
    },
    {
        question: t('faqs.question_6', { appName }),
        answer: t('faqs.answer_6', { appName })
    },
    {
        question: t('faqs.question_7'),
        answer: t('faqs.answer_7')
    },
    {
        question: t('faqs.question_8', { appName }),
        answer: t('faqs.answer_8', { appName })
    },
    {
        question: t('faqs.question_9'),
        answer: t('faqs.answer_9', { appName })
    }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "faq": "Frequently asked questions",
        "faqs":{
            "question_1": "Why {appName}?",
            "answer_1": "{appName} helps you create your product listings on a large scale using artificial intelligence. The use cases are varied. For example, you can optimize existing product listings or create new listings based on some unstructured product data. You can customize your listings based on optimal prompting. {appName} also enables the creation of product listings in different languages and for different platforms. The Selling Partner API allows for direct transfer to Amazon.",
            "question_2": "How can I use {appName}?",
            "answer_2": "Once you are registered, you can easily create product listings with {appName}. You can either create simple listings or create several listings at once based on a .xlsx-file with your product data. Simple listings are always charged with one credit. For batch jobs, you will be charged as many credits as there are rows with product data in your provided table.",
            "question_3": "Do I have to write the prompt myself?",
            "answer_3": "Prompts are used to explain to ChatGPT how your product listing should be designed. The prompts are customizable, so you can design the listings according to your wishes. We provide a continuously growing selection of system prompts that are also regularly updated and optimized. If you need help with prompting, please contact us.",
            "question_4": "How do placeholders work?",
            "answer_4": "Placeholders are used to insert your product data into the prompt. To scale the creation of product listings, the same prompt is sent multiple times to ChatGPT with different product data within the scope of a job. The data from the corresponding row and column of your uploaded table then replaces the placeholders. For example, if your table has a column with information about your product's material, a {text} placeholder makes sense, which can then be specifically built into the prompt. For example, {tag_1}mention this information {text} in the second bullet point{tag_2}.",
            "question_5": "What are output formats needed for?",
            "answer_5": "The output format defines the fields that ChatGPT returns as a response. Output formats are intended to control the variability in content generation by ChatGPT so that the same format for listing content comes back reliably with each request sent to ChatGPT. An output field could be, for example, the product title. The fields are individually selectable or deselectable. If, for example, you do not want your listing to contain a product description, you can select this when creating a new prompt, then the product description output field will be disabled for listings based on this prompt. Various output formats enable content creation in multiple languages and for different platforms.",
            "question_6": "Does {appName} work with ChatGPT?",
            "answer_6": "{appName} has a ChatGPT interface and uses the capabilities of artificial intelligence for content generation. We use function calling from OpenAI, where functions are defined first in a request, and ChatGPT then generates a JSON object with arguments that call these functions as output. Function calling is related to the output formats. A function corresponds to an output field.",
            "question_7": "In what form must I provide my product data?",
            "answer_7": "You can upload your product data for example via an Excel-table with the .xlsx file extension. The table must contain column headings and can have any number of rows. The prerequisite for creating a product listing is just one column, which can contain all the information relevant to the listing. More columns are possible. This column then fills the empty placeholder in the prompt.",
            "question_8": "What does {appName} cost?",
            "answer_8": "To create product listings with {appName}, you can choose from three packages. By purchasing a package, you receive credits for listing creation. One listing costs one credit. In the cheapest package, you pay €250 once and get 100 credits for creating 100 listings. You also have the choice between packages with 500 credits and 1,000 credits for creating 500 or 1,000 product listings, which cost €1,000 and €1,500, respectively. The more credits you buy, the cheaper the price per listing.",
            "question_9": "Which marketplaces are supported?",
            "answer_9": "Currently, {appName} primarily supports Amazon. With the Selling Partner API, it is possible to send created listings directly to Amazon. In the future, marketplaces eBay and Walmart will also be supported. More marketplaces are conceivable."
        }
    },
    "de": {
        "faq": "Häufig gestellte Fragen",
        "faqs": {
            "question_1": "Warum {appName}?",
            "answer_1": "{appName} hilft Ihnen dabei, Ihre Produktlistings in großem Stil mit Hilfe künstlicher Intelligenz zu erstellen. Die Anwendungsfälle sind vielfältig. Sie können z.B. bestehende Produktlistings optimieren oder auf Grundlage einiger unstrukturierter Produktdaten neue Listings erstellen. Sie können Ihre Listings dabei auf Basis eines optimalen Promptings individuell anpassen. {appName} ermöglicht zudem die Erstellung von Produktlistings in verschiedenen Sprachen und für verschiedene Plattformen. Die Selling Partner API erlaubt einen direkten Transfer zu Amazon.",
            "question_2": "Wie kann ich {appName} nutzen?",
            "answer_2": "Sobald Sie registriert sind, können Sie mit {appName} ganz einfach Produktlistings erstellen. Dazu können Sie entweder einfache Listings erstellen oder auf Basis einer .xlsx-Datei mit Ihren Produktdaten mehrere Listings auf einmal erstellen. Einfache Listings werden immer mit einem Credit berechnet. Bei Batch Jobs werden Ihnen je nachdem, wie viele Zeilen mit Produktdaten Ihre bereitgestellte Tabelle enthält, entsprechend viele Credits in Rechnung gestellt.",
            "question_3": "Muss ich den Prompt selbst schreiben?",
            "answer_3": "Prompts dienen dazu, ChatGPT zu erklären, wie Ihr Produktlisting gestaltet werden soll. Die Prompts sind individuell anpassbar, sodass Sie die Listings Ihren Wünschen entsprechend gestalten können. Wir stellen eine stetig wachsende Auswahl an Systemprompts zur Verfügung, die auch laufend aktualisiert und optimiert werden. Sollten Sie Hilfe beim Prompting brauchen, sprechen Sie uns gerne an.",
            "question_4": "Wie funktionieren Platzhalter?",
            "answer_4": "Platzhalter dienen dazu, Ihre Produktdaten in den Prompt einzufügen. Um die Erstellung von Produktlistings zu skalieren, wird im Rahmen eines Jobs derselbe Prompt mit unterschiedlichen Produktdaten mehrfach an ChatGPT gesendet. An die Stelle der Platzhalter treten dann die Daten aus der entsprechenden Zeile und Spalte Ihrer hochgeladenen Tabelle. Wenn Ihre Tabelle z.B. eine Spalte mit Informationen zum Material Ihres Produktes aufweist, ist ein Platzhalter {text} sinnvoll, der dann gezielt im Prompt eingebaut werden kann. In etwa {tag_1}Erwähne diese Informationen {text} im zweiten Bullet Point{tag_2}.",
            "question_5": "Wozu braucht es Ausgabeformate?",
            "answer_5": "Das Ausgabeformat definiert die Felder, die ChatGPT als Antwort zurückgibt. Ausgabeformate sollen die Variabilität in der Content-Generierung durch ChatGPT kontrollieren, sodass bei jeder Anfrage, die an ChatGPT gesendet wird, verlässlich dasselbe Format für den Listing-Inhalt als Antwort zurückkommt. Ein Ausgabefeld kann z.B. der Produkttitel sein. Die Felder sind individuell wählbar bzw. abwählbar. Soll Ihr Listing z.B. keine Produktbeschreibung enthalten, so können Sie dies bei der Erstellung eines neuen Prompts entsprechend auswählen, dann wird das Ausgabefeld “Produktbeschreibung” für Listings auf Grundlage dieses Prompts deaktiviert. Verschiedene Ausgabeformate ermöglichen die Content-Erstellung in mehreren Sprachen und für unterschiedliche Plattformen.",
            "question_6": "Was hat {appName} mit ChatGPT zu tun?",
            "answer_6": "{appName} hat eine ChatGPT-Schnittstelle und nutzt die Fähigkeiten der künstlichen Intelligenz zur Content-Generierung. Dabei verwenden wir das sogenannte Function-Calling von OpenAI, wobei bei einer Anfrage zunächst Funktionen definiert werden und ChatGPT als Output dann ein JSON-Objekt mit Argumenten generiert, die diese Funktionen abrufen. Das Function-Calling steht in Zusammenhang mit den Ausgabeformaten. Eine Funktion entspricht je einem Ausgabefeld.",
            "question_7": "In welcher Form muss ich meine Produktdaten bereitstellen?",
            "answer_7": "Der Upload Ihrer Produktdaten erfolgt z.B. über eine von Ihnen bereitgestellte Excel-Tabelle mit der Dateiendung .xlsx. Die Tabelle muss Spaltenbeschriftungen enthalten und kann beliebig viele Zeilen aufweisen. Die Voraussetzung für die Erstellung eines Produktlistings ist lediglich eine Spalte, in welcher alle für das Listing relevanten Informationen enthalten sein können. Diese Spalte füllt dann den leeren Platzhalter im Prompt.",
            "question_8": "Was kostet {appName}?",
            "answer_8": "Um mit {appName} Produktlistings zu erstellen, haben Sie die Wahl zwischen drei Paketen. Durch den Kauf eines Pakets erhalten Sie die Credits zur Listing-Erstellung. Ein Listing kostet einen Credit. Im günstigsten Paket zahlen Sie einmalig 250 € und erhalten 100 Credits zur Erstellung von 100 Listings. Daneben haben Sie die Wahl zwischen dem Paket mit 500 Credits und 1.000 Credits für die Erstellung von 500 bzw. 1.000 Produktlistings, welche 1.000 € bzw. 1.500 € kosten. Je mehr Credits Sie kaufen, desto günstiger ist der Preis pro Listing.",
            "question_9": "Welche Marktplätze werden unterstützt?",
            "answer_9": "Zurzeit unterstützt {appName} in erster Linie Amazon. Mit der Selling Partner API ist es möglich, erstellte Listings sofort zu Amazon zu senden. Zukünftig sollen außerdem die Marktplätze eBay und Walmart unterstützt werden. Weitere Marktplätze sind denkbar."
        }
    }
}
</i18n>