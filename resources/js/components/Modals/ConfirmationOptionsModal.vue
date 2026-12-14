<script setup lang="ts">
import { useConfirmationOptionsDialog } from '@/composables/useConfirmationOptionsDialog';

const {isOpen, confirmation, confirmationError, message, close, ok} = useConfirmationOptionsDialog()
</script>


<template>
    <v-dialog
        v-model="isOpen"
        width="400"
    >
        <v-card>
            <v-card-text class="pa-6 pb-3">
                <div class="text-title-large text-high-emphasis">
                    Подтвердите действие
                </div>

                <div class="text-body-medium text-medium-emphasis mt-2">
                    {{ message }}
                </div>
            </v-card-text>

            <v-card-text class="px-6 py-2">
                <v-checkbox
                    v-model="confirmation"
                    label="Подтвердить действие"
                    :error-messages="confirmationError ? 'Обязательно!' : undefined"
                    density="comfortable"
                    hide-details="auto"
                />
            </v-card-text>

            <v-card-actions class="px-6 pb-6 pt-3">
                <v-spacer />

                <v-btn
                    variant="text"
                    @click="close"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :disabled="!confirmation"
                    @click="ok"
                >
                    Подтвердить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
