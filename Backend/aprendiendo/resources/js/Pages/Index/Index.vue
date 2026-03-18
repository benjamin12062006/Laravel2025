<template>
        <div class="flex flex-col items-center justify-center min-h-screen ">
            
            <div v-for="listing in listings" :key="listing.id">
                {{ listing.city }} - {{ listing.country }}
            </div>
        </div>

</template>
<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    listings: Array,
})
</script>