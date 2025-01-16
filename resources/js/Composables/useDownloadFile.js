import axios from 'axios'

export function useDownloadFile() {
    async function downloadExcel(url, file_name) {
        const result = await axios
            .get(url, { responseType: 'blob' })
            .then(response => {
                if (response.data.size) {
                    const blob = new Blob([response.data])
                    const link = document.createElement('a')
                    link.href = URL.createObjectURL(blob)
                    link.download = file_name
                    link.click()
                    URL.revokeObjectURL(link.href)
                    link.remove()
                }

                return response.data.size
            })

        return result
    }

    return {
        downloadExcel
    }
}