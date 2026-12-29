<script setup lang="ts">
import { router } from "@inertiajs/vue3";
import { ref } from "vue";
import { Button } from "@/components/ui/button";
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog";
import { destroy } from "@/routes/admin/users";

const props = defineProps<{ user: { id: number; name: string } }>();

const processing = ref(false);

function deleteUser() {
    router.delete(destroy(props.user.id).url, {
        preserveScroll: true,
        onStart: () => (processing.value = true),
        onFinish: () => (processing.value = false),
    });
}
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <Button variant="destructive" size="sm">Eliminar</Button>
        </DialogTrigger>
        <DialogContent>
            <DialogHeader>
                <DialogTitle>¿Eliminar a {{ user.name }}?</DialogTitle>
                <DialogDescription
                    >Esta acción no se puede deshacer.</DialogDescription
                >
            </DialogHeader>
            <DialogFooter>
                <DialogClose as-child>
                    <Button variant="outline">Cancelar</Button>
                </DialogClose>
                <Button
                    variant="destructive"
                    :disabled="processing"
                    @click="deleteUser"
                >
                    Eliminar
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
