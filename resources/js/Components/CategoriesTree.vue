<template>
    <draggable 
        tag="div" 
        :list="categories" 
        :group="{ name: 'g1' }" 
        item-key="id"
        @end="changeCategoryData"
    >
        <template #item="{ element }">
            <div class="pl-4 text-[85%] leading-6">
                <div class="flex items-center pb-3 hover:cursor-move">
                    <template v-if="element.icon">
                        <component :is="heroIconsList[element.icon]" class="mr-2 h-5 w-5 inline" aria-hidden="true" />
                    </template>

                    <span>
                        {{ element.name }}
                    </span>

                    <template v-if="wihtOptions">
                        <Link
                            :href="route('admin.category.show', { category: element.id, type: element.type })"
                            class="ml-3 text-sm underline hover:no-underline font-normal text-indigo-500"
                            :title="$t('showCategory')"
                        >
                            {{ $t('edit') }}
                        </Link>
                    </template>
                </div>
                
                <CategoriesTree :categories="element.categories" />
            </div>
        </template>
    </draggable>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import draggable from 'vuedraggable'
import CategoriesTree from '@/Components/CategoriesTree.vue'
import * as heroIconsList from '@heroicons/vue/24/outline'

defineProps({
    categories: {
        required: true,
        type: Array
    },
    wihtOptions: {
        type: Boolean,
        default: true
    }
})

const changeCategoryData = (evt) => {
    // Change order
    evt?.to?.children.forEach((child, key) => child.__draggable_context.element.order = key)

    // Change parent id
    evt.item._underlying_vm_.parent_id = evt?.to.parentNode?.__draggable_context?.element?.id ?? null
}
useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "edit": "edit"
    },
    "de": {
        "edit": "bearbeiten"
    }
}
</i18n>
