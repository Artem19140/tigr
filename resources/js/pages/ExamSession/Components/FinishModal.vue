<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    url: string
}>()

const isOpen = defineModel<boolean>({default:false})

const form = useForm()
</script>


<template>
    <v-dialog
        v-model="isOpen"
        persistent
        max-width="600"
    >
        <v-card title="Завершение попытки">
            <v-card-text class="px-6">
                <p class="text-body-medium text-medium-emphasis">
                    Подтвердите завершение попытки.
                </p>

                <v-alert
                    type="warning"
                    variant="tonal"
                    density="comfortable"
                    class="mt-5"
                >
                    После подтверждения отменить это действие будет невозможно.
                </v-alert>

                <div class="d-flex justify-end flex-wrap ga-2 mt-6">
                    <v-btn
                        variant="text"
                        color="secondary"
                        :disabled="form.processing"
                        @click="isOpen = false"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        :loading="form.processing"
                        :disabled="form.processing"
                        @click="form.post(url)"
                    >
                        Подтвердить завершение
                    </v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>