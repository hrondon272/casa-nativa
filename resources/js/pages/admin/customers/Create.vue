<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import CustomerForm from "@/components/admin/customers/CustomerForm.vue";
import { create, index, store } from "@/routes/admin/customers";

defineOptions({
    layout: {
        breadcrumbs: [
            { title: "Clientes", href: index() },
            { title: "Nuevo cliente", href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Nuevo cliente" />

    <div class="p-4">
        <CustomerForm :action="store()" submit-label="Crear cliente" />
    </div>
</template>
