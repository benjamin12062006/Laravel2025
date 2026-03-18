<template>
    <h1 class="text-3xl mb-4">Your Notifications</h1>
    <section v-if="notifications.data.length" class="text-gray-700 dark:text-gray-400">
        <div class=" border-b border-gray-200 dark:border-gray-800 py-4 flex justify-between items-center" v-for="notification in notifications.data" :key="notification.id">
            <div>
                <span v-if="notification.type === 'App\\Notifications\\OfferMade'">
                    Offer <Price :amount="notification.data.amount" /> for
                    <Link 
                        class="text-indigo-600 dark:text-indigo-400 font-medium hover:underline"
                        :href="route('realtro.listings.show',{listing: notification.data.listing_id})">Listing</Link> was made
                </span>
            </div>
            <div>
                <Link 
                    :href="route('notification.seen', {notification: notification.id})" 
                    method="put"
                    as="button"
                v-if="!notification.read_at" class="btn-outline text-sm text-gray-500">Mark as read</Link>
            </div>
        </div>
    </section>
    <EmptyState v-else>No notifications yet!</EmptyState>
    <section v-if="notifications.data.length" class="w-full flex justify-center mt-8 mb-8">
        <Pagination :links="notifications.links" />
    </section>
</template>

<script setup>
import EmptyState from "@/Components/UI/EmptyState.vue";
import Pagination from "@/Components/UI/Pagination.vue";
import Price from "@/Components/UI/Price.vue";
import { usePage, Link } from "@inertiajs/vue3";


const page = usePage();


defineProps({
    notifications: Object
})
</script>