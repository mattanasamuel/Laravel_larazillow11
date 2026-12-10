<template>
    <Link href="/">Listings</Link>&nbsp;
    <Link href="/listing/create">New Listing</Link>&nbsp;
    <div v-if="flashSuccess" class="success">
        {{ flashSuccess }}
    </div>
    <slot>Default value if content isn't provided</slot>
</template>

<script setup>
import {Link, usePage} from '@inertiajs/vue3'
import {computed} from 'vue'
const page = usePage();
const flashSuccess = computed(
    () => page.props.flash.success)
</script>

<style>
    .success {
        background-color: green;
        color: white;
    }

    .error {
        background-color: red;
        color: white;
    }
</style>


