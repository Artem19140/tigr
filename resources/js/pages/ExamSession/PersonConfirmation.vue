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
        <div class="mx-auto w-full max-w-xl">
            <v-card>
                <v-card-text>
                    <div class="mb-8 text-center">
                        <div
                            class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600"
                        >
                            <v-icon 
                                :icon="mdiAccountCheckOutline"
                                size="36"
                            />
                        </div>

                        <h1
                            class="text-2xl font-bold tracking-tight text-high-emphasis sm:text-3xl"
                        >
                            Проверьте данные
                        </h1>

                        <p class="mt-3 text-base leading-7 text-medium-emphasis sm:text-lg">
                            Убедитесь, что найдены правильные данные
                        </p>
                    </div>

                    <div
                        class="mb-8 space-y-6 rounded-xl border border-slate-100 bg-slate-50 p-5 sm:p-6"
                    >
                        <div>
                            <div
                                class="mb-2 flex items-center gap-2 text-sm font-medium text-muted"
                            >
                                <v-icon 
                                    :icon="mdiAccountOutline"
                                    size="20"
                                />
                                ФИО
                            </div>

                            <p
                                class="break-words text-lg font-semibold leading-7 text-medium-emphasis sm:text-xl"
                            >
                                {{ fullName }}
                            </p>
                        </div>

                        <div class="border-t border-slate-200"></div>

                        <div>
                            <div
                                class="mb-2 flex items-center gap-2 text-sm font-medium text-muted"
                            >
                                <v-icon 
                                    :icon="mdiCalendarOutline"
                                    size="20"
                                />
                                Дата рождения
                            </div>

                            <p
                                class="break-words text-lg font-semibold leading-7 text-medium-emphasis sm:text-xl"
                            >
                                {{ dateBirth }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <v-btn
                            block
                            size="x-large"
                            color="primary"
                            variant="flat"
                            rounded="lg"
                            class="!text-base !font-semibold sm:!text-lg"
                            @click="confirm.post(confirmUrl)"
                            :loading="confirm.processing"
                            :disabled="confirm.processing || reject.processing"
                            :prepend-icon="mdiCheckCircleOutline"
                            text="Да, всё верно"
                        />

                        <v-btn
                            block
                            size="x-large"
                            variant="outlined"
                            rounded="lg"
                            class=" !border-slate-300 !text-base !font-semibold !text-medium-emphasis sm:!text-lg"
                            @click="reject.post(rejectUrl)"
                            :loading="reject.processing"
                            :disabled="confirm.processing || reject.processing"
                            :prepend-icon="mdiCloseCircleOutline"
                            text="Нет, не верно"
                        />
                    </div>

                    <p
                        class="mt-6 text-center text-sm leading-6  text-disabled"
                    >
                        Если данные неверны, не начинайте экзамен.
                        Обратитесь к экзаменатору в аудитории.
                    </p>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>