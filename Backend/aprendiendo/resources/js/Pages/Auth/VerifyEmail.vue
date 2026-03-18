<template>
    you need to be verified first to access this page.
    <div>
        <Link
            :href="route('verification.send')"
            method="post"
            as="button"
            class="text-indigo-600 dark:text-indigo-400"
        >Resen verified Email</Link>
    </div>
</template>


<script setup>
import { Head , Link} from '@inertiajs/vue3';
</script>