<script setup lang="ts">
import { useForm } from "@inertiajs/vue3";
import { computed } from "vue";
import InputError from "@/components/InputError.vue";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import type { RouteDefinition } from "@/wayfinder";
import type { CustomerFormData } from "@/types/customer";

interface Address {
    id?: number;
    address: string;
    city: string;
    reference: string;
    is_default: boolean;
}

const props = defineProps<{
    action: RouteDefinition<"post" | "put">;
    customer?: CustomerFormData;
    submitLabel: string;
}>();

let nextKey = 0;

const form = useForm({
    name: props.customer?.name ?? "",
    phone_country_code: props.customer?.phone_country_code ?? "57",
    phone: props.customer?.phone ?? "",
    email: props.customer?.email ?? "",
    notes: props.customer?.notes ?? "",
    addresses: (props.customer?.addresses ?? []).map((a) => ({
        ...a,
        reference: a.reference ?? "",
        key: nextKey++,
    })) as (Address & { key: number })[],
});

// Errores de campos anidados, como "addresses.0.city"
const errors = computed(
    () => form.errors as Record<string, string | undefined>,
);

function addAddress() {
    form.addresses.push({
        address: "",
        city: "",
        reference: "",
        is_default: false,
        key: nextKey++,
    });
}

function setDefault(index: number, checked: boolean | "indeterminate") {
    form.addresses.forEach(
        (a, i) => (a.is_default = i === index && checked === true),
    );
}

function submit() {
    form.submit(props.action);
}
</script>

<template>
    <form class="max-w-xl space-y-6" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nombre</Label>
            <Input id="name" v-model="form.name" required />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid grid-cols-[6rem_1fr] gap-3">
            <div class="grid content-start gap-2">
                <Label for="phone_country_code">Indicativo</Label>
                <Input
                    id="phone_country_code"
                    v-model="form.phone_country_code"
                    inputmode="numeric"
                />
                <InputError :message="form.errors.phone_country_code" />
            </div>
            <div class="grid content-start gap-2">
                <Label for="phone">Teléfono</Label>
                <Input id="phone" v-model="form.phone" type="tel" required />
                <InputError :message="form.errors.phone" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="email">Correo (opcional)</Label>
            <Input id="email" v-model="form.email" type="email" />
            <InputError :message="form.errors.email" />
        </div>

        <div class="grid gap-2">
            <Label for="notes">Notas (opcional)</Label>
            <Textarea id="notes" v-model="form.notes" />
            <InputError :message="form.errors.notes" />
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Direcciones</h2>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    @click="addAddress"
                >
                    Agregar dirección
                </Button>
            </div>
            <p class="text-sm text-muted-foreground">
                Si no marcas ninguna como principal, será la primera.
            </p>
            <InputError :message="errors.addresses" />

            <div
                v-for="(item, i) in form.addresses"
                :key="item.key"
                class="space-y-4 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="grid gap-2">
                    <Label :for="`address-${item.key}`">Dirección</Label>
                    <Input
                        :id="`address-${item.key}`"
                        v-model="item.address"
                        required
                    />
                    <InputError :message="errors[`addresses.${i}.address`]" />
                </div>
                <div class="grid gap-2">
                    <Label :for="`city-${item.key}`">Ciudad</Label>
                    <Input
                        :id="`city-${item.key}`"
                        v-model="item.city"
                        required
                    />
                    <InputError :message="errors[`addresses.${i}.city`]" />
                </div>
                <div class="grid gap-2">
                    <Label :for="`reference-${item.key}`"
                        >Referencia (opcional)</Label
                    >
                    <Input
                        :id="`reference-${item.key}`"
                        v-model="item.reference"
                    />
                    <InputError :message="errors[`addresses.${i}.reference`]" />
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <Checkbox
                            :id="`default-${item.key}`"
                            :model-value="item.is_default"
                            @update:model-value="
                                (checked) => setDefault(i, checked)
                            "
                        />
                        <Label :for="`default-${item.key}`">Principal</Label>
                    </div>
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        @click="form.addresses.splice(i, 1)"
                    >
                        Quitar
                    </Button>
                </div>
            </div>
        </div>

        <Button type="submit" :disabled="form.processing">{{
            submitLabel
        }}</Button>
    </form>
</template>
