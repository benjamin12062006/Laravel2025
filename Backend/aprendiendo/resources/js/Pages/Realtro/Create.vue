<template>
    <Container class="container-base">
        <Box variant="form" :size="formSize">
            <form @submit.prevent="create" class="space-y-4">
                <SimpleCard :type="cardType" :theme="themeMode">
                    <template #title>
                        <Box variant="header" :size="headerSize">
                            <h2 class="title-main">Crear Nueva Propiedad</h2>
                        </Box>
                    </template>
                    <template #content>
                        <Box variant="fields" :size="fieldsSize">
                            <div class="form-grid">
                                <FormField
                                    v-for="field in formFields"
                                    :key="field.name"
                                    :label="field.label"
                                    :name="field.name"
                                    :type="field.type"
                                    :value="form[field.name]"
                                    :error="form.errors[field.name]"
                                    :theme="themeMode"
                                    @update:value="form[field.name] = $event"
                                />
                            </div>
                            <Box variant="actions" :size="actionSize">
                                <button type="submit" class="form-button">
                                    Crear Propiedad
                                </button>
                            </Box>
                        </Box>
                    </template>
                </SimpleCard>
            </form>
        </Box>
    </Container>
</template>

<script setup>
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import Container from "@/Components/UI/Container.vue";
import SimpleCard from "@/Components/UI/SimpleCard.vue";
import Box from "@/Components/UI/Box.vue";
import FormField from "@/Components/UI/FormField.vue";

const cardType = "form";
const themeMode = "auto";
const formSize = "large";
const headerSize = "medium";
const fieldsSize = "large";
const actionSize = "small";

const form = useForm({
    beds: 0,
    baths: 0,
    area: 0,
    city: null,
    state: null,
    country: null,
    street: null,
    price: 0,
});

const formFields = [
    { name: "beds", label: "Camas", type: "number" },
    { name: "baths", label: "Baños", type: "number" },
    { name: "area", label: "Área", type: "number" },
    { name: "city", label: "Ciudad", type: "text" },
    { name: "state", label: "Estado", type: "text" },
    { name: "country", label: "País", type: "text" },
    { name: "street", label: "Calle", type: "text" },
    { name: "price", label: "Precio", type: "number" },
];

const create = () => form.post(route("realtro.listings.store"));
</script>
