<template>
  <form @submit.prevent="login" class="max-w-md mx-auto mt-16 p-7 rounded-lg bg-white dark:bg-gray-900 shadow-lg">
    <div class="space-y-6">
        <div>
            <label for="email" class="form-label">E-mail (username)</label>
            <input type="text" id="email" class="form-input" v-model="form.email" />
            <div v-if="form.errors.email" class="input-error text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
        </div>
        <div>
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" class="form-input" v-model="form.password" />
            <div v-if="form.errors.password" class="input-error text-red-500 text-sm mt-1">{{ form.errors.password }}</div>
        </div>
        <div>
            <button class="form-button" type="submit">Login</button>
            <Link class="form-link flex items-center justify-center mt-4" :href="route('user-account.create')">Create an account</Link>
        </div>
    </div>
  </form>
</template>

<script setup >
import { useForm, Link } from "@inertiajs/vue3";


const form = useForm({
    email: null,
    password: null,
})



const login = () => form.post(route('login.store'));
console.log(form.errors.email, form.errors.password);
</script>