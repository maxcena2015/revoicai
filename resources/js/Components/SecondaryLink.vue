<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <Link class="py-2 px-2 font-semibold text-gray-700 rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-25 transition ease-in-out duration-150">
        <slot />
    </Link>
</template>
