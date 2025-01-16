import { ref, onMounted, onUnmounted } from 'vue'

export function useRefresh (conditionCallback, refreshCallback, timeout) {
    const mounted = ref(false)
    function refresh () {
        // if refreshing is required
        if (conditionCallback()) {
            setTimeout(async () => {
                // if component still active
                if (mounted.value) {
                    await refreshCallback()
                    refresh()
                }
            }, timeout)
        }
    }

    onMounted(() => {
        mounted.value = true
        refresh()
    })

    onUnmounted(() => {
        mounted.value = false
    })
}