<template>
    <form action="">
        <div class="mb-4 mt-4 flex flex-wrap gap-2">
            <div class="flex flex-nowrap items-center gap-2">
                <input 
                    v-model="filterForms.deleted"
                    id="deleted" 
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-indigo-300 focus:ring-indigo-500"
                />
                <label for="deleted">Deleted</label>
            </div>
            <div>
                <select name="" id="" class="input-field-l w-24" v-model="filterForms.by">
                    <option value="created_at">Added</option>
                    <option value="price">Price</option>

                </select>
                <select name="" id="" class="input-field-r w-24" v-model="filterForms.order">
                    <option v-for="option in sortOption " :key="option.value" :value="option.value">{{ option.label }}</option>
                </select>
            </div>
        </div>
    </form>
</template>

<script setup>
import { reactive, watch,computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';


const sortLabels = { // se crea un objeto llamado sortLabels que contiene las opciones de ordenamiento
    created_at: [{
        label: 'Latest',
        value: 'desc',
    },
    {
        label: 'Oldest',
        value: 'asc',
    }
    ],
    price: [{
        label: 'Pricey',
        value: 'asc',
    },
    {
        label: 'Cheapest',
        value: 'desc',
    }]
}
const sortOption = computed( (params) => sortLabels[filterForms.by]) // hace que se obtenga el valor de sortLabels[filterForms.by] y se almacene en sortOption
// watch hace que cuando cambie el valor de deleted, se haga una petición a la ruta especificadav
const props = defineProps({
    filters: Object,
})

const filterForms = reactive({
    deleted: props.filters.deleted || false, 
    by: props.filters.by || 'created_at', 
    order: props.filters.order || 'desc',
})

watch( 
    filterForms, debounce(
        () => router.get(
            route('realtro.listings.index'),
            filterForms,
            {
                preserveState: true,
                replace: true,
            }
        ),1000
    )
)

</script>