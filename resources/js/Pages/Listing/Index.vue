<template>
    <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-4">
        <Box v-for="listing in listings" :key="listing.id" class="flex items-center justify-between">
            <div>
                <Link :href="route('listing.show', {listing: listing.id})">
                    <Price country="US" :price="listing.price" class="text-2xl "/>
                    <ListingSpace :listing="listing" class='text-lg'/>
                    <ListingAddress :listing="listing" class='text-gray-500'/>
                </Link>
            </div>
            <div class="flex flex-col gap-2">
                <Link :href="route('listing.edit', listing.id)" class="button border-2 border-blue-600 rounded-2xl py-1 px-3 text-center">Edit</Link>
                <Link :href="route('listing.destroy', listing.id)" class="button border-2 border-red-600 rounded-2xl py-1 px-3 text-center" method="delete">Delete</Link>
            </div>
        </Box>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import ListingAddress from '@/Components/ListingAddress.vue'
import Box from '@/Components/UI/Box.vue'
import ListingSpace from '@/Components/ListingSpace.vue';
import Price from "../../Components/Price.vue";
defineProps({
    listings: Array,
})
</script>

