<script setup lang="ts">
import { 
    mdiAccountCheckOutline, 
    mdiAccountOutline, 
    mdiCalendarOutline, 
    mdiCheckCircleOutline, 
    mdiCloseCircleOutline
} from '@mdi/js';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    fullName: string,
    dateBirth: string,
    confirmUrl: string,
    rejectUrl: string
}>()

const confirm = useForm()
const reject = useForm()
</script>


<template>
    <Head title="Подтверждение" />

    <v-container>
        <div class="mx-auto" style="max-width: 36rem;">
            <v-card>
                <v-card-text class="pa-6 pa-sm-8">
                    <div class="d-flex flex-column align-center text-center mb-8">
                        <v-avatar
                            color="primary"
                            variant="tonal"
                            size="72"
                            class="mb-5"
                        >
                            <v-icon
                                :icon="mdiAccountCheckOutline"
                                size="36"
                            />
                        </v-avatar>

                        <h1 class="text-headline-medium text-high-emphasis">
                            Проверьте данные
                        </h1>

                        <p class="text-body-medium text-medium-emphasis mt-3">
                            Убедитесь, что найдены правильные данные
                        </p>
                    </div>

                    <v-card
                        color="surface-variant"
                        variant="tonal"
                        class="mb-8"
                    >
                        <v-card-text class="pa-5">
                            <div>
                                <div class="d-flex align-center ga-2 text-body-small text-medium-emphasis mb-2">
                                    <v-icon
                                        :icon="mdiAccountOutline"
                                        size="18"
                                    />
                                    ФИО
                                </div>

                                <div class="text-title-medium text-high-emphasis" style="overflow-wrap: anywhere;">
                                    {{ fullName }}
                                </div>
                            </div>

                            <v-divider class="my-5" />

                            <div>
                                <div class="d-flex align-center ga-2 text-body-small text-medium-emphasis mb-2">
                                    <v-icon
                                        :icon="mdiCalendarOutline"
                                        size="18"
                                    />
                                    Дата рождения
                                </div>

                                <div class="text-title-medium text-high-emphasis">
                                    {{ dateBirth }}
                                </div>
                            </div>
                        </v-card-text>
                    </v-card>

                    <div class="d-flex flex-column ga-3">
                        <v-btn
                            block
                            size="large"
                            color="primary"
                            @click="confirm.post(confirmUrl)"
                            :loading="confirm.processing"
                            :disabled="confirm.processing || reject.processing"
                            :prepend-icon="mdiCheckCircleOutline"
                        >
                            Да, всё верно
                        </v-btn>

                        <v-btn
                            block
                            size="large"
                            variant="outlined"
                            color="secondary"
                            @click="reject.post(rejectUrl)"
                            :loading="reject.processing"
                            :disabled="confirm.processing || reject.processing"
                            :prepend-icon="mdiCloseCircleOutline"
                        >
                            Нет, неверно
                        </v-btn>
                    </div>

                    <v-alert
                        type="warning"
                        variant="tonal"
                        density="comfortable"
                        class="mt-6"
                    >
                        Если данные неверны, не начинайте экзамен.
                        Обратитесь к экзаменатору в аудитории.
                    </v-alert>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>