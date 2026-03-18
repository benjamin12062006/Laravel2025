<template>
    <div class="w-full h-64 overflow-hidden rounded-lg">
        <img
            :src="imageUrl || '/placeholder.jpg'"
            :alt="alt || 'Property Image'"
            class="w-full h-full object-cover"
        />
    </div>
</template>

<script setup>
defineProps({
    imageUrl: String,
    alt: String,
});
</script>
