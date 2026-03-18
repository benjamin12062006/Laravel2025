<template>
    <div class="min-h-screen flex flex-col bg-gray-900 text-white">
        <nav
            class="shadow px-6 py-4 flex gap-4 bg-gray-800/80 backdrop-blur border-b border-gray-700"
        >
            <div class="flex w-full items-center">
                <div class="flex gap-4">
                    <Link
                        href="/listings"
                        class="font-semibold text-blue-400 hover:text-blue-300 transition"
                    >Listado</Link>
                    <Link
                        :href="route('realtro.listings.create')"
                        class="font-semibold text-blue-400 hover:text-blue-300 transition"
                    >Crear</Link>
                </div>
                <div class="ml-auto flex items-center gap-4" v-if="user">
                    <Link :href="route('notification.index')" class="text-gray-500 relative pr-2 py-2 text-lg">
                        🔔
                        <div v-if="notificationCount > 0" class="absolute right-0 top-0 w-5 h-5 bg-red-700 dark:bg-red-400 text-white border border-white dark:border-gray-900 rounded-full text-xs text-center">
                            {{ notificationCount }}
                        </div>
                    </Link>
                    <Link class="text-sm text-gray-200" :href="route('realtro.listings.index')">{{ user.name }}</Link>
                    <Link as="button" :href="route('logout')" method="delete" class="text-sm text-red-400 hover:text-red-300 font-semibold transition bg-transparent border-none p-0">
                        Logout
                    </Link>
                </div>
                <div v-else class="ml-auto text-sm text-gray-400 flex items-center gap-2">
                    <Link :href="route('login')">Sign-in</Link>
                    |
                    <div class=" text-gray-400">
                        <Link :href="route('user-account.create')">Register</Link>
                    </div>
                </div>
            </div>
        </nav>
        <div
            v-if="flashSuccess"
            class="bg-green-600 text-white p-4 text-center font-bold"
        >
            {{ flashSuccess }}
        </div>

        <!-- Eliminado x y y -->
        <main class="flex-1 p-6 bg-gray-900">
            <slot></slot>
        </main>
    </div>
</template>

<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";
const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success || null);


const user = computed(
    () => page.props.user,
)
const notificationCount = computed(
    () => Math.min(page.props.user?.notificationCount, 9)
)
</script>
