import { ref, reactive } from 'vue'

export function useImage(inputRef, params) {
    const preview = ref(null)

    const selectImage = () => {
        inputRef.value.click()
    }

    const updatePreview = () => {
        const image = inputRef.value.files[0]
        if (!image) return

        const reader = new FileReader()
        reader.onload = (e) => preview.value = e.target.result
        reader.readAsDataURL(image)
    }

    const clearInputFile = () => {
        if (inputRef.value?.value) {
            inputRef.value.value = null
        }
    }

    const changeImage = () => {
        updatePreview()
        params.onChange && params.onChange(inputRef.value ? inputRef.value.files[0] : null)
    }

    const deleteImage = () => {
        clearInputFile()
        preview.value = null
        params.onDelete && params.onDelete()
    }

    const fileSizeString = (size = 0) => {
        if (size && size > 0) {
            const kb = size / 1024

            return kb > 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb.toFixed(2) + ' KB'
        }

        return 0
    }

    return {
        state: reactive({
            preview
        }),
        selectImage,
        changeImage,
        deleteImage,
        fileSizeString
    }
}