export function usePrompt() {
    function getPlaceholdersDescription(description) {
        let placeholders = []

        if (description && description.length) {
            const regex = /{[^{}]*}/gm
            let array
            let iCount = 0

            while ((array = regex.exec(description)) !== null) {
                if (array.index === regex.lastIndex) {
                    regex.lastIndex++
                }
                array.forEach((match) => {
                    let name = match.substring(1, match.length - 1)
                    let key = name.length > 0 ? name.replace(/\s/g, '_').toLowerCase() : iCount++
                    let placeholderIndex = placeholders.findIndex(placeholder => placeholder.value === name)

                    if (placeholderIndex == -1) {
                        placeholders.push({ key: key, value: name, count: 1 })
                    } else {
                        placeholders[placeholderIndex].count++
                    }
                })
            }
        }

        return placeholders
    }

    return {
        getPlaceholdersDescription
    }
}