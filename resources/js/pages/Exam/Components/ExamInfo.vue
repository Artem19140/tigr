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
            class="grid grid-cols-1 gap-2 border-b border-red-100 bg-red-50 px-5 py-4 sm:grid-cols-[180px_1fr] sm:gap-6"
        >
            <div class="flex items-center gap-2 text-sm font-medium text-error">
                <v-icon
                    :icon="mdiAlertCircleOutline"
                    size="18"
                />
                <span>Причина отмены</span>
            </div>

            <div class="break-words text-sm text-error">
                {{ exam?.cancelledReason ?? '—' }}
            </div>
        </div>

        <div class="grid grid-cols-1 gap-1 border-b  px-5 py-4 sm:grid-cols-[180px_1fr] sm:gap-6">
            <div class="flex items-center gap-2 text-sm font-medium text-medium-emphasis">
                <v-icon
                    :icon="mdiPound"
                    size="18"
                />
                <span>Сессия / группа</span>
                
            </div>

            <div class="text-sm font-medium text-high-emphasis">
                <session-and-group-change
                    :session="exam.sessionNumber"
                    :group="exam.group"
                    :update-url="updateCountersUrl"
                />
            </div>
        </div>

        <!-- Адрес -->
        <div class="grid grid-cols-1 gap-1 border-b border-gray-100 px-5 py-4 sm:grid-cols-[180px_1fr] sm:gap-6">
            <div class="flex items-center gap-2 text-sm font-medium text-medium-emphasis">
                <v-icon
                    :icon="mdiMapMarkerOutline"
                    size="18"
                />
                <span>Адрес</span>
            </div>

            <div class="break-words text-sm font-medium leading-relaxed text-high-emphasis">
                {{ exam?.address ?? '—' }}
            </div>
        </div>

        <div class="grid grid-cols-1 gap-1 border-b border-gray-100 px-5 py-4 sm:grid-cols-[180px_1fr] sm:gap-6">
            <div class="flex items-center gap-2 text-sm font-medium text-medium-emphasis">
                <v-icon
                    :icon="mdiAccountGroupOutline"
                    size="18"
                />
                <span>Экзаменаторы</span>
            </div>

            <div class="break-words text-sm font-medium leading-relaxed text-high-emphasis">
                {{ exam.examiners || '—' }}
            </div>
        </div>

        <div
            v-if="exam?.comment"
            class="grid grid-cols-1 gap-1 px-5 py-4 sm:grid-cols-[180px_1fr] sm:gap-6"
        >
            <div class="flex items-center gap-2 text-sm font-medium text-medium-emphasis">
                <v-icon
                    :icon="mdiMessageTextOutline"
                    size="18"
                />
                <span>Комментарий</span>
            </div>

            <div class="whitespace-pre-wrap break-words text-sm leading-relaxed text-high-emphasis">
                {{ exam.comment }}
            </div>
        </div>
    </div>
</template>