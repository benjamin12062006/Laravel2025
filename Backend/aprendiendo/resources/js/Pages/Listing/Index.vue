<template>
    <Filerts :filters="filters"/>
    <Container class="container-base">
        <Box variant="grid" :size="gridSize">
            <div class="listing-grid">
                <SimpleCard
                    v-for="listing in listings.data"
                    :key="listing.id"
                    :type="cardType"
                    :theme="themeMode"
                >
                    <template #title>
                        <Box variant="header" :size="headerSize">
                            <div class="text-header">
                                <span>#{{ listing.id }}</span>
                                <span class="text-subtitle">
                                    {{ listing.city }}, {{ listing.state }},
                                    {{ listing.country }}
                                </span>
                            </div>
                        </Box>
                    </template>
                    <template #content>
                        <Listing :listing="listing" :theme-mode="themeMode" />
                    </template>
                </SimpleCard>
            </div>
            <div v-if="listings.data.length" class="w-full flex justify-center mt-4 mb-4">
                <Pagination :links="listings.links" />
            </div>
        </Box>
    </Container>
</template>

<script setup>
import Container from "@/Components/UI/Container.vue";
import SimpleCard from "@/Components/UI/SimpleCard.vue";
import Box from "@/Components/UI/Box.vue";
import ActionButton from "@/Components/UI/ActionButton.vue";
import Price from "@/Components/UI/Price.vue";
import Listing from "./Index/Componentes/Listing.vue";
import Pagination from "@/Components/UI/Pagination.vue";
import Filerts from "./Index/Componentes/Filerts.vue";

defineProps({
    listings: Object,
    filters: Object,
});

const cardType = "listing";
const themeMode = "auto";
const gridSize = "large";
const headerSize = "medium";
const infoSize = "large";
const actionSize = "small";
const deleteMethod = "delete";
const buttonType = "button";
</script>
