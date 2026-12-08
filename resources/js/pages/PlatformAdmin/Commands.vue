
<script setup lang="ts">
import { useConfirmationOptionsDialog } from '@/composables/useConfirmationOptionsDialog'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import { Head, useHttp } from '@inertiajs/vue3'
import {
    mdiDatabaseCogOutline,
    mdiBroom,
    mdiRocketLaunchOutline,
    mdiCloudUploadOutline,
    mdiPlay,
    mdiInformationOutline
} from '@mdi/js'

defineOptions({
    layout: [EmployeeLayout],
})

const http = useHttp<{ command: number | null }>({
    command: null,
})

const execute = async (number: number) => {
    const { open } = useConfirmationOptionsDialog()
    const ok = await open(`Выполнить команду? (${number})`)

    if (!ok) return

    http.command = number

    http.post('/admin/commands', {
        onSuccess(response, httpResponse) {
            alert('ok')
        },
    })
}
</script>

<template>
    <Head title="Команды" />
    <v-container class="py-6">
        <div class="mx-auto w-100" style="max-width: 56rem;">
            <div class="mb-5">
                <h1 class="text-headline-medium text-high-emphasis">
                    Системные команды
                </h1>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Управление приложением и окружением
                </div>
            </div>

            <v-card>
                <v-card-title class="text-title-medium px-4 px-sm-5 py-4">
                    Доступные команды
                </v-card-title>

                <v-divider />

                <v-list class="pa-0" lines="two">
                    <v-list-item class="px-4 px-sm-5 py-3">
                        <template #prepend>
                            <v-avatar color="warning" variant="tonal" rounded="lg">
                                <v-icon :icon="mdiDatabaseCogOutline" />
                            </v-avatar>
                        </template>

                        <v-list-item-title class="text-body-medium font-weight-medium">
                            Миграции базы данных
                        </v-list-item-title>

                        <v-list-item-subtitle class="mt-1">
                            Применить ожидающие миграции
                        </v-list-item-subtitle>

                        <template #append>
                            <v-btn
                                color="primary"
                                variant="flat"
                                :loading="http.processing && http.command === 1"
                                :disabled="http.processing"
                                @click="execute(1)"
                            >
                                <v-icon :icon="mdiPlay" start />
                                Выполнить
                            </v-btn>
                        </template>

                        <div class="mt-3">
                            <code class="text-body-small text-medium-emphasis">
                                php artisan migrate --force
                            </code>
                        </div>
                    </v-list-item>

                    <v-divider />

                    <v-list-item class="px-4 px-sm-5 py-3">
                        <template #prepend>
                            <v-avatar color="secondary" variant="tonal" rounded="lg">
                                <v-icon :icon="mdiBroom" />
                            </v-avatar>
                        </template>

                        <v-list-item-title class="text-body-medium font-weight-medium">
                            Очистка кеша
                        </v-list-item-title>

                        <v-list-item-subtitle class="mt-1">
                            Сбросить кеш конфигурации, маршрутов и представлений
                        </v-list-item-subtitle>

                        <template #append>
                            <v-btn
                                color="primary"
                                variant="tonal"
                                :loading="http.processing && http.command === 2"
                                :disabled="http.processing"
                                @click="execute(2)"
                            >
                                <v-icon :icon="mdiPlay" start />
                                Выполнить
                            </v-btn>
                        </template>

                        <div class="mt-3">
                            <code class="text-body-small text-medium-emphasis">
                                php artisan optimize:clear
                            </code>
                        </div>
                    </v-list-item>

                    <v-divider />

                    <v-list-item class="px-4 px-sm-5 py-3">
                        <template #prepend>
                            <v-avatar color="secondary" variant="tonal" rounded="lg">
                                <v-icon :icon="mdiRocketLaunchOutline" />
                            </v-avatar>
                        </template>

                        <v-list-item-title class="text-body-medium font-weight-medium">
                            Оптимизация приложения
                        </v-list-item-title>

                        <v-list-item-subtitle class="mt-1">
                            Создать кеши для ускорения работы приложения
                        </v-list-item-subtitle>

                        <template #append>
                            <v-btn
                                color="primary"
                                variant="tonal"
                                :loading="http.processing && http.command === 3"
                                :disabled="http.processing"
                                @click="execute(3)"
                            >
                                <v-icon :icon="mdiPlay" start />
                                Выполнить
                            </v-btn>
                        </template>

                        <div class="mt-3">
                            <code class="text-body-small text-medium-emphasis">
                                php artisan optimize
                            </code>
                        </div>
                    </v-list-item>

                    <v-divider />

                    <v-list-item class="px-4 px-sm-5 py-3">
                        <template #prepend>
                            <v-avatar color="secondary" variant="tonal" rounded="lg">
                                <v-icon :icon="mdiCloudUploadOutline" />
                            </v-avatar>
                        </template>

                        <v-list-item-title class="text-body-medium font-weight-medium">
                            Развёртывание
                        </v-list-item-title>

                        <v-list-item-subtitle class="mt-1">
                            Запустить процесс развёртывания приложения
                        </v-list-item-subtitle>

                        <template #append>
                            <v-btn
                                color="primary"
                                variant="tonal"
                                :loading="http.processing && http.command === 5"
                                :disabled="http.processing"
                                @click="execute(5)"
                            >
                                <v-icon :icon="mdiPlay" start />
                                Выполнить
                            </v-btn>
                        </template>

                        <div class="mt-3">
                            <code class="text-body-small text-medium-emphasis">
                                deploy
                            </code>
                        </div>
                    </v-list-item>
                </v-list>
            </v-card>

            <v-alert
                type="info"
                variant="tonal"
                density="comfortable"
                :icon="mdiInformationOutline"
                class="mt-4"
            >
                Во время выполнения команды остальные действия будут заблокированы.
            </v-alert>
        </div>
    </v-container>
</template>
