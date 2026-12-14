
<script setup lang="ts">
import { ExamType } from '@/interfaces/Exam'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import { router } from '@inertiajs/vue3'
import { mdiChevronRight } from '@mdi/js'

const props = defineProps<{
    types: {
        data: Array<ExamType>
    }
}>()

defineOptions({
    layout: [EmployeeLayout]
})
</script>

<template>
    <v-container class="py-6 py-sm-10">
        <div class="mx-auto" style="max-width: 42rem;">
            <header class="mb-6">
                <h1 class="text-headline-medium">
                    Типы экзаменов
                </h1>

                <p class="mt-1 text-body-small text-medium-emphasis">
                    Выберите экзамен, чтобы перейти к заданиям
                </p>
            </header>

            <div class="d-flex flex-column ga-3">
                <v-card
                    v-for="type in types.data"
                    :key="type.id"
                    class="cursor-pointer"
                    @click="router.visit(type.blocksUrl)"
                >
                    <div class="d-flex align-center ga-4 pa-4 pa-sm-5">
                        <div class="flex-1-1-0" style="min-width: 0;">
                            <div class="d-flex align-center flex-wrap ga-3">
                                <h2 class="text-title-medium">
                                    {{ type.name }}
                                </h2>

                                <v-chip
                                    size="small"
                                    color="secondary"
                                    variant="tonal"
                                >
                                    {{ type.tasksCount }} заданий
                                </v-chip>
                            </div>

                            <div class="d-flex flex-wrap ga-6 mt-5">
                                <div>
                                    <p class="text-body-small text-medium-emphasis">
                                        Стоимость
                                    </p>

                                    <p class="mt-1 text-title-medium">
                                        {{ type.amount }}
                                        <span class="text-body-medium text-medium-emphasis">
                                            ₽
                                        </span>
                                    </p>
                                </div>

                                <div>
                                    <p class="text-body-small text-medium-emphasis">
                                        Минимальный балл
                                    </p>

                                    <p class="mt-1 text-title-medium">
                                        {{ type.minMark }}
                                        <span class="text-body-small text-medium-emphasis">
                                            баллов
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <v-avatar
                            color="secondary"
                            variant="tonal"
                            size="36"
                        >
                            <v-icon
                                :icon="mdiChevronRight"
                                size="20"
                            />
                        </v-avatar>
                    </div>
                </v-card>
            </div>

            <v-card
                v-if="types.data.length === 0"
                variant="outlined"
                class="mt-3"
            >
                <v-card-text class="pa-6 text-center">
                    <p class="text-body-medium font-weight-medium">
                        Пока нет доступных экзаменов
                    </p>

                    <p class="mt-1 text-body-small text-medium-emphasis">
                        Здесь появятся экзамены, когда они будут добавлены
                    </p>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>
