<template>

        <div class="flex flex-col items-center justify-center min-h-screen ">
            <div class="text-3xl font-bold text-gray-800 mb-6">SHOW</div>
            <Link
                href="/Index"
                class="px-6 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700 transition"
            >
                Main Page
            </Link>
        </div>
</template>
<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>