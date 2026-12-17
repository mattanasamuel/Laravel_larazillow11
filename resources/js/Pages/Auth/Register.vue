<template>
    <div class="p-10">
        <form @submit.prevent="register">
            <Box class="flex flex-col w-1/2 mx-auto p-10 gap-2">
                <div class="text-5xl text-indigo-400 mb-4">Register</div>
                <div>
                    <label for="email" class="label">E-mail</label>
                    <input v-model="form.email" type="text" id="email" placeholder="will be also your username" name="email" class="input"/>
                    <div v-if="form.errors.email" class="input-error">{{ form.errors.email }}</div>
                </div>
                <div>
                    <label for="name" class="label">Name</label>
                    <input v-model="form.name" type="text" id="name" placeholder="How you like to be called" name="name" class="input"/>
                    <div v-if="form.errors.name" class="input-error">{{ form.errors.name }}</div>
                </div>
                <div class="">
                    <label for="password" class="label">Password</label>
                    <input v-model="form.password" type="password" id="password" name="password" class="input"/>
                    <div v-if="form.errors.password" class="input-error">{{ form.errors.password }}</div>
                </div>
                <div class="">
                    <label for="password" class="label">Verify the password</label>
                    <input v-model="form.password_confirmation" type="password" id="password_confirmation" name="password_confirmation" class="input"/>
                </div>
                <div class="mt-2">
                    <button class="btn-primary w-full mt-1" type="submit">Register</button>
                </div>
                <div class="text-center text-gray-500">
                    already registered? <Link :href="route('login.view')" class="text-blue-600">login then</Link>
                </div>
            </Box>
        </form>
    </div>
</template>

<script setup>
import {Link, useForm} from "@inertiajs/vue3";
import Box from "../../Components/UI/Box.vue";

const form = useForm({
    email: null,
    name: null,
    password: null,
    password_confirmation: null,
    remember:false,
})
const register = () => form.post(route('register'))
</script>
