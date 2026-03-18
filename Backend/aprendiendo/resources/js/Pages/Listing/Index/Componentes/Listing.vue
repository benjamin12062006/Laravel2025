<template>
    <Box variant="info" :size="'large'">
        <div class="card-base">
            <div class="mb-1">
                Calle:
                <span class="font-semibold">{{ listing?.street }}</span>
            </div>
            <div class="mb-1 flex items-center gap-1">
                Precio:
                <span class="font-semibold">${{ listing?.price }}</span>
                <div class="text-xs text-gray-500">
                    <Price :amount="monthlyPayment" />
                </div>
            </div>
            <div class="flex gap-4 mt-2">
                <span>Camas:
                    <span class="font-semibold">{{ listing?.beds }}</span></span>
                <span>Baños:
                    <span class="font-semibold">{{ listing?.baths }}</span></span>
                <span>Área:
                    <span class="font-semibold">{{ listing?.area }} m²</span></span>
            </div>
        </div>
        <Box variant="actions" :size="'small'">
            <div class="action-buttons">
                <ActionButton :href="route('listings.show', { listing: listing.id })" variant="primary" label="Ver" />
            </div>
        </Box>
    </Box>
</template>

<script setup>
import Box from "@/Components/UI/Box.vue";
import ActionButton from "@/Components/UI/ActionButton.vue";
import Price from "@/Components/UI/Price.vue";
import { useMonthlyPayment } from "@/composables/useMonthlyPayment";

const props = defineProps({
    listing: { type: Object, required: true }
});
const { monthlyPayment } = useMonthlyPayment(props.listing.price, 0.1, 30);

</script>
