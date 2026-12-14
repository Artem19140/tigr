<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm';

const {isOpen, message, confirmOk, confirmClose} = useConfirm()
</script>


<template>
    <v-dialog
        v-model="isOpen"
        persistent
        width="400"
        scroll-strategy="none"
    >
        <v-card>
            <v-card-text class="pa-6 pb-4">
                <div class="text-title-large text-high-emphasis">
                    Подтвердите действие
                </div>

                <div class="text-body-medium text-medium-emphasis mt-2" style="white-space: pre-line;">
                    {{ message }}
                </div>
            </v-card-text>

            <v-card-actions class="px-6 pb-6 pt-0">
                <v-spacer />

                <v-btn
                    variant="text"
                    @click="confirmClose"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    @click="confirmOk"
                >
                    Подтвердить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>