<template>
    <nav class="flex items-center justify-between px-2 sm:px-0 mt-2">
        <div class="-mt-px flex w-0 flex-1">
            <button 
                v-if="page!=1"
                type="button"
                class="inline-flex items-center border-b-2 border-transparent pr-1 pt-2 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 hover:cursor-pointer"
                @click="prev"
            >
                <ArrowLongLeftIcon class="mr-3 h-5 w-5 text-gray-400" aria-hidden="true" />
                {{ $t('prev') }}
            </button>
        </div>
        <div class="hidden md:-mt-px md:flex">
            <a 
                v-for="n in pages" 
                :key="n" 
                href="#" 
                class="inline-flex items-center border-b-2 px-4 pt-2 text-sm font-medium"
                :class="(n == page? 'border-indigo-500 text-indigo-600 hover:cursor-default' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700')"
                :aria-current="(n == page? 'page': '')"
                @click.prevent="change(n)"
            >
                {{ n }}
            </a>
        </div>
        <div class="-mt-px flex w-0 flex-1 justify-end">
            <button 
                v-if="pages > page"
                type="button"
                class="inline-flex items-center border-b-2 border-transparent pl-1 pt-2 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700 hover:cursor-pointer"
                @click="next"
            >
                {{ $t('next') }}
                <ArrowLongRightIcon class="ml-3 h-5 w-5 text-gray-400" aria-hidden="true" />
            </button>
        </div>
    </nav>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { ArrowLongLeftIcon, ArrowLongRightIcon } from '@heroicons/vue/20/solid'

const props = defineProps({
    page: Number,
    total: Number,
    perPage: Number
})

const emit = defineEmits(['page-changed'])

const pageOpen = ref(false)

const pages = computed(() => Math.max(1, Math.ceil(props.total / props.perPage)))

function prev() {
    emit('page-changed', Math.max(1, props.page - 1))
}

function next() {
    emit('page-changed', Math.max(1, props.page + 1))
}

function change(page) {
    let p = Math.max(1, page)
    p = Math.min(pages.value, p)

    pageOpen.value = false
    emit('page-changed', p)
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "prev": "Previous",
        "next": "Next"
    },
    "de": {
        "prev": "Vorherige",
        "next": "Nächste"
    }
}
</i18n>