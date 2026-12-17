<script setup>
import Price from "../../../../Components/Price.vue";
import {Link} from "@inertiajs/vue3";
import ListingAddress from "../../../../Components/ListingAddress.vue";
import ListingSpace from "../../../../Components/ListingSpace.vue";
import Box from "../../../../Components/UI/Box.vue";

import {useMonthlyPayment} from "@/Composable/useMonthlyPayment.js";

const props = defineProps({
    listing: Object,
})
const { monthlyPayment } = useMonthlyPayment(
    props.listing.price, 2.5, 25
)


</script>
<template>
    <Box class="flex items-center justify-between p-1">
        <div class="">
            <Link :href="route('listing.show', {listing: listing.id})">
                <div class="flex items-baseline justify-items-end gap-1">
                    <Price country="US" :price="listing.price" class="text-2xl "/>
                    <div class="text-xs text-gray-500 "><Price country="IT" :price="monthlyPayment"/> p</div>
                </div>
                <ListingSpace :listing="listing" class='text-lg'/>
                <ListingAddress :listing="listing" class='text-gray-500'/>
            </Link>
        </div>
        <div class="flex flex-col gap-2">
            <Link :href="route('listing.edit', listing.id)" class="button border-2 border-blue-600 rounded-2xl py-1 px-3 text-center hover:bg-blue-900">Edit</Link>
            <Link :href="route('listing.destroy', listing.id)" class="button border-2 border-red-600 rounded-2xl py-1 px-3 text-center hover:bg-red-900" method="delete">Delete</Link>
        </div>
    </Box>
</template>
