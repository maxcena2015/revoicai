import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import eslint from 'vite-plugin-eslint'
import vueI18n from '@intlify/unplugin-vue-i18n/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false
                }
            }
        }),
        vueI18n({
            compositionOnly: false,
            globalSFCScope: true
        }),
        eslint({
            failOnWarning: false,
            failOnError: false
        })
    ],
    resolve: {
        alias: {
            ziggy : '../../vendor/tightenco/ziggy/dist/vue.es.js'
        }
    }
})
