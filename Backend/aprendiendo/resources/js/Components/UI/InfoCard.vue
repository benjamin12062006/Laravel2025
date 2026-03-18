<template>
    <Card>
        <div class="p-6">
            <div v-if="$slots.title" class="mb-4">
                <h3 class="text-xl font-semibold text-white">
                    <slot name="title" />
                </h3>
            </div>
            <div class="text-gray-300">
                <slot name="content" />
            </div>
        </div>
    </Card>
</template>

<script setup>
import Card from "./Card.vue";

defineProps({
    title: String,
});
</script>
