
<template>
    <div>
        {{listing.city}}, {{listing.street}} nr. {{listing.street_nr}}
    </div>
</template>

<script setup>
defineProps({
    listing: Object
})
</script>
