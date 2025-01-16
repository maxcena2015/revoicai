<template>
    <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-gray-200 bg-white p-4 rounded-md">
        <nav class="flex flex-1 flex-col">
            <ul role="list" class="flex flex-1 flex-col gap-y-1">
                <li 
                    v-for="option in categoriesOptions"
                    :key="option.value"
                >
                    <Link 
                        :href="route('know-how.category.index', { type: typeCategory, category: option.value })"
                        class="block hover:text-indigo-900 whitespace-normal"
                        :class="'ml-' + (option.label.match(/_/g)?.length ?? 0) * 3"
                        :title="option.label.replaceAll('_', '')"
                    >
                        <span 
                            class="p-1 block flex items-center hover:text-indigo-600 hover:bg-gray-100"
                            :class="{ 'bg-indigo-600 text-white': option.value == activeCategory?.id ?? null }"
                        >
                            <template v-if="option?.icon ?? false">
                                <component :is="heroIconsList[option.icon]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                            </template>
                            {{ option.label.replaceAll('_', '') }}
                        </span>
                    </Link>
                </li>
            </ul>
        </nav>
    </div>
</template>
<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { useCategories } from '@/Composables'
import * as heroIconsList from '@heroicons/vue/24/outline'

const props = defineProps({
    typeCategory: String,
    categories: Object,
    activeCategory: Object
})

const { getCategoriesOptions } = useCategories()

const categoriesOptions = ref(getCategoriesOptions(props.categories, '_'))

</script>