<script setup lang="ts">
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, useHttp } from '@inertiajs/vue3';
import { RedirectUrl } from '@/interfaces/Interfaces';
import { 
    mdiCalendar,
    mdiCalendarOutline, 
    mdiConsole, 
    mdiDeleteOutline, 
    mdiDownload, 
    mdiFileDocumentOutline, 
    mdiOpenInNew, 
    mdiShieldSearch, 
    mdiSourceBranch, 
    mdiTimerCogOutline } from '@mdi/js';

const props = defineProps<{
    attemptMinDurationMin: number,
    examMinTimeBefore: number,
    enrollmentMinTimeBefore: number
}>()

defineOptions({
  layout: [EmployeeLayout],
})
const http = useHttp<{date:string | null}, RedirectUrl>({
    date:null
})
const getLog = () => {
   http.get('/admin/logs/available', {
    onSuccess(response) {
        window.open(response.redirectUrl)
    },
   })
}

const gitLog = () => {
    window.open('/admin/logs/git')    
}

const audit = () => {
    http.get('/admin/logs/available?type=audit', {
        onSuccess(response) {
            window.open(response.redirectUrl)
        },
    })   
}
</script>



<template>
    <Head title="Логи" />
    <v-container>
        <div class="mx-auto w-100 py-4 py-sm-6" style="max-width: 56rem;">
            <div class="mb-6">
                <h1 class="text-headline-medium text-high-emphasis">
                    Системные инструменты
                </h1>

                <p class="text-body-small text-medium-emphasis mt-1">
                    Логи, аудит и параметры системы
                </p>
            </div>

            <v-card>
                <v-card-text class="pa-4 pa-sm-6">
                    <div class="mb-4">
                        <h2 class="text-title-large">
                            Журналы системы
                        </h2>

                        <p class="text-body-small text-medium-emphasis mt-1">
                            Выберите дату и тип данных для выгрузки
                        </p>
                    </div>

                    <v-divider class="mb-5" />

                    <section class="mb-5">
                        <div class="d-flex align-center ga-2 mb-3">
                            <v-icon
                                :icon="mdiCalendarOutline"
                                size="small"
                                color="medium-emphasis"
                            />

                            <h3 class="text-title-small">
                                Лог за день
                            </h3>
                        </div>

                        <v-row align="start">
                            <v-col cols="12" sm>
                                <v-text-field
                                    v-model="http.date"
                                    :error-messages="http.errors.date"
                                    type="date"
                                    label="Дата"
                                    variant="outlined"
                                    density="comfortable"
                                    :prepend-inner-icon="mdiCalendar"
                                    hide-details="auto"
                                />
                            </v-col>

                            <v-col cols="12" sm="auto">
                                <v-btn
                                    color="primary"
                                    variant="flat"
                                    size="large"
                                    :disabled="!http.date || http.processing"
                                    :loading="http.processing"
                                    block
                                    @click="getLog"
                                >
                                    <v-icon :icon="mdiDownload" start />
                                    Выгрузить лог
                                </v-btn>
                            </v-col>
                        </v-row>
                    </section>

                    <v-divider class="mb-5" />

                    <section class="d-flex flex-column flex-sm-row align-sm-center justify-space-between ga-3 mb-5">
                        <div>
                            <h3 class="text-title-small">
                                Аудит
                            </h3>

                            <p class="text-body-small text-medium-emphasis mt-1">
                                Записи аудита за выбранную дату
                            </p>
                        </div>

                        <v-btn
                            color="primary"
                            variant="tonal"
                            :disabled="!http.date || http.processing"
                            :loading="http.processing"
                            @click="audit"
                        >
                            <v-icon :icon="mdiDownload" start />
                            Выгрузить
                        </v-btn>
                    </section>

                    <v-divider class="mb-5" />

                    <section class="d-flex flex-column flex-sm-row align-sm-center justify-space-between ga-3">
                        <div>
                            <h3 class="text-title-small">
                                Git log
                            </h3>

                            <p class="text-body-small text-medium-emphasis mt-1">
                                История изменений исходного кода
                            </p>
                        </div>

                        <v-btn
                            color="primary"
                            variant="tonal"
                            :disabled="http.processing"
                            :loading="http.processing"
                            @click="gitLog"
                        >
                            <v-icon :icon="mdiOpenInNew" start />
                            Открыть
                        </v-btn>
                    </section>
                </v-card-text>

                <v-divider />

                <v-card-actions class="pa-4 pa-sm-6">
                    <v-btn
                        color="error"
                        variant="text"
                        :disabled="http.processing"
                        @click="http.delete('/admin/logs/deploy')"
                    >
                        <v-icon :icon="mdiDeleteOutline" start />
                        Очистить лог деплоя
                    </v-btn>
                </v-card-actions>
            </v-card>

            <v-card class="mt-5">
                <v-card-text class="pa-4 pa-sm-6">
                    <div class="mb-5">
                        <h2 class="text-title-large">
                            Временные параметры
                        </h2>

                        <p class="text-body-small text-medium-emphasis mt-1">
                            Минимальные временные интервалы системы
                        </p>
                    </div>

                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-card variant="tonal" color="surface" class="h-100">
                                <v-card-text>
                                    <div class="text-body-small text-medium-emphasis">
                                        Попытка
                                    </div>

                                    <div class="d-flex align-baseline ga-1 mt-2">
                                        <span class="text-h4 font-weight-medium text-high-emphasis">
                                            {{ attemptMinDurationMin }}
                                        </span>

                                        <span class="text-body-small text-medium-emphasis">
                                            мин
                                        </span>
                                    </div>

                                    <div class="text-body-small text-medium-emphasis mt-1">
                                        Минимальная длительность
                                    </div>
                                </v-card-text>
                            </v-card>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-card variant="tonal" color="surface" class="h-100">
                                <v-card-text>
                                    <div class="text-body-small text-medium-emphasis">
                                        Экзамен
                                    </div>

                                    <div class="d-flex align-baseline ga-1 mt-2">
                                        <span class="text-h4 font-weight-medium text-high-emphasis">
                                            {{ examMinTimeBefore }}
                                        </span>

                                        <span class="text-body-small text-medium-emphasis">
                                            мин
                                        </span>
                                    </div>

                                    <div class="text-body-small text-medium-emphasis mt-1">
                                        Время до экзамена
                                    </div>
                                </v-card-text>
                            </v-card>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-card variant="tonal" color="surface" class="h-100">
                                <v-card-text>
                                    <div class="text-body-small text-medium-emphasis">
                                        Запись
                                    </div>

                                    <div class="d-flex align-baseline ga-1 mt-2">
                                        <span class="text-h4 font-weight-medium text-high-emphasis">
                                            {{ enrollmentMinTimeBefore }}
                                        </span>

                                        <span class="text-body-small text-medium-emphasis">
                                            мин
                                        </span>
                                    </div>

                                    <div class="text-body-small text-medium-emphasis mt-1">
                                        Время до записи
                                    </div>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>