<template>
    <div class="listing-space">
        {{ listing.beds }} bds | {{ listing.baths }} ba | {{ listing.area }} m²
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
