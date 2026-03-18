<template>
    <div>
        <slot />
    </div>
</template>

<script setup>
defineProps({
    variant: String,
    size: String,
});
</script>
