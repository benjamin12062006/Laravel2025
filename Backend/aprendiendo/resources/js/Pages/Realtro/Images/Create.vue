<template>
    <BoxCagada>
        <template #headerCagada>Upload Images</template>
        <form @submit.prevent="upload">
            <section class="flex  items-center gap-2 my-4">
                <input class="border rounded-md file:px-4 file:py-2 border-gray-200 dark:border-gray-600 file:bg-gray-800 file:text-white file:border-none file:rounded-md file:cursor-pointer file:hover:bg-gray-700 file:transition-all"
                 type="file" multiple name="images[]" @input="addFiles">
                <button type="submit" class="btn-outline disabled:opacity-25 disabled:cursor-not-allowed" :disabled="!canUpload">Upload</button>
                <button type="reset" class="btn-outline" @click="reset">Reset</button>
            </section>
            <div v-if="form.errors" class="input-error">
                <div v-for="(error, index) in form.errors" :key="index">
                    {{ error }}
                </div>
            </div>
        </form>
    </BoxCagada>
    <BoxCagada v-if="listing.images.length">
        <template #headerCagada>Uploaded Images</template>
        <section class="mt-4 grid grid-cols-3 gap-4">
            <div v-for="image in listing.images" :key="image.id" class="flex flex-col justify-between" >
                <img :src="image.src" class="rounded-md">
                <Link :href="route('realtro.listings.images.destroy', {listing: props.listing.id, image: image.id})"
                    method="delete"
                    as="button"
                    class="mt-2 btn-outline text-x font-medium"
                >Delete</Link>
            </div>
        </section>
    </BoxCagada>
</template>

<script setup>
import BoxCagada from '@/Components/UI/BoxCagada.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import NProgress from 'nprogress';
import { defineProps } from 'vue';


const props = defineProps({
    listing: Object,
})

router.on('progress',(e)=>{
    if(e.detail.progress.percentage === 0){
        NProgress.set((e.detail.progress.percentage / 100)*0.9)
    }
})

const form = useForm({
    images: [],
})


const upload = () => {
    form.post(
        route('realtro.listings.images.store', {listing: props.listing.id}),
        {
            onSuccess: () => {
                reset(); // Llamar reset después del éxito
            }
        }
    );
}
const  canUpload = computed(()=> form.images.length); // Verifica si hay imágenes para subir
const addFiles = (event) => {
    form.images = [...event.target.files];
}

const reset = () => {
    // 1. Resetea el formulario de Inertia
    form.reset('images');
}
</script>