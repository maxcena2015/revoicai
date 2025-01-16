import { onMounted, onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'

export function useExitConfirmation ({
    check,
    message,
    allowedUrls
} = {
    check: () => true,
    message: 'Continue?',
    allowedUrls: []
}) {
    let removeChangeHandler

    onMounted(() => {
        addPreventCloseHandlers()
        addPreventChangeHandler()
    })
    
    onBeforeUnmount(() => {
        window.onbeforeunload = null
        removeChangeHandler && removeChangeHandler()
    })

    function addPreventCloseHandlers () {
        // add on close page hanbdler
        window.onbeforeunload = (evt) => {
            if (check()) {
                if (typeof evt == 'undefined') {
                    evt = window.event
                }
                if (evt) {
                    evt.returnValue = message
                }
            }
        }
    }

    function addPreventChangeHandler () {
        // add on change page location handler
        removeChangeHandler = router.on('before', (event) => {
            const href = event.detail.visit.url.href + '/'
    
            if (check() && !allowedUrls.filter(url => href.match(url + '/') != null).length) {
                if (!window.confirm(message)) {
                    event.preventDefault()
                }
            }
        })
    }
}
