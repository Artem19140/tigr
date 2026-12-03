<script setup lang="ts">
import { useConfirmationOptionsDialog } from '@/composables/useConfirmationOptionsDialog';

const {isOpen, confirmation, confirmationError, message, close, ok} = useConfirmationOptionsDialog()
</script>

<template>
    <v-dialog
        v-model="isOpen"
        width="400"
    >
        <v-card class="overflow-hidden rounded-xl">
            <v-card-text class="px-6 pt-6">
                <div class="text-xl font-semibold text-high-emphasis">
                    Подтвердите действие
                </div>

                <div class="mt-2 text-sm leading-relaxed text-medium-emphasis">
                    {{ message }}
                </div>
            </v-card-text>

            <v-card-text class="px-6">
                <v-checkbox
                    v-model="confirmation"
                    label="Подтвердить действие"
                    :error-messages="confirmationError ? 'Обязательно!' : undefined"
                    density="comfortable"
                    hide-details="auto"
                />
            </v-card-text>

            <v-card-text class="px-6 pb-6">
                <div class="flex justify-end gap-2">
                    <v-btn
                        variant="text"
                        @click="close"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        :disabled="!confirmation"
                        @click="ok"
                    >Подтвердить</v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>