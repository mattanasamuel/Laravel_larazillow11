<template>
    <div>
        <span class="font-bold">{{listing.beds}} beds</span><span class="text-gray-400"> | </span>
        &nbsp;<span class="font-bold">{{listing.baths}} baths</span>
        &nbsp;<div class="font-bold block">{{listing.area}} m<sup>2</sup></div>
    </div>
</template>

<script setup>
defineProps({
    listing: Object
})
</script>
