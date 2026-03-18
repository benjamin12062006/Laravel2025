<template>
    <form @submit.prevent="filter" class="mb-8 mt-4 flex flex-wrap gap-2">
        <div class="flex flex-nowrap items-center">
            <input v-model.number="fiterForm.priceFrom" type="text" placeholder="Price form" class="input-field-l w-30"/>
            <input v-model.number="fiterForm.priceTo" type="text" placeholder="Price to" class="input-field-r w-30"/>
        </div>
        <div class="flex flex-nowrap items-center">
            <select v-model.number="fiterForm.beds" class="input-field-l w-28" id="">
                <option :value="null">Beds</option>
                <option :value="n" v-for="n in 5" :key="n">{{ n }}</option>
                <option value="">6+</option>
            </select>
            <select v-model.number="fiterForm.baths" class="input-field-r w-28" id="">
                <option :value="null">Baths</option>
                <option :value="n" v-for="n in 5" :key="n">{{ n }}</option>
                <option value="">6+</option>
            </select>
        </div>
        <div class="flex flex-nowrap items-center">
            <input v-model.number="fiterForm.areaFrom" type="text" class="input-field-l w-28" placeholder="Area form"/>
            <input v-model.number="fiterForm.areaTo" type="text" class="input-field-r w-28" placeholder="Area to"/>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <button type="reset" @click="clear" class="btn-secondary">Clear</button>
    </form>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    filters: Object,
})

const fiterForm = useForm({
    priceFrom: props.filters.priceFrom || null,
    priceTo: props.filters.priceTo || null,
    beds: props.filters.beds || null,
    baths: props.filters.baths || null,
    areaFrom: props.filters.areaFrom || null,
    areaTo: props.filters.areaTo || null,
})

const filter = () =>{
    fiterForm.get(
        route('listings.index'),
        {
            preserveState:true, // preserca el estado de la pagina
            preserveScroll:true, // preserva el scroll de la pagina
        }
    );
}


const clear = () => {
    fiterForm.priceFrom = null;
    fiterForm.priceTo = null;
    fiterForm.beds = null;
    fiterForm.baths = null;
    fiterForm.areaFrom = null;
    fiterForm.areaTo = null;
    filter();    
}    
</script>
