<template>
    <Link href="/">Main Page</Link>&nbsp;
    <Link href="/show">Show Page</Link>&nbsp;
    <div>the page with time {{ timer }}</div> <!-- mostro la variabile reattiva -->
    <slot>Default value if content isn't provided</slot>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import {ref} from 'vue'; //API con funzione base per creare uno stato reattivo
const timer = ref(0) //variabile reattiva con valore iniziale
setInterval(() => timer.value++, 1000)
</script>


