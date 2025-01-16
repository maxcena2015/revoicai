<template>
    <div class="bg-white pb-8 sm:pb-12">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <FormFullSection @submitted="createFreeListing">
                <template #form>
                    <div class="col-span-6 sm:col-span-6">
                        <p class="text-4xl font-bold tracking-tight text-gray-900 sm:text-4xl flex justify-center">
                            {{ $t('singleListingHeader') }}
                        </p>
                    </div>
                    
                    <div class="col-span-6 sm:col-span-6">
                        <h2 class="text-lg font-medium flex justify-center">
                            {{ $t('singleListingSubtitle') }}
                        </h2>

                        <p class="my-3 text-sm text-gray-400">
                            {{ $t('singleListingSubtitle_Desc', { appName: $stringFormat($page.props?.config?.app_name) }) }}
                        </p>
                    </div>

                    <!-- PLACEHOLDER -->
                    <div class="col-span-6 sm:col-span-6">
                        <div
                            class="font-medium text-sm text-gray-700"
                            v-html="$t('placeholder_Desc', { text: '<i>' + $t('placeholder_Desc_text', window.FREE_LISTING_PLACEHOLDER_MIN_LENGTH)+ '</i>' })"
                        />

                        <textarea 
                            id="single-listing-placeholder"
                            v-model="formFreeListing.placeholder"
                            name="placeholder"
                            :rows="countRows"
                            class="block w-full resize-y rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6"
                            :class="countCharacters < window.FREE_LISTING_PLACEHOLDER_MIN_LENGTH ? 'ring-status-cancel focus:ring-status-cancel' : 'ring-gray-300 focus:ring-indigo-600'"
                            @focus="isFocusTextarea = true"
                        />

                        <InputError :message="formFreeListing.errors.placeholder" class="mt-2" />
                    </div>

                    <div class="col-span-6 sm:col-span-6">
                        <div
                            class="col-span-6 sm:col-span-3 text-right italic text-sm"
                            v-html="$t('placeholderCounter', { countWords: '<b>' + $t('placeholderCounter_word', countWords) + '</b>', countCharacters: '<b>' + $t('placeholderCounter_character', countCharacters) + '</b>' })"
                        />
                    </div>

                    <!-- OUTPUT LANG -->
                    <div class="col-span-6 sm:col-span-2">
                        <InputLabel
                            for="single-listing-output-lang"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('outputLang')"
                        />

                        <select 
                            id="single-listing-output-lang"
                            v-model="formFreeListing.output_lang"
                            name="output_lang"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                        >
                            <option v-for="opt in outputLangsOptions" :key="opt.value" :value="opt.value">
                                {{ opt.label }}
                            </option>
                        </select>

                        <InputError :message="formFreeListing.errors.output_lang" class="mt-2" />
                    </div>

                    <div class="col-span-6 sm:col-span-6" />

                    <!-- EMAIL -->
                    <div class="col-span-6 sm:col-span-4">
                        <InputLabel
                            for="single-listing-email"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('email')"
                        />

                        <TextInput
                            id="single-listing-email"
                            v-model="formFreeListing.email"
                            type="email"
                            class="mt-1 block w-full"
                            autocomplete="off"
                        />

                        <InputError :message="formFreeListing.errors.email" class="mt-2" />
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-start">
                        <PrimaryButton 
                            type="button"
                            class="bg-indigo-600 hover:bg-indigo-400 disabled:opacity-50"
                            :disabled="!formFreeListing.isDirty"
                            @click="createFreeListing"
                        >
                            {{ $t('createListing') }}
                        </PrimaryButton>

                        <div v-if="formFreeListing.errors.ip_address">
                            <InputError :message="formFreeListing.errors.ip_address" class="ml-4" />
                        </div>
                    </div>
                </template>
            </FormFullSection>

            <template v-if="$page.props.jetstream?.flash?.emailSend ?? false">
                <div class="grid grid-cols-12 gap-1 mt-6 items-center">
                    <div class="col-span-6 sm:col-span-1 flex justify-center">
                        <CheckCircleIcon class="h-10 w-10 text-status-finish" aria-hidden="true" />
                    </div>

                    <div class="col-span-6 sm:col-span-11">
                        <h3 class="text-lg font-medium">
                            {{ $t('listingInProgress') }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-400">
                            {{ $t('listingInProgress_Desc') }}
                        </p>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import FormFullSection from '@/Components/FormFullSection.vue'
import TextInput from '@/Components/TextInput.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import { CheckCircleIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    jobOutputLangs: Object
})

const { t } = useI18n()

const formFreeListing = useForm({
    _method: 'POST',
    placeholder: t('defaultPlaceholderText'),
    email: null,
    output_lang: usePage().props?.locale ?? 'en'
})

const countWords = computed(() => {
    return formFreeListing.placeholder?.length && formFreeListing.placeholder.length > 0 ? formFreeListing.placeholder.match(/\S+/g).length : 0
})

const countCharacters = computed(() => {
    return formFreeListing.placeholder?.length ? formFreeListing.placeholder.length : 0
})

const countRows = computed(() => {
    return formFreeListing.placeholder?.length ? formFreeListing.placeholder.split('\n').length + 1 : 2
})

