import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue'
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans]
            },
            colors: {
                'main': '#4B5C6B',
                'link-blue': '#6558F5',
                'header-grey': 'rgb(228 228 231)',
                'status-run': '#2C88D9',
                'status-draft': '#293845',
                'status-cancel': '#D3455B',
                'status-finish': '#3BAE9F',
                'notice': '#FB923C'
            },
            strokeWidth: {
                '3': '3px'
            },
            fontSize: {
                xxs: '0.65rem'
            }
        }
    },

    plugins: [forms, typography]
}
