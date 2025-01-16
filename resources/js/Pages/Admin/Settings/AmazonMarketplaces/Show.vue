<template>
    <AdminLayout :title="props.marketplace?.id ? $t('updateMarketplace') : $t('addMarketplace')">
        <template #content>
            <AdminSettingsNavigationTabs />

            <FormFullSection @submitted="marketplaceCreateUpdate">
                <template #form>
                    <div class="col-span-6 sm:col-span-6">
                        <h3 class="text-lg font-medium flex items-center">
                            <template v-if="props.marketplace?.id ?? false">
                                <div class="flex items-center">
                                    <span>
                                        {{ $t('amazonMarketplace') }}:
                                    </span>

                                    <IconFlag :market-code="props.marketplace.market_code" :market="props.marketplace.market" />
                                </div>
                            </template>

                            <template v-else>
                                {{ $t('addMarketplace') }}
                            </template>
                        </h3>
                    </div>

                    <!-- ACTIVE -->
                    <div class="mt-2 col-span-6 sm:col-span-6">
                        <InputLabel
                            for="field-active"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('activeField')"
                        />

                        <div class="mt-1 py-2">
                            <Switch
                                id="field-active"
                                v-model="formMarketplace.active"
                                :class="[formMarketplace.active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                            >
                                <span aria-hidden="true" :class="[formMarketplace.active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                            </Switch>
                        </div>
                    </div>

                    <!-- REGION -->
                    <div class="mt-2 col-span-6 sm:col-span-2">
                        <InputLabel
                            for="field-region"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('regionField')"
                        />
                        <SelectForm
                            id="field-region"
                            v-model="formMarketplace.region"
                            :options="regionsNamesOptions"
                            name="region"
                        />
                        <InputError :message="formMarketplace.errors.region" class="mt-2" />
                    </div>

                    <!-- MARKET_CODE -->
                    <div class="mt-2 col-span-6 sm:col-span-2">
                        <InputLabel
                            for="field-market-code"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('marketCodeField')"
                        />
                        <TextInput
                            id="field-market-code"
                            v-model="formMarketplace.market_code"
                            name="market_code"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderMarketCodeField')"
                            @input="() => (formMarketplace.market_code = formMarketplace.market_code.toUpperCase())"
                        />
                        <InputError :message="formMarketplace.errors.market_code" class="mt-2" />
                    </div>

                    <!-- MARKETPLACE ID -->
                    <div class="mt-2 col-span-6 sm:col-span-2">
                        <InputLabel
                            for="field-marketplace-id"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('marketplaceIdField')"
                        />
                        <TextInput
                            id="field-marketplace-id"
                            v-model="formMarketplace.marketplace_id"
                            name="marketplace_id"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderMarketplaceIdField')"
                        />
                        <InputError :message="formMarketplace.errors.marketplace_id" class="mt-2" />
                    </div>

                    <!-- SELLER URL -->
                    <div class="mt-2 col-span-6 sm:col-span-3">
                        <InputLabel
                            for="field-seller-url"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('sellerUrlField')"
                        />
                        <TextInput
                            id="field-seller-url"
                            v-model="formMarketplace.seller_url"
                            name="seller_url"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderSellerUrlField')"
                        />
                        <InputError :message="formMarketplace.errors.seller_url" class="mt-2" />
                    </div>

                    <!-- VENDOR URL -->
                    <div class="mt-2 col-span-6 sm:col-span-3">
                        <InputLabel
                            for="field-vendor-url"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('vendorUrlField')"
                        />
                        <TextInput
                            id="field-vendor-url"
                            v-model="formMarketplace.vendor_url"
                            name="vendor_url"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderVendorUrlField')"
                        />
                        <InputError :message="formMarketplace.errors.vendor_url" class="mt-2" />
                    </div>

                    <!-- DOMAIN_NAME -->
                    <div class="mt-2 col-span-6 sm:col-span-2">
                        <InputLabel
                            for="field-domain-name"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('domainNameField')"
                        />
                        <TextInput
                            id="field-domain-name"
                            v-model="formMarketplace.domain_name"
                            name="domain_name"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm"
                            :placeholder="$t('placeholderDomainNameField')"
                        />
                        <InputError :message="formMarketplace.errors.domain_name" class="mt-2" />
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mt-2 col-span-6">
                        <InputLabel
                            for="field-description"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('descriptionField')"
                        />
                        <textarea
                            id="field-description"
                            v-model="formMarketplace.description"
                            name="description"
                            rows="3"
                            class="block w-full resize-y rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            :placeholder="$t('placeholderDescriptionField')"
                        />
                        <InputError :message="formMarketplace.errors.description" class="mt-2" />
                    </div>

                    <!-- NAME -->
                    <div class="mt-2 col-span-6 sm:col-span-2">
                        <InputLabel
                            for="field-name"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('nameField')"
                        />
                        <TextInput
                            id="field-name"
                            v-model="formMarketplace.name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm disabled:opacity-50"
                            :placeholder="$t('placeholderNameField')"
                        />
                        <InputError :message="formMarketplace.errors.name" class="mt-2" />
                    </div>

                    <!-- DEFAULT_LANGUAGE_CODE -->
                    <div class="mt-2 col-span-6 sm:col-span-1">
                        <InputLabel
                            for="field-default-language-code"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('defaultLanguageCodeField')"
                        />
                        <TextInput
                            id="field-default-language-code"
                            v-model="formMarketplace.default_language_code"
                            name="default_language_code"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm disabled:opacity-50"
                            :placeholder="$t('placeholderDefaultLanguageCodeField')"
                        />
                        <InputError :message="formMarketplace.errors.default_language_code" class="mt-2" />
                    </div>

                    <!-- DEFAULT_CURRENCY_CODE -->
                    <div class="mt-2 col-span-6 sm:col-span-1">
                        <InputLabel
                            for="field-default-currency-code"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('defaultCurrencyCodeField')"
                        />
                        <TextInput
                            id="field-default-currency-code"
                            v-model="formMarketplace.default_currency_code"
                            name="default_currency_code"
                            type="text"
                            class="mt-1 block w-full placeholder:text-gray-400 placeholder:text-sm disabled:opacity-50"
                            :placeholder="$t('placeholderDefaultCurrencyCodeField')"
                        />
                        <InputError :message="formMarketplace.errors.default_currency_code" class="mt-2" />
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-between">
                        <div>
                            <a
                                v-if="marketplace && ( marketplace?.status === null ?? false )"
                                class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                :href="route('sp-amazon.auth-start')"
                                target="_blank"
                            >
                                Start Authorize Amazon!!!
                            </a>
                        </div>

                        <div>
                            <Link
                                class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                :href="route('admin.settings.amazon-marketplaces.index')"
                            >
                                {{ $t('cancel') }}
                            </Link>

                            <PrimaryButton
                                v-if="marketplace"
                                type="button"
                                class="disabled:opacity-50"
                                :disabled="!formMarketplace.isDirty"
                                @click="marketplaceCreateUpdate"
                            >
                                {{ $t('update') }}
                            </PrimaryButton>

                            <PrimaryButton
                                v-else
                                type="button"
                                class="disabled:opacity-50"
                                :disabled="!formMarketplace.isDirty"
                                @click="marketplaceCreateUpdate"
                            >
                                {{ $t('create') }}
                            </PrimaryButton>
                        </div>
                    </div>
                </template>
            </FormFullSection>
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import AdminSettingsNavigationTabs from '@/Layouts/AdminSettingsNavigationTabs.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import InputLabel from '@/Components/InputLabel.vue'
import InputError from '@/Components/InputError.vue'
import SelectForm from '@/Components/SelectForm.vue'
import IconFlag from '@/Components/IconFlag.vue'
import { Switch } from '@headlessui/vue'

