<script setup lang="ts">
import BaseThreeDotDropdown from '@/components/BaseComponents/BaseThreeDotDropdown/BaseThreeDotDropdown.vue';
import { useConfirmationOptionsDialog } from '@/composables/useConfirmationOptionsDialog';
import { AddressIndex } from '@/interfaces/Address';
import { router, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    address:AddressIndex
}>()

const form = useForm()

const deleteAddress = async () => {
    const {open} = useConfirmationOptionsDialog() 
    const ok = await open('Деактивировать адрес?')
    if(!ok) return

    if(! props.address.actions.destroy) return 

    form.submit(
        props.address.actions.destroy.endpoint.method, 
        props.address.actions.destroy.endpoint.url
    )
}

const executeAction = (key: string, action: any) => {
    if(key === 'destroy'){
        deleteAddress()
        return 
    }

    router.visit(action.endpoint.url, {
        method: action.endpoint.method
    })
}
</script>


<template>
    <v-card>
        <v-card-text class="pa-5">
            <div class="d-flex align-start justify-space-between ga-4">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="text-title-medium text-high-emphasis text-truncate">
                        {{ address.fullName }}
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
                    <base-three-dot-dropdown>
                        <v-list-item
                            v-for="(action, key, index) in address.actions"
                            :key="key"
                            @click="() => executeAction(key, action)"
                        >
                            {{ action?.label }}
                        </v-list-item>
                    </base-three-dot-dropdown>

                    <!-- <v-tooltip
                        v-if="address.actions.edit"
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
                                @click="router.visit(address.actions.edit.endpoint.url, {
                                    method: address.actions.edit.endpoint.method
                                })"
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
                    </v-tooltip> -->
                </div>
            </div>
        </v-card-text>
    </v-card>
</template>