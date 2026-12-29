<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import CustomerForm from "@/components/admin/customers/CustomerForm.vue";
import { index, update } from "@/routes/admin/customers";
import type { CustomerFormData } from "@/types/customer";

defineProps<{ customer: CustomerFormData & { id: number } }>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: "Clientes", href: index() }],
    },
});
</script>

<template>
    <Head title="Editar cliente" />

    <div class="p-4">
        <CustomerForm
            :action="update(customer.id)"
            :customer="customer"
            submit-label="Guardar cambios"
        />
    </div>
</template>
