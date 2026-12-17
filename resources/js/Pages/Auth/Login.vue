<template>
    <div class="p-10">
        <form @submit.prevent="login">
            <Box class="flex flex-col w-1/2 mx-auto p-10 gap-2">
                <div class="text-5xl text-indigo-400 mb-4">Login</div>
                <div>
                    <label for="email" class="label">E-mail (username)</label>
                    <input v-model="form.email" type="text" id="email" name="email" class="input"/>
                    <div v-if="form.errors.email" class="input-error">{{ form.errors.email }}</div>
                </div>
                <div class="">
                    <label for="password" class="label">Password</label>
                    <input v-model="form.password" type="password" id="password" name="password" class="input"/>
                    <div v-if="form.errors.password" class="input-error">{{ form.errors.password }}</div>
                </div>

                <div class="flex flex-row items-center gap-2">
                    <input v-model="form.remember" type="checkbox" id="remember" name="remember" class="input w-0.5"/>
                    <div class="text-sm text-gray-300">remember me?</div>
                </div>
                <div class="">
                    <button class="btn-primary w-full mt-1" type="submit">Login</button>
                </div>
                <div class="text-center text-gray-500">
                    not registered yet? <Link :href="route('register.view')" class="text-blue-600">register now!</Link>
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
        password: null,
        remember:false,
    })
    const login = () => form.post(route('login'))
</script>
