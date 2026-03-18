<template>
    <span class="text-lg font-bold">
        ${{  Number(amount).toLocaleString('es-ES', {
             style: 'currency',
             currency: 'EUR',
         }) }}
    </span>

</template>


<script setup >
defineProps({
    amount: {
        type: [Number, String],
        required:true
    }
})
</script>