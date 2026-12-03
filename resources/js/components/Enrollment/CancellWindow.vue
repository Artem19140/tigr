<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import { Exam } from '@/interfaces/Exam';
import { ForeignNationalEnrollment } from '@/interfaces/ForeignNational';
import { router, useHttp } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    url: string,
    foreignNational: ForeignNationalEnrollment | null,
    exam: Exam | null
}>()

const isOpen = defineModel<boolean>({default:false})
const confirmation = ref<boolean>(false)

const form = useHttp()

const error = ref<string | null>(null)

const cancell = () => {
    form.delete(props.url, {
        onSuccess: () => {
            isOpen.value = false
            confirmation.value=false
            router.reload()
        }
    })
}

const back = () => {
    isOpen.value = false
    confirmation.value = false
}
</script>

<template>
    <v-dialog
        v-model="isOpen"
        max-width="500"
        persistent
    >
        <v-card class="overflow-hidden rounded-xl">
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-semibold leading-6 text-high-emphasis">
                    Отмена записи
                </h2>

                <p class="mt-1 text-sm leading-5 text-medium-emphasis">
                    Проверьте данные и подтвердите действие.
                </p>
            </div>

            <v-card-text class="space-y-4">
                <div
                    class="divide-y divide-gray-200 rounded-lg border border-gray-200 bg-gray-50"
                >
                    <div
                        v-if="exam"
                        class="grid grid-cols-[120px_minmax(0,1fr)] items-center gap-4 px-4 py-3"
                    >
                        <span class="text-sm text-medium-emphasis">
                            Экзамен
                        </span>

                        <span class="min-w-0 text-right text-sm font-medium text-high-emphasis">
                            {{ exam.shortName }}
                        </span>
                    </div>

                    <div
                        v-if="exam"
                        class="grid grid-cols-[120px_minmax(0,1fr)] items-center gap-4 px-4 py-3"
                    >
                        <span class="text-sm text-medium-emphasis">
                            Дата
                        </span>

                        <span class="text-right text-sm font-medium text-high-emphasis">
                            {{ new DateFormatter(exam.beginTime).format('H:i • d.m.Y') }}
                        </span>
                    </div>

                    <div
                        v-if="foreignNational"
                        class="grid grid-cols-[120px_minmax(0,1fr)] items-center gap-4 px-4 py-3"
                    >
                        <span class="text-sm text-medium-emphasis">
                            ФИО
                        </span>

                        <span
                            class="min-w-0 truncate text-right text-sm font-medium text-high-emphasis"
                            :title="foreignNational.fullName"
                        >
                            {{ foreignNational.fullName }}
                        </span>
                    </div>

                    <div
                        v-if="foreignNational"
                        class="grid grid-cols-[120px_minmax(0,1fr)] items-center gap-4 px-4 py-3"
                    >
                        <span class="text-sm text-medium-emphasis">
                            Дата рождения
                        </span>

                        <span class="min-w-0 text-right text-sm font-medium text-high-emphasis">
                            {{ foreignNational.dateBirth }}
                        </span>
                    </div>
                </div>

                <div>
                    <v-checkbox
                        v-model="confirmation"
                        label="Подтверждаю отмену"
                        hide-details
                        density="compact"
                        class="!m-0"
                    />
                </div>

                <div
                    v-if="error"
                    class="mt-3 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-600"
                >
                    {{ error }}
                </div>

                <v-alert
                    type="warning"
                >
                    Данное действие отменить будет нельзя
                </v-alert>

                <div class="mt-6 flex justify-end gap-2">
                    <v-btn
                        variant="text"
                        :disabled="form.processing"
                        @click="back"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        :disabled="form.processing || !confirmation"
                        :loading="form.processing"
                        @click="cancell"
                    >
                        Подтвердить отмену
                    </v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>