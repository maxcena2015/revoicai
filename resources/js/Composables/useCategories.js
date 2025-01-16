export function useCategories() {
    function getTreeCategories(categories) {
        const topCategories = categories?.filter((category) => category.parent_id == null) ?? []

        const getcategoriesData = (category) => {
            return {
                id: category.id,
                name: category.name,
                type: category.type,
                parent_id: category.parent_id,
                order: category.order,
                icon: category.icon,
                categories: categories?.filter((sub_category) => sub_category.parent_id == category.id)?.map((sub_category) => getcategoriesData(sub_category)) ?? []
            }
        }

        return topCategories?.map((category) => getcategoriesData(category)) ?? []
    }

    function getCategoriesOptions(categories, indent = '-') {
        const topCategories = categories?.filter((category) => category.parent_id == null).sort((category) => category.order).reverse() ?? []

        let options = []

        const getcategoriesData = (category, n) => {
            const cats = categories?.filter((sub_category) => sub_category.parent_id == category.id) ?? []

            if( cats?.length > 0){
                cats.sort((sub_category) => sub_category.order).reverse().map((sub_category) => getcategoriesData(sub_category, n + indent))
            }

            options.push({
                value: category.id,
                label: n + ' ' + category.name,
                icon: category.icon
            })
        }

        topCategories.map((category) => getcategoriesData(category, '')) ?? []

        return options.reverse()
    }

    function findCategoryById(id, categories) {
        const findById = (id) => (items) => {
            return !items.length
                ? null
                : (items.find((item) => item.id === id) || findById(id)(items.flatMap((item) => item?.categories).filter(Boolean)))
        }

        return findById(id)(categories)
    }

    return {
        getTreeCategories,
        getCategoriesOptions,
        findCategoryById
    }
}