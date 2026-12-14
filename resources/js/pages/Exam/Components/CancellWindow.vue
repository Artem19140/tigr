<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    url: string,
    name: string,
    date: string
}>()

const isOpen = defineModel<boolean>({default:false})
const form = useForm({
    reason: null
})

const cancel = () => {
    form.delete(props.url, {
        onSuccess: () => {
            isOpen.value = false
            form.reason = null
            form.resetAndClearErrors()
        }
    })
}

const confirmation = ref<boolean>(false)

const back = () => {
    isOpen.value = false
    form.reason = null
    form.resetAndClearErrors()
}
</script>

<template>
    <v-dialog
        v-model="isOpen"
        max-width="600"
        persistent
    >
        <v-card
            title="Отмена экзамена"
            subtitle="Укажите причину отмены и подтвердите действие."
        >
            <v-card-text>
                <div class="mt-4 rounded-lg bg-gray-50 px-4 py-3">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-sm text-medium-emphasis">
                            Экзамен
                        </span>

                        <span class="text-sm font-medium text-high-emphasis">
                            {{ name }}
                        </span>
                    </div>

                    <div class="mt-2 flex items-center justify-between gap-4">
                        <span class="text-sm text-medium-emphasis">
                            Дата
                        </span>

                        <span class="text-sm font-medium text-high-emphasis">
                            {{ new DateFormatter(date).format('H:i d.m.Y') }}
                        </span>
                    </div>
                </div>

                <div class="mt-5">
                    <v-textarea
                        v-model="form.reason"
                        label="Причина отмены"
                        placeholder="Например, экзамен перенесён..."
                        :error-messages="form.errors.reason"
                        auto-grow
                        rows="1"
                        variant="outlined"
                        hide-details="auto"
                    />
                </div>

                <v-checkbox
                    v-model="confirmation"
                    class="mt-2"
                    label="Подтверждаю отмену экзамена"
                    hide-details
                />

                <v-alert
                    class="mt-3"
                    type="warning"
                    variant="tonal"
                >
                    После подтверждения отменить это действие будет невозможно.
                </v-alert>
            </v-card-text>

            <v-card-actions class="pa-4">
                <v-spacer />

                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="back"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :disabled="!form.reason || form.processing || ! confirmation"
                    :loading="form.processing"
                    @click="cancel"
                >Подтвердить отмену</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>