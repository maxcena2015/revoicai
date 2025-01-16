import './bootstrap'
import './constants'
import './undoredo'
import '../css/app.css'

import { createApp, h } from 'vue'
import { createI18n } from 'vue-i18n'
import vueCookies from 'vue3-cookies'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import FormattersPlugin from '../js/Plugins/formatters'
import { ZiggyVue } from 'ziggy'
import loading from '../js/Directives/loading'

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Laravel'

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const i18n = createI18n({
            globalInjection: true,
            legacy: false,
            locale: props.initialPage.props.locale,
            fallbackLocale: import.meta.env.VITE_FALLBACK_LOCALE,
            fallbackWarn: false, //change to false, then no warm "Fall back to translate..." 
            missingWarn: false //change to false, then no warm "Not found key..." 
        })
        // eslint-disable-next-line
        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(i18n)
            .use(ZiggyVue)
            .use(FormattersPlugin)
            .use(vueCookies, { expireTimes: '1y' })

        // custom directives
        app.directive('loading', loading)
        
        // global properties
        app.config.globalProperties.window = window
        app.mount(el)
    },
    progress: {
        color: '#4B5563'
    }
})
