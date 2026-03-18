<template>
    <div>
        <Box variant="field" :size="fieldSize">
            <label
                :for="name"
                class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300"
            >
                {{ label }}
            </label>
            <input
                :id="name"
                :type="type"
                :name="name"
                :value="value"
                @input="
                    $emit(
                        'update:value',
                        type === 'number'
                            ? Number($event.target.value)
                            : $event.target.value
                    )
                "
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white border-gray-300 text-gray-900 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
            />
            <div v-if="error" class="text-red-500 text-sm mt-1">
                {{ error }}
            </div>
        </Box>
    </div>
</template>

<script setup>
import Box from "./Box.vue";

defineProps({
    label: String,
    name: String,
    type: { type: String, default: "text" },
    value: [String, Number],
    error: String,
    theme: String,
});

defineEmits(["update:value"]);

const fieldSize = "medium";
</script>
