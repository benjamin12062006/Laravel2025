<template>
    <div class="listing-address">
        {{ listing.street }}, {{ listing.city }}
    </div>
</template>

<script setup>
const props = defineProps({
    listing: {
        type: Object,
        required: true
    }
})
</script>
