<template>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        <Listing v-for="listing in listings" :key="listing.id" :listing="listing"/>
        <!-- ho spostato la grafica in un componente separato mantenendo l'iterazione nella pagina -->
    </div>
</template>

<script setup>
import Listing from "./Index/Components/Listing.vue";

defineProps({
    listings: Array,
})
</script>

