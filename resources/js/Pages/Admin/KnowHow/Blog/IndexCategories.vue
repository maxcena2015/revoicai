<template>
    <AdminLayout :title="$t('title')">
        <template #content>
            <TypesTabs :tabs-posts-data="tabsPostsData" :tabs-categories-data="tabsCategoriesData" />

            <div class="mt-4 flow-root">
                <div class="overflow-x-auto">
                    <div class="px-4 py-5 bg-white sm:p-6 shadow sm:rounded-tl-md sm:rounded-tr-md">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-12 sm:col-span-6">
                                <h3 class="text-lg font-medium flex items-center">
                                    {{ $t('categories') }}:
                                </h3>
                            </div>

                            <div class="col-span-12 sm:col-span-6">
                                <div class="w-full py-4 pr-4 font-bold border border-solid text-2xl">
                                    <CategoriesTree :categories="categoriesList" />
                                </div>
                            </div>

                            <div class="col-span-12 sm:col-span-6">
                                <div class="flex justify-between">
                                    <PrimaryButton
                                        class="disabled:opacity-25"
                                        :disabled="categoriesList?.length == 0 ?? true"
                                        @click="updateOrderCategories"
                                    >
                                        {{ $t('updateCategoryOrder') }}
                                    </PrimaryButton>

                                    <Link
                                        class="w-auto inline-flex rounded-md bg-indigo-600 px-3 py-1.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                        :href="route('admin.category.add', window.POST_TYPE_BLOG)"
                                    >
                                        {{ $t('createBlogCategory') }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { useCategories } from '@/Composables'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TypesTabs from '@/Pages/Admin/KnowHow/TypesTabs.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import CategoriesTree from '@/Components/CategoriesTree.vue'

const props = defineProps({
    tabsPostsData: Object,
    tabsCategoriesData: Object,
    categories: Object
})

const { getTreeCategories, findCategoryById } = useCategories()

const categoriesList = ref([])

onMounted(() => {
    categoriesList.value = getTreeCategories(props.categories)
})

const getChangedOrderCategories = () => {
    let orderCategories = []

    props.categories.map((category) => {
        const findCategory = findCategoryById(category.id, categoriesList.value)

        if(category.order != findCategory.order || category.parent_id != findCategory.parent_id){
            orderCategories.push({id: category.id, parent_id: findCategory.parent_id, order: findCategory.order })
        }
    })

    return orderCategories
}

const updateOrderCategoriesForm = useForm({})
const updateOrderCategories = () => {
    updateOrderCategoriesForm.transform(data => ({
        ...data,
        _method: 'PUT',
        items: getChangedOrderCategories()
    })).post(route('admin.order-categories.update'), {
        errorBag: 'updateOrderCategories',
        preserveScroll: true,
        onSuccess: () => {}
    })
}

useI18n()
</script>

<i18n lang="json">
{
    "en": {
        "title": "Blog categories",
        "categories": "Categories",
        "createBlogCategory": "Create new Blog category",
        "updateCategoryOrder": "Update category order"
    },
    "de": {
        "title": "Blog-Kategorien",
        "categories": "Kategorien",
        "createBlogCategory": "Neue Blog-Kategorie erstellen",
        "updateCategoryOrder": "Kategoriereihenfolge aktualisieren"
    }
}
</i18n>