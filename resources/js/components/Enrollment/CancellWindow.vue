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
        <v-card>
            <v-card-title class="pa-5">
                <div class="text-title-large text-high-emphasis">
                    Отмена записи
                </div>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Проверьте данные и подтвердите действие.
                </div>
            </v-card-title>

            <v-divider />

            <v-card-text class="pa-5">
                <v-list
                    class="rounded-lg border"
                    bg-color="surface"
                    density="comfortable"
                    lines="two"
                >
                    <v-list-item v-if="exam">
                        <v-list-item-title class="text-body-small text-medium-emphasis">
                            Экзамен
                        </v-list-item-title>

                        <template #append>
                            <span class="text-body-medium font-weight-medium text-high-emphasis text-right">
                                {{ exam.shortName }}
                            </span>
                        </template>
                    </v-list-item>

                    <v-divider v-if="exam" />

                    <v-list-item v-if="exam">
                        <v-list-item-title class="text-body-small text-medium-emphasis">
                            Дата
                        </v-list-item-title>

                        <template #append>
                            <span class="text-body-medium font-weight-medium text-high-emphasis text-right">
                                {{ new DateFormatter(exam.beginTime).format('H:i • d.m.Y') }}
                            </span>
                        </template>
                    </v-list-item>

                    <v-divider v-if="exam && foreignNational" />

                    <v-list-item v-if="foreignNational">
                        <v-list-item-title class="text-body-small text-medium-emphasis">
                            ФИО
                        </v-list-item-title>

                        <template #append>
                            <span
                                class="text-body-medium font-weight-medium text-high-emphasis text-right"
                                style="max-width: 220px; overflow: hidden; text-overflow: ellipsis;"
                                :title="foreignNational.fullName"
                            >
                                {{ foreignNational.fullName }}
                            </span>
                        </template>
                    </v-list-item>

                    <v-divider v-if="foreignNational" />

                    <v-list-item v-if="foreignNational">
                        <v-list-item-title class="text-body-small text-medium-emphasis">
                            Дата рождения
                        </v-list-item-title>

                        <template #append>
                            <span class="text-body-medium font-weight-medium text-high-emphasis text-right">
                                {{ foreignNational.dateBirth }}
                            </span>
                        </template>
                    </v-list-item>
                </v-list>

                <v-checkbox
                    v-model="confirmation"
                    label="Подтверждаю отмену"
                    hide-details
                    density="compact"
                    class="mt-4"
                />

                <v-alert
                    v-if="error"
                    type="error"
                    variant="tonal"
                    density="comfortable"
                    class="mt-3"
                >
                    {{ error }}
                </v-alert>

                <v-alert
                    type="warning"
                    variant="tonal"
                    density="comfortable"
                    class="mt-4"
                >
                    Данное действие отменить будет нельзя.
                </v-alert>

                <div class="d-flex justify-end flex-wrap ga-2 mt-6">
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