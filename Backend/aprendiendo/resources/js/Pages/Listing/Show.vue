<template>
    <Container class="container-base min-h-screen">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- Columna imagen -->
            <div class="flex flex-col h-full justify-start flex-1 lg:row-span-2">
                <div v-if="listing.images.length" class="card-base p-0 h-64 flex-1 flex overflow-hidden">
                    <div  class="grid grid-cols-2 gap-1 mb-0 pb-0">
                        <img v-for="image in listing.images" :src="image.src" :key="image.id"/>
                    </div>
                </div>
                <EmptyState class="card-base p-0 h-64 flex-1 flex overflow-hidden" v-else>No images</EmptyState>
            </div>
            <!-- Columna info: Propiedad -->
            <BoxCagada>
                <template #headerCagada>
                    Propiedad:
                </template>
                <div class="space-y-2">
                    <div>
                        Precio: ${{ Number(listing.price).toLocaleString() }}
                    </div>
                    <div>
                        Ubicación: {{ listing.city }}, {{ listing.state }}
                    </div>
                    <div>Dirección: {{ listing.street }}</div>
                    <div>Habitaciones: {{ listing.beds }}</div>
                    <div>Baños: {{ listing.baths }}</div>
                    <div>Área: {{ listing.area }} m²</div>
                </div>
            </BoxCagada>
            <!-- Columna info: Oferta -->
            <BoxCagada>
                <template #headerCagada>
                    Oferta:
                </template>
                <div>
                    <label  class="label">Interest rate ({{ interesRate }}%)</label>
                    <input v-model.number="interesRate"  type="range" min="0" max="30" step="0.1" class="w-full bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700"
                    />

                    <label  class="label">Duration ({{ duration }} years)</label>
                    <input v-model.number="duration" type="range" min="3" max="35" step="0.1" class="w-full bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700">

                    <div class="text-gray-600 dark:text-gray-400 mt-2">
                        <div class="text-gray-400">Your monthly payment</div>
                        <Price :amount="monthlyPayment"></Price>
                    </div>
                    <div class="mt-2 text-gray-500">
                        <div class="flex justify-between">
                            <div>Price</div>
                            <div>
                                <Price :amount="listing.price" class="font-medium"/>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <div>Total interest</div>
                            <div>
                                <Price :amount="totalInterest" class="font-medium"/>
                            </div>
                        </div>
                        <div class="flex justify-between">
                            <div> Total Paid </div>
                            <div>
                                <Price :amount="totalPaid" class="font-medium"/>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 🔥 PASO 3: Escucha el evento 'offerUpdated' del componente hijo -->
                <!-- Cuando MakeOffer emita 'offerUpdated', ejecuta: offer = $event -->
                <!-- $event contiene el valor que envió el componente hijo -->
                <MakeOffer 
                    @offerUpdated="offer = $event" 
                    v-if="user && !offerMade" 
                    :listingId="listing.id" 
                    :price="listing.price" 
                />

                <!-- ✅ CORREGIDO: Solo muestra OfferMade SI existe offerMade -->
                <OfferMade
                     v-if="user && offerMade" 
                    :offer="offerMade"
                />
            </BoxCagada>
        </div>       
    </Container>
</template>

<script setup>


import BoxCagada from "@/Components/UI/BoxCagada.vue";
import Container from "@/Components/UI/Container.vue";
import Price from "@/Components/UI/Price.vue";
import { useMonthlyPayment } from "@/composables/useMonthlyPayment";
import { computed, ref, watch } from "vue";
import MakeOffer from "./Show/Components/MakeOffer.vue";
import { usePage } from "@inertiajs/vue3";
import OfferMade from "./Show/Components/OfferMade.vue";
import EmptyState from "@/Components/UI/EmptyState.vue";


const interesRate = ref(2.5);
const duration = ref(24);
const props = defineProps({ 
    listing: Object,
    offerMade: Object
});

// 🔥 PASO 4: Variable reactiva que almacena el monto de la oferta actual
// Inicialmente es el precio de la propiedad
const offer = ref(props.listing.price);

const total = computed(() => Number(props.listing.price));

// 🔥 PASO 5: useMonthlyPayment recibe 'offer' como parámetro
// Cuando 'offer' cambie (por el evento del hijo), se recalculan automáticamente:
// - monthlyPayment (pago mensual)
// - totalInterest (interés total)
// - totalPaid (total pagado)
const { monthlyPayment, totalInterest, totalPaid } = useMonthlyPayment(offer, interesRate, duration);


const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success || null);

const user = computed(
    () => page.props.user,
)

</script>

