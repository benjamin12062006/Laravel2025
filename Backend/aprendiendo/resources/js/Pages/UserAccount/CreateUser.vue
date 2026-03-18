<template>
  <form @submit.prevent="register" class="max-w-md mx-auto mt-16 p-7 rounded-lg bg-white dark:bg-gray-900 shadow-lg">
    <div class="space-y-6">
        <div>
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" class="form-input" v-model="form.name" />
            <div v-if="form.errors.name" class="input-error text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
        </div>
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
            <label for="password_confirmation" class="form-label">Confirmar Password</label>
            <input type="password" id="password_confirmation" class="form-input" v-model="form.password_confirmation" />
            <div v-if="form.errors.password_confirmation" class="input-error text-red-500 text-sm mt-1">{{ form.errors.password_confirmation }}</div>
        </div>
        <div>
            <button class="form-button" type="submit">Crear Cuenta</button>
            <Link class="form-link flex items-center justify-center mt-4" :href="route('login')">Ya tienes cuenta, Logeate</Link>
        </div>
    </div>
  </form>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null,
});

const register = () => form.post(route('user-account.store'));
</script>