<template>
        <div>
            this is a index page
        </div>
        <Link href="/show">show page</Link>
        <div>
            the message is: {{ message }}
        </div>
</template>

<script setup>
    import { Link } from '@inertiajs/vue3'
    import MainLayout from "../../Layouts/MainLayout.vue";
    defineProps({
        message: String
    });
</script>
