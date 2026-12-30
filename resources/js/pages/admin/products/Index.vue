<script setup lang="ts">
import { Head, Link, router } from "@inertiajs/vue3";
import { watchDebounced } from "@vueuse/core";
import { ref } from "vue";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/components/ui/table";
import { dashboard } from "@/routes";
import { index } from "@/routes/admin/products";
import type { ProductRow } from "@/types/product";

interface Paginated<T> {
    data: T[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    products: Paginated<ProductRow>;
    categories: { id: number; name: string }[];
    currency: "COP" | "USD";
    filters: { search: string; category: number | null };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: "Dashboard", href: dashboard() },
            { title: "Productos", href: index() },
        ],
    },
});

const search = ref(props.filters.search);
const category = ref(props.filters.category?.toString() ?? "all");

const money = new Intl.NumberFormat("es-CO", {
    style: "currency",
    currency: props.currency,
});

watchDebounced(
    [search, category],
    () => {
        router.get(
            index.url(),
            {
                search: search.value || undefined,
                category: category.value === "all" ? undefined : category.value,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    },
    { debounce: 300 },
);
</script>

<template>
    <Head title="Productos" />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Productos</h1>
            <span class="text-sm text-muted-foreground"
                >{{ products.total }} en total</span
            >
        </div>

        <div class="flex flex-wrap gap-2">
            <Input
                v-model="search"
                type="search"
                class="max-w-sm"
                placeholder="Buscar por nombre o SKU"
                aria-label="Buscar productos"
            />
            <Select v-model="category">
                <SelectTrigger class="w-56" aria-label="Filtrar por categoría">
                    <SelectValue />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">Todas las categorías</SelectItem>
                    <SelectItem
                        v-for="item in categories"
                        :key="item.id"
                        :value="item.id.toString()"
                    >
                        {{ item.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>

        <div
            class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>SKU</TableHead>
                        <TableHead>Nombre</TableHead>
                        <TableHead>Categorías</TableHead>
                        <TableHead class="text-right">Precio</TableHead>
                        <TableHead>Estado</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="product in products.data"
                        :key="product.id"
                    >
                        <TableCell>{{ product.sku }}</TableCell>
                        <TableCell class="font-medium">
                            {{ product.name }}
                        </TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="name in product.categories"
                                    :key="name"
                                    variant="secondary"
                                >
                                    {{ name }}
                                </Badge>
                            </div>
                        </TableCell>
                        <TableCell class="text-right">
                            {{ money.format(Number(product.price)) }}
                        </TableCell>
                        <TableCell>
                            {{ product.is_active ? "Activo" : "Inactivo" }}
                        </TableCell>
                    </TableRow>

                    <TableRow v-if="products.data.length === 0">
                        <TableCell
                            colspan="5"
                            class="py-6 text-center text-muted-foreground"
                        >
                            {{
                                filters.search || filters.category
                                    ? "No hay productos que coincidan con los filtros."
                                    : "No hay productos registrados."
                            }}
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div class="flex items-center justify-between text-sm">
            <span class="text-muted-foreground">
                Mostrando {{ products.from ?? 0 }} a {{ products.to ?? 0 }} de
                {{ products.total }}
            </span>
            <div class="flex gap-2">
                <Button
                    v-if="products.prev_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="products.prev_page_url">Anterior</Link>
                </Button>
                <Button
                    v-if="products.next_page_url"
                    variant="outline"
                    size="sm"
                    as-child
                >
                    <Link :href="products.next_page_url">Siguiente</Link>
                </Button>
            </div>
        </div>
    </div>
</template>
