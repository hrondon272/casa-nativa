<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { watchDebounced } from "@vueuse/core";
import { ref } from "vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";
import { dashboard } from "@/routes";
import { create, edit, index } from "@/routes/admin/customers";
import DeleteCustomerDialog from "@/components/admin/customers/DeleteCustomerDialog.vue";

interface CustomerRow {
    id: number;
    name: string;
    phone: string;
    email: string | null;
}

interface Paginated<T> {
    data: T[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    customers: Paginated<CustomerRow>;
    filters: { search: string };
    canDelete: boolean;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: "Dashboard", href: dashboard() },
            { title: "Clientes", href: index() },
        ],
    },
});

const search = ref(props.filters.search);

watchDebounced(
    search,
    (value) => {
        router.get(index.url(), value ? { search: value } : {}, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    },
    { debounce: 300 },
);
</script>

<template>
    <Head title="Clientes" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Clientes</h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-muted-foreground"
                    >{{ customers.total }} en total</span
                >
                <Button size="sm" as-child>
                    <Link :href="create()">Nuevo cliente</Link>
                </Button>
            </div>
        </div>

        <Input
            v-model="search"
            type="search"
            class="max-w-sm"
            placeholder="Buscar por nombre, correo o teléfono"
            aria-label="Buscar clientes"
        />

        <div
            class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Nombre</TableHead>
                        <TableHead>Teléfono</TableHead>
                        <TableHead>Correo</TableHead>
                        <TableHead class="text-right">Acciones</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="customer in customers.data"
                        :key="customer.id"
                    >
                        <TableCell class="font-medium">
                            {{ customer.name }}
                        </TableCell>
                        <TableCell>{{ customer.phone }}</TableCell>
                        <TableCell class="text-muted-foreground">
                            {{ customer.email ?? "Sin correo" }}
                        </TableCell>
                        <TableCell class="text-right">
                            <Button variant="outline" size="sm" as-child>
                                <Link :href="edit(customer.id)">Editar</Link>
                            </Button>
                            <DeleteCustomerDialog
                                v-if="canDelete"
                                :customer="customer"
                            />
                        </TableCell>
                    </TableRow>

                    <TableRow v-if="customers.data.length === 0">
                        <TableCell
                            colspan="4"
                            class="py-6 text-center text-muted-foreground"
                        >
                            {{
                                filters.search
                                    ? "No hay clientes que coincidan con la búsqueda."
                                    : "No hay clientes registrados."
                            }}
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div class="flex items-center justify-between text-sm">
            <span class="text-muted-foreground">
                Mostrando {{ customers.from ?? 0 }} a {{ customers.to ?? 0 }} de
                {{ customers.total }}
            </span>
            <div class="flex gap-2">
                <Button
                    v-if="customers.prev_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="customers.prev_page_url">Anterior</Link>
                </Button>
                <Button
                    v-if="customers.next_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="customers.next_page_url">Siguiente</Link>
                </Button>
            </div>
        </div>
    </div>
</template>
