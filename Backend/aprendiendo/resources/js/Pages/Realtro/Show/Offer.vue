<template>
    <BoxCagada>
        <template #headerCagada>
            <h2>Offer #{{  offer.id }} <span v-if="offer.accepted_at" class="dark:bg-green-900 dark:text-green-200 bg-green-900 p-1 rounded-md uppercase ml-2">accepted</span></h2>
        </template>

        <section class="flex items-center justify-between">
            <div>
                <Price :amount="offer.amount" class="text-xl"/>
                <div class="text-gray-500">
                    Difference: <Price :amount="difference" />
                </div>
                <div class="text-gray-500 text-sm">
                    Made by {{ offer.bidder.name }}
                </div>
                <div class="text-gray-500 text-sm">
                    Made on {{ madeOn }}
                </div>
            </div>
            <div>
                <Link v-if="!isSold"
                    :href="route('realtro.offer.accept', {offer: offer.id})"
                    method="put"
                    class="btn-outline text-sm font-medium" as="button">Accept Offer</Link>
            </div>
        </section>

    </BoxCagada>

</template>


<script setup>
import BoxCagada from '@/Components/UI/BoxCagada.vue';
import Price from '@/Components/UI/Price.vue';
import { computed, defineProps } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    offer: Object,
    listingPrice: Number, 
    isSold: Boolean
});

const difference = computed(  // computed se encarga en palabra tecnicas de: "reactividad"
   () => props.offer.amount - props.listingPrice
);
console.log('difference', difference.value);

const madeOn = computed(
    () => new Date(props.offer.created_at).toLocaleDateString()
)
// const notSold = computed(
//     () => !props.offer.accepted_at && !props.offer.rejected_at
// )
</script>