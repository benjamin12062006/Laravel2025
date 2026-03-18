<template>
    <Link
        v-if="href"
        :href="href"
        :method="method"
        :as="as"
        class="flex-1 font-semibold py-2 rounded text-center transition"
        :class="buttonClasses"
    >
        {{ label }}
    </Link>
    <button
        v-else
        class="flex-1 font-semibold py-2 rounded text-center transition"
        :class="buttonClasses"
        @click="$emit('click')"
    >
        {{ label }}
    </button>
</template>

<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    href: String,
    variant: String,
    theme: String,
    label: String,
    method: String,
    as: String,
});

defineEmits(["click"]);

const buttonClasses = computed(() => {
    const base = "px-4 py-2 rounded transition";
    const variants = {
        primary:
            "bg-blue-500 hover:bg-blue-600 text-white dark:bg-blue-600 dark:hover:bg-blue-700",
        secondary:
            "bg-yellow-400 hover:bg-yellow-500 text-white dark:bg-yellow-500 dark:hover:bg-yellow-600",
        danger: "bg-red-500 hover:bg-red-600 text-white dark:bg-red-600 dark:hover:bg-red-700",
    };
    return `${base} ${variants[props.variant] || variants.primary}`;
});
</script>
