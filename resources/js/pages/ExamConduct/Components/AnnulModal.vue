<script setup lang="ts">
import { ForeignNationalEnrollment } from '@/interfaces/ForeignNational';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    url: string,
    foreignNational: ForeignNationalEnrollment
}>()

const isOpen = defineModel<boolean>({default:false})
const confirmation = ref<boolean>(false)

const form = useForm({
    reason: null
})

const annul = () => {
    form.delete(props.url, {
        onSuccess:() => isOpen.value = false
    })
}

const cancel = () => {
    form.reason = null
    isOpen.value = false
    confirmation.value = false
}
</script>

<template>
    <v-dialog
        v-model="isOpen"
        persistent
        max-width="520"
        width="calc(100% - 32px)"
    >
        <v-card>
            <v-card-text class="pb-2">
                <div class="text-title-large text-high-emphasis">
                    Аннулирование попытки
                </div>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Проверьте данные и подтвердите аннулирование.
                </div>
            </v-card-text>

            <v-card-text class="pt-2">
                <v-sheet
                    color="surface-variant"
                    class="pa-4"
                    rounded="lg"
                >
                    <div class="mb-4">
                        <div class="text-body-small font-weight-medium text-medium-emphasis text-uppercase">
                            ФИО
                        </div>

                        <div class="text-body-medium font-weight-medium text-high-emphasis mt-1">
                            {{ foreignNational.fullName }}
                        </div>
                    </div>

                    <div>
                        <div class="text-body-small font-weight-medium text-medium-emphasis text-uppercase">
                            Дата рождения
                        </div>

                        <div class="text-body-medium font-weight-medium text-high-emphasis mt-1">
                            {{ foreignNational.dateBirth }}
                        </div>
                    </div>
                </v-sheet>
            </v-card-text>

            <v-card-text class="d-flex flex-column ga-4 pt-2">
                <v-textarea
                    v-model="form.reason"
                    label="Причина аннулирования"
                    placeholder="Укажите причину..."
                    auto-grow
                    rows="1"
                    variant="outlined"
                    :error-messages="form.errors.reason"
                    hide-details="auto"
                />

                <v-checkbox
                    v-model="confirmation"
                    label="Подтверждаю аннулирование попытки"
                    hide-details
                    density="comfortable"
                />

                <v-alert
                    type="warning"
                    variant="tonal"
                    density="comfortable"
                >
                    После подтверждения отменить это действие будет невозможно.
                </v-alert>
            </v-card-text>

            <v-card-text class="d-flex justify-end flex-wrap ga-2 pt-2">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="cancel"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    :loading="form.processing"
                    :disabled="
                        !confirmation ||
                        form.processing ||
                        !form.reason
                    "
                    @click="annul"
                >
                    Аннулировать
                </v-btn>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>