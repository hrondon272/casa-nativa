<script setup lang="ts">
import { Head, Link, usePage } from "@inertiajs/vue3";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";
import { dashboard } from "@/routes";
import { create, edit, index } from "@/routes/admin/users";
import DeleteUserDialog from "@/components/admin/users/DeleteUserDialog.vue";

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
            { title: "Dashboard", href: dashboard() },
            { title: "Usuarios", href: index() },
        ],
    },
});

const page = usePage();
</script>

<template>
    <Head title="Usuarios" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Usuarios</h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-muted-foreground"
                    >{{ users.total }} en total</span
                >
                <Button size="sm" as-child>
                    <Link :href="create()">Nuevo usuario</Link>
                </Button>
            </div>
        </div>

        <div
            class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Nombre</TableHead>
                        <TableHead>Correo</TableHead>
                        <TableHead>Roles</TableHead>
                        <TableHead>Creado</TableHead>
                        <TableHead class="text-right">Acciones</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="user in users.data" :key="user.id">
                        <TableCell class="font-medium">
                            {{ user.name }}
                        </TableCell>
                        <TableCell>{{ user.email }}</TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="role in user.roles"
                                    :key="role"
                                    variant="secondary"
                                >
                                    {{ role }}
                                </Badge>
                                <span
                                    v-if="user.roles.length === 0"
                                    class="text-xs text-muted-foreground"
                                >
                                    Sin rol
                                </span>
                            </div>
                        </TableCell>
                        <TableCell class="text-muted-foreground">
                            {{ user.created_at }}
                        </TableCell>
                        <TableCell class="text-right">
                            <Button variant="outline" size="sm" as-child>
                                <Link :href="edit(user.id)">Editar</Link>
                            </Button>
                            <DeleteUserDialog
                                v-if="user.id !== page.props.auth.user.id"
                                :user="user"
                            />
                        </TableCell>
                    </TableRow>

                    <TableRow v-if="users.data.length === 0">
                        <TableCell
                            colspan="5"
                            class="py-6 text-center text-muted-foreground"
                        >
                            No hay usuarios registrados.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div class="flex items-center justify-between text-sm">
            <span class="text-muted-foreground">
                Mostrando {{ users.from ?? 0 }} a {{ users.to ?? 0 }} de
                {{ users.total }}
            </span>
            <div class="flex gap-2">
                <Button
                    v-if="users.prev_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="users.prev_page_url">Anterior</Link>
                </Button>
                <Button
                    v-if="users.next_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="users.next_page_url">Siguiente</Link>
                </Button>
            </div>
        </div>
    </div>
</template>
