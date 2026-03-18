<template>
    <BoxCagada>
        <template #headerCagada>
            <h2>Oferta realizada</h2>
        </template>


        <!-- ✅ Protección adicional: solo muestra si offer existe -->
        <Price  :amount="offer.amount" class="text-2xl font-bold mb-4" />

        <section class="mt-2 flex flex-col md:flex-row justify-between text-gray-500">
            <div>Made on </div>
            <div class="font-medium">
                {{ offerMadeOn }}
            </div>

        </section>
    </BoxCagada>

</template>


<script setup>
import BoxCagada from '@/Components/UI/BoxCagada.vue';
import Price from '@/Components/UI/Price.vue';
import { computed } from 'vue';
const props = defineProps({
    offer: Object
})

const offerMadeOn = computed(() => {
    return new Date(props.offer.created_at).toLocaleDateString();
});
</script>
