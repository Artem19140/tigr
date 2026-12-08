<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { mdiAlertCircleOutline, mdiArrowLeft, mdiClipboardTextOutline } from '@mdi/js';

const props = defineProps<{
    exam:{
        name: string,
        duration:number,
        minMark:number, 
        attemptId:number,
        tasksCount : number,
        minTimeFromStartToFinish: number
    },
    fullName:string,
    startUrl: string
    soundSettingUrl: string
}>()

const form = useForm()

const begin = () => {   
  form.post(props.startUrl)
}
</script>


<template>
    <Head title="Информация об экзамене" />

    <v-form @submit.prevent="begin">
        <v-container fluid class="fill-height py-8">
            <v-row align="center" justify="center" class="fill-height">
                <v-col cols="12" sm="10" md="8" lg="6" xl="5">
                    <v-card class="mx-auto" max-width="640">
                        <v-card-text class="pa-5 pa-sm-8">
                            <div class="d-flex flex-column align-center text-center mb-8">
                                <v-avatar
                                    color="primary"
                                    variant="tonal"
                                    size="64"
                                    class="mb-5"
                                >
                                    <v-icon
                                        :icon="mdiClipboardTextOutline"
                                        size="32"
                                    />
                                </v-avatar>

                                <h1 class="text-headline-medium text-high-emphasis">
                                    Добро пожаловать, {{ fullName }}
                                </h1>

                                <p class="text-body-medium text-medium-emphasis mt-3">
                                    Перед началом проверьте параметры экзамена
                                </p>
                            </div>

                            <div class="mb-8">
                                <div class="d-flex align-start justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis flex-shrink-0">
                                        Экзамен
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis text-end">
                                        {{ exam.name }}
                                    </span>
                                </div>

                                <v-divider />

                                <div class="d-flex align-center justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis">
                                        Количество заданий
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis">
                                        {{ exam.tasksCount }}
                                    </span>
                                </div>

                                <v-divider />

                                <div class="d-flex align-center justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis">
                                        Время
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis">
                                        {{ exam.duration }} мин
                                    </span>
                                </div>

                                <v-divider />

                                <div class="d-flex align-center justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis">
                                        Минимальный балл
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis">
                                        {{ exam.minMark }}
                                    </span>
                                </div>

                                <v-divider />

                                <div class="d-flex align-center justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis">
                                        Попытки
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis">
                                        1
                                    </span>
                                </div>

                                <v-divider />

                                <div class="d-flex align-center justify-space-between ga-4 py-3">
                                    <span class="text-body-medium text-medium-emphasis">
                                        Мин. время прохождения
                                    </span>
                                    <span class="text-body-medium font-weight-medium text-high-emphasis">
                                        {{ exam.minTimeFromStartToFinish }} мин
                                    </span>
                                </div>
                            </div>

                            <v-alert
                                type="warning"
                                variant="tonal"
                                density="comfortable"
                                class="mb-8"
                                :icon="mdiAlertCircleOutline"
                            >
                                <div class="text-title-small mb-1">
                                    Внимание
                                </div>

                                <div class="text-body-small">
                                    Нарушение правил экзамена ведёт к автоматическому
                                    завершению попытки без возможности пересдачи.
                                </div>
                            </v-alert>

                            <v-row align="center" justify="space-between" class="ga-2">
                                <v-col cols="auto" class="pa-0">
                                    <v-btn
                                        variant="text"
                                        color="secondary"
                                        size="large"
                                        :prepend-icon="mdiArrowLeft"
                                        :disabled="form.processing"
                                        @click="router.visit(soundSettingUrl)"
                                    >
                                        Назад
                                    </v-btn>
                                </v-col>

                                <v-col cols="auto" class="pa-0">
                                    <v-btn
                                        type="submit"
                                        color="primary"
                                        size="large"
                                        :disabled="form.processing"
                                        :loading="form.processing"
                                    >
                                        Начать экзамен
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-container>
    </v-form>
</template>