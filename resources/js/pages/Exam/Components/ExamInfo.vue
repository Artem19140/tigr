<script setup lang="ts">
import { Exam } from '@/interfaces/Exam';
import { mdiAlertCircleOutline, mdiPound, 
  mdiMapMarkerOutline, mdiAccountGroupOutline, mdiMessageTextOutline } from '@mdi/js'
import SessionAndGroupChange from './Counters.vue';

const props = defineProps<{
  exam:Exam
  updateCountersUrl: string | null
}>()

</script>

<template>
    <div>
        <div
            v-if="exam?.cancelledAt"
            class="px-5 py-4"
            style="background-color: rgb(var(--v-theme-error), 0.08);"
        >
            <v-row>
                <v-col cols="12" sm="auto" style="min-width: 180px;">
                    <div class="d-flex align-center ga-2 text-body-small font-weight-medium text-error">
                        <v-icon
                            :icon="mdiAlertCircleOutline"
                            size="18"
                        />
                        <span>Причина отмены</span>
                    </div>
                </v-col>

                <v-col cols="12" sm="auto" class="flex-grow-1">
                    <div class="text-body-small text-error text-break">
                        {{ exam?.cancelledReason ?? '—' }}
                    </div>
                </v-col>
            </v-row>
        </div>

        <div class="px-5 py-4 border-b">
            <v-row align="center">
                <v-col cols="12" sm="auto" style="min-width: 180px;">
                    <div class="d-flex align-center ga-2 text-body-small font-weight-medium text-medium-emphasis">
                        <v-icon
                            :icon="mdiPound"
                            size="18"
                        />
                        <span>Сессия / группа</span>
                    </div>
                </v-col>

                <v-col cols="12" sm="auto" class="flex-grow-1">
                    <div class="text-body-small font-weight-medium text-high-emphasis">
                        <session-and-group-change
                            :session="exam.sessionNumber"
                            :group="exam.group"
                            :update-url="updateCountersUrl"
                        />
                    </div>
                </v-col>
            </v-row>
        </div>

        <div class="px-5 py-4 border-b">
            <v-row>
                <v-col cols="12" sm="auto" style="min-width: 180px;">
                    <div class="d-flex align-center ga-2 text-body-small font-weight-medium text-medium-emphasis">
                        <v-icon
                            :icon="mdiMapMarkerOutline"
                            size="18"
                        />
                        <span>Адрес</span>
                    </div>
                </v-col>

                <v-col cols="12" sm="auto" class="flex-grow-1">
                    <div class="text-body-small font-weight-medium text-high-emphasis">
                        {{ exam?.address ?? '—' }}
                    </div>
                </v-col>
            </v-row>
        </div>

        <div class="px-5 py-4 border-b">
            <v-row>
                <v-col cols="12" sm="auto" style="min-width: 180px;">
                    <div class="d-flex align-center ga-2 text-body-small font-weight-medium text-medium-emphasis">
                        <v-icon
                            :icon="mdiAccountGroupOutline"
                            size="18"
                        />
                        <span>Экзаменаторы</span>
                    </div>
                </v-col>

                <v-col cols="12" sm="auto" class="flex-grow-1">
                    <div class="text-body-small font-weight-medium text-high-emphasis">
                        {{ exam.examiners || '—' }}
                    </div>
                </v-col>
            </v-row>
        </div>

        <div
            v-if="exam?.comment"
            class="px-5 py-4"
        >
            <v-row>
                <v-col cols="12" sm="auto" style="min-width: 180px;">
                    <div class="d-flex align-center ga-2 text-body-small font-weight-medium text-medium-emphasis">
                        <v-icon
                            :icon="mdiMessageTextOutline"
                            size="18"
                        />
                        <span>Комментарий</span>
                    </div>
                </v-col>

                <v-col cols="12" sm="auto" class="flex-grow-1">
                    <div class="text-body-small text-high-emphasis" style="white-space: pre-wrap;">
                        {{ exam.comment }}
                    </div>
                </v-col>
            </v-row>
        </div>
    </div>
</template>