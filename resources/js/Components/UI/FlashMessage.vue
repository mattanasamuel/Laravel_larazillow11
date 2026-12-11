
<template>
    <div v-if="message && visible" :class="style">
        {{ message }}
    </div>
</template>

<script setup>
import {ref, watch, computed} from 'vue'
const props = defineProps({
    message: {
        type: [String, null],
        required: true
    },
    duration: {
        type: Number,
        default: 3000
    },
    type: {
        type: String,
        default: 'error',
        validator(value) {
            return ['success', 'error', 'warning'].includes(value);
        }
    }
})
const style = computed(() => {
    const base = 'mb-4 p-2 border rounded-md shadow-sm'
    switch(props.type){
        case 'success':
            return base + "mb-4 p-2 border rounded-md shadow-sm border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900";
        case 'error':
            return base + "mb-4 p-2 border rounded-md shadow-sm border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900";
        case 'warning':
            return base + "mb-4 p-2 border rounded-md shadow-sm border-yellow-200 dark:border-yellow-800 bg-yellow-50 dark:bg-yellow-900";
    }
})



const visible = ref(false)
let timeout = null
watch(
    () => props.message,
    (newValue) => {
        if(newValue) {
            visible.value = true
            clearTimeout(timeout)
            timeout = setTimeout(() => {
                visible.value = false
            }, props.duration)
        }
    }, {immediate: true}
)
</script>

