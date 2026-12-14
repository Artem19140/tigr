<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { mdiAccountClockOutline, mdiPlay } from '@mdi/js';

const props = defineProps<{
    backUrl: string,
    startUrl: string,
    foreignNationalName: string
}>()

const form = useForm()
const back = useForm()
</script>


<template>
    <Head>
        <title>Говорение подготовка</title>
    </Head>

    <v-container max-width="700" class="py-6">
        <v-card>
            <v-card-text class="px-6 py-10">
                <div class="d-flex flex-column align-center text-center">
                    <v-avatar
                        color="primary"
                        variant="tonal"
                        size="64"
                    >
                        <v-icon
                            :icon="mdiAccountClockOutline"
                            size="36"
                        />
                    </v-avatar>

                    <h1 class="text-headline-medium mt-4 text-high-emphasis">
                        Говорение
                    </h1>

                    <div class="text-title-medium text-medium-emphasis mt-2">
                        {{ foreignNationalName }}
                    </div>
                </div>

                <v-alert
                    type="info"
                    variant="tonal"
                    density="comfortable"
                    class="mx-auto mt-8 text-center"
                    max-width="28rem"
                >
                    <div class="text-body-medium font-weight-medium">
                        Говорение ещё не начато
                    </div>

                    <div class="text-body-small mt-1">
                        Нажмите кнопку ниже, чтобы начать попытку
                    </div>
                </v-alert>

                <div class="d-flex flex-column flex-sm-row align-center justify-center ga-2 mt-8">
                    <v-btn
                        color="primary"
                        size="large"
                        min-width="128"
                        :loading="form.processing"
                        :disabled="form.processing || back.processing"
                        :prepend-icon="mdiPlay"
                        @click="() => form.post(startUrl)"
                    >
                        Начать
                    </v-btn>

                    <v-btn
                        variant="text"
                        size="large"
                        :disabled="back.processing || form.processing"
                        :loading="back.processing"
                        @click="() => back.get(backUrl)"
                    >
                        Назад
                    </v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-container>
</template>