const props = defineProps({
    marketplace: Object || null,
    regionsNames: Object
})

const formMarketplace = useForm({
    _method: props.marketplace?.id ? 'PUT' : 'POST',
    id: props.marketplace?.id ?? null,
    market_code: props.marketplace?.market_code.toUpperCase() ?? '',
    marketplace_id: props.marketplace?.marketplace_id ?? '',
    region: props.marketplace?.region ?? null,
    seller_url: props.marketplace?.seller_url ?? '',
    vendor_url: props.marketplace?.vendor_url ?? '',
    domain_name: props.marketplace?.domain_name ?? '',
    active: props.marketplace?.active ?? false,
    default_currency_code: props.marketplace?.default_currency_code ?? '',
    default_language_code: props.marketplace?.default_language_code ?? '',
    name: props.marketplace?.name ?? '',
    description: props.marketplace?.description ?? ''
})

const marketplaceCreateUpdate = () => {
    const routeUrl = props.marketplace?.id ? route('admin.settings.amazon-marketplace.update', props.marketplace.id) : route('admin.settings.amazon-marketplace.store')

    formMarketplace.transform(data => ({
        ...data,
        market_code: formMarketplace.market_code?.toLowerCase() ?? null
    })).post(routeUrl, {
        errorBag: 'createUpdateMarketplace',
        preserveScroll: true,
        onSuccess: () => { }
    })
}

