<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import { Exam, ExamReview, ExamConduct } from '@/interfaces/Exam.js';
import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    exam: Exam | ExamConduct | ExamReview
}>()

const page = usePage<any>()
const menu = computed(() => page.props?.auth?.navigation.exam)

const activeItem = ref(page.url ?? '')
</script>

<template>
    <v-container>
        <div class="mx-auto" style="max-width: 72rem;">
            <div class="py-4">
                <v-row align="start" justify="space-between">
                    <v-col cols="12" sm="auto" class="flex-grow-1">
                        <div class="d-flex align-center ga-2">
                            <h1 class="text-title-large text-high-emphasis text-truncate">
                                {{ exam.shortName }}
                            </h1>

                            <v-chip
                                v-if="exam.cancelledAt"
                                color="error"
                                size="small"
                                variant="tonal"
                            >
                                Отменен
                            </v-chip>
                        </div>

                        <div class="mt-1 text-body-small text-medium-emphasis">
                            {{ new DateFormatter(exam.beginTime ?? '').format('H:i · d.m.Y') }}
                        </div>
                    </v-col>

                    <v-col cols="12" sm="auto" class="flex-shrink-0">
                        <slot name="header-actions" />
                    </v-col>
                </v-row>
            </div>

            <v-tabs
                v-model="activeItem"
                color="primary"
                density="comfortable"
            >
                <v-tab
                    v-for="(tab, key) in menu"
                    :key="key"
                    :value="tab.url"
                    @click="router.visit(tab.url, { replace: true })"
                >
                    {{ tab.label }}
                </v-tab>
            </v-tabs>

            <v-divider />
        </div>
    </v-container>

    <div>
        <slot />
    </div>
</template>