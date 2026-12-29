<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import UserForm from '@/components/admin/users/UserForm.vue';
import { index, update } from '@/routes/admin/users';

defineProps<{
    user: { id: number; name: string; email: string; roles: number[] };
    roles: { id: number; name: string }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Usuarios', href: index() }],
    },
});
</script>

<template>
    <Head title="Editar usuario" />

    <div class="p-4">
        <UserForm
            :action="update(user.id)"
            :user="user"
            :roles="roles"
            submit-label="Guardar cambios"
        />
    </div>
</template>