const regionsNamesOptions = computed(() => {
    return Object.keys(props.regionsNames).map((regionKey) => ({ value: regionKey, label: props.regionsNames[regionKey] }))
})

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "updateMarketplace": "Update marketplace",
        "addMarketplace": "Add Marketplace",
        "amazonMarketplace": "Marketplace",
        "activeField": "Active",
        "regionField": "Region",
        "marketCodeField": "Country code",
        "placeholderMarketCodeField": "Placeholder Country code",
        "marketplaceIdField": "Marketplace ID",
        "placeholderMarketplaceIdField": "Placeholder marketplace ID",
        "sellerUrlField": "Seller Central URL",
        "placeholderSellerUrlField": "Placeholder seller central URL",
        "vendorUrlField": "Vendor Central URL",
        "placeholderVendorUrlField": "Placeholder vendor central URL",
        "descriptionField": "Description",
        "placeholderDescriptionField": "Placeholder description",
        "nameField": "Marketplace name",
        "domainNameField": "Domain name",
        "placeholderDomainNameField": "amazon.com",
        "placeholderNameField": "Amazon.com",
        "placeholderDefaultLanguageCodeField": "en_EN",
        "placeholderDefaultCurrencyCodeField": "USD",
        "defaultLanguageCodeField": "Language",
        "defaultCurrencyCodeField": "Currency",
        "cancel": "Cancel",
        "update": "Update",
        "create": "Create"
    },
    "de": {
        "updateMarketplace": "Marktplatz aktualisieren",
        "addMarketplace": "Marktplatz hinzufügen",
        "amazonMarketplace": "Marktplatz",
        "activeField": "Aktiv",
        "regionField": "Region",
        "marketCodeField": "Landesvorwahl",
        "placeholderMarketCodeField": "Platzhalter-Ländercode",
        "marketplaceIdField": "Marktplatz-ID",
        "placeholderMarketplaceIdField": "Platzhalter-Marktplatz-ID",
        "sellerUrlField": "Seller Central-URL",
        "placeholderSellerUrlField": "Platzhalter für die zentrale URL des Verkäufers",
        "vendorUrlField": "Vendor Central-URL",
        "placeholderVendorUrlField": "Platzhalter-Zentral-URL des Anbieters",
        "descriptionField": "Beschreibung",
        "placeholderDescriptionField": "Platzhalterbeschreibung",
        "placeholderNameField": "Amazon.com",
        "placeholderDefaultLanguageCodeField": "de_DE",
        "placeholderDefaultCurrencyCodeField": "EUR",
        "nameField": "Marktplatzname",
        "domainNameField": "Domainname",
        "defaultLanguageCodeField": "Sprache",
        "defaultCurrencyCodeField": "Währung",
        "cancel": "Stornieren",
        "update": "Aktualisieren",
        "create": "Erstellen"
    }
}
</i18n>
