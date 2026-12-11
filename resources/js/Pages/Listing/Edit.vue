<template>
    <form @submit.prevent="edit()">
        <div class="grid grid-cols-6 gap-4">
            <div class="col-span-2">
                <label class="label">Beds</label> <!-- v-model collega l'input al model reactive in script -->
                <input v-model.number="form.beds" type="text" class="input" />
                <div v-if="form.errors.beds" class="input-error">
                    {{ form.errors.beds }}
                </div>
            </div>

            <div class="col-span-2">
                <label class="label">Baths</label>
                <input v-model.number="form.baths" type="text" class="input" />
                <div v-if="form.errors.baths" class="input-error">
                    {{ form.errors.baths }}
                </div>
            </div>

            <div  class="col-span-2">
                <label class="label">Area</label>
                <input v-model="form.area" type="text" class="input" />
                <div v-if="form.errors.area" class="input-error">
                    {{ form.errors.area }}
                </div>
            </div>

            <div class="col-span-4">
                <label class="label">City</label>
                <input v-model="form.city" type="text" class="input" />
                <div v-if="form.errors.city" class="input-error">
                    {{ form.errors.city }}
                </div>
            </div>

            <div  class="col-span-2">
                <label class="label">Post Code</label>
                <input v-model.number="form.code" type="text" class="input" />
                <div v-if="form.errors.code" class="input-error">
                    {{ form.errors.code }}
                </div>
            </div>

            <div class="col-span-4">
                <label class="label">Street</label>
                <input v-model="form.street" type="text" class="input" />
                <div v-if="form.errors.street" class="input-error">
                    {{ form.errors.street }}
                </div>
            </div>

            <div class="col-span-2">
                <label class="label">Street Nr</label>
                <input v-model.number="form.street_nr" type="text" class="input" />
                <div v-if="form.errors.street_nr" class="input-error">
                    {{ form.errors.street_nr }}
                </div>
            </div>

            <div class="col-span-6">
                <label class="label">Price</label>
                <input v-model.number="form.price" type="text" class="input" />
                <div v-if="form.errors.price" class="input-error">
                    {{ form.errors.price }}
                </div>
            </div>

            <!--
            <div>
                <button type="submit" class="button border-2 border-blue-600 rounded-2xl py-1 px-3 text-center">Edit</button>
            </div>
            -->
            <Link href="#" @click.prevent="edit" class="btn-primary">Edit</Link>
        </div>
    </form>
</template>

<script setup>

import {Link, useForm} from '@inertiajs/vue3'
const props = defineProps({ //elenco i parametri che arrivano a questa view
    listing: Object,
})


const form = useForm({ //i dati sono reattivi solo se accedo tramite il loro oggetto
    beds: props.listing.beds,
    baths: props.listing.baths,
    area: props.listing.area,
    city: props.listing.city,
    code: props.listing.code,
    street: props.listing.street,
    street_nr: props.listing.street_nr,
    price: props.listing.price
})
const edit = () => form.put(route('listing.update', {listing: props.listing.id})); //oggetto form alla rotta store

</script>

<style scoped>
label {
    margin-right: 2em;
}

div {
    padding: 2px
}

</style>
