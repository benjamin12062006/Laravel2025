<template>
    <div>
        <div v-if="$slots.title">
            <slot name="title" />
        </div>
        <div v-if="$slots.content">
            <slot name="content" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    type: String,
    theme: String,
});
</script>
