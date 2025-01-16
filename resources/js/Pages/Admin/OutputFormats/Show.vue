<template>
    <AdminLayout :title="formOutputFormat.id? $t('editOutputFormat'): $t('createOutputFormat')">
        <template #pageTitle>
            {{ formOutputFormat.id ? $t('editOutputFormat') : $t('createOutputFormat') }}
        </template>

        <template #content>
            <FormFullSection @submitted="outputFormatCreateUpdate(formOutputFormat.id)">
                <template #form>
                    <div class="col-span-12 sm:col-span-6">
                        <p class="text-sm text-gray-400">
                            {{ $t('titleOutputFormat_Desc') }}
                        </p>
                    </div>

                    <SectionBorder class="col-span-12 sm:col-span-6" />

                    <div class="col-span-12 sm:col-span-6 mb-3">
                        <h3 class="text-lg font-medium flex items-center">
                            <CogIcon class="h-6 w-6 mr-2 inline-block" aria-hidden="true" />
                            {{ $t('outputFormatSettings') }}:
                        </h3>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <div class="grid grid-cols-6 gap-x-6">
                            <div class="col-span-6 sm:col-span-6">
                                <!-- STATUS -->
                                <InputLabel
                                    for="output-type-status"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('status')"
                                />

                                <div class="mt-1 py-2">
                                    <Switch
                                        id="output-type-status"
                                        v-model="formOutputFormat.status"
                                        :class="[formOutputFormat.status ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                    >
                                        <span aria-hidden="true" :class="[formOutputFormat.status ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                    </Switch>
                                </div>
                            </div>

                            <!-- NAME -->
                            <div class="col-span-6 sm:col-span-4">
                                <InputLabel
                                    for="output-type-name"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('name')"
                                />
                                <TextInput
                                    id="output-type-name"
                                    v-model="formOutputFormat.name"
                                    name="name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :placeholder="$t('placeholderName')"
                                />
                                <InputError :message="formOutputFormat.errors.name" class="mt-2" />
                            </div>

                            <div class="col-span-6 sm:col-span-2">
                                <InputLabel
                                    for="output-type-job-type"
                                    class="block font-medium text-sm text-gray-700"
                                    :value="$t('jobType')"
                                />
                                <SelectForm
                                    id="output-type-job-type"
                                    v-model="formOutputFormat.job_type"
                                    :options="jobTypesOptions"
                                    name="job_type"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 col-span-12 sm:col-span-6">
                        <!-- DESCRIPTION -->
                        <InputLabel
                            for="output-type-description"
                            class="block font-medium text-sm text-gray-700"
                            :value="$t('description')"
                        />
                        <textarea
                            id="output-type-description"
                            v-model="formOutputFormat.description"
                            name="description"
                            rows="5"
                            class="block w-full resize-y rounded-md border-0 mt-1 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            :placeholder="$t('placeholderDescription')"
                        />
                        <InputError :message="formOutputFormat.errors.description" class="mt-2" />
                    </div>
                </template>

                <template #actions>
                    <div class="flex w-full items-center justify-end">
                        <Link
                            class="inline-flex mr-3 items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                            :href="route('admin.output-formats.index')"
                        >
                            {{ $t('cancel') }}
                        </Link>

                        <PrimaryButton
                            type="button"
                            @click="outputFormatCreateUpdate(formOutputFormat.id)"
                        >
                            {{ formOutputFormat.id ? $t('update') : $t('create') }}
                        </PrimaryButton>
                    </div>
                </template>
            </FormFullSection>

            <template v-if="formOutputFormat.id">
                <div class="mt-12 px-4 py-5 bg-white sm:p-6 shadow sm:rounded-tl-md sm:rounded-tr-md">
                    <div class="col-span-12 sm:col-span-6 mb-3">
                        <h3 class="text-lg font-medium flex items-center">
                            <ViewColumnsIcon class="h-6 w-6 mr-2 inline-block" aria-hidden="true" />
                            {{ $t('outputFormatFields') }}:
                        </h3>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <PrimaryButton
                            class="p-1 mb-2"
                            type="button"
                            @click="addNewField"
                        >
                            <PlusIcon class="h-6 w-6 -my-3 mr-2 inline-block" aria-hidden="true" />
                            {{ $t('addNewField') }}
                        </PrimaryButton>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <div class="grid grid-cols-12 gap-0">
                            <div class="col-span-4 sm:col-span-4">
                                <Sortable
                                    role="list"
                                    class="h-full space-y-0 border-gray-300 border border-e-0 rounded-s-md disabled:opacity-50"
                                    :class="sortFieldsDisabled? 'opacity-50' : ''"
                                    :list="outputFormatFields"
                                    item-key="id"
                                    tag="ul"
                                    :options="{ disabled: sortFieldsDisabled }"
                                    @choose="(event) => event.item.style.cssText = 'opacity: 70%; background-color: rgb(79 70 229 / var(--tw-bg-opacity))'"
                                    @unchoose="(event) => event.item.style.cssText = 'opacity: 100%; background-color: none'"
                                    @end="(event) => updateFieldsOrder(event)"
                                >
                                    <template #item="{ element, index }">
                                        <li
                                            :key="element.id"
                                            :data-id="element.id"
                                            :data-order="index"
                                            :class="selectTypeFieldKey == index ? 'bg-indigo-600' : 'bg-none'"
                                        >
                                            <button
                                                type="button"
                                                class="ml-1 my-1 w-full flex justify-between"
                                                :class="[selectTypeFieldKey == index ? 'bg-gray-200 text-indigo-600' : 'bg-gray-100 text-gray-700 hover:text-indigo-600 hover:bg-gray-50', 'group flex gap-x-3 rounded-md rounded-e-none p-2 pl-1 text-sm leading-6 font-semibold']"
                                                :disabled="sortFieldsDisabled"
                                                @click="selectTypeFieldKey = index"
                                            >
                                                <div class="flex justify-start items-center">
                                                    <ArrowsUpDownIcon class="h-4 w-4 -my-2 mr-3 inline-block text-gray-900 hover:cursor-grabbing" aria-hidden="true" />

                                                    <template v-if="element.id">
                                                        <CheckCircleIcon v-if="element.is_active" class="h-5 w-5 -my-1 mr-1 inline-block text-indigo-600" aria-hidden="true" />
                                                        <MinusCircleIcon v-if="!element.is_active" class="h-5 w-5 -my-1 mr-1 inline-block text-status-cancel" aria-hidden="true" />
                                                    </template>

                                                    <span :class="element.id == null ? 'text-status-cancel underline' : ''">
                                                        {{ element.name }}
                                                    </span>

                                                    <span v-if="element.for_chat_gpt">
                                                        <ChatBubbleBottomCenterTextIcon class="h-6 w-6 ml-2 inline-block -my-1" aria-hidden="true" />
                                                    </span>

                                                    <span v-if="element.predefined_job">
                                                        <BriefcaseIcon class="h-6 w-6 ml-2 inline-block -my-1" aria-hidden="true" />
                                                    </span>

                                                    <span v-if="element.show_in_table">
                                                        <TableCellsIcon class="h-6 w-6 ml-2 inline-block -my-1" aria-hidden="true" />
                                                    </span>

                                                    <span v-if="element.listing_min_bytes != 0 || element.listing_max_bytes != 0">
                                                        <CodeBracketSquareIcon class="h-6 w-6 ml-2 inline-block -my-1" aria-hidden="true" />
                                                    </span>

                                                    <span
                                                        v-if="element.id == null"
                                                        class="text-xs text-gray-600 italic ml-1"
                                                    >
                                                        - {{ $t('noSave') }}
                                                    </span>
                                                </div>

                                                <button
                                                    v-if="element.id"
                                                    type="button"
                                                    class="p-2 -m-2 text-gray-400"
                                                    :class="{ 'hover:text-status-cancel': !sortFieldsDisabled }"
                                                    :disabled="sortFieldsDisabled"
                                                    :title="$t('deleteField')"
                                                    @click.stop="confirmCurrentFieldDeletion(element.id)"
                                                >
                                                    <TrashIcon class=" h-5 w-5 stroke-2" aria-hidden="true" />
                                                </button>
                                            </button>
                                        </li>
                                    </template>
                                </Sortable>
                            </div>

                            <div class="col-span-8 sm:col-span-8 border-gray-300 border bg-gray-50 rounded-md rounded-l-none">
                                <div
                                    v-if="outputFormatFields.length > 0"
                                    class="grid h-full content-between"
                                >
                                    <div class="p-3">
                                        <div class="grid grid-cols-6 gap-y-2 gap-x-6" :class="{ 'first:[&>div]:opacity-100 [&>div]:opacity-50': !outputFormatFields[selectTypeFieldKey].is_active }">
                                            <!-- IS ACTIVE -->
                                            <div class="col-span-6 sm:col-span-6">
                                                <InputLabel
                                                    for="output-field-is-active"
                                                    class="block font-medium text-sm text-gray-700"
                                                    :value="$t('isActiveField')"
                                                />

                                                <div class="mt-1">
                                                    <Switch
                                                        id="output-field-is-active"
                                                        v-model="outputFormatFields[selectTypeFieldKey].is_active"
                                                        :class="[outputFormatFields[selectTypeFieldKey].is_active ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                    >
                                                        <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey].is_active ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                    </Switch>
                                                </div>
                                            </div>

                                            <SectionBorder class="col-span-12 sm:col-span-6" classes="py-3" />

                                            <!-- REQUIRED -->
                                            <div class="col-span-6 sm:col-span-6">
                                                <div class="mb-2 flex items-center">
                                                    <Switch
                                                        id="output-field-required"
                                                        v-model="outputFormatFields[selectTypeFieldKey].required"
                                                        :class="[outputFormatFields[selectTypeFieldKey].required ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                    >
                                                        <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey].required ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                    </Switch>

                                                    <span
                                                        class="ml-2 text-status-cancel"
                                                        v-text="window.PROMPT_SYMBOL_REQUIRED"
                                                    />

                                                    <InputLabel
                                                        for="output-field-required"
                                                        class="inline-block font-medium text-sm text-gray-700"
                                                        :value="$t('requiredField')"
                                                    />
                                                </div>
                                            </div>

                                            <!-- FOR_CHAT_GPT -->
                                            <div class="col-span-6 sm:col-span-6">
                                                <ChatBubbleBottomCenterTextIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                <InputLabel
                                                    for="output-field-for_chat_gpt"
                                                    class="mt-2 inline-block font-medium text-sm text-gray-700"
                                                    :value="$t('forChatGPTField')"
                                                />

                                                <div class="mt-1">
                                                    <Switch
                                                        id="output-field-for_chat_gpt"
                                                        v-model="outputFormatFields[selectTypeFieldKey].for_chat_gpt"
                                                        :class="[outputFormatFields[selectTypeFieldKey].for_chat_gpt ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                    >
                                                        <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey].for_chat_gpt ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                    </Switch>
                                                </div>
                                            </div>

                                            <div class="col-span-6 sm:col-span-6">
                                                <span class="font-bold">Field settings:</span>
                                            </div>

                                            <!-- NAME -->
                                            <div class="col-span-6 sm:col-span-6">
                                                <InputLabel
                                                    for="output-field-name"
                                                    class="block font-medium text-sm text-gray-700"
                                                    :value="$t('nameField')"
                                                />
                                                <TextInput
                                                    id="output-field-name"
                                                    v-model="outputFormatFields[selectTypeFieldKey].name"
                                                    name="name"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    :placeholder="$t('placeholderNameField')"
                                                />
                                                <InputError :message="formOutputField.errors.name" class="mt-2" />
                                            </div>

                                            <!-- KEY -->
                                            <div class="col-span-6 sm:col-span-4">
                                                <InputLabel
                                                    for="output-field-key"
                                                    class="block font-medium text-sm text-gray-700"
                                                    :value="$t('keyField')"
                                                />
                                                <TextInput
                                                    id="output-field-key"
                                                    v-model="outputFormatFields[selectTypeFieldKey].key"
                                                    name="key"
                                                    type="text"
                                                    class="mt-1 block w-full"
                                                    :placeholder="$t('placeholderKeyField')"
                                                />
                                                <InputError :message="formOutputField.errors.key" class="mt-2" />
                                            </div>

                                            <!-- TYPE -->
                                            <div v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt" class="col-span-6 sm:col-span-2">
                                                <InputLabel
                                                    for="output-field-type"
                                                    class="block font-medium text-sm text-gray-700"
                                                    :value="$t('typeField')"
                                                />
                                                <select
                                                    v-model="outputFormatFields[selectTypeFieldKey].type"
                                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                                >
                                                    <option v-for="opt in outputTypeOptions" :key="opt.value" :value="opt.value">
                                                        {{ opt.label }}
                                                    </option>
                                                </select>
                                                <InputError :message="formOutputField.errors.type" class="mt-2" />
                                            </div>

                                            <!-- DESCRIPTION -->
                                            <div v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt" class="col-span-6 sm:col-span-6">
                                                <InputLabel
                                                    for="output-field-description"
                                                    class="block font-medium text-sm text-gray-700"
                                                    :value="$t('descriptionField')"
                                                />
                                                <textarea
                                                    id="output-field-description"
                                                    v-model="outputFormatFields[selectTypeFieldKey].description"
                                                    name="description"
                                                    rows="4"
                                                    class="block w-full resize-y rounded-md border-0 mt-1 py-1.5 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    :placeholder="$t('placeholderDescriptionField')"
                                                />
                                                <InputError :message="formOutputField.errors.description" class="mt-2" />
                                            </div>

                                            <!-- DATA FORMATTING -->
                                            <div v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt" class="mt-3 col-span-6 sm:col-span-6">
                                                <ComputerDesktopIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                <span class="font-bold">
                                                    {{ $t('howFormatOutputText') }}:
                                                </span>
                                            </div>

                                            <template v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt">
                                                <div
                                                    v-for="fieldSwitch in formatFieldSwitches" :key="fieldSwitch.key"
                                                    class="col-span-6 sm:col-span-2"
                                                >
                                                    <div class="flex items-center">
                                                        <Switch
                                                            :id="'output-field-' + fieldSwitch.key"
                                                            v-model="outputFormatFields[selectTypeFieldKey][fieldSwitch.key]"
                                                            :class="[outputFormatFields[selectTypeFieldKey][fieldSwitch.key] ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                            @click="fieldSwitch.callback? fieldSwitch.callback(outputFormatFields[selectTypeFieldKey]): false"
                                                        >
                                                            <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey][fieldSwitch.key] ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                        </Switch>
                                                        <InputLabel
                                                            :for="'output-field-' + fieldSwitch.key"
                                                            class="ml-2 inline-flex font-medium text-sm text-gray-700"
                                                            :value="fieldSwitch.label"
                                                        />
                                                    </div>
                                                </div>

                                                <div class="col-span-6">
                                                    <div class="grid grid-cols-6 gap-y-2 gap-x-6">
                                                        <!-- MAX_BYTES -->
                                                        <div class="col-span-6 sm:col-span-2">
                                                            <InputLabel
                                                                for="output-field-max_bytes"
                                                                class="block font-medium text-sm text-gray-700"
                                                                :value="$t('formatting.maxBytes')"
                                                            />
                                                            <input
                                                                id="output-field-max_bytes"
                                                                v-model="outputFormatFields[selectTypeFieldKey].max_bytes"
                                                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                                                name="max_bytes"
                                                                type="number"
                                                                min="0"
                                                                onkeyup="if(value < 0) value = 0"
                                                            >
                                                        </div>

                                                        <!-- TRIM END  -->
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <InputLabel
                                                                for="output-field-trim_end"
                                                                class="block font-medium text-sm text-gray-700"
                                                                :value="$t('formatting.trimEnd')"
                                                            />
                                                            <TextInput
                                                                id="output-field-trim_end"
                                                                v-model="outputFormatFields[selectTypeFieldKey].trim_end"
                                                                type="text"
                                                                name="trim_end"
                                                                class="mt-1 block w-full"
                                                                :placeholder="$t('formatting.placeholderTrimEnd')"
                                                            />
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- DATA DOWNLOAD -->
                                                <div v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt" class="mt-3 col-span-6 sm:col-span-6">
                                                    <BarsArrowDownIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                    <span class="font-bold">
                                                        {{ $t('howDownloadOutputText') }}:
                                                    </span>
                                                </div>

                                                <div class="col-span-6 sm:col-span-6">
                                                    <div class="flex items-center">
                                                        <Switch
                                                            :id="'output-field-separate_column'"
                                                            v-model="outputFormatFields[selectTypeFieldKey]['separate_column']"
                                                            :class="[outputFormatFields[selectTypeFieldKey]['separate_column'] ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 disabled:opacity-50']"
                                                            :disabled="!outputFormatFields[selectTypeFieldKey]['is_array']"
                                                        >
                                                            <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey]['separate_column'] ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                        </Switch>
                                                        <InputLabel
                                                            :for="'output-field-separate_column'"
                                                            class="ml-2 inline-flex font-medium text-sm text-gray-700"
                                                            :class="{ 'opacity-50': !outputFormatFields[selectTypeFieldKey]['is_array'] }"
                                                            :value="$t('formatting.itemAsSeparateColumn')"
                                                        />
                                                    </div>

                                                    <p v-if="!outputFormatFields[selectTypeFieldKey]['is_array']" class="mt-1 font-medium text-[11px] text-gray-500 italic">
                                                        {{ $t('isArrayNeedSelected') }}
                                                    </p>
                                                </div>
                                            </template>

                                            <template v-if="outputFormatFields[selectTypeFieldKey].for_chat_gpt">
                                                <SectionBorder class="col-span-12 sm:col-span-6" classes="py-3" />

                                                <div class="col-span-6 sm:col-span-6">
                                                    <CodeBracketSquareIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                    <span class="font-bold">{{ $t('listingSettings') }}:</span>
                                                </div>

                                                <!-- LISTING_MIN_BYTES -->
                                                <div class="col-span-6 sm:col-span-2">
                                                    <InputLabel
                                                        for="output-field-listing_min_bytes"
                                                        class="block font-medium text-sm text-gray-700"
                                                        :value="$t('listing.minBytes')"
                                                    />
                                                    <input
                                                        id="output-field-listing_min_bytes"
                                                        v-model="outputFormatFields[selectTypeFieldKey].listing_min_bytes"
                                                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                                        name="listing_min_bytes"
                                                        type="number"
                                                        min="0"
                                                        onkeyup="if(value < 0) value = 0"
                                                    >
                                                </div>

                                                <!-- LISTING_MAX_BYTES -->
                                                <div class="col-span-6 sm:col-span-2">
                                                    <InputLabel
                                                        for="output-field-listing_max_bytes"
                                                        class="block font-medium text-sm text-gray-700"
                                                        :value="$t('listing.maxBytes')"
                                                    />
                                                    <input
                                                        id="output-field-listing_max_bytes"
                                                        v-model="outputFormatFields[selectTypeFieldKey].listing_max_bytes"
                                                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                                        name="listing_max_bytes"
                                                        type="number"
                                                        min="0"
                                                        onkeyup="if(value < 0) value = 0"
                                                    >
                                                </div>

                                                <div class="col-span-12 sm:col-span-6" />

                                                <!-- LISTING_EACH_ITEM -->
                                                <div class="col-span-6 sm:col-span-6">
                                                    <div class="flex items-center">
                                                        <Switch
                                                            :id="'output-field-listing_each_item'"
                                                            v-model="outputFormatFields[selectTypeFieldKey]['listing_each_item']"
                                                            :class="[outputFormatFields[selectTypeFieldKey]['listing_each_item'] ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 disabled:opacity-50']"
                                                            :disabled="!outputFormatFields[selectTypeFieldKey]['is_array']"
                                                        >
                                                            <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey]['listing_each_item'] ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                        </Switch>
                                                        <InputLabel
                                                            :for="'output-field-listing_each_item'"
                                                            class="ml-2 inline-flex font-medium text-sm text-gray-700"
                                                            :class="{ 'opacity-50': !outputFormatFields[selectTypeFieldKey]['is_array'] }"
                                                            :value="$t('listing.applyToEachItem')"
                                                        />
                                                    </div>

                                                    <p v-if="!outputFormatFields[selectTypeFieldKey]['is_array']" class="mt-1 font-medium text-[11px] text-gray-500 italic">
                                                        {{ $t('isArrayNeedSelected') }}
                                                    </p>
                                                </div>
                                            </template>

                                            <SectionBorder class="col-span-12 sm:col-span-6" classes="py-3" />

                                            <div class="col-span-6 sm:col-span-6">
                                                <span class="font-bold">{{ $t('otherSettings') }}:</span>
                                            </div>

                                            <!-- IN_CREATE_JOB -->
                                            <div v-if="!outputFormatFields[selectTypeFieldKey].for_chat_gpt" class="col-span-6 sm:col-span-6">
                                                <BriefcaseIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                <InputLabel
                                                    for="output-field-in-create-job"
                                                    class="inline-block font-medium text-sm text-gray-700"
                                                    :value="$t('predefinedJobField')"
                                                />

                                                <div class="mt-1">
                                                    <Switch
                                                        id="output-field-in-create-job"
                                                        v-model="outputFormatFields[selectTypeFieldKey].predefined_job"
                                                        :class="[outputFormatFields[selectTypeFieldKey].predefined_job ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                    >
                                                        <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey].predefined_job ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                    </Switch>
                                                </div>
                                            </div>

                                            <!-- SHOW_IN_TABLE -->
                                            <div class="col-span-6 sm:col-span-6">
                                                <TableCellsIcon class="h-6 w-6 mr-2 inline-block -my-1" aria-hidden="true" />
                                                <InputLabel
                                                    for="output-field-show-in-table"
                                                    class="inline-block font-medium text-sm text-gray-700"
                                                    :value="$t('showInTable')"
                                                />

                                                <div class="mt-1">
                                                    <Switch
                                                        id="output-field-show-in-table"
                                                        v-model="outputFormatFields[selectTypeFieldKey].show_in_table"
                                                        :class="[outputFormatFields[selectTypeFieldKey].show_in_table ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']"
                                                    >
                                                        <span aria-hidden="true" :class="[outputFormatFields[selectTypeFieldKey].show_in_table ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']" />
                                                    </Switch>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-3 py-2 flex justify-between items-start bg-gray-200">
                                        <div class="flex-inline">
                                            <SecondaryButton
                                                v-if="!outputFormatFields[selectTypeFieldKey].id"
                                                type="button"
                                                class="hover:bg-gray-150"
                                                @click="cancelAddNewField(selectTypeFieldKey)"
                                            >
                                                {{ $t('cancel') }}
                                            </SecondaryButton>
                                        </div>

                                        <div class="flex-inline">
                                            <PrimaryButton
                                                type="button"
                                                class="bg-indigo-600 hover:bg-indigo-500"
                                                @click="outputFieldCreateUpdate"
                                            >
                                                {{ outputFormatFields[selectTypeFieldKey].id ? $t('updateField') : $t('createField') }}
                                            </PrimaryButton>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Delete Output Type Confirmation Modal -->
            <ConfirmationModal
                :show="confirmingTypeFieldDeletion"
                @close="cancelOutputFormatDeletion"
            >
                <template #title>
                    {{ $t('modal.deleteTypeField') }}
                </template>

                <template #content>
                    {{ $t('modal.deleteTypeField_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="confirmingTypeFieldDeletion = false"
                    >
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        :class="{ 'opacity-25': deleteFieldForm.processing }"
                        :disabled="deleteFieldForm.processing"
                        @click="deleteOutputFormat"
                    >
                        {{ $t('delete') }}
                    </DangerButton>
                </template>
            </ConfirmationModal>

            <!-- Use Output Type is default Modal -->
            <!-- Use if only one active output format is needed -->
            <!--ConfirmationModal
                :show="confirmingOutputFormatIsDefault"
                @close="confirmingOutputFormatIsDefault=false"
            >
                <template #title>
                    {{ $t('modal.saveIsDefaultOutputFormat') }}
                </template>

                <template #content>
                    {{ $t('modal.saveIsDefaultOutputFormat_Sure') }}
                </template>

                <template #footer>
                    <SecondaryButton
                        @click="confirmingOutputFormatIsDefault = false"
                    >
                        {{ $t('cancel') }}
                    </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        @click="outputFormatCreateUpdate(formOutputFormat.id)"
                    >
                        {{ $t('modal.saveAsDefault') }}
                    </DangerButton>
                </template>
            </ConfirmationModal-->
        </template>
    </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
// Use if only one active output format is needed
//import { omitEmptyParams } from '@/helpers'
import { Sortable } from 'sortablejs-vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import FormFullSection from '@/Components/FormFullSection.vue'
import InputError from '@/Components/InputError.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import TextInput from '@/Components/TextInput.vue'
import SelectForm from '@/Components/SelectForm.vue'
import SectionBorder from '@/Components/SectionBorder.vue'
import ConfirmationModal from '@/Components/ConfirmationModal.vue'
import { Switch } from '@headlessui/vue'
import { CogIcon, PlusIcon, CheckCircleIcon, MinusCircleIcon } from '@heroicons/vue/24/solid'
import { ViewColumnsIcon, TrashIcon, TableCellsIcon, BriefcaseIcon, ArrowsUpDownIcon, ComputerDesktopIcon, BarsArrowDownIcon, ChatBubbleBottomCenterTextIcon, CodeBracketSquareIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    outputFormat: Object,
    outputFieldTypes: Object,
    jobTypes: Object
})

const { t } = useI18n()

const formOutputFormat = useForm({
    _method: props.outputFormat.id ? 'PUT' : 'POST',
    id: props.outputFormat?.id ?? null,
    name: props.outputFormat?.name ?? null,
    description: props.outputFormat?.description ?? null,
    job_type: props.outputFormat?.job_type ?? null,
    status: props.outputFormat?.status ?? false
})

const getFields = (outputFormatFields, selectFieldKey = null) => {
    selectTypeFieldKey.value = selectFieldKey ?? (outputFormatFields?.length > 0 ? 0 : null)
    return outputFormatFields ?? []
}

const selectTypeFieldKey = ref(null)
const outputFormatFields = ref(getFields(props.outputFormat.fields))
const sortFieldsDisabled = ref(false)

const addNewField = () => {
    outputFormatFields.value.push({ id: null, name: 'New', type: '', description: '', required: false, is_active: false })
    selectTypeFieldKey.value = outputFormatFields.value.length - 1
    sortFieldsDisabled.value = true
}

const cancelAddNewField = (fieldKey) => {
    sortFieldsDisabled.value = false
    selectTypeFieldKey.value = 0
    outputFormatFields.value.splice(fieldKey, 1)
}

const confirmingOutputFormatIsDefault = ref(false)

// Use if only one active output format is needed
/*
const checkActive = async (outputFormatId) => {
    if (formOutputFormat.status) {
        await axios.get(route('admin.output-formats.check-active', omitEmptyParams({
            job_type: formOutputFormat.job_type,
            id: formOutputFormat.id
        }))).then(response => {
            if (response.data.hasActiveOutputFormat) {
                confirmingOutputFormatIsDefault.value = true
            } else {
                outputFormatCreateUpdate(outputFormatId)
            }
        })
    } else {
        outputFormatCreateUpdate(outputFormatId)
    }
}
*/

const outputFormatCreateUpdate = (outputFormatId) => {
    const routeUrl = outputFormatId ? route('admin.output-formats.update', outputFormatId) : route('admin.output-formats.store')

    formOutputFormat.post(routeUrl, {
        errorBag: 'createUpdateOutputFormat',
        preserveScroll: true,
        onSuccess: () => {
            getFields(outputFormatFields.value, selectTypeFieldKey.value)
            confirmingOutputFormatIsDefault.value = false
        }
    })
}

const formOutputField = useForm({})
const outputFieldCreateUpdate = () => {
    let outputField = outputFormatFields.value[selectTypeFieldKey.value]
    const routeUrl = outputField.id ? route('admin.output-field.update', outputField.id) : route('admin.output-field.store')

    if (outputField.for_chat_gpt) {
        outputField.predefined_job = false
    }

    if (outputField.predefined_job) {
        outputField.for_chat_gpt = false
    }

    formOutputField.transform(data => ({
        ...data,
        _method: outputField.id ? 'PUT' : 'POST',
        output_format_id: formOutputFormat.id,
        order: selectTypeFieldKey.value,
        ...outputField
    })).post(routeUrl, {
        errorBag: 'outputFieldCreateUpdate',
        preserveScroll: true,
        onSuccess: (respons) => {
            outputFormatFields.value = getFields(respons.props.outputFormat.fields, selectTypeFieldKey.value)
            sortFieldsDisabled.value = false
        }
    })
}

const confirmingTypeFieldDeletion = ref(false)
const outputFormatDeletionId = ref(null)

const confirmCurrentFieldDeletion = (fieldId) => {
    confirmingTypeFieldDeletion.value = true
    outputFormatDeletionId.value = fieldId
}
const cancelOutputFormatDeletion = () => {
    confirmingTypeFieldDeletion.value = false
    outputFormatDeletionId.value = null
}

const deleteFieldForm = useForm({})
const deleteOutputFormat = () => {
    if (outputFormatDeletionId.value) {
        deleteFieldForm.delete(route('admin.output-field.destroy', outputFormatDeletionId.value), {
            errorBag: 'deleteOutputFormat',
            preserveScroll: true,
            onSuccess: (respons) => {
                outputFormatFields.value = getFields(respons.props.outputFormat.fields)
                cancelOutputFormatDeletion()
            }
        })
    }
}

const firstOptionEmpty = { value: 0, label: '' }

const jobTypesOptions = computed(() => {
    if (props.jobTypes) {
        const options = Object.keys(props.jobTypes) ? Object.keys(props.jobTypes).map((key) => ({ value: key, label: props.jobTypes[key] })) : []
        return [firstOptionEmpty].concat(options)
    }

    return [firstOptionEmpty]
})

const outputTypeOptions = computed(() => {
    if (props.outputFieldTypes) {
        const options = Object.keys(props.outputFieldTypes) ? Object.keys(props.outputFieldTypes).map((key) => ({ value: key, label: props.outputFieldTypes[key] })) : []
        return [firstOptionEmpty].concat(options)
    }

    return [firstOptionEmpty]
})

const updateFieldsOrder = async (event) => {
    if(event.newIndex != event.oldIndex){
        const newFieldsOrder = [...event.from.children]?.map((item, index) => index != item.dataset.order? ({id: parseInt(item.dataset.id), order: index }): null).filter(item => item != null)

        await axios.post(route('admin.fields.update-order', formOutputFormat.id), {
            fields_order: newFieldsOrder
        }).then((respons) => {
            outputFormatFields.value = getFields(respons.data.fields, event.newIndex)
        })
    }
}

const isArrayChanged = (field) => {
    if(!field.is_array == false){
        field.separate_column = false
        field.listing_each_item = false
    }
}

const formatFieldSwitches = [
    { label: t('formatting.noHTML'), key: 'no_html' },
    { label: t('formatting.noUnicode'), key: 'no_unicode' },
    { label: t('formatting.noCommas'), key: 'no_commas' },
    { label: t('formatting.noStopWords'), key: 'no_stop_words' },
    { label: t('formatting.isArray'), key: 'is_array', callback: (field) => isArrayChanged(field) },
    { label: t('formatting.noDuplicates'), key: 'no_duplicates' },
    { label: t('formatting.applyBlacklist'), key: 'apply_blacklist' }
]

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "editOutputFormat": "Edit Output Format",
        "createOutputFormat": "Create Output Format",
        "titleOutputFormat_Desc": "Title for output format",
        "outputFormatSettings": "Output Format Settings",
        "jobType": "Job type",
        "jobLang": "Language",
        "name": "Name",
        "placeholderName": "Placeholder Name",
        "status": "Is Active",
        "description": "Description",
        "placeholderDescription": "Placeholder Description",
        "outputFormatFields": "Output Format Fields",
        "addNewField": "Add new field",
        "noSave": "not save",
        "deleteField": "delete field",
        "noFields": "No fields",
        "isActiveField": "Is Active field",
        "forChatGPTField": "For ChatGPT",
        "nameField": "Field Name",
        "placeholderNameField": "Placeholder Field Name",
        "keyField": "Field Key",
        "placeholderKeyField": "Placeholder Field Key",
        "typeField": "Field type",
        "descriptionField": "Description field",
        "placeholderDescriptionField": "Placeholder Description field",
        "requiredField": "Is required field?",
        "predefinedJobField": "Is predefined for job field?",
        "showInTable": "Add this field to Listings table?",
        "updateField": "Update field",
        "createField": "Create field",
        "howFormatOutputText": "How to format output text",
        "howDownloadOutputText": "How to download output text",
        "isArrayNeedSelected": "To activate this rule, the \"As array\" rule must be selected!",
        "otherSettings": "Other settings",
        "formatting": {
            "noHTML": "No HTML",
            "isArray": "As array",
            "noUnicode": "Remove unicode character",
            "noCommas": "Remove commas",
            "noStopWords": "Remove stop words",
            "noDuplicates": "Delete duplicates",
            "maxBytes": "Truncate to a max bytes of:",
            "applyBlacklist": "Apply blacklist",
            "trimEnd": "Remove characters from the end of a string:",
            "placeholderTrimEnd": "Enter characters separated by spaces",
            "itemAsSeparateColumn": "Item as a separate column"
        },
        "listingSettings": "Listing value settings",
        "listing": {
            "minBytes": "Min bytes value",
            "maxBytes": "Max bytes value",
            "applyToEachItem": "Apply to each item?"
        },
        "modal": {
            "deleteTypeField": "Delete field",
            "deleteTypeField_Sure": "Delete field Sure",
            "saveIsDefaultOutputFormat": "Save is default this Output Format",
            "saveIsDefaultOutputFormat_Sure": "Save is default Sure",
            "saveAsDefault": "Save as default"
        },
        "cancel": "Cancel",
        "create": "Create",
        "update": "Update",
        "delete": "Delete"
    },
    "de": {
        "editOutputFormat": "Ausgabeformat bearbeiten",
        "createOutputFormat": "Ausgabeformat erstellen",
        "titleOutputFormat_Desc": "Ausgabeformate definieren die Felder für das Listing.",
        "outputFormatSettings": "Einstellungen für Ausgabeformat",
        "jobType": "Job-Typ",
        "jobLang": "Sprache",
        "placeholderName": "",
        "status": "Aktiv",
        "description": "Beschreibung",
        "placeholderDescription": "",
        "outputFormatFields": "Ausgabefelder",
        "addNewField": "Neues Ausgabefeld hinzufügen",
        "noSave": "Nicht gespeichert",
        "deleteField": "Ausgabefeld löschen",
        "noFields": "Keine Ausgabefelder",
        "isActiveField": "Aktiv",
        "forChatGPTField": "Wird an ChatGPT gesendet",
        "nameField": "Field name",
        "placeholderNameField": "",
        "keyField": "Feld key",
        "placeholderKeyField": "",
        "typeField": "Field type",
        "descriptionField": "Description field",
        "placeholderDescriptionField": "",
        "requiredField": "Erforderliches Ausgabefeld",
        "predefinedJobField": "Predefined for job field",
        "showInTable": "Ausgabefeld in Listings-Tabelle anzeigen",
        "updateField": "Feld aktualisieren",
        "createField": "Feld erstellen",
        "howFormatOutputText": "So formatieren Sie Ausgabetext",
        "howDownloadOutputText": "So laden Sie Ausgabetext herunter",
        "isArrayNeedSelected": "Um diese Regel zu aktivieren, muss die Regel \"Als Array\" ausgewählt werden!",
        "otherSettings": "Other settingsAndere Einstellungen",
        "formatting": {
            "noHTML": "no HTML",
            "isArray": "Als Array",
            "noUnicode": "Unicode-Zeichen entfernen",
            "noCommas": "Kommas entfernen",
            "noStopWords": "Stoppwörter entfernen",
            "noDuplicates": "Duplikate löschen",
            "maxBytes": "Auf maximal folgende Bytes kürzen:",
            "applyBlacklist": "Blacklist anwenden",
            "trimEnd": "Entfernen Sie Zeichen vom Ende einer Zeichenfolge:",
            "placeholderTrimEnd": "Geben Sie durch Leerzeichen getrennte Zeichen ein",
            "itemAsSeparateColumn": "Element als separate Spalte"
        },
        "listingSettings": "Werteinstellungen auflisten",
        "listing": {
            "minBytes": "Min. Bytewert",
            "maxBytes": "Max. Byte-Wert",
            "applyToEachItem": "Auf jeden Artikel anwenden?"
        },
        "modal": {
            "deleteTypeField": "Feld löschen",
            "deleteTypeField_Sure": "Feld löschen Klar",
            "saveIsDefaultOutputFormat": "Speichern ist die Standardeinstellung dieses Ausgabeformats",
            "saveIsDefaultOutputFormat_Sure": "Speichern ist die Standardeinstellung. Klar",
            "saveAsDefault": "Als Standard speichern"
        },
        "cancel": "Abbrechen",
        "create": "Erstellen",
        "update": "Aktualisieren",
        "delete": "Löschen"
    }
}
</i18n>
