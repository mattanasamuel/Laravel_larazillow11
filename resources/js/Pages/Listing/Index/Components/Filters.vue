<template>
    <form @submit.prevent="filter()">
        <div class="mb-8 mt-4 flex flex-wrap gap-2">
            <Box class="flex flex-nowrap items-center gap-2">
                <input v-model.number="form.price_from" type="number" class="input" placeholder="price from" step="1000"/>
                <input v-model.number="form.price_to" type="number" class="input" placeholder="price to" step="500"/>
            </Box>
            <Box class="flex flex-nowrap items-center gap-2 p-2">
                <select v-model.number="form.beds" type="text" class="input">
                    <option :value="null">Beds</option>
                </select>
                <select v-model.number="form.baths" type="text" class="input">
                    <option :value="null">Baths</option>
                </select>
            </Box>
            <Box class="flex flex-nowrap items-center gap-2">
                <input v-model.number="form.area_from" type="number" class="input" placeholder="area from" step="10"/>
                <input v-model.number="form.area_to" type="number" class="input" placeholder="area to" step="5"/>
            </Box>
            <Box class="flex gap-2 py-3 px-1">
                <button type="submit" class="border-2 p-2 rounded-xl border-gray-600 hover:bg-indigo-600">Filter</button>
                <button type="button" @click="clear" class="border-2 p-2 rounded-xl border-gray-600 hover:bg-indigo-600">Clear</button>
                <!-- <Link type="reset" href="/listing" class="border-2 p-2 rounded-xl border-gray-600">Clear</Link> --> <!-- senza il preserve-state pulisce l'url -->
            </Box>
        </div>
    </form>
</template>
<script setup>
import {Link, router, useForm} from '@inertiajs/vue3'
import Box from "../../../../Components/UI/Box.vue";
const props = defineProps({
    filters: {
        type: Object,
        default: () => ({})
    }
})

const form = useForm({
    price_from: props.filters.price_from,
    price_to: props.filters.price_to,
    beds: props.filters.beds,
    baths: props.filters.baths,
    area_from: props.filters.area_from,
    area_to: props.filters.area_to
})

const clear = () => {
    form.price_from = null
    form.price_from = null
    form.price_from = null
    form.price_from = null
    form.price_from = null
    router.get('/listing') //pulisce il form prima di inviare la get
}

const filter = () => form.get('/listing');
</script>
