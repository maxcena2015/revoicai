import axios from 'axios'

export async function useDownloadImportedExcelFile(routeName, id, file_name) {
    await axios
        .get(
            route(routeName, id),
            { responseType: 'blob' }
        )
        .then(response => {
            if (response.data.size) {
                const blob = new Blob([response.data])
                const link = document.createElement('a')
                link.href = URL.createObjectURL(blob)
                link.download = file_name
                link.click()
                URL.revokeObjectURL(link.href)
                link.remove()

                return { success: true }
            } else {
                return {
                    error: 'noFile'
                }                
            }
        })
}