<script setup lang="ts">
import { useConfirmationOptionsDialog } from '@/composables/useConfirmationOptionsDialog';
import { AddressIndex } from '@/interfaces/Address';
import { router, useForm } from '@inertiajs/vue3';
import { mdiDelete, mdiPencil } from '@mdi/js'

const props = defineProps<{
    address:AddressIndex
}>()

const form = useForm()

const deleteAddress = async () => {
    const {open} = useConfirmationOptionsDialog() 
    const ok = await open(`Деактивировать адрес ${props.address.address} ?`)
    if(!ok) return

    form.delete(props.address.destroyUrl)
}
</script>


<template>
    <v-card>
        <v-card-text class="pa-5">
            <div class="d-flex align-start justify-space-between ga-4">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="text-title-medium text-high-emphasis text-truncate">
                        {{ address.address }}
                    </div>

                    <div class="mt-1 text-body-small text-medium-emphasis">
                        Вместимость:
                        <span class="font-weight-medium">
                            {{ address.capacity }}
                        </span>
                        человек
                    </div>

                    <v-chip
                        v-if="!address.isActive"
                        color="error"
                        variant="tonal"
                        size="small"
                        class="mt-3"
                    >
                        Адрес неактивен
                    </v-chip>
                </div>

                <div class="d-flex align-center ga-1 flex-shrink-0">
                    <v-tooltip
                        v-if="address.editUrl"
                        text="Редактировать"
                        location="top"
                    >
                        <template #activator="{ props }">
                            <v-btn
                                v-bind="props"
                                :icon="mdiPencil"
                                variant="text"
                                density="comfortable"
                                color="secondary"
                                :disabled="form.processing || !address.isActive"
                                @click="router.visit(address.editUrl)"
                            />
                        </template>
                    </v-tooltip>

                    <v-tooltip
                        v-if="address.destroyUrl"
                        text="Удалить"
                        location="top"
                    >
                        <template #activator="{ props }">
                            <v-btn
                                v-bind="props"
                                :icon="mdiDelete"
                                variant="text"
                                density="comfortable"
                                color="error"
                                :loading="form.processing"
                                :disabled="form.processing || !address.isActive"
                                @click="deleteAddress"
                            />
                        </template>
                    </v-tooltip>
                </div>
            </div>
        </v-card-text>
    </v-card>
</template>