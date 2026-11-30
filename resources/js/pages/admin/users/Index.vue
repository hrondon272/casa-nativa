<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import { index } from '@/routes/admin/users';

interface UserRow {
    id: number;
    name: string;
    email: string;
    roles: string[];
    created_at: string;
}

interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

defineProps<{
    users: Paginated<UserRow>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Usuarios', href: index() },
        ],
    },
});
</script>

<template>
    <Head title="Usuarios" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Usuarios</h1>
            <span class="text-sm text-muted-foreground">
                {{ users.total }} en total
            </span>
        </div>

        <div
            class="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full text-left text-sm">
                <thead class="border-b border-sidebar-border/70 text-muted-foreground dark:border-sidebar-border">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nombre</th>
                        <th class="px-4 py-3 font-medium">Correo</th>
                        <th class="px-4 py-3 font-medium">Roles</th>
                        <th class="px-4 py-3 font-medium">Creado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="user in users.data"
                        :key="user.id"
                        class="border-b border-sidebar-border/70 last:border-0 dark:border-sidebar-border"
                    >
                        <td class="px-4 py-3 font-medium">{{ user.name }}</td>
                        <td class="px-4 py-3">{{ user.email }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                <span
                                    v-for="role in user.roles"
                                    :key="role"
                                    class="rounded-full bg-muted px-2 py-0.5 text-xs font-medium"
                                >
                                    {{ role }}
                                </span>
                                <span
                                    v-if="user.roles.length === 0"
                                    class="text-xs text-muted-foreground"
                                >
                                    Sin rol
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ user.created_at }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between text-sm">
            <span class="text-muted-foreground">
                Mostrando {{ users.from ?? 0 }} a {{ users.to ?? 0 }} de
                {{ users.total }}
            </span>
            <div class="flex gap-2">
                <Link
                    v-if="users.prev_page_url"
                    :href="users.prev_page_url"
                    class="rounded-md border px-3 py-1.5 hover:bg-muted"
                >
                    Anterior
                </Link>
                <Link
                    v-if="users.next_page_url"
                    :href="users.next_page_url"
                    class="rounded-md border px-3 py-1.5 hover:bg-muted"
                >
                    Siguiente
                </Link>
            </div>
        </div>
    </div>
</template>
