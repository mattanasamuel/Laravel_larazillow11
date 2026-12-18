<template>
    <div class="mb-8 mt-4 flex flex-wrap gap-2">
        <Box class="flex flex-nowrap items-center gap-2">
            <input type="number" class="input" placeholder="price from" step="1000"/>
            <input type="number" class="input" placeholder="price to" step="500"/>
        </Box>
        <Box class="flex flex-nowrap items-center gap-2 p-2">
            <select type="text" class="input">
                <option :value="null">Beds</option>
            </select>
            <select type="text" class="input">
                <option :value="null">Baths</option>
            </select>
        </Box>
        <Box class="flex flex-nowrap items-center gap-2">
            <input type="number" class="input" placeholder="area from" step="10"/>
            <input type="number" class="input" placeholder="area to" step="5"/>
        </Box>
        <Box class="flex gap-2 py-3 px-1">
            <button type="submit" class="border-2 p-2 rounded-xl border-gray-600">Filter</button>
            <button type="reset" class="border-2 p-2 rounded-xl border-gray-600">Clear</button>
        </Box>

    </div>
</template>
<script setup>

import Box from "../../../../Components/UI/Box.vue";
</script>
