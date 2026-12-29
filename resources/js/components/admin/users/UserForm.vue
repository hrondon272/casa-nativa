<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { RouteDefinition } from '@/wayfinder';

const props = defineProps<{
    action: RouteDefinition<'post' | 'put'>;
    roles: { id: number; name: string }[];
    user?: { id: number; name: string; email: string; roles: number[] };
    submitLabel: string;
}>();

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    password: '',
    password_confirmation: '',
    roles: [...(props.user?.roles ?? [])] as number[],
});

function toggleRole(id: number, checked: boolean | 'indeterminate') {
    form.roles =
        checked === true
            ? [...form.roles, id]
            : form.roles.filter((roleId) => roleId !== id);
}

function submit() {
    form.submit(props.action, {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <form class="max-w-xl space-y-6" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nombre</Label>
            <Input id="name" v-model="form.name" required />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="email">Correo</Label>
            <Input id="email" v-model="form.email" type="email" required />
            <InputError :message="form.errors.email" />
        </div>

        <div class="grid gap-2">
            <Label for="password">Contraseña</Label>
            <Input
                id="password"
                v-model="form.password"
                type="password"
                autocomplete="new-password"
                :required="!user"
                :placeholder="user ? 'Déjala vacía para conservar la actual' : ''"
            />
            <InputError :message="form.errors.password" />
        </div>

        <div class="grid gap-2">
            <Label for="password_confirmation">Confirmar contraseña</Label>
            <Input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                autocomplete="new-password"
                :required="!user"
            />
        </div>

        <div class="grid gap-3">
            <Label>Roles</Label>
            <div v-for="role in roles" :key="role.id" class="flex items-center gap-2">
                <Checkbox
                    :id="`role-${role.id}`"
                    :model-value="form.roles.includes(role.id)"
                    @update:model-value="(checked) => toggleRole(role.id, checked)"
                />
                <Label :for="`role-${role.id}`">{{ role.name }}</Label>
            </div>
            <InputError :message="form.errors.roles" />
        </div>

        <Button type="submit" :disabled="form.processing">{{ submitLabel }}</Button>
    </form>
</template>