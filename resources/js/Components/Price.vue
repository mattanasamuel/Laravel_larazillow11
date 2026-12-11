<template>
    <span>{{ formattedPrice }}</span>
</template>

<script setup>
import {computed} from 'vue'
import {countries} from '@/data/countries.js'
    const props = defineProps({
        price: [Number, String],
        country: {
            type: String,
            required: true,
            validator(value) {
                return Object.keys(countries).includes(value.toUpperCase())
            }
        }

    })

const countryData = computed( () => countries[props.country])

const formattedPrice = computed(
    () => Number(props.price).toLocaleString(countryData.value.locale, {
        style: 'currency',
        currency: countryData.value.currency,
        maximumFractionDigits: 0
    })
)

</script>
