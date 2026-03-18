<template>
    <div class="mb-4">
        <Link :href="route('realtro.listings.index')">Go back Listings</Link>
    </div>

    <section class="flex flex-col md:grid md:grid-cols-12 gap-4"> 
        <div class="md:col-span-5">
            <BoxCagada>
                <template #headerCagada>Basic Info</template>
                <Price :amount="listings.price" class="text-2xl font-bold" />
                <ListingSpace :listing="listings" class="text-lg" />
                <ListingAddress :listing="listings" class="text-gray-500"/>
            </BoxCagada>
        </div>
        <div class="md:col-span-7 flex-col-reverse">
            <BoxCagada v-if="!hasOffers" class="flex items-center">
                <div class="w-full text-center font-medium text-gray-500">
                    No offers
                    <!-- <button class="btn btn-danger">Bootstrap</button> -->
                </div>
            </BoxCagada>
            <div class="md:col-span-7 flex flex-col gap-4" v-else>
                <Offer v-for="offer in listings.offers" 
                    :key="offer.id"
                    :offer="offer"
                    :listing-price="listings.price"
                    :is-sold="listings.sold_at !== null"
                ></Offer>
            </div>
        </div>
    </section>
</template>


<script setup>
import BoxCagada from '@/Components/UI/BoxCagada.vue';
import Price from '@/Components/UI/Price.vue';
import ListingSpace from '@/Components/ListingSpace.vue';
import ListingAddress from '@/Components/ListingAddress.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import Offer from './Show/Offer.vue';





const props = defineProps({
    listings: Object
});

const hasOffers = computed(
    () => props.listings.offers?.length ,
)


</script>