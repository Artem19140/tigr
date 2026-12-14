<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { mdiArrowRight, mdiCheckCircleOutline } from '@mdi/js';
import { onMounted, onUnmounted } from 'vue';

const props = defineProps<{
    redirectUrl: string
}>()

let redirectTimer: ReturnType<typeof setTimeout>;

onMounted(() => {
    redirectTimer = setTimeout(() => {
        router.visit(props.redirectUrl);
    }, 15_000);
});

onUnmounted(() => {
    clearTimeout(redirectTimer);
});
</script>



<template>
    <Head title="Завершение" />

    <v-container class="d-flex align-center justify-center fill-height py-10">
        <v-card
            width="100%"
            max-width="460"
            class="pa-5 pa-sm-8 text-center"
        >
            <v-avatar
                color="success"
                variant="tonal"
                size="76"
                class="mb-5"
            >
                <v-icon
                    :icon="mdiCheckCircleOutline"
                    size="42"
                />
            </v-avatar>

            <h1 class="text-headline-medium text-high-emphasis">
                Экзамен завершён
            </h1>

            <p class="text-body-medium text-medium-emphasis mt-3">
                Вы успешно завершили экзамен в системе ТИГР.
                Благодарим за прохождение!
            </p>

            <v-alert
                type="info"
                variant="tonal"
                density="comfortable"
                rounded="lg"
                class="mt-7 text-start"
            >
                <div class="text-body-medium font-weight-medium mb-1">
                    Что дальше?
                </div>

                <div class="text-body-small">
                    Результаты станут доступны после проверки.
                    По возникающим вопросам обратитесь в центр тестирования.
                </div>
            </v-alert>

            <v-btn
                color="primary"
                variant="flat"
                size="large"
                block
                class="mt-7"
                @click="router.visit(redirectUrl)"
            >
                На главную

                <v-icon
                    :icon="mdiArrowRight"
                    end
                    size="18"
                />
            </v-btn>
        </v-card>
    </v-container>
</template>
