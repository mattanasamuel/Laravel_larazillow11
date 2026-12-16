<template>
    <form @submit.prevent="create()">
        <div class="grid grid-cols-6 gap-4">
            <div class="col-span-2">
                <label class="label">Beds</label>
                <input v-model.number="form.beds" type="text" class="input" />
                <InputError :message="form.errors.beds" />
            </div>

            <div class="col-span-2">
                <label class="label">Baths</label>
                <input v-model.number="form.baths" type="text" class="input" />
                <InputError :message="form.errors.baths" />
            </div>

            <div class="col-span-2">
                <label class="label">Area</label>
                <input v-model="form.area" type="text" class="input" />
                <InputError :message="form.errors.area" />
            </div>

            <div class="col-span-4">
                <label class="label">City</label>
                <input v-model="form.city" type="text" class="input" />
                <InputError :message="form.errors.city" />
            </div>

            <div class="col-span-2">
                <label class="label">Post Code</label>
                <input v-model.number="form.code" type="text" class="input" />
                <InputError :message="form.errors.code" />
            </div>

            <div class="col-span-4">
                <label class="label">Street</label>
                <input v-model="form.street" type="text" class="input" />
                <InputError :message="form.errors.street" />
            </div>

            <div class="col-span-2">
                <label class="label">Street Nr</label>
                <input v-model.number="form.street_nr" type="text" class="input" />
                <InputError :message="form.errors.street_nr" />
            </div>

            <div class="col-span-6">
                <label class="label">Price</label>
                <input v-model.number="form.price" type="text" class="input" />
                <InputError :message="form.errors.price" />
            </div>

            <Link href="#" @click.prevent="create" class="btn-primary">Create</Link>
        </div>
    </form>
</template>

<script setup>

import {Link, router, useForm} from '@inertiajs/vue3'
import InputError from "../../Components/UI/InputError.vue";
    const form = useForm({ //i dati sono reattivi solo se accedo tramite il loro oggetto
        beds: 0,
        baths: 0,
        area: 0,
        city: null,
        code: '0000',
        street: null,
        street_nr: 0,
        price: '000000'
    })
    const create = () => form.post(route('listing.store')); //alla submit passo l'oggetto form alla rotta store

</script>

<style scoped>
label {
    margin-right: 2em;
}

div {
    padding: 2px
}

</style>
