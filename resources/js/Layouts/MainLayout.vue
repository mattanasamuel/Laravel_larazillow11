<template>
    <header class="border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-700 w-full">
        <div class="container mx-auto">
            <nav class="p-4 flex items-center justify-between">
                <div class="text-lg font-medium">
                    <Link :href="route('listing.index')">Listings</Link>
                </div>
                <div class="text-xl text-indigo-600 dark:text-indigo-300 font-bold text-center">
                    <Link :href="route('listing.index')">LaraZillow</Link>
                </div>
                <div class="text-lg font-medium flex items-center gap-5">
                    <div v-if="user" class="text-xl text-gray-500">{{user.name}}</div>
                    <Link :href="route('listing.create')" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-2 px-4 rounded-4xl">+</Link>
                    <Link v-if="user" :href="route('logout')" method="post" class="btn-primary border-red-500 hover:bg-red-600 hover:text-white cursor-auto">Logout</Link>
                    <Link v-else :href="route('login')" class="btn-primary border-indigo-600 hover:bg-indigo-500">Login</Link>
                </div>
            </nav>
        </div>
    </header>
    <main class="container content-center mx-auto p-4">
        <FlashMessage :message="banner.message" :type="banner.type" :key="banner.id"/> <!-- riutilizzabile come component -->
        <slot>Default value if content isn't provided</slot>
    </main>
</template>

<script setup>
import {Link, usePage} from '@inertiajs/vue3'
import {computed} from 'vue'
import FlashMessage from "../Components/UI/FlashMessage.vue";
const page = usePage();
const banner = computed(
    () => ({
        id: page.props.flash.id, //serve per forzare vue a rirenderizzare il banner
        message: page.props.flash.message,
        type: page.props.flash.type
    }))

const user = computed(() => page.props.user);

const canGoBack = window.history.length > 1;

const goBack = () => {
    window.history.back();
}

const goHome = () => get

</script>
