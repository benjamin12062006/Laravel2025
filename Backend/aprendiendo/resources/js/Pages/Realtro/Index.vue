<template>
    <div class="text-white">
        <h1 class="text-2xl font-bold mb-4">Realtro Listings</h1>
        <section class="mb-6">
            <RealtorFilters :filters="filters" />
        </section>
        <section v-if="listings.data.length" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6   ">
            <div v-for="listing in listings.data" :key="listing.id" class="bg-gray-800 p-4 rounded-lg flex flex-col md:flex-row gap-2 md:items-center justify-between" :class="{'dark:opacity-50':listing.deleted_at}">
                <div class="text-white">
                    <div class="" v-if="listing.sold_at">
                        <span class="text-green-400 font-bold">Sold</span>
                    </div>
                    <div class="mb-2">
                        <span class="text-lg font-bold">#{{ listing.id }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="text-gray-300">{{ listing.city }}, {{ listing.state }}, {{ listing.country }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="text-green-400 font-bold">${{ listing.price }}</span>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span>{{ listing.beds }} beds, {{ listing.baths }} baths</span>
                    </div>
                </div>
                <section>
                    <div class="flex items-center gap-1 text-gray-600 dark:text-gray-300">
                        <a class="btn-outline text-x font-medium " :href="route('listings.show', { listing: listing.id })" target="_blank">Preview</a>
                        <Link class="btn-outline text-x font-medium " :href="route('realtro.listings.edit', { listing: listing.id })">Edit</Link>
                        <Link v-if="!listing.deleted_at" class="btn-outline text-x font-medium" :href="route('realtro.listings.destroy', { listing: listing.id })" as="button" method="delete">Delete</Link>

                        <Link v-else class="btn-outline text-x font-medium" :href="route('realtro.listings.restore', { listing: listing.id })" as="button" method="put">Restore</Link>

                    </div>
                    
                    <div class="mt-2">
                        <Link class="btn-outline text-x font-medium" :href="route('realtro.listings.images.create', { listing: listing.id })">Images {{ listing.images_count }}</Link>

                    </div>
                    <div class="mt-2">
                        <Link class="btn-outline text-x font-medium" :href="route('realtro.listings.show', { listing: listing.id })">Offers {{ listing.offers_count }}</Link>

                    </div>
                </section>
            </div>
        </section>
        <EmptyState v-else>No listings found</EmptyState>
        <section v-if="listings.data.length" class="w-full flex justify-center items-center mt-4 mb-4">
            <Pagination :links="listings.links" />
        </section>
    </div>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
import RealtorFilters from "./Index/Components/RealtorFilters.vue";
import Pagination from "@/Components/UI/Pagination.vue";
import EmptyState from "@/Components/UI/EmptyState.vue";

defineProps({
    listings: Object,
    filters: Object,
})
</script>