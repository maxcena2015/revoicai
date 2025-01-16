<template>
    <div class="flex-shrink-0">
        <img class="mx-1.5 inline-flex object-cover w-auto" :class="'h-' + width + ' w-' + width" :src="getMarketImgUrl(marketCode)" :alt="market">
    </div>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-medium text-gray-900">
            {{ market }}
        </p>
    </div>
</template>

<script setup>
defineProps({
    marketCode: String,
    market: String,
    width: {
        type: Number,
        default: 8
    },
    height: {
        type: Number,
        default: 8
    }
})

const getMarketImgUrl = (market_code) => {
    return new URL(new URL(`/resources/img/Amazon/Marketplaces/${market_code}.png`, import.meta.url)).href
}

</script>
