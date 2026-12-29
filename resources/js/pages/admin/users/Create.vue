<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import UserForm from '@/components/admin/users/UserForm.vue';
import { create, index, store } from '@/routes/admin/users';

defineProps<{ roles: { id: number; name: string }[] }>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Usuarios', href: index() },
            { title: 'Nuevo usuario', href: create() },
        ],
    },
});
</script>

<template>
    <Head title="Nuevo usuario" />

    <div class="p-4">
        <UserForm :action="store()" :roles="roles" submit-label="Crear usuario" />
    </div>
</template>