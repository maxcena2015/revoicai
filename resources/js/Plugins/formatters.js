/**
 * Different formatter mix for Vue
 */

import dayjs from 'dayjs'

export default {
    install: (app) => {
        // Date format
        app.config.globalProperties.$dateFormat = (value, format = 'DD.MM.YYYY') => {
            return value ? dayjs(value).format(format) : '-'
        }
        // Long Date format
        app.config.globalProperties.$dateLongFormat = (value, after = '', format = 'DD.MM.YYYY HH:mm') => {
            return value ? dayjs(value).format(format) + after : '-'
        }
        // Number format
        app.config.globalProperties.$numberFormat = (value, decimals = 0) => {
            return value ? Number(value).toFixed(decimals) : '-'
        }
        // Money format
        app.config.globalProperties.$moneyFormat = (value, currency = '', decimals = 2) => {
            return value ? (currency, Number(value).toFixed(decimals)) : '-'
        }
        // String format
        app.config.globalProperties.$stringFormat = (value) => {
            return value ?? 'N/A'
        }
    }
}