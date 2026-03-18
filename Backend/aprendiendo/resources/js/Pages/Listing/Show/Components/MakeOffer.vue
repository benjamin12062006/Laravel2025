<template>

    <BoxCagada>
        <template #headerCagada>
            <h2>Hacer una oferta</h2>
        </template>
        <div>
            <form @submit.prevent="makeoffer" action="">
                <input type="text"  v-model.number="form.amount" class="input" name="" id="">
                <input v-model.number="form.amount" type="range" :min="min" :max="max" step="10000"
                    class="w-full bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700" />

                <button class="btn-outline w-full mt-2 text-sm" type="submit">Hacer una oferta</button>
            </form>
        </div>
        <div class="flex justify-between text-gray-400 mt-2">
            <div>Difference</div>
            <div>
                <Price :amount="Difference"/>
            </div>
        </div>
    </BoxCagada>
</template>
<script setup>
import BoxCagada from '@/Components/UI/BoxCagada.vue';
import Price from '@/Components/UI/Price.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import {debounce} from 'lodash';

const props = defineProps({
    listingId : Number,
    price: Number
})
const form = useForm({
    amount: props.price,
})
const makeoffer = () => form.post( 
    route('listings.offers.store', {
        listing: props.listingId
    }),
    {
        preserveScroll: true,
        preserveState: true
    }
)
const min = computed(() => Math.round(props.price / 2));
const max = computed(() => Math.round(props.price * 2));
const Difference = computed(() => form.amount - props.price);

const emit  = defineEmits(['offerUpdated']); // 🔥 PASO 1: Declara que este componente puede emitir un evento llamado 'offerUpdated' 

// 🔥 PASO 2: Observa cambios en form.amount y emite el evento al componente padre
watch(
    () => form.amount, // 👀 Observa esta variable
    debounce((value) => { // 🚀 Cuando cambie, espera 200ms y ejecuta esta función
        emit('offerUpdated', value); // 📡 Envía el nuevo valor al componente padre
    }, 200)
) // ⏱️ debounce evita enviar demasiados eventos (solo después de 200ms sin cambios)
</script>