const outputLangsOptions = computed(() => {
    const outputLangsOptions = props.jobOutputLangs && Object.keys(props.jobOutputLangs)
        ? Object.keys(props.jobOutputLangs).map((key) => ({ value: key, label: props.jobOutputLangs[key] }))
        : []

    return [{ value: null, label: '' }, ...outputLangsOptions]
})

const createFreeListing = createButton => {
    createButton.target.blur()

    formFreeListing.post(route('free-listing.store'), {
        errorBag: 'createFreeListing',
        preserveScroll: true,
        onSuccess: () => {
            if (usePage().props.jetstream?.flash?.emailSend ?? false){
                setTimeout(async () => {
                    usePage().props.jetstream.flash.emailSend = null
                }, 5000)
            }

            formFreeListing.reset()
        }
    })
}

useI18n()

</script>
<i18n lang="json">
{
    "en": {
        "singleListingHeader": "Interested? Try it for free!",
        "singleListingSubtitle": "Provide your product data below and AI creates your Amazon listing in just a few clicks.",
        "singleListingSubtitle_Desc": "Based on unstructured product data, {appName} creates your Amazon listing. Test {appName} for free and provide your product data in the text field below. You will receive an AI generated Amazon listing sent to your email address.",
        "placeholder_Desc": "Provide your product data ({text})",
        "placeholder_Desc_text": "at least {count} characters",
        "placeholderCounter": "The product data is {countWords} and {countCharacters} long.",
        "placeholderCounter_word": "{count} words | {count} word | {count} words",
        "placeholderCounter_character": "{count} characters | {count} character | {count} characters",
        "outputLang": "Select output language",
        "email": "Your email address",
        "createListing": "Create listing",
        "listingInProgress": "Your listing is in progress.",
        "listingInProgress_Desc": "The finished listing will be sent to your provided email address.",
        "limitListing": "Listing creation limit exceeded.",
        "limitListing_Desc": "You can only create {count} listings per day using your email/IP address.",
        "defaultPlaceholderText": "Product title: Business lace-ups Mattia II black\nsurface material: leather\nInner material: synthetic\nSole: High-quality plastic, synthetic\nClosure: lacing\nParagraph form: block heel\nShoe width: medium\nColor: Black\nClosure: shoelaces\nHeel height: 22mm\nLining: leather/textile\nSize 44\nProduct name: Derby shoes are the be-all and end-all of a business outfit. This model in black impresses with its simple design and elegantly styled lines, while the foot can relax well thanks to the comfortable fit and high-quality materials.\nBrand: Bugatti\nType: men's shoes, business shoes\nTarget group: men\nEdit: Derby"
    },
    "de": {
        "singleListingHeader": "Interessiert? Jetzt Gratis-Test starten!",
        "singleListingSubtitle": "Geben Sie Ihre Produktdaten ein und die KI erstellt Ihr Amazon-Listing in wenigen Clicks.",
        "singleListingSubtitle_Desc": "Basierend auf unstrukturierten Produktdaten erstellt {appName} Ihr Amazon-Listing. Testen Sie {appName} jetzt gratis, indem Sie Ihre Produktdaten im Textfeld unten eingeben. Anschließend erhalten Sie ein KI-generiertes Amazon-Listing per E-Mail.",
        "placeholder_Desc": "Geben Sie Ihre Produktdaten ein ({text})",
        "placeholder_Desc_text": "min. {count} Zeichen",
        "placeholderCounter": "Die Produktdaten sind {countWords} und {countCharacters} lang.",
        "placeholderCounter_word": "{count} Wörter | {count} Wort | {count} Wörter",
        "placeholderCounter_character": "{count} Zeichen | {count} Zeichen | {count} Zeichen",
        "outputLang": "Wählen Sie eine Ausgabesprache",
        "email": "Ihre E-Mail-Adresse",
        "createListing": "Listing erstellen",
        "listingInProgress": "Ihr Listing ist in Bearbeitung.",
        "listingInProgress_Desc": "Das fertige Listing wird an die angegebene E-Mail-Adresse gesendet.",
        "limitListing": "Das Limit für die Eintragserstellung wurde überschritten.",
        "limitListing_Desc": "Sie können mit Ihrer E-Mail-/IP-Adresse nur {count} Einträge pro Tag erstellen.",
        "defaultPlaceholderText": "Produkttitel: Business Schnürer Mattia II schwarz\nObermaterial: Leder\nInnenmaterial: Synthetik\nSohle: Hochwertiger Kunststoff, Synthetik\nVerschluss: Schnürung\nAbsatzform: Blockabsatz\nSchuhweite: Medium\nFarbe: schwarz\nVerschluss: Schnürsenkel\nAbsatzhöhe: 22 mm\nFutter: Leder / Textil\nGröße 44\nProduktbezeichnung: Derbyschuhe sind das A und O eines Business Outfits. Dieses Modell in Schwarz punktet durch schlichtes Design und elegant gestylte Linien, während der Fuß aufgrund der bequemen Passform und der hochwertigen Materialien gut entspannen kann.\nMarke: Bugatti\nTyp: Herrenschuh, Businessschuh\nZielgruppe: Herren\nSchnitt: Derby\n"
    }
}
</i18n>