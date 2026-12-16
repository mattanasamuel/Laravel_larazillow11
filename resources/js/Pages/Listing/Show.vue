<template>
    <div class="flex flex-col-reverse md:grid md:grid-cols-12 gap-4">
        <Box class=" md:col-span-7 flex items-center w-full">
            <div class="w-full text-center font-medium text-gray-500">No images</div>
        </Box>
        <div class=" md:col-span-5 flex flex-col gap-4" >
            <Box>
                <template #header>
                    Basic info
                </template>
                <div>
                    <Price country="US" :price="listing.price" class="text-2xl "/>
                    <ListingSpace :listing="listing" class='text-lg'/>
                    <ListingAddress :listing="listing" class='text-gray-500 '/>
                </div>
            </Box>
            <Box>
                <template #header>
                    Monthly payment
                </template>
                <div>
                    <div>
                        <label>Interest rate ({{interestRate}}%)</label>
                        <input v-model.number="interestRate"
                            type="range" min="0.1" max="30" step="0.1" class="w-full h-4 bg-gray-200 rounded-lg
                        appearance-none cursor-pointer dark:bg-gray-700"/>
                    </div>
                    <div>
                        <label>Duration ({{ duration }} years)</label>
                        <input v-model.number="duration"
                            type="range" min="3" max="35" step="1" class="w-full h-4 bg-gray-200 rounded-lg
                        appearance-none cursor-pointer dark:bg-gray-700"/>
                    </div>
                    <div class="text-gray-600 dark:text-gray-300 mt-2">
                        <div class="text-gray-400">Your monthly payment</div>
                        <Price :price="monthlyPayment" country="IT" class="text-3xl"></Price>
                    </div>
                    <div class="text-gray-500 mt-2">
                        <div class="flex justify-between items-center">
                            <div>total paid </div>
                            <Price class="text-xl text-gray-300" :price="totalPaid" country="IT"/>
                        </div>
                        <hr class="text-gray-700">
                        <div class="flex justify-between items-center">
                            <div>price</div>
                            <Price class="text-xl text-gray-300" :price="listing.price" country="IT"/>
                        </div>
                        <hr class="text-gray-700">
                        <div class="flex justify-between items-center">
                            <div>of what interests</div>
                            <Price class="text-xl text-gray-300" :price="totalInterest" country="IT"/>
                        </div>

                    </div>
                </div>
            </Box>
            <Box>
                <template #header>
                    Offer
                </template>
                make an offer
            </Box>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import ListingAddress from "@/Components/ListingAddress.vue";
import Price from "@/Components/Price.vue";
import ListingSpace from "@/Components/ListingSpace.vue";
import Box from "@/Components/UI/Box.vue";

import {ref} from 'vue'
import {useMonthlyPayment} from "@/Composable/useMonthlyPayment.js";

const interestRate = ref(2.5)
const duration = ref(25)

const props = defineProps({
    listing: Object,
})

const { monthlyPayment, totalPaid, totalInterest } = useMonthlyPayment(props.listing.price, interestRate, duration)

</script>

