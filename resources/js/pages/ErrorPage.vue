
<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'
import {
    mdiAlertCircle,
    mdiServerOff,
    mdiFileQuestion,
    mdiLockAlert,
    mdiAlert,
} from '@mdi/js'

const props = defineProps<{
    status: number
    message: string
}>()

const config = computed(() => {
    switch (props.status) {
        case 503:
            return {
                title: '503: Сервис недоступен',
                description:
                    'Извините, сейчас проводятся технические работы. Попробуйте немного позже.',
                icon: mdiServerOff,
                color: 'secondary',
            }

        case 500:
            return {
                title: '500: Ошибка сервера',
                description: 'Упс! Что-то пошло не так на сервере.',
                icon: mdiAlertCircle,
                color: 'error',
            }

        case 404:
            return {
                title: '404: Страница не найдена',
                description:
                    'Страница, которую вы ищете, не существует или была перемещена.',
                icon: mdiFileQuestion,
                color: 'info',
            }

        case 403:
            return {
                title: '403: Доступ запрещён',
                description:
                    'У вас недостаточно прав для просмотра этой страницы.',
                icon: mdiLockAlert,
                color: 'warning',
            }

        default:
            return {
                title: 'Ошибка',
                description: 'Произошла неизвестная ошибка.',
                icon: mdiAlert,
                color: 'secondary',
            }
    }
})

const loading = ref(false)

const home = () => {
    loading.value = true

    router.get('/me', {}, {
        onFinish: () => {
            loading.value = false
        },
    })
}
</script>

<template>
    <Head>
        <title>{{ config.title }}</title>
    </Head>

    <v-container class="d-flex align-center justify-center px-4 py-8" style="min-height: 100vh;">
        <div class="w-100" style="max-width: 36rem;">
            <div class="text-center">
                <v-avatar
                    :color="config.color"
                    variant="tonal"
                    size="80"
                    class="mb-6"
                >
                    <v-icon
                        :icon="config.icon"
                        size="40"
                    />
                </v-avatar>

                <div class="text-headline-medium font-weight-semibold text-high-emphasis">
                    {{ config.title }}
                </div>

                <div class="mx-auto mt-2 text-body-medium text-medium-emphasis" style="max-width: 28rem;">
                    {{ config.description }}
                </div>

                <div class="d-flex justify-center mt-7">
                    <v-btn
                        color="primary"
                        :loading="loading"
                        :disabled="loading"
                        @click="home"
                    >
                        В систему
                    </v-btn>
                </div>
            </div>
        </div>
    </v-container>
</template>