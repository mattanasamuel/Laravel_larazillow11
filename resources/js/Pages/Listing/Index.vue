<template>
    <Filters :filters="filters"/>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-4">
        <Listing v-for="listing in listings.data" :key="listing.id" :listing="listing"/> <!-- adatto per l'oggetto paginate -->
        <!-- ho spostato la grafica in un componente separato mantenendo l'iterazione nella pagina -->
    </div>
    <div v-if="listings.data.length" class="w-full flex justify-center mt-8 mb-8">
        <Pagination :links="listings.links"/>
    </div>
</template>

<script setup>
import Listing from "./Index/Components/Listing.vue";
import Pagination from "@/Components/UI/Pagination.vue";
import Filters from '@/Pages/Listing/Index/Components/Filters.vue';

defineProps({
    listings: Object,
    filters: Object
})
</script>
