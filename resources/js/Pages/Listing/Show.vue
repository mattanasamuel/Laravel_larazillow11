<template>
    <div class="flex flex-col-reverse md:grid md:grid-cols-12 gap-4">
        <Box class=" md:col-span-7 flex items-center w-full">
            <div class="w-full text-center font-medium text-gray-500">No images</div>
        </Box>
        <div class=" md:col-span-5 flex flex-col gap-4" >
            <Box header="Basic info">
                <Price country="US" :price="listing.price" class="text-2xl "/>
                <ListingSpace :listing="listing" class='text-lg'/>
                <ListingAddress :listing="listing" class='text-gray-500 '/>
            </Box>
            <Box header="Make an offer">
                make an offer
            </Box>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import ListingAddress from "../../Components/ListingAddress.vue";
import Price from "../../Components/Price.vue";
import ListingSpace from "../../Components/ListingSpace.vue";
import Box from "../../Components/UI/Box.vue";
defineProps({
    listing: Object,
})
</script>

