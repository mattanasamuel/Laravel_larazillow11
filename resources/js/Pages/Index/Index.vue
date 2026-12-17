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
import {Link, usePage} from '@inertiajs/vue3'
    import MainLayout from "@/Layouts/MainLayout.vue";
    //con logout faccio una redirect, non posso passare un inertia e definire le props direttamente, ma passare attraverso il middleware
    const props = defineProps({
        message: String,
    });
</script>
